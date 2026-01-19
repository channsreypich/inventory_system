@extends('layouts.app')

@section('title','Stock')
@section('subtitle','Movements')

@section('content')
@php($boxed = true)

<div class="space-y-6">

  {{-- Success message --}}
  @if(session('success'))
    <div class="rounded-2xl bg-emerald-500/10 ring-1 ring-emerald-500/20 px-4 py-3 text-emerald-800">
      {{ session('success') }}
    </div>
  @endif

  <div class="card rounded-[2rem] overflow-hidden">

    {{-- Header + Filters --}}
    <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between border-b border-black/10 dark:border-white/10">
      <div>
        <h2 class="text-base font-semibold text-slate-900 dark:text-white">Stock Movements</h2>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Search + filter (IN / OUT / ADJUST).</p>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        {{-- Search --}}
        <form method="GET" class="flex flex-wrap items-center gap-2">
          <input name="q" value="{{ $q }}"
            class="w-64 rounded-2xl bg-black/[0.03] py-2 px-4 text-sm text-slate-900 dark:text-white placeholder:text-slate-500 ring-1 ring-black/10 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60"
            placeholder="Search doc / item / sku..." />

          {{-- Type filter --}}
          <select name="type"
            class="rounded-2xl bg-black/[0.03] py-2 px-6 text-sm ring-1 ring-black/10 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60">
            <option value="">All Types</option>
            <option value="in" @selected($type==='in')>IN</option>
            <option value="out" @selected($type==='out')>OUT</option>
            <option value="adjust" @selected($type==='adjust')>ADJUST</option>
          </select>

          {{-- Source filter --}}
          <select name="source"
            class="rounded-2xl bg-black/[0.03] py-2 px-6 text-sm ring-1 ring-black/10 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60">
            <option value="">All Sources</option>
            <option value="purchase" @selected($source==='purchase')>PURCHASE</option>
            <option value="sale" @selected($source==='sale')>SALE</option>
            <option value="adjust" @selected($source==='adjust')>ADJUST</option>
          </select>

          <button
            class="rounded-2xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
            Apply
          </button>

          {{-- Reset --}}
          <a href="{{ route('stocks.index') }}"
            class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-2 text-sm ring-1 ring-black/10 dark:ring-white/10 hover:bg-black/[0.06] dark:hover:bg-white/10">
            Reset
          </a>
        </form>

        {{-- Adjust --}}
        <a href="{{ route('stocks.adjust.create') }}"
          class="rounded-2xl bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-400">
          Adjust Stock
        </a>
      </div>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
      <table class="min-w-full text-left text-sm">
        <thead class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
          <tr class="border-b border-black/10 dark:border-white/10">
            <th class="px-5 py-4 font-semibold">Date</th>
            <th class="px-5 py-4 font-semibold">Doc</th>
            <th class="px-5 py-4 font-semibold">Item</th>
            <th class="px-5 py-4 font-semibold">Type</th>
            <th class="px-5 py-4 font-semibold">Qty</th>
            <th class="px-5 py-4 font-semibold">Source</th>
            <th class="px-5 py-4 font-semibold">By</th>
            <th class="px-5 py-4 font-semibold">Reason</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-black/10 dark:divide-white/10">
          @forelse($movements as $m)
            <tr class="hover:bg-black/[0.03] dark:hover:bg-white/5">
              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">
                {{ $m->moved_at?->format('Y-m-d H:i') }}
              </td>

              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">
                {{ $m->doc_no ?? '-' }}
              </td>

              <td class="px-5 py-4">
                <div class="font-semibold text-slate-900 dark:text-white">
                  {{ $m->item?->name ?? '-' }}
                </div>
                <div class="text-xs text-slate-500">
                  {{ $m->item?->sku ?? '' }}
                </div>
              </td>

              {{-- Type badge --}}
              <td class="px-5 py-4">
                @php($t = strtolower($m->type ?? ''))
                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                  @if($t==='in') bg-emerald-500/10 text-emerald-700 ring-1 ring-emerald-500/20
                  @elseif($t==='out') bg-rose-500/10 text-rose-700 ring-1 ring-rose-500/20
                  @else bg-amber-500/10 text-amber-700 ring-1 ring-amber-500/20
                  @endif
                ">
                  {{ strtoupper($t ?: '-') }}
                </span>
              </td>

              <td class="px-5 py-4 font-semibold text-slate-900 dark:text-white">
                {{ (int)$m->qty }}
              </td>

              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">
                {{ strtoupper($m->source ?? '-') }}
              </td>

              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">
                {{ $m->creator?->name ?? '-' }}
              </td>

              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">
                {{ $m->reason ?? '-' }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="px-5 py-8 text-center text-slate-500 dark:text-slate-300">
                No stock movements found.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Pagination --}}
    <div class="p-5">
      {{ $movements->links() }}
    </div>

  </div>
</div>
@endsection
