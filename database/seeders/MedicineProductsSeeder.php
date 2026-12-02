<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class MedicineProductsSeeder extends Seeder
{
    public function run(): void
    {
        $catMed = Category::firstOrCreate(
            ['slug' => 'obat-vitamin'],
            [
                'name' => 'Obat & Vitamin',
                'icon' => 'bi-capsule',
                'description' => 'Suplemen imun, obat cacing, dan vitamin bulu',
            ]
        );

        $medicines = [
            [
                'name' => 'Petlife Otodex Veterinary Ear Drops 14ml',
                'slug' => 'petlife-otodex-veterinary-ear-drops',
                'sku' => 'HPW-MED-001',
                'description' => 'Obat tetes telinga Petlife Otodex untuk membersihkan kotoran telinga, meredakan iritasi, dan membasmi tungau telinga (ear mites) pada anjing dan kucing.',
                'price' => 135000,
                'stock' => 24,
                'weight_grams' => 50,
                'target_species' => 'Kucing & Anjing',
                'dosage_info' => '2-3 tetes per telinga, 1-2x sehari selama 5-7 hari',
                'requires_prescription' => false,
                'expired_at' => now()->addMonths(18)->toDateString(),
                'image' => 'images/products/ear-drops.jpg',
                'is_featured' => true,
            ],
            [
                'name' => 'Puainta Fipronil Spot On Solutions (1 Pipet)',
                'slug' => 'puainta-fipronil-spot-on-solutions',
                'sku' => 'HPW-MED-002',
                'description' => 'Obat tetes tengkuk Puainta Fipronil Spot On untuk membasmi dan mencegah kutu, pinjal, dan caplak pada anjing dan kucing.',
                'price' => 36000,
                'stock' => 18,
                'weight_grams' => 35,
                'target_species' => 'Kucing & Anjing',
                'dosage_info' => '1 pipet diteteskan di kulit tengkuk (sesuai anjuran dokter)',
                'requires_prescription' => true,
                'expired_at' => now()->addMonths(15)->toDateString(),
                'image' => 'images/products/spot-on-flea.jpg',
                'is_featured' => true,
            ],
            [
                'name' => 'Veterinary Formula Antiseptic & Antifungal Spray 237ml',
                'slug' => 'veterinary-formula-antiseptic-antifungal-spray',
                'sku' => 'HPW-MED-003',
                'description' => 'Spray medis Veterinary Formula Clinical Care dengan Chlorhexidine, Keratin, dan Aloe Vera untuk mengatasi infeksi bakteri, jamur kulit, dan rasa gatal.',
                'price' => 425000,
                'stock' => 22,
                'weight_grams' => 270,
                'target_species' => 'Kucing & Anjing',
                'dosage_info' => 'Semprotkan merata pada area kulit yang teriritasi 2x sehari',
                'requires_prescription' => false,
                'expired_at' => now()->addMonths(14)->toDateString(),
                'image' => 'images/products/antifungal-spray.jpg',
                'is_featured' => false,
            ],
            [
                'name' => 'Borammy Probiotics Pet Nutrition Formula 180 Tablet',
                'slug' => 'borammy-probiotics-pet-nutrition-formula',
                'sku' => 'HPW-MED-004',
                'description' => 'Suplemen tablet probiotik aktif Borammy untuk membantu mengatasi muntah, diare, gangguan pencernaan, dan menjaga kesehatan usus anjing & kucing.',
                'price' => 65000,
                'stock' => 30,
                'weight_grams' => 140,
                'target_species' => 'Kucing & Anjing',
                'dosage_info' => '1-2 tablet per hari sesuai berat badan hewan',
                'requires_prescription' => false,
                'expired_at' => now()->addMonths(20)->toDateString(),
                'image' => 'images/products/probiotic-digest.jpg',
                'is_featured' => false,
            ],
            [
                'name' => 'Pawin Pet Eye Drops Obat Tetes Mata Hewan 10ml',
                'slug' => 'pawin-pet-eye-drops',
                'sku' => 'HPW-MED-005',
                'description' => 'Obat tetes mata Pawin untuk meredakan iritasi mata, mata merah, dan infeksi ringan pada anjing, kucing, kelinci, dan hamster.',
                'price' => 52000,
                'stock' => 15,
                'weight_grams' => 40,
                'target_species' => 'Kucing & Anjing',
                'dosage_info' => '1-2 tetes pada mata yang sakit, 2-3x sehari sesuai anjuran dokter',
                'requires_prescription' => true,
                'expired_at' => now()->addMonths(12)->toDateString(),
                'image' => 'images/products/eye-drops.jpg',
                'is_featured' => false,
            ],
            [
                'name' => 'Hubbi Care i-Booster L-Lysine Powder 60g',
                'slug' => 'hubbi-care-i-booster-l-lysine-powder',
                'sku' => 'HPW-MED-006',
                'description' => 'Suplemen bubuk Hubbi Care i-Booster L-Lysine untuk mendukung sistem imun, mempercepat pemulihan, dan meningkatkan nafsu makan anjing & kucing.',
                'price' => 45000,
                'stock' => 26,
                'weight_grams' => 95,
                'target_species' => 'Kucing & Anjing',
                'dosage_info' => '1/2 - 1 sendok takar per hari dicampur pakan',
                'requires_prescription' => false,
                'expired_at' => now()->addMonths(22)->toDateString(),
                'image' => 'images/products/l-lysine-immune.jpg',
                'is_featured' => true,
            ],
        ];

        foreach ($medicines as $med) {
            Product::updateOrCreate(
                ['sku' => $med['sku']],
                array_merge($med, [
                    'category_id' => $catMed->id,
                    'is_active' => true,
                ])
            );
        }

        Product::where('sku', 'HP-MD-001')->update([
            'target_species' => 'Kucing & Anjing',
            'dosage_info' => '1-2 sendok teh per hari dicampur pakan',
            'requires_prescription' => false,
            'expired_at' => now()->addMonths(18)->toDateString(),
        ]);

        Product::where('sku', 'HP-MD-002')->update([
            'name' => 'Obat Anti Worm Plus (10 Tablet)',
            'target_species' => 'Kucing & Anjing',
            'dosage_info' => '1 tablet per 10 kg berat badan, diulang tiap 3 bulan',
            'requires_prescription' => false,
            'expired_at' => now()->addMonths(18)->toDateString(),
        ]);
    }
}
