@extends('layouts.app')

@section('title','Categories')
@section('subtitle','Manage Item Categories')

@section('content')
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

  <div class="rounded-3xl bg-black/[0.03] ring-1 ring-black/10 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,.10)]">

    {{-- Header --}}
    <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between border-b border-black/10">
      <div>
        <h2 class="text-base font-semibold text-slate-900">Categories</h2>
        <p class="mt-1 text-sm text-slate-600">
          Create, update, delete, restore, and manage status.
        </p>
      </div>

      <div class="flex flex-wrap items-center gap-2">

        {{-- Active / Trash --}}
        <a href="{{ route('categories.index', request()->except('deleted')) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ !$showDeleted ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          Active
        </a>

        <a href="{{ route('categories.index', array_merge(request()->all(), ['deleted' => 1])) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ $showDeleted ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          Trash
        </a>

        {{-- Status filter --}}
        <a href="{{ route('categories.index', array_merge(request()->except('status'), ['status' => 'active'])) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ ($status ?? '')==='active' ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          Active Only
        </a>

        <a href="{{ route('categories.index', array_merge(request()->except('status'), ['status' => 'inactive'])) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ ($status ?? '')==='inactive' ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          Inactive Only
        </a>

        {{-- Create --}}
        @if(!$showDeleted)
          <a href="{{ route('categories.create') }}"
             class="rounded-2xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
            New Category
          </a>
        @endif
      </div>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
      <table class="min-w-full text-left text-sm">
        <thead class="text-xs uppercase tracking-wide text-slate-600">
          <tr class="border-b border-black/10">
            <th class="px-5 py-4 font-semibold">Photo</th>
            <th class="px-5 py-4 font-semibold">Name</th>
            <th class="px-5 py-4 font-semibold">Description</th>
            <th class="px-5 py-4 font-semibold">Slug</th>
            <th class="px-5 py-4 font-semibold">Status</th>
            <th class="px-5 py-4 font-semibold text-right">Action</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-black/10">
          @forelse($categories as $c)
            <tr class="hover:bg-black/[0.03]">

              {{-- Photo --}}
              <td class="px-5 py-4">
                @if($c->photo_url)
                  <img src="{{ $c->photo_url }}"
                       class="h-10 w-10 rounded-2xl object-cover ring-1 ring-black/10" alt="">
                @else
                  <div class="h-10 w-10 rounded-2xl bg-black/10 ring-1 ring-black/10"></div>
                @endif
              </td>

              {{-- Name --}}
              <td class="px-5 py-4 font-medium text-slate-900">
                {{ $c->name }}
              </td>

              {{-- Description --}}
              <td class="px-5 py-4 text-slate-700 max-w-[420px]">
                <div class="truncate">{{ $c->description ?? '-' }}</div>
              </td>

              {{-- Slug --}}
              <td class="px-5 py-4 text-slate-700">
                {{ $c->slug }}
              </td>

              {{-- Status badge --}}
              <td class="px-5 py-4">
                <span class="rounded-xl px-2.5 py-1 text-xs font-semibold ring-1
                  {{ $c->status === 'active'
                    ? 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20'
                    : 'bg-slate-500/10 text-slate-700 ring-black/10' }}">
                  {{ ucfirst($c->status) }}
                </span>
              </td>

              {{-- Actions --}}
              <td class="px-5 py-4">
                <div class="flex justify-end gap-2">

                  @if(!$showDeleted)

                    {{-- Toggle status --}}
                    <form method="POST" action="{{ route('categories.toggleStatus', $c) }}">
                      @csrf
                      <button type="submit"
                        class="rounded-2xl bg-black/[0.03] px-3 py-2 text-xs
                               ring-1 ring-black/10
                               hover:bg-black/[0.06]">
                        {{ $c->status === 'active' ? 'Set Inactive' : 'Set Active' }}
                      </button>
                    </form>

                    <a href="{{ route('categories.edit', $c) }}"
                       class="rounded-2xl bg-indigo-500 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-400">
                      Edit
                    </a>

                    <form method="POST" action="{{ route('categories.destroy', $c) }}"
                          onsubmit="return confirm('Move this category to trash?')">
                      @csrf
                      @method('DELETE')
                      <button class="rounded-2xl bg-rose-500/10 px-3 py-2 text-xs font-semibold
                                     text-rose-700 ring-1 ring-rose-500/20 hover:bg-rose-500/15">
                        Trash
                      </button>
                    </form>

                  @else

                    <form method="POST" action="{{ route('categories.restore', $c->id) }}">
                      @csrf
                      <button class="rounded-2xl bg-emerald-500/10 px-3 py-2 text-xs font-semibold
                                     text-emerald-700 ring-1 ring-emerald-500/20 hover:bg-emerald-500/15">
                        Restore
                      </button>
                    </form>

                    <form method="POST" action="{{ route('categories.forceDelete', $c->id) }}"
                          onsubmit="return confirm('PERMANENTLY delete? cannot undo.')">
                      @csrf
                      @method('DELETE')
                      <button class="rounded-2xl bg-rose-500/10 px-3 py-2 text-xs font-semibold
                                     text-rose-700 ring-1 ring-rose-500/20 hover:bg-rose-500/15">
                        Delete
                      </button>
                    </form>

                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-5 py-6 text-slate-600">
                No categories found.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="p-5">
      {{ $categories->links() }}
    </div>
  </div>
</div>
@endsection
