<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $appointments = Appointment::where('workshop_id', $workshop->id)
            ->with(['customer', 'vehicle'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderBy('scheduled_at')
            ->paginate(20);

        return $appointments;
    }

    public function store(Request $request): JsonResponse
    {
        $workshop = $request->user()->currentWorkshop();
        $customer = $workshop?->customers()->where('user_id', $request->user()->id)->first();

        $validated = $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'scheduled_at' => 'required|date|after:now',
            'notes' => 'nullable|string',
        ]);

        $appointment = Appointment::create([
            'workshop_id' => $workshop->id,
            'customer_id' => $customer->id,
            'vehicle_id' => $validated['vehicle_id'],
            'scheduled_at' => $validated['scheduled_at'],
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json($appointment, 201);
    }

    public function cancel(Appointment $appointment): JsonResponse
    {
        if ($appointment->isCancellable()) {
            $appointment->update(['status' => 'cancelled']);
            return response()->json(['message' => 'نوبت لغو شد']);
        }

        return response()->json(['message' => 'امکان لغو وجود ندارد'], 400);
    }
}
