@extends('layouts.app')
@section('title', 'قطعات')
@section('page-title', 'مدیریت قطعات')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="جستجو..." value="{{ request('search') }}">
        <label class="d-flex align-items-center gap-1">
            <input type="checkbox" name="low_stock" class="form-check-input" value="1" {{ request('low_stock') ? 'checked' : '' }}>
            <span class="small">موجودی کم</span>
        </label>
        <button class="btn btn-primary"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('mechanic.parts.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg ms-1"></i> قطعه جدید</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>نام</th><th>کد</th><th>موجودی</th><th>قیمت واحد</th><th>وضعیت</th><th>عملیات</th></tr></thead>
            <tbody>
                @forelse($parts as $part)
                    <tr>
                        <td class="fw-bold">{{ $part->name }}</td>
                        <td>{{ $part->part_number ?? '-' }}</td>
                        <td>{{ $part->quantity }}</td>
                        <td>{{ number_format($part->unit_price) }} تومان</td>
                        <td>
                            @if($part->isLowStock())
                                <span class="badge bg-danger">موجودی کم</span>
                            @else
                                <span class="badge bg-success">موجود</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('mechanic.parts.edit', $part) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('mechanic.parts.destroy', $part) }}" class="d-inline" onsubmit="return confirm('آیا مطمئن هستید؟')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">قطعه‌ای ثبت نشده</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $parts->withQueryString()->links() }}</div>
@endsection
