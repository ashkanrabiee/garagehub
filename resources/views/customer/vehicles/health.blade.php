@extends('layouts.app')
@section('title', 'سلامت خودرو')
@section('page-title', 'سلامت ' . $vehicle->brand . ' ' . $vehicle->model)

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card text-center py-4">
            <div class="display-3 fw-bold {{ $healthScore >= 80 ? 'text-success' : ($healthScore >= 50 ? 'text-warning' : 'text-danger') }}">
                {{ $healthScore }}%
            </div>
            <h5 class="mt-2">امتیاز سلامت خودرو</h5>
            <p class="text-muted">بر اساس آخرین سرویس‌ها و وضعیت قطعات</p>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">یادآوری سرویس‌ها</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>نوع سرویس</th><th>تاریخ سررسید</th><th>کیلومتر</th><th>وضعیت</th></tr></thead>
                    <tbody>
                        @foreach($vehicle->serviceReminders as $reminder)
                            <tr>
                                <td>{{ \App\Models\ServiceReminder::getServiceTypes()[$reminder->service_type] ?? $reminder->service_type }}</td>
                                <td>{{ $reminder->due_date ? jdate($reminder->due_date)->format('Y/m/d') : '-' }}</td>
                                <td>{{ $reminder->due_mileage ? number_format($reminder->due_mileage) : '-' }}</td>
                                <td>
                                    @if($reminder->is_completed)
                                        <span class="badge bg-success">انجام شده</span>
                                    @elseif($reminder->isOverdue())
                                        <span class="badge bg-danger">سررسید گذشته</span>
                                    @else
                                        <span class="badge bg-info">{{ $reminder->getDaysUntilDue() }} روز مانده</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">نمودار هزینه ماهانه</div>
            <div class="card-body"><canvas id="costChart" height="250"></canvas></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const data = @json($monthlyCosts);
    const months = ['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آذر','دی','بهمن','اسفند'];
    new Chart(document.getElementById('costChart'), {
        type: 'line',
        data: {
            labels: Object.keys(data).map(m => months[m - 1] || m),
            datasets: [{ label: 'هزینه (تومان)', data: Object.values(data), borderColor: '#1e3a5f', tension: 0.3 }]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });
</script>
@endpush
