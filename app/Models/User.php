<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar',
        'address',
        'city',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function doctorProfile()
    {
        return $this->hasOne(DoctorProfile::class);
    }

    public function pets()
    {
        return $this->hasMany(Pet::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function doctorAppointments()
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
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

    public function doctorHomecares()
    {
        return $this->hasMany(Homecare::class, 'doctor_id');
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class);
    }

    public function doctorConsultations()
    {
        return $this->hasMany(Consultation::class, 'doctor_id');
    }

    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function appNotifications()
    {
        return $this->hasMany(AppNotification::class)->latest();
    }

    public function unreadNotificationsCount(): int
    {
        $query = $this->appNotifications()->where('is_read', false);
        if ($this->role === 'doctor') {
            $query->forDoctorAllowed();
        }
        return $query->count();
    }

    public function doctorReviews()
    {
        return Review::where('reviewable_type', 'doctor')
            ->where('reviewable_id', $this->id)
            ->with('user')
            ->latest();
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'super_admin' => 'superadmin.dashboard',
            'admin' => 'admin.dashboard',
            'doctor' => 'doctor.dashboard',
            default => 'customer.dashboard',
        };
    }
}
