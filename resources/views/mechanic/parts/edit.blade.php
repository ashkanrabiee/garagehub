@extends('layouts.app')
@section('title', 'ویرایش قطعه')
@section('page-title', 'ویرایش قطعه')

@section('content')
<div class="card" style="max-width: 700px;">
    <div class="card-body">
        <form method="POST" action="{{ route('mechanic.parts.update', $part) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">نام قطعه</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $part->name) }}" required>
            </div>
            <div class="row g-3">
                <div class="col-md-6 mb-3">
                    <label class="form-label">کد قطعه</label>
                    <input type="text" name="part_number" class="form-control" value="{{ old('part_number', $part->part_number) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">تعداد</label>
                    <input type="number" name="quantity" class="form-control" value="{{ old('quantity', $part->quantity) }}" required min="0">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">قیمت واحد (تومان)</label>
                    <input type="number" name="unit_price" class="form-control" value="{{ old('unit_price', $part->unit_price) }}" required min="0">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">آستانه هشدار</label>
                    <input type="number" name="low_stock_threshold" class="form-control" value="{{ old('low_stock_threshold', $part->low_stock_threshold) }}" min="0">
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">بروزرسانی</button>
                <a href="{{ route('mechanic.parts.index') }}" class="btn btn-secondary">انصراف</a>
            </div>
        </form>
    </div>
</div>
@endsection
