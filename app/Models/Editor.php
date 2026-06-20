<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Editor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specializations',
        'fields_of_study',
        'is_available',
        'max_concurrent_orders',
        'current_order_count',
    ];

    protected function casts(): array
    {
        return [
            'specializations' => 'array',
            'fields_of_study' => 'array',
            'is_available' => 'boolean',
            'max_concurrent_orders' => 'integer',
            'current_order_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Scope: only available editors.
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)
            ->whereColumn('current_order_count', '<', 'max_concurrent_orders');
    }

    /**
     * Scope: editors specialized in a given service type.
     */
    public function scopeSpecializedIn($query, string $serviceType)
    {
        return $query->whereJsonContains('specializations', $serviceType);
    }

    public function payouts(): HasMany
    {
        return $this->hasMany(EditorPayout::class);
    }

    /**
     * Calculate total earnings (45% of completed orders total price).
     */
    public function getTotalEarningsAttribute(): int
    {
        $completedOrdersPrice = $this->orders()->where('orders.status', 'completed')->sum('total_price');
        return (int) round($completedOrdersPrice * 0.45);
    }

    /**
     * Calculate paid earnings from payout records.
     */
    public function getPaidEarningsAttribute(): int
    {
        return (int) $this->payouts()->where('status', 'paid')->sum('amount');
    }

    /**
     * Calculate unpaid balance (total earnings - paid earnings).
     */
    public function getUnpaidBalanceAttribute(): int
    {
        return max(0, $this->total_earnings - $this->paid_earnings);
    }

    /**
     * Check if editor can accept more orders.
     */
    public function hasCapacity(): bool
    {
        return $this->is_available && $this->current_order_count < $this->max_concurrent_orders;
    }
}
