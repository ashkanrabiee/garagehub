<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();
        $customer = $workshop?->customers()->where('user_id', $request->user()->id)->first();

        $invoices = Invoice::where('workshop_id', $workshop->id)
            ->where('customer_id', $customer->id)
            ->with(['workshop', 'repair' => fn ($q) => $q->with('vehicle')])
            ->latest()
            ->paginate(20);

        return view('customer.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['workshop', 'repair' => fn ($q) => $q->with(['vehicle', 'services', 'parts']), 'payments']);

        return view('customer.invoices.show', compact('invoice'));
    }

    public function download(Invoice $invoice)
    {
        $invoice->load(['workshop', 'customer', 'repair' => fn ($q) => $q->with(['vehicle', 'services', 'parts'])]);

        $pdf = Pdf::loadView('pdfs.invoice', compact('invoice'))
            ->setPaper('a4')
            ->setOption('isRTL', true);

        return $pdf->download("invoice-{$invoice->invoice_number}.pdf");
    }
}
