<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $view = $request->string('view')->toString() ?: 'card'; // card | list
        $showDeleted = $request->boolean('deleted');
        $status = $request->string('status')->toString(); // active|inactive|''

        $suppliers = Supplier::query()
            ->when($showDeleted, fn($qq) => $qq->onlyTrashed())
            ->when($status, fn($qq) => $qq->where('status', $status))
            ->when($q, function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('code', 'like', "%{$q}%")
                      ->orWhere('phone', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('suppliers.index', compact('suppliers','q','view','showDeleted','status'));
    }

    public function create()
    {
        $supplier = null;
        $action = route('suppliers.store');
        $method = 'POST';

        return view('suppliers.create', compact('supplier','action','method'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required','string','max:40','unique:suppliers,code'],
            'name' => ['required','string','max:160'],
            'phone' => ['nullable','string','max:60'],
            'email' => ['nullable','email','max:160'],
            'address' => ['nullable','string'],
            'note' => ['nullable','string'],
            'status' => ['required','in:active,inactive'],

            'file_photo' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'remove_photo' => ['nullable','boolean'],
        ]);

        if ($request->hasFile('file_photo')) {
            $data['file_photo'] = $request->file('file_photo')->store('suppliers', 'public');
        } else {
            $data['file_photo'] = null;
        }

        Supplier::create($data);

        return redirect()->route('suppliers.index')->with('success', 'Supplier created.');
    }

    public function edit(Supplier $supplier)
    {
        $action = route('suppliers.update', $supplier);
        $method = 'PUT';

        return view('suppliers.edit', compact('supplier','action','method'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'code' => ['required','string','max:40',"unique:suppliers,code,{$supplier->id}"],
            'name' => ['required','string','max:160'],
            'phone' => ['nullable','string','max:60'],
            'email' => ['nullable','email','max:160'],
            'address' => ['nullable','string'],
            'note' => ['nullable','string'],
            'status' => ['required','in:active,inactive'],

            'file_photo' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'remove_photo' => ['nullable','boolean'],
        ]);

        // remove old photo
        if ($request->boolean('remove_photo') && $supplier->file_photo) {
            Storage::disk('public')->delete($supplier->file_photo);
            $supplier->file_photo = null;
        }

        // upload new photo (replace old)
        if ($request->hasFile('file_photo')) {
            if ($supplier->file_photo) Storage::disk('public')->delete($supplier->file_photo);
            $supplier->file_photo = $request->file('file_photo')->store('suppliers', 'public');
        }

        unset($data['file_photo'], $data['remove_photo']);
        $supplier->fill($data)->save();

        return redirect()->route('suppliers.index')->with('success', 'Supplier updated.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return back()->with('success', 'Supplier moved to trash.');
    }

    public function restore(int $id)
    {
        $supplier = Supplier::onlyTrashed()->findOrFail($id);
        $supplier->restore();
        return redirect()->route('suppliers.index', ['deleted' => 1])->with('success', 'Supplier restored.');
    }

    public function forceDelete(int $id)
    {
        $supplier = Supplier::onlyTrashed()->findOrFail($id);

        if ($supplier->file_photo) {
            Storage::disk('public')->delete($supplier->file_photo);
        }

        $supplier->forceDelete();
        return redirect()->route('suppliers.index', ['deleted' => 1])->with('success', 'Supplier permanently deleted.');
    }

    public function toggleStatus(Supplier $supplier)
    {
        $supplier->update([
            'status' => $supplier->status === 'active' ? 'inactive' : 'active'
        ]);

        return back()->with('success', 'Supplier status updated.');
    }
}
