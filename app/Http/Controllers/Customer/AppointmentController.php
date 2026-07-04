<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();
        $customer = $workshop?->customers()->where('user_id', $request->user()->id)->first();

        $appointments = Appointment::where('workshop_id', $workshop->id)
            ->where('customer_id', $customer->id)
            ->with(['vehicle', 'workshop'])
            ->latest()
            ->paginate(20);

        return view('customer.appointments.index', compact('appointments'));
    }

    public function store(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();
        $customer = $workshop?->customers()->where('user_id', $request->user()->id)->first();

        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'scheduled_at' => 'required|date|after:now',
            'notes' => 'nullable|string',
        ]);

        Appointment::create([
            'workshop_id' => $workshop->id,
            'customer_id' => $customer->id,
            'vehicle_id' => $validated['vehicle_id'],
            'scheduled_at' => $validated['scheduled_at'],
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('customer.appointments.index')->with('success', 'نوبت با موفقیت رزرو شد');
    }

    public function cancel(Request $request, Appointment $appointment)
    {
        if ($appointment->isCancellable()) {
            $appointment->update(['status' => 'cancelled']);
            return redirect()->back()->with('success', 'نوبت لغو شد');
        }

        return redirect()->back()->with('error', 'امکان لغو این نوبت وجود ندارد');
    }
}
