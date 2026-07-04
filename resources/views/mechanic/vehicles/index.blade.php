@extends('layouts.app')
@section('title', 'مدیریت خودروها')
@section('page-title', 'خودروها')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="جستجو بر اساس پلاک، برند..." value="{{ request('search') }}">
        <button class="btn btn-primary"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('mechanic.vehicles.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg ms-1"></i> خودرو جدید</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>پلاک</th><th>برند</th><th>مدل</th><th>سال</th><th>رنگ</th><th>کیلومتر</th><th>مالک</th><th>عملیات</th></tr>
            </thead>
            <tbody>
                @forelse($vehicles as $vehicle)
                    <tr>
                        <td class="fw-bold">{{ $vehicle->plate_number }}</td>
                        <td>{{ $vehicle->brand }}</td>
                        <td>{{ $vehicle->model }}</td>
                        <td>{{ $vehicle->year }}</td>
                        <td>{{ $vehicle->color }}</td>
                        <td>{{ number_format($vehicle->mileage) }} km</td>
                        <td>{{ $vehicle->customer->name }}</td>
                        <td>
                            <a href="{{ route('mechanic.vehicles.show', $vehicle) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('mechanic.vehicles.edit', $vehicle) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">خودرویی ثبت نشده</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $vehicles->withQueryString()->links() }}</div>
@endsection
