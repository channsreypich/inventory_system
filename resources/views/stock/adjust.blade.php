@extends('layouts.app')

@section('title','Stock Adjustment')
@section('subtitle','Manual Correction')

@section('content')
@php($boxed = true)

<div class="card rounded-[2rem] overflow-hidden">

  <div class="p-5 border-b border-black/10 dark:border-white/10">
    <h2 class="text-base font-semibold text-slate-900 dark:text-white">
      Adjust Stock
    </h2>
    <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">
      Use positive (+) or negative (−) quantity.
    </p>
  </div>

  <form method="POST" action="{{ route('stocks.adjust.store') }}" class="p-5 space-y-4">
    @csrf

    @if($errors->any())
      <div class="rounded-2xl bg-rose-500/10 ring-1 ring-rose-500/20 px-4 py-3 text-rose-800">
        <ul class="list-disc ml-5">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div>
      <label class="text-sm text-slate-700 dark:text-slate-300">Item</label>
      <select name="item_id"
        class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 dark:ring-white/10"
        required>
        <option value="">-- Select item --</option>
        @foreach($items as $i)
          <option value="{{ $i->id }}">
            {{ $i->name }} ({{ $i->sku }}) | Current: {{ $i->qty }}
          </option>
        @endforeach
      </select>
    </div>

    <div>
      <label class="text-sm text-slate-700 dark:text-slate-300">Quantity</label>
      <input name="qty" type="number"
        class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 dark:ring-white/10"
        placeholder="+5 or -3" required>
    </div>

    <div>
      <label class="text-sm text-slate-700 dark:text-slate-300">Reason</label>
      <input name="reason"
        class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 dark:ring-white/10"
        placeholder="Damage, recount, correction..." required>
    </div>

    <div class="flex justify-end gap-2 pt-4">
      <a href="{{ route('stocks.index') }}"
         class="rounded-2xl bg-black/[0.03] px-5 py-3 text-sm ring-1 ring-black/10 hover:bg-black/[0.06]">
        Cancel
      </a>

      <button class="rounded-2xl bg-amber-500 px-5 py-3 text-sm font-semibold text-white hover:bg-amber-400">
        Apply Adjustment
      </button>
    </div>
  </form>
</div>
@endsection
