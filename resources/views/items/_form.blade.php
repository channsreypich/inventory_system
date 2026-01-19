@php
  $val = fn($key, $default='') => old($key, data_get($item, $key, $default));
@endphp

<div class="rounded-3xl bg-black/[0.03] ring-1 ring-black/10 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,.10)]">
  <div class="p-5 border-b border-black/10">
    <h2 class="text-base font-semibold text-slate-900">{{ $item ? 'Edit Item' : 'Create Item' }}</h2>
    <p class="mt-1 text-sm text-slate-600">Fill in item details and stock.</p>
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

    {{-- temp photo path from AJAX upload --}}
    <input type="hidden" name="temp_photo" id="temp_photo" value="{{ old('temp_photo') }}">

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

      <div class="md:col-span-2">
        <label class="text-sm text-slate-700">Photo (optional)</label>

        <div class="mt-1 flex items-start gap-4">
          <div class="h-20 w-20 rounded-2xl bg-black/10 ring-1 ring-black/10 overflow-hidden">
            <img id="photoPreview"
                 src="{{ $item?->photo_url ?? '' }}"
                 class="h-full w-full object-cover {{ $item?->photo_url ? '' : 'hidden' }}"
                 alt="">
          </div>

          <div class="flex-1 space-y-2">
            <input id="fileInput" type="file" name="file_photo" accept="image/*"
              class="w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60" />

            <p class="text-xs text-slate-500">
              Upload now (temporary) then press Save to store permanently.
            </p>

            @if($item && $item->file_photo)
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
        <label class="text-sm text-slate-700">Name</label>
        <input name="name" value="{{ $val('name') }}"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60" />
      </div>

      <div>
        <label class="text-sm text-slate-700">SKU</label>
        <input name="sku" value="{{ $val('sku') }}"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60" />
      </div>

      <div>
        <label class="text-sm text-slate-700">Category</label>
        <select name="category_id"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60">
          <option value="">— None —</option>
          @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected($val('category_id') == $c->id)>{{ $c->name }}</option>
          @endforeach
        </select>
      </div>

      {{-- ✅ checkbox status --}}
      <div class="flex items-end">
        <label class="inline-flex items-center gap-3 text-sm text-slate-700">
          <input type="checkbox" name="is_active" value="1"
            @checked(old('is_active', ($item?->status ?? 'active') === 'active'))
            class="h-5 w-5 rounded border-black/20 bg-black/[0.03] text-indigo-500 focus:ring-indigo-400/60" />
          Active
        </label>
      </div>

      {{-- ✅ no default 0 values --}}
      <div>
        <label class="text-sm text-slate-700">Quantity</label>
        <input type="number" min="0" name="qty" value="{{ $val('qty','') }}" placeholder="0"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60" />
      </div>

      <div>
        <label class="text-sm text-slate-700">Reorder Level</label>
        <input type="number" min="0" name="reorder_level" value="{{ $val('reorder_level','') }}" placeholder="5"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60" />
      </div>

      <div>
        <label class="text-sm text-slate-700">Cost</label>
        <input type="number" step="0.01" min="0" name="cost" value="{{ $val('cost','') }}" placeholder="0.00"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60" />
      </div>

      <div>
        <label class="text-sm text-slate-700">Price</label>
        <input type="number" step="0.01" min="0" name="price" value="{{ $val('price','') }}" placeholder="0.00"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60" />
      </div>

      <div class="md:col-span-2">
        <label class="text-sm text-slate-700">Description</label>
        <textarea name="description" rows="4"
          class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3 ring-1 ring-black/10 focus:outline-none focus:ring-2 focus:ring-indigo-400/60">{{ $val('description') }}</textarea>
      </div>
    </div>

    <div class="flex items-center justify-end gap-2 pt-2">
      <a href="{{ route('items.index') }}"
         class="rounded-2xl bg-black/[0.03] px-5 py-3 text-sm ring-1 ring-black/10 hover:bg-black/[0.06]">
        Cancel
      </a>
      <button class="rounded-2xl bg-indigo-500 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-400">
        Save
      </button>
    </div>
  </form>
</div>

<script>
  const fileInput = document.getElementById('fileInput');
  const preview = document.getElementById('photoPreview');
  const tempInput = document.getElementById('temp_photo');

  async function uploadTemp(file){
    const fd = new FormData();
    fd.append('file', file);

    const res = await fetch("{{ route('items.uploadTemp') }}", {
      method: "POST",
      headers: {
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
      },
      body: fd
    });

    if (!res.ok) throw new Error("Upload failed");
    return await res.json();
  }

  fileInput?.addEventListener('change', async (e) => {
    const file = e.target.files?.[0];
    if (!file) return;

    const url = URL.createObjectURL(file);
    preview.src = url;
    preview.classList.remove('hidden');

    try {
      const data = await uploadTemp(file);
      tempInput.value = data.path;
      preview.src = data.url;
    } catch (err) {
      console.error(err);
      alert('Image upload failed. Try again.');
    }
  });
</script>
