<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Models\ActivityLog;
use App\Models\AppNotification;
use App\Models\Appointment;
use App\Models\ChatMessage;
use App\Models\ClinicService;
use App\Models\Consultation;
use App\Models\GroomingBooking;
use App\Models\Homecare;
use App\Models\MedicalRecord;
use App\Models\Order;
use App\Models\Pet;
use App\Models\PetHotel;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    use HandlesUploads;

    public function dashboard()
    {
        $user = Auth::user();
        $pets = $user->pets()->with('medicalRecords')->get();
        $upcomingAppointments = $user->appointments()->with(['pet', 'doctor'])->latest()->take(4)->get();
        $activeConsultations = $user->consultations()->with(['pet', 'doctor'])->latest()->take(3)->get();
        $recentOrders = $user->orders()->latest()->take(3)->get();
        $groomingsCount = $user->groomingBookings()->count();
        $hotelsCount = $user->petHotels()->count();
        $homecaresCount = $user->homecares()->count();
        $upcomingReminders = MedicalRecord::whereHas('pet', fn ($q) => $q->where('user_id', $user->id))
            ->whereNotNull('next_visit_date')
            ->whereBetween('next_visit_date', [now()->toDateString(), now()->addDays(30)->toDateString()])
            ->with(['pet', 'doctor'])
            ->orderBy('next_visit_date')
            ->get();

        return view('customer.dashboard', compact(
            'user',
            'pets',
            'upcomingAppointments',
            'activeConsultations',
            'recentOrders',
            'groomingsCount',
            'hotelsCount',
            'homecaresCount',
            'upcomingReminders'
        ));
    }

    // --- PETS CRUD ---
    public function petsIndex()
    {
        $pets = Auth::user()->pets()->withCount('medicalRecords')->latest()->get();
        return view('customer.pets.index', compact('pets'));
    }

    public function petsCreate()
    {
        return view('customer.pets.create');
    }

    public function petsStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'species' => ['required', 'in:Kucing,Anjing,Kelinci'],
            'breed' => ['nullable', 'string', 'max:80'],
            'gender' => ['required', 'in:Jantan,Betina'],
            'age_years' => ['required', 'integer', 'min:0', 'max:35'],
            'age_months' => ['required', 'integer', 'min:0', 'max:11'],
            'weight_kg' => ['nullable', 'numeric', 'min:0.1', 'max:150'],
            'color' => ['nullable', 'string', 'max:60'],
            'allergy_notes' => ['nullable', 'string', 'max:500'],
            'is_sterilized' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'max:3072'],
        ]);

        $data['user_id'] = Auth::id();
        $data['is_sterilized'] = $request->boolean('is_sterilized');

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->saveUpload($request->file('photo'), 'pets');
        }

        $pet = Pet::create($data);

        if (! empty($data['weight_kg'])) {
            \App\Models\PetWeightLog::create([
                'pet_id' => $pet->id,
                'weight_kg' => $data['weight_kg'],
                'recorded_at' => now()->toDateString(),
                'notes' => 'Pendaftaran hewan',
            ]);
        }

        return redirect()->route('customer.pets')->with('success', 'Data hewan peliharaan berhasil ditambahkan.');
    }

    public function petsShow(Pet $pet)
    {
        $this->authorizeOwner($pet->user_id);
        $pet->load(['medicalRecords.doctor', 'medicalRecords.prescribedProduct', 'appointments.doctor', 'groomingBookings', 'petHotels', 'weightLogs']);
        return view('customer.pets.show', compact('pet'));
    }

    public function petVaccineCard(Pet $pet)
    {
        $this->authorizeOwner($pet->user_id);
        $pet->load(['owner', 'medicalRecords.doctor']);
        return view('customer.pets.vaccine-card', compact('pet'));
    }

    public function petsEdit(Pet $pet)
    {
        $this->authorizeOwner($pet->user_id);
        return view('customer.pets.edit', compact('pet'));
    }

    public function petsUpdate(Request $request, Pet $pet)
    {
        $this->authorizeOwner($pet->user_id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'species' => ['required', 'in:Kucing,Anjing,Kelinci'],
            'breed' => ['nullable', 'string', 'max:80'],
            'gender' => ['required', 'in:Jantan,Betina'],
            'age_years' => ['required', 'integer', 'min:0', 'max:35'],
            'age_months' => ['required', 'integer', 'min:0', 'max:11'],
            'weight_kg' => ['nullable', 'numeric', 'min:0.1', 'max:150'],
            'color' => ['nullable', 'string', 'max:60'],
            'allergy_notes' => ['nullable', 'string', 'max:500'],
            'is_sterilized' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'max:3072'],
        ]);

        $data['is_sterilized'] = $request->boolean('is_sterilized');

        if ($request->hasFile('photo')) {
            $this->removeUpload($pet->photo);
            $data['photo'] = $this->saveUpload($request->file('photo'), 'pets');
        }

        $oldWeight = $pet->weight_kg;
        $pet->update($data);

        if (! empty($data['weight_kg']) && (float) $data['weight_kg'] !== (float) $oldWeight) {
            \App\Models\PetWeightLog::create([
                'pet_id' => $pet->id,
                'weight_kg' => $data['weight_kg'],
                'recorded_at' => now()->toDateString(),
                'notes' => 'Pembaruan profil hewan',
            ]);
        }

        return redirect()->route('customer.pets')->with('success', 'Data ' . $pet->name . ' berhasil diperbarui.');
    }

    public function petsDestroy(Pet $pet)
    {
        $this->authorizeOwner($pet->user_id);

        if ($pet->hasActiveBookings()) {
            return back()->with('error', 'Data hewan tidak dapat dihapus karena masih memiliki layanan yang sedang berjalan atau menunggu.');
        }

        $pet->delete();

        return redirect()->route('customer.pets')->with('success', 'Data hewan peliharaan berhasil dihapus.');
    }

    // --- MEDICAL HISTORY ---
    public function medicalHistory()
    {
        $petIds = Auth::user()->pets()->pluck('id');
        $records = MedicalRecord::whereIn('pet_id', $petIds)
            ->with(['pet', 'doctor', 'prescribedProduct'])
            ->orderByDesc('visit_date')
            ->paginate(12);

        return view('customer.medical.index', compact('records'));
    }

    public function prescriptionPrint(MedicalRecord $medicalRecord)
    {
        $medicalRecord->load(['pet.owner', 'doctor.doctorProfile', 'prescribedProduct']);
        $this->authorizeOwner($medicalRecord->pet->user_id);

        return view('customer.medical.prescription', compact('medicalRecord'));
    }

    // --- CLINIC APPOINTMENTS (PEMERIKSAAN, VAKSINASI, STERIL, SCALING) ---
    public function appointmentsIndex()
    {
        $appointments = Auth::user()->appointments()
            ->with(['pet', 'doctor', 'service'])
            ->latest()
            ->get();

        return view('customer.appointments.index', compact('appointments'));
    }

    public function appointmentsCreate(Request $request)
    {
        $pets = Auth::user()->pets()->get();
        $defaultDate = Carbon::parse(old('appointment_date', now()->addDay()->toDateString()));
        $doctors = User::where('role', 'doctor')->where('is_active', true)->with('doctorProfile')->get()
            ->filter(fn ($d) => $d->doctorProfile?->isAvailableOnDate($defaultDate) ?? false)
            ->values();
        $services = ClinicService::where('is_active', true)
            ->whereIn('category', ['pemeriksaan', 'vaksinasi', 'steril', 'scaling'])
            ->get();
        $selectedCategory = $request->query('kategori');

        return view('customer.appointments.create', compact('pets', 'doctors', 'services', 'selectedCategory'));
    }

    public function availableDoctors(Request $request)
    {
        $dateStr = $request->query('date', now()->toDateString());
        $category = (string) $request->query('category', '');
        $date = Carbon::parse($dateStr);

        $doctors = User::where('role', 'doctor')->where('is_active', true)->with('doctorProfile')->get()
            ->filter(function ($d) use ($date, $category) {
                $profile = $d->doctorProfile;
                if (! $profile || ! $profile->isAvailableOnDate($date)) {
                    return false;
                }
                return $category === '' || $profile->supportsCategory($category);
            })
            ->values()
            ->map(fn ($d) => [
                'id' => $d->id,
                'name' => $d->name,
                'specialization' => $d->doctorProfile?->specialization ?? '',
                'schedule_days' => $d->doctorProfile?->schedule_days ?? '',
                'fee' => $d->doctorProfile?->consultation_fee ?? 50000,
            ]);

        return response()->json([
            'date' => $date->toDateString(),
            'day_name' => \App\Models\DoctorProfile::dayNameId($date->dayOfWeekIso),
            'doctors' => $doctors,
        ]);
    }

    public function appointmentsStore(Request $request)
    {
        $data = $request->validate([
            'pet_id' => ['required', 'exists:pets,id'],
            'doctor_id' => ['required', 'exists:users,id'],
            'service_id' => ['required', 'exists:clinic_services,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'appointment_time' => ['required', 'string', 'max:20'],
            'complaint' => ['nullable', 'string', 'max:800'],
        ]);

        $pet = Pet::where('id', $data['pet_id'])->where('user_id', Auth::id())->firstOrFail();

        $doctor = User::where('role', 'doctor')->with('doctorProfile')->findOrFail($data['doctor_id']);
        if (! ($doctor->doctorProfile?->isAvailableOnDate(Carbon::parse($data['appointment_date'])) ?? false)) {
            return back()->withInput()->with('error', 'Maaf, ' . $doctor->name . ' tidak praktik pada tanggal tersebut. Silakan pilih dokter atau tanggal lain.');
        }

        $service = ClinicService::findOrFail($data['service_id']);
        $typeMap = [
            'pemeriksaan' => 'Pemeriksaan Umum',
            'vaksinasi' => 'Vaksinasi',
            'steril' => 'Steril',
            'scaling' => 'Scaling',
        ];

        try {
            $appointment = \Illuminate\Support\Facades\DB::transaction(function () use ($data, $pet, $service, $typeMap) {
                $userConflict = $this->findUserTimeConflict(Auth::id(), $data['appointment_date'], $data['appointment_time']);
                if ($userConflict) {
                    throw new \RuntimeException($userConflict);
                }

                $isBooked = Appointment::where('doctor_id', $data['doctor_id'])
                    ->whereDate('appointment_date', $data['appointment_date'])
                    ->where('appointment_time', $data['appointment_time'])
                    ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
                    ->lockForUpdate()
                    ->exists();

                if ($isBooked) {
                    throw new \RuntimeException('Maaf, jadwal dokter pada tanggal dan jam tersebut sudah terisi. Silakan pilih jam lain.');
                }

                return Appointment::create([
                    'booking_code' => 'APT-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                    'user_id' => Auth::id(),
                    'pet_id' => $pet->id,
                    'doctor_id' => $data['doctor_id'],
                    'service_id' => $service->id,
                    'service_type' => $typeMap[$service->category] ?? 'Pemeriksaan Umum',
                    'appointment_date' => $data['appointment_date'],
                    'appointment_time' => $data['appointment_time'],
                    'complaint' => $data['complaint'] ?? null,
                    'total_fee' => $service->price,
                    'status' => 'pending',
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        AppNotification::send(
            $data['doctor_id'],
            'Janji Temu Klinik Baru',
            Auth::user()->name . ' memesan ' . $service->name . ' untuk ' . $pet->name . ' pada ' . $appointment->appointment_date->format('d M Y'),
            'booking',
            '/dokter/janji-temu'
        );
        AppNotification::notifyAdmins(
            'Booking Klinik Baru: ' . $appointment->booking_code,
            Auth::user()->name . ' memesan ' . $service->name . ' untuk ' . $pet->name,
            'booking',
            '/admin/janji-temu'
        );

        return redirect()->route('customer.appointments')->with('success', 'Booking janji temu (' . $appointment->booking_code . ') berhasil dibuat.');
    }

    public function appointmentsCancel(Appointment $appointment)
    {
        $this->authorizeOwner($appointment->user_id);
        if (! in_array($appointment->status, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'Janji temu tidak dapat dibatalkan.');
        }
        $appointment->update(['status' => 'cancelled']);
        return back()->with('success', 'Janji temu berhasil dibatalkan.');
    }

    // --- GROOMING BOOKING ---
    public function groomingIndex()
    {
        $bookings = Auth::user()->groomingBookings()->with(['pet', 'service'])->latest()->get();
        return view('customer.grooming.index', compact('bookings'));
    }

    public function groomingCreate()
    {
        $pets = Auth::user()->pets()->get();
        $packages = ClinicService::where('is_active', true)->where('category', 'grooming')->get();
        return view('customer.grooming.create', compact('pets', 'packages'));
    }

    public function groomingStore(Request $request)
    {
        $data = $request->validate([
            'pet_id' => ['required', 'exists:pets,id'],
            'service_id' => ['required', 'exists:clinic_services,id'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $pet = Pet::where('id', $data['pet_id'])->where('user_id', Auth::id())->firstOrFail();
        $service = ClinicService::where('category', 'grooming')->findOrFail($data['service_id']);

        try {
            $booking = \Illuminate\Support\Facades\DB::transaction(function () use ($data, $pet, $service) {
                $userConflict = $this->findUserTimeConflict(Auth::id(), $data['booking_date'], $data['booking_time']);
                if ($userConflict) {
                    throw new \RuntimeException($userConflict);
                }

                $activeSlotCount = GroomingBooking::whereDate('booking_date', $data['booking_date'])
                    ->where('booking_time', $data['booking_time'])
                    ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
                    ->lockForUpdate()
                    ->count();

                if ($activeSlotCount >= 2) {
                    throw new \RuntimeException('Maaf, slot grooming pada tanggal dan jam tersebut sudah penuh. Silakan pilih jam lain.');
                }

                return GroomingBooking::create([
                    'booking_code' => 'GRM-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                    'user_id' => Auth::id(),
                    'pet_id' => $pet->id,
                    'service_id' => $service->id,
                    'package_name' => $service->name,
                    'booking_date' => $data['booking_date'],
                    'booking_time' => $data['booking_time'],
                    'notes' => $data['notes'] ?? null,
                    'total_fee' => $service->price,
                    'status' => 'pending',
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        AppNotification::notifyAdmins(
            'Booking Grooming Baru: ' . $booking->booking_code,
            Auth::user()->name . ' memesan ' . $service->name . ' untuk ' . $pet->name,
            'booking',
            '/admin/grooming'
        );

        return redirect()->route('customer.grooming')->with('success', 'Booking grooming (' . $booking->booking_code . ') berhasil dibuat.');
    }

    public function groomingCancel(GroomingBooking $grooming)
    {
        $this->authorizeOwner($grooming->user_id);
        if (! in_array($grooming->status, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'Booking grooming tidak dapat dibatalkan.');
        }
        $grooming->update(['status' => 'cancelled']);
        return back()->with('success', 'Booking grooming berhasil dibatalkan.');
    }

    // --- PET HOTEL RESERVATION ---
    public function hotelIndex()
    {
        $reservations = Auth::user()->petHotels()->with(['pet', 'updates.staff'])->latest()->get();
        return view('customer.hotel.index', compact('reservations'));
    }

    private const HOTEL_CAPACITIES = [
        'Standard' => 5,
        'Deluxe AC' => 3,
        'VIP Suite' => 2,
    ];

    public function hotelCreate()
    {
        $pets = Auth::user()->pets()->get();
        $defaultIn = now()->addDay()->toDateString();
        $defaultOut = now()->addDays(3)->toDateString();
        $availability = $this->computeHotelAvailability($defaultIn, $defaultOut);

        $rooms = [
            ['type' => 'Standard', 'price' => 75000, 'capacity' => 5, 'desc' => 'Kandang individual nyaman, ventilasi baik, makan 2-3x/hari.'],
            ['type' => 'Deluxe AC', 'price' => 125000, 'capacity' => 3, 'desc' => 'Ruang ber-AC, alas tidur empuk, sesi bermain, update foto harian.'],
            ['type' => 'VIP Suite', 'price' => 200000, 'capacity' => 2, 'desc' => 'Kamar privat luas ber-AC, pantau CCTV 24 jam, pendampingan ekstra.'],
        ];
        return view('customer.hotel.create', compact('pets', 'rooms', 'availability'));
    }

    public function hotelAvailability(Request $request)
    {
        $checkIn = $request->query('check_in', now()->addDay()->toDateString());
        $checkOut = $request->query('check_out', now()->addDays(3)->toDateString());

        if ($checkOut <= $checkIn) {
            $checkOut = Carbon::parse($checkIn)->addDay()->toDateString();
        }

        return response()->json([
            'rooms' => $this->computeHotelAvailability($checkIn, $checkOut),
        ]);
    }

    private function computeHotelAvailability(string $checkIn, string $checkOut): array
    {
        $result = [];
        foreach (self::HOTEL_CAPACITIES as $type => $capacity) {
            $occupied = PetHotel::where('room_type', $type)
                ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                ->whereDate('check_in_date', '<', $checkOut)
                ->whereDate('check_out_date', '>', $checkIn)
                ->count();

            $available = max(0, $capacity - $occupied);
            $result[$type] = [
                'capacity' => $capacity,
                'occupied' => $occupied,
                'available' => $available,
                'is_full' => $available === 0,
            ];
        }

        return $result;
    }

    public function hotelStore(Request $request)
    {
        $data = $request->validate([
            'pet_id' => ['required', 'exists:pets,id'],
            'room_type' => ['required', 'in:Standard,Deluxe AC,VIP Suite'],
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'feeding_instructions' => ['nullable', 'string', 'max:500'],
            'special_requests' => ['nullable', 'string', 'max:500'],
        ]);

        $pet = Pet::where('id', $data['pet_id'])->where('user_id', Auth::id())->firstOrFail();

        $availability = $this->computeHotelAvailability($data['check_in_date'], $data['check_out_date']);
        if ($availability[$data['room_type']]['is_full'] ?? false) {
            return back()->withInput()->with('error', 'Maaf, kamar Pet Hotel tipe ' . $data['room_type'] . ' pada tanggal tersebut sudah FULL.');
        }
        $priceMap = [
            'Standard' => 75000,
            'Deluxe AC' => 125000,
            'VIP Suite' => 200000,
        ];
        $pricePerNight = $priceMap[$data['room_type']];
        $nights = max(1, Carbon::parse($data['check_in_date'])->diffInDays(Carbon::parse($data['check_out_date'])));
        $totalFee = $nights * $pricePerNight;

        $reservation = PetHotel::create([
            'booking_code' => 'HTL-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'user_id' => Auth::id(),
            'pet_id' => $pet->id,
            'room_type' => $data['room_type'],
            'check_in_date' => $data['check_in_date'],
            'check_out_date' => $data['check_out_date'],
            'nights' => $nights,
            'price_per_night' => $pricePerNight,
            'total_fee' => $totalFee,
            'feeding_instructions' => $data['feeding_instructions'] ?? null,
            'special_requests' => $data['special_requests'] ?? null,
            'status' => 'pending',
        ]);

        AppNotification::notifyAdmins(
            'Reservasi Pet Hotel Baru: ' . $reservation->booking_code,
            Auth::user()->name . ' memesan kamar ' . $data['room_type'] . ' (' . $nights . ' malam) untuk ' . $pet->name,
            'booking',
            '/admin/pet-hotel'
        );

        return redirect()->route('customer.hotel')->with('success', 'Reservasi Pet Hotel (' . $reservation->booking_code . ') berhasil dibuat.');
    }

    public function hotelCancel(PetHotel $petHotel)
    {
        $this->authorizeOwner($petHotel->user_id);
        if (! in_array($petHotel->status, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'Reservasi tidak dapat dibatalkan.');
        }
        $petHotel->update(['status' => 'cancelled']);
        return back()->with('success', 'Reservasi Pet Hotel berhasil dibatalkan.');
    }

    // --- HOMECARE ---
    public function homecaresIndex()
    {
        $homecares = Auth::user()->homecares()->with(['pet', 'doctor', 'service'])->latest()->get();
        return view('customer.homecare.index', compact('homecares'));
    }

    public function homecaresCreate()
    {
        $pets = Auth::user()->pets()->get();
        $defaultDate = Carbon::parse(old('visit_date', now()->addDay()->toDateString()));
        $doctors = User::where('role', 'doctor')->where('is_active', true)->with('doctorProfile')->get()
            ->filter(fn ($d) => $d->doctorProfile?->isAvailableOnDate($defaultDate) ?? false)
            ->values();
        $services = ClinicService::where('is_active', true)->where('category', 'homecare')->get();

        return view('customer.homecare.create', compact('pets', 'doctors', 'services'));
    }

    public function homecaresStore(Request $request)
    {
        $data = $request->validate([
            'pet_id' => ['required', 'exists:pets,id'],
            'doctor_id' => ['nullable', 'exists:users,id'],
            'service_id' => ['required', 'exists:clinic_services,id'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'visit_time' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'phone' => ['required', 'string', new \App\Rules\IndonesianPhone()],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $pet = Pet::where('id', $data['pet_id'])->where('user_id', Auth::id())->firstOrFail();
        if (! empty($data['doctor_id'])) {
            $doc = User::where('role', 'doctor')->with('doctorProfile')->findOrFail($data['doctor_id']);
            if (! ($doc->doctorProfile?->isAvailableOnDate(Carbon::parse($data['visit_date'])) ?? false)) {
                return back()->withInput()->with('error', 'Maaf, ' . $doc->name . ' tidak tersedia untuk kunjungan pada tanggal tersebut.');
            }
        }
        $service = ClinicService::where('category', 'homecare')->findOrFail($data['service_id']);
        $lat = isset($data['latitude']) ? (float) $data['latitude'] : null;
        $lng = isset($data['longitude']) ? (float) $data['longitude'] : null;
        $transport = app(\App\Services\DistancePricingService::class)->homecareTransportFee($lat, $lng);

        if (! ($transport['within_radius'] ?? true)) {
            return back()->withInput()->with(
                'error',
                'Maaf, lokasi Anda berjarak ' . $transport['distance_km'] . ' km dan melebihi batas jangkauan layanan Homecare maksimal ' . $transport['max_km'] . ' km dari klinik.'
            );
        }

        try {
            $homecare = \Illuminate\Support\Facades\DB::transaction(function () use ($data, $pet, $service, $transport) {
                $userConflict = $this->findUserTimeConflict(Auth::id(), $data['visit_date'], $data['visit_time']);
                if ($userConflict) {
                    throw new \RuntimeException($userConflict);
                }

                return Homecare::create([
                    'booking_code' => 'HMC-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                    'user_id' => Auth::id(),
                    'pet_id' => $pet->id,
                    'doctor_id' => ! empty($data['doctor_id']) ? $data['doctor_id'] : null,
                    'service_id' => $service->id,
                    'service_name' => $service->name,
                    'visit_date' => $data['visit_date'],
                    'visit_time' => $data['visit_time'],
                    'address' => $data['address'],
                    'latitude' => $data['latitude'] ?? null,
                    'longitude' => $data['longitude'] ?? null,
                    'distance_km' => $transport['distance_km'],
                    'phone' => $data['phone'],
                    'notes' => $data['notes'] ?? null,
                    'total_fee' => $service->price + $transport['fee'],
                    'status' => 'pending',
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        AppNotification::notifyAdmins(
            'Permintaan Homecare Baru: ' . $homecare->booking_code,
            Auth::user()->name . ' memesan ' . $service->name . ' untuk ' . $pet->name,
            'booking',
            '/admin/homecare'
        );

        if ($homecare->doctor_id) {
            AppNotification::send(
                $homecare->doctor_id,
                'Kunjungan Homecare Baru: ' . $pet->name,
                Auth::user()->name . ' menjadwalkan kunjungan homecare (' . $service->name . ') pada ' . $data['visit_date'] . ' ' . $data['visit_time'],
                'booking',
                '/dokter/homecare'
            );
        }

        return redirect()->route('customer.homecares')->with('success', 'Pesanan Homecare (' . $homecare->booking_code . ') berhasil dikirim.');
    }

    public function homecaresCancel(Homecare $homecare)
    {
        $this->authorizeOwner($homecare->user_id);
        if (! in_array($homecare->status, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'Pesanan homecare tidak dapat dibatalkan.');
        }
        $homecare->update(['status' => 'cancelled']);
        return back()->with('success', 'Pesanan homecare berhasil dibatalkan.');
    }

    // --- CONSULTATION & CHAT ---
    public function consultationsIndex()
    {
        $consultations = Auth::user()->consultations()
            ->with(['pet', 'doctor', 'messages'])
            ->latest()
            ->get();

        return view('customer.consultations.index', compact('consultations'));
    }

    public function consultationsCreate()
    {
        $pets = Auth::user()->pets()->get();
        $today = now();
        $doctors = User::where('role', 'doctor')->where('is_active', true)->with('doctorProfile')->get()
            ->filter(fn ($d) => $d->doctorProfile?->isAvailableOnDate($today) ?? false)
            ->values();

        return view('customer.consultations.create', compact('pets', 'doctors'));
    }

    public function consultationsStore(Request $request)
    {
        $data = $request->validate([
            'pet_id' => ['required', 'exists:pets,id'],
            'doctor_id' => ['required', 'exists:users,id'],
            'topic' => ['required', 'string', 'max:200'],
            'initial_message' => ['required', 'string', 'max:1500'],
            'attachment' => ['nullable', 'image', 'max:4096'],
        ]);

        $pet = Pet::where('id', $data['pet_id'])->where('user_id', Auth::id())->firstOrFail();
        $doctor = User::where('role', 'doctor')->with('doctorProfile')->findOrFail($data['doctor_id']);

        $fee = (int) ($doctor->doctorProfile?->consultation_fee ?? 50000);
        $consultation = Consultation::create([
            'consultation_code' => 'CON-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'user_id' => Auth::id(),
            'pet_id' => $pet->id,
            'doctor_id' => $doctor->id,
            'topic' => $data['topic'],
            'status' => 'active',
            'fee' => $fee,
            'payment_status' => $fee > 0 ? 'unpaid' : 'paid',
            'payment_due_at' => $fee > 0 ? now()->addHours(24) : null,
        ]);

        $attachmentPath = $request->hasFile('attachment')
            ? $this->saveUpload($request->file('attachment'), 'chats')
            : null;

        ChatMessage::create([
            'consultation_id' => $consultation->id,
            'sender_id' => Auth::id(),
            'message' => $data['initial_message'],
            'attachment' => $attachmentPath,
            'is_read' => false,
        ]);

        if ($fee > 0) {
            return redirect()->route('payment.show', ['consultation', $consultation->id])
                ->with('success', 'Sesi konsultasi dibuat! Silakan selesaikan pembayaran tarif konsultasi untuk membuka ruang chat.');
        }

        AppNotification::send(
            $doctor->id,
            'Konsultasi Online Baru: ' . $pet->name,
            Auth::user()->name . ' memulai konsultasi: ' . $data['topic'],
            'chat',
            '/dokter/konsultasi/' . $consultation->id
        );

        return redirect()->route('customer.consultations.chat', $consultation->id)
            ->with('success', 'Sesi konsultasi dimulai. Dokter akan segera merespons.');
    }

    public function consultationsChat(Consultation $consultation)
    {
        $this->authorizeOwner($consultation->user_id);

        if (($consultation->fee ?? 0) > 0 && $consultation->payment_status !== 'paid') {
            return redirect()->route('payment.show', ['consultation', $consultation->id])
                ->with('error', 'Silakan selesaikan pembayaran tarif konsultasi terlebih dahulu untuk membuka ruang chat.');
        }

        $consultation->load(['pet', 'doctor.doctorProfile', 'messages.sender']);

        ChatMessage::where('consultation_id', $consultation->id)
            ->where('sender_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('customer.consultations.chat', compact('consultation'));
    }

    public function consultationsSendMessage(Request $request, Consultation $consultation)
    {
        $this->authorizeOwner($consultation->user_id);

        if (($consultation->fee ?? 0) > 0 && $consultation->payment_status !== 'paid') {
            return redirect()->route('payment.show', ['consultation', $consultation->id])
                ->with('error', 'Silakan selesaikan pembayaran konsultasi terlebih dahulu sebelum mengirim pesan.');
        }

        if ($consultation->status === 'completed') {
            return back()->with('error', 'Sesi konsultasi ini telah selesai.');
        }

        $request->validate([
            'message' => ['nullable', 'string', 'max:2000'],
            'attachment' => ['nullable', 'image', 'max:4096'],
        ]);

        if (! $request->filled('message') && ! $request->hasFile('attachment')) {
            return back()->with('error', 'Tulis pesan atau unggah foto terlebih dahulu.');
        }

        $attachmentPath = $request->hasFile('attachment')
            ? $this->saveUpload($request->file('attachment'), 'chats')
            : null;

        ChatMessage::create([
            'consultation_id' => $consultation->id,
            'sender_id' => Auth::id(),
            'message' => $request->input('message'),
            'attachment' => $attachmentPath,
            'is_read' => false,
        ]);

        AppNotification::send(
            $consultation->doctor_id,
            'Pesan Baru dari ' . Auth::user()->name,
            Str::limit($request->input('message') ?? 'Mengirim foto lampiran', 80),
            'chat',
            '/dokter/konsultasi/' . $consultation->id
        );

        return back();
    }

    public function consultationsFinish(Consultation $consultation)
    {
        $this->authorizeOwner($consultation->user_id);

        if ($consultation->status === 'completed') {
            return back()->with('success', 'Sesi konsultasi ini sudah selesai.');
        }

        $consultation->update([
            'status' => 'completed',
            'completed_at' => now(),
            'diagnosis_summary' => $consultation->diagnosis_summary ?: 'Terima kasih telah berkonsultasi di HALOPAW. Semoga hewan kesayangan Anda sehat selalu!',
        ]);

        AppNotification::send(
            $consultation->doctor_id,
            'Konsultasi Diakhiri Pelanggan: ' . $consultation->consultation_code,
            Auth::user()->name . ' telah mengakhiri sesi konsultasi (' . $consultation->topic . ').',
            'chat',
            '/dokter/konsultasi/' . $consultation->id
        );
        ActivityLog::record('Akhiri Konsultasi', Auth::user()->name . ' mengakhiri chat konsultasi ' . $consultation->consultation_code);

        return back()->with('success', 'Sesi konsultasi telah diakhiri. Anda kini dapat memberikan ulasan untuk dokter.');
    }

    public function consultationsMessages(Consultation $consultation)
    {
        $this->authorizeOwner($consultation->user_id);

        $messages = $consultation->messages()->with('sender')->get()->map(fn ($m) => [
            'id' => $m->id,
            'is_me' => $m->sender_id === Auth::id(),
            'sender_name' => $m->sender->name,
            'time' => $m->created_at->format('H:i'),
            'message' => $m->message,
            'attachment' => $m->attachment ? asset($m->attachment) : null,
        ]);

        return response()->json([
            'status' => $consultation->status,
            'messages' => $messages,
        ]);
    }

    // --- UNIFIED HISTORY ---
    public function history()
    {
        $user = Auth::user();
        $appointments = $user->appointments()->with(['pet', 'doctor'])->latest()->get();
        $groomings = $user->groomingBookings()->with('pet')->latest()->get();
        $hotels = $user->petHotels()->with('pet')->latest()->get();
        $homecares = $user->homecares()->with(['pet', 'doctor'])->latest()->get();
        $consultations = $user->consultations()->with(['pet', 'doctor'])->latest()->get();
        $orders = $user->orders()->with('items')->latest()->get();

        return view('customer.history', compact(
            'appointments',
            'groomings',
            'hotels',
            'homecares',
            'consultations',
            'orders'
        ));
    }

    // --- PROFILE ---
    public function profile()
    {
        $user = Auth::user();
        return view('customer.profile', compact('user'));
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', new \App\Rules\IndonesianPhone()],
            'city' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:500'],
            'avatar' => ['nullable', 'image', 'max:3072'],
        ]);

        if ($request->hasFile('avatar')) {
            $this->removeUpload($user->avatar);
            $data['avatar'] = $this->saveUpload($request->file('avatar'), 'avatars');
        }

        $user->update($data);

        return back()->with('success', 'Profil pelanggan berhasil diperbarui.');
    }

    public function checkDoctorSlots(Request $request)
    {
        $doctorId = (int) $request->query('doctor_id');
        $date = $request->query('date');

        if (! $doctorId || ! $date) {
            return response()->json(['booked_times' => []]);
        }

        $booked = Appointment::where('doctor_id', $doctorId)
            ->whereDate('appointment_date', $date)
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->pluck('appointment_time')
            ->values();

        return response()->json(['booked_times' => $booked]);
    }

    public function payBooking(Request $request, string $type, int $id)
    {
        [$booking, $label] = $this->resolveBooking($type, $id);

        $data = $request->validate([
            'payment_method' => ['required', 'string', 'max:80'],
            'payment_proof' => ['nullable', 'image', 'max:4096'],
        ]);

        $proofPath = $booking->payment_proof;
        if ($request->hasFile('payment_proof')) {
            $proofPath = $this->saveUpload($request->file('payment_proof'), 'booking-payments');
        }

        $booking->update([
            'payment_method' => $data['payment_method'],
            'payment_proof' => $proofPath,
            'payment_status' => 'waiting_verification',
        ]);

        AppNotification::notifyAdmins(
            'Pembayaran ' . $label . ': ' . $booking->booking_code,
            Auth::user()->name . ' mengonfirmasi pembayaran layanan ' . $label . '.',
            'order',
            '/admin/dashboard'
        );
        ActivityLog::record('Konfirmasi Bayar Layanan', Auth::user()->name . ' membayar ' . $label . ' (' . $booking->booking_code . ').');

        return back()->with('success', 'Konfirmasi pembayaran ' . $booking->booking_code . ' berhasil dikirim!');
    }

    public function bookingReceipt(string $type, int $id)
    {
        [$booking, $label] = $this->resolveBooking($type, $id, true);
        return view('customer.booking-receipt', compact('booking', 'label', 'type'));
    }

    public function rescheduleBooking(Request $request, string $type, int $id)
    {
        if (! in_array($type, ['appointment', 'grooming', 'homecare'], true)) {
            abort(404);
        }

        [$booking, $label] = $this->resolveBooking($type, $id);
        if (! in_array($booking->status, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'Booking yang sudah diproses/selesai/dibatalkan tidak dapat diubah jadwalnya.');
        }

        $data = $request->validate([
            'new_date' => ['required', 'date', 'after_or_equal:today'],
            'new_time' => ['required', 'string', 'max:20'],
        ]);

        $userConflict = $this->findUserTimeConflict(Auth::id(), $data['new_date'], $data['new_time'], $type, $booking->id);
        if ($userConflict) {
            return back()->with('error', $userConflict);
        }

        if ($type === 'appointment') {
            $conflict = Appointment::where('doctor_id', $booking->doctor_id)
                ->where('id', '!=', $booking->id)
                ->whereDate('appointment_date', $data['new_date'])
                ->where('appointment_time', $data['new_time'])
                ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
                ->exists();

            if ($conflict) {
                return back()->with('error', 'Maaf, jadwal dokter pada tanggal dan jam baru sudah terisi. Silakan pilih waktu lain.');
            }

            $booking->update([
                'appointment_date' => $data['new_date'],
                'appointment_time' => $data['new_time'],
            ]);
        } elseif ($type === 'grooming') {
            $booking->update([
                'booking_date' => $data['new_date'],
                'booking_time' => $data['new_time'],
            ]);
        } else {
            $booking->update([
                'visit_date' => $data['new_date'],
                'visit_time' => $data['new_time'],
            ]);
        }

        AppNotification::notifyAdmins(
            'Perubahan Jadwal ' . $label . ': ' . $booking->booking_code,
            Auth::user()->name . ' mengubah jadwal ke ' . $data['new_date'] . ' ' . $data['new_time'] . ' WIB.',
            'booking',
            '/admin/dashboard'
        );
        ActivityLog::record('Ubah Jadwal Booking', Auth::user()->name . ' menjadwalkan ulang ' . $booking->booking_code . ' ke ' . $data['new_date'] . ' ' . $data['new_time']);

        return back()->with('success', 'Jadwal ' . $booking->booking_code . ' berhasil diperbarui.');
    }

    private function resolveBooking(string $type, int $id, bool $allowStaff = false): array
    {
        $map = [
            'appointment' => [Appointment::class, 'Janji Temu Klinik'],
            'grooming' => [GroomingBooking::class, 'Grooming'],
            'hotel' => [PetHotel::class, 'Pet Hotel'],
            'homecare' => [Homecare::class, 'Homecare'],
        ];

        abort_unless(isset($map[$type]), 404);
        [$modelClass, $label] = $map[$type];

        $booking = $modelClass::with(['user', 'pet'])->findOrFail($id);
        $isStaff = $allowStaff && in_array(Auth::user()->role, ['admin', 'super_admin', 'doctor'], true);
        if ($booking->user_id !== Auth::id() && ! $isStaff) {
            abort(403, 'Akses ditolak.');
        }

        return [$booking, $label];
    }

    private function findUserTimeConflict(int $userId, string $date, string $time, ?string $ignoreType = null, ?int $ignoreId = null): ?string
    {
        $apt = Appointment::where('user_id', $userId)
            ->when($ignoreType === 'appointment' && $ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->whereDate('appointment_date', $date)
            ->where('appointment_time', $time)
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->lockForUpdate()
            ->first();
        if ($apt) {
            return 'Anda sudah memiliki jadwal Janji Temu Klinik (' . $apt->booking_code . ') pada tanggal ' . Carbon::parse($date)->format('d M Y') . ' jam ' . $time . ' WIB. Silakan pilih tanggal atau jam lain.';
        }

        $grm = GroomingBooking::where('user_id', $userId)
            ->when($ignoreType === 'grooming' && $ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->whereDate('booking_date', $date)
            ->where('booking_time', $time)
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->lockForUpdate()
            ->first();
        if ($grm) {
            return 'Anda sudah memiliki jadwal Grooming (' . $grm->booking_code . ') pada tanggal ' . Carbon::parse($date)->format('d M Y') . ' jam ' . $time . ' WIB. Silakan pilih tanggal atau jam lain.';
        }

        $hmc = Homecare::where('user_id', $userId)
            ->when($ignoreType === 'homecare' && $ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->whereDate('visit_date', $date)
            ->where('visit_time', $time)
            ->whereIn('status', ['pending', 'confirmed', 'on_the_way'])
            ->lockForUpdate()
            ->first();
        if ($hmc) {
            return 'Anda sudah memiliki jadwal Homecare (' . $hmc->booking_code . ') pada tanggal ' . Carbon::parse($date)->format('d M Y') . ' jam ' . $time . ' WIB. Silakan pilih tanggal atau jam lain.';
        }

        return null;
    }

    private function authorizeOwner(int $ownerId): void
    {
        if ($ownerId !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }
    }
}
