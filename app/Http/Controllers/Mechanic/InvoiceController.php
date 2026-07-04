<?php

namespace App\Http\Controllers\Mechanic;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Repair;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $invoices = Invoice::where('workshop_id', $workshop->id)
            ->with(['customer', 'repair'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->paginate(20);

        return view('mechanic.invoices.index', compact('invoices'));
    }

    public function create(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();
        $repairs = Repair::where('workshop_id', $workshop->id)
            ->where('status', 'ready')
            ->with(['customer', 'vehicle'])
            ->get();

        return view('mechanic.invoices.create', compact('repairs'));
    }

    public function store(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $validated = $request->validate([
            'repair_id' => 'required|exists:repairs,id',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $repair = Repair::with('services', 'parts')->find($validated['repair_id']);

        $serviceTotal = $repair->services->sum('pivot.price');
        $partsTotal = $repair->parts->sum(fn ($p) => $p->pivot->quantity * $p->pivot->unit_price);
        $taxRate = $validated['tax_rate'] ?? 0;
        $discount = $validated['discount'] ?? 0;
        $taxAmount = ($serviceTotal + $partsTotal) * ($taxRate / 100);
        $total = $serviceTotal + $partsTotal + $taxAmount - $discount;

        $invoice = Invoice::create([
            'workshop_id' => $workshop->id,
            'repair_id' => $validated['repair_id'],
            'customer_id' => $repair->customer_id,
            'invoice_number' => Invoice::generateNumber($workshop->id),
            'service_total' => $serviceTotal,
            'parts_total' => $partsTotal,
            'tax_rate' => $taxRate,
            'tax_amount' => $taxAmount,
            'discount' => $discount,
            'total' => $total,
            'status' => 'sent',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('mechanic.invoices.show', $invoice)->with('success', 'فاکتور با موفقیت صادر شد');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['customer', 'repair' => fn ($q) => $q->with(['services', 'parts']), 'payments']);

        return view('mechanic.invoices.show', compact('invoice'));
    }

    public function print(Invoice $invoice)
    {
        $invoice->load(['customer', 'repair' => fn ($q) => $q->with(['services', 'parts']), 'workshop']);

        $pdf = Pdf::loadView('pdfs.invoice', compact('invoice'))
            ->setPaper('a4')
            ->setOption('isRTL', true);

        return $pdf->download("invoice-{$invoice->invoice_number}.pdf");
    }

    public function edit(Invoice $invoice)
    {
        return view('mechanic.invoices.edit', compact('invoice'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'status' => 'required|in:draft,sent,paid,cancelled',
        ]);

        $invoice->update($validated);

        if ($validated['status'] === 'paid' && !$invoice->paid_at) {
            $invoice->update(['paid_at' => now()]);

            Payment::create([
                'workshop_id' => $invoice->workshop_id,
                'invoice_id' => $invoice->id,
                'amount' => $invoice->total,
                'method' => 'cash',
                'paid_at' => now(),
            ]);
        }

        return redirect()->route('mechanic.invoices.index')->with('success', 'فاکتور با موفقیت بروزرسانی شد');
    }
}
