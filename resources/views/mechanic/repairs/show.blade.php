@extends('layouts.app')
@section('title', 'جزئیات تعمیر #' . $repair->id)
@section('page-title', 'تعمیر #' . $repair->id)

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>اطلاعات تعمیر</span>
                <div class="d-flex gap-2">
                    @if($repair->status !== 'delivered')
                        <form method="POST" action="{{ route('mechanic.repairs.status', $repair) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ match($repair->status, 'waiting' => 'in_repair', 'in_repair' => 'ready', 'ready' => 'delivered') }}">
                            <button class="btn btn-sm btn-success">
                                @switch($repair->status)
                                    @case('waiting') شروع تعمیر @break
                                    @case('in_repair') تعمیر تمام شد @break
                                    @case('ready') تحویل به مشتری @break
                                @endswitch
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('mechanic.repairs.pdf', $repair) }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-file-pdf"></i> PDF</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6"><strong>مشتری:</strong> {{ $repair->customer->name }}</div>
                    <div class="col-md-6"><strong>خودرو:</strong> {{ $repair->vehicle->brand }} {{ $repair->vehicle->model }} - {{ $repair->vehicle->plate_number }}</div>
                    <div class="col-md-6"><strong>وضعیت:</strong> <span class="badge badge-status status-{{ $repair->status }}">{{ $repair->status }}</span></div>
                    <div class="col-md-6"><strong>مکانیک:</strong> {{ $repair->mechanic?->name ?? '-' }}</div>
                    <div class="col-md-12"><strong>تشخیص:</strong> {{ $repair->diagnosis ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">خدمات انجام شده</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>خدمت</th><th>قیمت</th></tr></thead>
                    <tbody>
                        @foreach($repair->services as $service)
                            <tr><td>{{ $service->name }}</td><td>{{ number_format($service->pivot->price) }} تومان</td></tr>
                        @endforeach
                    </tbody>
                    <tfoot><tr class="fw-bold"><td>جمع خدمات</td><td>{{ number_format($repair->total_services) }} تومان</td></tr></tfoot>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">قطعات مصرفی</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>قطعه</th><th>تعداد</th><th>قیمت واحد</th><th>جمع</th></tr></thead>
                    <tbody>
                        @foreach($repair->parts as $part)
                            <tr>
                                <td>{{ $part->name }}</td>
                                <td>{{ $part->pivot->quantity }}</td>
                                <td>{{ number_format($part->pivot->unit_price) }}</td>
                                <td>{{ number_format($part->pivot->quantity * $part->pivot->unit_price) }} تومان</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot><tr class="fw-bold"><td colspan="3">جمع قطعات</td><td>{{ number_format($repair->total_parts) }} تومان</td></tr></tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        @if($repair->invoice)
            <div class="card mb-4">
                <div class="card-header">فاکتور</div>
                <div class="card-body">
                    <p><strong>شماره:</strong> {{ $repair->invoice->invoice_number }}</p>
                    <p><strong>مبلغ نهایی:</strong> {{ number_format($repair->invoice->total) }} تومان</p>
                    <p><strong>وضعیت:</strong> <span class="badge badge-status status-{{ $repair->invoice->status }}">{{ $repair->invoice->status }}</span></p>
                    <a href="{{ route('mechanic.invoices.show', $repair->invoice) }}" class="btn btn-sm btn-outline-primary">مشاهده فاکتور</a>
                </div>
            </div>
        @endif

        @if($repair->review)
            <div class="card">
                <div class="card-header">نظر مشتری</div>
                <div class="card-body">
                    <div class="mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= $repair->review->rating ? '-fill text-warning' : ' text-muted' }}"></i>
                        @endfor
                    </div>
                    <p>{{ $repair->review->comment ?? 'بدون نظر' }}</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
