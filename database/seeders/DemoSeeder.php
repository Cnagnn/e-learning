<?php

namespace Database\Seeders;

use App\Enums\CourseStatus;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Rani Prameswari',
            'email' => 'admin@lumina.test',
        ]);

        User::factory()->student()->create([
            'name' => 'Bagas Pratama',
            'email' => 'student@lumina.test',
        ]);

        $catalogue = [
            [
                'title' => 'Dasar Pemrograman Web untuk Pemula',
                'slug' => 'dasar-pemrograman-web',
                'description' => 'Mulai perjalanan menjadi web developer: menyusun halaman dengan HTML, menghiasnya dengan CSS, lalu mempublikasikannya. Dirancang untuk kamu yang belum pernah menulis kode.',
                'status' => CourseStatus::Published,
                'sample' => 'web.mp4',
                'lessons' => [
                    ['Menyiapkan Lingkungan Kerja', 'Memasang editor, mengenal struktur folder proyek, dan menjalankan halaman pertama di browser.'],
                    ['HTML Pertama: Struktur Halaman', 'Mengenal tag, elemen, dan kerangka dasar yang dipakai setiap halaman web.'],
                    ['Teks, Tautan, dan Gambar', 'Menyusun konten yang mudah dibaca dan menghubungkan halaman satu ke halaman lain.'],
                    ['CSS Dasar: Warna dan Tipografi', 'Menghubungkan stylesheet dan mengatur warna, ukuran, serta jarak teks.'],
                    ['Layout dengan Flexbox', 'Menyusun kolom dan kartu yang tetap rapi di layar kecil maupun besar.'],
                    ['Mempublikasikan Situs', 'Langkah terakhir: memeriksa hasil kerja dan menaruhnya di hosting sederhana.'],
                ],
            ],
            [
                'title' => 'Desain Antarmuka untuk Pemula',
                'slug' => 'desain-antarmuka',
                'description' => 'Belajar mengambil keputusan visual yang masuk akal: tipografi, warna, grid, dan komponen. Fokus pada alasan di balik setiap pilihan, bukan sekadar mengikuti tren.',
                'status' => CourseStatus::Published,
                'sample' => 'design.mp4',
                'lessons' => [
                    ['Prinsip Visual yang Bekerja', 'Hierarki, keseimbangan, dan kontras sebagai fondasi tampilan yang mudah dipahami.'],
                    ['Tipografi dan Warna', 'Memilih pasangan huruf dan palet warna yang konsisten dengan identitas produk.'],
                    ['Sistem Grid dan Spasi', 'Membangun ritme vertikal dan horizontal agar halaman terasa tenang.'],
                    ['Merancang Komponen', 'Menyusun tombol, kartu, dan formulir yang dapat dipakai berulang.'],
                    ['Dari Wireframe ke Prototipe', 'Mengubah sketsa sederhana menjadi alur yang bisa diuji ke pengguna.'],
                ],
            ],
            [
                'title' => 'Mengenal Basis Data Relasional',
                'slug' => 'basis-data-relasional',
                'description' => 'Pahami cara aplikasi menyimpan data: tabel, relasi, dan query dasar. Contoh memakai MariaDB, tetapi konsepnya berlaku untuk sistem relasional lain.',
                'status' => CourseStatus::Published,
                'sample' => 'database.mp4',
                'lessons' => [
                    ['Tabel, Baris, dan Kolom', 'Membaca struktur tabel dan memahami tipe data yang paling sering dipakai.'],
                    ['Relasi Antar Tabel', 'One-to-many dan foreign key, dengan contoh course dan lesson.'],
                    ['Query SELECT Pertama', 'Mengambil, memfilter, dan mengurutkan data tanpa menyalin seluruh tabel.'],
                    ['Normalisasi Tanpa Rumit', 'Menghindari data ganda dan menjaga konsistensi sejak awal. Video menyusul.', false],
                ],
            ],
            [
                'title' => 'Public Speaking untuk Profesional',
                'slug' => 'public-speaking',
                'description' => 'Materi pendamping untuk sesi presentasi internal. Masih dalam penyusunan dan belum tampil di katalog student.',
                'status' => CourseStatus::Draft,
                'sample' => null,
                'lessons' => [
                    ['Menyusun Pesan Utama', 'Menentukan satu gagasan yang harus diingat audiens setelah presentasi.'],
                    ['Mengelola Gugup di Depan Audiens', 'Teknik pernapasan dan persiapan yang membuat rasa gugup lebih terkelola.'],
                ],
            ],
        ];

        foreach ($catalogue as $entry) {
            $course = Course::create([
                'title' => $entry['title'],
                'slug' => $entry['slug'],
                'description' => $entry['description'],
                'status' => $entry['status'],
            ]);

            foreach ($entry['lessons'] as $index => $lesson) {
                [$title, $description] = $lesson;
                $hasVideo = $lesson[2] ?? ($entry['sample'] !== null);

                $videoPath = null;
                $originalName = null;

                if ($hasVideo) {
                    $videoPath = 'lessons/videos/'.$course->slug.'-'.($index + 1).'.mp4';
                    $originalName = Str::slug($title).'.mp4';

                    Storage::disk(Lesson::videoDisk())->put(
                        $videoPath,
                        file_get_contents(database_path('seeders/samples/'.$entry['sample'])),
                    );
                }

                Lesson::create([
                    'course_id' => $course->id,
                    'title' => $title,
                    'description' => $description,
                    'video_path' => $videoPath,
                    'video_original_name' => $originalName,
                    'position' => $index + 1,
                ]);
            }
        }
    }
}
