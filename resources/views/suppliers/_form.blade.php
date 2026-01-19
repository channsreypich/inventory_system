@php
  $val = fn($key, $default='') => old($key, data_get($supplier, $key, $default));
@endphp

<div class="rounded-3xl bg-black/[0.03] ring-1 ring-black/10 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,.10)]">
  <div class="p-5 border-b border-black/10">
    <h2 class="text-base font-semibold text-slate-900">
      {{ $supplier ? 'Edit Supplier' : 'Create Supplier' }}
    </h2>
    <p class="mt-1 text-sm text-slate-600">Supplier card info used for purchase modules later.</p>
  </div>

  <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="p-5 space-y-4">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    @if($errors->any())
      <div class="rounded-2xl bg-rose-500/10 ring-1 ring-rose-500/20 px-4 py-3 text-rose-800">
        <ul class="list-disc ml-5">
          @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
      </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

      <div class="md:col-span-2">
        <label class="text-sm text-slate-700">Photo (optional)</label>
        <div class="mt-1 flex items-start gap-4">
          <div class="h-20 w-20 rounded-2xl bg-black/10 ring-1 ring-black/10 overflow-hidden">
            @if($supplier?->photo_url)
              <img src="{{ $supplier->photo_url }}" class="h-full w-full object-cover" alt="">
            @endif
          </div>

          <div class="flex-1 space-y-2">
            <input type="file" name="file_photo" accept="image/*"
              class="w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60" />

            @if($supplier && $supplier->file_photo)
              <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="remove_photo" value="1"
                  class="h-4 w-4 rounded border-black/20 bg-black/[0.03]" />
                Remove current photo
              </label>
            @endif
          </div>
        </div>
      </div>

      <div>
        <label class="text-sm text-slate-700">Code</label>
        <input name="code" value="{{ $val('code') }}"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60"
          placeholder="SUP0001" />
      </div>

      <div>
        <label class="text-sm text-slate-700">Status</label>
        <select name="status"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60">
          <option value="active" @selected($val('status','active')==='active')>Active</option>
          <option value="inactive" @selected($val('status')==='inactive')>Inactive</option>
        </select>
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-slate-700">Name</label>
        <input name="name" value="{{ $val('name') }}"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60"
          placeholder="Supplier name" />
      </div>

      <div>
        <label class="text-sm text-slate-700">Phone</label>
        <input name="phone" value="{{ $val('phone') }}"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60" />
      </div>

      <div>
        <label class="text-sm text-slate-700">Email</label>
        <input name="email" value="{{ $val('email') }}"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60" />
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-slate-700">Address</label>
        <textarea name="address" rows="3"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60">{{ $val('address') }}</textarea>
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-slate-700">Note</label>
        <textarea name="note" rows="3"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60">{{ $val('note') }}</textarea>
      </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-2">
      <a href="{{ route('suppliers.index') }}"
         class="rounded-2xl bg-black/[0.03] px-5 py-3 text-sm ring-1 ring-black/10 hover:bg-black/[0.06]">
        Cancel
      </a>
      <button class="rounded-2xl bg-indigo-500 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-400">
        Save
      </button>
    </div>
  </form>
</div>
