<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Repair;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        if (!$workshop) {
            return redirect()->route('login')->with('error', 'شما به هیچ تعمیرگاهی متصل نیستید');
        }

        $stats = [
            'today_vehicles' => Repair::where('workshop_id', $workshop->id)
                ->whereDate('created_at', today())
                ->count(),
            'today_appointments' => Appointment::where('workshop_id', $workshop->id)
                ->forToday()
                ->count(),
            'daily_revenue' => Invoice::where('workshop_id', $workshop->id)
                ->where('status', 'paid')
                ->whereDate('paid_at', today())
                ->sum('total'),
            'monthly_revenue' => Invoice::where('workshop_id', $workshop->id)
                ->where('status', 'paid')
                ->whereMonth('paid_at', now()->month)
                ->sum('total'),
            'total_customers' => Customer::where('workshop_id', $workshop->id)->count(),
        ];

        $recentRepairs = Repair::where('workshop_id', $workshop->id)
            ->with(['customer', 'vehicle'])
            ->latest()
            ->take(10)
            ->get();

        $todayAppointments = Appointment::where('workshop_id', $workshop->id)
            ->forToday()
            ->with(['customer', 'vehicle'])
            ->orderBy('scheduled_at')
            ->get();

        return view('mechanic.dashboard.index', compact('workshop', 'stats', 'recentRepairs', 'todayAppointments'));
    }
}
