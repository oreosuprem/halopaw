<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'link',
        'is_read',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function send(int $userId, string $title, string $message, string $type = 'system', ?string $link = null): void
    {
        $recipientRole = User::where('id', $userId)->value('role');
        if ($recipientRole === 'doctor' && ! self::isAllowedForDoctor($type, $link)) {
            return;
        }

        self::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'link' => $link,
            'is_read' => false,
        ]);
    }

    public static function isAllowedForDoctor(string $type, ?string $link): bool
    {
        $l = (string) $link;
        return $type === 'chat'
            || str_starts_with($l, '/dokter/konsultasi')
            || str_starts_with($l, '/dokter/homecare')
            || str_starts_with($l, '/dokter/janji-temu');
    }

    public function scopeForDoctorAllowed($query)
    {
        return $query->where(function ($q) {
            $q->where('type', 'chat')
              ->orWhere('link', 'like', '/dokter/konsultasi%')
              ->orWhere('link', 'like', '/dokter/homecare%')
              ->orWhere('link', 'like', '/dokter/janji-temu%');
        });
    }

    public static function notifyAdmins(string $title, string $message, string $type = 'booking', ?string $link = null): void
    {
        $adminIds = User::whereIn('role', ['admin', 'super_admin'])->pluck('id');
        foreach ($adminIds as $id) {
            self::send($id, $title, $message, $type, $link);
        }
    }
}
