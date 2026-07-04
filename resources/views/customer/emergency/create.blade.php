@extends('layouts.app')
@section('title', 'درخواست امداد')
@section('page-title', 'درخواست امداد')

@section('content')
<div class="card border-danger" style="max-width: 600px; margin: 0 auto;">
    <div class="card-header bg-danger text-white text-center">
        <i class="bi bi-exclamation-triangle fs-3"></i>
        <h5 class="mt-2 mb-0">خودرو من خراب شده است</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('customer.emergency.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">شماره تماس</label>
                <input type="text" name="phone" class="form-control" value="{{ auth()->user()->phone }}" required dir="ltr">
            </div>
            <div class="mb-3">
                <label class="form-label">توضیحات</label>
                <textarea name="description" class="form-control" rows="3" placeholder="توضیحات خرابی..."></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">موقعیت مکانی</label>
                <button type="button" class="btn btn-outline-primary w-100" onclick="getLocation()">
                    <i class="bi bi-geo-alt ms-1"></i> دریافت موقعیت فعلی
                </button>
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">
                <small class="text-muted" id="locationStatus"></small>
            </div>
            <button type="submit" class="btn btn-danger w-100 btn-lg" onclick="return confirm('آیا از ارسال درخواست امداد مطمئن هستید؟')">
                <i class="bi bi-send ms-1"></i> ارسال درخواست امداد
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function getLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            pos => {
                document.getElementById('latitude').value = pos.coords.latitude;
                document.getElementById('longitude').value = pos.coords.longitude;
                document.getElementById('locationStatus').textContent = 'موقعیت دریافت شد';
            },
            () => {
                document.getElementById('locationStatus').textContent = 'امکان دریافت موقعیت وجود ندارد';
            }
        );
    }
}
</script>
@endpush
