<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pet extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'species',
        'breed',
        'gender',
        'age_years',
        'age_months',
        'weight_kg',
        'color',
        'allergy_notes',
        'is_sterilized',
        'photo',
    ];

    protected function casts(): array
    {
        return [
            'is_sterilized' => 'boolean',
        ];
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class)->orderByDesc('visit_date');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function groomingBookings()
    {
        return $this->hasMany(GroomingBooking::class);
    }

    public function petHotels()
    {
        return $this->hasMany(PetHotel::class);
    }

    public function homecares()
    {
        return $this->hasMany(Homecare::class);
    }

    public function weightLogs()
    {
        return $this->hasMany(PetWeightLog::class)->orderBy('recorded_at')->orderBy('id');
    }

    public function hasActiveBookings(): bool
    {
        $active = ['pending', 'confirmed', 'in_progress', 'checked_in'];

        return $this->appointments()->whereIn('status', $active)->exists()
            || $this->groomingBookings()->whereIn('status', $active)->exists()
            || $this->petHotels()->whereIn('status', $active)->exists()
            || $this->homecares()->whereIn('status', $active)->exists();
    }

    public function getAgeTextAttribute(): string
    {
        $parts = [];
        if ($this->age_years > 0) {
            $parts[] = $this->age_years . ' thn';
        }
        if ($this->age_months > 0 || empty($parts)) {
            $parts[] = $this->age_months . ' bln';
        }

        return implode(' ', $parts);
    }
}
