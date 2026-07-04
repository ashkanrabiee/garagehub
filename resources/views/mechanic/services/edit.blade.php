@extends('layouts.app')
@section('title', 'ویرایش خدمت')
@section('page-title', 'ویرایش خدمت')

@section('content')
<div class="card" style="max-width: 700px;">
    <div class="card-body">
        <form method="POST" action="{{ route('mechanic.services.update', $service) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">دسته‌بندی</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $service->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">نام خدمت</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $service->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">توضیحات</label>
                <textarea name="description" class="form-control" rows="2">{{ old('description', $service->description) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">قیمت پایه (تومان)</label>
                <input type="number" name="base_price" class="form-control" value="{{ old('base_price', $service->base_price) }}" required min="0">
            </div>
            <div class="mb-3 form-check form-switch">
                <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ $service->is_active ? 'checked' : '' }}>
                <label class="form-check-label">فعال</label>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">بروزرسانی</button>
                <a href="{{ route('mechanic.services.index') }}" class="btn btn-secondary">انصراف</a>
            </div>
        </form>
    </div>
</div>
@endsection
