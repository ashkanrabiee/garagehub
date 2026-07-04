@extends('layouts.app')
@section('title', 'ویرایش مشتری')
@section('page-title', 'ویرایش مشتری')

@section('content')
<div class="card" style="max-width: 700px;">
    <div class="card-body">
        <form method="POST" action="{{ route('mechanic.customers.update', $customer) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">نام و نام خانوادگی</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $customer->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">شماره موبایل</label>
                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $customer->phone) }}" required dir="ltr">
            </div>
            <div class="mb-3">
                <label class="form-label">آدرس</label>
                <textarea name="address" class="form-control" rows="2">{{ old('address', $customer->address) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">یادداشت</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes', $customer->notes) }}</textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">بروزرسانی</button>
                <a href="{{ route('mechanic.customers.index') }}" class="btn btn-secondary">انصراف</a>
            </div>
        </form>
    </div>
</div>
@endsection
