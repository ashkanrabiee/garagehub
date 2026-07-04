@extends('layouts.app')
@section('title', 'فاکتورها')
@section('page-title', 'فاکتورها')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex gap-2">
        <a href="{{ route('mechanic.invoices.index') }}" class="btn {{ !request('status') ? 'btn-primary' : 'btn-outline-primary' }}">همه</a>
        <a href="{{ route('mechanic.invoices.index', ['status' => 'paid']) }}" class="btn btn-outline-success">پرداخت شده</a>
        <a href="{{ route('mechanic.invoices.index', ['status' => 'sent']) }}" class="btn btn-outline-warning">ارسال شده</a>
        <a href="{{ route('mechanic.invoices.index', ['status' => 'draft']) }}" class="btn btn-outline-secondary">پیش‌نویس</a>
    </div>
    <a href="{{ route('mechanic.invoices.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg ms-1"></i> فاکتور جدید</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>شماره</th><th>مشتری</th><th>تاریخ</th><th>مبلغ</th><th>وضعیت</th><th>عملیات</th></tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr>
                        <td class="fw-bold">{{ $invoice->invoice_number }}</td>
                        <td>{{ $invoice->customer->name }}</td>
                        <td>{{ jdate($invoice->created_at)->format('Y/m/d') }}</td>
                        <td>{{ number_format($invoice->total) }} تومان</td>
                        <td><span class="badge badge-status status-{{ $invoice->status }}">{{ $invoice->status }}</span></td>
                        <td>
                            <a href="{{ route('mechanic.invoices.show', $invoice) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('mechanic.invoices.print', $invoice) }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-pdf"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">فاکتوری ثبت نشده</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $invoices->withQueryString()->links() }}</div>
@endsection
