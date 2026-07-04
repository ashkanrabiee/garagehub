@extends('layouts.app')
@section('title', 'فاکتورها')
@section('page-title', 'فاکتورهای من')

@section('content')
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>شماره</th><th>تاریخ</th><th>مبلغ</th><th>وضعیت</th><th>عملیات</th></tr></thead>
            <tbody>
                @forelse($invoices as $invoice)
                    <tr>
                        <td class="fw-bold">{{ $invoice->invoice_number }}</td>
                        <td>{{ jdate($invoice->created_at)->format('Y/m/d') }}</td>
                        <td>{{ number_format($invoice->total) }} تومان</td>
                        <td><span class="badge badge-status status-{{ $invoice->status }}">{{ $invoice->status }}</span></td>
                        <td>
                            <a href="{{ route('customer.invoices.show', $invoice) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('customer.invoices.download', $invoice) }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-download"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">فاکتوری ثبت نشده</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $invoices->links() }}</div>
@endsection
