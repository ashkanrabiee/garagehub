<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::latest()->get();
        return view('super-admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('super-admin.plans.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'max_employees' => 'required|integer|min:1',
            'max_vehicles' => 'required|integer|min:1',
            'features' => 'nullable|array',
        ]);

        Plan::create($validated);

        return redirect()->route('super-admin.plans.index')->with('success', 'پلن با موفقیت ایجاد شد');
    }

    public function edit(Plan $plan)
    {
        return view('super-admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, Plan $plan)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'max_employees' => 'required|integer|min:1',
            'max_vehicles' => 'required|integer|min:1',
            'features' => 'nullable|array',
            'is_active' => 'boolean',
        ]);

        $plan->update($validated);

        return redirect()->route('super-admin.plans.index')->with('success', 'پلن با موفقیت بروزرسانی شد');
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();
        return redirect()->route('super-admin.plans.index')->with('success', 'پلن با موفقیت حذف شد');
    }
}
