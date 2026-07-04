@extends('layouts.app')
@section('title', 'نوبت‌ها')
@section('page-title', 'نوبت‌دهی')

@section('content')
<div class="d-flex justify-content-end mb-4">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newAppointmentModal">
        <i class="bi bi-plus-lg ms-1"></i> رزرو نوبت جدید
    </button>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>تاریخ</th><th>خودرو</th><th>وضعیت</th><th>عملیات</th></tr></thead>
            <tbody>
                @forelse($appointments as $appointment)
                    <tr>
                        <td>{{ jdate($appointment->scheduled_at)->format('Y/m/d H:i') }}</td>
                        <td>{{ $appointment->vehicle->brand }} {{ $appointment->vehicle->model }}</td>
                        <td><span class="badge badge-status status-{{ $appointment->status }}">{{ $appointment->status }}</span></td>
                        <td>
                            @if(in_array($appointment->status, ['pending', 'confirmed']))
                                <form method="POST" action="{{ route('customer.appointments.cancel', $appointment) }}">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('آیا مطمئن هستید؟')">لغو</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">نوبتی ثبت نشده</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="newAppointmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('customer.appointments.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">رزرو نوبت جدید</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">خودرو</label>
                        <select name="vehicle_id" class="form-select" required>
                            <option value="">انتخاب خودرو</option>
                            @foreach(auth()->user()->currentWorkshop()->vehicles()->where('customer_id', auth()->user()->currentWorkshop()->customers()->where('user_id', auth()->user()->id)->first()->id ?? 0)->get() as $v)
                                <option value="{{ $v->id }}">{{ $v->brand }} {{ $v->model }} - {{ $v->plate_number }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">تاریخ و ساعت</label>
                        <input type="datetime-local" name="scheduled_at" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">توضیحات</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">ثبت نوبت</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
