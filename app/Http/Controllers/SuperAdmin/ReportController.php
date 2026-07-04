<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Workshop;

class ReportController extends Controller
{
    public function index()
    {
        $stats = [
            'total_revenue' => Invoice::where('status', 'paid')->sum('total'),
            'monthly_revenue' => Invoice::where('status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->sum('total'),
            'yearly_revenue' => Invoice::where('status', 'paid')
                ->whereYear('created_at', now()->year)
                ->sum('total'),
        ];

        $monthlyRevenue = Invoice::where('status', 'paid')
            ->whereYear('created_at', now()->year)
            ->selectRaw('MONTH(created_at) as month, SUM(total) as total')
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();

        $topWorkshops = Workshop::withCount(['invoices' => fn ($q) => $q->where('status', 'paid')])
            ->withSum('invoices', 'total')
            ->orderByDesc('invoices_sum_total')
            ->take(10)
            ->get();

        return view('super-admin.reports.index', compact('stats', 'monthlyRevenue', 'topWorkshops'));
    }
}
