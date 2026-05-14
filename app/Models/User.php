<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address_details',
        'birthdate',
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
            'address_details' => 'array',
            'birthdate' => 'date',
        ];
    }

    public function requests(): HasMany
    {
        return $this->hasMany(Request::class);
    }

    public function approvedRequests(): HasMany
    {
        return $this->hasMany(Request::class, 'approved_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isResident(): bool
    {
        return $this->role === 'resident';
    }

    public function getFullAddressAttribute(): string
    {
        if (!$this->address_details) {
            return 'N/A';
        }
        $addr = $this->address_details;
        $parts = array_filter([
            $addr['purok'] ?? null,
            $addr['barangay'] ?? null,
            $addr['municipality'] ?? null,
            $addr['province'] ?? null,
        ]);
        return implode(', ', $parts);
    }
}
