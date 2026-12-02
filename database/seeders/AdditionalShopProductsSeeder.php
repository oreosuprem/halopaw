<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class AdditionalShopProductsSeeder extends Seeder
{
    public function run(): void
    {
        $catFood = Category::firstOrCreate(
            ['slug' => 'makanan-hewan'],
            ['name' => 'Makanan Hewan', 'icon' => 'bi-cup-hot', 'description' => 'Dry food dan wet food bernutrisi lengkap']
        );
        $catGear = Category::firstOrCreate(
            ['slug' => 'perlengkapan-hewan'],
            ['name' => 'Perlengkapan Hewan', 'icon' => 'bi-bag-heart', 'description' => 'Litter box, mainan, harness, dan tempat makan']
        );

        $items = [
            [
                'category_id' => $catFood->id,
                'name' => 'Royal Canin Veterinary Diet Recovery 195g',
                'slug' => 'royal-canin-recovery-wet-food',
                'sku' => 'HPW-FD-003',
                'description' => 'Makanan basah bernutrisi tinggi Royal Canin Veterinary Diet Recovery (Canine & Feline) untuk membantu pemulihan sakit atau pasca-operasi.',
                'price' => 62000,
                'stock' => 35,
                'weight_grams' => 220,
                'target_species' => 'Kucing & Anjing',
                'dosage_info' => 'Sajikan sesuai kebutuhan kalori harian atau anjuran dokter',
                'requires_prescription' => false,
                'expired_at' => now()->addMonths(16)->toDateString(),
                'image' => 'images/products/recovery-wet-food.jpg',
                'is_featured' => true,
            ],
            [
                'category_id' => $catFood->id,
                'name' => 'Oxbow Essentials Adult Rabbit Food 2.25kg',
                'slug' => 'oxbow-adult-rabbit-food',
                'sku' => 'HPW-FD-004',
                'description' => 'Pelet timothy hay Oxbow Essentials tinggi serat untuk menjaga kesehatan pencernaan dan gigi kelinci dewasa.',
                'price' => 205000,
                'stock' => 16,
                'weight_grams' => 2300,
                'target_species' => 'Kelinci',
                'dosage_info' => '1/4 - 1/2 cup per hari dilengkapi hay dan air bersih',
                'requires_prescription' => false,
                'expired_at' => now()->addMonths(12)->toDateString(),
                'image' => 'images/products/rabbit-food.jpg',
                'is_featured' => false,
            ],
            [
                'category_id' => $catGear->id,
                'name' => 'Pet Cargo Carrier Box Ventilated Medium',
                'slug' => 'pet-cargo-carrier-box-medium',
                'sku' => 'HPW-GR-003',
                'description' => 'Kotak travel hewan hard-case kokoh dengan pintu besi, ventilasi penuh, dan pegangan nyaman untuk perjalanan ke klinik atau Pet Hotel.',
                'price' => 165000,
                'stock' => 14,
                'weight_grams' => 1600,
                'target_species' => 'Kucing, Anjing & Kelinci',
                'dosage_info' => null,
                'requires_prescription' => false,
                'expired_at' => null,
                'image' => 'images/products/pet-carrier.jpg',
                'is_featured' => true,
            ],
            [
                'category_id' => $catGear->id,
                'name' => 'Pet Training Pad Charcoal Size S 33x45cm (100 Lembar)',
                'slug' => 'charcoal-pet-underpad-100pcs',
                'sku' => 'HPW-GR-004',
                'description' => 'Alas pipis berdaya serap tinggi dengan lapisan karbon aktif anti bau (isi 100 lembar ukuran S 33x45cm), ideal untuk puppy, kandang, atau pemulihan.',
                'price' => 95000,
                'stock' => 28,
                'weight_grams' => 1800,
                'target_species' => 'Kucing & Anjing',
                'dosage_info' => null,
                'requires_prescription' => false,
                'expired_at' => null,
                'image' => 'images/products/pet-underpad.jpg',
                'is_featured' => false,
            ],
            [
                'category_id' => $catGear->id,
                'name' => 'Self-Cleaning Slicker Brush Sisir Bulu Hewan',
                'slug' => 'self-cleaning-slicker-brush',
                'sku' => 'HPW-GR-005',
                'description' => 'Sisir bulu lembut ergonomis dengan tombol pembersih otomatis untuk mengangkat bulu rontok dan mencegah kusut.',
                'price' => 48000,
                'stock' => 25,
                'weight_grams' => 180,
                'target_species' => 'Kucing & Anjing',
                'dosage_info' => null,
                'requires_prescription' => false,
                'expired_at' => null,
                'image' => 'images/products/slicker-brush.jpg',
                'is_featured' => false,
            ],
        ];

        foreach ($items as $item) {
            Product::updateOrCreate(
                ['sku' => $item['sku']],
                array_merge($item, ['is_active' => true])
            );
        }

        $speciesMap = [
            'HP-FD-001' => 'Kucing',
            'HP-FD-002' => 'Anjing',
            'HP-SN-001' => 'Kucing',
            'HP-SN-002' => 'Anjing',
            'HP-GR-001' => 'Kucing',
            'HP-GR-002' => 'Kucing & Anjing',
        ];

        foreach ($speciesMap as $sku => $species) {
            Product::where('sku', $sku)->update(['target_species' => $species]);
        }
    }
}
