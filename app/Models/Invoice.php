<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'workshop_id',
        'repair_id',
        'customer_id',
        'invoice_number',
        'service_total',
        'parts_total',
        'tax_rate',
        'tax_amount',
        'discount',
        'total',
        'status',
        'paid_at',
        'notes',
    ];

    protected $casts = [
        'service_total' => 'decimal:2',
        'parts_total' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }

    public function repair(): BelongsTo
    {
        return $this->belongsTo(Repair::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public static function generateNumber(int $workshopId): string
    {
        $lastInvoice = self::where('workshop_id', $workshopId)
            ->orderByDesc('id')
            ->first();

        $number = $lastInvoice ? intval(substr($lastInvoice->invoice_number, 4)) + 1 : 1;

        return 'INV-' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }

    public function getTotalPaidAttribute(): float
    {
        return $this->payments->sum('amount');
    }

    public function isFullyPaid(): bool
    {
        return $this->getTotalPaidAttribute() >= $this->total;
    }
}
