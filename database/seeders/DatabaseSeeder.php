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
            'name' => 'Anggraini Mutiara Sundoro',
            'email' => 'admin@halopaw.com',
            'password' => $password,
            'role' => 'admin',
            'phone' => '08122000333',
            'city' => 'Jakarta Selatan',
            'address' => 'Klinik Halopaw Pusat, Jl. Kemang Raya No. 88',
        ]);

        $drSarah = User::create([
            'name' => 'drh. Aero',
            'email' => 'drh.aero@halopaw.com',
            'password' => $password,
            'role' => 'doctor',
            'phone' => '08133000444',
            'avatar' => 'images/doctors/dr-aero.jpg',
            'city' => 'Jakarta Selatan',
            'address' => 'Jl. Bangka Raya No. 12, Jakarta Selatan',
        ]);

        $customer = User::create([
            'name' => 'user',
            'email' => 'user@gmail.com',
            'password' => $password,
            'role' => 'customer',
            'phone' => '08155000777',
            'city' => 'Jakarta Selatan',
            'address' => 'Jl. Melawai V No. 18, Kebayoran Baru, Jakarta Selatan',
        ]);

        // 2. Doctor Profiles
        DoctorProfile::create([
            'user_id' => $drSarah->id,
            'specialization' => 'Penyakit Dalam, Vaksinasi, Bedah Steril & Scaling Gigi',
            'sip_number' => 'SIP-DRH/2024/0192-JKT',
            'experience_years' => 7,
            'education' => 'Harvard University – Integrative Biology',
            'bio' => 'Dokter hewan lulusan Harvard University (Integrative Biology) yang melayani pemeriksaan umum, penyakit dalam, vaksinasi, bedah sterilisasi, hingga scaling gigi ultrasonik dengan pendekatan teliti, aman, dan ramah hewan.',
            'schedule_days' => 'Senin - Sabtu',
            'schedule_hours' => '09:00 - 17:00',
            'consultation_fee' => 50000,
            'is_available' => true,
        ]);

        // 3. Pets (Milik Customer Utama)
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
            ['name' => 'Pet Hotel Standard Room', 'slug' => 'pet-hotel-standard', 'category' => 'pet_hotel', 'description' => 'Kandang individual bertingkat dengan rak istirahat, mangkuk stainless, area litter box, pencahayaan alami & ventilasi baik.', 'price' => 75000, 'duration_minutes' => 1440, 'icon' => 'bi-house'],
            ['name' => 'Pet Hotel Deluxe Room', 'slug' => 'pet-hotel-deluxe', 'category' => 'pet_hotel', 'description' => 'Ruang suite kaca privat ber-AC dengan kasur empuk, mangkuk makan/minum, kamera CCTV 24 jam, dan update foto harian.', 'price' => 125000, 'duration_minutes' => 1440, 'icon' => 'bi-building-check'],
        ];

        foreach ($services as $svc) {
            ClinicService::create($svc);
        }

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
            'description' => 'Penitipan minimal 3 malam di Deluxe Room mendapatkan suplemen gratis.',
            'discount_percent' => 0,
            'discount_amount' => 30000,
            'min_purchase' => 250000,
            'valid_until' => now()->addMonths(3)->toDateString(),
            'badge_text' => 'PET HOTEL',
            'is_active' => true,
        ]);

        // 12. Clinic Settings
        ClinicSetting::setValue('clinic_name', 'HALOPAW Veterinary Care & Pet Shop');
        ClinicSetting::setValue('clinic_tagline', 'Healthy Pets, Happy Paws');
        ClinicSetting::setValue('clinic_phone', '085693957894');
        ClinicSetting::setValue('clinic_email', 'help@halopaw.com');
        ClinicSetting::setValue('clinic_address', 'Jl. Margonda No. 262, Kemiri Muka, Kec. Beji, Kota Depok, Jawa Barat 16432');
        ClinicSetting::setValue('clinic_hours', 'Setiap Hari: 08:00 - 20:00 WIB');
        ClinicSetting::setValue('shipping_flat_fee', '15000');
        ClinicSetting::setValue('qris_image', 'images/qris-halopaw.jpg');

        // 14. Sample Activity Logs (Audit Trail)
        \App\Models\ActivityLog::create([
            'user_id' => $superAdmin->id,
            'action' => 'Sistem Diinisialisasi',
            'description' => 'Data awal klinik HALOPAW berhasil dibuat dan dikonfigurasi.',
            'ip_address' => '127.0.0.1',
        ]);

        $this->call(MedicineProductsSeeder::class);
        $this->call(AdditionalShopProductsSeeder::class);
        $this->call(ArticleSeeder::class);
    }
}
