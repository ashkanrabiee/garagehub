@extends('layouts.app')
@section('title', 'داشبورد مشتری')
@section('page-title', 'داشبورد')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card text-center">
            <div class="stat-icon bg-primary bg-opacity-10 text-primary mx-auto mb-2"><i class="bi bi-car-front"></i></div>
            <div class="stat-value">{{ $stats['total_vehicles'] }}</div>
            <div class="stat-label">خودروها</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card text-center">
            <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto mb-2"><i class="bi bi-calendar-check"></i></div>
            <div class="stat-value">{{ $upcomingAppointments->count() }}</div>
            <div class="stat-label">نوبت‌های آینده</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card text-center">
            <div class="stat-icon bg-info bg-opacity-10 text-info mx-auto mb-2"><i class="bi bi-wrench"></i></div>
            <div class="stat-value">{{ $stats['total_repairs'] }}</div>
            <div class="stat-label">تعمیرات</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card text-center">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning mx-auto mb-2"><i class="bi bi-cash"></i></div>
            <div class="stat-value">{{ number_format($stats['total_spent']) }}</div>
            <div class="stat-label">هزینه کل</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">نوبت‌های آینده</div>
            <div class="card-body">
                @forelse($upcomingAppointments as $appointment)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-bold small">{{ $appointment->vehicle->brand }} {{ $appointment->vehicle->model }}</div>
                            <small class="text-muted">{{ jdate($appointment->scheduled_at)->format('Y/m/d H:i') }}</small>
                        </div>
                        <span class="badge badge-status status-{{ $appointment->status }}">{{ $appointment->status }}</span>
                    </div>
                @empty
                    <p class="text-muted text-center py-3">نوبت آینده‌ای ندارید</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">آخرین تعمیرات</div>
            <div class="card-body">
                @forelse($recentRepairs as $repair)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-bold small">{{ $repair->vehicle->brand }} {{ $repair->vehicle->model }}</div>
                            <small class="text-muted">{{ jdate($repair->created_at)->format('Y/m/d') }}</small>
                        </div>
                        <span class="badge badge-status status-{{ $repair->status }}">
                            @switch($repair->status)
                                @case('waiting') در انتظار @break
                                @case('in_repair') در حال تعمیر @break
                                @case('ready') آماده تحویل @break
                                @case('delivered') تحویل داده شده @break
                            @endswitch
                        </span>
                    </div>
                @empty
                    <p class="text-muted text-center py-3">تعمیری ثبت نشده</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="row g-4 mt-2">
    <div class="col-6 col-md-3">
        <a href="{{ route('customer.vehicles.index') }}" class="card text-decoration-none text-center p-3 h-100">
            <i class="bi bi-car-front fs-1 text-primary"></i>
            <div class="mt-2 fw-bold">خودروهای من</div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('customer.appointments.index') }}" class="card text-decoration-none text-center p-3 h-100">
            <i class="bi bi-calendar-plus fs-1 text-success"></i>
            <div class="mt-2 fw-bold">رزرو نوبت</div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('customer.invoices.index') }}" class="card text-decoration-none text-center p-3 h-100">
            <i class="bi bi-receipt fs-1 text-warning"></i>
            <div class="mt-2 fw-bold">فاکتورها</div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('customer.emergency.create') }}" class="card text-decoration-none text-center p-3 h-100 border-danger">
            <i class="bi bi-exclamation-triangle fs-1 text-danger"></i>
            <div class="mt-2 fw-bold text-danger">درخواست امداد</div>
        </a>
    </div>
</div>
@endsection
