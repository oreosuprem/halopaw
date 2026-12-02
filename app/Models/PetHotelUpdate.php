<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetHotelUpdate extends Model
{
    protected $fillable = [
        'pet_hotel_id',
        'staff_id',
        'mood',
        'appetite',
        'notes',
        'photo',
    ];

    public function petHotel()
    {
        return $this->belongsTo(PetHotel::class);
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}
