# Beranda Siswa & Pelacakan Progres Membaca

- **Status:** `Done`
- **Priority:** `High`
- **Start date:** `11/26/2026`
- **End date:** `12/01/2026`
- **Start value:** `100` | **End value:** `100` | **Progress:** `100%`

---

## Objective
Menampilkan pusat navigasi siswa berisi carousel banner kegiatan sekolah, grafik lingkaran dan bar progres membaca 12 bab materi (Kelas 10 & Kelas 11), serta pintasan cepat menuju evaluasi CBT, materi, dan portofolio.

---

## Acceptance Criteria
- [x] Carousel menampilkan 4 foto kegiatan dengan kontrol tombol panah kiri/kanan, dots indikator, dan dimensi eksplisit (`fetchpriority="high"` di slide 1).
- [x] Grafik lingkaran SVG dan rincian daftar bab otomatis menyesuaikan tab aktif (`Kelas 10` atau `Kelas 11`).
- [x] Status "Sudah Dibaca" beserta waktu relatif (`diffForHumans()`) tampil otomatis untuk setiap bab yang sudah dibuka siswa.
- [x] Navbar mendukung tampilan desktop dan menu hamburger responsif di perangkat mobile.
- **Out of scope:** Edit banner kegiatan dinamis dari halaman admin (gambar bersifat aset statis di `public/images/kegiatan-*.jpg`).

---

## Table
- **Table name:** `reading_progress`
- **Model:** `App\Models\ReadingProgress`
- **Migration:** `2026_11_29_000002_create_reading_progress_table.php`
- **Relasi:** `ReadingProgress belongsTo User`, `User hasMany ReadingProgress`

| Kolom | Tipe | Null | Default | Keterangan |
| :--- | :--- | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary key |
| `user_id` | `BIGINT UNSIGNED` | Tidak | - | Foreign key ke `users.id` (`cascadeOnDelete`) |
| `kelas` | `TINYINT UNSIGNED` | Tidak | - | Tingkat kelas (`10` atau `11`) |
| `bab` | `TINYINT UNSIGNED` | Tidak | - | Nomor bab (`1` s/d `6`) |
| `is_completed` | `TINYINT(1)` | Tidak | `1` | Status selesai membaca |
| `last_read_at` | `DATETIME` | Tidak | - | Waktu terakhir bab dibuka |

- **Unique Index:** `reading_progress_user_id_kelas_bab_unique` pada kombinasi `(user_id, kelas, bab)`.

---

## Controller & Route
- **Controller:** `App\Http\Controllers\Student\BerandaController@index`

| Method | URL | Route name | Middleware |
| :--- | :--- | :--- | :--- |
| `GET` | `/beranda` | `beranda` | `auth` |

- **Validasi:** Tidak ada input form.
- **Hak akses:** Pengguna terotentikasi (`auth`).

---

## View (Blade)
- `resources/views/layout/app.blade.php` — Shell utama siswa (`navbar`, `main`, `footer`, preferensi reduksi gerak, kursor interaktif).
- `resources/views/components/navbar.blade.php` — Navigasi desktop & mobile drawer menu siswa.
- `resources/views/components/footer.blade.php` — Footer portal siswa.
- `resources/views/student/beranda.blade.php` — Carousel kegiatan, ringkasan progres lingkaran SVG, tab bab kelas 10/11, strip fokus CBT, dan 3 kartu pintasan.

---

## Flow
1. Siswa mengakses `/beranda`.
2. `BerandaController@index` mengambil seluruh record `ReadingProgress` milik `Auth::id()`, mengelompokkannya ke kelas 10 dan kelas 11, lalu menghitung persentase per kelas dan total gabungan (`totalRead / 12 * 100`).
3. Tampilan menampilkan tab default sesuai `fase_kelas` milik user (`10` atau `11`).
4. Saat siswa mengklik tab kelas, fungsi JavaScript `switchTabKelas(kelas)` memperbarui tampilan daftar bab dan animasi `stroke-dashoffset` lingkaran progres SVG secara langsung.

---

## Example
`app/Http/Controllers/Student/BerandaController.php`
```php
$userProgress = ReadingProgress::where('user_id', $user->id)->get();

$readBabKelas10 = $userProgress->where('kelas', 10)->keyBy('bab');
$readBabKelas11 = $userProgress->where('kelas', 11)->keyBy('bab');

$countRead10 = $readBabKelas10->count();
$percent10 = round(($countRead10 / 6) * 100);
```

---

## Edge Cases
- **Siswa baru tanpa riwayat membaca (`0` bab):** Menampilkan `0%` dengan label seluruh bab `"Belum dipelajari"` tanpa error pembagian nol.
- **Gambar avatar di navbar gagal dimuat:** Fallback `onerror` otomatis menampilkan inisial 2 huruf nama (`Auth::user()->initials`).

---

## Testing
- [x] Progres 0/12 bab tampil benar untuk pengguna baru.
- [x] Membuka salah satu bab materi otomatis memperbarui daftar bab di beranda menjadi "Sudah Dibaca".
- [x] Perpindahan tab Kelas 10 dan Kelas 11 mengubah persentase dan rincian bab secara akurat.
- [x] Navigasi keyboard (`Tab`) memperlihatkan *focus ring* pada tombol kontrol dan hamburger menu mobile berfungsi normal.

---

## Deployment
- [x] `php artisan migrate` (`2026_11_29_000002_create_reading_progress_table.php`)
- [x] `php artisan db:seed --class=ReadingProgressSeeder` (opsional untuk data contoh)
- [x] Pastikan gambar `public/images/kegiatan-1.jpg` s/d `kegiatan-4.jpg` tersedia.
- **Rollback:** `php artisan migrate:rollback --step=1`.

---

## Changelog & Catatan
- **2026-11-29:** Pemindahan `DashboardController` ke `Student\BerandaController` untuk penamaan struktur yang konsisten, serta penambahan pelacakan progres membaca.
- **2026-12-01:** Penerapan Anti-Slop (menambah mobile drawer, `aria-label`, dimensi gambar LCP `fetchpriority="high"`, meniadakan panah dekoratif, orb blur, dan kartu seragam 4 kolom; menghapus label Fase E/F).

---

## Definition of Done
- [x] Seluruh acceptance criteria terpenuhi.
- [x] Rute `beranda` dan view `student/beranda.blade.php` terkompilasi bersih.
- [x] Engineering Docs diperbarui.
