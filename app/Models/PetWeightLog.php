<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetWeightLog extends Model
{
    protected $fillable = [
        'pet_id',
        'weight_kg',
        'recorded_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'weight_kg' => 'float',
            'recorded_at' => 'date',
        ];
    }

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }
}
