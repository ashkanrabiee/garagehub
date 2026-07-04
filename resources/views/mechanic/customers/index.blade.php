@extends('layouts.app')
@section('title', 'مدیریت مشتریان')
@section('page-title', 'مشتریان')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <form method="GET" class="d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="جستجو..." value="{{ request('search') }}">
        <button class="btn btn-primary"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('mechanic.customers.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg ms-1"></i> مشتری جدید
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>نام</th>
                    <th>موبایل</th>
                    <th>آدرس</th>
                    <th>خودروها</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td>{{ $customer->id }}</td>
                        <td><a href="{{ route('mechanic.customers.show', $customer) }}">{{ $customer->name }}</a></td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ Str::limit($customer->address, 30) }}</td>
                        <td><span class="badge bg-secondary">{{ $customer->vehicles_count }}</span></td>
                        <td>
                            <a href="{{ route('mechanic.customers.edit', $customer) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('mechanic.customers.destroy', $customer) }}" class="d-inline" onsubmit="return confirm('آیا مطمئن هستید؟')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">مشتری‌ای ثبت نشده</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $customers->withQueryString()->links() }}</div>
@endsection
