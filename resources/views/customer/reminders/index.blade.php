@extends('layouts.app')
@section('title', 'یادآوری سرویس‌ها')
@section('page-title', 'یادآوری سرویس‌ها')

@section('content')
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>خودرو</th><th>نوع سرویس</th><th>سررسید</th><th>کیلومتر</th><th>وضعیت</th></tr></thead>
            <tbody>
                @forelse($reminders as $reminder)
                    <tr>
                        <td>{{ $reminder->vehicle->brand }} {{ $reminder->vehicle->model }}</td>
                        <td>{{ \App\Models\ServiceReminder::getServiceTypes()[$reminder->service_type] ?? $reminder->service_type }}</td>
                        <td>{{ $reminder->due_date ? jdate($reminder->due_date)->format('Y/m/d') : '-' }}</td>
                        <td>{{ $reminder->due_mileage ? number_format($reminder->due_mileage) : '-' }}</td>
                        <td>
                            @if($reminder->isOverdue())
                                <span class="badge bg-danger">سررسید گذشته</span>
                            @else
                                <span class="badge bg-info">{{ $reminder->getDaysUntilDue() }} روز مانده</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">یادآوری فعالی ندارید</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
