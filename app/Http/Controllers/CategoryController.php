<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /* =======================
        INDEX
    ========================*/
    public function index(Request $request)
    {
        $showDeleted = $request->boolean('deleted');
        $status = $request->string('status')->toString(); // active | inactive

        $categories = Category::query()
            ->when($showDeleted, fn($q) => $q->onlyTrashed())
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('categories.index', compact('categories', 'showDeleted', 'status'));
    }

    /* =======================
        CREATE
    ========================*/
    public function create()
    {
        return view('categories.create');
    }

    /* =======================
        STORE
    ========================*/
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:120', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:active,inactive'],
            'file_photo'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'temp_photo'  => ['nullable', 'string'],
        ]);

        $data['slug'] = Str::slug($data['name']);

        // ✅ finalize temp OR direct upload
        $data['file_photo'] = $this->finalizePhoto($request, null);

        unset($data['temp_photo']);

        Category::create($data);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category created.');
    }


    /* =======================
        EDIT
    ========================*/
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /* =======================
        UPDATE
    ========================*/
    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:120', "unique:categories,name,{$category->id}"],
            'description' => ['nullable', 'string'],
            'status'      => ['required', 'in:active,inactive'],
            'file_photo'  => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'temp_photo'  => ['nullable', 'string'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        if ($request->boolean('remove_photo') && $category->file_photo) {
            Storage::disk('public')->delete($category->file_photo);
            $category->file_photo = null;
        }

        $newPhoto = $this->finalizePhoto($request, $category->file_photo);
        if ($newPhoto !== null) {
            $category->file_photo = $newPhoto;
        }

        unset($data['file_photo'], $data['temp_photo'], $data['remove_photo']);

        $category->fill($data);
        $category->slug = Str::slug($data['name']);
        $category->save();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated.');
    }


    /* =======================
        SOFT DELETE
    ========================*/
    public function destroy(Category $category)
    {
        if ($category->items()->exists()) {
            return back()->with('error', 'Cannot delete: category still has items.');
        }

        $category->delete();
        return back()->with('success', 'Category moved to trash.');
    }

    /* =======================
        RESTORE
    ========================*/
    public function restore(int $id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();

        return back()->with('success', 'Category restored.');
    }

    /* =======================
        FORCE DELETE
    ========================*/
    public function forceDelete(int $id)
    {
        $category = Category::onlyTrashed()->findOrFail($id);

        if ($category->items()->exists()) {
            return back()->with('error', 'Cannot permanently delete: category still has items.');
        }

        if ($category->file_photo) {
            Storage::disk('public')->delete($category->file_photo);
        }

        $category->forceDelete();
        return back()->with('success', 'Category permanently deleted.');
    }

    /* =======================
        TOGGLE STATUS (index)
    ========================*/
    public function toggleStatus(Category $category)
    {
        $category->update([
            'status' => $category->status === 'active' ? 'inactive' : 'active'
        ]);

        return back()->with('success', 'Category status updated.');
    }

    /* =======================
        TEMP UPLOAD (AJAX)
    ========================*/
    public function uploadTemp(Request $request)
    {
        $request->validate([
            'file' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $path = $request->file('file')->store('tmp/categories', 'public');

        return response()->json([
            'path' => $path,
            'url'  => Storage::url($path),
        ]);
    }

    /* =======================
        FINALIZE PHOTO
    ========================*/
    private function finalizePhoto(Request $request, ?string $oldPath): ?string
    {
        // direct upload
        if ($request->hasFile('file_photo')) {
            if ($oldPath) Storage::disk('public')->delete($oldPath);
            return $request->file('file_photo')->store('categories', 'public');
        }

        // temp upload
        $temp = $request->input('temp_photo');
        if ($temp && Storage::disk('public')->exists($temp)) {
            $final = 'categories/' . basename($temp);
            if ($oldPath) Storage::disk('public')->delete($oldPath);
            Storage::disk('public')->move($temp, $final);
            return $final;
        }

        return null;
    }
}
