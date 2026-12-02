<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetHotel extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'pet_id',
        'room_type',
        'check_in_date',
        'check_out_date',
        'nights',
        'price_per_night',
        'total_fee',
        'feeding_instructions',
        'special_requests',
        'status',
        'payment_status',
        'payment_method',
        'payment_proof',
        'payment_reference',
        'payment_channel',
        'payment_due_at',
        'paid_amount',
        'is_dp',
        'payment_rejection_reason',
        'refund_status',
        'refund_amount',
    ];

    protected function casts(): array
    {
        return [
            'check_in_date' => 'date',
            'check_out_date' => 'date',
            'payment_due_at' => 'datetime',
            'is_dp' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    public function updates()
    {
        return $this->hasMany(PetHotelUpdate::class)->latest();
    }
}
