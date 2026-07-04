@extends('layouts.app')
@section('title', 'تعمیرگاه‌ها')
@section('page-title', 'مدیریت تعمیرگاه‌ها')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="جستجو..." value="{{ request('search') }}">
        <button class="btn btn-primary"><i class="bi bi-search"></i></button>
    </form>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead><tr><th>#</th><th>نام</th><th>مالک</th><th>تلفن</th><th>وضعیت</th><th>عملیات</th></tr></thead>
            <tbody>
                @forelse($workshops as $workshop)
                    <tr>
                        <td>{{ $workshop->id }}</td>
                        <td><a href="{{ route('super-admin.workshops.show', $workshop) }}">{{ $workshop->name }}</a></td>
                        <td>{{ $workshop->owner->name }}</td>
                        <td>{{ $workshop->phone }}</td>
                        <td><span class="badge {{ $workshop->is_active ? 'bg-success' : 'bg-danger' }}">{{ $workshop->is_active ? 'فعال' : 'غیرفعال' }}</span></td>
                        <td>
                            <a href="{{ route('super-admin.workshops.show', $workshop) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                            <form method="POST" action="{{ route('super-admin.workshops.toggle', $workshop) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-sm btn-outline-{{ $workshop->is_active ? 'warning' : 'success' }}">
                                    {{ $workshop->is_active ? 'غیرفعال کردن' : 'فعال کردن' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">تعمیرگاهی ثبت نشده</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $workshops->withQueryString()->links() }}</div>
@endsection
