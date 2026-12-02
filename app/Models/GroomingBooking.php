<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroomingBooking extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'pet_id',
        'service_id',
        'package_name',
        'booking_date',
        'booking_time',
        'notes',
        'grooming_checklist',
        'groomer_notes',
        'before_photo',
        'after_photo',
        'total_fee',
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
            'booking_date' => 'date',
            'grooming_checklist' => 'array',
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

    public function service()
    {
        return $this->belongsTo(ClinicService::class, 'service_id');
    }
}
