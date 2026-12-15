<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable {
        hasRole as traitHasRole;
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'city',
        'province',
        'postal_code',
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
        ];
    }

    public function hasRole($roles, ?string $guard = null): bool
    {
        try {
            if ($this->traitHasRole($roles, $guard)) {
                return true;
            }
        } catch (\Throwable) {
            // Fallback if Spatie relation table is unmigrated or unpopulated
        }

        // Backward compatibility for legacy tests/records where role column was 'admin'
        $legacyRole = $this->getAttribute('role');
        if ($legacyRole === 'admin') {
            if (is_string($roles) && ($roles === 'admin' || in_array('admin', explode('|', $roles)))) {
                return true;
            }
            if (is_array($roles) && in_array('admin', $roles)) {
                return true;
            }
        }

        if ($legacyRole === 'customer') {
            if (is_string($roles) && ($roles === 'pembeli' || in_array('pembeli', explode('|', $roles)))) {
                return true;
            }
            if (is_array($roles) && in_array('pembeli', $roles)) {
                return true;
            }
        }

        return false;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isCustomer(): bool
    {
        return $this->hasRole('pembeli');
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    public function getOrCreateCart(): Cart
    {
        $cart = $this->cart()->firstOrCreate([]);
        $this->setRelation('cart', $cart);

        return $cart;
    }

    public function productCartItems(): HasMany
    {
        return $this->hasMany(ProductCartItem::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function verifiedPayments(): HasMany
    {
        return $this->hasMany(Payment::class, 'verified_by');
    }
}
