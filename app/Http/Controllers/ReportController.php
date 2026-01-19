<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function stockMonthly(Request $request)
    {
        // Month filter (YYYY-MM)
        $month = $request->input('month', now()->format('Y-m'));

        $start = Carbon::parse($month . '-01')->startOfMonth();
        $end   = (clone $start)->endOfMonth();

        // Quantities
        $qtyIn = (int) StockMovement::where('type', 'in')
            ->whereBetween('moved_at', [$start, $end])
            ->sum('qty');

        $qtyOut = (int) StockMovement::where('type', 'out')
            ->whereBetween('moved_at', [$start, $end])
            ->sum('qty');

        $qtyAdjust = (int) StockMovement::where('type', 'adjust')
            ->whereBetween('moved_at', [$start, $end])
            ->sum('qty');

        // Values
        $valueIn = (float) StockMovement::where('type', 'in')
            ->whereBetween('moved_at', [$start, $end])
            ->selectRaw('SUM(qty * unit_cost) as total')
            ->value('total') ?? 0;

        $valueOut = (float) StockMovement::where('type', 'out')
            ->whereBetween('moved_at', [$start, $end])
            ->selectRaw('SUM(qty * unit_price) as total')
            ->value('total') ?? 0;

        // Daily summary
        $daily = DB::table('stock_movements')
            ->whereBetween('moved_at', [$start, $end])
            ->selectRaw('
                DATE(moved_at) as d,
                SUM(CASE WHEN type = "in" THEN qty ELSE 0 END) as qty_in,
                SUM(CASE WHEN type = "out" THEN qty ELSE 0 END) as qty_out,
                SUM(CASE WHEN type = "adjust" THEN qty ELSE 0 END) as qty_adjust
            ')
            ->groupBy('d')
            ->orderBy('d')
            ->get();

        // Top IN items
        $topIn = DB::table('stock_movements')
            ->join('items', 'items.id', '=', 'stock_movements.item_id')
            ->whereBetween('stock_movements.moved_at', [$start, $end])
            ->where('stock_movements.type', 'in')
            ->groupBy('items.id', 'items.name', 'items.sku')
            ->selectRaw('
                items.name,
                items.sku,
                SUM(stock_movements.qty) as qty,
                SUM(stock_movements.qty * stock_movements.unit_cost) as amount
            ')
            ->orderByDesc('qty')
            ->limit(10)
            ->get();

        // Top OUT items
        $topOut = DB::table('stock_movements')
            ->join('items', 'items.id', '=', 'stock_movements.item_id')
            ->whereBetween('stock_movements.moved_at', [$start, $end])
            ->where('stock_movements.type', 'out')
            ->groupBy('items.id', 'items.name', 'items.sku')
            ->selectRaw('
                items.name,
                items.sku,
                SUM(stock_movements.qty) as qty,
                SUM(stock_movements.qty * stock_movements.unit_price) as amount
            ')
            ->orderByDesc('qty')
            ->limit(10)
            ->get();

        // Recent movements
        $recent = StockMovement::with('item')
            ->whereBetween('moved_at', [$start, $end])
            ->orderByDesc('moved_at')
            ->limit(15)
            ->get();

        return view('reports.stock', compact(
            'month',
            'start',
            'end',
            'qtyIn',
            'qtyOut',
            'qtyAdjust',
            'valueIn',
            'valueOut',
            'daily',
            'topIn',
            'topOut',
            'recent'
        ));
    }
}
