@extends('layouts.app')
@section('title', 'جزئیات مشتری')
@section('page-title', $customer->name)

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;">
                    <i class="bi bi-person fs-1 text-primary"></i>
                </div>
                <h5>{{ $customer->name }}</h5>
                <p class="text-muted mb-1"><i class="bi bi-phone ms-1"></i> {{ $customer->phone }}</p>
                @if($customer->address)
                    <p class="text-muted mb-1"><i class="bi bi-geo-alt ms-1"></i> {{ $customer->address }}</p>
                @endif
                <p class="text-muted"><i class="bi bi-star ms-1"></i> امتیاز وفاداری: {{ $customer->loyalty_points }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">خودروها</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>پلاک</th><th>برند</th><th>مدل</th><th>سال</th></tr></thead>
                    <tbody>
                        @forelse($customer->vehicles as $vehicle)
                            <tr>
                                <td>{{ $vehicle->plate_number }}</td>
                                <td>{{ $vehicle->brand }}</td>
                                <td>{{ $vehicle->model }}</td>
                                <td>{{ $vehicle->year }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">خودرویی ثبت نشده</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-header">آخرین تعمیرات</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>تاریخ</th><th>خودرو</th><th>وضعیت</th></tr></thead>
                    <tbody>
                        @forelse($customer->repairs as $repair)
                            <tr>
                                <td>{{ jdate($repair->created_at)->format('Y/m/d') }}</td>
                                <td>{{ $repair->vehicle->brand }} {{ $repair->vehicle->model }}</td>
                                <td><span class="badge badge-status status-{{ $repair->status }}">{{ $repair->status }}</span></td>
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
