<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'status', 'payment_status', 'payment_method',
        'transaction_id', 'subtotal', 'discount', 'total',
        'points_earned', 'points_redeemed', 'notes', 'receipt_path',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payment_status' => PaymentStatus::class,
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    /**
     * Online payment sesh na hole order kitchen-e (admin board ar pickup board-e) jabe na.
     * Cash order ar ager seeded order (method null) shob dekhabe.
     */
    public function scopeKitchenVisible(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->whereNull('payment_method')
                ->orWhere('payment_method', '!=', 'sslcommerz')
                ->orWhere('payment_status', PaymentStatus::Paid->value);
        });
    }

    // Online payment fail/cancel hole customer abar chesta korte pare
    public function canRetryPayment(): bool
    {
        return $this->payment_method === 'sslcommerz'
            && $this->payment_status !== PaymentStatus::Paid
            && $this->status === OrderStatus::Pending;
    }

    public function paymentMethodLabel(): string
    {
        return match ($this->payment_method) {
            'sslcommerz' => 'Online payment',
            default => 'Pay at the counter',
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}