<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'exp',
        'eco_points',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Role checks
    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isSeller(): bool
    {
        return $this->role === 'seller';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Gamification Attributes
    public function getLevelAttribute(): int
    {
        return floor($this->exp / 100) + 1;
    }

    public function getExpInCurrentLevelAttribute(): int
    {
        return $this->exp % 100;
    }

    public function getBadgeAttribute(): string
    {
        $level = $this->level;
        if ($level <= 2) {
            return 'Green Beginner 🌿';
        } elseif ($level <= 5) {
            return 'Eco Supporter 🌱';
        } elseif ($level <= 9) {
            return 'Nature Protector 🌳';
        } else {
            return 'Carbon Warrior ⚡';
        }
    }

    public function getTotalCarbonSavedAttribute(): float
    {
        return $this->orders()->where('status', '!=', 'cancelled')->sum('carbon_saved');
    }

    // Add EXP and check level-up
    public function addExp(int $amount): ?Coupon
    {
        $oldLevel = $this->level;
        $this->exp += $amount;
        $this->eco_points += $amount; // matching eco points
        $this->save();

        $newLevel = $this->level;
        if ($newLevel > $oldLevel) {
            // Levelled up! Let's generate a reward coupon
            $discount = 10; // Default 10%
            if ($newLevel >= 10) $discount = 25;
            elseif ($newLevel >= 6) $discount = 20;
            elseif ($newLevel >= 3) $discount = 15;

            $code = 'ECOLEVEL' . $newLevel . '-' . strtoupper(Str::random(5));

            return $this->coupons()->create([
                'code' => $code,
                'discount_percent' => $discount,
                'is_used' => false,
                'expires_at' => now()->addDays(30),
            ]);
        }

        return null;
    }

    // Relationships
    public function products()
    {
        return $this->hasMany(Product::class, 'seller_id');
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function coupons()
    {
        return $this->hasMany(Coupon::class, 'user_id');
    }
}
