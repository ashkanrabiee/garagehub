@extends('layouts.app')
@section('title', 'فاکتور ' . $invoice->invoice_number)
@section('page-title', 'فاکتور ' . $invoice->invoice_number)

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>فاکتور {{ $invoice->invoice_number }}</span>
                <div class="d-flex gap-2">
                    <a href="{{ route('mechanic.invoices.print', $invoice) }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-pdf"></i> چاپ PDF</a>
                    @if($invoice->status !== 'paid')
                        <form method="POST" action="{{ route('mechanic.invoices.update', $invoice) }}">
                            @csrf @method('PUT')
                            <input type="hidden" name="status" value="paid">
                            <button class="btn btn-sm btn-success">تایید پرداخت</button>
                        </form>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <strong>مشتری:</strong> {{ $invoice->customer->name }}<br>
                        <strong>موبایل:</strong> {{ $invoice->customer->phone }}
                    </div>
                    <div class="col-md-6 text-md-start">
                        <strong>تاریخ:</strong> {{ jdate($invoice->created_at)->format('Y/m/d') }}<br>
                        <strong>وضعیت:</strong> <span class="badge badge-status status-{{ $invoice->status }}">{{ $invoice->status }}</span>
                    </div>
                </div>

                <table class="table">
                    <thead><tr><th>شرح</th><th class="text-start">مبلغ</th></tr></thead>
                    <tbody>
                        @foreach($invoice->repair->services as $service)
                            <tr><td>خدمت: {{ $service->name }}</td><td class="text-start">{{ number_format($service->pivot->price) }} تومان</td></tr>
                        @endforeach
                        @foreach($invoice->repair->parts as $part)
                            <tr><td>قطعه: {{ $part->name }} (x{{ $part->pivot->quantity }})</td><td class="text-start">{{ number_format($part->pivot->quantity * $part->pivot->unit_price) }} تومان</td></tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td>جمع خدمات</td><td class="text-start">{{ number_format($invoice->service_total) }} تومان</td></tr>
                        <tr><td>جمع قطعات</td><td class="text-start">{{ number_format($invoice->parts_total) }} تومان</td></tr>
                        @if($invoice->tax_amount > 0)
                            <tr><td>مالیات ({{ $invoice->tax_rate }}%)</td><td class="text-start">{{ number_format($invoice->tax_amount) }} تومان</td></tr>
                        @endif
                        @if($invoice->discount > 0)
                            <tr><td>تخفیف</td><td class="text-start text-danger">-{{ number_format($invoice->discount) }} تومان</td></tr>
                        @endif
                        <tr class="fw-bold fs-5"><td>مبلغ نهایی</td><td class="text-start text-primary">{{ number_format($invoice->total) }} تومان</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">پرداخت‌ها</div>
            <div class="card-body">
                @forelse($invoice->payments as $payment)
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <div>
                            <div>{{ number_format($payment->amount) }} تومان</div>
                            <small class="text-muted">{{ $payment->method }} - {{ jdate($payment->paid_at)->format('Y/m/d') }}</small>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center">پرداختی ثبت نشده</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
