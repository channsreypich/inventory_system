@php
  $val = fn($key, $default='') => old($key, data_get($customer, $key, $default));
@endphp

<div class="rounded-3xl bg-black/[0.03] ring-1 ring-black/10 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,.10)]">
  <div class="p-5 border-b border-black/10">
    <h2 class="text-base font-semibold text-slate-900">
      {{ $customer ? 'Edit Customer' : 'Create Customer' }}
    </h2>
    <p class="mt-1 text-sm text-slate-600">
      Customer code is auto-generated.
    </p>
  </div>

  <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="p-5 space-y-4">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    @if($errors->any())
      <div class="rounded-2xl bg-rose-500/10 ring-1 ring-rose-500/20 px-4 py-3 text-rose-800">
        <ul class="list-disc ml-5">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

      {{-- Code (readonly) --}}
      <div>
        <label class="text-sm text-slate-700">Customer Code</label>
        @if($customer)
          <input value="{{ $customer->code }}" disabled
            class="mt-1 w-full rounded-2xl bg-black/[0.02] px-4 py-3
                   ring-1 ring-black/10 opacity-70" />
        @else
          <input value="Auto generate after save" disabled
            class="mt-1 w-full rounded-2xl bg-black/[0.02] px-4 py-3
                   ring-1 ring-black/10 opacity-70" />
        @endif
      </div>

      <div>
        <label class="text-sm text-slate-700">Status</label>
        <select name="status"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3
                 ring-1 ring-black/10
                 focus:outline-none focus:ring-2 focus:ring-indigo-400/60">
          <option value="active" @selected($val('status','active')==='active')>Active</option>
          <option value="inactive" @selected($val('status')==='inactive')>Inactive</option>
        </select>
      </div>

      <div>
        <label class="text-sm text-slate-700">Name</label>
        <input name="name" value="{{ $val('name') }}"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3
                 ring-1 ring-black/10
                 focus:outline-none focus:ring-2 focus:ring-indigo-400/60"
          placeholder="Customer name" />
      </div>

      <div>
        <label class="text-sm text-slate-700">Company (optional)</label>
        <input name="company" value="{{ $val('company') }}"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3
                 ring-1 ring-black/10
                 focus:outline-none focus:ring-2 focus:ring-indigo-400/60"
          placeholder="Company name" />
      </div>

      <div>
        <label class="text-sm text-slate-700">Phone</label>
        <input name="phone" value="{{ $val('phone') }}"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3
                 ring-1 ring-black/10
                 focus:outline-none focus:ring-2 focus:ring-indigo-400/60"
          placeholder="Phone number" />
      </div>

      <div>
        <label class="text-sm text-slate-700">Email</label>
        <input name="email" value="{{ $val('email') }}"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3
                 ring-1 ring-black/10
                 focus:outline-none focus:ring-2 focus:ring-indigo-400/60"
          placeholder="Email address" />
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-slate-700">Address</label>
        <textarea name="address" rows="3"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3
                 ring-1 ring-black/10
                 focus:outline-none focus:ring-2 focus:ring-indigo-400/60"
          placeholder="Address (optional)">{{ $val('address') }}</textarea>
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-slate-700">Note</label>
        <textarea name="note" rows="3"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3
                 ring-1 ring-black/10
                 focus:outline-none focus:ring-2 focus:ring-indigo-400/60"
          placeholder="Note (optional)">{{ $val('note') }}</textarea>
      </div>

      {{-- Photo --}}
      {{-- <div class="md:col-span-2">
        <label class="text-sm text-slate-700">Customer Photo (optional)</label>
        <input type="file" name="photo" accept="image/*"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3
                 ring-1 ring-black/10
                 focus:outline-none focus:ring-2 focus:ring-indigo-400/60" />

        @if($customer && $customer->photo)
          <div class="mt-3 flex items-center gap-4">
            <img src="{{ $customer->photo_url }}" class="h-16 w-16 rounded-2xl object-cover ring-1 ring-black/10" alt="Customer photo">

            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
              <input type="checkbox" name="remove_photo" value="1"
                class="h-4 w-4 rounded border-black/20 bg-black/[0.03]">
              Remove current photo
            </label>
          </div>
        @endif
      </div> --}}

    </div>

    <div class="flex items-center justify-end gap-2 pt-2">
      <a href="{{ route('customers.index') }}"
         class="rounded-2xl bg-black/[0.03] px-5 py-3 text-sm
                ring-1 ring-black/10
                hover:bg-black/[0.06]">
        Cancel
      </a>
      <button class="rounded-2xl bg-indigo-500 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-400">
        Save
      </button>
    </div>
  </form>
</div>
