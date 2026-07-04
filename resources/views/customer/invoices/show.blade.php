@extends('layouts.app')
@section('title', 'فاکتور ' . $invoice->invoice_number)
@section('page-title', 'فاکتور ' . $invoice->invoice_number)

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-header d-flex justify-content-between">
        <span>فاکتور {{ $invoice->invoice_number }}</span>
        <a href="{{ route('customer.invoices.download', $invoice) }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-download"></i> دانلود PDF</a>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-6">
                <strong>مشتری:</strong> {{ $invoice->customer->name }}<br>
                <strong>موبایل:</strong> {{ $invoice->customer->phone }}
            </div>
            <div class="col-6 text-end">
                <strong>تاریخ:</strong> {{ jdate($invoice->created_at)->format('Y/m/d') }}<br>
                <strong>وضعیت:</strong> <span class="badge badge-status status-{{ $invoice->status }}">{{ $invoice->status }}</span>
            </div>
        </div>
        <table class="table">
            <thead><tr><th>شرح</th><th class="text-end">مبلغ</th></tr></thead>
            <tbody>
                @foreach($invoice->repair->services as $service)
                    <tr><td>{{ $service->name }}</td><td class="text-end">{{ number_format($service->pivot->price) }} تومان</td></tr>
                @endforeach
                @foreach($invoice->repair->parts as $part)
                    <tr><td>{{ $part->name }} (x{{ $part->pivot->quantity }})</td><td class="text-end">{{ number_format($part->pivot->quantity * $part->pivot->unit_price) }} تومان</td></tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr><td>جمع</td><td class="text-end">{{ number_format($invoice->service_total + $invoice->parts_total) }} تومان</td></tr>
                @if($invoice->tax_amount > 0)<tr><td>مالیات</td><td class="text-end">{{ number_format($invoice->tax_amount) }} تومان</td></tr>@endif
                @if($invoice->discount > 0)<tr><td>تخفیف</td><td class="text-end text-danger">-{{ number_format($invoice->discount) }} تومان</td></tr>@endif
                <tr class="fw-bold fs-5"><td>نهایی</td><td class="text-end text-primary">{{ number_format($invoice->total) }} تومان</td></tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
