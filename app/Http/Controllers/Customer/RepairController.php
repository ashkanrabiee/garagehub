<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Repair;
use Illuminate\Http\Request;

class RepairController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();
        $customer = $workshop?->customers()->where('user_id', $request->user()->id)->first();

        $repairs = Repair::where('workshop_id', $workshop->id)
            ->where('customer_id', $customer->id)
            ->with(['vehicle', 'workshop', 'services'])
            ->latest()
            ->paginate(20);

        return view('customer.repairs.index', compact('repairs'));
    }

    public function show(Repair $repair)
    {
        $repair->load(['vehicle', 'workshop', 'services', 'parts', 'media', 'review']);

        return view('customer.repairs.show', compact('repair'));
    }
}
