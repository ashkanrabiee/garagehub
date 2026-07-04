<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use App\Models\Part;
use Illuminate\Http\Request;

class PartController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $parts = Part::where('workshop_id', $workshop->id)
            ->when($request->search, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->when($request->low_stock, fn ($q) => $q->whereColumn('quantity', '<=', 'low_stock_threshold'))
            ->latest()
            ->paginate(20);

        return view('mechanic.parts.index', compact('parts'));
    }

    public function create()
    {
        return view('mechanic.parts.create');
    }

    public function store(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'part_number' => 'nullable|string|max:50',
            'quantity' => 'required|integer|min:0',
            'unit_price' => 'required|numeric|min:0',
            'low_stock_threshold' => 'integer|min:0',
        ]);

        $validated['workshop_id'] = $workshop->id;

        Part::create($validated);

        return redirect()->route('mechanic.parts.index')->with('success', 'قطعه با موفقیت اضافه شد');
    }

    public function edit(Part $part)
    {
        return view('mechanic.parts.edit', compact('part'));
    }

    public function update(Request $request, Part $part)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'part_number' => 'nullable|string|max:50',
            'quantity' => 'required|integer|min:0',
            'unit_price' => 'required|numeric|min:0',
            'low_stock_threshold' => 'integer|min:0',
        ]);

        $part->update($validated);

        return redirect()->route('mechanic.parts.index')->with('success', 'قطعه با موفقیت بروزرسانی شد');
    }

    public function destroy(Part $part)
    {
        $part->delete();
        return redirect()->route('mechanic.parts.index')->with('success', 'قطعه با موفقیت حذف شد');
    }
}
