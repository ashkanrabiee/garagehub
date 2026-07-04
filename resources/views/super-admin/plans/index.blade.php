@extends('layouts.app')
@section('title', 'پلن‌ها')
@section('page-title', 'مدیریت پلن‌ها')

@section('content')
<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('super-admin.plans.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg ms-1"></i> پلن جدید</a>
</div>

<div class="row g-4">
    @forelse($plans as $plan)
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $plan->name }}</h5>
                    <div class="display-6 fw-bold text-primary my-3">{{ number_format($plan->price) }}<small class="fs-6"> تومان</small></div>
                    <p class="text-muted">{{ $plan->description }}</p>
                    <ul class="list-unstyled">
                        <li><i class="bi bi-check-circle text-success ms-1"></i> {{ $plan->max_employees }} کارمند</li>
                        <li><i class="bi bi-check-circle text-success ms-1"></i> {{ $plan->max_vehicles }} خودرو</li>
                        <li><i class="bi bi-check-circle text-success ms-1"></i> {{ $plan->duration_days }} روز</li>
                    </ul>
                    <div class="d-flex gap-2 justify-content-center mt-3">
                        <a href="{{ route('super-admin.plans.edit', $plan) }}" class="btn btn-outline-primary btn-sm">ویرایش</a>
                        <form method="POST" action="{{ route('super-admin.plans.destroy', $plan) }}" onsubmit="return confirm('آیا مطمئن هستید؟')">
                            @csrf @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm">حذف</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center text-muted py-5">پلنی ثبت نشده</div>
    @endforelse
</div>
@endsection
