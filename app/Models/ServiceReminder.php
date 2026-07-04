<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'workshop_id',
        'vehicle_id',
        'service_type',
        'due_mileage',
        'due_date',
        'last_service_date',
        'last_service_mileage',
        'is_completed',
    ];

    protected $casts = [
        'due_mileage' => 'integer',
        'due_date' => 'date',
        'last_service_date' => 'date',
        'last_service_mileage' => 'integer',
        'is_completed' => 'boolean',
    ];

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function isOverdue(): bool
    {
        if ($this->is_completed) {
            return false;
        }

        if ($this->due_date && now()->greaterThan($this->due_date)) {
            return true;
        }

        if ($this->due_mileage && $this->vehicle && $this->vehicle->mileage > $this->due_mileage) {
            return true;
        }

        return false;
    }

    public function getDaysUntilDue(): ?int
    {
        if (!$this->due_date) {
            return null;
        }

        return (int) now()->diffInDays($this->due_date, false);
    }

    public static function getServiceTypes(): array
    {
        return [
            'oil_change' => 'تعویض روغن',
            'filter' => 'تعویض فیلتر',
            'brake' => 'تعویض لنت',
            'timing_belt' => 'تسمه تایم',
            'insurance' => 'بیمه',
            'inspection' => 'معاینه فنی',
        ];
    }
}
