@extends('layouts.app')
@section('title','Invoice')
@section('subtitle','Sale Invoice')

@section('content')
@if(session('success'))
  <div class="rounded-2xl bg-emerald-500/10 ring-1 ring-emerald-500/20 px-4 py-3 text-emerald-800 mb-4">
    {{ session('success') }}
  </div>
@endif

<div class="card rounded-[2rem] overflow-hidden">
  <div class="p-5 border-b border-black/10 dark:border-white/10 flex items-center justify-between">
    <div>
      <div class="text-xs text-slate-500">INVOICE</div>
      <div class="text-xl font-bold text-slate-900 dark:text-white">{{ $sale->doc_no }}</div>
      <div class="text-sm text-slate-600 dark:text-slate-300">
        {{ $sale->sold_at?->format('Y-m-d H:i') }}
      </div>
    </div>
    <div class="flex gap-2">
      <a href="{{ route('sales.index') }}"
         class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-2 text-sm ring-1 ring-black/10 dark:ring-white/10 hover:bg-black/[0.06] dark:hover:bg-white/10">
        Back
      </a>
      <a href="{{ route('sales.invoicePdf',$sale) }}"
         class="rounded-2xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
        Download PDF
      </a>
    </div>
  </div>

  <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="card rounded-[2rem] p-4">
      <div class="text-xs text-slate-500">CUSTOMER</div>
      <div class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $sale->customer->name }}</div>
      <div class="text-sm text-slate-600 dark:text-slate-300">{{ $sale->customer->phone ?: '—' }}</div>
      <div class="text-sm text-slate-600 dark:text-slate-300">{{ $sale->customer->email ?: '—' }}</div>
      <div class="text-sm text-slate-600 dark:text-slate-300 mt-2">{{ $sale->customer->address ?: '—' }}</div>
    </div>

    <div class="card rounded-[2rem] p-4">
      <div class="text-xs text-slate-500">AUTHORIZED BY</div>
      <div class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $sale->creator?->name ?? '—' }}</div>

      <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
        <div>
          <div class="text-xs text-slate-500">Currency</div>
          <div class="font-semibold">{{ $sale->currency }}</div>
        </div>
        <div>
          <div class="text-xs text-slate-500">Reference</div>
          <div class="font-semibold">{{ $sale->reference ?: '—' }}</div>
        </div>
      </div>

      <div class="mt-3 text-sm text-slate-600 dark:text-slate-300">
        {{ $sale->note ?: '' }}
      </div>
    </div>
  </div>

  <div class="px-5 pb-5">
    <div class="overflow-x-auto card rounded-[2rem] overflow-hidden">
      <table class="min-w-full text-left text-sm">
        <thead class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
          <tr class="border-b border-black/10 dark:border-white/10">
            <th class="px-5 py-4 font-semibold">Item</th>
            <th class="px-5 py-4 font-semibold">Qty</th>
            <th class="px-5 py-4 font-semibold">Unit Price</th>
            <th class="px-5 py-4 font-semibold text-right">Total</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-black/10 dark:divide-white/10">
          @foreach($sale->lines as $ln)
            <tr>
              <td class="px-5 py-4 font-medium text-slate-900 dark:text-white">
                {{ $ln->item->name }} <span class="text-xs text-slate-500">({{ $ln->item->sku }})</span>
              </td>
              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ $ln->qty }}</td>
              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ number_format((float)$ln->unit_price,2) }}</td>
              <td class="px-5 py-4 text-right text-slate-700 dark:text-slate-200">{{ number_format((float)$ln->line_total,2) }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>

      <div class="p-5 border-t border-black/10 dark:border-white/10">
        <div class="flex justify-end">
          <div class="w-full sm:w-96 space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-slate-600 dark:text-slate-300">Subtotal</span><span class="font-semibold">{{ $sale->currency }} {{ number_format((float)$sale->subtotal,2) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-600 dark:text-slate-300">Discount</span><span class="font-semibold">- {{ $sale->currency }} {{ number_format((float)$sale->discount_amount,2) }}</span></div>
            <div class="flex justify-between"><span class="text-slate-600 dark:text-slate-300">VAT</span><span class="font-semibold">{{ $sale->currency }} {{ number_format((float)$sale->vat_amount,2) }}</span></div>
            <div class="flex justify-between text-base"><span class="font-bold">Grand Total</span><span class="font-bold">{{ $sale->currency }} {{ number_format((float)$sale->grand_total,2) }}</span></div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
