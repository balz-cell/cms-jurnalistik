<?php

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Content;
use App\Models\Category;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all();
        $kontributors = User::where('role', 'kontributor')->get();

        if ($categories->isEmpty() || $kontributors->isEmpty()) {
            return;
        }

        $sampleContents = [
            [
                'title' => 'Siswa SMKN 2 Karanganyar Raih Juara 1 Lomba Debat Nasional',
                'category' => 'Prestasi',
                'excerpt' => 'Tim debat SMKN 2 Karanganyar berhasil meraih juara pertama dalam ajang Lomba Debat Nasional tingkat SMK se-Indonesia.',
                'content' => '<p>Tim debat SMKN 2 Karanganyar berhasil meraih juara pertama dalam ajang Lomba Debat Nasional tingkat SMK se-Indonesia yang diselenggarakan di Jakarta pada 15-17 Januari 2024.</p><p>Tim yang terdiri dari Ahmad Rizki, Siti Nurhaliza, dan Budi Santoso ini berhasil mengalahkan 24 tim dari berbagai provinsi.</p><p>"Kami sangat bangga dengan pencapaian ini. Ini hasil dari latihan intensif selama 3 bulan," ujar Ahmad Rizki, ketua tim.</p>',
            ],
            [
                'title' => 'Ekstrakurikuler Jurnalistik Buka Pendaftaran Anggota Baru',
                'category' => 'Ekstrakurikuler',
                'excerpt' => 'Ekstrakurikuler Jurnalistik SMKN 2 Karanganyar membuka pendaftaran anggota baru untuk tahun ajaran 2024/2025.',
                'content' => '<p>Ekstrakurikuler Jurnalistik SMKN 2 Karanganyar resmi membuka pendaftaran anggota baru untuk tahun ajaran 2024/2025.</p><p>Pendaftaran dibuka mulai 1 Februari hingga 29 Februari 2024. Siswa yang berminat dapat mendaftar melalui form online atau langsung ke sekretariat ekskul di Gedung Utama Lantai 2.</p><p>Ekskul Jurnalistik menawarkan pelatihan menulis berita, fotografi, videografi, dan desain grafis.</p>',
            ],
            [
                'title' => 'Workshop Fotografi Jurnalistik Bersama Fotografer Profesional',
                'category' => 'Ekstrakurikuler',
                'excerpt' => 'Anggota ekskul jurnalistik mengikuti workshop fotografi bersama fotografer profesional dari Solo Pos.',
                'content' => '<p>Sebanyak 30 anggota Ekstrakurikuler Jurnalistik SMKN 2 Karanganyar mengikuti workshop fotografi jurnalistik yang menghadirkan fotografer profesional dari Solo Pos.</p><p>Workshop yang berlangsung selama dua hari ini membahas teknik fotografi dasar, komposisi, dan editing foto untuk keperluan jurnalistik.</p><p>"Kami ingin anggota memiliki skill fotografi yang mumpuni untuk mendukung kegiatan jurnalistik," kata Dina Amalia, ketua divisi fotografi.</p>',
            ],
            [
                'title' => 'Tim Basket SMKN 2 Karanganyar Lolos ke Semi Final',
                'category' => 'Olahraga',
                'excerpt' => 'Tim basket SMKN 2 Karanganyar berhasil lolos ke babak semi final setelah mengalahkan SMKN 1 Surakarta.',
                'content' => '<p>Tim basket SMKN 2 Karanganyar berhasil lolos ke babak semi final Liga Basket Pelajar Karanganyar setelah mengalahkan SMKN 1 Surakarta dengan skor 78-65.</p><p>Pertandingan yang berlangsung di GOR Karanganyar ini disaksikan ratusan pendukung dari kedua sekolah.</p>',
            ],
            [
                'title' => 'Pentas Seni Akhir Tahun: Kolaborasi Musik dan Tari Tradisional',
                'category' => 'Seni & Budaya',
                'excerpt' => 'Siswa SMKN 2 Karanganyar menggelar pentas seni akhir tahun yang menampilkan kolaborasi musik modern dan tari tradisional.',
                'content' => '<p>Pentas seni akhir tahun SMKN 2 Karanganyar sukses digelar di aula utama sekolah pada Sabtu malam. Acara ini menampilkan kolaborasi antara band sekolah dengan tim tari tradisional.</p><p>"Ini adalah bentuk apresiasi terhadap seni dan budaya lokal yang dikemas secara modern," ujar koordinator acara.</p>',
            ],
            [
                'title' => 'SMKN 2 Karanganyar Luncurkan Program Sekolah Ramah Lingkungan',
                'category' => 'Lingkungan',
                'excerpt' => 'Sekolah meluncurkan program baru untuk mengurangi sampah plastik dan meningkatkan penghijauan di lingkungan sekolah.',
                'content' => '<p>SMKN 2 Karanganyar resmi meluncurkan program "Green School" yang bertujuan mengurangi sampah plastik dan meningkatkan penghijauan di lingkungan sekolah.</p><p>Program ini mencakup larangan penggunaan botol plastik sekali pakai, penyediaan water station, dan penanaman 100 pohon di area sekolah.</p>',
            ],
            [
                'title' => 'Pengumuman Kelulusan Kelas XII Tahun Ajaran 2023/2024',
                'category' => 'Berita Sekolah',
                'excerpt' => 'SMKN 2 Karanganyar mengumumkan kelulusan 350 siswa kelas XII dengan tingkat kelulusan 100%.',
                'content' => '<p>SMKN 2 Karanganyar mengumumkan hasil kelulusan siswa kelas XII tahun ajaran 2023/2024. Dari 350 siswa yang mengikuti ujian, seluruhnya dinyatakan lulus dengan tingkat kelulusan 100%.</p><p>Kepala Sekolah menyampaikan rasa bangganya atas pencapaian ini dan berpesan agar para lulusan terus melanjutkan pendidikan atau memasuki dunia kerja dengan semangat.</p>',
            ],
            [
                'title' => 'Pelatihan Coding untuk Siswa: Kerjasama dengan Dicoding',
                'category' => 'Teknologi',
                'excerpt' => 'SMKN 2 Karanganyar bekerjasama dengan Dicoding untuk memberikan pelatihan coding gratis bagi siswa.',
                'content' => '<p>SMKN 2 Karanganyar menjalin kerjasama dengan platform edukasi teknologi Dicoding untuk memberikan pelatihan coding gratis bagi seluruh siswa.</p><p>Program ini mencakup pelatihan pemrograman web, mobile, dan dasar-dasar AI yang akan berlangsung selama 3 bulan.</p>',
            ],
        ];

        foreach ($sampleContents as $data) {
            $category = $categories->where('name', $data['category'])->first();
            if (!$category) continue;

            $title = $data['title'];
            $content = Content::create([
                'author_id' => $kontributors->random()->id,
                'category_id' => $category->id,
                'title' => $title,
                'slug' => Str::slug($title),
                'excerpt' => $data['excerpt'],
                'content' => $data['content'],
                'status' => ContentStatus::PUBLISHED,
                'is_featured' => rand(0, 1) === 1,
                'published_at' => now()->subDays(rand(1, 30)),
                'view_count' => rand(10, 500),
            ]);

            // Attach random topics dari kategori yang sama
            $topics = Topic::where('category_id', $category->id)->get();
            if ($topics->isNotEmpty()) {
                $content->topics()->attach(
                    $topics->random(rand(1, min(2, $topics->count())))->pluck('id')->toArray()
                );
            }
        }
    }
}