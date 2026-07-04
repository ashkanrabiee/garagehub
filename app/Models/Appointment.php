<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'workshop_id',
        'customer_id',
        'vehicle_id',
        'scheduled_at',
        'status',
        'priority',
        'notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'priority' => 'integer',
    ];

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function repair()
    {
        return $this->hasOne(Repair::class);
    }

    public function scopeForToday($query)
    {
        return $query->whereDate('scheduled_at', today());
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function isCancellable(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }
}
