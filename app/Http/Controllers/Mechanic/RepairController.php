<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Part;
use App\Models\Repair;
use App\Models\Service;
use App\Models\Vehicle;
use Barryvdh\DomPDF\Facade\Pdf;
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

        return view('mechanic.repairs.index', compact('repairs'));
    }

    public function create(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();
        $customers = Customer::where('workshop_id', $workshop->id)->get();
        $vehicles = Vehicle::where('workshop_id', $workshop->id)->get();
        $services = Service::where('workshop_id', $workshop->id)->where('is_active', true)->get();
        $parts = Part::where('workshop_id', $workshop->id)->where('quantity', '>', 0)->get();

        return view('mechanic.repairs.create', compact('customers', 'vehicles', 'services', 'parts'));
    }

    public function store(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'diagnosis' => 'nullable|string',
            'notes' => 'nullable|string',
            'service_ids' => 'required|array|min:1',
            'service_ids.*' => 'exists:services,id',
            'service_prices' => 'required|array|min:1',
            'part_ids' => 'nullable|array',
            'part_ids.*' => 'exists:parts,id',
            'part_quantities' => 'nullable|array',
            'part_prices' => 'nullable|array',
        ]);

        $repair = Repair::create([
            'workshop_id' => $workshop->id,
            'customer_id' => $validated['customer_id'],
            'vehicle_id' => $validated['vehicle_id'],
            'appointment_id' => $validated['appointment_id'] ?? null,
            'mechanic_id' => $request->user()->id,
            'status' => 'waiting',
            'diagnosis' => $validated['diagnosis'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        foreach ($validated['service_ids'] as $index => $serviceId) {
            $repair->services()->attach($serviceId, [
                'price' => $validated['service_prices'][$index],
            ]);
        }

        if (!empty($validated['part_ids'])) {
            foreach ($validated['part_ids'] as $index => $partId) {
                if (!empty($validated['part_quantities'][$index])) {
                    $repair->parts()->attach($partId, [
                        'quantity' => $validated['part_quantities'][$index],
                        'unit_price' => $validated['part_prices'][$index],
                    ]);

                    Part::find($partId)->useStock($validated['part_quantities'][$index]);
                }
            }
        }

        return redirect()->route('mechanic.repairs.show', $repair)->with('success', 'تعمیر با موفقیت ثبت شد');
    }

    public function show(Repair $repair)
    {
        $repair->load(['customer', 'vehicle', 'mechanic', 'services', 'parts', 'invoice', 'review', 'media']);

        return view('mechanic.repairs.show', compact('repair'));
    }

    public function edit(Repair $repair)
    {
        $workshop = request()->user()->currentWorkshop();
        $customers = Customer::where('workshop_id', $workshop->id)->get();
        $vehicles = Vehicle::where('workshop_id', $workshop->id)->get();
        $services = Service::where('workshop_id', $workshop->id)->where('is_active', true)->get();
        $parts = Part::where('workshop_id', $workshop->id)->where('quantity', '>', 0)->get();

        $repair->load('services', 'parts');

        return view('mechanic.repairs.edit', compact('repair', 'customers', 'vehicles', 'services', 'parts'));
    }

    public function updateStatus(Repair $repair, Request $request)
    {
        $validated = $request->validate([
            'status' => 'required|in:waiting,in_repair,ready,delivered',
        ]);

        $updates = ['status' => $validated['status']];

        match ($validated['status']) {
            'in_repair' => $updates['started_at'] = now(),
            'ready' => $updates['completed_at'] = now(),
            'delivered' => $updates['delivered_at'] = now(),
            default => null,
        };

        $repair->update($updates);

        return redirect()->back()->with('success', 'وضعیت تعمیر بروزرسانی شد');
    }

    public function pdf(Repair $repair)
    {
        $repair->load(['customer', 'vehicle', 'services', 'parts', 'workshop']);

        $pdf = Pdf::loadView('pdfs.repair', compact('repair'))
            ->setPaper('a4')
            ->setOption('isRTL', true);

        return $pdf->download("repair-{$repair->id}.pdf");
    }
}
