<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    protected $fillable = [
        'pet_id',
        'doctor_id',
        'record_type',
        'title',
        'diagnosis',
        'treatment',
        'prescription',
        'prescription_product_id',
        'vaccine_name',
        'visit_date',
        'next_visit_date',
        'reminder_sent_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'next_visit_date' => 'date',
            'reminder_sent_at' => 'datetime',
        ];
    }

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function prescribedProduct()
    {
        return $this->belongsTo(Product::class, 'prescription_product_id');
    }

    /**
     * Send automated reminders to customers whose pets have upcoming vaccine/checkup dates within 7 days.
     */
    public static function sendUpcomingReminders(): int
    {
        $records = static::whereNotNull('next_visit_date')
            ->whereNull('reminder_sent_at')
            ->whereBetween('next_visit_date', [now()->toDateString(), now()->addDays(7)->toDateString()])
            ->with('pet')
            ->get();

        $sent = 0;
        foreach ($records as $record) {
            if (! $record->pet) {
                continue;
            }

            AppNotification::send(
                $record->pet->user_id,
                'Pengingat ' . $record->record_type . ': ' . $record->pet->name,
                'Jadwal ' . $record->title . ' berikutnya jatuh pada ' . $record->next_visit_date->format('d M Y') . '. Segera booking jadwal klinik.',
                'booking',
                '/pelanggan/janji-temu/buat'
            );

            $record->update(['reminder_sent_at' => now()]);
            $sent++;
        }

        return $sent;
    }
}
