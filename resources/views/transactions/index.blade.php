{{-- resources/views/purchases/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Purchase Orders')
@section('subtitle', 'List of Purchase Orders')

@section('content')
@php($boxed = true)

<div class="space-y-6">

  @if(session('success'))
    <div class="rounded-2xl bg-emerald-500/10 ring-1 ring-emerald-500/20 px-4 py-3 text-emerald-800">
      {{ session('success') }}
    </div>
  @endif

  <div class="card rounded-[2rem] overflow-hidden">
    <div class="p-6 border-b border-black/10">
      <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
          <h1 class="text-xl font-semibold text-slate-900">Purchase Orders</h1>
          <p class="mt-1 text-sm text-slate-600">Manage purchase orders.</p>
        </div>

        <a href="{{ route('purchases.create') }}"
          class="rounded-2xl bg-[color:var(--brand)] px-5 py-2.5 text-sm font-semibold text-white hover:opacity-90">
          New Purchase Order
        </a>
      </div>

      {{-- Filters --}}
      <form class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-3">
        <div>
          <label class="text-xs text-slate-500">Search</label>
          <input name="q" value="{{ $q }}"
            placeholder="PO No / supplier..."
            class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none"/>
        </div>

        <div>
          <label class="text-xs text-slate-500">Status</label>
          <select name="status"
            class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none">
            <option value="">All</option>
            <option value="draft" @selected($status === 'draft')>DRAFT</option>
            <option value="received" @selected($status === 'received')>RECEIVED</option>
          </select>
        </div>

        <div class="flex items-end justify-end gap-2">
          <a href="{{ route('purchases.index') }}"
            class="rounded-2xl bg-black/[0.03] px-5 py-3 text-sm ring-1 ring-black/10 hover:bg-black/[0.06]">
            Reset
          </a>
          <button
            class="rounded-2xl bg-[color:var(--brand)] px-6 py-3 text-sm font-semibold text-white hover:opacity-90">
            Apply
          </button>
        </div>
      </form>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full text-left text-sm">
        <thead class="text-xs uppercase tracking-wide text-slate-600">
          <tr class="border-b border-black/10">
            <th class="px-6 py-4 font-semibold">PO No</th>
            <th class="px-6 py-4 font-semibold">Supplier</th>
            <th class="px-6 py-4 font-semibold">Status</th>
            <th class="px-6 py-4 font-semibold">Subtotal</th>
            <th class="px-6 py-4 font-semibold">Grand Total</th>
            <th class="px-6 py-4 font-semibold">Ordered At</th>
            <th class="px-6 py-4 font-semibold">Action</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-black/10">
          @forelse($orders as $o)
            <tr class="hover:bg-black/[0.03]">
              <td class="px-6 py-4 font-medium text-slate-900">{{ $o->po_no }}</td>
              <td class="px-6 py-4 text-slate-700">{{ $o->supplier?->name ?? '-' }}</td>
              <td class="px-6 py-4">
                <span class="rounded-xl px-2.5 py-1 text-xs font-semibold ring-1
                  {{ $o->status === 'received'
                      ? 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20'
                      : 'bg-slate-500/10 text-slate-700 ring-slate-500/20' }}">
                  {{ strtoupper($o->status) }}
                </span>
              </td>
              <td class="px-6 py-4 text-slate-700">{{ number_format($o->subtotal, 2) }} {{ $o->currency }}</td>
              <td class="px-6 py-4 text-slate-700">{{ number_format($o->grand_total, 2) }} {{ $o->currency }}</td>
              <td class="px-6 py-4 text-slate-700">{{ optional($o->ordered_at)->format('Y-m-d H:i') ?? '-' }}</td>
              <td class="px-6 py-4 flex gap-2">
                <a href="{{ route('purchases.show', $o) }}"
                  class="rounded-xl bg-black/[0.03] px-3 py-2 text-xs ring-1 ring-black/10 hover:bg-black/[0.06]">
                  View
                </a>

                @if($o->status === 'draft')
                  <form action="{{ route('purchases.receive', $o) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                      class="rounded-xl bg-emerald-500/10 px-3 py-2 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-500/20 hover:bg-emerald-500/20">
                      Receive
                    </button>
                  </form>
                @else
                  <a href="{{ route('purchases.receipt', $o) }}"
                    class="rounded-xl bg-emerald-500/10 px-3 py-2 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-500/20 hover:bg-emerald-500/20">
                    Receipt
                  </a>

                  <a href="{{ route('purchases.receiptPdf', $o) }}"
                    class="rounded-xl bg-black/[0.03] px-3 py-2 text-xs ring-1 ring-black/10 hover:bg-black/[0.06]">
                    PDF
                  </a>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td class="px-6 py-10 text-slate-600" colspan="7">
                No purchase orders found.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="p-6">
      {{ $orders->links() }}
    </div>
  </div>
</div>
@endsection
