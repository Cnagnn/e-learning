# Lumina Learn — Simple E-Learning Platform

Aplikasi e-learning sederhana dengan dua area terpisah:

- **Admin** (Filament) — mengelola course, status publikasi, lesson, urutan lesson, dan upload video.
- **Student** (Blade) — melihat katalog course published, membuka detail, dan memutar video lesson.

Video disimpan di **private storage** dan hanya bisa diakses lewat route yang memeriksa sesi, role, dan status publikasi course. Pemutar video memakai HTTP Range agar bisa di-seek tanpa mengunduh seluruh file.

![Beranda Lumina Learn](docs/screenshots/home.png)

## Teknologi dan alasan pemilihan

| Teknologi | Versi yang diuji | Alasan |
| --- | --- | --- |
| Laravel | 13.45.0 | Framework wajib pada assessment. Dipakai untuk routing, Eloquent, auth/session, validasi, middleware role, dan `response()->file()` yang mendukung Range. |
| PHP | 8.6.0 | Runtime Laravel; memakai enum, typed properties, dan atribut model. |
| Filament | 5.12.5 | Panel admin siap pakai: CRUD, relation manager, tabel reorderable, dan upload FilePond dengan progress bar. Logika domain tetap berada di model, bukan di komponen UI. |
| MariaDB | 13.1.2 | Database relasional yang kompatibel dengan MySQL. Relasi course–lesson dijaga foreign key dan cascade. |
| Blade + Tailwind CSS 4 | Vite 8 | Server-rendered, tanpa overhead SPA untuk kebutuhan demo; tetap responsif dan mudah diakses. |
| PHPUnit | 12.5 | Feature test berjalan langsung terhadap MariaDB, bukan SQLite, agar perilaku database yang diuji sama dengan aplikasi. |

Tidak ada Redis, queue worker, transcoding, HLS, atau object storage. Semua fitur wajib berjalan tanpa layanan tambahan tersebut.

## Fitur

### Fitur wajib (A1)

| Fitur | Implementasi |
| --- | --- |
| Authentication | Satu guard `web` dengan kolom `users.role`. Admin diarahkan ke `/admin`, student ke `/courses`. Middleware `role` menolak akses lintas role. |
| Course management | `/admin/courses`: list, create, edit, delete. Field: judul, slug, deskripsi, status (`draft`/`published`). |
| Lesson management | Relation manager **Lesson** di halaman edit course: tambah, ubah, hapus, dan drag-and-drop untuk mengubah `position`. |
| Video upload | Filament `FileUpload` (FilePond) menyimpan ke disk privat. Progress upload tampil otomatis; batas ukuran dapat dikonfigurasi. |
| Student course view | `/courses` (katalog + pencarian), `/courses/{slug}` (detail + kurikulum), `/courses/{slug}/lessons/{id}` (pemutar video). |
| Tema tampilan | Tombol di header untuk mode **Sistem**, **Terang**, dan **Gelap**. Pilihan disimpan di `localStorage` dan diterapkan sebelum CSS dimuat agar tidak berkedip. |

### Tema tampilan

Tiga mode tersedia lewat menu tema di header:

- **Sistem** — mengikuti `prefers-color-scheme` perangkat dan berubah otomatis saat pengaturan OS berubah.
- **Terang** — palet warm paper asli.
- **Gelap** — palet hangat berbasis near-black, bukan hitam murni.

Pilihan disimpan di `localStorage` (`lumina-theme`). Skrip kecil di `<head>` menetapkan kelas `dark` sebelum stylesheet dimuat untuk mencegah flash. Warna memakai token semantik di `resources/css/app.css`; sampul course dan area video tetap gelap di kedua tema. Menu dapat dioperasikan dengan keyboard (panah, Home/End, Escape) dan memakai `role="menu"` + `menuitemradio`.

### Penanganan status video

Status lesson: `pending` → `uploading` → `ready` / `failed`.

1. Saat path video disimpan, model menandai `uploading`.
2. Hook `saved` memeriksa keberadaan file, tipe MIME dari isi file (bukan ekstensi), ukuran, dan durasi.
3. File valid menjadi `ready`; file hilang/bukan video menjadi `failed`.
4. Menghapus atau mengganti video juga menghapus file lama. Menghapus lesson/course menghapus file terkait.

Student melihat placeholder "Video belum tersedia" selama status belum `ready`.

## Prasyarat

- PHP **8.3+** dengan ekstensi `pdo_mysql`, `fileinfo`, `mbstring`, `openssl`
- Composer 2
- Node.js 20+ dan npm
- MariaDB 10.6+ (diuji pada 13.1)
- `ffprobe` **opsional** — jika tersedia, durasi video diisi otomatis; jika tidak, durasi dibiarkan kosong dan video tetap bisa diputar

## Instalasi

```bash
cd elearning

composer install
cp .env.example .env
php artisan key:generate
```

Buat database dan user (sesuaikan kredensial bila perlu):

```bash
sudo mariadb -e "
CREATE DATABASE IF NOT EXISTS elearning CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'elearning'@'127.0.0.1' IDENTIFIED BY 'elearning_dev';
CREATE USER IF NOT EXISTS 'elearning'@'localhost' IDENTIFIED BY 'elearning_dev';
GRANT ALL PRIVILEGES ON elearning.* TO 'elearning'@'127.0.0.1';
GRANT ALL PRIVILEGES ON elearning.* TO 'elearning'@'localhost';
FLUSH PRIVILEGES;"
```

Sesuaikan `.env`:

```dotenv
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=elearning
DB_USERNAME=elearning
DB_PASSWORD=elearning_dev
```

Jalankan migrasi dan data demo:

```bash
php artisan migrate --seed
```

Build aset frontend:

```bash
npm install
npm run build
```

Jalankan server:

```bash
php artisan serve --host=127.0.0.1 --port=8080
```

Buka `http://127.0.0.1:8080`.

> Untuk mereset data demo: `php artisan migrate:fresh --seed`.

## Akun demo

| Peran | URL masuk | Email | Password |
| --- | --- | --- | --- |
| Admin | `http://127.0.0.1:8080/admin/login` | `admin@lumina.test` | `password` |
| Student | `http://127.0.0.1:8080/login` | `student@lumina.test` | `password` |

Admin juga bisa masuk lewat `/login`; setelah autentikasi langsung diarahkan ke panel. Student yang mencoba membuka `/admin` mendapat **403**.

Data demo berisi 4 course (3 published, 1 draft), 17 lesson, dan 3 contoh video MP4 pendek di `database/seeders/samples/`.

## Konfigurasi

### Penyimpanan video

Default: disk `local` (privat) di `storage/app/private/lessons/videos`.

```dotenv
ELEARNING_VIDEO_DISK=local
ELEARNING_MAX_VIDEO_SIZE_KB=204800
```

Path dan disk dibaca oleh `config/elearning.php`, sehingga bisa diganti ke disk lain (misalnya S3) tanpa mengubah komponen Filament maupun controller streaming.

### Batas upload PHP

File video tidak melewati `public/`, tetapi upload tetap dibatasi konfigurasi PHP. Default lingkungan pengembangan sering hanya `2M`. Untuk video yang lebih besar, naikkan:

```ini
upload_max_filesize = 200M
post_max_size = 210M
max_execution_time = 300
```

atau jalankan server demo dengan override:

```bash
php -d upload_max_filesize=200M -d post_max_size=210M artisan serve --port=8080
```

Batas di sisi aplikasi diatur `ELEARNING_MAX_VIDEO_SIZE_KB` (default 200 MB). Pastikan `post_max_size` lebih besar dari batas aplikasi.

### `APP_URL`

`APP_URL` memengaruhi URL yang dihasilkan `route()`. Untuk demo di port 8080:

```dotenv
APP_URL=http://127.0.0.1:8080
```

## Pengujian

Test memakai database MariaDB terpisah `elearning_test` (lihat `phpunit.xml`), sehingga tidak menghapus data demo.

```bash
sudo mariadb -e "
CREATE DATABASE IF NOT EXISTS elearning_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON elearning_test.* TO 'elearning'@'127.0.0.1';
GRANT ALL PRIVILEGES ON elearning_test.* TO 'elearning'@'localhost';
FLUSH PRIVILEGES;"

php artisan test
```

Hasil terakhir:

```text
Tests:    46 passed (111 assertions)
Duration: ~3.6s
Database: MariaDB 13.1 (elearning_test)
```

Cakupan test:

- login student/admin, redirect sesuai role, kredensial salah, logout, guest diarahkan ke login;
- student ditolak dari panel admin;
- katalog hanya menampilkan course published, pencarian judul/deskripsi, wildcard LIKE (`%`, `_`) diperlakukan literal, course draft 404 untuk student;
- ringkasan beranda menghitung seluruh course/lesson published, bukan hanya tiga course yang ditampilkan;
- total durasi course tetap benar melewati satu jam (`1:01:01`);
- admin dapat membuka preview course draft;
- lesson harus milik course pada URL (scoped binding);
- lesson tanpa video menampilkan placeholder;
- video: guest ditolak, student hanya bisa memutar video course published, admin bisa memutar draft, lesson tanpa file 404, response mendukung Range;
- siklus status video: ready, failed (file bukan video), failed (file hilang), kembali pending saat video dihapus;
- metadata video tidak dipindai ulang saat field lain berubah;
- penggantian video menghapus file lama; penghapusan lesson/course menghapus file;
- pembuatan course lewat komponen Filament (Livewire);
- pesan error login terhubung ke field lewat `aria-describedby`; kegagalan video menampilkan fallback dengan tombol "Coba lagi";
- markup toggle tema (tiga mode) tampil di beranda dan login, dan skrip tema dimuat sebelum CSS.

## Struktur proyek

```text
app/
  Enums/                     UserRole, CourseStatus, LessonStatus
  Filament/Resources/Courses/ CourseResource, form, table, lesson relation manager
  Filament/Widgets/          CourseStats
  Http/Controllers/          Auth, Course, Lesson, LessonVideo, Home
  Http/Middleware/           EnsureUserHasRole
  Models/                    Course, Lesson, User
config/elearning.php         disk, direktori, batas upload video
database/seeders/            DemoSeeder + sample MP4
docs/system-design.md        arsitektur, ERD, sequence diagram, keputusan UI/UX
resources/views/             layout, home, auth, courses, lessons, error pages
resources/css/app.css        token warna, tipografi, komponen Tailwind 4
routes/web.php               route student, auth, dan streaming video
tests/Feature/               test auth, katalog, video, model, Filament
```

## Dokumentasi desain

- [`docs/system-design.md`](docs/system-design.md) — komponen sistem, alur data, ERD, sequence diagram pengelolaan course/lesson dan pemutaran video, keputusan UI/UX, asumsi, dan keterbatasan.
- [`docs/screenshots/`](docs/screenshots/) — tangkapan layar beranda, login, katalog, detail course, pemutar video (desktop + mobile), dan panel admin.

## Asumsi

- Satu user memiliki satu role: `admin` atau `student`.
- Semua student dapat mengakses semua course published; tidak ada enrollment, pembayaran, atau progress tracking karena tidak diminta brief.
- Course draft tidak terlihat student, tetapi admin dapat membuka pratinjau lewat UI student.
- Video disimpan privat dan dikirim melalui aplikasi. Ini cukup untuk demo; produksi berskala besar sebaiknya memakai object storage + signed URL/CDN.
- Upload berjalan sinkron dalam request Filament; FilePond menampilkan progress di browser.
- Metadata video dihitung setelah file tersimpan. `ffprobe` opsional.
- Akun student disediakan lewat seeder/tinker; belum ada halaman manajemen user karena di luar fitur wajib.

## Keterbatasan

- Tidak ada transcoding, HLS, atau adaptive bitrate. Format yang diputar bergantung pada dukungan browser (MP4/H.264 paling aman).
- Tidak ada queue/background processing; verifikasi metadata berjalan di request upload.
- Tidak ada registrasi mandiri, reset password, verifikasi email, atau manajemen user di panel.
- Streaming video melalui PHP cocok untuk demo/skala kecil; belum dioptimalkan untuk banyak penonton simultan.
- Katalog belum dipaginasi (data demo kecil).
- UI hanya tersedia dalam Bahasa Indonesia; belum ada pemilih bahasa.
- Panel admin memakai bahasa Inggris untuk label bawaan Filament yang tidak dioverride.
- Contoh video adalah klip 8 detik yang dihasilkan untuk demo, bukan materi kursus sebenarnya.

## Keamanan

- Video tidak berada di `public/`; akses langsung ke file tidak tersedia.
- Route video memerlukan autentikasi dan memeriksa role serta status publikasi course.
- Student tidak dapat mengakses panel admin (`canAccessPanel` + middleware role).
- Upload dibatasi tipe MIME dan ukuran; nama file asli disimpan terpisah dari path acak.
- Login dibatasi `throttle:6,1` untuk mengurangi brute force.
