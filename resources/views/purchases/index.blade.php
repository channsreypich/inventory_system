{{-- resources/views/purchases/index.blade.php --}}
@extends('layouts.app')
@section('title','Purchase Orders')
@section('subtitle','Stock In + Receipts')

@section('content')
@php($boxed = true)

<div class="space-y-6">

  @if(session('success'))
    <div class="rounded-2xl bg-emerald-500/10 ring-1 ring-emerald-500/20 px-4 py-3 text-emerald-800">
      {{ session('success') }}
    </div>
  @endif

  <div class="card rounded-[2rem] overflow-hidden">
    <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between border-b border-black/10 dark:border-white/10">
      <div>
        <h2 class="text-base font-semibold text-slate-900 dark:text-white">Purchase Orders</h2>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Create PO, receive stock, print receipt.</p>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <form method="GET" class="relative">
          <input name="q" value="{{ $q }}"
            class="w-72 rounded-2xl bg-black/[0.03] py-2 px-4 text-sm text-slate-900 dark:text-white placeholder:text-slate-500 ring-1 ring-black/10 dark:ring-white/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60"
            placeholder="Search PO No / supplier..." />
        </form>

        <a href="{{ route('purchases.create') }}"
           class="rounded-2xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
          New Purchase Order
        </a>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full text-left text-sm">
        <thead class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
          <tr class="border-b border-black/10 dark:border-white/10">
            <th class="px-5 py-4 font-semibold">Date</th>
            <th class="px-5 py-4 font-semibold">PO No</th>
            <th class="px-5 py-4 font-semibold">Supplier</th>
            <th class="px-5 py-4 font-semibold">Status</th>
            <th class="px-5 py-4 font-semibold">Total</th>
            <th class="px-5 py-4 font-semibold text-right">Action</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-black/10 dark:divide-white/10">
          @forelse($orders as $o)
            <tr class="hover:bg-black/[0.03] dark:hover:bg-white/5">
              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">
                {{ $o->ordered_at?->format('Y-m-d H:i') ?? '-' }}
              </td>

              <td class="px-5 py-4 font-semibold text-slate-900 dark:text-white">
                {{ $o->po_no }}
              </td>

              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">
                {{ $o->supplier?->name ?? '-' }}
              </td>

              <td class="px-5 py-4">
                <span class="rounded-xl px-2.5 py-1 text-xs font-semibold ring-1
                  {{ $o->status === 'received'
                      ? 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20'
                      : 'bg-slate-500/10 text-slate-700 ring-slate-500/20' }}">
                  {{ strtoupper($o->status) }}
                </span>
              </td>

              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">
                {{ $o->currency }} {{ number_format((float)$o->grand_total, 2) }}
              </td>

              <td class="px-5 py-4">
                <div class="flex justify-end gap-2">
                  <a href="{{ route('purchases.show', $o) }}"
                     class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-3 py-2 text-xs ring-1 ring-black/10 dark:ring-white/10 hover:bg-black/[0.06] dark:hover:bg-white/10">
                    View
                  </a>

                  @if($o->status === 'draft')
                    <form action="{{ route('purchases.receive', $o) }}" method="POST" class="inline">
                      @csrf
                      <button type="submit"
                        class="rounded-2xl bg-emerald-500/10 px-3 py-2 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-500/20 hover:bg-emerald-500/20">
                        Receive
                      </button>
                    </form>
                  @else
                    <a href="{{ route('purchases.receipt', $o) }}"
                       class="rounded-2xl bg-emerald-500/10 px-3 py-2 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-500/20 hover:bg-emerald-500/20">
                      Receipt
                    </a>

                    <a href="{{ route('purchases.receiptPdf', $o) }}"
                       class="rounded-2xl bg-indigo-500 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-400">
                      PDF
                    </a>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-5 py-6 text-slate-600 dark:text-slate-300">
                No purchase orders yet.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="p-5">
      {{ $orders->links() }}
    </div>
  </div>
</div>
@endsection
