@extends('layouts.app')
@section('title', $workshop->name)
@section('page-title', $workshop->name)

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5>{{ $workshop->name }}</h5>
                <p class="text-muted"><i class="bi bi-person ms-1"></i> {{ $workshop->owner->name }}</p>
                <p class="text-muted"><i class="bi bi-phone ms-1"></i> {{ $workshop->phone }}</p>
                <p class="text-muted"><i class="bi bi-geo-alt ms-1"></i> {{ $workshop->address ?? '-' }}</p>
                <p>
                    <span class="badge {{ $workshop->is_active ? 'bg-success' : 'bg-danger' }}">{{ $workshop->is_active ? 'فعال' : 'غیرفعال' }}</span>
                </p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="stat-value">{{ number_format($stats['total_customers']) }}</div>
                    <div class="stat-label">مشتریان</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="stat-value">{{ number_format($stats['total_repairs']) }}</div>
                    <div class="stat-label">تعمیرات</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card text-center">
                    <div class="stat-value">{{ number_format($stats['total_revenue']) }}</div>
                    <div class="stat-label">درآمد کل</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
