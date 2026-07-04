@extends('layouts.app')
@section('title', 'پلن جدید')
@section('page-title', 'افزودن پلن')

@section('content')
<div class="card" style="max-width: 700px;">
    <div class="card-body">
        <form method="POST" action="{{ route('super-admin.plans.store') }}">
            @csrf
            <div class="mb-3"><label class="form-label">نام</label><input type="text" name="name" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">توضیحات</label><textarea name="description" class="form-control" rows="2"></textarea></div>
            <div class="mb-3"><label class="form-label">قیمت (تومان)</label><input type="number" name="price" class="form-control" required min="0"></div>
            <div class="mb-3"><label class="form-label">مدت (روز)</label><input type="number" name="duration_days" class="form-control" required min="1"></div>
            <div class="row g-3">
                <div class="col-md-6 mb-3"><label class="form-label">حداکثر کارمند</label><input type="number" name="max_employees" class="form-control" required min="1"></div>
                <div class="col-md-6 mb-3"><label class="form-label">حداکثر خودرو</label><input type="number" name="max_vehicles" class="form-control" required min="1"></div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">ذخیره</button>
                <a href="{{ route('super-admin.plans.index') }}" class="btn btn-secondary">انصراف</a>
            </div>
        </form>
    </div>
</div>
@endsection
