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
            [
                'title' => 'Mengenali Gejala Flu Kucing & Langkah Penanganannya di Rumah',
                'slug' => 'mengenali-gejala-flu-kucing-dan-penanganannya',
                'category' => 'Penyakit Kucing',
                'target_species' => 'Kucing',
                'summary' => 'Bersin berulang, mata berair, hingga nafsu makan turun bisa menandakan flu kucing. Ketahui kapan harus segera ke dokter hewan.',
                'content' => "Flu kucing (Feline Upper Respiratory Infection) umumnya disebabkan oleh Feline Herpesvirus atau Calicivirus dan sangat mudah menular antar kucing. Gejalanya meliputi bersin berulang, keluar cairan dari hidung dan mata, demam, sariawan, serta lesu.\n\nPisahkan kucing yang sakit dari kucing lain, bersihkan kotoran mata dan hidung secara lembut dengan kasa hangat, dan pastikan asupan cairan serta pakan beraroma hangat tetap terjaga. Jika kucing tidak mau makan lebih dari 24 jam atau tampak sesak napas, segera periksakan ke dokter hewan.",
                'sku' => 'HPW-MED-004',
            ],
            [
                'title' => 'Jadwal Vaksinasi Dasar & Booster untuk Melindungi Anjing dan Kucing',
                'slug' => 'jadwal-vaksinasi-dasar-dan-booster-hewan',
                'category' => 'Pencegahan Penyakit',
                'target_species' => 'Kucing & Anjing',
                'summary' => 'Vaksinasi melindungi hewan dari penyakit fatal seperti Panleukopenia, Parvovirus, Distemper, hingga Rabies. Simak jadwal lengkapnya.',
                'content' => "Vaksinasi adalah perlindungan paling efektif terhadap penyakit infeksius yang berisiko fatal pada hewan muda maupun dewasa. Anak kucing dan anak anjing umumnya memulai vaksinasi pertama pada usia 6–8 minggu, diikuti pengulangan (booster) setiap 3–4 minggu hingga usia 16 minggu, lalu booster tahunan.\n\nSebelum divaksin, pastikan hewan dalam kondisi sehat, tidak demam, nafsu makan baik, dan sudah mendapatkan obat cacing agar respons imun terbentuk secara optimal.",
                'sku' => null,
            ],
            [
                'title' => 'Cara Mencegah & Mengatasi Jamur Kulit (Ringworm) pada Hewan',
                'slug' => 'cara-mencegah-dan-mengatasi-jamur-kulit-hewan',
                'category' => 'Parasit & Kulit',
                'target_species' => 'Kucing & Anjing',
                'summary' => 'Bulu rontok melingkar dan kulit bersisik sering dipicu infeksi jamur. Pelajari cara penanganan medis dan sterilisasi lingkungan.',
                'content' => "Ringworm (dermatofitosis) adalah infeksi jamur pada kulit dan folikel rambut yang ditandai kebotakan berbentuk melingkar, kulit kemerahan, atau kerak bersisik. Infeksi ini dapat menular ke hewan lain maupun manusia melalui kontak langsung atau benda yang terkontaminasi.\n\nPenanganan meliputi terapi antijamur topikal atau oral sesuai resep dokter hewan, mandi grooming medis antijamur, serta mencuci kandang, sisir, dan alas tidur dengan disinfektan secara rutin.",
                'sku' => 'HPW-MED-002',
            ],
            [
                'title' => 'Waspada Penyakit Saluran Kemih (FLUTD) pada Kucing',
                'slug' => 'waspada-penyakit-saluran-kemih-flutd-kucing',
                'category' => 'Penyakit Kucing',
                'target_species' => 'Kucing',
                'summary' => 'Kucing sering bolak-balik ke litter box tapi urine hanya keluar sedikit? Kenali tanda bahaya FLUTD sebelum terlambat.',
                'content' => "Feline Lower Urinary Tract Disease (FLUTD) adalah gangguan pada kandung kemih dan uretra kucing yang sering dipicu kurang minum, stres lingkungan, obesitas, atau kristal urine. Gejalanya antara lain mengejan saat buang air kecil, buang air di luar litter box, menjilati area kelamin berlebihan, atau terdapat darah pada urine.\n\nJika kucing jantan sama sekali tidak bisa mengeluarkan urine, kondisi tersebut merupakan keadaan darurat medis dan harus segera ditangani dokter hewan. Sebagai pencegahan, perbanyak titik air minum dan kombinasikan dry food dengan wet food.",
                'sku' => 'HP-FD-001',
            ],
            [
                'title' => 'Panduan Perawatan Bulu & Mandi yang Aman untuk Anjing',
                'slug' => 'panduan-perawatan-bulu-dan-mandi-anjing',
                'category' => 'Perawatan Anjing',
                'target_species' => 'Anjing',
                'summary' => 'Frekuensi mandi yang tepat, pemilihan sampo khusus hewan, dan pengeringan menyeluruh agar kulit anjing bebas jamur dan iritasi.',
                'content' => "Menyisir bulu anjing secara rutin 2–3 kali seminggu membantu mengangkat bulu mati, mencegah kusut, serta mendeteksi kutu atau luka kulit lebih dini. Gunakan sampo khusus anjing karena pH kulit anjing berbeda dengan kulit manusia.\n\nSaat memandikan di rumah, gunakan air hangat kuku, hindari air masuk ke liang telinga, dan keringkan bulu hingga benar-benar kering sampai ke lapisan kulit untuk mencegah kelembapan yang memicu jamur atau hot spot.",
                'sku' => 'HPW-GR-004',
            ],
        ];

        $totalArticles = count($articles);
        foreach ($articles as $idx => $a) {
            $productId = !empty($a['sku']) ? Product::where('sku', $a['sku'])->value('id') : null;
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
                    'published_at' => now()->subDays($totalArticles - $idx),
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
