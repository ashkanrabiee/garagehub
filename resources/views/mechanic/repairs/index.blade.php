@extends('layouts.app')
@section('title', 'تعمیرات')
@section('page-title', 'تعمیرات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex gap-2">
        <a href="{{ route('mechanic.repairs.index') }}" class="btn {{ !request('status') ? 'btn-primary' : 'btn-outline-primary' }}">همه</a>
        <a href="{{ route('mechanic.repairs.index', ['status' => 'waiting']) }}" class="btn {{ request('status')=='waiting' ? 'btn-warning' : 'btn-outline-warning' }}">در انتظار</a>
        <a href="{{ route('mechanic.repairs.index', ['status' => 'in_repair']) }}" class="btn {{ request('status')=='in_repair' ? 'btn-info' : 'btn-outline-info' }}">در حال تعمیر</a>
        <a href="{{ route('mechanic.repairs.index', ['status' => 'ready']) }}" class="btn {{ request('status')=='ready' ? 'btn-success' : 'btn-outline-success' }}">آماده تحویل</a>
        <a href="{{ route('mechanic.repairs.index', ['status' => 'delivered']) }}" class="btn {{ request('status')=='delivered' ? 'btn-secondary' : 'btn-outline-secondary' }}">تحویل شده</a>
    </div>
    <a href="{{ route('mechanic.repairs.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg ms-1"></i> تعمیر جدید</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>#</th><th>مشتری</th><th>خودرو</th><th>وضعیت</th><th>تاریخ</th><th>عملیات</th></tr>
            </thead>
            <tbody>
                @forelse($repairs as $repair)
                    <tr>
                        <td>{{ $repair->id }}</td>
                        <td>{{ $repair->customer->name }}</td>
                        <td>{{ $repair->vehicle->brand }} {{ $repair->vehicle->model }}</td>
                        <td><span class="badge badge-status status-{{ $repair->status }}">
                            @switch($repair->status)
                                @case('waiting') در انتظار @break
                                @case('in_repair') در حال تعمیر @break
                                @case('ready') آماده تحویل @break
                                @case('delivered') تحویل داده شده @break
                            @endswitch
                        </span></td>
                        <td>{{ jdate($repair->created_at)->format('Y/m/d') }}</td>
                        <td>
                            <a href="{{ route('mechanic.repairs.show', $repair) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('mechanic.repairs.edit', $repair) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">تعمیری ثبت نشده</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $repairs->withQueryString()->links() }}</div>
@endsection
