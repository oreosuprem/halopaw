<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Pet;
use App\Models\PetWeightLog;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $doctor = User::where('role', 'doctor')->first();

        $articles = [
            [
                'title' => 'Cara Mengenali & Mengatasi Tungau Telinga (Ear Mites) pada Kucing',
                'slug' => 'cara-mengatasi-ear-mites-kucing',
                'category' => 'Kesehatan Kucing',
                'target_species' => 'Kucing',
                'summary' => 'Kucing sering menggaruk telinga dan muncul kotoran gelap seperti bubuk kopi? Kenali gejala ear mites dan langkah penanganannya.',
                'content' => "Tungau telinga (Otodectes cynotis) adalah parasit mikroskopis yang sangat sering menyerang kucing dan anjing. Gejala khasnya meliputi sering menggaruk telinga, menggelengkan kepala, serta munculnya kotoran telinga berwarna cokelat gelap atau hitam.\n\nLangkah awal yang bisa dilakukan di rumah adalah menjaga kebersihan daun telinga dan menggunakan obat tetes telinga khusus hewan secara rutin. Jika telinga tampak bengkak, berbau menyengat, atau mengeluarkan cairan bernanah, segera jadwalkan pemeriksaan dengan dokter hewan untuk evaluasi otoskopi.",
                'sku' => 'HPW-MED-001',
            ],
            [
                'title' => 'Panduan Pencegahan Kutu & Pinjal pada Anjing dan Kucing',
                'slug' => 'panduan-pencegahan-kutu-pinjal',
                'category' => 'Parasit & Kulit',
                'target_species' => 'Kucing & Anjing',
                'summary' => 'Infestasi kutu bisa memicu alergi kulit hingga anemia. Pelajari jadwal rutin spot-on dan grooming medis yang aman.',
                'content' => "Kutu dan pinjal tidak hanya menyebabkan gatal hebat, tetapi juga dapat menularkan cacing pita dan memicu dermatitis alergi. Pencegahan rutin sebulan sekali dengan obat tetes tengkuk (spot-on) sesuai dosis berat badan sangat efektif memutus siklus hidup parasit.\n\nKombinasikan perlindungan spot-on dengan mandi grooming medis anti-kutu serta mencuci alas tidur hewan secara berkala agar lingkungan rumah tetap bebas telur kutu.",
                'sku' => 'HPW-MED-002',
            ],
            [
                'title' => 'Perawatan Gigi & Pencernaan Sehat untuk Kelinci Peliharaan',
                'slug' => 'perawatan-gigi-pencernaan-kelinci',
                'category' => 'Nutrisi Kelinci',
                'target_species' => 'Kelinci',
                'summary' => 'Gigi kelinci terus tumbuh sepanjang hidupnya. Ketahui pentingnya pakan berserat tinggi berbasis timothy hay.',
                'content' => "Sistem pencernaan kelinci sangat bergantung pada asupan serat kasar yang stabil. Kekurangan serat dapat memicu GI Stasis—kondisi berbahaya ketika gerakan usus kelinci melambat atau berhenti.\n\nPastikan kelinci dewasa mendapatkan timothy hay tanpa batas setiap hari ditambah pelet khusus kelinci dewasa dalam porsi terukur, serta air minum segar yang selalu tersedia.",
                'sku' => 'HPW-FD-004',
            ],
            [
                'title' => 'Persiapan & Perawatan Pemulihan Pasca-Sterilisasi Hewan',
                'slug' => 'perawatan-pemulihan-pasca-sterilisasi',
                'category' => 'Tindakan Medis',
                'target_species' => 'Kucing & Anjing',
                'summary' => 'Tips menjaga luka operasi tetap kering, mencegah hewan menjilat jahitan, dan memilih nutrisi pemulihan yang mudah dicerna.',
                'content' => "Setelah prosedur sterilisasi, hewan membutuhkan ruang istirahat yang tenang dan hangat selama 24–48 jam pertama. Gunakan Elizabeth collar (corong pelindung) agar hewan tidak menjilat atau menggigit benang jahitan.\n\nBerikan pakan basah pemulihan berenergi tinggi dalam porsi kecil namun sering untuk membantu menjaga hidrasi dan mempercepat regenerasi jaringan.",
                'sku' => 'HPW-FD-003',
            ],
        ];

        foreach ($articles as $idx => $a) {
            $productId = Product::where('sku', $a['sku'])->value('id');
            Article::updateOrCreate(
                ['slug' => $a['slug']],
                [
                    'title' => $a['title'],
                    'category' => $a['category'],
                    'target_species' => $a['target_species'],
                    'summary' => $a['summary'],
                    'content' => $a['content'],
                    'author_id' => $doctor?->id,
                    'related_product_id' => $productId,
                    'is_published' => true,
                    'published_at' => now()->subDays(4 - $idx),
                ]
            );
        }

        // Seed initial 3-month weight progression for existing pets that don't have weight logs yet
        foreach (Pet::whereNotNull('weight_kg')->take(6)->get() as $pet) {
            if ($pet->weightLogs()->exists()) {
                continue;
            }
            $base = max(0.5, (float) $pet->weight_kg);
            PetWeightLog::create([
                'pet_id' => $pet->id,
                'weight_kg' => round(max(0.3, $base - 0.3), 2),
                'recorded_at' => now()->subMonths(2)->toDateString(),
                'notes' => 'Pemeriksaan awal',
            ]);
            PetWeightLog::create([
                'pet_id' => $pet->id,
                'weight_kg' => round(max(0.4, $base - 0.1), 2),
                'recorded_at' => now()->subMonth()->toDateString(),
                'notes' => 'Kontrol bulanan',
            ]);
            PetWeightLog::create([
                'pet_id' => $pet->id,
                'weight_kg' => round($base, 2),
                'recorded_at' => now()->toDateString(),
                'notes' => 'Berat terkini',
            ]);
        }
    }
}
