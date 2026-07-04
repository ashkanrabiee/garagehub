@extends('layouts.app')
@section('title', 'کاربر جدید')
@section('page-title', 'افزودن کاربر')

@section('content')
<div class="card" style="max-width: 700px;">
    <div class="card-body">
        <form method="POST" action="{{ route('super-admin.users.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">نام</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">ایمیل</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required dir="ltr">
            </div>
            <div class="mb-3">
                <label class="form-label">موبایل</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required dir="ltr">
            </div>
            <div class="mb-3">
                <label class="form-label">رمز عبور</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">تکرار رمز عبور</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" name="is_super_admin" class="form-check-input" value="1">
                <label class="form-check-label">مدیر سیستم</label>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">ذخیره</button>
                <a href="{{ route('super-admin.users.index') }}" class="btn btn-secondary">انصراف</a>
            </div>
        </form>
    </div>
</div>
@endsection
