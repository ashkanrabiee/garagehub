@extends('layouts.app')
@section('title', 'جزئیات تعمیر')
@section('page-title', 'تعمیر خودرو')

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">وضعیت تعمیر</div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    @php $steps = ['waiting' => 'در انتظار', 'in_repair' => 'در حال تعمیر', 'ready' => 'آماده تحویل', 'delivered' => 'تحویل شده']; @endphp
                    @foreach($steps as $key => $label)
                        <div class="flex-fill text-center">
                            <div class="rounded-circle d-inline-flex align-items-center justify-content-center {{ array_search($repair->status, array_keys($steps)) >= array_search($key, array_keys($steps)) ? 'bg-primary text-white' : 'bg-light text-muted' }}" style="width:40px;height:40px;">
                                {{ array_search($key, array_keys($steps)) + 1 }}
                            </div>
                            <div class="small mt-1 {{ $repair->status === $key ? 'fw-bold text-primary' : 'text-muted' }}">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
                <hr>
                <p><strong>خودرو:</strong> {{ $repair->vehicle->brand }} {{ $repair->vehicle->model }} - {{ $repair->vehicle->plate_number }}</p>
                @if($repair->diagnosis)
                    <p><strong>تشخیص:</strong> {{ $repair->diagnosis }}</p>
                @endif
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
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">قطعات تعویض شده</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead><tr><th>قطعه</th><th>تعداد</th><th>قیمت</th></tr></thead>
                    <tbody>
                        @foreach($repair->parts as $part)
                            <tr>
                                <td>{{ $part->name }}</td>
                                <td>{{ $part->pivot->quantity }}</td>
                                <td>{{ number_format($part->pivot->quantity * $part->pivot->unit_price) }} تومان</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">تصاویر</div>
            <div class="card-body">
                @forelse($repair->media as $media)
                    <img src="{{ $media->getUrl() }}" class="img-fluid rounded mb-2" alt="{{ $media->description }}">
                @empty
                    <p class="text-muted text-center">تصویری ثبت نشده</p>
                @endforelse
            </div>
        </div>

        @if(!$repair->review)
            <div class="card">
                <div class="card-header">ثبت نظر</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('customer.reviews.store') }}">
                        @csrf
                        <input type="hidden" name="repair_id" value="{{ $repair->id }}">
                        <div class="mb-3">
                            <label class="form-label">امتیاز</label>
                            <select name="rating" class="form-select" required>
                                @for($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}">{{ $i }} از ۵</option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-3">
                            <textarea name="comment" class="form-control" rows="3" placeholder="نظر شما..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">ثبت نظر</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
