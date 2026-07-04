<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Repair;
use App\Models\Service;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $period = $request->get('period', 'monthly');

        $stats = [
            'daily_revenue' => Invoice::where('workshop_id', $workshop->id)
                ->where('status', 'paid')
                ->whereDate('paid_at', today())
                ->sum('total'),
            'monthly_revenue' => Invoice::where('workshop_id', $workshop->id)
                ->where('status', 'paid')
                ->whereMonth('paid_at', now()->month)
                ->sum('total'),
            'total_revenue' => Invoice::where('workshop_id', $workshop->id)
                ->where('status', 'paid')
                ->sum('total'),
            'total_customers' => Customer::where('workshop_id', $workshop->id)->count(),
            'total_vehicles' => $workshop->vehicles()->count(),
            'total_repairs' => Repair::where('workshop_id', $workshop->id)->count(),
        ];

        $monthlyRevenue = Invoice::where('workshop_id', $workshop->id)
            ->where('status', 'paid')
            ->whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as month, SUM(total) as total')
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $topServices = Service::where('workshop_id', $workshop->id)
            ->withCount('repairs')
            ->orderByDesc('repairs_count')
            ->take(10)
            ->get();

        return view('mechanic.reports.index', compact('stats', 'monthlyRevenue', 'topServices', 'period'));
    }
}
