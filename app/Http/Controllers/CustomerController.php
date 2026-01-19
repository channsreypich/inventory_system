<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $status = $request->string('status')->toString();

        $customers = Customer::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($qq) use ($q) {
                    $qq->where('name', 'like', "%{$q}%")
                        ->orWhere('code', 'like', "%{$q}%")
                        ->orWhere('phone', 'like', "%{$q}%")
                        ->orWhere('company', 'like', "%{$q}%");
                });
            })
            ->when($status && $status !== 'all', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('customers.index', compact('customers', 'q', 'status'));
    }

    public function create()
    {
        $customer = null;
        return view('customers.create', compact('customer'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:160'],
            'company' => ['nullable', 'string', 'max:160'],
            'phone'   => ['nullable', 'string', 'max:60'],
            'email'   => ['nullable', 'email', 'max:160'],
            'address' => ['nullable', 'string'],
            'note'    => ['nullable', 'string'],
            'status'  => ['required', 'in:active,inactive'],
            'photo'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $path = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('customers', 'public');
        }

        $code = $this->generateCustomerCode();

        Customer::create([
            ...$data,
            'code'  => $code,
            'photo' => $path,
        ]);

        return redirect()->route('customers.index')->with('success', 'Customer created.');
    }

    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name'    => ['required', 'string', 'max:160'],
            'company' => ['nullable', 'string', 'max:160'],
            'phone'   => ['nullable', 'string', 'max:60'],
            'email'   => ['nullable', 'email', 'max:160'],
            'address' => ['nullable', 'string'],
            'note'    => ['nullable', 'string'],
            'status'  => ['required', 'in:active,inactive'],

            'photo'        => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_photo' => ['nullable', 'boolean'],
        ]);

        // Remove current photo (checkbox)
        if ($request->boolean('remove_photo') && $customer->photo) {
            Storage::disk('public')->delete($customer->photo);
            $customer->photo = null;
        }

        // Upload new photo
        if ($request->hasFile('photo')) {
            if ($customer->photo) {
                Storage::disk('public')->delete($customer->photo);
            }
            $customer->photo = $request->file('photo')->store('customers', 'public');
        }

        // Keep customer code unchanged
        $customer->fill($data);
        $customer->save();

        return redirect()->route('customers.index')->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return back()->with('success', 'Customer moved to trash.');
    }

    public function restore(int $id)
    {
        $customer = Customer::onlyTrashed()->findOrFail($id);
        $customer->restore();

        return redirect()
            ->route('customers.index', ['deleted' => 1])
            ->with('success', 'Customer restored.');
    }

    public function forceDelete(int $id)
    {
        $customer = Customer::onlyTrashed()->findOrFail($id);

        if ($customer->photo) {
            Storage::disk('public')->delete($customer->photo);
        }

        $customer->forceDelete();

        return redirect()
            ->route('customers.index', ['deleted' => 1])
            ->with('success', 'Customer permanently deleted.');
    }

    public function toggleStatus(Customer $customer)
    {
        $customer->update([
            'status' => $customer->status === 'active' ? 'inactive' : 'active'
        ]);

        return back()->with('success', 'Customer status updated.');
    }

    /**
     * Unique auto code: CUST-000001
     * Uses max(id) with soft-deletes included.
     */
    private function generateCustomerCode(): string
    {
        $lastId = Customer::withTrashed()->max('id') ?? 0;
        $next = $lastId + 1;

        return 'CUST-' . str_pad((string) $next, 6, '0', STR_PAD_LEFT);
    }
}
