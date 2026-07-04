<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\User;
use App\Models\Workshop;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_workshops' => Workshop::count(),
            'active_workshops' => Workshop::where('is_active', true)->count(),
            'total_customers' => Customer::count(),
            'total_revenue' => Invoice::where('status', 'paid')->sum('total'),
            'monthly_revenue' => Invoice::where('status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->sum('total'),
            'recent_workshops' => Workshop::with('owner')->latest()->take(5)->get(),
            'recent_invoices' => Invoice::with(['workshop', 'customer'])->latest()->take(10)->get(),
        ];

        return view('super-admin.dashboard.index', compact('stats'));
    }
}
