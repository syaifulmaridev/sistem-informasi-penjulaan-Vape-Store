<?php

namespace App\Models;

use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'recipient_name',
        'shipping_address',
        'has_shipping_address',
        'province',
        'regency',
        'district',
        'village',
        'address_note',
        'latitude',
        'longitude',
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
            'has_shipping_address' => 'boolean',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function hasShippingAddress(): bool
    {
        return $this->has_shipping_address
            && filled($this->recipient_name)
            && filled($this->phone)
            && filled($this->shipping_address);
    }
}