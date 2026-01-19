@extends('layouts.app')
@section('title','Transaction')
@section('subtitle','Invoice / Receipt')

@section('content')
@php($boxed = true)

<div class="card rounded-[2rem] overflow-hidden">
  <div class="p-6 border-b border-black/10 flex items-start justify-between gap-4">
    <div>
      <h1 class="text-xl font-semibold text-slate-900">
        {{ $transaction->direction === 'out' ? 'Invoice' : 'Receipt' }}
      </h1>
      <p class="mt-1 text-sm text-slate-600">
        Doc: <span class="font-semibold">{{ $transaction->doc_no ?? $transaction->id }}</span>
        • Module: {{ strtoupper(str_replace('_',' ', $transaction->module ?? '-')) }}
      </p>
    </div>

    <div class="flex gap-2">
      <a href="{{ route('transactions.pdf', $transaction) }}"
        class="rounded-2xl bg-[color:var(--brand)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90">
        Export PDF
      </a>

      <a href="{{ route('transactions.index') }}"
        class="rounded-2xl bg-black/[0.03] px-4 py-2 text-sm ring-1 ring-black/10 hover:bg-black/[0.06]">
        Back
      </a>
    </div>
  </div>

  <div class="p-6 space-y-5">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="rounded-2xl bg-black/[0.03] ring-1 ring-black/10 p-4">
        <div class="text-xs text-slate-500">Date</div>
        <div class="mt-1 font-semibold text-slate-900">
          {{ $transaction->transacted_at?->format('Y-m-d H:i') ?? '-' }}
        </div>
      </div>

      <div class="rounded-2xl bg-black/[0.03] ring-1 ring-black/10 p-4">
        <div class="text-xs text-slate-500">Party</div>
        <div class="mt-1 font-semibold text-slate-900">
          @if($transaction->supplier) Supplier: {{ $transaction->supplier->name }}
          @elseif($transaction->customer) Customer: {{ $transaction->customer->name }}
          @else -
          @endif
        </div>
      </div>

      <div class="rounded-2xl bg-black/[0.03] ring-1 ring-black/10 p-4">
        <div class="text-xs text-slate-500">Direction</div>
        <div class="mt-1">
          <span class="rounded-xl px-2.5 py-1 text-xs font-semibold ring-1
            {{ $transaction->direction === 'in'
                ? 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20'
                : 'bg-rose-500/10 text-rose-700 ring-rose-500/20' }}">
            {{ strtoupper($transaction->direction) }}
          </span>
        </div>
      </div>
    </div>

    <div class="rounded-2xl overflow-hidden ring-1 ring-black/10">
      <table class="min-w-full text-left text-sm">
        <thead class="text-xs uppercase tracking-wide text-slate-600 bg-black/[0.02]">
          <tr>
            <th class="px-5 py-4 font-semibold">Item</th>
            <th class="px-5 py-4 font-semibold">Qty</th>
            <th class="px-5 py-4 font-semibold">{{ $transaction->direction === 'out' ? 'Unit Price' : 'Unit Cost' }}</th>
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
              <td class="px-5 py-4 text-slate-700">{{ (int)($line->qty ?? 0) }}</td>
              <td class="px-5 py-4 text-slate-700">{{ number_format((float)($line->unit_cost ?? 0), 2) }}</td>
              <td class="px-5 py-4 text-right font-semibold text-slate-900">
                {{ number_format((float)($line->line_total ?? ((float)($line->unit_cost ?? 0) * (int)($line->qty ?? 0))), 2) }}
              </td>
            </tr>
          @empty
            <tr>
              <td class="px-5 py-8 text-slate-600" colspan="4">No items.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection