@extends('layouts.app')
@section('title','Purchase Order')
@section('subtitle','Purchase')

@section('content')
<div class="space-y-6">

  @if(session('success'))
    <div class="rounded-2xl bg-emerald-500/10 ring-1 ring-emerald-500/20 px-4 py-3 text-emerald-800">
      {{ session('success') }}
    </div>
  @endif
  @if(session('error'))
    <div class="rounded-2xl bg-rose-500/10 ring-1 ring-rose-500/20 px-4 py-3 text-rose-800">
      {{ session('error') }}
    </div>
  @endif

  <div class="card rounded-[2rem] p-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
      <div>
        <div class="text-sm text-slate-500">PO NO</div>
        <div class="text-xl font-bold text-slate-900 dark:text-white">{{ $purchase->po_no }}</div>
        <div class="mt-1 text-sm text-slate-600 dark:text-slate-300">
          Supplier: <span class="font-semibold">{{ $purchase->supplier->name }}</span>
        </div>
        <div class="text-xs text-slate-500">Created by: {{ $purchase->creator?->name ?? '-' }}</div>
      </div>

      <div class="flex items-center gap-2">
        <span class="rounded-xl px-3 py-1 text-xs font-semibold ring-1
          {{ $purchase->status==='received'
            ? 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-200 ring-emerald-500/20'
            : 'bg-slate-500/10 text-slate-700 dark:text-slate-200 ring-white/10' }}">
          {{ strtoupper($purchase->status) }}
        </span>

        @if($purchase->status==='draft')
          <form method="POST" action="{{ route('purchases.receive',$purchase) }}" onsubmit="return confirm('Receive stock now? This will increase item qty.')">
            @csrf
            <button class="rounded-2xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
              Receive Stock
            </button>
          </form>
        @else
          <a href="{{ route('purchases.receipt',$purchase) }}"
             class="rounded-2xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
            View Receipt
          </a>
        @endif
      </div>
    </div>

    <div class="mt-6 overflow-x-auto">
      <table class="min-w-full text-left text-sm">
        <thead class="text-xs uppercase text-slate-600 dark:text-slate-300">
          <tr class="border-b border-black/10 dark:border-white/10">
            <th class="py-3 pr-4">Item</th>
            <th class="py-3 pr-4">Qty</th>
            <th class="py-3 pr-4">Unit Cost</th>
            <th class="py-3 text-right">Total</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-black/10 dark:divide-white/10">
          @foreach($purchase->lines as $l)
            <tr>
              <td class="py-3 pr-4 font-medium text-slate-900 dark:text-white">
                {{ $l->item->name }} <span class="text-xs text-slate-500">({{ $l->item->sku }})</span>
              </td>
              <td class="py-3 pr-4 text-slate-700 dark:text-slate-200">{{ $l->qty }}</td>
              <td class="py-3 pr-4 text-slate-700 dark:text-slate-200">{{ number_format($l->unit_cost,2) }}</td>
              <td class="py-3 text-right text-slate-900 dark:text-white">{{ number_format($l->line_total,2) }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-6 grid sm:grid-cols-2 gap-4">
      <div class="text-sm text-slate-600 dark:text-slate-300">
        <div class="font-semibold text-slate-900 dark:text-white">Note</div>
        <div class="mt-1">{{ $purchase->note ?: '—' }}</div>
      </div>

      <div class="rounded-2xl bg-black/[0.03] dark:bg-white/5 ring-1 ring-black/10 dark:ring-white/10 p-4 text-sm">
        <div class="flex justify-between"><span>Subtotal</span><span>{{ number_format($purchase->subtotal,2) }} {{ $purchase->currency }}</span></div>
        <div class="flex justify-between"><span>Discount</span><span>- {{ number_format($purchase->discount_amount,2) }}</span></div>
        <div class="flex justify-between"><span>VAT ({{ $purchase->vat_percent }}%)</span><span>{{ number_format($purchase->vat_amount,2) }}</span></div>
        <div class="mt-2 pt-2 border-t border-black/10 dark:border-white/10 flex justify-between font-bold">
          <span>Grand Total</span><span>{{ number_format($purchase->grand_total,2) }}</span>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
