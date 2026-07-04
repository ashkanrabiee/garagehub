<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ServiceReminder;
use Illuminate\Http\Request;

class ReminderController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();
        $customer = $workshop?->customers()->where('user_id', $request->user()->id)->first();

        $reminders = ServiceReminder::where('workshop_id', $workshop->id)
            ->whereHas('vehicle', fn ($q) => $q->where('customer_id', $customer->id))
            ->with('vehicle')
            ->where('is_completed', false)
            ->orderBy('due_date')
            ->get();

        return view('customer.reminders.index', compact('reminders'));
    }
}
