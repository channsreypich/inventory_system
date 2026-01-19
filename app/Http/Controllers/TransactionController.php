<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    /**
     * Map modules to default stock direction + doc prefix + party requirement
     */
    private array $moduleConfig = [
        // Purchase
        'purchase_order'    => ['direction' => 'in',  'prefix' => 'PO',  'needs' => 'supplier'],
        'purchase_receive'  => ['direction' => 'in',  'prefix' => 'GRN', 'needs' => 'supplier'],
        'purchase_return'   => ['direction' => 'out', 'prefix' => 'PR',  'needs' => 'supplier'],

        // Sale
        'sale_order'        => ['direction' => 'out', 'prefix' => 'SO',  'needs' => 'customer'],
        'pos'               => ['direction' => 'out', 'prefix' => 'INV', 'needs' => 'customer'],
        'sale_return'       => ['direction' => 'in',  'prefix' => 'SR',  'needs' => 'customer'],

        // Adjust
        'adjust_stock'      => ['direction' => 'in',  'prefix' => 'ADJ', 'needs' => null], // user chooses
    ];

    private array $tabs = [
        'purchase' => 'Purchase',
        'sale'     => 'Sale',
        'adjust'   => 'Adjust',
        'all'      => 'All',
    ];

    private function tabToModules(string $tab): array
    {
        return match ($tab) {
            'purchase' => ['purchase_order', 'purchase_receive', 'purchase_return'],
            'sale'     => ['sale_order', 'pos', 'sale_return'],
            'adjust'   => ['adjust_stock'],
            default    => array_keys($this->moduleConfig),
        };
    }

    public function index(Request $request)
    {
        $tab = $request->string('tab')->toString() ?: 'purchase';

        $q = $request->string('q')->toString();
        $module = $request->string('module')->toString();
        $direction = $request->string('direction')->toString();

        $allowedModules = $this->tabToModules($tab);

        $transactions = Transaction::query()
            ->with([
                'supplier',
                'customer',
                'creator',
                'lines.item', //  needed for showing item names in list
            ])
            ->withCount('lines')
            ->withSum('lines as total_qty', 'qty') //  total qty for list
            ->when($tab !== 'all', fn($qq) => $qq->whereIn('module', $allowedModules))
            ->when($module, fn($qq) => $qq->where('module', $module))
            ->when($direction, fn($qq) => $qq->where('direction', $direction))
            ->when($q, function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('doc_no', 'like', "%{$q}%")
                        ->orWhere('reference', 'like', "%{$q}%")
                        ->orWhereHas('lines.item', function ($i) use ($q) {
                            $i->where('name', 'like', "%{$q}%")
                                ->orWhere('sku', 'like', "%{$q}%");
                        });
                });
            })
            ->latest('transacted_at')
            ->paginate(12)
            
            ->withQueryString();

        $moduleList = $tab === 'all' ? array_keys($this->moduleConfig) : $allowedModules;

        return view('transactions.index', [
            'transactions' => $transactions,
            'tabs' => $this->tabs,
            'tab' => $tab,
            'moduleList' => $moduleList,
            'module' => $module,
            'direction' => $direction,
            'q' => $q,
        ]);
    }


    public function create(Request $request)
    {
        $items = Item::orderBy('name')->get();

        $suppliers = class_exists(\App\Models\Supplier::class)
            ? \App\Models\Supplier::where('status', 'active')->orderBy('name')->get()
            : collect();

        $customers = class_exists(\App\Models\Customer::class)
            ? \App\Models\Customer::where('status', 'active')->orderBy('name')->get()
            : collect();

        $tabs = [
            'purchase' => 'Purchase',
            'sale'     => 'Sale',
            'adjust'   => 'Adjust',
        ];

        $tab = $request->get('tab', 'purchase');
        if (!array_key_exists($tab, $tabs)) $tab = 'purchase';

        $purchaseModules = ['purchase_order', 'purchase_receive', 'purchase_return'];
        $saleModules     = ['sale_order', 'pos', 'sale_return'];
        $adjustModules   = ['adjust_stock'];

        $moduleList = $tab === 'purchase'
            ? $purchaseModules
            : ($tab === 'sale' ? $saleModules : $adjustModules);

        $selectedModule = old('module', $moduleList[0] ?? 'purchase_order');

        // currencies for select (optional)
        $currencies = [
            'USD' => 'USD ($)',
            'KHR' => 'KHR (៛)',
        ];

        return view('transactions.create', compact(
            'items',
            'suppliers',
            'customers',
            'tabs',
            'tab',
            'purchaseModules',
            'saleModules',
            'adjustModules',
            'moduleList',
            'selectedModule',
            'currencies',
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'module' => ['required', 'in:' . implode(',', array_keys($this->moduleConfig))],
            'reference' => ['nullable', 'string', 'max:120'],
            'note' => ['nullable', 'string'],
            'transacted_at' => ['nullable', 'date'],

            'supplier_id' => ['nullable', 'integer'],
            'customer_id' => ['nullable', 'integer'],

            'direction' => ['nullable', 'in:in,out'],
            'doc_no' => ['nullable', 'string', 'max:50'],

            'lines' => ['required', 'array', 'min:1'],
            'lines.*.item_id' => ['required', 'exists:items,id'],
            'lines.*.qty' => ['required', 'integer', 'min:1'],
            'lines.*.unit_cost' => ['nullable', 'numeric', 'min:0'],

            'currency' => ['required', 'string', 'max:10'],
            'discount_type' => ['required', 'in:amount,percent'],
            'discount_value' => ['nullable', 'numeric', 'min:0'],
            'vat_percent' => ['nullable', 'numeric', 'min:0'],
        ]);

        $module = $request->input('module');
        $cfg = $this->moduleConfig[$module];

        $direction = $cfg['direction'];
        if ($module === 'adjust_stock') {
            $direction = $request->input('direction', 'in');
        }

        $needs = $cfg['needs'];
        if ($needs === 'supplier') {
            $request->validate(['supplier_id' => ['required', 'exists:suppliers,id']]);
        }
        if ($needs === 'customer') {
            $request->validate(['customer_id' => ['required', 'exists:customers,id']]);
        }

        if ($module === 'adjust_stock' && $request->filled('supplier_id') && $request->filled('customer_id')) {
            return back()->withErrors([
                'supplier_id' => 'Choose only supplier OR customer for adjust stock.'
            ])->withInput();
        }

        $saleModules = ['sale_order', 'pos', 'sale_return'];
        $isSale = in_array($module, $saleModules, true);

        $docNo = $request->input('doc_no') ?: $this->generateDocNo($cfg['prefix']);
        $transactionId = null;

        DB::transaction(function () use ($request, $module, $direction, $docNo, $isSale, &$transactionId) {

            $subtotal = 0;

            //  calculate subtotal using correct unit cost
            foreach ($request->lines as $line) {
                $qty = (int)$line['qty'];
                $itemId = (int)$line['item_id'];

                $item = Item::findOrFail($itemId);

                // Sale: always take from DB unit_price
                $unit = $isSale
                    ? (float)($item->unit_price ?? $item->price ?? $item->cost ?? 0)
                    : (float)($line['unit_cost'] ?? 0);

                $subtotal += ($qty * $unit);
            }

            $discountType  = $request->discount_type;
            $discountValue = (float)($request->discount_value ?? 0);

            $discountAmount = $discountType === 'percent'
                ? ($subtotal * ($discountValue / 100))
                : $discountValue;

            $discountAmount = min($discountAmount, $subtotal);
            $taxable = max(0, $subtotal - $discountAmount);

            $vatPercent = (float)($request->vat_percent ?? 0);
            $vatAmount = $taxable * ($vatPercent / 100);

            $grandTotal = $taxable + $vatAmount;

            //  create header
            $trans = Transaction::create([
                'created_by' => Auth::id(),

                'module' => $module,
                'direction' => $direction,
                'doc_no' => $docNo,

                'supplier_id' => $request->supplier_id,
                'customer_id' => $request->customer_id,

                'currency' => $request->currency,
                'discount_type' => $discountType,
                'discount_value' => $discountValue,
                'vat_percent' => $vatPercent,

                'subtotal' => $subtotal,
                'discount_amount' => $discountAmount,
                'vat_amount' => $vatAmount,
                'grand_total' => $grandTotal,

                'reference' => $request->reference,
                'note' => $request->note,
                'transacted_at' => $request->transacted_at ?? now(),
            ]);

            //  lines + stock update
            foreach ($request->lines as $line) {
                $itemId = (int)$line['item_id'];
                $qty    = (int)$line['qty'];

                $item = Item::lockForUpdate()->findOrFail($itemId);

                $unit = $isSale
                    ? (float)($item->unit_price ?? $item->price ?? $item->cost ?? 0)
                    : (float)($line['unit_cost'] ?? 0);

                if ($direction === 'out' && $item->qty < $qty) {
                    abort(422, "Not enough stock for {$item->name}.");
                }

                $lineTotal = $qty * $unit;

                $trans->lines()->create([
                    'item_id' => $itemId,
                    'qty' => $qty,
                    'unit_cost' => $unit,
                    'line_total' => $lineTotal,
                ]);

                // stock update
                $delta = $direction === 'in' ? $qty : -$qty;
                $item->qty += $delta;
                $item->save();

                // update cost on IN only (purchase/adjust in)
                if ($direction === 'in' && !$isSale && $unit > 0) {
                    $item->cost = $unit;
                    $item->save();
                }
            }

            $transactionId = $trans->id;
        });

        return redirect()->route('transactions.show', $transactionId)
            ->with('success', 'Saved. Stock updated.');
    }


    public function show(Transaction $transaction)
    {
        $transaction->load(['lines.item', 'supplier', 'customer', 'creator']);

        $view = $transaction->direction === 'out'
            ? 'transactions.invoice'
            : 'transactions.receipt';

        return view($view, compact('transaction'));
    }

    public function pdf(Transaction $transaction)
    {
        $transaction->load(['lines.item', 'supplier', 'customer', 'creator']);

        $view = $transaction->direction === 'out'
            ? 'transactions.invoice-pdf'
            : 'transactions.receipt-pdf';

        $pdf = Pdf::loadView($view, compact('transaction'))
            ->setPaper('A4', 'portrait');

        $name = ($transaction->direction === 'out' ? 'Invoice_' : 'Receipt_')
            . ($transaction->doc_no ?: $transaction->id) . '.pdf';

        return $pdf->download($name);
    }

    private function generateDocNo(string $prefix): string
    {
        $date = now()->format('Ymd');

        $last = Transaction::where('doc_no', 'like', "{$prefix}-{$date}-%")
            ->orderByDesc('id')
            ->value('doc_no');

        $next = 1;
        if ($last) {
            $parts = explode('-', $last);
            $num = (int)($parts[2] ?? 0);
            $next = $num + 1;
        }

        return sprintf('%s-%s-%04d', $prefix, $date, $next);
    }
}
