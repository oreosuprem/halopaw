<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\Appointment;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\ChatMessage;
use App\Models\ClinicService;
use App\Models\ClinicSetting;
use App\Models\Consultation;
use App\Models\DoctorProfile;
use App\Models\GroomingBooking;
use App\Models\Homecare;
use App\Models\MedicalRecord;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Pet;
use App\Models\PetHotel;
use App\Models\PetHotelUpdate;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Users
        $superAdmin = User::create([
            'name' => 'Aero Dhimas Syarif',
            'email' => 'owner@halopaw.com',
            'password' => $password,
            'role' => 'super_admin',
            'phone' => '08111000222',
            'city' => 'Jakarta Selatan',
            'address' => 'Jl. Kemang Raya No. 88, Jakarta Selatan',
        ]);

        $admin = User::create([
            'name' => 'Miku Martineau',
            'email' => 'admin@halopaw.com',
            'password' => $password,
            'role' => 'admin',
            'phone' => '08122000333',
            'city' => 'Jakarta Selatan',
            'address' => 'Klinik Halopaw Pusat, Jl. Kemang Raya No. 88',
        ]);

        $drSarah = User::create([
            'name' => 'drh. Arthur Morgan',
            'email' => 'dr.arthur@halopaw.com',
            'password' => $password,
            'role' => 'doctor',
            'phone' => '08133000444',
            'avatar' => 'images/doctors/dr-arthur.jpg',
            'city' => 'Jakarta Selatan',
            'address' => 'Jl. Bangka Raya No. 12, Jakarta Selatan',
        ]);

        $drAndi = User::create([
            'name' => 'drh. Jason Duval',
            'email' => 'dr.jason@halopaw.com',
            'password' => $password,
            'role' => 'doctor',
            'phone' => '08133000555',
            'avatar' => 'images/doctors/dr-jason.jpg',
            'city' => 'Jakarta Selatan',
            'address' => 'Jl. Cipete Raya No. 45, Jakarta Selatan',
        ]);

        $drNadia = User::create([
            'name' => 'drh. Hosea Matthews',
            'email' => 'dr.hosea@halopaw.com',
            'password' => $password,
            'role' => 'doctor',
            'phone' => '08133000666',
            'avatar' => 'images/doctors/dr-hosea.jpg',
            'city' => 'Tangerang Selatan',
            'address' => 'Jl. Bintaro Utama Sektor 9, Tangerang Selatan',
        ]);

        $customer = User::create([
            'name' => 'Olivia Rodrigo',
            'email' => 'olivia@gmail.com',
            'password' => $password,
            'role' => 'customer',
            'phone' => '08155000777',
            'city' => 'Jakarta Selatan',
            'address' => 'Jl. Melawai V No. 18, Kebayoran Baru, Jakarta Selatan',
        ]);

        $customer2 = User::create([
            'name' => 'Mckenna Grace',
            'email' => 'mckenna@gmail.com',
            'password' => $password,
            'role' => 'customer',
            'phone' => '08166000888',
            'city' => 'Depok',
            'address' => 'Jl. Margonda Raya No. 210, Depok',
        ]);

        $customer3 = User::create([
            'name' => 'Emily Rudd',
            'email' => 'emily@gmail.com',
            'password' => $password,
            'role' => 'customer',
            'phone' => '08177000999',
            'city' => 'Jakarta Selatan',
            'address' => 'Jl. Senopati No. 45, Jakarta Selatan',
        ]);

        $customer4 = User::create([
            'name' => 'Madelyn Cline',
            'email' => 'madelyn@gmail.com',
            'password' => $password,
            'role' => 'customer',
            'phone' => '08188000111',
            'city' => 'Tangerang Selatan',
            'address' => 'Jl. BSD Boulevard No. 12, Tangerang Selatan',
        ]);

        // 2. Doctor Profiles
        DoctorProfile::create([
            'user_id' => $drSarah->id,
            'specialization' => 'Penyakit Dalam & Vaksinasi Hewan Kecil',
            'sip_number' => 'SIP-DRH/2024/0192-JKT',
            'experience_years' => 7,
            'education' => 'Fakultas Kedokteran Hewan IPB',
            'bio' => 'Berpengalaman menangani kasus penyakit dalam kucing dan anjing, program vaksinasi, serta perawatan preventif.',
            'schedule_days' => 'Senin - Sabtu',
            'schedule_hours' => '09:00 - 17:00',
            'consultation_fee' => 50000,
            'is_available' => true,
        ]);

        DoctorProfile::create([
            'user_id' => $drAndi->id,
            'specialization' => 'Bedah, Sterilisasi & Kesehatan Gigi (Scaling)',
            'sip_number' => 'SIP-DRH/2023/0451-JKT',
            'experience_years' => 9,
            'education' => 'Fakultas Kedokteran Hewan UGM',
            'bio' => 'Spesialis bedah jaringan lunak, prosedur steril aman, serta perawatan gigi dan scaling ultrasonik.',
            'schedule_days' => 'Selasa - Minggu',
            'schedule_hours' => '10:00 - 18:00',
            'consultation_fee' => 60000,
            'is_available' => true,
        ]);

        DoctorProfile::create([
            'user_id' => $drNadia->id,
            'specialization' => 'Dermatologi, Nutrisi & Homecare',
            'sip_number' => 'SIP-DRH/2025/0088-JKT',
            'experience_years' => 5,
            'education' => 'Fakultas Kedokteran Hewan Universitas Airlangga',
            'bio' => 'Menangani masalah kulit, alergi pakan, serta layanan pemeriksaan langsung ke rumah (homecare).',
            'schedule_days' => 'Senin - Jumat',
            'schedule_hours' => '08:30 - 16:30',
            'consultation_fee' => 45000,
            'is_available' => true,
        ]);

        // 3. Pets
        $milo = Pet::create([
            'user_id' => $customer->id,
            'name' => 'Milo',
            'species' => 'Kucing',
            'breed' => 'Scottish Fold',
            'gender' => 'Jantan',
            'age_years' => 2,
            'age_months' => 4,
            'weight_kg' => 4.2,
            'color' => 'Abu-abu Putih',
            'allergy_notes' => 'Sensitif terhadap pakan berbahan dasar jagung berlebih.',
            'is_sterilized' => true,
            'photo' => 'images/pet-cat.jpg',
        ]);

        $luna = Pet::create([
            'user_id' => $customer->id,
            'name' => 'Luna',
            'species' => 'Anjing',
            'breed' => 'Toy Poodle',
            'gender' => 'Betina',
            'age_years' => 1,
            'age_months' => 6,
            'weight_kg' => 3.8,
            'color' => 'Cokelat Aprikot',
            'allergy_notes' => 'Tidak ada alergi tercatat.',
            'is_sterilized' => false,
            'photo' => 'images/pet-dog.jpg',
        ]);

        $coco = Pet::create([
            'user_id' => $customer2->id,
            'name' => 'Coco',
            'species' => 'Kucing',
            'breed' => 'Persia Medium',
            'gender' => 'Betina',
            'age_years' => 3,
            'age_months' => 0,
            'weight_kg' => 3.6,
            'color' => 'Putih',
            'allergy_notes' => null,
            'is_sterilized' => true,
            'photo' => 'images/pet-cat.jpg',
        ]);

        $bella = Pet::create([
            'user_id' => $customer3->id,
            'name' => 'Bella',
            'species' => 'Anjing',
            'breed' => 'Pomeranian',
            'gender' => 'Betina',
            'age_years' => 2,
            'age_months' => 1,
            'weight_kg' => 3.2,
            'color' => 'Krem',
            'allergy_notes' => 'Tidak ada alergi tercatat.',
            'is_sterilized' => false,
            'photo' => 'images/pet-dog.jpg',
        ]);

        $oreo = Pet::create([
            'user_id' => $customer3->id,
            'name' => 'Oreo',
            'species' => 'Kucing',
            'breed' => 'British Shorthair',
            'gender' => 'Jantan',
            'age_years' => 1,
            'age_months' => 8,
            'weight_kg' => 4.0,
            'color' => 'Hitam Putih',
            'allergy_notes' => null,
            'is_sterilized' => true,
            'photo' => 'images/pet-cat.jpg',
        ]);

        $mochi = Pet::create([
            'user_id' => $customer4->id,
            'name' => 'Mochi',
            'species' => 'Kelinci',
            'breed' => 'Holland Lop',
            'gender' => 'Betina',
            'age_years' => 1,
            'age_months' => 2,
            'weight_kg' => 1.6,
            'color' => 'Putih Cokelat',
            'allergy_notes' => null,
            'is_sterilized' => false,
            'photo' => 'images/pet-rabbit.jpg',
        ]);

        $simba = Pet::create([
            'user_id' => $customer4->id,
            'name' => 'Simba',
            'species' => 'Kucing',
            'breed' => 'Maine Coon',
            'gender' => 'Jantan',
            'age_years' => 3,
            'age_months' => 5,
            'weight_kg' => 6.4,
            'color' => 'Oranye Tabby',
            'allergy_notes' => null,
            'is_sterilized' => true,
            'photo' => 'images/pet-cat.jpg',
        ]);

        // 4. Clinic Services
        $services = [
            ['name' => 'Pemeriksaan Kesehatan Umum', 'slug' => 'pemeriksaan-kesehatan-umum', 'category' => 'pemeriksaan', 'description' => 'Pemeriksaan fisik menyeluruh, suhu tubuh, detak jantung, dan konsultasi langsung dengan dokter hewan.', 'price' => 100000, 'duration_minutes' => 30, 'icon' => 'bi-clipboard2-pulse'],
            ['name' => 'Vaksinasi Kucing Tahunan (F3/F4)', 'slug' => 'vaksinasi-kucing-f3-f4', 'category' => 'vaksinasi', 'description' => 'Vaksinasi inti untuk melindungi kucing dari Panleukopenia, Calicivirus, dan Rhinotracheitis.', 'price' => 185000, 'duration_minutes' => 30, 'icon' => 'bi-shield-plus'],
            ['name' => 'Vaksinasi Anjing & Rabies', 'slug' => 'vaksinasi-anjing-rabies', 'category' => 'vaksinasi', 'description' => 'Vaksinasi lengkap anjing termasuk perlindungan rabies dengan sertifikat vaksin resmi.', 'price' => 220000, 'duration_minutes' => 30, 'icon' => 'bi-shield-check'],
            ['name' => 'Sterilisasi Kucing Jantan / Betina', 'slug' => 'sterilisasi-kucing', 'category' => 'steril', 'description' => 'Prosedur steril dengan anestesi aman, monitoring pascaoperasi, dan obat pemulihan.', 'price' => 450000, 'duration_minutes' => 90, 'icon' => 'bi-heart-pulse'],
            ['name' => 'Scaling Gigi Ultrasonik', 'slug' => 'scaling-gigi-ultrasonik', 'category' => 'scaling', 'description' => 'Pembersihan karang gigi menyeluruh untuk mencegah radang gusi dan bau mulut pada hewan.', 'price' => 350000, 'duration_minutes' => 60, 'icon' => 'bi-stars'],
            ['name' => 'Basic Bath & Blow Grooming', 'slug' => 'basic-bath-grooming', 'category' => 'grooming', 'description' => 'Mandi air hangat dengan sampo lembut, pembersihan telinga, potong kuku, dan pengeringan.', 'price' => 85000, 'duration_minutes' => 60, 'icon' => 'bi-droplet'],
            ['name' => 'Full Grooming & Styling', 'slug' => 'full-grooming-styling', 'category' => 'grooming', 'description' => 'Paket mandi lengkap ditambah cukur rapi, perapihan bulu area sensitif, dan parfum aman hewan.', 'price' => 145000, 'duration_minutes' => 90, 'icon' => 'bi-scissors'],
            ['name' => 'Grooming Medis Anti Kutu & Jamur', 'slug' => 'grooming-anti-kutu-jamur', 'category' => 'grooming', 'description' => 'Perawatan mandi menggunakan sampo medis khusus untuk mengatasi kutu dan jamur kulit.', 'price' => 165000, 'duration_minutes' => 75, 'icon' => 'bi-stars'],
            ['name' => 'Homecare Pemeriksaan Dokter', 'slug' => 'homecare-pemeriksaan-dokter', 'category' => 'homecare', 'description' => 'Dokter hewan datang langsung ke rumah Anda untuk pemeriksaan, injeksi vitamin, atau vaksin.', 'price' => 175000, 'duration_minutes' => 45, 'icon' => 'bi-house-heart'],
            ['name' => 'Homecare Grooming di Rumah', 'slug' => 'homecare-grooming', 'category' => 'homecare', 'description' => 'Layanan grooming higienis di rumah agar hewan tidak stres selama perjalanan.', 'price' => 160000, 'duration_minutes' => 75, 'icon' => 'bi-house-check'],
            ['name' => 'Pet Hotel Kamar Standard', 'slug' => 'pet-hotel-standard', 'category' => 'pet_hotel', 'description' => 'Kandang individual nyaman, ventilasi baik, jadwal makan teratur, dan laporan harian.', 'price' => 75000, 'duration_minutes' => 1440, 'icon' => 'bi-house'],
            ['name' => 'Pet Hotel Kamar Deluxe AC', 'slug' => 'pet-hotel-deluxe', 'category' => 'pet_hotel', 'description' => 'Ruang ber-AC, sesi bermain harian, alas tidur empuk, dan update foto/video setiap hari.', 'price' => 125000, 'duration_minutes' => 1440, 'icon' => 'bi-building-check'],
            ['name' => 'Pet Hotel VIP Suite + CCTV', 'slug' => 'pet-hotel-vip', 'category' => 'pet_hotel', 'description' => 'Ruang privat luas ber-AC, akses pantau CCTV 24 jam, dan pendampingan ekstra.', 'price' => 200000, 'duration_minutes' => 1440, 'icon' => 'bi-award'],
        ];

        foreach ($services as $svc) {
            ClinicService::create($svc);
        }

        // 5. Medical Records
        MedicalRecord::create([
            'pet_id' => $milo->id,
            'doctor_id' => $drSarah->id,
            'record_type' => 'Vaksinasi',
            'title' => 'Vaksinasi Tahunan Kucing (F4)',
            'diagnosis' => 'Kondisi sehat, berat badan ideal, suhu 38.4°C.',
            'treatment' => 'Injeksi vaksin Felocell 4 subkutan.',
            'prescription' => 'Vitamin daya tahan tubuh 1x sehari selama 5 hari.',
            'vaccine_name' => 'Felocell 4',
            'visit_date' => now()->subMonths(2)->toDateString(),
            'next_visit_date' => now()->addMonths(10)->toDateString(),
            'notes' => 'Jaga asupan air minum dan hindari mandi selama 7 hari pascavaksin.',
        ]);

        MedicalRecord::create([
            'pet_id' => $luna->id,
            'doctor_id' => $drAndi->id,
            'record_type' => 'Scaling',
            'title' => 'Scaling Gigi & Cek Gusi',
            'diagnosis' => 'Plak ringan pada gigi geraham kanan dan kiri.',
            'treatment' => 'Scaling ultrasonik dan pemolesan gigi.',
            'prescription' => 'Gel antiseptik mulut oles 2x sehari.',
            'visit_date' => now()->subWeeks(3)->toDateString(),
            'next_visit_date' => now()->addMonths(6)->toDateString(),
            'notes' => 'Disarankan menyikat gigi minimal 2 kali seminggu dengan pasta gigi khusus anjing.',
        ]);

        // 6. Bookings (Appointment, Grooming, Pet Hotel, Homecare)
        Appointment::create([
            'booking_code' => 'APT-20261125-01',
            'user_id' => $customer->id,
            'pet_id' => $luna->id,
            'doctor_id' => $drSarah->id,
            'service_type' => 'Vaksinasi',
            'appointment_date' => now()->addDays(2)->toDateString(),
            'appointment_time' => '10:00',
            'complaint' => 'Jadwal vaksinasi ulangan tahunan dan cek kondisi telinga.',
            'total_fee' => 220000,
            'status' => 'confirmed',
        ]);

        GroomingBooking::create([
            'booking_code' => 'GRM-20261125-01',
            'user_id' => $customer->id,
            'pet_id' => $milo->id,
            'package_name' => 'Full Grooming & Styling',
            'booking_date' => now()->addDays(3)->toDateString(),
            'booking_time' => '13:30',
            'notes' => 'Mohon dirapikan bulu sekitar area kaki.',
            'total_fee' => 145000,
            'status' => 'pending',
        ]);

        $hotel1 = PetHotel::create([
            'booking_code' => 'HTL-20261125-01',
            'user_id' => $customer->id,
            'pet_id' => $milo->id,
            'room_type' => 'Deluxe AC',
            'check_in_date' => now()->addDays(5)->toDateString(),
            'check_out_date' => now()->addDays(8)->toDateString(),
            'nights' => 3,
            'price_per_night' => 125000,
            'total_fee' => 375000,
            'feeding_instructions' => 'Pagi 40g dry food, malam 1 sachet wet food.',
            'special_requests' => 'Kirim foto sore hari lewat chat/notifikasi.',
            'status' => 'confirmed',
        ]);

        PetHotelUpdate::create([
            'pet_hotel_id' => $hotel1->id,
            'staff_id' => $admin->id,
            'mood' => 'Aktif & Ceria',
            'appetite' => 'Lahap',
            'notes' => 'Kamar Deluxe AC sudah disiapkan dengan alas tidur bersih dan mainan favorit Milo.',
        ]);

        Homecare::create([
            'booking_code' => 'HMC-20261125-01',
            'user_id' => $customer->id,
            'pet_id' => $luna->id,
            'doctor_id' => $drNadia->id,
            'service_name' => 'Homecare Pemeriksaan Dokter',
            'visit_date' => now()->addDays(4)->toDateString(),
            'visit_time' => '15:00',
            'address' => $customer->address,
            'phone' => $customer->phone,
            'notes' => 'Luna agak lemas sejak kemarin sore.',
            'total_fee' => 175000,
            'status' => 'pending',
        ]);

        // Skenario lengkap untuk Mckenna Grace (customer2)
        Appointment::create([
            'booking_code' => 'APT-20261125-02',
            'user_id' => $customer2->id,
            'pet_id' => $coco->id,
            'doctor_id' => $drAndi->id,
            'service_type' => 'Scaling',
            'appointment_date' => now()->addDays(6)->toDateString(),
            'appointment_time' => '11:00',
            'complaint' => 'Pembersihan karang gigi rutin untuk Coco.',
            'total_fee' => 350000,
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'paid_amount' => 350000,
            'payment_channel' => 'QRIS',
            'payment_method' => 'QRIS',
        ]);

        GroomingBooking::create([
            'booking_code' => 'GRM-20261125-02',
            'user_id' => $customer2->id,
            'pet_id' => $coco->id,
            'package_name' => 'Mandi Jamur & Kutu Medicated',
            'booking_date' => now()->addDays(7)->toDateString(),
            'booking_time' => '10:00',
            'notes' => 'Gunakan sampo khusus kulit sensitif.',
            'total_fee' => 165000,
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'paid_amount' => 165000,
            'payment_channel' => 'BCA VA',
            'payment_method' => 'BCA VA',
        ]);

        PetHotel::create([
            'booking_code' => 'HTL-20261125-02',
            'user_id' => $customer2->id,
            'pet_id' => $coco->id,
            'room_type' => 'Standard',
            'check_in_date' => now()->addDays(8)->toDateString(),
            'check_out_date' => now()->addDays(10)->toDateString(),
            'nights' => 2,
            'price_per_night' => 75000,
            'total_fee' => 150000,
            'feeding_instructions' => 'Dry food pagi dan sore.',
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'paid_amount' => 150000,
            'payment_channel' => 'QRIS',
            'payment_method' => 'QRIS',
        ]);

        Homecare::create([
            'booking_code' => 'HMC-20261125-02',
            'user_id' => $customer2->id,
            'pet_id' => $coco->id,
            'doctor_id' => $drNadia->id,
            'service_name' => 'Homecare Vaksinasi di Rumah',
            'visit_date' => now()->addDays(9)->toDateString(),
            'visit_time' => '13:30',
            'address' => $customer2->address,
            'phone' => $customer2->phone,
            'notes' => 'Vaksin ulangan Coco di rumah.',
            'total_fee' => 275000,
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'paid_amount' => 275000,
            'payment_channel' => 'Mandiri VA',
            'payment_method' => 'Mandiri VA',
        ]);

        // Skenario lengkap untuk Emily Rudd (customer3)
        Appointment::create([
            'booking_code' => 'APT-20261125-03',
            'user_id' => $customer3->id,
            'pet_id' => $bella->id,
            'doctor_id' => $drSarah->id,
            'service_type' => 'Pemeriksaan Umum',
            'appointment_date' => now()->addDays(10)->toDateString(),
            'appointment_time' => '09:00',
            'complaint' => 'Cek kesehatan rutin dan nafsu makan Bella.',
            'total_fee' => 100000,
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'paid_amount' => 100000,
            'payment_channel' => 'QRIS',
            'payment_method' => 'QRIS',
        ]);

        GroomingBooking::create([
            'booking_code' => 'GRM-20261125-03',
            'user_id' => $customer3->id,
            'pet_id' => $oreo->id,
            'package_name' => 'Basic Grooming Kucing / Anjing',
            'booking_date' => now()->addDays(11)->toDateString(),
            'booking_time' => '14:00',
            'notes' => 'Rapikan kuku dan bersihkan telinga Oreo.',
            'total_fee' => 85000,
            'status' => 'pending',
        ]);

        PetHotel::create([
            'booking_code' => 'HTL-20261125-03',
            'user_id' => $customer3->id,
            'pet_id' => $bella->id,
            'room_type' => 'Deluxe AC',
            'check_in_date' => now()->addDays(11)->toDateString(),
            'check_out_date' => now()->addDays(13)->toDateString(),
            'nights' => 2,
            'price_per_night' => 125000,
            'total_fee' => 250000,
            'feeding_instructions' => 'Makan 2x sehari sesuai takaran.',
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'paid_amount' => 250000,
            'payment_channel' => 'BCA VA',
            'payment_method' => 'BCA VA',
        ]);

        Homecare::create([
            'booking_code' => 'HMC-20261125-03',
            'user_id' => $customer3->id,
            'pet_id' => $oreo->id,
            'doctor_id' => $drSarah->id,
            'service_name' => 'Homecare Pemeriksaan Dokter',
            'visit_date' => now()->addDays(12)->toDateString(),
            'visit_time' => '16:00',
            'address' => $customer3->address,
            'phone' => $customer3->phone,
            'notes' => 'Cek kondisi bulu dan kulit Oreo.',
            'total_fee' => 175000,
            'status' => 'pending',
        ]);

        // Skenario lengkap untuk Madelyn Cline (customer4)
        Appointment::create([
            'booking_code' => 'APT-20261125-04',
            'user_id' => $customer4->id,
            'pet_id' => $simba->id,
            'doctor_id' => $drAndi->id,
            'service_type' => 'Steril',
            'appointment_date' => now()->addDays(12)->toDateString(),
            'appointment_time' => '13:00',
            'complaint' => 'Penjadwalan sterilisasi Simba.',
            'total_fee' => 550000,
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'paid_amount' => 550000,
            'payment_channel' => 'Mandiri VA',
            'payment_method' => 'Mandiri VA',
        ]);

        GroomingBooking::create([
            'booking_code' => 'GRM-20261125-04',
            'user_id' => $customer4->id,
            'pet_id' => $simba->id,
            'package_name' => 'Full Grooming & Styling',
            'booking_date' => now()->addDays(13)->toDateString(),
            'booking_time' => '11:00',
            'notes' => 'Lion cut ringan untuk Simba.',
            'total_fee' => 145000,
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'paid_amount' => 145000,
            'payment_channel' => 'QRIS',
            'payment_method' => 'QRIS',
        ]);

        PetHotel::create([
            'booking_code' => 'HTL-20261125-04',
            'user_id' => $customer4->id,
            'pet_id' => $mochi->id,
            'room_type' => 'VIP Suite',
            'check_in_date' => now()->addDays(14)->toDateString(),
            'check_out_date' => now()->addDays(16)->toDateString(),
            'nights' => 2,
            'price_per_night' => 200000,
            'total_fee' => 400000,
            'feeding_instructions' => 'Hay segar dan pelet kelinci pagi/sore.',
            'status' => 'confirmed',
            'payment_status' => 'paid',
            'paid_amount' => 400000,
            'payment_channel' => 'QRIS',
            'payment_method' => 'QRIS',
        ]);

        Homecare::create([
            'booking_code' => 'HMC-20261125-04',
            'user_id' => $customer4->id,
            'pet_id' => $mochi->id,
            'doctor_id' => $drNadia->id,
            'service_name' => 'Homecare Pemeriksaan Dokter',
            'visit_date' => now()->addDays(15)->toDateString(),
            'visit_time' => '10:30',
            'address' => $customer4->address,
            'phone' => $customer4->phone,
            'notes' => 'Cek gigi dan kuku Mochi.',
            'total_fee' => 175000,
            'status' => 'pending',
        ]);

        // 7. Consultation & Chat
        $consult = Consultation::create([
            'consultation_code' => 'CON-20261125-01',
            'user_id' => $customer->id,
            'pet_id' => $milo->id,
            'doctor_id' => $drSarah->id,
            'topic' => 'Milo sering menggaruk telinga kanan',
            'status' => 'active',
            'fee' => 50000,
            'payment_status' => 'paid',
            'paid_amount' => 50000,
        ]);

        ChatMessage::create([
            'consultation_id' => $consult->id,
            'sender_id' => $customer->id,
            'message' => 'Halo Dok, sejak dua hari lalu Milo sering menggaruk telinga kanannya dan terlihat ada kotoran gelap. Apakah perlu obat tetes?',
            'is_read' => true,
        ]);

        ChatMessage::create([
            'consultation_id' => $consult->id,
            'sender_id' => $drSarah->id,
            'message' => 'Halo Kak Olivia. Kotoran telinga berwarna gelap pada kucing sering mengarah ke ear mites atau infeksi jamur ringan. Bisa kirimkan foto bagian dalam telinga Milo agar saya periksa lebih jelas?',
            'is_read' => false,
        ]);

        // 8. Categories & Products
        $catFood = Category::create(['name' => 'Makanan Hewan', 'slug' => 'makanan-hewan', 'icon' => 'bi-cup-hot', 'description' => 'Dry food dan wet food bernutrisi lengkap']);
        $catSnack = Category::create(['name' => 'Snack & Treats', 'slug' => 'snack-treats', 'icon' => 'bi-cookie', 'description' => 'Camilan sehat dan creamy treats']);
        $catMed = Category::create(['name' => 'Obat & Vitamin', 'slug' => 'obat-vitamin', 'icon' => 'bi-capsule', 'description' => 'Suplemen imun, obat cacing, dan vitamin bulu']);
        $catGear = Category::create(['name' => 'Perlengkapan Hewan', 'slug' => 'perlengkapan-hewan', 'icon' => 'bi-bag-heart', 'description' => 'Litter box, mainan, harness, dan tempat makan']);

        $p1 = Product::create([
            'category_id' => $catFood->id,
            'name' => 'Royal Canin Hair & Skin Care 2kg',
            'slug' => 'royal-canin-hair-skin-2kg',
            'sku' => 'HP-FD-001',
            'description' => 'Formula nutrisi seimbang untuk menjaga kesehatan kulit dan kilau bulu kucing dewasa.',
            'price' => 385000,
            'stock' => 24,
            'weight_grams' => 2000,
            'target_species' => 'Kucing',
            'image' => 'images/products/royal-canin.jpg',
            'is_featured' => true,
        ]);

        $p2 = Product::create([
            'category_id' => $catFood->id,
            'name' => 'Pro Plan Small & Mini Adult Dog 2.5kg',
            'slug' => 'pro-plan-small-dog-2-5kg',
            'sku' => 'HP-FD-002',
            'description' => 'Nutrisi harian berprotein tinggi khusus anjing ras kecil untuk menjaga energi dan pencernaan.',
            'price' => 310000,
            'stock' => 15,
            'weight_grams' => 2500,
            'target_species' => 'Anjing',
            'image' => 'images/products/pro-plan.jpg',
            'is_featured' => true,
        ]);

        $p3 = Product::create([
            'category_id' => $catSnack->id,
            'name' => 'Ciao Churu Tuna & Salmon 4x14g',
            'slug' => 'ciao-churu-tuna-salmon',
            'sku' => 'HP-SN-001',
            'description' => 'Snack cair tinggi kadar air yang disukai kucing, bebas pengawet buatan.',
            'price' => 28000,
            'stock' => 60,
            'weight_grams' => 100,
            'target_species' => 'Kucing',
            'image' => 'images/products/ciao-churu.jpg',
            'is_featured' => true,
        ]);

        $p4 = Product::create([
            'category_id' => $catSnack->id,
            'name' => 'Dental Chew Sticks Anjing Mint 40g',
            'slug' => 'dental-chew-sticks-mint',
            'sku' => 'HP-SN-002',
            'description' => 'Camilan kunyah untuk membantu mengurangi karang gigi dan menyegarkan napas anjing.',
            'price' => 25000,
            'stock' => 35,
            'weight_grams' => 40,
            'target_species' => 'Anjing',
            'image' => 'images/products/dental-chew.jpg',
            'is_featured' => false,
        ]);

        $p5 = Product::create([
            'category_id' => $catMed->id,
            'name' => 'Advanced Nutricoat (Omega 3+6) Syrup for Pets',
            'slug' => 'advanced-nutricoat-omega-3-6-syrup',
            'sku' => 'HP-MD-001',
            'description' => 'Suplemen sirup asam lemak esensial Omega 3 & 6 untuk mengurangi kerontokan dan menjaga kilau bulu.',
            'price' => 135000,
            'stock' => 40,
            'weight_grams' => 200,
            'target_species' => 'Kucing & Anjing',
            'dosage_info' => '1-2 sendok teh per hari dicampur pakan',
            'requires_prescription' => false,
            'expired_at' => now()->addMonths(18)->toDateString(),
            'image' => 'images/products/nutricoat.jpg',
            'is_featured' => true,
        ]);

        $p6 = Product::create([
            'category_id' => $catMed->id,
            'name' => 'Obat Anti Worm Plus (10 Tablet)',
            'slug' => 'obat-anti-worm-plus',
            'sku' => 'HP-MD-002',
            'description' => 'Tablet spektrum luas (1 strip isi 10 tablet) untuk membasmi cacing gelang dan cacing pita pada kucing dan anjing sesuai dosis berat badan.',
            'price' => 85000,
            'stock' => 50,
            'weight_grams' => 50,
            'target_species' => 'Kucing & Anjing',
            'dosage_info' => '1 tablet per 10 kg berat badan, diulang tiap 3 bulan',
            'requires_prescription' => false,
            'expired_at' => now()->addMonths(18)->toDateString(),
            'image' => 'images/products/obat-cacing.jpg',
            'is_featured' => false,
        ]);

        $p7 = Product::create([
            'category_id' => $catGear->id,
            'name' => 'Pasir Kucing Bentonite Lavender 10L',
            'slug' => 'pasir-kucing-bentonite-10l',
            'sku' => 'HP-GR-001',
            'description' => 'Pasir gumpal cepat, rendah debu, dan menyerap bau tidak sedap secara efektif.',
            'price' => 52000,
            'stock' => 30,
            'weight_grams' => 8000,
            'target_species' => 'Kucing',
            'image' => 'images/products/pasir-kucing.jpg',
            'is_featured' => false,
        ]);

        $p8 = Product::create([
            'category_id' => $catGear->id,
            'name' => 'Mangkuk Keramik Anti-Slip Dual Bowl',
            'slug' => 'mangkuk-keramik-dual-bowl',
            'sku' => 'HP-GR-002',
            'description' => 'Tempat makan dan minum higienis dengan dudukan anti-geser yang mudah dibersihkan.',
            'price' => 65000,
            'stock' => 18,
            'weight_grams' => 900,
            'target_species' => 'Kucing & Anjing',
            'image' => 'images/products/dual-bowl.jpg',
            'is_featured' => false,
        ]);

        // 9. Cart & Order
        CartItem::create([
            'user_id' => $customer->id,
            'product_id' => $p3->id,
            'quantity' => 2,
        ]);

        $order = Order::create([
            'order_number' => 'ORD-20261124-001',
            'user_id' => $customer->id,
            'subtotal' => 520000,
            'shipping_fee' => 15000,
            'discount_amount' => 0,
            'total_amount' => 535000,
            'shipping_name' => $customer->name,
            'shipping_phone' => $customer->phone,
            'shipping_address' => $customer->address,
            'shipping_city' => $customer->city,
            'courier' => 'JNE',
            'tracking_number' => 'JNE-20261124-0001',
            'payment_method' => 'QRIS',
            'payment_channel' => 'QRIS',
            'payment_status' => 'paid',
            'paid_amount' => 535000,
            'status' => 'completed',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $p1->id,
            'product_name' => $p1->name,
            'price' => $p1->price,
            'quantity' => 1,
            'subtotal' => $p1->price,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $p5->id,
            'product_name' => $p5->name,
            'price' => $p5->price,
            'quantity' => 1,
            'subtotal' => $p5->price,
        ]);

        // Pesanan Pet Shop untuk Mckenna Grace (customer2)
        $order2 = Order::create([
            'order_number' => 'ORD-20261125-002',
            'user_id' => $customer2->id,
            'subtotal' => 117000,
            'shipping_fee' => 15000,
            'discount_amount' => 0,
            'total_amount' => 132000,
            'shipping_name' => $customer2->name,
            'shipping_phone' => $customer2->phone,
            'shipping_address' => $customer2->address,
            'shipping_city' => $customer2->city,
            'courier' => 'J&T',
            'tracking_number' => 'JNT-20261125-0002',
            'payment_method' => 'QRIS',
            'payment_channel' => 'QRIS',
            'payment_status' => 'paid',
            'paid_amount' => 132000,
            'status' => 'shipped',
        ]);
        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => $p7->id,
            'product_name' => $p7->name,
            'price' => $p7->price,
            'quantity' => 1,
            'subtotal' => $p7->price,
        ]);
        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => $p8->id,
            'product_name' => $p8->name,
            'price' => $p8->price,
            'quantity' => 1,
            'subtotal' => $p8->price,
        ]);

        // Pesanan Pet Shop untuk Emily Rudd (customer3)
        $order3 = Order::create([
            'order_number' => 'ORD-20261125-003',
            'user_id' => $customer3->id,
            'subtotal' => 220000,
            'shipping_fee' => 15000,
            'discount_amount' => 0,
            'total_amount' => 235000,
            'shipping_name' => $customer3->name,
            'shipping_phone' => $customer3->phone,
            'shipping_address' => $customer3->address,
            'shipping_city' => $customer3->city,
            'payment_method' => 'BCA VA',
            'payment_channel' => 'BCA VA',
            'payment_status' => 'paid',
            'paid_amount' => 235000,
            'status' => 'processing',
        ]);
        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $p5->id,
            'product_name' => $p5->name,
            'price' => $p5->price,
            'quantity' => 1,
            'subtotal' => $p5->price,
        ]);
        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $p6->id,
            'product_name' => $p6->name,
            'price' => $p6->price,
            'quantity' => 1,
            'subtotal' => $p6->price,
        ]);

        // Pesanan Pet Shop untuk Madelyn Cline (customer4)
        $order4 = Order::create([
            'order_number' => 'ORD-20261125-004',
            'user_id' => $customer4->id,
            'subtotal' => 117000,
            'shipping_fee' => 15000,
            'discount_amount' => 0,
            'total_amount' => 132000,
            'shipping_name' => $customer4->name,
            'shipping_phone' => $customer4->phone,
            'shipping_address' => $customer4->address,
            'shipping_city' => $customer4->city,
            'payment_method' => 'Mandiri VA',
            'payment_channel' => 'Mandiri VA',
            'payment_status' => 'unpaid',
            'payment_due_at' => now()->addHours(24),
            'status' => 'pending',
        ]);
        OrderItem::create([
            'order_id' => $order4->id,
            'product_id' => $p7->id,
            'product_name' => $p7->name,
            'price' => $p7->price,
            'quantity' => 1,
            'subtotal' => $p7->price,
        ]);
        OrderItem::create([
            'order_id' => $order4->id,
            'product_id' => $p8->id,
            'product_name' => $p8->name,
            'price' => $p8->price,
            'quantity' => 1,
            'subtotal' => $p8->price,
        ]);

        // 10. Promotions
        Promotion::create([
            'title' => 'Diskon 10% Belanja Pertama Pet Shop',
            'code' => 'PAWSEHAT10',
            'description' => 'Berlaku untuk pembelian makanan, vitamin, dan perlengkapan dengan minimal belanja Rp150.000.',
            'discount_percent' => 10,
            'discount_amount' => 0,
            'min_purchase' => 150000,
            'valid_until' => now()->addMonths(2)->toDateString(),
            'badge_text' => 'DISKON 10%',
            'is_active' => true,
        ]);

        Promotion::create([
            'title' => 'Potongan Rp25.000 Paket Grooming & Vaksin',
            'code' => 'GROOMING25',
            'description' => 'Gunakan saat checkout atau tunjukkan di meja resepsionis klinik Halopaw.',
            'discount_percent' => 0,
            'discount_amount' => 25000,
            'min_purchase' => 100000,
            'valid_until' => now()->addMonths(1)->toDateString(),
            'badge_text' => 'HEMAT 25RB',
            'is_active' => true,
        ]);

        Promotion::create([
            'title' => 'Gratis 1x Vitamin Bulu untuk Pet Hotel >3 Malam',
            'code' => 'HOTELHEMAT',
            'description' => 'Penitipan minimal 3 malam di Kamar Deluxe atau VIP mendapatkan suplemen gratis.',
            'discount_percent' => 0,
            'discount_amount' => 30000,
            'min_purchase' => 250000,
            'valid_until' => now()->addMonths(3)->toDateString(),
            'badge_text' => 'PET HOTEL',
            'is_active' => true,
        ]);

        // 11. Notifications
        AppNotification::send(
            $customer->id,
            'Janji Temu Dikonfirmasi',
            'Janji temu vaksinasi untuk Luna bersama drh. Arthur Morgan telah dikonfirmasi.',
            'booking',
            '/pelanggan/janji-temu'
        );
        AppNotification::send(
            $customer->id,
            'Balasan Chat dari drh. Arthur Morgan',
            'Dokter telah membalas konsultasi tentang Milo. Silakan cek ruang chat.',
            'chat',
            '/pelanggan/konsultasi/' . $consult->id
        );
        AppNotification::send(
            $drSarah->id,
            'Konsultasi Baru: Milo',
            'Olivia Rodrigo memulai sesi konsultasi mengenai telinga Milo.',
            'chat',
            '/dokter/konsultasi/' . $consult->id
        );
        AppNotification::send(
            $admin->id,
            'Permintaan Homecare Baru',
            'Olivia Rodrigo mengajukan kunjungan homecare untuk Luna.',
            'booking',
            '/admin/homecare'
        );

        // 12. Clinic Settings
        ClinicSetting::setValue('clinic_name', 'HALOPAW Veterinary Care & Pet Shop');
        ClinicSetting::setValue('clinic_tagline', 'Healthy Pets, Happy Paws');
        ClinicSetting::setValue('clinic_phone', '085693957894');
        ClinicSetting::setValue('clinic_email', 'help@halopaw.com');
        ClinicSetting::setValue('clinic_address', 'Jl. Margonda No. 262, Kemiri Muka, Kec. Beji, Kota Depok, Jawa Barat 16432');
        ClinicSetting::setValue('clinic_hours', 'Setiap Hari: 08:00 - 20:00 WIB');
        ClinicSetting::setValue('shipping_flat_fee', '15000');
        ClinicSetting::setValue('qris_image', 'images/qris-halopaw.jpg');

        // 13. Sample Reviews
        Review::create([
            'user_id' => $customer->id,
            'reviewable_type' => 'product',
            'reviewable_id' => $p1->id,
            'rating' => 5,
            'comment' => 'Bulu Milo jadi jauh lebih lembut dan tidak mudah rontok.',
        ]);
        Review::create([
            'user_id' => $customer2->id,
            'reviewable_type' => 'doctor',
            'reviewable_id' => $drSarah->id,
            'rating' => 5,
            'comment' => 'Penjelasan drh. Arthur sangat detail dan ramah saat pemeriksaan.',
        ]);

        // 14. Sample Activity Logs (Audit Trail)
        \App\Models\ActivityLog::create([
            'user_id' => $superAdmin->id,
            'action' => 'Sistem Diinisialisasi',
            'description' => 'Data awal klinik HALOPAW berhasil dibuat dan dikonfigurasi.',
            'ip_address' => '127.0.0.1',
        ]);
        \App\Models\ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'Verifikasi Layanan',
            'description' => 'Mengonfirmasi janji temu APT-20261125-01 untuk hewan Luna.',
            'ip_address' => '127.0.0.1',
        ]);

        $this->call(MedicineProductsSeeder::class);
        $this->call(AdditionalShopProductsSeeder::class);
        $this->call(AdditionalCustomersScenariosSeeder::class);
        $this->call(DoctorReviewsAndAssignmentsSeeder::class);
        $this->call(ArticleSeeder::class);
    }
}
