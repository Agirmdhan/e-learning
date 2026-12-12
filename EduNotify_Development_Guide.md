# EduNotify --- Dokumen Pengembangan E-Learning (MVP)

**Versi:** 1.0\
**Status:** Draft rancangan awal\
**Fokus:** Pengembangan aplikasi e-learning terlebih dahulu\
**Stack yang direncanakan:** Laravel 13, Blade, Tailwind CSS, MySQL

------------------------------------------------------------------------

## 1. Ringkasan Proyek

EduNotify adalah aplikasi Learning Management System (LMS) berbasis web
yang dikembangkan secara mandiri menggunakan Laravel. Aplikasi ini
mengadaptasi pola antarmuka LMS seperti Moodle, dengan fokus awal pada
kebutuhan inti pembelajaran: pengelolaan pengguna, mata kuliah, materi,
tugas, pengumpulan tugas, penilaian, pengumuman, dan kalender akademik
sederhana.

Pada tahap MVP, prioritasnya adalah membuat alur e-learning berfungsi
dengan baik. Integrasi Telegram merupakan pengembangan lanjutan dan
**bukan bagian dari pekerjaan awal**.

### Tujuan MVP

1.  Menyediakan tempat terpusat bagi dosen untuk mengelola kelas dan
    kegiatan pembelajaran.
2.  Memungkinkan mahasiswa mengakses mata kuliah, materi, tugas, dan
    pengumuman.
3.  Mendukung pengumpulan tugas secara daring.
4.  Memungkinkan dosen memeriksa tugas serta memberikan nilai dan
    feedback.
5.  Menampilkan informasi deadline dan aktivitas akademik secara jelas.
6.  Menyediakan fondasi aplikasi yang aman dan mudah dikembangkan.

## 2. Prinsip dan Batasan Pengembangan

-   Bangun aplikasi sendiri menggunakan Laravel; jangan menjadikan
    WordPress atau Moodle sebagai fondasi.
-   Gunakan Blade dan Tailwind CSS untuk antarmuka awal. React/Vue tidak
    diperlukan untuk MVP.
-   Gunakan MySQL sebagai basis data.
-   Terapkan tiga role: administrator, dosen, dan mahasiswa.
-   Terapkan otorisasi di backend, bukan hanya menyembunyikan menu di
    frontend.
-   Buat desain responsif untuk desktop dan perangkat mobile.
-   Simpan file unggahan pada storage yang tidak dapat diakses secara
    publik secara langsung; akses file melalui pemeriksaan otorisasi.
-   Kembangkan fitur secara bertahap dan uji setiap alur sebelum
    melanjutkan.
-   Jangan memasukkan fitur kuis, forum diskusi, video conference,
    badge, atau sertifikat ke MVP.
-   Telegram Bot, pengiriman pesan, dan reminder otomatis ditunda sampai
    alur e-learning inti stabil.

## 3. Pengguna dan Hak Akses

### 3.1 Administrator

Administrator mengelola data dasar dan konfigurasi operasional aplikasi.

Hak akses: - Melihat dashboard administrator. - Membuat, melihat,
mengubah, dan menonaktifkan akun pengguna. - Menetapkan role pengguna. -
Mengelola data mata kuliah. - Menetapkan dosen pengampu. - Mengelola
keanggotaan mahasiswa pada mata kuliah. - Melihat data dan aktivitas
pembelajaran untuk kebutuhan administrasi.

Administrator tidak otomatis menjadi dosen pada suatu mata kuliah. Jika
administrator juga perlu mengajar, akun dan penugasan dosennya harus
diberikan secara eksplisit.

### 3.2 Dosen

Hak akses: - Melihat dashboard dosen. - Melihat mata kuliah yang
ditugaskan kepadanya. - Mengelola materi pada mata kuliah yang diampu. -
Membuat dan mengelola tugas. - Melihat pengumpulan tugas mahasiswa. -
Memberikan nilai dan feedback. - Membuat pengumuman untuk mata kuliah
yang diampu.

Dosen hanya boleh mengelola data pembelajaran pada mata kuliah yang
menjadi tanggung jawabnya.

### 3.3 Mahasiswa

Hak akses: - Melihat dashboard mahasiswa. - Melihat mata kuliah tempat
dirinya terdaftar. - Membuka dan mengunduh materi. - Melihat tugas dan
deadline. - Mengumpulkan atau memperbarui pengumpulan tugas sesuai
aturan. - Melihat status, nilai, dan feedback miliknya. - Melihat
pengumuman dan kalender yang relevan.

Mahasiswa tidak boleh melihat pengumpulan, nilai, atau feedback milik
mahasiswa lain.

## 4. Ruang Lingkup Fitur MVP

  -----------------------------------------------------------------------
  Modul                   Kemampuan utama         Prioritas
  ----------------------- ----------------------- -----------------------
  Authentication          Login, logout, sesi     P0
                          pengguna                

  Role & Authorization    Hak akses admin, dosen, P0
                          mahasiswa               

  Dashboard               Ringkasan berbeda       P0
                          berdasarkan role        

  User Management         CRUD dan pengaktifan    P0
                          akun                    

  Course Management       CRUD mata kuliah        P0

  Course Enrollment       Mengelola dosen dan     P0
                          mahasiswa pada kelas    

  Learning Materials      Unggah, daftar, unduh   P0
                          materi                  

  Assignments             Membuat tugas dan       P0
                          deadline                

  Submissions             Pengumpulan tugas       P0
                          mahasiswa               

  Grading                 Nilai dan feedback      P0
                          dosen                   

  Announcements           Pengumuman per mata     P1
                          kuliah                  

  Calendar / Upcoming     Tampilan deadline dan   P1
  Events                  tanggal penting         

  Telegram Integration    Bot dan notifikasi      Ditunda
                          otomatis                

  Quiz, forum, video      Fitur pembelajaran      Di luar MVP
  conference              lanjutan                
  -----------------------------------------------------------------------

**P0** berarti harus tersedia agar alur e-learning utama dapat
digunakan. **P1** berarti dikerjakan setelah alur P0 stabil.

## 5. Struktur Antarmuka

Gunakan pola dashboard yang terinspirasi dari referensi Moodle: navigasi
di sisi kiri, konten utama di tengah, dan panel informasi tambahan di
sisi kanan pada layar lebar.

### 5.1 Navigasi utama

Menu yang dapat ditampilkan sesuai role: - Dashboard - Site Home -
Calendar - My Courses - Profil / Pengaturan akun - Logout

Daftar mata kuliah dapat ditampilkan sebagai submenu atau bagian My
Courses.

### 5.2 Dashboard mahasiswa

Komponen yang disarankan: - Recently Accessed Courses. - Course
Overview. - Daftar tugas yang belum dikumpulkan. - Deadline terdekat. -
Pengumuman terbaru. - Kalender dan Upcoming Events.

### 5.3 Dashboard dosen

Komponen yang disarankan: - Mata kuliah yang diampu. - Tugas aktif. -
Jumlah pengumpulan yang perlu diperiksa. - Deadline terdekat. -
Pengumuman dan aktivitas terbaru.

### 5.4 Dashboard administrator

Komponen yang disarankan: - Jumlah pengguna berdasarkan role. - Jumlah
mata kuliah aktif. - Pengelolaan pengguna. - Pengelolaan mata kuliah dan
penugasan dosen. - Ringkasan aktivitas sistem.

### 5.5 Halaman detail mata kuliah

Halaman mata kuliah menjadi pusat aktivitas pembelajaran dan minimal
memiliki bagian: - Ringkasan / deskripsi mata kuliah. - Materi
pembelajaran. - Tugas. - Pengumuman. - Daftar peserta (sesuai hak
akses).

## 6. Alur Kerja Utama

### 6.1 Persiapan kelas oleh administrator

1.  Administrator login.
2.  Administrator membuat atau memperbarui akun dosen dan mahasiswa.
3.  Administrator membuat mata kuliah.
4.  Administrator menetapkan dosen pengampu.
5.  Administrator mendaftarkan mahasiswa ke mata kuliah.
6.  Mata kuliah tampil pada dashboard dosen dan mahasiswa yang terkait.

**Keputusan yang masih perlu dikonfirmasi:** apakah pendaftaran
mahasiswa hanya dilakukan administrator, dilakukan dosen, atau mahasiswa
dapat bergabung menggunakan kode kelas. Rancangan awal mengasumsikan
administrator mengelola pendaftaran.

### 6.2 Dosen membagikan materi

1.  Dosen login.
2.  Dosen membuka mata kuliah yang diampu.
3.  Dosen membuka menu materi.
4.  Dosen mengisi judul, deskripsi, dan mengunggah file.
5.  Sistem memvalidasi file dan menyimpan metadata serta file.
6.  Materi tampil bagi mahasiswa yang terdaftar.

### 6.3 Dosen membuat tugas

1.  Dosen membuka mata kuliah.
2.  Dosen membuat tugas dengan judul dan deskripsi.
3.  Dosen menetapkan deadline.
4.  Dosen dapat menetapkan instruksi dan ketentuan file.
5.  Sistem menyimpan tugas.
6.  Tugas tampil pada halaman mata kuliah dan daftar tugas mahasiswa.

### 6.4 Mahasiswa mengumpulkan tugas

1.  Mahasiswa membuka mata kuliah.
2.  Mahasiswa membuka tugas.
3.  Mahasiswa membaca instruksi dan deadline.
4.  Mahasiswa mengunggah jawaban.
5.  Sistem memvalidasi status pendaftaran, deadline, tipe file, dan
    ukuran file.
6.  Sistem menyimpan pengumpulan dan waktu pengumpulan.
7.  Mahasiswa dapat melihat status pengumpulan.

Rancangan awal mengasumsikan pengumpulan berbentuk file. Format final
dan batas ukuran file perlu ditetapkan pada konfigurasi aplikasi.
Dukungan jawaban teks dapat ditambahkan bila diperlukan.

### 6.5 Dosen menilai tugas

1.  Dosen membuka daftar pengumpulan pada tugas.
2.  Dosen melihat detail pengumpulan mahasiswa.
3.  Dosen memberikan nilai dan feedback.
4.  Sistem menyimpan penilaian beserta identitas penilai dan waktu
    penilaian.
5.  Mahasiswa dapat melihat nilai dan feedback miliknya.

### 6.6 Pengumuman dan kalender

-   Dosen membuat pengumuman pada mata kuliah yang diampu.
-   Mahasiswa yang terdaftar dapat membaca pengumuman tersebut.
-   Kalender menampilkan deadline tugas dan tanggal penting yang
    relevan.
-   Kalender MVP dapat dimulai sebagai daftar Upcoming Events; tampilan
    kalender bulanan dapat dikembangkan setelah data dan alur dasarnya
    stabil.

## 7. Rancangan Data dan Relasi

Rancangan berikut merupakan titik awal. Nama kolom dan aturan detail
dapat disesuaikan ketika migration dibuat.

### 7.1 `users`

Menyimpan seluruh akun pengguna.

Kolom yang disarankan: - `id` - `name` - `email` (unique) - `password` -
`role` (`admin`, `lecturer`, `student`) - `is_active` -
`email_verified_at` (opsional) - `remember_token` - `created_at`,
`updated_at`

Gunakan hashing password bawaan Laravel. Jangan menyimpan password dalam
bentuk teks biasa.

### 7.2 `courses`

Menyimpan data mata kuliah.

Kolom yang disarankan: - `id` - `code` (kode mata kuliah, unique sesuai
aturan kampus) - `name` - `description` (nullable) - `semester`
(nullable) - `academic_year` (nullable) - `is_active` - `created_at`,
`updated_at`

### 7.3 `course_lecturer`

Pivot untuk dosen pengampu: - `id` - `course_id` - `user_id` -
`created_at`, `updated_at`

Tambahkan unique constraint pada kombinasi `course_id` dan `user_id`.

### 7.4 `course_user`

Pivot untuk mahasiswa yang terdaftar: - `id` - `course_id` - `user_id` -
`enrolled_at` - `created_at`, `updated_at`

Tambahkan unique constraint pada kombinasi `course_id` dan `user_id`.

### 7.5 `materials`

Menyimpan metadata materi: - `id` - `course_id` - `created_by` -
`title` - `description` (nullable) - `file_path` -
`original_file_name` - `mime_type` - `file_size` - `created_at`,
`updated_at`

File disimpan pada storage privat. Simpan path relatif, bukan URL publik
permanen.

### 7.6 `assignments`

Menyimpan tugas: - `id` - `course_id` - `created_by` - `title` -
`description` - `deadline` - `max_score` (default sesuai kebijakan
penilaian) - `allowed_file_types` atau konfigurasi validasi terkait -
`max_file_size` (sesuaikan satuan dan konvensi aplikasi) -
`is_published` - `created_at`, `updated_at`

### 7.7 `submissions`

Menyimpan pengumpulan mahasiswa: - `id` - `assignment_id` -
`student_id` - `file_path` - `original_file_name` - `mime_type` -
`file_size` - `submitted_at` - `grade` (nullable) - `feedback`
(nullable) - `graded_by` (nullable) - `graded_at` (nullable) -
`created_at`, `updated_at`

Tambahkan unique constraint pada kombinasi `assignment_id` dan
`student_id` jika hanya satu pengumpulan aktif per mahasiswa yang
diperbolehkan. Jika riwayat revisi harus disimpan, gunakan desain
submission attempts atau tabel riwayat terpisah.

### 7.8 `announcements`

Menyimpan pengumuman: - `id` - `course_id` - `created_by` - `title` -
`body` - `published_at` (nullable) - `created_at`, `updated_at`

### 7.9 Relasi konseptual

-   Satu mata kuliah dapat memiliki banyak materi.
-   Satu mata kuliah dapat memiliki banyak tugas.
-   Satu mata kuliah dapat memiliki banyak pengumuman.
-   Dosen dan mata kuliah berelasi many-to-many melalui
    `course_lecturer`.
-   Mahasiswa dan mata kuliah berelasi many-to-many melalui
    `course_user`.
-   Satu tugas dapat memiliki banyak pengumpulan.
-   Satu mahasiswa dapat memiliki banyak pengumpulan untuk tugas yang
    berbeda.

## 8. Aturan Bisnis

1.  Email pengguna harus unik.
2.  Akun nonaktif tidak dapat login.
3.  Hanya administrator yang dapat mengelola role dan akun pengguna.
4.  Dosen hanya dapat mengubah materi, tugas, dan pengumuman pada mata
    kuliah yang diampunya.
5.  Mahasiswa hanya dapat mengakses mata kuliah tempat dirinya
    terdaftar.
6.  Mahasiswa hanya dapat melihat pengumpulan, nilai, dan feedback
    miliknya sendiri.
7.  Nilai tidak boleh melebihi nilai maksimum tugas dan tidak boleh
    negatif.
8.  Sistem harus mencatat waktu pengumpulan dari server, bukan
    mempercayai waktu dari browser.
9.  Status terlambat ditentukan dengan membandingkan `submitted_at` dan
    `deadline` menggunakan zona waktu yang konsisten.
10. Zona waktu tampilan aplikasi adalah `Asia/Jakarta`; penyimpanan
    waktu sebaiknya konsisten, idealnya UTC, dengan konversi pada
    tampilan.
11. Semua aksi penting harus melalui validasi dan otorisasi backend.
12. Penghapusan data yang memiliki relasi harus ditangani dengan
    kebijakan yang jelas; pertimbangkan soft delete untuk data penting.
13. File tidak boleh dapat diunduh hanya dengan menebak URL atau path.
14. Jika tugas belum dipublikasikan, mahasiswa tidak boleh melihat atau
    mengumpulkannya.

## 9. Keamanan dan Validasi

-   Gunakan mekanisme authentication Laravel yang terpelihara.
-   Gunakan middleware, Gates, atau Policies untuk otorisasi.
-   Terapkan CSRF protection pada form web.
-   Validasi seluruh input di server.
-   Batasi tipe MIME dan ukuran file berdasarkan konfigurasi.
-   Gunakan nama file acak/UUID untuk penyimpanan; simpan nama asli
    hanya sebagai metadata.
-   Simpan file pada private storage dan sediakan download melalui
    controller yang memeriksa hak akses.
-   Jangan menerima `user_id`, role, atau nilai penilaian dari request
    tanpa pemeriksaan izin.
-   Gunakan pagination untuk daftar pengguna, materi, tugas, dan
    pengumpulan.
-   Simpan secret dan kredensial pada environment configuration; jangan
    commit `.env`.
-   Siapkan backup database dan file unggahan sebelum deployment.

## 10. Arsitektur Aplikasi

Arsitektur awal yang disarankan:

-   **Route:** memetakan URL ke controller.
-   **Middleware / Policy:** memeriksa autentikasi dan hak akses.
-   **Controller:** menangani request dan response; hindari menumpuk
    logika bisnis di controller.
-   **Model / Eloquent:** mengelola data dan relasi.
-   **Form Request:** memusatkan validasi input.
-   **Service (bila diperlukan):** menangani proses bisnis yang
    digunakan lintas controller.
-   **Blade:** merender halaman.
-   **Tailwind CSS:** styling dan layout responsif.
-   **MySQL:** menyimpan data aplikasi.
-   **Laravel Storage:** menyimpan file materi dan submission secara
    privat.

Hindari membuat abstraksi atau service berlebihan untuk fitur CRUD
sederhana. Utamakan kode yang mudah dipahami dan diuji.

## 11. Struktur Direktori yang Disarankan

Contoh struktur awal:

``` text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   ├── Lecturer/
│   │   ├── Student/
│   │   └── CourseController.php
│   ├── Middleware/
│   └── Requests/
├── Models/
├── Policies/
└── Services/

database/
├── migrations/
├── factories/
└── seeders/

resources/
└── views/
    ├── layouts/
    ├── components/
    ├── auth/
    ├── admin/
    ├── lecturer/
    ├── student/
    └── courses/

routes/
└── web.php

tests/
├── Feature/
└── Unit/
```

Struktur ini adalah pedoman, bukan aturan kaku. Gunakan struktur bawaan
Laravel selama masih jelas dan terorganisasi.

## 12. Peta Halaman dan Route Konseptual

Route final mengikuti konvensi Laravel dan dapat disesuaikan saat
implementasi.

  Area        Halaman / aksi
  ----------- -------------------------------------------
  Guest       Login
  Umum        Dashboard sesuai role
  Admin       Daftar, tambah, edit pengguna
  Admin       Daftar, tambah, edit mata kuliah
  Admin       Atur dosen dan mahasiswa pada mata kuliah
  Dosen       Daftar mata kuliah yang diampu
  Dosen       Kelola materi
  Dosen       Kelola tugas
  Dosen       Lihat dan nilai pengumpulan
  Dosen       Kelola pengumuman
  Mahasiswa   Daftar mata kuliah
  Mahasiswa   Detail mata kuliah dan materi
  Mahasiswa   Daftar/detail tugas
  Mahasiswa   Unggah pengumpulan
  Mahasiswa   Lihat nilai dan feedback
  Mahasiswa   Lihat pengumuman dan deadline

Pastikan setiap route yang mengubah data menggunakan metode HTTP yang
tepat, validasi, CSRF protection, dan otorisasi.

## 13. Tahapan Implementasi

### Fase 1 --- Fondasi Proyek

-   Buat project Laravel.
-   Konfigurasi koneksi MySQL.
-   Siapkan repository Git.
-   Implementasikan login dan logout.
-   Implementasikan role dan otorisasi.
-   Buat layout dashboard responsif untuk tiga role.

**Kriteria selesai:** pengguna dapat login, logout, dan hanya melihat
area yang sesuai dengan role-nya.

### Fase 2 --- Pengguna dan Mata Kuliah

-   CRUD pengguna.
-   CRUD mata kuliah.
-   Penugasan dosen.
-   Pendaftaran mahasiswa.
-   Tampilkan daftar mata kuliah sesuai pengguna.

**Kriteria selesai:** admin dapat menyiapkan kelas dan pengguna terkait;
dosen serta mahasiswa melihat kelas yang benar.

### Fase 3 --- Materi dan Tugas

-   CRUD materi.
-   Upload dan download materi.
-   CRUD tugas.
-   Validasi deadline dan file.

**Kriteria selesai:** dosen dapat membagikan materi/tugas dan mahasiswa
dapat mengaksesnya.

### Fase 4 --- Pengumpulan dan Penilaian

-   Upload submission.
-   Catat waktu pengumpulan.
-   Tampilkan status tepat waktu/terlambat.
-   Dosen memberikan nilai dan feedback.
-   Mahasiswa melihat hasil penilaian.

**Kriteria selesai:** satu siklus tugas dari pembuatan sampai penilaian
berjalan end-to-end.

### Fase 5 --- Pengumuman dan Kalender

-   CRUD pengumuman.
-   Tampilkan pengumuman kepada peserta kelas.
-   Tampilkan deadline terdekat.
-   Buat halaman kalender atau Upcoming Events.

**Kriteria selesai:** informasi kelas dan tenggat dapat ditemukan dengan
mudah.

### Fase 6 --- Pengujian dan Persiapan Rilis

-   Uji akses setiap role.
-   Uji validasi file.
-   Uji batas deadline.
-   Uji akses unduhan privat.
-   Uji kasus pengguna tidak terdaftar.
-   Uji tampilan desktop dan mobile.
-   Siapkan dokumentasi instalasi dan deployment.

**Kriteria selesai:** seluruh skenario utama MVP lulus pengujian dan
aplikasi siap dipasang pada server uji.

## 14. Acceptance Criteria MVP

MVP dapat dianggap siap diuji pengguna ketika:

-   [ ] Admin dapat membuat dan menonaktifkan akun.
-   [ ] Admin dapat membuat mata kuliah.
-   [ ] Admin dapat menetapkan dosen pengampu.
-   [ ] Mahasiswa dapat didaftarkan ke mata kuliah.
-   [ ] Dosen hanya melihat dan mengelola mata kuliah yang ditugaskan.
-   [ ] Mahasiswa hanya melihat mata kuliah tempat dirinya terdaftar.
-   [ ] Dosen dapat mengunggah materi.
-   [ ] Mahasiswa dapat mengunduh materi yang diizinkan.
-   [ ] Dosen dapat membuat tugas dan menetapkan deadline.
-   [ ] Mahasiswa dapat mengumpulkan tugas.
-   [ ] Sistem mencatat waktu pengumpulan dengan benar.
-   [ ] Dosen dapat memberi nilai dan feedback.
-   [ ] Mahasiswa dapat melihat nilai dan feedback miliknya.
-   [ ] Dosen dapat membuat pengumuman.
-   [ ] Mahasiswa dapat melihat pengumuman kelasnya.
-   [ ] Dashboard menampilkan informasi yang relevan berdasarkan role.
-   [ ] File privat tidak dapat diakses oleh pengguna yang tidak
    berwenang.
-   [ ] Layout dapat digunakan pada desktop dan smartphone.
-   [ ] Pengujian otorisasi dan alur utama lulus.

## 15. Keputusan yang Masih Terbuka

Jangan menganggap poin berikut sudah diputuskan. Konfirmasikan sebelum
implementasi bagian terkait.

1.  **Pendaftaran kelas:** hanya admin, dosen, atau mahasiswa melalui
    kode kelas?
2.  **Pengumpulan tugas:** file saja, teks saja, atau keduanya?
3.  **Revisi submission:** apakah mahasiswa boleh mengganti file sebelum
    deadline? Apakah riwayat revisi perlu disimpan?
4.  **Format dan ukuran file:** tipe file dan batas ukuran maksimum.
5.  **Penilaian:** skala nilai, nilai maksimum, dan apakah nilai dapat
    diubah setelah dipublikasikan?
6.  **Pengumuman:** apakah hanya dosen yang dapat membuat pengumuman
    atau admin juga?
7.  **Kalender:** apakah hanya deadline tugas atau juga jadwal
    perkuliahan?
8.  **Identitas mata kuliah:** apakah perlu semester, tahun akademik,
    kelas paralel, dan kode kelas?
9.  **Registrasi akun:** apakah akun dibuat admin atau pengguna dapat
    mendaftar sendiri?

Asumsi implementasi awal yang aman: akun dibuat administrator, admin
mengelola pendaftaran mahasiswa, pengumpulan berbentuk file, dan dosen
mengelola pengumuman mata kuliah. Asumsi ini harus dikonfirmasi sebelum
menjadi aturan final.

## 16. Di Luar Cakupan Tahap Ini

Fitur berikut sengaja ditunda: - Integrasi Telegram Bot. - Reminder
deadline otomatis. - Kuis dan bank soal. - Forum diskusi. - Video
conference. - Badge dan sertifikat. - Aplikasi mobile native. -
Integrasi dengan sistem akademik kampus.

Setelah fitur inti e-learning stabil, integrasi Telegram dapat dirancang
sebagai modul terpisah tanpa mengubah fondasi utama aplikasi.

------------------------------------------------------------------------

## Catatan untuk AI Coding Assistant / Developer

Saat mengembangkan EduNotify:

1.  Baca dokumen ini sebelum mengubah atau menambahkan fitur.
2.  Kerjakan satu fase pada satu waktu.
3.  Sebelum membuat migration, periksa model dan migration yang sudah
    ada agar tidak membuat tabel atau kolom duplikat.
4.  Jangan mengubah keputusan yang sudah dikonfirmasi tanpa menjelaskan
    dampaknya.
5.  Jika ada keputusan terbuka yang memengaruhi desain database atau
    aturan bisnis, tanyakan terlebih dahulu.
6.  Jangan mengimplementasikan Telegram pada fase e-learning inti.
7.  Buat validasi dan otorisasi server-side untuk setiap fitur.
8.  Sertakan pengujian feature untuk alur penting dan kasus akses
    terlarang.
9.  Setelah setiap fase, laporkan file yang dibuat/diubah, migration,
    cara menjalankan, hasil pengujian, dan pekerjaan berikutnya.
10. Hindari menambahkan fitur di luar MVP tanpa persetujuan.

**Dokumen ini adalah baseline pengembangan EduNotify MVP.** Perbarui
nomor versi dan bagian keputusan ketika kebutuhan telah dikonfirmasi.
