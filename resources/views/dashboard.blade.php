@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Inventory Dashboard')

@section('content')
    @php
        $boxed = true;

        $cards = [
            [
                'label' => 'Total Categories',
                'value' => $totalCategories,
                'icon' => 'fa-layer-group',
                'chip' => 'bg-violet-500/10 text-violet-700 dark:text-violet-200 ring-violet-500/20',
            ],
            [
                'label' => 'Total Products',
                'value' => $totalProducts,
                'icon' => 'fa-boxes-stacked',
                'chip' => 'bg-sky-500/10 text-sky-700 dark:text-sky-200 ring-sky-500/20',
            ],
            [
                'label' => 'Active Items',
                'value' => $activeItems,
                'icon' => 'fa-circle-check',
                'chip' => 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-200 ring-emerald-500/20',
            ],
            [
                'label' => 'IN Today',
                'value' => $todayIn,
                'icon' => 'fa-arrow-down',
                'chip' => 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-200 ring-emerald-500/20',
            ],
            [
                'label' => 'OUT Today',
                'value' => $todayOut,
                'icon' => 'fa-arrow-up',
                'chip' => 'bg-rose-500/10 text-rose-700 dark:text-rose-200 ring-rose-500/20',
            ],
            [
                'label' => 'Low Stock',
                'value' => $lowStock,
                'icon' => 'fa-triangle-exclamation',
                'chip' => 'bg-amber-500/10 text-amber-800 dark:text-amber-200 ring-amber-500/25',
            ],
        ];
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-950 dark:text-white">
                Welcome, {{ Auth::user()->name ?? 'User' }} 👋
            </h1>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                Quick overview of your inventory today.
            </p>
        </div>

        <div class="rounded-2xl bg-white/70 dark:bg-slate-950/40 ring-1 ring-black/10 dark:ring-white/10 px-4 py-2 card">
            <div class="flex items-center gap-3 text-sm font-semibold text-slate-900 dark:text-white">
                <i class="fa-regular fa-calendar"></i>
                <div>
                    <div>{{ now()->format('F d, Y') }}</div>
                    <div class="text-xs font-normal text-slate-500 dark:text-slate-400">{{ now()->format('l') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-6">
        @foreach ($cards as $c)
            <div class="card rounded-[2rem] p-5">
                <div class="flex items-start justify-between gap-3">
                    <div
                        class="grid h-12 w-12 place-items-center rounded-2xl bg-slate-900 text-white dark:bg-white dark:text-slate-900 shadow-sm">
                        <i class="fa-solid {{ $c['icon'] }}"></i>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold ring-1 {{ $c['chip'] }}">Live</span>
                </div>

                <div class="mt-4">
                    <p class="text-sm text-slate-600 dark:text-slate-300">{{ $c['label'] }}</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-slate-950 dark:text-white">{{ $c['value'] }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Updated just now</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 xl:grid-cols-12">
        {{-- Recent Stock Movements --}}
        <div class="card rounded-[2rem] xl:col-span-7 overflow-hidden">
            <div class="flex items-center justify-between p-5 border-b border-black/10 dark:border-white/10">
                <div>
                    <h2 class="text-base font-semibold text-slate-900 dark:text-white">
                        Recent Stock Movements
                    </h2>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
                        Latest stock in/out from purchases & sales.
                    </p>
                </div>
                <a href="{{ route('stocks.index') }}"
                    class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-2 text-sm ring-1 ring-black/10 dark:ring-white/10 hover:bg-black/[0.06] dark:hover:bg-white/10">
                    View All
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
                        <tr class="border-b border-black/10 dark:border-white/10">
                            <th class="px-5 py-4 font-semibold">Date</th>
                            <th class="px-5 py-4 font-semibold">Product</th>
                            <th class="px-5 py-4 font-semibold">Type</th>
                            <th class="px-5 py-4 font-semibold">Qty</th>
                            <th class="px-5 py-4 font-semibold">Source</th>
                            <th class="px-5 py-4 font-semibold">Doc</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-black/10 dark:divide-white/10">
                        @forelse($recentMovements as $m)
                            <tr class="hover:bg-black/[0.03] dark:hover:bg-white/5">
                                <td class="px-5 py-4">{{ $m->moved_at?->format('Y-m-d H:i') }}</td>
                                <td class="px-5 py-4">
                                    {{ $m->item?->name ?? '-' }}
                                    <span class="text-xs text-slate-500">
                                        ({{ $m->item?->sku ?? '-' }})
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <span
                                        class="rounded-xl px-2.5 py-1 text-xs font-semibold ring-1
                {{ $m->type === 'in' ? 'bg-emerald-500/10 text-emerald-700' : 'bg-rose-500/10 text-rose-700' }}">
                                        {{ strtoupper($m->type) }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">{{ (int) $m->qty }}</td>
                                <td class="px-5 py-4">{{ ucfirst($m->source ?? '-') }}</td>
                                <td class="px-5 py-4">{{ $m->doc_no ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-5 py-6 text-slate-600" colspan="6">
                                    No stock movements yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>


        <div class="xl:col-span-5 space-y-4">
            {{-- Low Stock Items --}}
            <div class="card rounded-[2rem] overflow-hidden">
                <div class="flex items-center justify-between p-5 border-b border-black/10 dark:border-white/10">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900 dark:text-white">Low Stock Items</h2>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Need restocking soon.</p>
                    </div>
                    <a href="{{ route('items.index') }}"
                        class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-2 text-sm ring-1 ring-black/10 dark:ring-white/10 hover:bg-black/[0.06] dark:hover:bg-white/10">
                        Items
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
                            <tr class="border-b border-black/10 dark:border-white/10">
                                <th class="px-5 py-4 font-semibold">Product</th>
                                <th class="px-5 py-4 font-semibold">Qty</th>
                                <th class="px-5 py-4 font-semibold">Min</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/10 dark:divide-white/10">
                            @forelse($lowStockItems as $it)
                                <tr class="hover:bg-black/[0.03] dark:hover:bg-white/5">
                                    <td class="px-5 py-4 font-medium text-slate-900 dark:text-white">{{ $it->name }}
                                    </td>
                                    <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ $it->qty }}</td>
                                    <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ $it->reorder_level }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-5 py-6 text-slate-600 dark:text-slate-300" colspan="3">No low stock
                                        items 🎉</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Top Sale --}}
            <div class="card rounded-[2rem] overflow-hidden">
                <div class="flex items-center justify-between p-5 border-b border-black/10 dark:border-white/10">
                    <div>
                        <h2 class="text-base font-semibold text-slate-900 dark:text-white">Top Sale (This Month)</h2>
                        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Best selling products.</p>
                    </div>
                    <a href="{{ route('transactions.index', ['tab' => 'sale']) }}"
                        class="rounded-2xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
                        Reports
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
                            <tr class="border-b border-black/10 dark:border-white/10">
                                <th class="px-5 py-4 font-semibold">Product</th>
                                <th class="px-5 py-4 font-semibold">Sold</th>
                                <th class="px-5 py-4 font-semibold">Revenue</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/10 dark:divide-white/10">
                            @forelse($topSales as $row)
                                <tr class="hover:bg-black/[0.03] dark:hover:bg-white/5">
                                    <td class="px-5 py-4 font-medium text-slate-900 dark:text-white">
                                        {{ $row->name }}
                                        <span class="text-xs text-slate-500">({{ $row->sku }})</span>
                                    </td>
                                    <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ (int) $row->sold }}</td>
                                    <td class="px-5 py-4 text-slate-700 dark:text-slate-200">
                                        {{ number_format((float) $row->revenue, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="px-5 py-6 text-slate-600 dark:text-slate-300" colspan="3">No sales data
                                        yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
@endsection
