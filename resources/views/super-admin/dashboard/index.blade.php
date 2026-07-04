@extends('layouts.app')
@section('title', 'داشبورد مدیر سیستم')
@section('page-title', 'داشبورد')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-people"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['total_users']) }}</div>
                    <div class="stat-label">کل کاربران</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-shop"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['active_workshops']) }}</div>
                    <div class="stat-label">تعمیرگاه فعال</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-person-check"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['total_customers']) }}</div>
                    <div class="stat-label">کل مشتریان</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-currency-dollar"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['total_revenue']) }}</div>
                    <div class="stat-label">کل درآمد (تومان)</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">آخرین تعمیرگاه‌ها</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>نام</th>
                            <th>مالک</th>
                            <th>تلفن</th>
                            <th>وضعیت</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stats['recent_workshops'] as $workshop)
                            <tr>
                                <td><a href="{{ route('super-admin.workshops.show', $workshop) }}">{{ $workshop->name }}</a></td>
                                <td>{{ $workshop->owner->name }}</td>
                                <td>{{ $workshop->phone }}</td>
                                <td>
                                    <span class="badge {{ $workshop->is_active ? 'bg-success' : 'bg-danger' }}">
                                        {{ $workshop->is_active ? 'فعال' : 'غیرفعال' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">تعمیرگاهی ثبت نشده</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">آخرین فاکتورها</div>
            <div class="card-body">
                @forelse($stats['recent_invoices'] as $invoice)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-bold small">{{ $invoice->invoice_number }}</div>
                            <small class="text-muted">{{ $invoice->customer->name }}</small>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold text-primary">{{ number_format($invoice->total) }} تومان</div>
                            <span class="badge badge-status status-{{ $invoice->status }}">{{ $invoice->status }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center py-3">فاکتوری ثبت نشده</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
