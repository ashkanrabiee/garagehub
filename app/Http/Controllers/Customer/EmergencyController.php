<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\EmergencyRequest;
use Illuminate\Http\Request;

class EmergencyController extends Controller
{
    public function create()
    {
        return view('customer.emergency.create');
    }

    public function store(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();
        $customer = $workshop?->customers()->where('user_id', $request->user()->id)->first();

        $validated = $request->validate([
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'description' => 'nullable|string',
            'phone' => 'required|string',
        ]);

        EmergencyRequest::create([
            'workshop_id' => $workshop->id,
            'customer_id' => $customer->id,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'description' => $validated['description'] ?? null,
            'phone' => $validated['phone'],
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'درخواست امداد شما ثبت شد. تعمیرگاه به زودی با شما تماس خواهد گرفت');
    }
}
