<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $vehicles = Vehicle::where('workshop_id', $workshop->id)
            ->with('customer')
            ->when($request->search, function ($q, $s) {
                $q->where('plate_number', 'like', "%{$s}%")
                    ->orWhere('brand', 'like', "%{$s}%")
                    ->orWhere('model', 'like', "%{$s}%");
            })
            ->latest()
            ->paginate(20);

        return view('mechanic.vehicles.index', compact('vehicles'));
    }

    public function create(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();
        $customers = Customer::where('workshop_id', $workshop->id)->get();

        return view('mechanic.vehicles.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'plate_number' => 'required|string|max:15',
            'brand' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'year' => 'required|integer|min:1300|max:1500',
            'color' => 'nullable|string|max:30',
            'mileage' => 'required|integer|min:0',
            'vin' => 'nullable|string|max:17',
        ]);

        $validated['workshop_id'] = $workshop->id;

        Vehicle::create($validated);

        return redirect()->route('mechanic.vehicles.index')->with('success', 'خودرو با موفقیت ایجاد شد');
    }

    public function show(Vehicle $vehicle)
    {
        $vehicle->load(['customer', 'repairs' => fn ($q) => $q->latest()->take(10), 'serviceReminders']);

        return view('mechanic.vehicles.show', compact('vehicle'));
    }

    public function edit(Request $request, Vehicle $vehicle)
    {
        $workshop = $request->user()->currentWorkshop();
        $customers = Customer::where('workshop_id', $workshop->id)->get();

        return view('mechanic.vehicles.edit', compact('vehicle', 'customers'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'plate_number' => 'required|string|max:15',
            'brand' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'year' => 'required|integer',
            'color' => 'nullable|string|max:30',
            'mileage' => 'required|integer|min:0',
            'vin' => 'nullable|string|max:17',
        ]);

        $vehicle->update($validated);

        return redirect()->route('mechanic.vehicles.index')->with('success', 'خودرو با موفقیت بروزرسانی شد');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->route('mechanic.vehicles.index')->with('success', 'خودرو با موفقیت حذف شد');
    }
}
