<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'avatar',
        'is_super_admin',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_super_admin' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function workshops(): BelongsToMany
    {
        return $this->belongsToMany(Workshop::class, 'workshop_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function currentWorkshop()
    {
        return $this->workshops()->wherePivot('role', 'owner')->first()
            ?? $this->workshops()->first();
    }

    public function assignedRepairs(): HasMany
    {
        return $this->hasMany(Repair::class, 'mechanic_id');
    }

    public function workshopNotifications(): HasMany
    {
        return $this->hasMany(WorkshopNotification::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->is_super_admin;
    }

    public function isOwner(): bool
    {
        return $this->workshops()->wherePivot('role', 'owner')->exists();
    }

    public function isEmployee(): bool
    {
        return $this->workshops()->wherePivot('role', 'employee')->exists();
    }
}
