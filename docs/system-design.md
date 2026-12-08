# System Design — Lumina Learn

Dokumen ini menjelaskan komponen sistem, model data, alur utama, dan keputusan UI/UX. Fokusnya adalah alasan di balik rancangan, bukan pengulangan kode.

## 1. Ringkasan arsitektur

Aplikasi adalah monolit Laravel dengan dua antarmuka:

- **Panel admin** — Filament 5 (Livewire) di `/admin`, dilindungi `canAccessPanel()`.
- **Area student** — Blade server-rendered di `/courses`, dilindungi middleware `auth` + `role:student,admin`.

Video tidak disajikan sebagai file publik. File berada di disk privat, dan browser meminta video lewat route `GET /lessons/{lesson}/video` yang memeriksa otorisasi sebelum mengirim response.

```mermaid
flowchart LR
    B[Browser admin / student] -->|HTTP| R[Laravel router]

    subgraph App[Laravel application]
        R --> M[auth + role middleware]
        M --> F[Filament panel /admin]
        M --> S[Student controllers]
        M --> V[LessonVideoController]

        F --> FU[FileUpload FilePond]
        F --> ORM[Eloquent models]
        S --> ORM
        V --> ORM

        ORM --> ST[(Private disk\nstorage/app/private)]
        FU --> ST
        V --> ST
    end

    ORM --> DB[(MariaDB)]
```

### Komponen utama

| Komponen | Tanggung jawab |
| --- | --- |
| `AuthController` | Login/logout student dan admin, redirect berdasarkan role, throttle login. |
| `EnsureUserHasRole` | Middleware alias `role`; menolak user yang role-nya tidak diizinkan. |
| `CourseResource` + `LessonsRelationManager` | CRUD course dan lesson, upload video, reorder posisi lesson. |
| `Course` / `Lesson` | Aturan domain: scope published, posisi otomatis, siklus status video, pembersihan file. |
| `LessonVideoController` | Otorisasi streaming dan pengiriman file privat dengan dukungan HTTP Range. |
| Blade views | Katalog, detail course, pemutar lesson, halaman error 403/404. |
| `CourseStats` | Ringkasan jumlah course dan lesson di dashboard admin. |

### Alur data singkat

1. Admin menulis course/lesson melalui Filament (Livewire).
2. Eloquent memvalidasi dan menyimpan data ke MariaDB.
3. File video diunggah FilePond ke disk privat; path disimpan di `lessons.video_path`.
4. Hook model memverifikasi file dan mengisi MIME, ukuran, durasi, serta status.
5. Student meminta halaman lesson; Blade merender `<video>` dengan `src` ke route streaming.
6. Route streaming memeriksa sesi, role, status course, status video, dan keberadaan file, lalu mengirim file dengan `BinaryFileResponse`.

## 2. Model data / ERD

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "admin | student"
        timestamp created_at
        timestamp updated_at
    }

    COURSES {
        bigint id PK
        string title
        string slug UK
        text description
        string status "draft | published"
        timestamp created_at
        timestamp updated_at
    }

    LESSONS {
        bigint id PK
        bigint course_id FK
        string title
        text description
        string video_path
        string video_original_name
        string video_mime
        bigint video_size
        int duration_seconds
        string video_status "pending | uploading | ready | failed"
        int position
        timestamp created_at
        timestamp updated_at
    }

    COURSES ||--o{ LESSONS : "memiliki, cascade delete"
```

Catatan:

- `users.role` disimpan sebagai string dan di-cast ke enum `UserRole`; tidak ada tabel role/permission terpisah karena hanya ada dua peran.
- `courses.slug` unik dan dipakai sebagai route key (`/courses/{course:slug}`).
- `lessons.position` diurutkan ascending. Saat lesson baru dibuat tanpa posisi, model mengisi `max(position) + 1`.
- `lessons.video_status` adalah state machine sederhana: `pending`, `uploading`, `ready`, `failed`.
- Foreign key `course_id` memakai `cascadeOnDelete`. Model `Course` juga menghapus lesson satu per satu agar file privat ikut terhapus (cascade database saja akan meninggalkan orphan file).
- Tidak ada relasi user–course karena brief tidak meminta enrollment; semua student dapat melihat semua course published.

### State machine status video

```mermaid
stateDiagram-v2
    [*] --> pending: lesson dibuat tanpa video
    pending --> uploading: path video disimpan
    uploading --> ready: file ada + MIME video valid
    uploading --> failed: file hilang / bukan video
    failed --> uploading: admin mengganti file
    ready --> uploading: admin mengganti file
    ready --> pending: video dihapus
    failed --> pending: video dihapus
```

Status `uploading` dipakai sebagai penanda "path sudah tercatat, metadata belum terverifikasi". Verifikasi berjalan sinkron setelah penyimpanan; tidak ada queue.

## 3. Sequence diagram

### 3.1 Admin mengelola course dan lesson

```mermaid
sequenceDiagram
    actor Admin
    participant Panel as Filament / Livewire
    participant Model as Course / Lesson
    participant DB as MariaDB
    participant Disk as Private disk

    Admin->>Panel: Buat / ubah course
    Panel->>Model: validasi + simpan
    Model->>DB: INSERT / UPDATE courses
    DB-->>Panel: record tersimpan

    Admin->>Panel: Tambah lesson + pilih video
    Panel->>Disk: upload FilePond (progress di browser)
    Disk-->>Panel: path file
    Panel->>Model: simpan lesson (video_path)
    Model->>DB: INSERT lessons (status=uploading)
    Model->>Disk: cek file, baca MIME/ukuran
    Model->>Model: ffprobe durasi (opsional)
    Model->>DB: UPDATE status=ready/failed + metadata
    Panel-->>Admin: tabel lesson diperbarui

    Admin->>Panel: drag-and-drop urutan lesson
    Panel->>DB: UPDATE lessons.position
    Panel-->>Admin: urutan baru tampil
```

### 3.2 Student memutar video

```mermaid
sequenceDiagram
    actor Student
    participant Web as Laravel web
    participant DB as MariaDB
    participant Disk as Private disk
    participant Browser as Browser video player

    Student->>Web: GET /courses/{slug}/lessons/{id}
    Web->>Web: auth + role + cek course published
    Web->>DB: ambil course + lessons terurut
    Web-->>Student: HTML halaman lesson + <video src="/lessons/{id}/video">

    Browser->>Web: GET /lessons/{id}/video (Range: bytes=...)
    Web->>Web: auth + role + cek course published
    Web->>DB: ambil lesson + status video
    Web->>Disk: cek file ada
    Disk-->>Web: path file
    Web-->>Browser: 206 Partial Content + Accept-Ranges
    Browser->>Browser: putar / seek video
```

Jika student meminta video dari course draft, atau lesson belum `ready`, route mengembalikan **404** (bukan membocorkan keberadaan resource).

## 4. Keputusan teknis

| Keputusan | Alasan |
| --- | --- |
| Filament untuk admin, Blade untuk student | CRUD/reorder/upload admin mendapat UI matang tanpa membangun ulang; area student tetap ringan dan sepenuhnya dikontrol untuk branding. |
| Satu guard + kolom role | Kebutuhan hanya dua peran. Guard terpisah menambah kompleksitas session tanpa manfaat. |
| Video di disk privat + route streaming | Memenuhi syarat otorisasi video. `response()->file()` mendukung Range sehingga seek berfungsi tanpa transcoding/HLS. |
| Status video di tabel lesson | State terlihat langsung di panel dan halaman student; tidak perlu tabel job terpisah karena verifikasi sinkron. |
| MIME dari isi file (`finfo`) | Ekstensi `.mp4` bisa dipalsukan; pemeriksaan isi membuat file non-video ditandai `failed`. |
| Reorder memakai `position` integer | Sederhana, mudah dipahami, dan cukup untuk jumlah lesson per course. |
| Cover course memakai gradient CSS deterministik | Tidak perlu aset gambar; katalog tetap terasa dirancang dan konsisten. |

## 5. Keputusan UI/UX

### Arah visual

- Palet **warm paper** (`#f6f3ec`) dengan teks **ink** (`#191b1f`), aksen cobalt, clay, dan moss. Tujuannya terasa seperti materi belajar tercetak, bukan dashboard SaaS generik.
- **Instrument Sans** untuk UI, aksen **serif italic** untuk angka dan kutipan. Hierarki dibangun lewat ukuran, spasi, dan garis tipis, bukan bayangan tebal.
- Cover course berupa bidang gelap dengan gradient dan nomor besar; tidak memakai foto stok agar tidak ada dependensi aset dan tetap konsisten.

### Tema terang dan gelap

- Toggle di header menyediakan tiga mode: **Sistem**, **Terang**, dan **Gelap**. Mode Sistem membaca `prefers-color-scheme` dan ikut berubah saat pengaturan perangkat berubah.
- Warna didefinisikan sebagai token semantik (`paper`, `panel`, `ink`, `muted`, `line`, plus aksen) di `resources/css/app.css`. Kelas `dark` pada `<html>` menukar nilai token, sehingga komponen tidak perlu ditulis dua kali.
- `night` dan `cream` sengaja tidak berubah: sampul course dan area video tetap gelap di kedua tema agar video dan nomor besar tetap terbaca.
- Pilihan disimpan di `localStorage`; skrip pra-render di `<head>` menerapkan tema sebelum stylesheet dimuat untuk menghindari flash.
- Menu memakai `role="menu"` dengan item `menuitemradio`, navigasi panah/Home/End, Escape untuk menutup, dan mengembalikan fokus ke tombol.

### Halaman yang diimplementasikan

| Halaman | Keputusan |
| --- | --- |
| Beranda | Menjelaskan alur admin → student → video privat, menampilkan ringkasan katalog. Guest diarahkan untuk masuk. |
| Login | Satu halaman untuk student; panel admin punya halaman login Filament sendiri. Akun demo terlihat jelas. |
| Katalog | Kartu course dengan jumlah lesson, total durasi, pencarian judul/deskripsi, empty state yang jelas. |
| Detail course | Ringkasan (jumlah lesson, durasi, status, akses video) dan daftar kurikulum berurutan. Admin melihat banner pratinjau untuk course draft. |
| Pemutar lesson | Video besar, metadata, navigasi sebelumnya/berikutnya, sidebar kurikulum yang menandai lesson aktif (`aria-current="page"`). |
| Error 403/404 | Bahasa manusia, jalur keluar yang jelas; 404 juga dipakai untuk course draft agar tidak membocorkan data. |

### Responsif dan aksesibilitas

- Layout satu kolom di mobile; sidebar kurikulum turun ke bawah pada layar kecil.
- Tidak ada horizontal overflow pada 320 px dan 390 px (diperiksa di beranda, login, katalog, detail course, dan lesson).
- Skip link "Lewati ke konten", label form eksplisit, fokus terlihat, status video tidak hanya dibedakan warna (ada teks label), dan tombol memiliki nama aksesibel.
- Menu tema berada di header pada semua halaman, termasuk login; target sentuh 36 px dan menu tetap berada di dalam viewport 390 px.
- Pesan error login dihubungkan ke field terkait dengan `aria-describedby`; kegagalan pemutaran video menampilkan fallback teks dan tombol "Coba lagi".
- Kontras teks error, banner draft, dan badge status diverifikasi manual pada kedua tema: minimum 5,6:1 (light) dan 8,1:1 (dark), memenuhi WCAG AA untuk teks normal. Audit axe/Pa11y menyeluruh belum dijalankan.
- Pemutar video memakai kontrol native browser; `preload="metadata"` agar halaman tidak mengunduh seluruh file.

### Screenshot

- [Beranda](screenshots/home.png)
- [Login](screenshots/login.png)
- [Katalog](screenshots/catalog.png)
- [Detail course](screenshots/course-detail.png)
- [Pemutar lesson](screenshots/lesson-player.png)
- [Pemutar lesson — mobile](screenshots/lesson-player-mobile.png)
- [Panel admin — course](screenshots/admin-courses.png)
- [Panel admin — edit course + lesson](screenshots/admin-course-edit.png)
- [Tema terang — beranda](screenshots/theme-light-home.png)
- [Tema gelap — beranda](screenshots/theme-dark-home.png)
- [Tema gelap — katalog](screenshots/theme-dark-catalog.png)
- [Tema gelap — pemutar lesson](screenshots/theme-dark-lesson.png)
- [Menu tema — mobile](screenshots/theme-dark-menu-mobile.png)

## 6. Otorisasi

| Aksi | Guest | Student | Admin |
| --- | --- | --- | --- |
| `/login` | ya | redirect | redirect |
| `/courses` | redirect login | ya | ya |
| `/courses/{slug}` published | redirect | ya | ya |
| `/courses/{slug}` draft | redirect | 404 | ya (pratinjau) |
| `/lessons/{id}/video` published | redirect | ya | ya |
| `/lessons/{id}/video` draft | redirect | 404 | ya |
| `/admin` | redirect admin login | 403 | ya |

Admin dapat melihat area student untuk keperluan pratinjau; student tidak dapat membuka panel admin.

## 7. Asumsi dan keterbatasan

Asumsi dan daftar keterbatasan lengkap ada di [README](../README.md#asumsi) dan [README](../README.md#keterbatasan). Ringkasnya:

- Satu role per user; belum ada enrollment/progress tracking.
- Verifikasi video berjalan sinkron, tanpa queue/transcoding/HLS.
- Streaming lewat PHP ditujukan untuk demo/skala kecil.
- Akun student belum dikelola dari panel; data demo disediakan seeder.
