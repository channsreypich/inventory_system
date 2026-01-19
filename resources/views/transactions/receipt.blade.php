@extends('layouts.app')
@section('title','Receipt')
@section('subtitle','Purchase Document')

@section('content')
@php($boxed = true)

@php
  $currency = $transaction->currency ?? 'USD';
  $fmt = fn($n) => number_format((float)$n, 2);
@endphp

<div class="card rounded-[2rem] overflow-hidden">
  {{-- Header --}}
  <div class="p-6 border-b border-black/10 flex items-start justify-between gap-4">
    <div>
      <h1 class="text-xl font-semibold text-slate-900">Receipt</h1>
      <p class="mt-1 text-sm text-slate-600">
        Doc: <span class="font-semibold">{{ $transaction->doc_no ?? $transaction->id }}</span>
      </p>
      <p class="mt-1 text-xs text-slate-500">
        Created by: <span class="font-semibold text-slate-700">{{ $transaction->creator?->name ?? '-' }}</span>
      </p>
    </div>

    <div class="flex gap-2">
      <a href="{{ route('transactions.pdf', $transaction) }}"
         class="rounded-2xl bg-[color:var(--brand)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
        Export PDF
      </a>

      <a href="{{ route('transactions.index', ['tab' => 'purchase']) }}"
         class="rounded-2xl bg-black/[0.03] px-4 py-2 text-sm ring-1 ring-black/10 hover:bg-black/[0.06]">
        Back
      </a>
    </div>
  </div>

  <div class="p-6 space-y-5">
    {{-- Top info --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
      {{-- Supplier --}}
      <div class="rounded-2xl bg-black/[0.03] p-4 ring-1 ring-black/10">
        <p class="text-xs text-slate-500">Supplier</p>
        <p class="mt-1 font-semibold text-slate-900">
          {{ $transaction->supplier?->name ?? '-' }}
        </p>
        @if(!empty($transaction->supplier?->code))
          <p class="text-xs text-slate-500 mt-1">
            Code: {{ $transaction->supplier->code }}
          </p>
        @endif
      </div>

      {{-- Meta --}}
      <div class="rounded-2xl bg-black/[0.03] p-4 ring-1 ring-black/10">
        <p class="text-xs text-slate-500">Date</p>
        <p class="mt-1 font-semibold text-slate-900">
          {{ $transaction->transacted_at?->format('Y-m-d H:i') ?? '-' }}
        </p>

        <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
          <div class="text-slate-500">Module</div>
          <div class="text-slate-700 font-semibold text-right">
            {{ strtoupper(str_replace('_',' ', $transaction->module ?? '-')) }}
          </div>

          <div class="text-slate-500">Currency</div>
          <div class="text-slate-700 font-semibold text-right">
            {{ $currency }}
          </div>
        </div>
      </div>

      {{-- Reference/Note --}}
      <div class="rounded-2xl bg-black/[0.03] p-4 ring-1 ring-black/10">
        <p class="text-xs text-slate-500">Reference</p>
        <p class="mt-1 font-semibold text-slate-900">
          {{ $transaction->reference ?: '-' }}
        </p>

        <p class="text-xs text-slate-500 mt-3">Memo</p>
        <p class="mt-1 text-sm text-slate-700">
          {{ $transaction->note ?: '-' }}
        </p>
      </div>
    </div>

    {{-- Lines --}}
    <div class="rounded-2xl overflow-hidden ring-1 ring-black/10">
      <table class="min-w-full text-left text-sm">
        <thead class="text-xs uppercase tracking-wide text-slate-600 bg-black/[0.02]">
          <tr>
            <th class="px-5 py-4 font-semibold">Item</th>
            <th class="px-5 py-4 font-semibold">Qty</th>
            <th class="px-5 py-4 font-semibold">Unit Cost</th>
            <th class="px-5 py-4 font-semibold text-right">Line Total</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-black/10">
          @forelse($transaction->lines as $line)
            <tr>
              <td class="px-5 py-4 font-medium text-slate-900">
                {{ $line->item?->name ?? '-' }}
                @if(!empty($line->item?->sku))
                  <span class="text-xs text-slate-500">({{ $line->item->sku }})</span>
                @endif
              </td>

              <td class="px-5 py-4 text-slate-700">
                {{ (int)($line->qty ?? 0) }}
              </td>

              <td class="px-5 py-4 text-slate-700">
                {{ $fmt($line->unit_cost ?? 0) }}
              </td>

              <td class="px-5 py-4 font-semibold text-slate-900 text-right">
                {{ $fmt($line->line_total ?? ((float)($line->unit_cost ?? 0) * (int)($line->qty ?? 0))) }}
              </td>
            </tr>
          @empty
            <tr>
              <td class="px-5 py-4 text-slate-600" colspan="4">
                No items.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Totals --}}
    <div class="flex justify-end">
      <div class="w-full sm:w-[420px] rounded-[2rem] bg-black/[0.03] p-5 ring-1 ring-black/10 space-y-2">
        <div class="flex items-center justify-between text-sm">
          <span class="text-slate-600">Subtotal</span>
          <span class="font-semibold text-slate-900">{{ $fmt($transaction->subtotal ?? 0) }} {{ $currency }}</span>
        </div>

        <div class="flex items-center justify-between text-sm">
          <span class="text-slate-600">
            Discount
            @if(($transaction->discount_type ?? 'amount') === 'percent')
              <span class="text-xs text-slate-500">({{ $transaction->discount_value ?? 0 }}%)</span>
            @endif
          </span>
          <span class="font-semibold text-slate-900">- {{ $fmt($transaction->discount_amount ?? 0) }} {{ $currency }}</span>
        </div>

        <div class="flex items-center justify-between text-sm">
          <span class="text-slate-600">
            VAT <span class="text-xs text-slate-500">({{ $transaction->vat_percent ?? 0 }}%)</span>
          </span>
          <span class="font-semibold text-slate-900">{{ $fmt($transaction->vat_amount ?? 0) }} {{ $currency }}</span>
        </div>

        <div class="pt-3 border-t border-black/10 flex items-center justify-between">
          <span class="text-slate-900 font-semibold">Grand Total</span>
          <span class="text-slate-900 font-bold text-lg">
            {{ $fmt($transaction->grand_total ?? 0) }} {{ $currency }}
          </span>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection