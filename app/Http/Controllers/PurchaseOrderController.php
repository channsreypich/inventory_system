<?php
// app/Http/Controllers/PurchaseOrderController.php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PurchaseOrderController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $status = $request->string('status')->toString();

        $orders = PurchaseOrder::query()
            ->with(['supplier', 'creator'])
            ->withCount('lines')
            ->when($status, fn($qq) => $qq->where('status', $status))
            ->when($q, function ($qq) use ($q) {
                $qq->where('po_no', 'like', "%{$q}%")
                    ->orWhereHas('supplier', fn($s) => $s->where('name', 'like', "%{$q}%"));
            })
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('purchases.index', compact('orders', 'q', 'status'));
    }

    public function create()
    {
        // include cost & price for auto-fill unit cost in UI
        $items = Item::orderBy('name')->get(['id', 'name', 'sku', 'cost', 'price']);

        $itemsForJs = $items->map(fn($i) => [
            'id'    => $i->id,
            'name'  => $i->name,
            'sku'   => $i->sku,
            'cost'  => (float) ($i->cost ?? 0),
            'price' => (float) ($i->price ?? 0),
        ])->values();

        $suppliers = Supplier::where('status', 'active')->orderBy('name')->get();
        $currencies = ['USD' => 'USD ($)', 'KHR' => 'KHR (៛)'];

        return view('purchases.create', compact('items', 'itemsForJs', 'suppliers', 'currencies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'ordered_at' => ['nullable', 'date'],
            'note' => ['nullable', 'string'],

            'currency' => ['required', 'string', 'max:10'],
            'discount_type' => ['required', 'in:amount,percent'],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
            'vat_percent' => ['nullable', 'numeric', 'min:0'],

            'lines' => ['required', 'array', 'min:1'],
            'lines.*.item_id' => ['required', 'exists:items,id'],
            'lines.*.qty' => ['required', 'integer', 'min:1'],
            // allow null/0 because we will auto-fill from item.cost
            'lines.*.unit_cost' => ['nullable', 'numeric', 'min:0'],
        ]);

        $id = null;

        DB::transaction(function () use ($request, &$id) {
            $poNo = $this->generateNo('PO');

            $subtotal = 0.0;
            $computedLines = [];

            foreach ($request->lines as $l) {
                $item = Item::findOrFail((int)$l['item_id']);
                $qty  = (int)$l['qty'];

                // If user did not enter unit_cost or entered 0 -> use item.cost, fallback to item.price
                $unit = (float)($l['unit_cost'] ?? 0);
                if ($unit <= 0) {
                    $unit = (float)($item->price ?: $item->cost ?: 0);
                }

                $lineTotal = $qty * $unit;

                $subtotal += $lineTotal;
                $computedLines[] = [$item->id, $qty, $unit, $lineTotal];
            }

            [$discountAmount, $vatAmount, $grand] = $this->calcTotals(
                $subtotal,
                $request->discount_type,
                (float)($request->discount_value ?? 0),
                (float)($request->vat_percent ?? 0)
            );

            $po = PurchaseOrder::create([
                'po_no' => $poNo,
                'supplier_id' => $request->supplier_id,
                'status' => 'draft',
                'currency' => $request->currency,

                'discount_type' => $request->discount_type,
                'discount_value' => (float)($request->discount_value ?? 0),
                'discount_amount' => $discountAmount,

                'vat_percent' => (float)($request->vat_percent ?? 0),
                'vat_amount' => $vatAmount,

                'subtotal' => $subtotal,
                'grand_total' => $grand,

                'note' => $request->note,
                'ordered_at' => $request->ordered_at ?? now(),
                'created_by' => Auth::id(),
            ]);

            foreach ($computedLines as [$itemId, $qty, $unit, $lineTotal]) {
                $po->lines()->create([
                    'item_id' => $itemId,
                    'qty' => $qty,
                    'unit_cost' => $unit,
                    'line_total' => $lineTotal,
                ]);
            }

            $id = $po->id;
        });

        return redirect()->route('purchases.show', $id)->with('success', 'Purchase Order saved.');
    }

    public function show(PurchaseOrder $purchase)
    {
        $purchase->load(['supplier', 'creator', 'lines.item']);
        return view('purchases.show', compact('purchase'));
    }

    public function receive(PurchaseOrder $purchase)
    {
        if ($purchase->status !== 'draft') {
            return back()->with('error', 'Only draft PO can be received.');
        }

        DB::transaction(function () use ($purchase) {
            $purchase->load('lines.item');

            foreach ($purchase->lines as $line) {
                $item = Item::lockForUpdate()->findOrFail($line->item_id);

                $item->qty += (int)$line->qty;

                // save last cost (optional but good)
                if ((float)$line->unit_cost > 0) {
                    $item->cost = (float)$line->unit_cost;
                }

                $item->save();

                StockMovement::create([
                    'item_id' => $item->id,
                    'type' => 'in',
                    'source' => 'purchase',
                    'source_id' => $purchase->id,
                    'doc_no' => $purchase->po_no,
                    'qty' => (int)$line->qty,
                    'unit_cost' => (float)$line->unit_cost,
                    'unit_price' => 0,
                    'reason' => null,
                    'moved_at' => now(),
                    'created_by' => Auth::id(),
                ]);
            }

            $purchase->status = 'received';
            $purchase->received_at = now();
            $purchase->save();
        });

        return back()->with('success', 'Stock received. Receipt ready.');
    }

    public function receipt(PurchaseOrder $purchase)
    {
        $purchase->load(['supplier', 'creator', 'lines.item']);
        abort_unless($purchase->status === 'received', 403, 'Receipt available only after receiving.');
        return view('purchases.receipt', compact('purchase'));
    }

    public function receiptPdf(PurchaseOrder $purchase)
    {
        $purchase->load(['supplier', 'creator', 'lines.item']);
        abort_unless($purchase->status === 'received', 403);

        $pdf = Pdf::loadView('purchases.receipt-pdf', compact('purchase'))
            ->setPaper('A4', 'portrait');

        return $pdf->download('Receipt_' . $purchase->po_no . '.pdf');
    }

    private function generateNo(string $prefix): string
    {
        $date = now()->format('Ymd');
        $last = PurchaseOrder::where('po_no', 'like', "{$prefix}-{$date}-%")
            ->orderByDesc('id')
            ->value('po_no');

        $next = 1;
        if ($last) {
            $parts = explode('-', $last);
            $num = (int)($parts[2] ?? 0);
            $next = $num + 1;
        }

        return sprintf('%s-%s-%04d', $prefix, $date, $next);
    }

    private function calcTotals(float $subtotal, string $discountType, float $discountValue, float $vatPercent): array
    {
        $discountAmount = $discountType === 'percent'
            ? ($subtotal * ($discountValue / 100))
            : $discountValue;

        $discountAmount = min($discountAmount, $subtotal);
        $taxable = max(0, $subtotal - $discountAmount);

        $vatAmount = $taxable * ($vatPercent / 100);
        $grand = $taxable + $vatAmount;

        return [$discountAmount, $vatAmount, $grand];
    }
}
