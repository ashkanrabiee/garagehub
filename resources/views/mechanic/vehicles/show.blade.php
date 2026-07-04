@extends('layouts.app')
@section('title', 'جزئیات خودرو')
@section('page-title', $vehicle->brand . ' ' . $vehicle->model)

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-car-front fs-1 text-primary mb-3"></i>
                <h5>{{ $vehicle->brand }} {{ $vehicle->model }}</h5>
                <p class="mb-1"><strong>پلاک:</strong> {{ $vehicle->plate_number }}</p>
                <p class="mb-1"><strong>سال:</strong> {{ $vehicle->year }}</p>
                <p class="mb-1"><strong>رنگ:</strong> {{ $vehicle->color ?? '-' }}</p>
                <p class="mb-1"><strong>کیلومتر:</strong> {{ number_format($vehicle->mileage) }} km</p>
                <p class="mb-1"><strong>مالک:</strong> <a href="{{ route('mechanic.customers.show', $vehicle->customer) }}">{{ $vehicle->customer->name }}</a></p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">تاریخچه تعمیرات</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>تاریخ</th><th>وضعیت</th><th>خدمات</th></tr></thead>
                    <tbody>
                        @forelse($vehicle->repairs->take(10) as $repair)
                            <tr>
                                <td>{{ jdate($repair->created_at)->format('Y/m/d') }}</td>
                                <td><span class="badge badge-status status-{{ $repair->status }}">{{ $repair->status }}</span></td>
                                <td>{{ $repair->services->pluck('name')->join(', ') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted">تعمیری ثبت نشده</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
