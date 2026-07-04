@extends('layouts.app')
@section('title', 'پیامک')
@section('page-title', 'ارسال پیامک')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">ارسال پیامک</div>
            <div class="card-body">
                <form method="POST" action="{{ route('mechanic.sms.send') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">مشتری</label>
                        <select name="customer_id" class="form-select" required>
                            <option value="">انتخاب مشتری</option>
                            @foreach(\App\Models\Customer::where('workshop_id', session('current_workshop_id'))->get() as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }} - {{ $customer->phone }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">متن پیامک</label>
                        <textarea name="message" class="form-control" rows="4" required maxlength="500" placeholder="متن پیامک را بنویسید..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-send ms-1"></i> ارسال</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">تاریخچه ارسال</div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead><tr><th>مشتری</th><th>شماره</th><th>متن</th><th>وضعیت</th><th>تاریخ</th></tr></thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>{{ $log->customer->name }}</td>
                                <td dir="ltr">{{ $log->phone }}</td>
                                <td>{{ Str::limit($log->message, 50) }}</td>
                                <td><span class="badge {{ $log->status === 'sent' ? 'bg-success' : ($log->status === 'failed' ? 'bg-danger' : 'bg-warning') }}">{{ $log->status }}</span></td>
                                <td>{{ jdate($log->created_at)->format('Y/m/d H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">پیامکی ارسال نشده</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
