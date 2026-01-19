<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $view = $request->string('view')->toString() ?: 'list'; // list | card
        $showDeleted = $request->boolean('deleted');
        $status = $request->string('status')->toString(); // active | inactive | ''

        $items = Item::query()
            ->with('category')
            ->when($showDeleted, fn($qq) => $qq->onlyTrashed())
            ->when($status, fn($qq) => $qq->where('status', $status))
            ->when($q, function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('sku', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('items.index', compact('items', 'q', 'view', 'showDeleted', 'status'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:160'],
            'sku'         => ['required', 'string', 'max:80', 'unique:items,sku'],
            'description' => ['nullable', 'string'],

            // allow null (so form input doesn't force 0)
            'qty'          => ['nullable', 'integer', 'min:0'],
            'reorder_level'=> ['nullable', 'integer', 'min:0'],
            'cost'         => ['nullable', 'numeric', 'min:0'],
            'price'        => ['nullable', 'numeric', 'min:0'],

            // upload options
            'file_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'temp_photo' => ['nullable', 'string'],
        ]);

        // checkbox -> status
        $data['status'] = $request->boolean('is_active') ? 'active' : 'inactive';

        // if empty -> let DB default apply (recommended)
        // If you WANT null stored (instead of default), keep as-is.
        // If you want DB default numbers, set them null so DB default works:
        $data['qty'] = $data['qty'] === null ? null : (int)$data['qty'];
        $data['reorder_level'] = $data['reorder_level'] === null ? null : (int)$data['reorder_level'];
        $data['cost'] = $data['cost'] === null ? null : $data['cost'];
        $data['price'] = $data['price'] === null ? null : $data['price'];

        // finalize photo
        $data['file_photo'] = $this->finalizePhoto($request, null);
        unset($data['temp_photo']); // not in DB

        Item::create($data);

        return redirect()->route('items.index')->with('success', 'Item created.');
    }

    public function edit(Item $item)
    {
        $categories = Category::orderBy('name')->get();
        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $data = $request->validate([
            'category_id'  => ['nullable', 'exists:categories,id'],
            'name'         => ['required', 'string', 'max:160'],
            'sku'          => ['required', 'string', 'max:80', "unique:items,sku,{$item->id}"],
            'description'  => ['nullable', 'string'],

            'qty'          => ['nullable', 'integer', 'min:0'],
            'reorder_level'=> ['nullable', 'integer', 'min:0'],
            'cost'         => ['nullable', 'numeric', 'min:0'],
            'price'        => ['nullable', 'numeric', 'min:0'],

            'file_photo'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'temp_photo'   => ['nullable', 'string'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        // checkbox -> status
        $data['status'] = $request->boolean('is_active') ? 'active' : 'inactive';

        // remove old photo if requested
        if ($request->boolean('remove_photo') && $item->file_photo) {
            Storage::disk('public')->delete($item->file_photo);
            $item->file_photo = null;
        }

        // finalize new photo (direct or temp) - replace old
        $newPath = $this->finalizePhoto($request, $item->file_photo);
        if ($newPath !== null) {
            $item->file_photo = $newPath;
        }

        unset($data['temp_photo'], $data['remove_photo'], $data['file_photo']);

        $item->fill($data);
        $item->save();

        return redirect()->route('items.index')->with('success', 'Item updated.');
    }

    // Soft delete
    public function destroy(Item $item)
    {
        $item->delete();
        return back()->with('success', 'Item moved to trash.');
    }

    // Restore
    public function restore(int $id)
    {
        $item = Item::onlyTrashed()->findOrFail($id);
        $item->restore();

        return redirect()->route('items.index', ['deleted' => 1])->with('success', 'Item restored.');
    }

    // Permanent delete
    public function forceDelete(int $id)
    {
        $item = Item::onlyTrashed()->findOrFail($id);

        if ($item->file_photo) {
            Storage::disk('public')->delete($item->file_photo);
        }

        $item->forceDelete();

        return redirect()->route('items.index', ['deleted' => 1])->with('success', 'Item permanently deleted.');
    }

    // Toggle status button on index
    public function toggleStatus(Item $item)
    {
        $item->update([
            'status' => $item->status === 'active' ? 'inactive' : 'active',
        ]);

        return back()->with('success', 'Item status updated.');
    }

    /**
     * TEMP upload endpoint (AJAX)
     * Stores to: storage/app/public/tmp/items/...
     * Returns JSON: { path, url }
     */
    public function uploadTemp(Request $request)
    {
        $request->validate([
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $path = $request->file('file')->store('tmp/items', 'public');

        return response()->json([
            'path' => $path,
            'url'  => Storage::url($path),
        ]);
    }

    /**
     * Move temp file to final folder OR store direct upload.
     * If replacing, deletes old.
     */
    private function finalizePhoto(Request $request, ?string $oldPath): ?string
    {
        // direct upload
        if ($request->hasFile('file_photo')) {
            if ($oldPath) Storage::disk('public')->delete($oldPath);
            return $request->file('file_photo')->store('items', 'public');
        }

        // temp upload (hidden input)
        $temp = $request->input('temp_photo');
        if ($temp && Storage::disk('public')->exists($temp)) {
            $final = 'items/' . basename($temp);
            if ($oldPath) Storage::disk('public')->delete($oldPath);
            Storage::disk('public')->move($temp, $final);
            return $final;
        }

        return null;
    }
}
