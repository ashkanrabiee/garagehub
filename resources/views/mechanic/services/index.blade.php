@extends('layouts.app')
@section('title', 'خدمات')
@section('page-title', 'مدیریت خدمات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="جستجو..." value="{{ request('search') }}">
        <button class="btn btn-primary"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('mechanic.services.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg ms-1"></i> خدمت جدید</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>نام</th><th>دسته‌بندی</th><th>قیمت پایه</th><th>وضعیت</th><th>عملیات</th></tr></thead>
            <tbody>
                @forelse($services as $service)
                    <tr>
                        <td class="fw-bold">{{ $service->name }}</td>
                        <td>{{ $service->category->name }}</td>
                        <td>{{ number_format($service->base_price) }} تومان</td>
                        <td><span class="badge {{ $service->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $service->is_active ? 'فعال' : 'غیرفعال' }}</span></td>
                        <td>
                            <a href="{{ route('mechanic.services.edit', $service) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('mechanic.services.destroy', $service) }}" class="d-inline" onsubmit="return confirm('آیا مطمئن هستید؟')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">خدمتی ثبت نشده</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $services->withQueryString()->links() }}</div>
@endsection
