<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Repair;
use Illuminate\Http\Request;

class RepairController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $repairs = Repair::where('workshop_id', $workshop->id)
            ->with(['customer', 'vehicle'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20);

        return $repairs;
    }

    public function myRepairs(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();
        $customer = $workshop?->customers()->where('user_id', $request->user()->id)->first();

        $repairs = Repair::where('workshop_id', $workshop->id)
            ->where('customer_id', $customer->id)
            ->with(['vehicle', 'services'])
            ->latest()
            ->paginate(20);

        return $repairs;
    }

    public function show(Repair $repair)
    {
        $repair->load(['customer', 'vehicle', 'services', 'parts', 'media']);

        return $repair;
    }
}
