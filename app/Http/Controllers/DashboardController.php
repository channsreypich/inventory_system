<?php
// app/Http/Controllers/DashboardController.php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\SaleOrder;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $totalCategories = Category::count();
        $totalProducts   = Item::count();
        $activeItems     = Item::where('status', 'active')->count();

        $today = now()->toDateString();

        $todayIn = (int) StockMovement::whereDate('moved_at', $today)
            ->where('type', 'in')
            ->sum('qty');

        $todayOut = (int) StockMovement::whereDate('moved_at', $today)
            ->where('type', 'out')
            ->sum('qty');

        $lowStock = Item::whereColumn('qty', '<=', 'reorder_level')->count();

        $lowStockItems = Item::whereColumn('qty', '<=', 'reorder_level')
            ->orderBy('qty')
            ->limit(8)
            ->get();

        $recentMovements = StockMovement::query()
            ->with('item')
            ->latest('moved_at')
            ->limit(8)
            ->get();

        $recentPurchaseOrders = PurchaseOrder::query()
            ->with(['supplier','creator'])
            ->withCount('lines')
            ->latest('id')
            ->limit(5)
            ->get();

        $recentSaleOrders = SaleOrder::query()
            ->with(['customer','creator'])
            ->withCount('lines')
            ->latest('id')
            ->limit(5)
            ->get();

        $start = now()->startOfMonth();
        $end   = now()->endOfMonth();

        $topSales = StockMovement::query()
            ->join('items', 'items.id', '=', 'stock_movements.item_id')
            ->where('stock_movements.type', 'out')
            ->whereBetween('stock_movements.moved_at', [$start, $end])
            ->groupBy('stock_movements.item_id', 'items.name', 'items.sku')
            ->selectRaw('items.name, items.sku,
                SUM(stock_movements.qty) as sold,
                SUM(stock_movements.qty * COALESCE(stock_movements.unit_price, 0)) as revenue
            ')
            ->orderByDesc('sold')
            ->limit(8)
            ->get();

        return view('dashboard', compact(
            'totalCategories',
            'totalProducts',
            'activeItems',
            'todayIn',
            'todayOut',
            'lowStock',
            'lowStockItems',
            'recentMovements',
            'recentPurchaseOrders',
            'recentSaleOrders',
            'topSales'
        ));
    }
}
