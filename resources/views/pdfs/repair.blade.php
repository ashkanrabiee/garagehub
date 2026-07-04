<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
        * { font-family: 'Vazirmatn', Tahoma, sans-serif; }
        body { direction: rtl; padding: 30px; font-size: 12px; }
        .header { text-align: center; border-bottom: 2px solid #1e3a5f; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #1e3a5f; margin: 0; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { border: 1px solid #ddd; padding: 8px 12px; text-align: right; }
        th { background: #1e3a5f; color: #fff; }
        .total { font-size: 14px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="header">
        <h1>برگه تعمیر #{{ $repair->id }}</h1>
    </div>

    <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
        <div>
            <strong>تعمیرگاه:</strong> {{ $repair->workshop->name }}<br>
            <strong>تلفن:</strong> {{ $repair->workshop->phone }}
        </div>
        <div>
            <strong>مشتری:</strong> {{ $repair->customer->name }}<br>
            <strong>خودرو:</strong> {{ $repair->vehicle->brand }} {{ $repair->vehicle->model }} - {{ $repair->vehicle->plate_number }}<br>
            <strong>تاریخ:</strong> {{ verta($repair->created_at)->format('Y/m/d') }}
        </div>
    </div>

    @if($repair->diagnosis)
        <p><strong>تشخیص:</strong> {{ $repair->diagnosis }}</p>
    @endif

    <h3>خدمات انجام شده</h3>
    <table>
        <thead><tr><th>خدمت</th><th>قیمت</th></tr></thead>
        <tbody>
            @foreach($repair->services as $service)
                <tr><td>{{ $service->name }}</td><td>{{ number_format($service->pivot->price) }} تومان</td></tr>
            @endforeach
        </tbody>
        <tfoot><tr class="total"><td>جمع خدمات</td><td>{{ number_format($repair->total_services) }} تومان</td></tr></tfoot>
    </table>

    @if($repair->parts->count())
        <h3>قطعات مصرفی</h3>
        <table>
            <thead><tr><th>قطعه</th><th>تعداد</th><th>قیمت واحد</th><th>جمع</th></tr></thead>
            <tbody>
                @foreach($repair->parts as $part)
                    <tr>
                        <td>{{ $part->name }}</td>
                        <td>{{ $part->pivot->quantity }}</td>
                        <td>{{ number_format($part->pivot->unit_price) }} تومان</td>
                        <td>{{ number_format($part->pivot->quantity * $part->pivot->unit_price) }} تومان</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot><tr class="total"><td colspan="3">جمع قطعات</td><td>{{ number_format($repair->total_parts) }} تومان</td></tr></tfoot>
        </table>
    @endif

    <div style="margin-top:20px; text-align:center; color:#666; font-size:10px; border-top:1px solid #ddd; padding-top:10px;">
        {{ $repair->workshop->name }} | {{ $repair->workshop->phone }}
    </div>
</body>
</html>
