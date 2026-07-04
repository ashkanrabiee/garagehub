@extends('layouts.app')
@section('title', 'تعمیرات من')
@section('page-title', 'تعمیرات')

@section('content')
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>تاریخ</th><th>خودرو</th><th>خدمات</th><th>وضعیت</th><th>عملیات</th></tr></thead>
            <tbody>
                @forelse($repairs as $repair)
                    <tr>
                        <td>{{ jdate($repair->created_at)->format('Y/m/d') }}</td>
                        <td>{{ $repair->vehicle->brand }} {{ $repair->vehicle->model }}</td>
                        <td>{{ $repair->services->pluck('name')->join(', ') }}</td>
                        <td><span class="badge badge-status status-{{ $repair->status }}">
                            @switch($repair->status)
                                @case('waiting') در انتظار @break
                                @case('in_repair') در حال تعمیر @break
                                @case('ready') آماده تحویل @break
                                @case('delivered') تحویل داده شده @break
                            @endswitch
                        </span></td>
                        <td><a href="{{ route('customer.repairs.show', $repair) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">تعمیری ثبت نشده</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $repairs->links() }}</div>
@endsection
