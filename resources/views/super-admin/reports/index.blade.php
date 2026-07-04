@extends('layouts.app')
@section('title', 'گزارش‌های سیستم')
@section('page-title', 'گزارش‌ها')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card"><div class="stat-value text-success">{{ number_format($stats['monthly_revenue']) }}</div><div class="stat-label">درآمد ماهانه</div></div>
    </div>
    <div class="col-md-4">
        <div class="stat-card"><div class="stat-value text-primary">{{ number_format($stats['yearly_revenue']) }}</div><div class="stat-label">درآمد سالانه</div></div>
    </div>
    <div class="col-md-4">
        <div class="stat-card"><div class="stat-value text-info">{{ number_format($stats['total_revenue']) }}</div><div class="stat-label">کل درآمد</div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">نمودار درآمد ماهانه</div>
            <div class="card-body"><canvas id="revenueChart" height="300"></canvas></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">پرفروش‌ترین تعمیرگاه‌ها</div>
            <div class="card-body">
                @forelse($topWorkshops as $ws)
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span>{{ $ws->name }}</span>
                        <span class="badge bg-primary">{{ number_format($ws->invoices_sum_total ?? 0) }}</span>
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
    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: Object.keys(data).map(m => months[m - 1] || m),
            datasets: [{ label: 'درآمد', data: Object.values(data), backgroundColor: 'rgba(30,58,95,0.7)' }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });
</script>
@endpush
