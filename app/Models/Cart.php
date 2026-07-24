<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'coupon_id',
        'coupon_code',
        'discount_amount',
    ];

    protected function casts(): array
    {
        return [
            'discount_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function getSubtotal(): float
    {
        return $this->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });
    }

    public function getTaxAmount(float $taxRate = 0.1): float
    {
        return $this->getSubtotal() * $taxRate;
    }

    public function getTotal(float $taxRate = 0.1, float $shipping = 0): float
    {
        return $this->getSubtotal() + $this->getTaxAmount($taxRate) + $shipping - $this->discount_amount;
    }

    public function getItemCount(): int
    {
        return $this->items->sum('quantity');
    }
}
