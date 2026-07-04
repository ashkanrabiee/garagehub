<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\SmsLog;
use Illuminate\Http\Request;

class SmsController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $logs = SmsLog::where('workshop_id', $workshop->id)
            ->with('customer')
            ->latest()
            ->paginate(20);

        return view('mechanic.sms.index', compact('logs'));
    }

    public function send(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'message' => 'required|string|max:500',
        ]);

        $customer = Customer::find($validated['customer_id']);

        SmsLog::create([
            'workshop_id' => $workshop->id,
            'customer_id' => $customer->id,
            'phone' => $customer->phone,
            'message' => $validated['message'],
            'status' => 'pending',
        ]);

        return redirect()->route('mechanic.sms.index')->with('success', 'پیامک با موفقیت ارسال شد');
    }
}
