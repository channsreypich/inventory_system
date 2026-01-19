<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Item;
use App\Models\SaleOrder;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleOrderController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $status = $request->string('status')->toString();

        $orders = SaleOrder::query()
            ->with(['customer', 'creator'])
            ->withCount('lines')
            ->when($status, fn($qq) => $qq->where('status', $status))
            ->when($q, function ($qq) use ($q) {
                $qq->where('so_no', 'like', "%{$q}%")
                    ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%{$q}%"));
            })
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('sales.index', compact('orders', 'q', 'status'));
    }

    public function create()
    {
        $items = Item::orderBy('name')->get(['id','name','sku','price','cost']);

        // IMPORTANT: sale uses PRICE (fallback COST if price = 0)
        $itemsForJs = $items->map(fn($i) => [
            'id'    => $i->id,
            'name'  => $i->name,
            'sku'   => $i->sku,
            'price' => (float) (($i->price ?? 0) > 0 ? $i->price : ($i->cost ?? 0)),
        ])->values();

        $customers = Customer::where('status', 'active')->orderBy('name')->get();
        $currencies = ['USD' => 'USD ($)', 'KHR' => 'KHR (៛)'];

        return view('sales.create', compact('items', 'itemsForJs', 'customers', 'currencies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'ordered_at' => ['nullable', 'date'],
            'note' => ['nullable', 'string'],

            'currency' => ['required', 'string', 'max:10'],
            'discount_type' => ['required', 'in:amount,percent'],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
            'vat_percent' => ['nullable', 'numeric', 'min:0'],

            'lines' => ['required', 'array', 'min:1'],
            'lines.*.item_id' => ['required', 'exists:items,id'],
            'lines.*.qty' => ['required', 'integer', 'min:1'],
        ]);

        $id = null;

        DB::transaction(function () use ($request, &$id) {
            $soNo = $this->generateNo('SO');

            $subtotal = 0.0;
            $computedLines = [];

            foreach ($request->lines as $l) {
                $item = Item::findOrFail((int)$l['item_id']);
                $qty  = (int)$l['qty'];

                // ✅ SALE always uses PRICE (fallback COST)
                $unit = (float) (($item->price ?? 0) > 0 ? $item->price : ($item->cost ?? 0));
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

            $so = SaleOrder::create([
                'so_no' => $soNo,
                'customer_id' => $request->customer_id,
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
                $so->lines()->create([
                    'item_id' => $itemId,
                    'qty' => $qty,
                    'unit_price' => $unit,
                    'line_total' => $lineTotal,
                ]);
            }

            $id = $so->id;
        });

        return redirect()->route('sales.show', $id)->with('success', 'Sale Order saved.');
    }

    public function show(SaleOrder $sale)
    {
        $sale->load(['customer', 'creator', 'lines.item']);
        return view('sales.show', compact('sale'));
    }

    // Invoice => deduct qty + StockMovement(out) + mark invoiced
    public function invoice(SaleOrder $sale)
    {
        if ($sale->status !== 'draft') {
            return back()->with('error', 'Only draft SO can be invoiced.');
        }

        DB::transaction(function () use ($sale) {
            $sale->load('lines.item');

            foreach ($sale->lines as $line) {
                $item = Item::lockForUpdate()->findOrFail($line->item_id);
                $qty = (int)$line->qty;

                if ($item->qty < $qty) {
                    abort(422, "Not enough stock for {$item->name}. Current: {$item->qty}, Need: {$qty}");
                }

                $item->qty -= $qty;
                $item->save();

                StockMovement::create([
                    'item_id' => $item->id,
                    'type' => 'out',
                    'source' => 'sale',
                    'source_id' => $sale->id,
                    'doc_no' => $sale->so_no,
                    'qty' => $qty,
                    'unit_cost' => 0,
                    'unit_price' => (float)$line->unit_price,
                    'reason' => null,
                    'moved_at' => now(),
                    'created_by' => Auth::id(),
                ]);
            }

            $sale->status = 'invoiced';
            $sale->invoiced_at = now();
            $sale->save();
        });

        // ✅ Better UX: go to invoice page after invoicing
        return redirect()->route('sales.invoiceView', $sale)->with('success', 'Invoice created. Stock updated.');
    }

    public function invoiceView(SaleOrder $sale)
    {
        $sale->load(['customer', 'creator', 'lines.item']);
        abort_unless($sale->status === 'invoiced', 403, 'Invoice available after invoicing.');
        return view('sales.invoice', compact('sale'));
    }

    public function invoicePdf(SaleOrder $sale)
    {
        $sale->load(['customer', 'creator', 'lines.item']);
        abort_unless($sale->status === 'invoiced', 403);

        $pdf = Pdf::loadView('sales.invoice-pdf', compact('sale'))->setPaper('A4', 'portrait');
        return $pdf->download('Invoice_' . $sale->so_no . '.pdf');
    }

    private function generateNo(string $prefix): string
    {
        $date = now()->format('Ymd');
        $last = SaleOrder::where('so_no', 'like', "{$prefix}-{$date}-%")
            ->orderByDesc('id')
            ->value('so_no');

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
