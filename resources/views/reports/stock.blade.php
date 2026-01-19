@extends('layouts.app')
@section('title','Reports')
@section('subtitle','Stock Monthly')

@section('content')
@php($boxed = true)

<div class="space-y-6">

  {{-- Header + month filter --}}
  <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
      <h2 class="text-2xl font-bold text-slate-950 dark:text-white">Stock Monthly Report</h2>
      <p class="text-sm text-slate-600 dark:text-slate-300">
        {{ $start->format('M d, Y') }} → {{ $end->format('M d, Y') }}
      </p>
    </div>

    <form method="GET" class="flex items-center gap-2">
      <input type="month" name="month" value="{{ $month }}"
        class="w-40 rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-2 text-sm ring-1 ring-black/10 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60">
      <button class="rounded-2xl bg-[color:var(--brand)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
        Apply
      </button>
    </form>
  </div>

  {{-- Summary cards --}}
  <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
    <div class="card rounded-[2rem] p-5">
      <div class="text-sm text-slate-600 dark:text-slate-300">Qty IN</div>
      <div class="mt-2 text-3xl font-bold text-slate-950 dark:text-white">{{ $qtyIn }}</div>
    </div>
    <div class="card rounded-[2rem] p-5">
      <div class="text-sm text-slate-600 dark:text-slate-300">Qty OUT</div>
      <div class="mt-2 text-3xl font-bold text-slate-950 dark:text-white">{{ $qtyOut }}</div>
    </div>
    <div class="card rounded-[2rem] p-5">
      <div class="text-sm text-slate-600 dark:text-slate-300">Adjust</div>
      <div class="mt-2 text-3xl font-bold text-slate-950 dark:text-white">{{ $qtyAdjust }}</div>
    </div>
    <div class="card rounded-[2rem] p-5">
      <div class="text-sm text-slate-600 dark:text-slate-300">Expense</div>
      <div class="mt-2 text-2xl font-bold text-slate-950 dark:text-white">{{ number_format($valueIn,2) }}</div>
    </div>
    <div class="card rounded-[2rem] p-5">
      <div class="text-sm text-slate-600 dark:text-slate-300">Revenue</div>
      <div class="mt-2 text-2xl font-bold text-slate-950 dark:text-white">{{ number_format($valueOut,2) }}</div>
    </div>
  </div>

  {{-- Daily table --}}
  <div class="card rounded-[2rem] overflow-hidden">
    <div class="p-5 border-b border-black/10 dark:border-white/10">
      <h3 class="font-semibold text-slate-900 dark:text-white">Daily Summary</h3>
    </div>
    <div class="overflow-x-auto">
      <table class="min-w-full text-left text-sm">
        <thead class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
          <tr class="border-b border-black/10 dark:border-white/10">
            <th class="px-5 py-4 font-semibold">Date</th>
            <th class="px-5 py-4 font-semibold">IN</th>
            <th class="px-5 py-4 font-semibold">OUT</th>
            <th class="px-5 py-4 font-semibold">Adjust</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-black/10 dark:divide-white/10">
          @forelse($daily as $d)
            <tr class="hover:bg-black/[0.03] dark:hover:bg-white/5">
              <td class="px-5 py-4 font-semibold text-slate-900 dark:text-white">{{ $d->d }}</td>
              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ (int)$d->qty_in }}</td>
              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ (int)$d->qty_out }}</td>
              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ (int)$d->qty_adjust }}</td>
            </tr>
          @empty
            <tr><td colspan="4" class="px-5 py-6 text-slate-600 dark:text-slate-300">No data.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- Top tables --}}
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
    <div class="card rounded-[2rem] overflow-hidden">
      <div class="p-5 border-b border-black/10 dark:border-white/10">
        <h3 class="font-semibold text-slate-900 dark:text-white">Top IN Items</h3>
      </div>
      <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
          <thead class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
            <tr class="border-b border-black/10 dark:border-white/10">
              <th class="px-5 py-4 font-semibold">Item</th>
              <th class="px-5 py-4 font-semibold">Qty</th>
              <th class="px-5 py-4 font-semibold">Amount</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-black/10 dark:divide-white/10">
            @forelse($topIn as $r)
              <tr>
                <td class="px-5 py-4 font-medium text-slate-900 dark:text-white">
                  {{ $r->name }} <span class="text-xs text-slate-500">({{ $r->sku }})</span>
                </td>
                <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ (int)$r->qty }}</td>
                <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ number_format((float)$r->amount,2) }}</td>
              </tr>
            @empty
              <tr><td colspan="3" class="px-5 py-6 text-slate-600 dark:text-slate-300">No IN items.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="card rounded-[2rem] overflow-hidden">
      <div class="p-5 border-b border-black/10 dark:border-white/10">
        <h3 class="font-semibold text-slate-900 dark:text-white">Top OUT Items</h3>
      </div>
      <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
          <thead class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
            <tr class="border-b border-black/10 dark:border-white/10">
              <th class="px-5 py-4 font-semibold">Item</th>
              <th class="px-5 py-4 font-semibold">Qty</th>
              <th class="px-5 py-4 font-semibold">Amount</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-black/10 dark:divide-white/10">
            @forelse($topOut as $r)
              <tr>
                <td class="px-5 py-4 font-medium text-slate-900 dark:text-white">
                  {{ $r->name }} <span class="text-xs text-slate-500">({{ $r->sku }})</span>
                </td>
                <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ (int)$r->qty }}</td>
                <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ number_format((float)$r->amount,2) }}</td>
              </tr>
            @empty
              <tr><td colspan="3" class="px-5 py-6 text-slate-600 dark:text-slate-300">No OUT items.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- Recent movements --}}
  <div class="card rounded-[2rem] overflow-hidden">
    <div class="p-5 border-b border-black/10 dark:border-white/10">
      <h3 class="font-semibold text-slate-900 dark:text-white">Recent Movements (This Month)</h3>
    </div>
    <div class="overflow-x-auto">
      <table class="min-w-full text-left text-sm">
        <thead class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
          <tr class="border-b border-black/10 dark:border-white/10">
            <th class="px-5 py-4 font-semibold">Date</th>
            <th class="px-5 py-4 font-semibold">Item</th>
            <th class="px-5 py-4 font-semibold">Type</th>
            <th class="px-5 py-4 font-semibold">Qty</th>
            <th class="px-5 py-4 font-semibold">Doc</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-black/10 dark:divide-white/10">
          @forelse($recent as $m)
            <tr>
              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ $m->moved_at?->format('Y-m-d H:i') }}</td>
              <td class="px-5 py-4 font-medium text-slate-900 dark:text-white">{{ $m->item?->name ?? '-' }}</td>
              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ strtoupper($m->type) }}</td>
              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ (int)$m->qty }}</td>
              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ $m->doc_no ?? '-' }}</td>
            </tr>
          @empty
            <tr><td colspan="5" class="px-5 py-6 text-slate-600 dark:text-slate-300">No movements.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection
