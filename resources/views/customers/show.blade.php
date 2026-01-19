@extends('layouts.app')
@section('title','Customer')
@section('subtitle','Customer Profile')

@section('content')
@php($boxed = true)

<div class="space-y-6">

  <div class="flex items-center justify-between">
    <a href="{{ route('customers.index') }}"
      class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-2 text-sm
             ring-1 ring-black/10 dark:ring-white/10 hover:bg-black/[0.06] dark:hover:bg-white/10">
      ← Back
    </a>

    <div class="flex gap-2">
      <a href="{{ route('customers.edit', $customer) }}"
        class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-2 text-sm
               ring-1 ring-black/10 dark:ring-white/10 hover:bg-black/[0.06] dark:hover:bg-white/10">
        Edit
      </a>
    </div>
  </div>

  <div class="card rounded-[2rem] overflow-hidden">
    <div class="p-6 sm:p-8 border-b border-black/10 dark:border-white/10">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">

        <div class="flex items-center gap-5">
          <div class="h-20 w-20 rounded-[1.75rem] overflow-hidden ring-1 ring-black/10 dark:ring-white/10 bg-black/5 dark:bg-white/10">
            @if($customer->photo_url)
              <img src="{{ $customer->photo_url }}" class="h-full w-full object-cover" alt="photo">
            @else
              <div class="h-full w-full grid place-items-center font-bold text-2xl text-slate-700 dark:text-slate-200">
                {{ strtoupper(substr($customer->name ?? 'C',0,1)) }}
              </div>
            @endif
          </div>

          <div>
            <div class="text-xs text-slate-500">CUSTOMER CODE</div>
            <div class="text-lg font-bold text-slate-900 dark:text-white">{{ $customer->code }}</div>
            <div class="mt-1 text-2xl font-semibold text-slate-900 dark:text-white">{{ $customer->name }}</div>
            @if($customer->company)
              <div class="text-sm text-slate-600 dark:text-slate-300">{{ $customer->company }}</div>
            @endif
          </div>
        </div>

        <div class="flex items-center gap-2">
          <span class="rounded-2xl px-3 py-2 text-xs font-semibold ring-1
            {{ $customer->status==='active'
              ? 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20'
              : 'bg-slate-500/10 text-slate-700 ring-slate-500/20' }}">
            {{ strtoupper($customer->status) }}
          </span>
        </div>
      </div>
    </div>

    <div class="p-6 sm:p-8 grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="card rounded-[2rem] p-5">
        <div class="text-xs text-slate-500">Phone</div>
        <div class="mt-2 font-semibold text-slate-900 dark:text-white">{{ $customer->phone ?? '-' }}</div>
      </div>

      <div class="card rounded-[2rem] p-5">
        <div class="text-xs text-slate-500">Email</div>
        <div class="mt-2 font-semibold text-slate-900 dark:text-white break-words">{{ $customer->email ?? '-' }}</div>
      </div>

      <div class="card rounded-[2rem] p-5">
        <div class="text-xs text-slate-500">Address</div>
        <div class="mt-2 font-semibold text-slate-900 dark:text-white break-words">{{ $customer->address ?? '-' }}</div>
      </div>

      <div class="md:col-span-3">
        <div class="card rounded-[2rem] p-5">
          <div class="text-xs text-slate-500">Note</div>
          <div class="mt-2 text-slate-700 dark:text-slate-200">
            {{ $customer->note ?: '—' }}
          </div>
        </div>
      </div>
    </div>

  </div>
</div>
@endsection
