<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
        'consultation_code',
        'user_id',
        'pet_id',
        'doctor_id',
        'topic',
        'status',
        'fee',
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
        'diagnosis_summary',
        'prescription_notes',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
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

    public function messages()
    {
        return $this->hasMany(ChatMessage::class)->orderBy('created_at');
    }
}
