<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $type = $request->string('type')->toString();     // in/out/adjust
        $source = $request->string('source')->toString(); // purchase/sale/adjust

        $movements = StockMovement::query()
            ->with(['item','creator'])
            ->when($type, fn($qq) => $qq->where('type', $type))
            ->when($source, fn($qq) => $qq->where('source', $source))
            ->when($q, function ($qq) use ($q) {
                $qq->where('doc_no', 'like', "%{$q}%")
                    ->orWhereHas('item', fn($i) =>
                        $i->where('name', 'like', "%{$q}%")
                          ->orWhere('sku', 'like', "%{$q}%")
                    );
            })
            ->latest('moved_at')
            ->paginate(15)
            ->withQueryString();

        return view('stock.index', compact('movements', 'q', 'type', 'source'));
    }

    /** Option A: show adjustment form */
    public function createAdjust()
    {
        $items = Item::orderBy('name')->get();
        return view('stock.adjust', compact('items'));
    }

    /** Option A: submit adjustment */
    public function storeAdjust(Request $request)
    {
        $request->validate([
            'item_id' => ['required','exists:items,id'],
            // allow negative or positive, but not zero:
            'qty'     => ['required','integer','not_in:0'],
            'reason'  => ['nullable','string','max:255'],
            'moved_at'=> ['nullable','date'],
        ]);

        DB::transaction(function () use ($request) {
            $itemId = (int)$request->item_id;
            $qty    = (int)$request->qty; // can be + or -

            // lock item row to avoid race condition
            $item = Item::lockForUpdate()->findOrFail($itemId);

            // Prevent stock going negative (optional, but recommended)
            if (($item->qty + $qty) < 0) {
                abort(422, "Not enough stock to adjust. Current: {$item->qty}");
            }

            // Update item qty
            $item->qty = $item->qty + $qty;
            $item->save();

            // Create stock movement record
            StockMovement::create([
                'item_id'    => $item->id,
                'type'       => 'adjust',
                'source'     => 'adjust',
                'source_id'  => null,
                'doc_no'     => 'ADJ-' . now()->format('Ymd-His'),
                'qty'        => $qty,          // positive or negative
                'unit_cost'  => 0,
                'unit_price' => 0,
                'reason'     => $request->reason,
                'moved_at'   => $request->moved_at ? now()->parse($request->moved_at) : now(),
                'created_by' => Auth::id(),
            ]);
        });

        return redirect()->route('stocks.index')->with('success', 'Stock adjusted successfully.');
    }
}
