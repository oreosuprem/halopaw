<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'title',
        'code',
        'description',
        'discount_percent',
        'discount_amount',
        'min_purchase',
        'usage_limit',
        'used_count',
        'valid_until',
        'badge_text',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'valid_until' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Evaluate whether this promotion can be applied to the given subtotal.
     *
     * @return array{valid: bool, discount: int, message: string}
     */
    public function isEligibleFor(int $subtotal): array
    {
        if (! $this->is_active) {
            return ['valid' => false, 'discount' => 0, 'message' => 'Kode promo tidak aktif.'];
        }

        if ($this->valid_until && $this->valid_until->isPast()) {
            return ['valid' => false, 'discount' => 0, 'message' => 'Kode promo sudah kedaluwarsa.'];
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return ['valid' => false, 'discount' => 0, 'message' => 'Kuota pemakaian kode promo sudah habis.'];
        }

        if ($subtotal < $this->min_purchase) {
            return [
                'valid' => false,
                'discount' => 0,
                'message' => 'Minimal belanja Rp' . number_format($this->min_purchase, 0, ',', '.') . ' untuk promo ini.',
            ];
        }

        $discount = $this->discount_percent > 0
            ? (int) round($subtotal * ($this->discount_percent / 100))
            : min($subtotal, (int) $this->discount_amount);

        return [
            'valid' => true,
            'discount' => $discount,
            'message' => 'Promo ' . $this->code . ' diterapkan (-Rp' . number_format($discount, 0, ',', '.') . ').',
        ];
    }
}
