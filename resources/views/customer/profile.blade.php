@extends('layouts.app')
@section('title', 'پروفایل')
@section('page-title', 'پروفایل من')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div class="card-body">
        <form method="POST" action="{{ route('customer.profile.update') }}">
            @csrf @method('PATCH')
            <div class="mb-3">
                <label class="form-label">نام</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">ایمیل</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required dir="ltr">
            </div>
            <div class="mb-3">
                <label class="form-label">موبایل</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required dir="ltr">
            </div>
            <hr>
            <div class="mb-3">
                <label class="form-label">رمز عبور فعلی</label>
                <input type="password" name="current_password" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">رمز عبور جدید</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">تکرار رمز عبور جدید</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary w-100">بروزرسانی</button>
        </form>
    </div>
</div>
@endsection
