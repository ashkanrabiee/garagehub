<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $services = Service::where('workshop_id', $workshop->id)
            ->with('category')
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->latest()
            ->paginate(20);

        return view('mechanic.services.index', compact('services'));
    }

    public function create(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();
        $categories = ServiceCategory::where('workshop_id', $workshop->id)->get();

        return view('mechanic.services.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $validated = $request->validate([
            'category_id' => 'required|exists:service_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
        ]);

        $validated['workshop_id'] = $workshop->id;

        Service::create($validated);

        return redirect()->route('mechanic.services.index')->with('success', 'خدمت با موفقیت اضافه شد');
    }

    public function edit(Service $service)
    {
        $workshop = request()->user()->currentWorkshop();
        $categories = ServiceCategory::where('workshop_id', $workshop->id)->get();

        return view('mechanic.services.edit', compact('service', 'categories'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:service_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ]);

        $service->update($validated);

        return redirect()->route('mechanic.services.index')->with('success', 'خدمت با موفقیت بروزرسانی شد');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('mechanic.services.index')->with('success', 'خدمت با موفقیت حذف شد');
    }
}
