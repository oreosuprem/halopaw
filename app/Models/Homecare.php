<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Homecare extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'pet_id',
        'doctor_id',
        'service_id',
        'service_name',
        'visit_date',
        'visit_time',
        'address',
        'latitude',
        'longitude',
        'distance_km',
        'phone',
        'notes',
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
            'visit_date' => 'date',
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

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function service()
    {
        return $this->belongsTo(ClinicService::class, 'service_id');
    }
}
