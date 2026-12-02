<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\ChatMessage;
use App\Models\ClinicService;
use App\Models\Consultation;
use App\Models\GroomingBooking;
use App\Models\Homecare;
use App\Models\MedicalRecord;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Pet;
use App\Models\PetHotel;
use App\Models\Product;
use App\Models\User;
use App\Services\DistancePricingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdditionalCustomersScenariosSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = User::where('role', 'doctor')->get()->values();
        if ($doctors->isEmpty()) {
            return;
        }

        $products = Product::where('is_active', true)->get()->values();
        if ($products->isEmpty()) {
            return;
        }

        $clinicServices = ClinicService::whereIn('category', ['pemeriksaan', 'vaksinasi', 'steril', 'scaling'])->get()->keyBy('category');
        $groomingServices = ClinicService::where('category', 'grooming')->get()->values();
        $homecareServices = ClinicService::where('category', 'homecare')->get()->values();
        $pricing = app(DistancePricingService::class);

        $configs = [
            [
                'idx' => 1,
                'name' => 'Callista Arum',
                'email' => 'callista@gmail.com',
                'phone' => '0819000111',
                'city' => 'Jakarta Selatan',
                'address' => 'Jl. Kemang Raya No. 45, Bangka, Jakarta Selatan',
                'lat' => -6.260680,
                'lng' => 106.815230,
                'pets' => [
                    ['name' => 'Snowy', 'species' => 'Kucing', 'breed' => 'Ragdoll', 'gender' => 'Betina', 'age_years' => 2, 'age_months' => 3, 'weight_kg' => 4.3, 'color' => 'Putih Cream', 'is_sterilized' => true],
                    ['name' => 'Pochi', 'species' => 'Kelinci', 'breed' => 'Holland Lop', 'gender' => 'Jantan', 'age_years' => 1, 'age_months' => 4, 'weight_kg' => 1.8, 'color' => 'Cokelat Putih', 'is_sterilized' => false],
                ],
                'apt_cat' => 'vaksinasi',
                'apt_type' => 'Vaksinasi',
                'apt_status' => 'confirmed',
                'apt_pay' => 'paid',
                'groom_status' => 'completed',
                'groom_pay' => 'paid',
                'hotel_room' => 'Deluxe AC',
                'hotel_rate' => 125000,
                'hotel_nights' => 3,
                'hotel_status' => 'checked_in',
                'hotel_pay' => 'paid',
                'hmc_status' => 'confirmed',
                'hmc_pay' => 'paid',
                'chat_topic' => 'Jadwal vaksinasi ulangan Snowy & perawatan gigi kelinci',
                'chat_msg' => 'Halo Dok, apakah Snowy sudah boleh vaksin tahunan dan Pochi perlu cek gigi?',
                'order_method' => 'QRIS',
                'order_pay' => 'paid',
                'order_status' => 'processing',
                'product_skus' => ['HPW-FD-004', 'HPW-GR-003'],
            ],
            [
                'idx' => 2,
                'name' => 'Gabriella Agatha',
                'email' => 'gabriella@gmail.com',
                'phone' => '0819000222',
                'city' => 'Depok',
                'address' => 'Jl. Arif Rahman Hakim No. 18, Beji, Kota Depok',
                'lat' => -6.385200,
                'lng' => 106.824500,
                'pets' => [
                    ['name' => 'Biscuit', 'species' => 'Anjing', 'breed' => 'Pomeranian', 'gender' => 'Jantan', 'age_years' => 3, 'age_months' => 1, 'weight_kg' => 3.6, 'color' => 'Oranye Cream', 'is_sterilized' => true],
                    ['name' => 'Nala', 'species' => 'Kucing', 'breed' => 'Abyssinian', 'gender' => 'Betina', 'age_years' => 1, 'age_months' => 6, 'weight_kg' => 3.4, 'color' => 'Cokelat Kayu Manis', 'is_sterilized' => false],
                    ['name' => 'Cotton', 'species' => 'Kelinci', 'breed' => 'Mini Lop', 'gender' => 'Betina', 'age_years' => 1, 'age_months' => 2, 'weight_kg' => 1.5, 'color' => 'Putih Salju', 'is_sterilized' => false],
                ],
                'apt_cat' => 'scaling',
                'apt_type' => 'Scaling',
                'apt_status' => 'completed',
                'apt_pay' => 'paid',
                'groom_status' => 'confirmed',
                'groom_pay' => 'paid',
                'hotel_room' => 'Standard',
                'hotel_rate' => 75000,
                'hotel_nights' => 2,
                'hotel_status' => 'confirmed',
                'hotel_pay' => 'paid',
                'hmc_status' => 'completed',
                'hmc_pay' => 'paid',
                'chat_topic' => 'Biscuit sering menjilat telapak kaki setelah jalan sore',
                'chat_msg' => 'Dok, telapak kaki Biscuit agak kemerahan setelah jalan di taman, apa boleh pakai spray antiseptik?',
                'order_method' => 'BCA VA',
                'order_pay' => 'paid',
                'order_status' => 'shipped',
                'product_skus' => ['HPW-MED-003', 'HPW-GR-005'],
            ],
            [
                'idx' => 3,
                'name' => 'Sheryl Jesslyn',
                'email' => 'sheryl@gmail.com',
                'phone' => '0819000333',
                'city' => 'Jakarta Timur',
                'address' => 'Jl. Cibubur Country No. 22, Ciracas, Jakarta Timur',
                'lat' => -6.365100,
                'lng' => 106.889400,
                'pets' => [
                    ['name' => 'Kuro', 'species' => 'Kucing', 'breed' => 'British Shorthair', 'gender' => 'Betina', 'age_years' => 1, 'age_months' => 8, 'weight_kg' => 4.1, 'color' => 'Abu-abu', 'is_sterilized' => false],
                    ['name' => 'Sky', 'species' => 'Anjing', 'breed' => 'Siberian Husky', 'gender' => 'Jantan', 'age_years' => 2, 'age_months' => 4, 'weight_kg' => 18.5, 'color' => 'Abu-abu Putih', 'is_sterilized' => false],
                    ['name' => 'Hazel', 'species' => 'Kelinci', 'breed' => 'Netherland Dwarf', 'gender' => 'Betina', 'age_years' => 1, 'age_months' => 0, 'weight_kg' => 1.1, 'color' => 'Cokelat Kacang', 'is_sterilized' => false],
                ],
                'apt_cat' => 'steril',
                'apt_type' => 'Steril',
                'apt_status' => 'confirmed',
                'apt_pay' => 'paid',
                'groom_status' => 'in_progress',
                'groom_pay' => 'paid',
                'hotel_room' => 'VIP Suite + CCTV',
                'hotel_rate' => 200000,
                'hotel_nights' => 2,
                'hotel_status' => 'confirmed',
                'hotel_pay' => 'paid',
                'hmc_status' => 'pending',
                'hmc_pay' => 'unpaid',
                'chat_topic' => 'Persiapan sterilisasi Kuro & nutrisi pemulihan',
                'chat_msg' => 'Dok, sebelum Kuro disteril apakah perlu puasa makan dan minum dulu?',
                'order_method' => 'Mandiri VA',
                'order_pay' => 'paid',
                'order_status' => 'completed',
                'product_skus' => ['HPW-FD-003', 'HPW-MED-006'],
            ],
            [
                'idx' => 4,
                'name' => 'Caitlin Halderman',
                'email' => 'caitlin@gmail.com',
                'phone' => '0819000444',
                'city' => 'Tangerang Selatan',
                'address' => 'Jl. Boulevard Bintaro Jaya Sektor 7, Tangerang Selatan',
                'lat' => -6.277900,
                'lng' => 106.723500,
                'pets' => [
                    ['name' => 'Bruno', 'species' => 'Anjing', 'breed' => 'Golden Retriever', 'gender' => 'Jantan', 'age_years' => 4, 'age_months' => 0, 'weight_kg' => 27.5, 'color' => 'Emas', 'is_sterilized' => true],
                    ['name' => 'Cleo', 'species' => 'Kucing', 'breed' => 'Sphynx', 'gender' => 'Betina', 'age_years' => 2, 'age_months' => 2, 'weight_kg' => 3.5, 'color' => 'Cream Pink', 'is_sterilized' => true],
                ],
                'apt_cat' => 'pemeriksaan',
                'apt_type' => 'Pemeriksaan Umum',
                'apt_status' => 'pending',
                'apt_pay' => 'unpaid',
                'groom_status' => 'confirmed',
                'groom_pay' => 'paid',
                'hotel_room' => 'Deluxe AC',
                'hotel_rate' => 125000,
                'hotel_nights' => 4,
                'hotel_status' => 'pending',
                'hotel_pay' => 'waiting_verification',
                'hmc_status' => 'confirmed',
                'hmc_pay' => 'paid',
                'chat_topic' => 'Nafsu makan Bruno menurun dua hari terakhir',
                'chat_msg' => 'Halo Dok, Bruno agak lesu dan makannya sedikit sejak kemarin. Mohon sarannya.',
                'order_method' => 'QRIS',
                'order_pay' => 'waiting_verification',
                'order_status' => 'pending',
                'product_skus' => ['HPW-MED-004', 'HPW-GR-004'],
            ],
            [
                'idx' => 5,
                'name' => 'Madison Beer',
                'email' => 'madison@gmail.com',
                'phone' => '0819000555',
                'city' => 'Jakarta Pusat',
                'address' => 'Jl. Teuku Umar No. 14, Menteng, Jakarta Pusat',
                'lat' => -6.193100,
                'lng' => 106.835200,
                'pets' => [
                    ['name' => 'Chanel', 'species' => 'Kucing', 'breed' => 'Munchkin', 'gender' => 'Betina', 'age_years' => 2, 'age_months' => 5, 'weight_kg' => 3.2, 'color' => 'Calico', 'is_sterilized' => true],
                    ['name' => 'Cooper', 'species' => 'Anjing', 'breed' => 'French Bulldog', 'gender' => 'Jantan', 'age_years' => 2, 'age_months' => 1, 'weight_kg' => 10.5, 'color' => 'Fawn', 'is_sterilized' => false],
                    ['name' => 'Maple', 'species' => 'Kelinci', 'breed' => 'Lionhead', 'gender' => 'Betina', 'age_years' => 1, 'age_months' => 5, 'weight_kg' => 1.6, 'color' => 'Karamel', 'is_sterilized' => false],
                ],
                'apt_cat' => 'vaksinasi',
                'apt_type' => 'Vaksinasi',
                'apt_status' => 'confirmed',
                'apt_pay' => 'paid',
                'groom_status' => 'completed',
                'groom_pay' => 'paid',
                'hotel_room' => 'VIP Suite + CCTV',
                'hotel_rate' => 200000,
                'hotel_nights' => 3,
                'hotel_status' => 'confirmed',
                'hotel_pay' => 'paid',
                'hmc_status' => 'confirmed',
                'hmc_pay' => 'paid',
                'chat_topic' => 'Chanel sering menggaruk telinga kanannya',
                'chat_msg' => 'Dok, di telinga Chanel ada kotoran gelap sedikit, apakah perlu obat tetes Otodex?',
                'order_method' => 'BCA VA',
                'order_pay' => 'paid',
                'order_status' => 'processing',
                'product_skus' => ['HPW-MED-001', 'HP-SN-001'],
            ],
            [
                'idx' => 6,
                'name' => 'Kendall Jenner',
                'email' => 'kendall@gmail.com',
                'phone' => '0819000666',
                'city' => 'Kota Bogor',
                'address' => 'Jl. Pajajaran No. 88, Bogor Tengah, Kota Bogor',
                'lat' => -6.597100,
                'lng' => 106.806000,
                'pets' => [
                    ['name' => 'Pyro', 'species' => 'Anjing', 'breed' => 'Doberman', 'gender' => 'Jantan', 'age_years' => 3, 'age_months' => 6, 'weight_kg' => 32.0, 'color' => 'Hitam Cokelat', 'is_sterilized' => true],
                    ['name' => 'Bambi', 'species' => 'Kucing', 'breed' => 'Persia', 'gender' => 'Betina', 'age_years' => 2, 'age_months' => 0, 'weight_kg' => 3.8, 'color' => 'Putih Abu', 'is_sterilized' => true],
                    ['name' => 'Truffle', 'species' => 'Kelinci', 'breed' => 'Rex', 'gender' => 'Jantan', 'age_years' => 1, 'age_months' => 7, 'weight_kg' => 2.1, 'color' => 'Cokelat Tua', 'is_sterilized' => false],
                ],
                'apt_cat' => 'pemeriksaan',
                'apt_type' => 'Pemeriksaan Umum',
                'apt_status' => 'completed',
                'apt_pay' => 'paid',
                'groom_status' => 'confirmed',
                'groom_pay' => 'paid',
                'hotel_room' => 'VIP Suite + CCTV',
                'hotel_rate' => 200000,
                'hotel_nights' => 2,
                'hotel_status' => 'confirmed',
                'hotel_pay' => 'paid',
                'hmc_status' => 'confirmed',
                'hmc_pay' => 'paid',
                'chat_topic' => 'Pemeriksaan kesehatan rutin & suplemen bulu Bambi',
                'chat_msg' => 'Halo Dok, bulu Bambi agak rontok musim ini, vitamin apa yang paling cocok?',
                'order_method' => 'Mandiri VA',
                'order_pay' => 'paid',
                'order_status' => 'shipped',
                'product_skus' => ['HP-MD-001', 'HP-FD-002'],
            ],
        ];

        // Rename Sheryl's earlier Mochi (Kucing) to Kuro & ensure Sky is Anjing across pets & related records
        $sheryl = User::where('email', 'sheryl@gmail.com')->first();
        if ($sheryl) {
            Pet::where('user_id', $sheryl->id)->where('name', 'Mochi')->update(['name' => 'Kuro']);
            Pet::where('user_id', $sheryl->id)->where('name', 'Sky')->update([
                'species' => 'Anjing',
                'breed' => 'Siberian Husky',
                'weight_kg' => 18.5,
                'color' => 'Abu-abu Putih',
            ]);
            Appointment::where('user_id', $sheryl->id)->where('complaint', 'like', '%Mochi%')
                ->get()->each(fn ($a) => $a->update(['complaint' => str_replace('Mochi', 'Kuro', $a->complaint)]));
            Consultation::where('user_id', $sheryl->id)->where('topic', 'like', '%Mochi%')
                ->get()->each(fn ($c) => $c->update(['topic' => str_replace('Mochi', 'Kuro', $c->topic)]));
            $conIds = Consultation::where('user_id', $sheryl->id)->pluck('id');
            ChatMessage::whereIn('consultation_id', $conIds)->where('message', 'like', '%Mochi%')
                ->get()->each(fn ($m) => $m->update(['message' => str_replace('Mochi', 'Kuro', $m->message)]));
            $sherylPetIds = Pet::where('user_id', $sheryl->id)->pluck('id');
            MedicalRecord::whereIn('pet_id', $sherylPetIds)->where('title', 'like', '%Mochi%')
                ->get()->each(fn ($r) => $r->update(['title' => str_replace('Mochi', 'Kuro', $r->title)]));
        }

        foreach ($configs as $cfg) {
            $i = $cfg['idx'];
            $user = User::firstOrCreate(
                ['email' => $cfg['email']],
                [
                    'name' => $cfg['name'],
                    'phone' => $cfg['phone'],
                    'city' => $cfg['city'],
                    'address' => $cfg['address'],
                    'role' => 'customer',
                    'password' => Hash::make('password'),
                    'is_active' => true,
                ]
            );

            $userPets = [];
            foreach ($cfg['pets'] as $pData) {
                $userPets[] = Pet::firstOrCreate(
                    ['user_id' => $user->id, 'name' => $pData['name']],
                    $pData
                );
            }
            $mainPet = $userPets[0];
            $secondPet = $userPets[1] ?? $mainPet;
            $doctor = $doctors[($i - 1) % $doctors->count()];

            // 1. Appointment
            $aptService = $clinicServices->get($cfg['apt_cat']) ?? $clinicServices->first();
            $aptFee = $aptService?->price ?? 100000;
            Appointment::firstOrCreate(
                ['booking_code' => sprintf('APT-20261127-%02d', $i)],
                [
                    'user_id' => $user->id,
                    'pet_id' => $mainPet->id,
                    'doctor_id' => $doctor->id,
                    'service_id' => $aptService?->id,
                    'service_type' => $cfg['apt_type'],
                    'appointment_date' => now()->addDays($i + 1)->toDateString(),
                    'appointment_time' => sprintf('%02d:00', 9 + ($i % 5)),
                    'complaint' => 'Pemeriksaan & layanan ' . $cfg['apt_type'] . ' untuk ' . $mainPet->name,
                    'total_fee' => $aptFee,
                    'status' => $cfg['apt_status'],
                    'payment_status' => $cfg['apt_pay'],
                    'paid_amount' => $cfg['apt_pay'] === 'paid' ? $aptFee : 0,
                    'payment_channel' => $cfg['order_method'],
                    'payment_method' => $cfg['order_method'],
                ]
            );

            // 2. Grooming
            $grmService = $groomingServices[($i - 1) % max(1, $groomingServices->count())] ?? null;
            $grmFee = $grmService?->price ?? 120000;
            GroomingBooking::firstOrCreate(
                ['booking_code' => sprintf('GRM-20261127-%02d', $i)],
                [
                    'user_id' => $user->id,
                    'pet_id' => $secondPet->id,
                    'service_id' => $grmService?->id,
                    'package_name' => $grmService?->name ?? 'Full Grooming & Styling',
                    'booking_date' => now()->addDays($i + 2)->toDateString(),
                    'booking_time' => sprintf('%02d:30', 10 + ($i % 4)),
                    'notes' => 'Perawatan bulu dan pembersihan telinga ' . $secondPet->name,
                    'grooming_checklist' => $cfg['groom_status'] === 'completed' ? ['Bebas Kutu', 'Kulit Sehat', 'Telinga Bersih'] : null,
                    'groomer_notes' => $cfg['groom_status'] === 'completed' ? 'Bulu sehat, wangi, dan rapi.' : null,
                    'total_fee' => $grmFee,
                    'status' => $cfg['groom_status'],
                    'payment_status' => $cfg['groom_pay'],
                    'paid_amount' => $cfg['groom_pay'] === 'paid' ? $grmFee : 0,
                    'payment_channel' => $cfg['order_method'],
                    'payment_method' => $cfg['order_method'],
                ]
            );

            // 3. Pet Hotel
            $hotelTotal = $cfg['hotel_rate'] * $cfg['hotel_nights'];
            PetHotel::firstOrCreate(
                ['booking_code' => sprintf('HTL-20261127-%02d', $i)],
                [
                    'user_id' => $user->id,
                    'pet_id' => $mainPet->id,
                    'room_type' => $cfg['hotel_room'],
                    'check_in_date' => now()->addDays($i + 3)->toDateString(),
                    'check_out_date' => now()->addDays($i + 3 + $cfg['hotel_nights'])->toDateString(),
                    'nights' => $cfg['hotel_nights'],
                    'price_per_night' => $cfg['hotel_rate'],
                    'total_fee' => $hotelTotal,
                    'feeding_instructions' => 'Pakan teratur pagi & sore sesuai takaran.',
                    'status' => $cfg['hotel_status'],
                    'payment_status' => $cfg['hotel_pay'],
                    'paid_amount' => $cfg['hotel_pay'] === 'paid' ? $hotelTotal : 0,
                    'payment_channel' => $cfg['order_method'],
                    'payment_method' => $cfg['order_method'],
                ]
            );

            // 4. Homecare
            $hmcService = $homecareServices[($i - 1) % max(1, $homecareServices->count())] ?? null;
            $transport = $pricing->homecareTransportFee($cfg['lat'], $cfg['lng']);
            $hmcTotal = ($hmcService?->price ?? 175000) + $transport['fee'];
            Homecare::firstOrCreate(
                ['booking_code' => sprintf('HMC-20261127-%02d', $i)],
                [
                    'user_id' => $user->id,
                    'pet_id' => $secondPet->id,
                    'doctor_id' => $doctor->id,
                    'service_id' => $hmcService?->id,
                    'service_name' => $hmcService?->name ?? 'Homecare Pemeriksaan Dokter',
                    'visit_date' => now()->addDays($i + 4)->toDateString(),
                    'visit_time' => '14:00',
                    'address' => $cfg['address'],
                    'latitude' => $cfg['lat'],
                    'longitude' => $cfg['lng'],
                    'distance_km' => $transport['distance_km'],
                    'phone' => $cfg['phone'],
                    'notes' => 'Kunjungan homecare untuk ' . $secondPet->name,
                    'total_fee' => $hmcTotal,
                    'status' => $cfg['hmc_status'],
                    'payment_status' => $cfg['hmc_pay'],
                    'paid_amount' => $cfg['hmc_pay'] === 'paid' ? $hmcTotal : 0,
                    'payment_channel' => $cfg['order_method'],
                    'payment_method' => $cfg['order_method'],
                ]
            );

            // 5. Consultation + Chat
            $consultation = Consultation::firstOrCreate(
                ['consultation_code' => sprintf('CNS-20261127-%02d', $i)],
                [
                    'user_id' => $user->id,
                    'pet_id' => $mainPet->id,
                    'doctor_id' => $doctor->id,
                    'topic' => $cfg['chat_topic'],
                    'fee' => 50000,
                    'status' => 'active',
                    'payment_status' => 'paid',
                    'paid_amount' => 50000,
                    'payment_channel' => $cfg['order_method'],
                    'payment_method' => $cfg['order_method'],
                ]
            );

            if ($consultation->messages()->count() === 0) {
                ChatMessage::create([
                    'consultation_id' => $consultation->id,
                    'sender_id' => $user->id,
                    'message' => $cfg['chat_msg'],
                ]);
                ChatMessage::create([
                    'consultation_id' => $consultation->id,
                    'sender_id' => $doctor->id,
                    'message' => 'Halo Kak ' . $cfg['name'] . ', terima kasih sudah menghubungi HALOPAW. Kondisi ' . $mainPet->name . ' sudah saya catat dan siap ditindaklanjuti.',
                ]);
            }

            // 6. Medical Record
            MedicalRecord::firstOrCreate(
                ['pet_id' => $mainPet->id, 'title' => 'Pemeriksaan & Vaksinasi ' . $mainPet->name],
                [
                    'doctor_id' => $doctor->id,
                    'record_type' => $cfg['apt_type'],
                    'diagnosis' => 'Kondisi umum sehat, nafsu makan baik.',
                    'treatment' => 'Pemeriksaan fisik & tindak lanjut ' . $cfg['apt_type'],
                    'prescription' => 'Vitamin harian sesuai dosis',
                    'visit_date' => now()->subDays($i * 2)->toDateString(),
                    'next_visit_date' => now()->addDays(5 + $i)->toDateString(),
                ]
            );

            // 7. Pet Shop Order
            $orderNumber = sprintf('ORD-20261127-%02d', $i);
            if (! Order::where('order_number', $orderNumber)->exists()) {
                $chosen = Product::whereIn('sku', $cfg['product_skus'])->get();
                if ($chosen->isEmpty()) {
                    $chosen = $products->take(2);
                }
                $subtotal = $chosen->sum('price');
                $ship = $pricing->shippingFeeForDistance($cfg['lat'], $cfg['lng']);
                $total = $subtotal + $ship['fee'];

                $order = Order::create([
                    'order_number' => $orderNumber,
                    'user_id' => $user->id,
                    'subtotal' => $subtotal,
                    'shipping_fee' => $ship['fee'],
                    'discount_amount' => 0,
                    'total_amount' => $total,
                    'shipping_name' => $cfg['name'],
                    'shipping_phone' => $cfg['phone'],
                    'shipping_address' => $cfg['address'],
                    'shipping_city' => $cfg['city'],
                    'shipping_latitude' => $cfg['lat'],
                    'shipping_longitude' => $cfg['lng'],
                    'distance_km' => $ship['distance_km'],
                    'courier' => $cfg['order_status'] === 'shipped' || $cfg['order_status'] === 'completed' ? 'HALOPAW Express' : null,
                    'tracking_number' => $cfg['order_status'] === 'shipped' || $cfg['order_status'] === 'completed' ? 'HPW-RESI-' . (1000 + $i) : null,
                    'payment_method' => $cfg['order_method'],
                    'payment_channel' => $cfg['order_method'],
                    'payment_status' => $cfg['order_pay'],
                    'paid_amount' => $cfg['order_pay'] === 'paid' ? $total : 0,
                    'payment_due_at' => now()->addHours(24),
                    'status' => $cfg['order_status'],
                ]);

                foreach ($chosen as $prod) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $prod->id,
                        'product_name' => $prod->name,
                        'price' => $prod->price,
                        'quantity' => 1,
                        'subtotal' => $prod->price,
                    ]);
                }
            }
        }

        // Enrich earlier demo customers so all 10 customers have varied, uniquely named pets
        $extraPets = [
            'olivia@gmail.com' => [
                ['name' => 'Clover', 'species' => 'Kelinci', 'breed' => 'Anggora', 'gender' => 'Betina', 'age_years' => 1, 'age_months' => 3, 'weight_kg' => 1.7, 'color' => 'Putih Abu', 'is_sterilized' => false],
            ],
            'mckenna@gmail.com' => [
                ['name' => 'Charlie', 'species' => 'Anjing', 'breed' => 'Beagle', 'gender' => 'Jantan', 'age_years' => 2, 'age_months' => 4, 'weight_kg' => 9.8, 'color' => 'Tricolor', 'is_sterilized' => true],
            ],
            'madelyn@gmail.com' => [
                ['name' => 'Rocky', 'species' => 'Anjing', 'breed' => 'Corgi', 'gender' => 'Jantan', 'age_years' => 2, 'age_months' => 2, 'weight_kg' => 11.2, 'color' => 'Cokelat Putih', 'is_sterilized' => false],
            ],
        ];

        foreach ($extraPets as $email => $petsList) {
            $owner = User::where('email', $email)->first();
            if (! $owner) {
                continue;
            }
            foreach ($petsList as $pData) {
                Pet::firstOrCreate(['user_id' => $owner->id, 'name' => $pData['name']], $pData);
            }
        }
    }
}
