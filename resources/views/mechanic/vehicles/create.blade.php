@extends('layouts.app')
@section('title', 'خودرو جدید')
@section('page-title', 'افزودن خودرو')

@section('content')
<div class="card" style="max-width: 700px;">
    <div class="card-body">
        <form method="POST" action="{{ route('mechanic.vehicles.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">مالک خودرو</label>
                <select name="customer_id" class="form-select" required>
                    <option value="">انتخاب مشتری</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }} - {{ $customer->phone }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row g-3">
                <div class="col-md-6 mb-3">
                    <label class="form-label">پلاک</label>
                    <input type="text" name="plate_number" class="form-control" value="{{ old('plate_number') }}" required dir="ltr">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">برند</label>
                    <input type="text" name="brand" class="form-control" value="{{ old('brand') }}" required placeholder="مثال: پراید، پژو">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">مدل</label>
                    <input type="text" name="model" class="form-control" value="{{ old('model') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">سال ساخت</label>
                    <input type="number" name="year" class="form-control" value="{{ old('year') }}" required min="1300" max="1500">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">رنگ</label>
                    <input type="text" name="color" class="form-control" value="{{ old('color') }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">کیلومتر</label>
                    <input type="number" name="mileage" class="form-control" value="{{ old('mileage', 0) }}" required min="0">
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">ذخیره</button>
                <a href="{{ route('mechanic.vehicles.index') }}" class="btn btn-secondary">انصراف</a>
            </div>
        </form>
    </div>
</div>
@endsection
