<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();

        $invoices = Invoice::where('workshop_id', $workshop->id)
            ->with(['customer', 'repair'])
            ->latest()
            ->paginate(20);

        return $invoices;
    }

    public function myInvoices(Request $request)
    {
        $workshop = $request->user()->currentWorkshop();
        $customer = $workshop?->customers()->where('user_id', $request->user()->id)->first();

        $invoices = Invoice::where('workshop_id', $workshop->id)
            ->where('customer_id', $customer->id)
            ->with(['repair' => fn ($q) => $q->with('vehicle')])
            ->latest()
            ->paginate(20);

        return $invoices;
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['customer', 'repair' => fn ($q) => $q->with(['vehicle', 'services', 'parts']), 'payments']);

        return $invoice;
    }
}
