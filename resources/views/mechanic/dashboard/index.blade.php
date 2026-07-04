@extends('layouts.app')
@section('title', 'داشبورد تعمیرگاه')
@section('page-title', 'داشبورد')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-car-front"></i></div>
                <div>
                    <div class="stat-value">{{ $stats['today_vehicles'] }}</div>
                    <div class="stat-label">خودروهای امروز</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-calendar-check"></i></div>
                <div>
                    <div class="stat-value">{{ $stats['today_appointments'] }}</div>
                    <div class="stat-label">نوبت‌های امروز</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-cash-stack"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['daily_revenue']) }}</div>
                    <div class="stat-label">درآمد روزانه</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-currency-dollar"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['monthly_revenue']) }}</div>
                    <div class="stat-label">درآمد ماهانه</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary"><i class="bi bi-people"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($stats['total_customers']) }}</div>
                    <div class="stat-label">تعداد مشتریان</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>نوبت‌های امروز</span>
                <a href="{{ route('mechanic.appointments.index') }}" class="btn btn-sm btn-outline-primary">مشاهده همه</a>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ساعت</th>
                            <th>مشتری</th>
                            <th>خودرو</th>
                            <th>وضعیت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($todayAppointments as $appointment)
                            <tr>
                                <td>{{ jdate($appointment->scheduled_at)->format('H:i') }}</td>
                                <td>{{ $appointment->customer->name }}</td>
                                <td>{{ $appointment->vehicle->brand }} {{ $appointment->vehicle->model }}</td>
                                <td><span class="badge badge-status status-{{ $appointment->status }}">{{ $appointment->status }}</span></td>
                                <td>
                                    @if($appointment->status === 'pending')
                                        <form method="POST" action="{{ route('mechanic.appointments.confirm', $appointment) }}" class="d-inline">
                                            @csrf @method('PATCH')
                                            <button class="btn btn-sm btn-success">تایید</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">نوبتی برای امروز ثبت نشده</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">آخرین تعمیرات</div>
            <div class="card-body">
                @forelse($recentRepairs as $repair)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-bold small">{{ $repair->customer->name }}</div>
                            <small class="text-muted">{{ $repair->vehicle->brand }} - پلاک {{ $repair->vehicle->plate_number }}</small>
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
@endsection
