@extends('layouts.app')
@section('title','Suppliers')
@section('subtitle','Manage Suppliers')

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
        <h2 class="text-base font-semibold text-slate-900">Suppliers</h2>
        <p class="mt-1 text-sm text-slate-600">Card view (ID Card) or List view.</p>
      </div>

      <div class="flex flex-wrap items-center gap-2">

        {{-- Active / Trash --}}
        <a href="{{ route('suppliers.index', request()->except('deleted')) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ !$showDeleted ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          Active
        </a>

        <a href="{{ route('suppliers.index', array_merge(request()->all(), ['deleted' => 1])) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ $showDeleted ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          Trash
        </a>

        {{-- Status filter --}}
        <a href="{{ route('suppliers.index', array_merge(request()->except('status'), ['status' => 'active'])) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ $status==='active' ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          Active Status
        </a>

        <a href="{{ route('suppliers.index', array_merge(request()->except('status'), ['status' => 'inactive'])) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ $status==='inactive' ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          Inactive Status
        </a>

        {{-- View switch --}}
        <a href="{{ route('suppliers.index', array_merge(request()->all(), ['view' => 'card'])) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ $view==='card' ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          Card
        </a>

        <a href="{{ route('suppliers.index', array_merge(request()->all(), ['view' => 'list'])) }}"
           class="rounded-2xl px-4 py-2 text-sm ring-1 ring-black/10
           {{ $view==='list' ? 'bg-indigo-500 text-white' : 'bg-black/[0.03] text-slate-900 hover:bg-black/[0.06]' }}">
          List
        </a>

        {{-- Search --}}
        <form method="GET" class="relative">
          @foreach(request()->except('q') as $k => $v)
            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
          @endforeach
          <input name="q" value="{{ $q }}"
            class="w-60 rounded-2xl bg-black/[0.03] py-2 px-4 text-sm text-slate-900 placeholder:text-slate-500 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60"
            placeholder="Search name / code / phone…" />
        </form>

        @if(!$showDeleted)
          <a href="{{ route('suppliers.create') }}"
             class="rounded-2xl bg-indigo-500 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-400">
            New Supplier
          </a>
        @endif
      </div>
    </div>

    {{-- CARD VIEW (ID CARD STYLE) --}}
    @if($view === 'card')
      <div class="p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
          @forelse($suppliers as $s)
            <div class="rounded-3xl overflow-hidden ring-1 ring-black/10 bg-white/70 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,.10)]">
              <div class="relative p-6 bg-gradient-to-br from-indigo-500/25 via-sky-500/15 to-fuchsia-400/15">
                <div class="flex items-center justify-between">
                  <div class="text-sm font-semibold text-slate-900">
                    {{ $s->code }}
                  </div>
                  <span class="rounded-xl px-2.5 py-1 text-xs font-semibold ring-1
                    {{ $s->status==='active'
                      ? 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20'
                      : 'bg-slate-500/10 text-slate-700 ring-black/10' }}">
                    {{ ucfirst($s->status) }}
                  </span>
                </div>

                <div class="mt-6 flex items-center gap-4">
                  @if($s->photo_url)
                    <img src="{{ $s->photo_url }}" class="h-20 w-20 rounded-3xl object-cover ring-1 ring-black/10" alt="">
                  @else
                    <div class="h-20 w-20 rounded-3xl bg-black/10 ring-1 ring-black/10"></div>
                  @endif

                  <div class="min-w-0">
                    <div class="text-xl font-semibold text-slate-900 truncate">{{ $s->name }}</div>
                    <div class="mt-1 text-sm text-slate-600 truncate">
                      {{ $s->phone ?: '—' }}
                    </div>
                    <div class="text-xs text-slate-500 truncate">
                      {{ $s->email ?: '—' }}
                    </div>
                  </div>
                </div>
              </div>

              <div class="p-5">
                <div class="text-xs text-slate-500">ADDRESS</div>
                <div class="mt-1 text-sm text-slate-700 line-clamp-2">
                  {{ $s->address ?: '—' }}
                </div>

                <div class="mt-4 flex justify-end gap-2">
                  @if(!$showDeleted)
                    <form method="POST" action="{{ route('suppliers.toggleStatus', $s) }}">
                      @csrf
                      <button class="rounded-2xl bg-black/[0.03] px-3 py-2 text-xs ring-1 ring-black/10 hover:bg-black/[0.06]">
                        Toggle
                      </button>
                    </form>

                    <a href="{{ route('suppliers.edit', $s) }}"
                       class="rounded-2xl bg-indigo-500 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-400">
                      Edit
                    </a>

                    <form method="POST" action="{{ route('suppliers.destroy', $s) }}"
                          onsubmit="return confirm('Move this supplier to trash?')">
                      @csrf
                      @method('DELETE')
                      <button class="rounded-2xl bg-rose-500/10 px-3 py-2 text-xs font-semibold text-rose-700 ring-1 ring-rose-500/20 hover:bg-rose-500/15">
                        Trash
                      </button>
                    </form>
                  @else
                    <form method="POST" action="{{ route('suppliers.restore', $s->id) }}">
                      @csrf
                      <button class="rounded-2xl bg-emerald-500/10 px-3 py-2 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-500/20 hover:bg-emerald-500/15">
                        Restore
                      </button>
                    </form>

                    <form method="POST" action="{{ route('suppliers.forceDelete', $s->id) }}"
                          onsubmit="return confirm('PERMANENTLY delete? cannot undo.')">
                      @csrf
                      @method('DELETE')
                      <button class="rounded-2xl bg-rose-500/10 px-3 py-2 text-xs font-semibold text-rose-700 ring-1 ring-rose-500/20 hover:bg-rose-500/15">
                        Delete
                      </button>
                    </form>
                  @endif
                </div>
              </div>
            </div>
          @empty
            <div class="text-slate-600">No suppliers found.</div>
          @endforelse
        </div>
      </div>

    {{-- LIST VIEW --}}
    @else
      <div class="overflow-x-auto">
        <table class="min-w-full text-left text-sm">
          <thead class="text-xs uppercase tracking-wide text-slate-600">
            <tr class="border-b border-black/10">
              <th class="px-5 py-4 font-semibold">Photo</th>
              <th class="px-5 py-4 font-semibold">Supplier</th>
              <th class="px-5 py-4 font-semibold">Phone</th>
              <th class="px-5 py-4 font-semibold">Email</th>
              <th class="px-5 py-4 font-semibold">Status</th>
              <th class="px-5 py-4 font-semibold text-right">Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-black/10">
            @forelse($suppliers as $s)
              <tr class="hover:bg-black/[0.03]">
                <td class="px-5 py-4">
                  @if($s->photo_url)
                    <img src="{{ $s->photo_url }}" class="h-10 w-10 rounded-2xl object-cover ring-1 ring-black/10" alt="">
                  @else
                    <div class="h-10 w-10 rounded-2xl bg-black/10 ring-1 ring-black/10"></div>
                  @endif
                </td>
                <td class="px-5 py-4">
                  <div class="font-medium text-slate-900">
                    {{ $s->name }} <span class="text-xs text-slate-500">({{ $s->code }})</span>
                  </div>
                  <div class="text-xs text-slate-500 truncate max-w-[420px]">{{ $s->address ?: '-' }}</div>
                </td>
                <td class="px-5 py-4 text-slate-700">{{ $s->phone ?: '-' }}</td>
                <td class="px-5 py-4 text-slate-700">{{ $s->email ?: '-' }}</td>
                <td class="px-5 py-4">
                  <span class="rounded-xl px-2.5 py-1 text-xs font-semibold ring-1
                    {{ $s->status==='active'
                      ? 'bg-emerald-500/10 text-emerald-700 ring-emerald-500/20'
                      : 'bg-slate-500/10 text-slate-700 ring-black/10' }}">
                    {{ ucfirst($s->status) }}
                  </span>
                </td>
                <td class="px-5 py-4">
                  <div class="flex justify-end gap-2">
                    @if(!$showDeleted)
                      <form method="POST" action="{{ route('suppliers.toggleStatus', $s) }}">
                        @csrf
                        <button class="rounded-2xl bg-black/[0.03] px-3 py-2 text-xs ring-1 ring-black/10 hover:bg-black/[0.06]">
                          Toggle
                        </button>
                      </form>

                      <a href="{{ route('suppliers.edit', $s) }}"
                         class="rounded-2xl bg-indigo-500 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-400">
                        Edit
                      </a>

                      <form method="POST" action="{{ route('suppliers.destroy', $s) }}"
                            onsubmit="return confirm('Move this supplier to trash?')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-2xl bg-rose-500/10 px-3 py-2 text-xs font-semibold text-rose-700 ring-1 ring-rose-500/20 hover:bg-rose-500/15">
                          Trash
                        </button>
                      </form>
                    @else
                      <form method="POST" action="{{ route('suppliers.restore', $s->id) }}">
                        @csrf
                        <button class="rounded-2xl bg-emerald-500/10 px-3 py-2 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-500/20 hover:bg-emerald-500/15">
                          Restore
                        </button>
                      </form>

                      <form method="POST" action="{{ route('suppliers.forceDelete', $s->id) }}"
                            onsubmit="return confirm('PERMANENTLY delete? cannot undo.')">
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
              <tr><td colspan="6" class="px-5 py-6 text-slate-600">No suppliers found.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    @endif

    <div class="p-5">
      {{ $suppliers->links() }}
    </div>
  </div>
</div>
@endsection
