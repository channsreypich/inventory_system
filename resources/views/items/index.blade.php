@extends('layouts.app')

@section('title', 'Items')
@section('subtitle', 'Manage Inventory Items')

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
    <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between border-b border-black/10">
      <div>
        <h2 class="text-base font-semibold text-slate-900">Items</h2>
        <p class="mt-1 text-sm text-slate-600">List view like product table, or card view like product card.</p>
      </div>

      <div class="flex flex-wrap items-center gap-2">

        {{-- Active / Trash --}}
        <a href="{{ route('items.index', request()->except('deleted') ) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ !$showDeleted ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          Active
        </a>

        <a href="{{ route('items.index', array_merge(request()->all(), ['deleted' => 1])) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ $showDeleted ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          Trash
        </a>

        {{-- Status filter --}}
        <a href="{{ route('items.index', array_merge(request()->except('status'), ['status' => 'active'])) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ $status==='active' ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          Active Items
        </a>

        <a href="{{ route('items.index', array_merge(request()->except('status'), ['status' => 'inactive'])) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ $status==='inactive' ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          Inactive Items
        </a>

        {{-- View switch --}}
        <a href="{{ route('items.index', array_merge(request()->all(), ['view' => 'list'])) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ $view==='list' ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          List
        </a>

        <a href="{{ route('items.index', array_merge(request()->all(), ['view' => 'card'])) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ $view==='card' ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          Card
        </a>

        {{-- Search --}}
        <form method="GET" class="relative">
          @foreach(request()->except('q') as $k => $v)
            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
          @endforeach

          <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500"
              viewBox="0 0 24 24" fill="none">
            <path d="M21 21l-4.3-4.3" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
            <path d="M11 19a8 8 0 1 1 0-16 8 8 0 0 1 0 16Z" stroke="currentColor" stroke-width="2" />
          </svg>

          <input name="q" value="{{ $q }}"
            class="w-60 rounded-2xl bg-black/[0.03] py-2 pl-9 pr-3 text-sm text-slate-900 placeholder:text-slate-500 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60"
            placeholder="Search name or SKU…" />
        </form>

        @if(!$showDeleted)
          <a href="{{ route('items.create') }}"
             class="rounded-2xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
            New Item
          </a>
        @endif
      </div>
    </div>

    {{-- CARD VIEW --}}
    @if($view === 'card')
      <div class="p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
          @forelse($items as $item)
            <div class="rounded-3xl overflow-hidden ring-1 ring-black/10 bg-white/70 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,.10)]">
              <div class="relative p-6 bg-gradient-to-br from-indigo-500/25 via-sky-500/15 to-fuchsia-400/15">

                <div class="h-44 grid place-items-center">
                  @if($item->photo_url)
                    <img src="{{ $item->photo_url }}" class="max-h-44 object-contain drop-shadow" alt="">
                  @else
                    <div class="h-32 w-32 rounded-3xl bg-black/10 ring-1 ring-black/10"></div>
                  @endif
                </div>
              </div>

              <div class="p-5">
                <div class="text-xl font-semibold text-slate-900 truncate">{{ $item->name }}</div>

                <div class="mt-2 flex flex-wrap gap-2 text-xs">
                  <span class="rounded-xl px-2.5 py-1 ring-1 ring-black/10 bg-black/[0.03]">
                    SKU: {{ $item->sku }}
                  </span>
                  <span class="rounded-xl px-2.5 py-1 ring-1 ring-black/10 bg-black/[0.03]">
                    {{ $item->category?->name ?? 'No Category' }}
                  </span>
                  <span class="rounded-xl px-2.5 py-1 ring-1
                    {{ $item->status==='active'
                        ? 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20'
                        : 'bg-slate-500/10 text-slate-700 ring-black/10' }}">
                    {{ ucfirst($item->status) }}
                  </span>
                </div>

                <p class="mt-3 text-sm text-slate-600 line-clamp-3">
                  {{ $item->description ?? '—' }}
                </p>

                <div class="mt-4 flex items-end justify-between">
                  <div>
                    <div class="text-xs text-slate-500">PRICE</div>
                    <div class="text-2xl font-semibold text-slate-900">
                      {{ number_format((float)$item->price, 2) }} USD
                    </div>
                    <div class="text-xs text-slate-500">Stock: {{ $item->qty }}</div>
                  </div>

                  <div class="flex gap-2">
                    @if(!$showDeleted)

                      {{-- ✅ TOGGLE STATUS --}}
                      <form method="POST" action="{{ route('items.toggleStatus', $item) }}">
                        @csrf
                        @method('PATCH')
                        <button
                          class="rounded-2xl px-4 py-2 text-sm font-semibold ring-1
                          {{ $item->status === 'active'
                            ? 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20 hover:bg-emerald-500/15'
                            : 'bg-slate-500/10 text-slate-700 ring-black/10 hover:bg-slate-500/15' }}">
                          {{ $item->status === 'active' ? 'Active' : 'Inactive' }}
                        </button>
                      </form>

                      <a href="{{ route('items.edit', $item) }}"
                         class="rounded-2xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
                        Edit
                      </a>

                    @else
                      <form method="POST" action="{{ route('items.restore', $item->id) }}">
                        @csrf
                        <button class="rounded-2xl bg-emerald-500/10 px-4 py-2 text-sm font-semibold text-emerald-700 ring-1 ring-emerald-500/20 hover:bg-emerald-500/15">
                          Restore
                        </button>
                      </form>
                    @endif
                  </div>

                </div>
              </div>
            </div>
          @empty
            <div class="text-slate-600">No items found.</div>
          @endforelse
        </div>
      </div>

    {{-- LIST VIEW --}}
    @else
      <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
          <thead class="text-xs uppercase tracking-wide text-slate-600">
            <tr class="border-b border-black/10">
              <th class="px-5 py-4 font-semibold">Image</th>
              <th class="px-5 py-4 font-semibold">Product</th>
              <th class="px-5 py-4 font-semibold">SKU</th>
              <th class="px-5 py-4 font-semibold">Price</th>
              <th class="px-5 py-4 font-semibold">Stock</th>
              <th class="px-5 py-4 font-semibold">Status</th>
              <th class="px-5 py-4 font-semibold text-right">Operate</th>
            </tr>
          </thead>

          <tbody class="divide-y divide-black/10">
            @forelse($items as $item)
              <tr class="hover:bg-black/[0.03]">
                <td class="px-5 py-4">
                  @if($item->photo_url)
                    <img src="{{ $item->photo_url }}" class="h-10 w-10 rounded-2xl object-cover ring-1 ring-black/10" alt="">
                  @else
                    <div class="h-10 w-10 rounded-2xl bg-black/10 ring-1 ring-black/10"></div>
                  @endif
                </td>

                <td class="px-5 py-4">
                  <div class="font-medium text-slate-900">
                    {{ $item->name }}
                    @if($item->is_low_stock)
                      <span class="ml-2 rounded-xl bg-amber-500/10 px-2 py-1 text-xs font-semibold text-amber-700 ring-1 ring-amber-500/20">
                        Low
                      </span>
                    @endif
                  </div>
                  <div class="text-xs text-slate-500">{{ $item->category?->name ?? '-' }}</div>
                </td>

                <td class="px-5 py-4 text-slate-700">{{ $item->sku }}</td>
                <td class="px-5 py-4 text-slate-700">{{ number_format((float)$item->price, 2) }} USD</td>
                <td class="px-5 py-4 text-slate-700">{{ $item->qty }}</td>

                <td class="px-5 py-4">
                  <span class="rounded-xl px-2.5 py-1 text-xs font-semibold ring-1
                    {{ $item->status === 'active'
                      ? 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20'
                      : 'bg-slate-500/10 text-slate-700 ring-black/10' }}">
                    {{ ucfirst($item->status) }}
                  </span>
                </td>

                <td class="px-5 py-4">
                  <div class="flex justify-end gap-2">
                    @if(!$showDeleted)

                      {{-- ✅ TOGGLE STATUS --}}
                      <form method="POST" action="{{ route('items.toggleStatus', $item) }}">
                        @csrf
                        @method('PATCH')
                        <button
                          class="rounded-2xl px-3 py-2 text-xs font-semibold ring-1
                          {{ $item->status === 'active'
                            ? 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20 hover:bg-emerald-500/15'
                            : 'bg-slate-500/10 text-slate-700 ring-black/10 hover:bg-slate-500/15' }}">
                          {{ $item->status === 'active' ? 'Set Inactive' : 'Set Active' }}
                        </button>
                      </form>

                      <a href="{{ route('items.edit', $item) }}"
                         class="rounded-2xl bg-indigo-500 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-400">
                        Edit
                      </a>

                      <form method="POST" action="{{ route('items.destroy', $item) }}"
                            onsubmit="return confirm('Move this item to trash?')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-2xl bg-rose-500/10 px-3 py-2 text-xs font-semibold text-rose-700 ring-1 ring-rose-500/20 hover:bg-rose-500/15">
                          Trash
                        </button>
                      </form>
                    @else
                      <form method="POST" action="{{ route('items.restore', $item->id) }}">
                        @csrf
                        <button class="rounded-2xl bg-emerald-500/10 px-3 py-2 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-500/20 hover:bg-emerald-500/15">
                          Restore
                        </button>
                      </form>

                      <form method="POST" action="{{ route('items.forceDelete', $item->id) }}"
                            onsubmit="return confirm('PERMANENT delete? cannot undo.')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-2xl bg-rose-500/10 px-3 py-2 text-xs font-semibold text-rose-700 ring-1 ring-rose-500/20 hover:bg-rose-500/15">
                          Delete
                        </button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td class="px-5 py-6 text-slate-600" colspan="7">No items found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    @endif

    <div class="p-5">
      {{ $items->links() }}
    </div>
  </div>
</div>
@endsection
