@extends('layouts.app')
@section('title', 'ویرایش پلن')
@section('page-title', 'ویرایش پلن')

@section('content')
<div class="card" style="max-width: 700px;">
    <div class="card-body">
        <form method="POST" action="{{ route('super-admin.plans.update', $plan) }}">
            @csrf @method('PUT')
            <div class="mb-3"><label class="form-label">نام</label><input type="text" name="name" class="form-control" value="{{ old('name', $plan->name) }}" required></div>
            <div class="mb-3"><label class="form-label">توضیحات</label><textarea name="description" class="form-control" rows="2">{{ old('description', $plan->description) }}</textarea></div>
            <div class="mb-3"><label class="form-label">قیمت (تومان)</label><input type="number" name="price" class="form-control" value="{{ old('price', $plan->price) }}" required min="0"></div>
            <div class="mb-3"><label class="form-label">مدت (روز)</label><input type="number" name="duration_days" class="form-control" value="{{ old('duration_days', $plan->duration_days) }}" required min="1"></div>
            <div class="row g-3">
                <div class="col-md-6 mb-3"><label class="form-label">حداکثر کارمند</label><input type="number" name="max_employees" class="form-control" value="{{ old('max_employees', $plan->max_employees) }}" required min="1"></div>
                <div class="col-md-6 mb-3"><label class="form-label">حداکثر خودرو</label><input type="number" name="max_vehicles" class="form-control" value="{{ old('max_vehicles', $plan->max_vehicles) }}" required min="1"></div>
            </div>
            <div class="mb-3 form-check form-switch">
                <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ $plan->is_active ? 'checked' : '' }}>
                <label class="form-check-label">فعال</label>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">بروزرسانی</button>
                <a href="{{ route('super-admin.plans.index') }}" class="btn btn-secondary">انصراف</a>
            </div>
        </form>
    </div>
</div>
@endsection
