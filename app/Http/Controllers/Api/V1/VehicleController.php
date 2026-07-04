<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class VehicleController extends Controller
{
    public function index(Request $request): ResourceCollection
    {
        $workshop = $request->user()->currentWorkshop();

        $vehicles = Vehicle::where('workshop_id', $workshop->id)
            ->with('customer')
            ->latest()
            ->paginate(20);

        return $vehicles;
    }

    public function myVehicles(Request $request): ResourceCollection
    {
        $workshop = $request->user()->currentWorkshop();
        $customer = $workshop?->customers()->where('user_id', $request->user()->id)->first();

        $vehicles = Vehicle::where('workshop_id', $workshop->id)
            ->where('customer_id', $customer->id)
            ->get();

        return $vehicles;
    }

    public function show(Vehicle $vehicle): JsonResponse
    {
        $vehicle->load(['customer', 'repairs' => fn ($q) => $q->latest()->take(10), 'serviceReminders']);
        return response()->json($vehicle);
    }
}
