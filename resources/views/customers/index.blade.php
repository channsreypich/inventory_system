@extends('layouts.app')
@section('title','Customers')
@section('subtitle','Manage Customers')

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
        <h2 class="text-base font-semibold text-slate-900 dark:text-white">Customers</h2>
        <p class="mt-1 text-sm text-slate-600 dark:text-slate-300">Create, update, and manage customers.</p>
      </div>

      <div class="flex flex-wrap items-center gap-2">
        <form method="GET" class="flex items-center gap-2">
          <input name="q" value="{{ $q }}" placeholder="Search..."
            class="w-56 rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-2 text-sm
                   ring-1 ring-black/10 dark:ring-white/10
                   focus:outline-none focus:ring-2 focus:ring-indigo-400/60" />

          <select name="status"
            class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-2 text-sm
                   ring-1 ring-black/10 dark:ring-white/10
                   focus:outline-none focus:ring-2 focus:ring-indigo-400/60">
            <option value="all" @selected(($status ?? 'all')==='all')>All</option>
            <option value="active" @selected(($status ?? '')==='active')>Active</option>
            <option value="inactive" @selected(($status ?? '')==='inactive')>Inactive</option>
          </select>

          <button class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-4 py-2 text-sm
                         ring-1 ring-black/10 dark:ring-white/10 hover:bg-black/[0.06] dark:hover:bg-white/10">
            Filter
          </button>
        </form>

        <a href="{{ route('customers.create') }}"
          class="rounded-2xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
          New Customer
        </a>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table class="min-w-full text-left text-sm">
        <thead class="text-xs uppercase tracking-wide text-slate-600 dark:text-slate-300">
          <tr class="border-b border-black/10 dark:border-white/10">
            <th class="px-5 py-4 font-semibold">Profile</th>
            <th class="px-5 py-4 font-semibold">Code</th>
            <th class="px-5 py-4 font-semibold">Name</th>
            <th class="px-5 py-4 font-semibold">Phone</th>
            <th class="px-5 py-4 font-semibold">Status</th>
            <th class="px-5 py-4 font-semibold text-right">Action</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-black/10 dark:divide-white/10">
          @forelse($customers as $c)
            <tr class="hover:bg-black/[0.03] dark:hover:bg-white/5">

              <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                  <div class="h-11 w-11 rounded-2xl overflow-hidden ring-1 ring-black/10 dark:ring-white/10 bg-black/5 dark:bg-white/10">
                    @if($c->photo_url)
                      <img src="{{ $c->photo_url }}" class="h-full w-full object-cover" alt="photo">
                    @else
                      <div class="h-full w-full grid place-items-center font-bold text-slate-700 dark:text-slate-200">
                        {{ strtoupper(substr($c->name ?? 'C', 0, 1)) }}
                      </div>
                    @endif
                  </div>
                </div>
              </td>

              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ $c->code }}</td>

              <td class="px-5 py-4 font-medium text-slate-900 dark:text-white">
                <a href="{{ route('customers.show',$c) }}" class="hover:underline">
                  {{ $c->name }}
                </a>
                @if($c->company)
                  <div class="text-xs text-slate-500">{{ $c->company }}</div>
                @endif
              </td>

              <td class="px-5 py-4 text-slate-700 dark:text-slate-200">{{ $c->phone ?? '-' }}</td>

              <td class="px-5 py-4">
                <span class="rounded-xl px-2.5 py-1 text-xs font-semibold ring-1
                  {{ $c->status==='active'
                    ? 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20'
                    : 'bg-slate-500/10 text-slate-700 ring-slate-500/20' }}">
                  {{ strtoupper($c->status) }}
                </span>
              </td>

              <td class="px-5 py-4">
                <div class="flex justify-end gap-2">
                  <a href="{{ route('customers.show',$c) }}"
                    class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-3 py-2 text-xs
                           ring-1 ring-black/10 dark:ring-white/10 hover:bg-black/[0.06] dark:hover:bg-white/10">
                    View
                  </a>

                  <a href="{{ route('customers.edit',$c) }}"
                    class="rounded-2xl bg-black/[0.03] dark:bg-white/5 px-3 py-2 text-xs
                           ring-1 ring-black/10 dark:ring-white/10 hover:bg-black/[0.06] dark:hover:bg-white/10">
                    Edit
                  </a>

                  <form method="POST" action="{{ route('customers.destroy',$c) }}"
                        onsubmit="return confirm('Delete this customer?')">
                    @csrf
                    @method('DELETE')
                    <button class="rounded-2xl bg-rose-500/10 px-3 py-2 text-xs font-semibold
                                   text-rose-700 ring-1 ring-rose-500/20 hover:bg-rose-500/15">
                      Delete
                    </button>
                  </form>
                </div>
              </td>

            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-5 py-6 text-slate-600 dark:text-slate-300">No customers found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="p-5">
      {{ $customers->links() }}
    </div>

  </div>
</div>
@endsection
