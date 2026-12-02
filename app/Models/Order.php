<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'subtotal',
        'shipping_fee',
        'discount_amount',
        'total_amount',
        'promo_code',
        'shipping_name',
        'shipping_phone',
        'shipping_address',
        'shipping_city',
        'shipping_latitude',
        'shipping_longitude',
        'distance_km',
        'courier',
        'tracking_number',
        'payment_method',
        'payment_status',
        'payment_proof',
        'payment_reference',
        'payment_channel',
        'payment_due_at',
        'paid_amount',
        'is_dp',
        'payment_rejection_reason',
        'refund_status',
        'refund_amount',
        'status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'payment_due_at' => 'datetime',
            'is_dp' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Cancel unpaid pending orders past payment_due_at and restore product stock.
     */
    public static function expireOverdueOrders(): int
    {
        $overdueIds = static::where('status', 'pending')
            ->where('payment_status', 'unpaid')
            ->whereNotNull('payment_due_at')
            ->where('payment_due_at', '<', now())
            ->pluck('id');

        if ($overdueIds->isEmpty()) {
            return 0;
        }

        $expired = 0;

        foreach ($overdueIds as $orderId) {
            DB::transaction(function () use ($orderId, &$expired) {
                $order = static::whereKey($orderId)->lockForUpdate()->first();
                if (! $order || $order->status !== 'pending' || $order->payment_status !== 'unpaid') {
                    return;
                }

                $order->load('items.product');
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->increment('stock', $item->quantity);
                    }
                }

                $order->update(['status' => 'cancelled']);
                ActivityLog::record(
                    'Kedaluwarsa Pesanan Otomatis',
                    'Pesanan ' . $order->order_number . ' dibatalkan otomatis karena melewati batas waktu pembayaran dan stok dikembalikan.'
                );
                $expired++;
            });
        }

        return $expired;
    }
}
