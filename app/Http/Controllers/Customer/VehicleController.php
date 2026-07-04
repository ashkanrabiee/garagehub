<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();
        $customer = $workshop?->customers()->where('user_id', $request->user()->id)->first();

        $vehicles = Vehicle::where('workshop_id', $workshop->id)
            ->where('customer_id', $customer->id)
            ->with(['repairs' => fn ($q) => $q->latest()->take(3)])
            ->get();

        return view('customer.vehicles.index', compact('vehicles'));
    }

    public function show(Request $request, Vehicle $vehicle)
    {
        $vehicle->load([
            'repairs' => fn ($q) => $q->with(['services', 'parts'])->latest(),
            'serviceReminders',
        ]);

        $healthScore = $vehicle->getHealthScore();

        return view('customer.vehicles.show', compact('vehicle', 'healthScore'));
    }

    public function health(Request $request, Vehicle $vehicle)
    {
        $vehicle->load(['repairs' => fn ($q) => $q->with('services')->latest(), 'serviceReminders']);
        $healthScore = $vehicle->getHealthScore();

        $totalSpent = $vehicle->invoices()->where('status', 'paid')->sum('total');

        $monthlyCosts = $vehicle->repairs()
            ->whereHas('invoice', fn ($q) => $q->where('status', 'paid'))
            ->selectRaw('MONTH(created_at) as month, SUM(invoices.total) as total')
            ->join('invoices', 'repairs.id', '=', 'invoices.repair_id')
            ->whereYear('repairs.created_at', now()->year)
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        return view('customer.vehicles.health', compact('vehicle', 'healthScore', 'totalSpent', 'monthlyCosts'));
    }
}
