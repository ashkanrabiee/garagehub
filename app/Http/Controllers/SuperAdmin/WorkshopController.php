<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Workshop;
use Illuminate\Http\Request;

class WorkshopController extends Controller
{
    public function index(Request $request)
    {
        $workshops = Workshop::with('owner')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(20);

        return view('super-admin.workshops.index', compact('workshops'));
    }

    public function show(Workshop $workshop)
    {
        $workshop->load(['owner', 'customers', 'repairs', 'invoices']);

        $stats = [
            'total_customers' => $workshop->customers()->count(),
            'total_repairs' => $workshop->repairs()->count(),
            'total_revenue' => $workshop->invoices()->where('status', 'paid')->sum('total'),
        ];

        return view('super-admin.workshops.show', compact('workshop', 'stats'));
    }

    public function update(Request $request, Workshop $workshop)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'phone' => 'sometimes|string',
            'address' => 'sometimes|string',
        ]);

        $workshop->update($validated);

        return redirect()->back()->with('success', 'تعمیرگاه با موفقیت بروزرسانی شد');
    }

    public function toggle(Workshop $workshop)
    {
        $workshop->update(['is_active' => !$workshop->is_active]);

        $status = $workshop->is_active ? 'فعال' : 'غیرفعال';

        return redirect()->back()->with('success', "تعمیرگاه {$status} شد");
    }
}
