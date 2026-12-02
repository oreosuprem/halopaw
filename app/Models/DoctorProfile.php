<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'specialization',
        'sip_number',
        'experience_years',
        'education',
        'bio',
        'schedule_days',
        'schedule_hours',
        'consultation_fee',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isAvailableOnDate(\Carbon\Carbon $date): bool
    {
        if (! $this->is_available) {
            return false;
        }

        $dayMap = [
            'senin' => 1,
            'selasa' => 2,
            'rabu' => 3,
            'kamis' => 4,
            'jumat' => 5,
            'sabtu' => 6,
            'minggu' => 7,
        ];

        $targetDay = $date->dayOfWeekIso;
        $raw = mb_strtolower(trim((string) $this->schedule_days));
        if ($raw === '' || str_contains($raw, 'setiap hari')) {
            return true;
        }

        if (preg_match('/(senin|selasa|rabu|kamis|jumat|sabtu|minggu)\s*(?:-|–|s\/d)\s*(senin|selasa|rabu|kamis|jumat|sabtu|minggu)/u', $raw, $m)) {
            $start = $dayMap[$m[1]];
            $end = $dayMap[$m[2]];
            return $start <= $end
                ? ($targetDay >= $start && $targetDay <= $end)
                : ($targetDay >= $start || $targetDay <= $end);
        }

        $targetName = array_search($targetDay, $dayMap, true);
        return $targetName !== false && str_contains($raw, $targetName);
    }

    public function supportsCategory(string $category): bool
    {
        $cat = mb_strtolower(trim($category));
        $spec = mb_strtolower((string) $this->specialization);

        return match ($cat) {
            'vaksinasi' => str_contains($spec, 'vaksin') || str_contains($spec, 'penyakit dalam'),
            'steril' => str_contains($spec, 'steril') || str_contains($spec, 'bedah'),
            'scaling' => str_contains($spec, 'scaling') || str_contains($spec, 'gigi'),
            default => true,
        };
    }

    public static function dayNameId(int $isoDay): string
    {
        return [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ][$isoDay] ?? 'Senin';
    }
}
