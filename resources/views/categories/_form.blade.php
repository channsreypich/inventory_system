@php
  $val = fn($key, $default='') => old($key, data_get($category, $key, $default));
  $isActive = $val('status','active') === 'active';
@endphp

<div class="rounded-3xl bg-black/[0.03] ring-1 ring-black/10 backdrop-blur-xl shadow-[0_10px_30px_rgba(0,0,0,.10)]">
  <div class="p-5 border-b border-black/10">
    <h2 class="text-base font-semibold text-slate-900">
      {{ $category ? 'Edit Category' : 'Create Category' }}
    </h2>
    <p class="mt-1 text-sm text-slate-600">
      Category name generates slug automatically.
    </p>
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

    {{-- ✅ temp photo path from AJAX upload --}}
    <input type="hidden" name="temp_photo" id="temp_photo" value="{{ old('temp_photo') }}">

    {{-- Name --}}
    <div>
      <label class="text-sm text-slate-700">Name</label>
      <input name="name" value="{{ $val('name') }}"
        class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3
               ring-1 ring-black/10
               focus:outline-none focus:ring-2 focus:ring-indigo-400/60"
        placeholder="e.g. Electronics" />
    </div>

    {{-- Description --}}
    <div>
      <label class="text-sm text-slate-700">Description</label>
      <textarea name="description" rows="4"
        class="mt-1 w-full rounded-2xl bg-black/[0.03] px-4 py-3
               ring-1 ring-black/10
               focus:outline-none focus:ring-2 focus:ring-indigo-400/60"
        placeholder="Category description (optional)">{{ $val('description') }}</textarea>
    </div>

    {{-- ✅ Active checkbox (you asked checkbox, not select) --}}
    {{-- Controller expects status active/inactive, so we send hidden inactive + checkbox active --}}
    <div class="flex items-center gap-3 pt-1">
      <input type="hidden" name="status" value="inactive">
      <label class="inline-flex items-center gap-2 text-sm text-slate-700">
        <input type="checkbox" name="status" value="active"
          class="h-4 w-4 rounded border-black/20 bg-black/[0.03]"
          {{ $isActive ? 'checked' : '' }}>
        Active
      </label>

      <span class="text-xs text-slate-500">
        (Unchecked = Inactive)
      </span>
    </div>

    {{-- Photo (temp upload like Item) --}}
    <div>
      <label class="text-sm text-slate-700">Category Image (optional)</label>

      <div class="mt-2 flex items-start gap-4">
        <div class="h-20 w-20 rounded-2xl bg-black/10 ring-1 ring-black/10 overflow-hidden">
          <img id="photoPreview"
               src="{{ $category?->photo_url ?? '' }}"
               class="h-full w-full object-cover {{ ($category?->photo_url) ? '' : 'hidden' }}"
               alt="">
        </div>

        <div class="flex-1 space-y-2">
          <input id="fileInput" type="file" name="file_photo" accept="image/*"
            class="w-full rounded-2xl bg-black/[0.03] px-4 py-3
                   ring-1 ring-black/10
                   focus:outline-none focus:ring-2 focus:ring-indigo-400/60" />

          <p class="text-xs text-slate-500">
            Upload now (temporary) then press Save to store permanently.
          </p>

          @if($category && $category->file_photo)
            <label class="inline-flex items-center gap-2 text-sm text-slate-700">
              <input type="checkbox" name="remove_photo" value="1"
                class="h-4 w-4 rounded border-black/20 bg-black/[0.03]" />
              Remove current photo
            </label>
          @endif
        </div>
      </div>
    </div>

    {{-- Slug --}}
    @if($category)
      <div>
        <label class="text-sm text-slate-700">Slug (auto)</label>
        <input value="{{ $category->slug }}" disabled
          class="mt-1 w-full rounded-2xl bg-black/[0.02] px-4 py-3
                 ring-1 ring-black/10 opacity-70" />
      </div>
    @endif

    {{-- Actions --}}
    <div class="flex items-center justify-end gap-2 pt-3">
      <a href="{{ route('categories.index') }}"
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

{{-- ✅ Temp upload JS (same pattern as Item) --}}
<script>
  const fileInput = document.getElementById('fileInput');
  const preview = document.getElementById('photoPreview');
  const tempInput = document.getElementById('temp_photo');

  async function uploadTemp(file){
    const fd = new FormData();
    fd.append('file', file);

    const res = await fetch("{{ route('categories.uploadTemp') }}", {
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

    // preview immediately
    const localUrl = URL.createObjectURL(file);
    preview.src = localUrl;
    preview.classList.remove('hidden');

    try {
      const data = await uploadTemp(file);
      tempInput.value = data.path; // store temp path
      preview.src = data.url;      // show stored file
    } catch (err) {
      console.error(err);
      alert('Image upload failed. Try again.');
    }
  });
</script>
