@extends('layouts.app')
@section('title', 'خودروهای من')
@section('page-title', 'خودروهای من')

@section('content')
<div class="row g-4">
    @forelse($vehicles as $vehicle)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-car-front fs-1 text-primary mb-3"></i>
                    <h5>{{ $vehicle->brand }} {{ $vehicle->model }}</h5>
                    <p class="text-muted mb-1">پلاک: {{ $vehicle->plate_number }}</p>
                    <p class="text-muted mb-1">کیلومتر: {{ number_format($vehicle->mileage) }}</p>
                    <div class="mt-3">
                        <a href="{{ route('customer.vehicles.show', $vehicle) }}" class="btn btn-primary btn-sm">جزئیات</a>
                        <a href="{{ route('customer.vehicles.health', $vehicle) }}" class="btn btn-outline-success btn-sm">سلامت خودرو</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center text-muted py-5">خودرویی ثبت نشده</div>
    @endforelse
</div>
@endsection
