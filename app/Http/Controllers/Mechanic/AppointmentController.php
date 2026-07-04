<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $appointments = Appointment::where('workshop_id', $workshop->id)
            ->with(['customer', 'vehicle'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->date, fn ($q, $d) => $q->whereDate('scheduled_at', $d))
            ->orderBy('scheduled_at')
            ->paginate(20);

        return view('mechanic.appointments.index', compact('appointments'));
    }

    public function create(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();
        $customers = Customer::where('workshop_id', $workshop->id)->get();
        $vehicles = Vehicle::where('workshop_id', $workshop->id)->get();

        return view('mechanic.appointments.create', compact('customers', 'vehicles'));
    }

    public function store(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'scheduled_at' => 'required|date|after:now',
            'priority' => 'integer|min:0|max:5',
            'notes' => 'nullable|string',
        ]);

        $validated['workshop_id'] = $workshop->id;
        $validated['status'] = 'pending';

        Appointment::create($validated);

        return redirect()->route('mechanic.appointments.index')->with('success', 'نوبت با موفقیت ایجاد شد');
    }

    public function edit(Appointment $appointment)
    {
        $workshop = request()->user()->currentWorkshop();
        $customers = Customer::where('workshop_id', $workshop->id)->get();
        $vehicles = Vehicle::where('workshop_id', $workshop->id)->get();

        return view('mechanic.appointments.edit', compact('appointment', 'customers', 'vehicles'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'scheduled_at' => 'required|date',
            'priority' => 'integer|min:0|max:5',
            'notes' => 'nullable|string',
        ]);

        $appointment->update($validated);

        return redirect()->route('mechanic.appointments.index')->with('success', 'نوبت با موفقیت بروزرسانی شد');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->update(['status' => 'cancelled']);
        return redirect()->route('mechanic.appointments.index')->with('success', 'نوبت لغو شد');
    }

    public function confirm(Appointment $appointment)
    {
        $appointment->update(['status' => 'confirmed']);
        return redirect()->back()->with('success', 'نوبت تایید شد');
    }

    public function cancel(Appointment $appointment)
    {
        $appointment->update(['status' => 'cancelled']);
        return redirect()->back()->with('success', 'نوبت لغو شد');
    }
}
