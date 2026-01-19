{{-- resources/views/sales/invoice.blade.php --}}
@extends('layouts.app')
@section('title','Invoice')
@section('subtitle','Sale Invoice')

@section('content')
@php($boxed = true)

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

  {{-- Top actions --}}
  <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
    <div class="flex items-center gap-2">
      <a href="{{ route('sales.index') }}"
         class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-2 text-sm ring-1 ring-black/10 dark:ring-white/10 hover:bg-black/[0.06] dark:hover:bg-white/10">
        ← Back
      </a>

      <a href="{{ route('sales.show',$sale) }}"
         class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-2 text-sm ring-1 ring-black/10 dark:ring-white/10 hover:bg-black/[0.06] dark:hover:bg-white/10">
        View Order
      </a>
    </div>

    <div class="flex flex-wrap items-center gap-2">
      @if($sale->status === 'draft')
        <form action="{{ route('sales.invoice',$sale) }}" method="POST">
          @csrf
          <button type="submit"
            class="rounded-2xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500">
            Invoice Now (Deduct Stock)
          </button>
        </form>
      @else
        <a href="{{ route('sales.invoicePdf',$sale) }}"
          class="rounded-2xl bg-[color:var(--brand)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
          Download PDF
        </a>
      @endif
    </div>
  </div>

  {{-- Header card --}}
  <div class="card rounded-[2rem] overflow-hidden">
    <div class="p-6 border-b border-black/10 dark:border-white/10">
      <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
          <div class="text-xs text-slate-500 dark:text-slate-400">INVOICE NO</div>
          <div class="mt-1 text-2xl font-bold text-slate-900 dark:text-white">
            {{ $sale->so_no }}
          </div>

          <div class="mt-2 text-sm text-slate-600 dark:text-slate-300 space-y-1">
            <div>Ordered: <span class="font-semibold text-slate-900 dark:text-white">{{ $sale->ordered_at?->format('Y-m-d H:i') ?? '-' }}</span></div>
            <div>Invoiced: <span class="font-semibold text-slate-900 dark:text-white">{{ $sale->invoiced_at?->format('Y-m-d H:i') ?? '-' }}</span></div>
          </div>
        </div>

        <div class="flex items-center gap-2">
          <span class="rounded-xl px-3 py-1.5 text-xs font-semibold ring-1
            {{ $sale->status === 'invoiced'
              ? 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20'
              : 'bg-slate-500/10 text-slate-700 ring-slate-500/20' }}">
            {{ strtoupper($sale->status) }}
          </span>

          <span class="rounded-xl px-3 py-1.5 text-xs font-semibold ring-1 bg-black/[0.03] dark:bg-white/5 ring-black/10 dark:ring-white/10">
            {{ $sale->currency }}
          </span>
        </div>
      </div>
    </div>

    {{-- Customer / Authorized --}}
    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
      <div class="card rounded-[2rem] p-5">
        <div class="text-xs text-slate-500 dark:text-slate-400">CUSTOMER</div>
        <div class="mt-1 text-lg font-semibold text-slate-900 dark:text-white">
          {{ $sale->customer?->name ?? '—' }}
        </div>

        <div class="mt-3 text-sm text-slate-600 dark:text-slate-300 space-y-1">
          <div>Phone: <span class="font-semibold text-slate-900 dark:text-white">{{ $sale->customer?->phone ?? '—' }}</span></div>
          <div>Email: <span class="font-semibold text-slate-900 dark:text-white">{{ $sale->customer?->email ?? '—' }}</span></div>
          <div>Address: <span class="font-semibold text-slate-900 dark:text-white">{{ $sale->customer?->address ?? '—' }}</span></div>
        </div>
      </div>

      <div class="card rounded-[2rem] p-5">
        <div class="text-xs text-slate-500 dark:text-slate-400">AUTHORIZED BY</div>
        <div class="mt-1 text-lg font-semibold text-slate-900 dark:text-white">
          {{ $sale->creator?->name ?? '—' }}
        </div>

        <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
          <div class="rounded-2xl bg-black/[0.03] dark:bg-white/5 ring-1 ring-black/10 dark:ring-white/10 p-4">
            <div class="text-xs text-slate-500 dark:text-slate-400">Items</div>
            <div class="mt-1 font-semibold text-slate-900 dark:text-white">{{ $sale->lines?->count() ?? 0 }}</div>
          </div>

          <div class="rounded-2xl bg-black/[0.03] dark:bg-white/5 ring-1 ring-black/10 dark:ring-white/10 p-4">
            <div class="text-xs text-slate-500 dark:text-slate-400">Discount</div>
            <div class="mt-1 font-semibold text-slate-900 dark:text-white">
              {{ number_format((float)$sale->discount_amount,2) }}
            </div>
          </div>
        </div>

        @if(!empty($sale->note))
          <div class="mt-4 rounded-2xl bg-black/[0.03] dark:bg-white/5 ring-1 ring-black/10 dark:ring-white/10 p-4 text-sm text-slate-700 dark:text-slate-200">
            <div class="text-xs text-slate-500 dark:text-slate-400 mb-1">NOTE</div>
            {!! nl2br(e($sale->note)) !!}
          </div>
        @endif
      </div>
    </div>

    {{-- Lines --}}
    <div class="px-6 pb-6">
      <div class="overflow-x-auto card rounded-[2rem] overflow-hidden">
        <table class="min-w-full text-left text-sm">
          <thead class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
            <tr class="border-b border-black/10 dark:border-white/10">
              <th class="px-5 py-4 font-semibold w-12">#</th>
              <th class="px-5 py-4 font-semibold">Item</th>
              <th class="px-5 py-4 font-semibold w-36">SKU</th>
              <th class="px-5 py-4 font-semibold w-24 text-right">Qty</th>
              <th class="px-5 py-4 font-semibold w-32 text-right">Unit Price</th>
              <th class="px-5 py-4 font-semibold w-36 text-right">Line Total</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-black/10 dark:divide-white/10">
            @forelse($sale->lines as $i => $ln)
              <tr class="hover:bg-black/[0.03] dark:hover:bg-white/5">
                <td class="px-5 py-4 text-slate-500 dark:text-slate-400">{{ $i + 1 }}</td>

                <td class="px-5 py-4">
                  <div class="font-semibold text-slate-900 dark:text-white">
                    {{ $ln->item?->name ?? '-' }}
                  </div>
                </td>

                <td class="px-5 py-4 text-slate-600 dark:text-slate-300">
                  {{ $ln->item?->sku ?? '-' }}
                </td>

                <td class="px-5 py-4 text-right text-slate-700 dark:text-slate-200">
                  {{ (int)$ln->qty }}
                </td>

                <td class="px-5 py-4 text-right text-slate-700 dark:text-slate-200">
                  {{ number_format((float)$ln->unit_price,2) }}
                </td>

                <td class="px-5 py-4 text-right font-semibold text-slate-900 dark:text-white">
                  {{ number_format((float)$ln->line_total,2) }}
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-5 py-8 text-center text-slate-500 dark:text-slate-400">
                  No items.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>

        {{-- Totals --}}
        <div class="p-6 border-t border-black/10 dark:border-white/10">
          <div class="flex justify-end">
            <div class="w-full sm:w-[420px] space-y-2 text-sm">
              <div class="flex justify-between">
                <span class="text-slate-600 dark:text-slate-300">Subtotal</span>
                <span class="font-semibold text-slate-900 dark:text-white">
                  {{ $sale->currency }} {{ number_format((float)$sale->subtotal,2) }}
                </span>
              </div>

              <div class="flex justify-between">
                <span class="text-slate-600 dark:text-slate-300">Discount</span>
                <span class="font-semibold text-rose-700">
                  - {{ $sale->currency }} {{ number_format((float)$sale->discount_amount,2) }}
                </span>
              </div>

              <div class="flex justify-between">
                <span class="text-slate-600 dark:text-slate-300">VAT ({{ number_format((float)$sale->vat_percent,2) }}%)</span>
                <span class="font-semibold text-emerald-700">
                  {{ $sale->currency }} {{ number_format((float)$sale->vat_amount,2) }}
                </span>
              </div>

              <div class="flex justify-between text-base pt-2 border-t border-black/10 dark:border-white/10">
                <span class="font-bold text-slate-900 dark:text-white">Grand Total</span>
                <span class="font-bold text-slate-900 dark:text-white">
                  {{ $sale->currency }} {{ number_format((float)$sale->grand_total,2) }}
                </span>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>
@endsection
