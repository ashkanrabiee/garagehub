@extends('layouts.app')
@section('title', 'گزارش‌ها')
@section('page-title', 'گزارش‌ها')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value text-success">{{ number_format($stats['daily_revenue']) }}</div>
            <div class="stat-label">درآمد روزانه (تومان)</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value text-primary">{{ number_format($stats['monthly_revenue']) }}</div>
            <div class="stat-label">درآمد ماهانه (تومان)</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-value text-info">{{ number_format($stats['total_revenue']) }}</div>
            <div class="stat-label">کل درآمد (تومان)</div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="stat-value">{{ number_format($stats['total_customers']) }}</div>
            <div class="stat-label">تعداد مشتریان</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="stat-value">{{ number_format($stats['total_vehicles']) }}</div>
            <div class="stat-label">تعداد خودروها</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="stat-value">{{ number_format($stats['total_repairs']) }}</div>
            <div class="stat-label">تعداد تعمیرات</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">نمودار درآمد ماهانه</div>
            <div class="card-body">
                <canvas id="revenueChart" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">پرفروش‌ترین خدمات</div>
            <div class="card-body">
                @forelse($topServices as $service)
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span>{{ $service->name }}</span>
                        <span class="badge bg-primary">{{ $service->repairs_count }}</span>
                    </div>
                @empty
                    <p class="text-muted text-center">داده‌ای موجود نیست</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const months = ['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آذر','دی','بهمن','اسفند','فروردین'];
    const data = @json($monthlyRevenue);
    const labels = Object.keys(data).map(m => months[m - 1] || m);
    const values = Object.values(data);

    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'درآمد (تومان)',
                data: values,
                backgroundColor: 'rgba(30, 58, 95, 0.7)',
                borderColor: 'rgba(30, 58, 95, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endpush
