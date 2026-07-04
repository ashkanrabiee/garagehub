<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $customers = Customer::where('workshop_id', $workshop->id)
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%")->orWhere('phone', 'like', "%{$s}%"))
            ->withCount('vehicles')
            ->latest()
            ->paginate(20);

        return view('mechanic.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('mechanic.customers.create');
    }

    public function store(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['workshop_id'] = $workshop->id;

        Customer::create($validated);

        return redirect()->route('mechanic.customers.index')->with('success', 'مشتری با موفقیت ایجاد شد');
    }

    public function show(Request $request, Customer $customer)
    {
        $customer->load(['vehicles', 'repairs' => fn ($q) => $q->latest()->take(10)]);

        return view('mechanic.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('mechanic.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => "required|string|max:15",
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $customer->update($validated);

        return redirect()->route('mechanic.customers.index')->with('success', 'مشتری با موفقیت بروزرسانی شد');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('mechanic.customers.index')->with('success', 'مشتری با موفقیت حذف شد');
    }
}
