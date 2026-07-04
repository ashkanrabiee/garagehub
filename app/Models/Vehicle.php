<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'workshop_id',
        'customer_id',
        'plate_number',
        'brand',
        'model',
        'year',
        'color',
        'mileage',
        'vin',
    ];

    protected $casts = [
        'year' => 'integer',
        'mileage' => 'integer',
    ];

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function repairs(): HasMany
    {
        return $this->hasMany(Repair::class);
    }

    public function serviceReminders(): HasMany
    {
        return $this->hasMany(ServiceReminder::class);
    }

    public function getHealthScore(): int
    {
        $reminders = $this->serviceReminders()->where('is_completed', false)->get();

        if ($reminders->isEmpty()) {
            return 100;
        }

        $totalScore = 0;
        $count = 0;

        foreach ($reminders as $reminder) {
            $score = 100;

            if ($reminder->due_date && now()->greaterThan($reminder->due_date)) {
                $daysOverdue = now()->diffInDays($reminder->due_date);
                $score -= min($daysOverdue * 2, 80);
            }

            if ($reminder->due_mileage && $this->mileage > $reminder->due_mileage) {
                $kmOverdue = $this->mileage - $reminder->due_mileage;
                $score -= min($kmOverdue / 100, 60);
            }

            $totalScore += max($score, 0);
            $count++;
        }

        return $count > 0 ? (int) round($totalScore / $count) : 100;
    }
}
