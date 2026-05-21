<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'name',
        'price',
        'description',
        'image_path',
        'carbon_level',
        'carbon_value',
        'stock',
    ];

    // Helper to get EXP reward based on carbon footprint
    public function getExpRewardAttribute(): int
    {
        switch (strtolower($this->carbon_level)) {
            case 'low':
                return 30;
            case 'medium':
                return 15;
            case 'high':
            default:
                return 5;
        }
    }

    public function getCarbonEmojiAttribute(): string
    {
        switch (strtolower($this->carbon_level)) {
            case 'low':
                return '🟢';
            case 'medium':
                return '🟡';
            case 'high':
            default:
                return '🔴';
        }
    }

    // Filter scope
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        });

        $query->when($filters['carbon_level'] ?? null, function ($query, $carbonLevel) {
            if ($carbonLevel !== 'all') {
                $query->where('carbon_level', $carbonLevel);
            }
        });

        $query->when($filters['min_price'] ?? null, function ($query, $minPrice) {
            $query->where('price', '>=', $minPrice);
        });

        $query->when($filters['max_price'] ?? null, function ($query, $maxPrice) {
            $query->where('price', '<=', $maxPrice);
        });
    }

    // Relationships
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
