<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\Repair;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $workshop = $user->currentWorkshop();

        $customer = $workshop?->customers()->where('user_id', $user->id)->first();

        if (!$customer) {
            return view('customer.dashboard.index', [
                'vehicles' => collect(),
                'upcomingAppointments' => collect(),
                'recentRepairs' => collect(),
                'recentInvoices' => collect(),
                'stats' => ['total_vehicles' => 0, 'total_repairs' => 0, 'total_spent' => 0],
            ]);
        }

        $vehicles = Vehicle::where('workshop_id', $workshop->id)
            ->where('customer_id', $customer->id)
            ->get();

        $upcomingAppointments = Appointment::where('workshop_id', $workshop->id)
            ->where('customer_id', $customer->id)
            ->where('scheduled_at', '>=', now())
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->with(['vehicle', 'workshop'])
            ->orderBy('scheduled_at')
            ->take(5)
            ->get();

        $recentRepairs = Repair::where('workshop_id', $workshop->id)
            ->where('customer_id', $customer->id)
            ->with(['vehicle', 'workshop'])
            ->latest()
            ->take(5)
            ->get();

        $recentInvoices = Invoice::where('workshop_id', $workshop->id)
            ->where('customer_id', $customer->id)
            ->with('workshop')
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'total_vehicles' => $vehicles->count(),
            'total_repairs' => $recentRepairs->count(),
            'total_spent' => $recentInvoices->where('status', 'paid')->sum('total'),
        ];

        return view('customer.dashboard.index', compact('vehicles', 'upcomingAppointments', 'recentRepairs', 'recentInvoices', 'stats'));
    }
}
