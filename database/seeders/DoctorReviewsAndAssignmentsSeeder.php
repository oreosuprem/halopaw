<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\ClinicService;
use App\Models\Consultation;
use App\Models\Homecare;
use App\Models\MedicalRecord;
use App\Models\Pet;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class DoctorReviewsAndAssignmentsSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('role', 'customer')->orderBy('id')->get();
        $doctors = User::where('role', 'doctor')->orderBy('id')->get()->values();

        if ($customers->isEmpty() || $doctors->isEmpty()) {
            return;
        }

        $services = ClinicService::whereIn('category', ['pemeriksaan', 'vaksinasi', 'steril', 'scaling'])->get()->values();

        $commentPool = [
            'Penanganannya sangat teliti, sabar menghadapi hewan, dan penjelasan perawatannya mudah dipahami.',
            'Konsultasi cepat tanggap dan diagnosanya tepat. Hewan saya langsung nyaman saat diperiksa.',
            'Dokternya ramah sekali, detail menjelaskan dosis obat dan jadwal kontrol berikutnya.',
            'Layanan sangat memuaskan, tidak terburu-buru, dan hewan saya tidak stres selama tindakan.',
            'Sangat profesional dan informatif, hasil pemeriksaan langsung tercatat rapi di rekam medis.',
            'Rekomen banget! Penanganan sangat lembut dan resepnya cocok untuk pemulihan anabul.',
        ];

        $ratings = [5, 5, 5, 4, 5, 5, 4, 5, 5, 5];

        foreach ($customers as $idx => $customer) {
            $customerPets = Pet::where('user_id', $customer->id)->orderBy('id')->get();
            $pet = $customerPets->first();
            if (! $pet) {
                continue;
            }
            $secondPet = $customerPets->get(1) ?? $pet;
            $petNamesText = $customerPets->pluck('name')->implode(' & ');

            // Pick a primary doctor (spread evenly across all 3 doctors) and an optional second doctor
            $primaryDoc = $doctors[$idx % $doctors->count()];
            $secondaryDoc = $doctors[($idx + 1) % $doctors->count()];

            // Ensure customer has a completed appointment with primaryDoc if not already present
            $hasPrimaryApt = Appointment::where('user_id', $customer->id)
                ->where('doctor_id', $primaryDoc->id)
                ->exists();

            if (! $hasPrimaryApt) {
                $svc = $services[$idx % max(1, $services->count())] ?? null;
                $fee = $svc?->price ?? 100000;
                $typeMap = [
                    'pemeriksaan' => 'Pemeriksaan Umum',
                    'vaksinasi' => 'Vaksinasi',
                    'steril' => 'Steril',
                    'scaling' => 'Scaling',
                ];
                Appointment::firstOrCreate(
                    ['booking_code' => sprintf('APT-REV-%02d-%02d', $customer->id, $primaryDoc->id)],
                    [
                        'user_id' => $customer->id,
                        'pet_id' => $pet->id,
                        'doctor_id' => $primaryDoc->id,
                        'service_id' => $svc?->id,
                        'service_type' => $typeMap[$svc?->category ?? 'pemeriksaan'] ?? 'Pemeriksaan Umum',
                        'appointment_date' => now()->subDays(3 + $idx)->toDateString(),
                        'appointment_time' => sprintf('%02d:00', 10 + ($idx % 6)),
                        'complaint' => 'Pemeriksaan dan konsultasi rutin untuk ' . $pet->name,
                        'total_fee' => $fee,
                        'status' => 'completed',
                        'payment_status' => 'paid',
                        'paid_amount' => $fee,
                        'payment_channel' => 'QRIS',
                        'payment_method' => 'QRIS',
                    ]
                );
            }

            // Ensure customer also has a consultation with secondaryDoc for random cross-doctor coverage
            $hasSecondaryCon = Consultation::where('user_id', $customer->id)
                ->where('doctor_id', $secondaryDoc->id)
                ->exists();

            if (! $hasSecondaryCon) {
                Consultation::firstOrCreate(
                    ['consultation_code' => sprintf('CNS-REV-%02d-%02d', $customer->id, $secondaryDoc->id)],
                    [
                        'user_id' => $customer->id,
                        'pet_id' => $pet->id,
                        'doctor_id' => $secondaryDoc->id,
                        'topic' => 'Konsultasi perawatan harian ' . $pet->name,
                        'fee' => 50000,
                        'status' => 'closed',
                        'payment_status' => 'paid',
                        'paid_amount' => 50000,
                        'payment_channel' => 'BCA VA',
                        'payment_method' => 'BCA VA',
                    ]
                );
            }

            $treatedPetNames = function (int $doctorId) use ($customer, $pet): string {
                $petIds = collect()
                    ->merge(Appointment::where('user_id', $customer->id)->where('doctor_id', $doctorId)->pluck('pet_id'))
                    ->merge(Homecare::where('user_id', $customer->id)->where('doctor_id', $doctorId)->pluck('pet_id'))
                    ->merge(Consultation::where('user_id', $customer->id)->where('doctor_id', $doctorId)->pluck('pet_id'))
                    ->merge(MedicalRecord::where('doctor_id', $doctorId)->whereHas('pet', fn ($q) => $q->where('user_id', $customer->id))->pluck('pet_id'))
                    ->unique()
                    ->filter();

                $names = $petIds->isNotEmpty()
                    ? Pet::whereIn('id', $petIds)->pluck('name')->unique()->implode(' & ')
                    : $pet->name;

                return $names !== '' ? $names : $pet->name;
            };

            // Create or update review for primaryDoc and secondaryDoc using exact treated pet(s)
            Review::updateOrCreate(
                [
                    'user_id' => $customer->id,
                    'reviewable_type' => 'doctor',
                    'reviewable_id' => $primaryDoc->id,
                ],
                [
                    'rating' => $ratings[$idx % count($ratings)],
                    'comment' => $commentPool[$idx % count($commentPool)] . ' (' . $treatedPetNames($primaryDoc->id) . ' ditangani dengan baik).',
                ]
            );

            // Half of the customers also leave a review for their second doctor
            if ($idx % 2 === 0 && $secondaryDoc->id !== $primaryDoc->id) {
                Review::updateOrCreate(
                    [
                        'user_id' => $customer->id,
                        'reviewable_type' => 'doctor',
                        'reviewable_id' => $secondaryDoc->id,
                    ],
                    [
                        'rating' => $ratings[($idx + 2) % count($ratings)],
                        'comment' => $commentPool[($idx + 1) % count($commentPool)] . ' (' . $treatedPetNames($secondaryDoc->id) . ' sangat nyaman saat konsultasi).',
                    ]
                );
            }
        }
    }
}
