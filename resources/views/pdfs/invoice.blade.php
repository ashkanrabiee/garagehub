<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <style>
        * { font-family: 'Vazirmatn', Tahoma, sans-serif; }
        body { direction: rtl; padding: 30px; font-size: 12px; }
        .header { text-align: center; border-bottom: 2px solid #1e3a5f; padding-bottom: 15px; margin-bottom: 20px; }
        .header h1 { color: #1e3a5f; margin: 0; }
        .info { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .info div { width: 48%; }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { border: 1px solid #ddd; padding: 8px 12px; text-align: right; }
        th { background: #1e3a5f; color: #fff; }
        .total { font-size: 16px; font-weight: bold; }
        .footer { margin-top: 30px; text-align: center; color: #666; font-size: 10px; border-top: 1px solid #ddd; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>فاکتور فروش</h1>
        <p>شماره فاکتور: {{ $invoice->invoice_number }}</p>
    </div>

    <div class="info">
        <div>
            <strong>تعمیرگاه:</strong> {{ $invoice->workshop->name }}<br>
            <strong>تلفن:</strong> {{ $invoice->workshop->phone }}<br>
            <strong>آدرس:</strong> {{ $invoice->workshop->address ?? '-' }}
        </div>
        <div>
            <strong>مشتری:</strong> {{ $invoice->customer->name }}<br>
            <strong>موبایل:</strong> {{ $invoice->customer->phone }}<br>
            <strong>تاریخ:</strong> {{ verta($invoice->created_at)->format('Y/m/d') }}
        </div>
    </div>

    <table>
        <thead>
            <tr><th>شرح</th><th>مبلغ</th></tr>
        </thead>
        <tbody>
            @foreach($invoice->repair->services as $service)
                <tr><td>خدمت: {{ $service->name }}</td><td>{{ number_format($service->pivot->price) }} تومان</td></tr>
            @endforeach
            @foreach($invoice->repair->parts as $part)
                <tr><td>قطعه: {{ $part->name }} (x{{ $part->pivot->quantity }})</td><td>{{ number_format($part->pivot->quantity * $part->pivot->unit_price) }} تومان</td></tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr><td>جمع خدمات</td><td>{{ number_format($invoice->service_total) }} تومان</td></tr>
            <tr><td>جمع قطعات</td><td>{{ number_format($invoice->parts_total) }} تومان</td></tr>
            @if($invoice->tax_amount > 0)
                <tr><td>مالیات ({{ $invoice->tax_rate }}%)</td><td>{{ number_format($invoice->tax_amount) }} تومان</td></tr>
            @endif
            @if($invoice->discount > 0)
                <tr><td>تخفیف</td><td>-{{ number_format($invoice->discount) }} تومان</td></tr>
            @endif
            <tr class="total"><td>مبلغ نهایی</td><td>{{ number_format($invoice->total) }} تومان</td></tr>
        </tfoot>
    </table>

    <div class="footer">
        {{ $invoice->workshop->name }} | {{ $invoice->workshop->phone }}
    </div>
</body>
</html>
