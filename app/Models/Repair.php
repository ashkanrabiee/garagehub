<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Repair extends Model
{
    use HasFactory;

    protected $fillable = [
        'workshop_id',
        'appointment_id',
        'customer_id',
        'vehicle_id',
        'mechanic_id',
        'status',
        'started_at',
        'completed_at',
        'delivered_at',
        'diagnosis',
        'notes',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function mechanic(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mechanic_id');
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'repair_services')
            ->withPivot('price')
            ->withTimestamps();
    }

    public function parts(): BelongsToMany
    {
        return $this->belongsToMany(Part::class, 'repair_parts')
            ->withPivot('quantity', 'unit_price')
            ->withTimestamps();
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    public function getTotalServicesAttribute(): float
    {
        return $this->services->sum('pivot.price');
    }

    public function getTotalPartsAttribute(): float
    {
        return $this->parts->sum(fn ($part) => $part->pivot->quantity * $part->pivot->unit_price);
    }

    public function scopeWaiting($query)
    {
        return $query->where('status', 'waiting');
    }

    public function scopeInRepair($query)
    {
        return $query->where('status', 'in_repair');
    }

    public function scopeReady($query)
    {
        return $query->where('status', 'ready');
    }
}
