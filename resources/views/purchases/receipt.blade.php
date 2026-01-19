{{-- resources/views/purchases/receipt.blade.php --}}
@extends('layouts.app')
@section('title','Receipt')
@section('subtitle','Purchase Receipt')

@section('content')
@php($boxed = true)

<div class="space-y-6">

  @if(session('success'))
    <div class="rounded-2xl bg-emerald-500/10 ring-1 ring-emerald-500/20 px-4 py-3 text-emerald-800">
      {{ session('success') }}
    </div>
  @endif

  <div class="card rounded-[2rem] overflow-hidden">
    {{-- Header --}}
    <div class="p-6 border-b border-black/10 dark:border-white/10 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div class="min-w-0">
        <div class="inline-flex items-center gap-2 rounded-full bg-black/[0.03] dark:bg-white/5 px-3 py-1 text-xs ring-1 ring-black/10 dark:ring-white/10">
          <span class="h-2 w-2 rounded-full {{ ($purchase->status ?? '') === 'received' ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
          <span class="text-slate-700 dark:text-slate-200 font-semibold">
            {{ strtoupper($purchase->status ?? 'N/A') }}
          </span>
        </div>

        <h1 class="mt-3 text-xl sm:text-2xl font-bold text-slate-900 dark:text-white truncate">
          Goods Receipt — {{ $purchase->po_no }}
        </h1>

        <div class="mt-1 text-sm text-slate-600 dark:text-slate-300">
          Ordered: <span class="font-semibold text-slate-900 dark:text-white">{{ $purchase->received_at?->format('Y-m-d H:i') ?? '-' }}</span>
          <span class="mx-2 opacity-40">•</span>
          Received: <span class="font-semibold text-slate-900 dark:text-white">{{ $purchase->ordered_at?->format('Y-m-d H:i') ?? '-' }}</span>
        </div>
      </div>

      <div class="flex flex-wrap gap-2">
        <a href="{{ route('purchases.index') }}"
           class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-2 text-sm ring-1 ring-black/10 dark:ring-white/10 hover:bg-black/[0.06] dark:hover:bg-white/10">
          Back
        </a>

        <a href="{{ route('purchases.receiptPdf', $purchase) }}"
           class="rounded-2xl bg-[color:var(--brand)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
          Download PDF
        </a>
      </div>
    </div>

    {{-- Info cards --}}
    <div class="p-6 grid grid-cols-1 lg:grid-cols-3 gap-4">
      {{-- Supplier --}}
      <div class="rounded-[1.5rem] bg-black/[0.03] dark:bg-white/5 p-5 ring-1 ring-black/10 dark:ring-white/10">
        <div class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-300">Supplier</div>
        <div class="mt-2 text-lg font-semibold text-slate-900 dark:text-white">
          {{ $purchase->supplier?->name ?? '—' }}
        </div>
        <div class="mt-2 text-sm text-slate-600 dark:text-slate-300 space-y-1">
          <div><span class="text-slate-500 dark:text-slate-400">Phone:</span> {{ $purchase->supplier?->phone ?? '—' }}</div>
          <div><span class="text-slate-500 dark:text-slate-400">Email:</span> {{ $purchase->supplier?->email ?? '—' }}</div>
          <div class="pt-1"><span class="text-slate-500 dark:text-slate-400">Address:</span> {{ $purchase->supplier?->address ?? '—' }}</div>
        </div>
      </div>

      {{-- Authorized --}}
      <div class="rounded-[1.5rem] bg-black/[0.03] dark:bg-white/5 p-5 ring-1 ring-black/10 dark:ring-white/10">
        <div class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-300">Authorized By</div>
        <div class="mt-2 text-lg font-semibold text-slate-900 dark:text-white">
          {{ $purchase->creator?->name ?? '—' }}
        </div>

        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
          <div class="rounded-2xl bg-white/60 dark:bg-slate-950/40 p-3 ring-1 ring-black/10 dark:ring-white/10">
            <div class="text-xs text-slate-500 dark:text-slate-400">Currency</div>
            <div class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $purchase->currency ?? '—' }}</div>
          </div>
          <div class="rounded-2xl bg-white/60 dark:bg-slate-950/40 p-3 ring-1 ring-black/10 dark:ring-white/10">
            <div class="text-xs text-slate-500 dark:text-slate-400">Items</div>
            <div class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $purchase->lines?->count() ?? 0 }}</div>
          </div>
        </div>
      </div>

      {{-- Totals quick --}}
      <div class="rounded-[1.5rem] bg-black/[0.03] dark:bg-white/5 p-5 ring-1 ring-black/10 dark:ring-white/10">
        <div class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-300">Summary</div>

        <div class="mt-3 space-y-2 text-sm">
          <div class="flex justify-between">
            <span class="text-slate-600 dark:text-slate-300">Subtotal</span>
            <span class="font-semibold text-slate-900 dark:text-white">
              {{ $purchase->currency }} {{ number_format((float)$purchase->subtotal, 2) }}
            </span>
          </div>

          <div class="flex justify-between">
            <span class="text-slate-600 dark:text-slate-300">
              Discount
              @if(($purchase->discount_type ?? null) === 'percent')
                ({{ number_format((float)$purchase->discount_value, 2) }}%)
              @endif
            </span>
            <span class="font-semibold text-slate-900 dark:text-white">
              - {{ $purchase->currency }} {{ number_format((float)$purchase->discount_amount, 2) }}
            </span>
          </div>

          <div class="flex justify-between">
            <span class="text-slate-600 dark:text-slate-300">
              VAT ({{ number_format((float)$purchase->vat_percent, 2) }}%)
            </span>
            <span class="font-semibold text-slate-900 dark:text-white">
              {{ $purchase->currency }} {{ number_format((float)$purchase->vat_amount, 2) }}
            </span>
          </div>

          <div class="border-t border-black/10 dark:border-white/10 pt-3 flex justify-between text-base">
            <span class="font-bold text-slate-900 dark:text-white">Grand Total</span>
            <span class="font-bold text-slate-900 dark:text-white">
              {{ $purchase->currency }} {{ number_format((float)$purchase->grand_total, 2) }}
            </span>
          </div>
        </div>
      </div>
    </div>

    {{-- Items table --}}
    <div class="px-6 pb-6">
      <div class="overflow-x-auto rounded-[1.5rem] ring-1 ring-black/10 dark:ring-white/10 bg-white/60 dark:bg-slate-950/40">
        <table class="min-w-full text-left text-sm">
          <thead class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
            <tr class="border-b border-black/10 dark:border-white/10">
              <th class="px-5 py-4 font-semibold">#</th>
              <th class="px-5 py-4 font-semibold">Item</th>
              <th class="px-5 py-4 font-semibold">SKU</th>
              <th class="px-5 py-4 font-semibold text-right">Qty</th>
              <th class="px-5 py-4 font-semibold text-right">Unit Cost</th>
              <th class="px-5 py-4 font-semibold text-right">Line Total</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-black/10 dark:divide-white/10">
            @foreach($purchase->lines as $i => $ln)
              <tr class="hover:bg-black/[0.03] dark:hover:bg-white/5">
                <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ $i+1 }}</td>
                <td class="px-5 py-4 font-medium text-slate-900 dark:text-white">
                  {{ $ln->item?->name ?? '-' }}
                </td>
                <td class="px-5 py-4 text-slate-600 dark:text-slate-300">
                  {{ $ln->item?->sku ?? '-' }}
                </td>
                <td class="px-5 py-4 text-right text-slate-700 dark:text-slate-200">
                  {{ (int)$ln->qty }}
                </td>
                <td class="px-5 py-4 text-right text-slate-700 dark:text-slate-200">
                  {{ number_format((float)$ln->unit_cost, 2) }}
                </td>
                <td class="px-5 py-4 text-right font-semibold text-slate-900 dark:text-white">
                  {{ number_format((float)$ln->line_total, 2) }}
                </td>
              </tr>
            @endforeach

            @if(($purchase->lines?->count() ?? 0) === 0)
              <tr>
                <td colspan="6" class="px-5 py-10 text-slate-600 dark:text-slate-300 text-center">
                  No items.
                </td>
              </tr>
            @endif
          </tbody>
        </table>
      </div>

      {{-- Note --}}
      @if($purchase->note)
        <div class="mt-4 rounded-[1.5rem] bg-black/[0.03] dark:bg-white/5 p-5 ring-1 ring-black/10 dark:ring-white/10">
          <div class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-300">Note</div>
          <div class="mt-2 text-sm text-slate-800 dark:text-slate-200 whitespace-pre-line">
            {{ $purchase->note }}
          </div>
        </div>
      @endif
    </div>

  </div>
</div>
@endsection
