# Profil Pengguna & Portofolio Karya Siswa

- **Status:** `Done`
- **Priority:** `Medium`
- **Start date:** `11/28/2026`
- **End date:** `11/29/2026`
- **Start value:** `100` | **End value:** `100` | **Progress:** `100%`

---

## Objective
Memberikan halaman profil pribadi siswa untuk melihat biodata akademik, mengunggah atau menghapus foto profil (dengan fallback 2 huruf inisial nama), serta mengelola CRUD portofolio karya sastra dan literasi.

---

## Acceptance Criteria
- [x] Siswa dapat mengunggah foto profil baru (JPEG/PNG/JPG/WEBP maks 2MB) atau menghapus foto kembali ke avatar inisial.
- [x] Foto dan cover portofolio tersimpan pada disk `public` sekaligus tersinkronisasi agar dapat diakses pada lingkungan Windows tanpa symlink bermasalah.
- [x] Siswa dapat menambah, mengubah, dan menghapus portofolio miliknya sendiri; akses ke portofolio milik siswa lain diblokir (`403`).
- [x] Statistik menampilkan jumlah total portofolio, jumlah terverifikasi, dan rata-rata nilai karya.
- **Out of scope:** Verifikasi atau penilaian langsung portofolio oleh admin lewat halaman terpisah.

---

## Table
- **Table name:** `portfolios` (dan kolom profil pada `users`)
- **Model:** `App\Models\Portfolio`, `App\Models\User`
- **Migration:** `2026_11_28_000002_add_profile_fields_to_users_table.php`, `2026_11_28_000003_create_portfolios_table.php`
- **Relasi:** `Portfolio belongsTo User`, `User hasMany Portfolio`

| Kolom | Tipe | Null | Default | Keterangan |
| :--- | :--- | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary key portofolio |
| `user_id` | `BIGINT UNSIGNED` | Tidak | - | Foreign key ke `users.id` (`cascadeOnDelete`) |
| `judul` | `VARCHAR(255)` | Tidak | - | Judul karya / esai |
| `tingkat_kelas` | `VARCHAR(20)` | Tidak | `'Kelas 10'` | Kategori kelas (`'Kelas 10'` atau `'Kelas 11'`) |
| `deskripsi` | `TEXT` | Tidak | - | Uraian ringkas atau isi karya |
| `gambar_cover` | `VARCHAR(255)` | Ya | `NULL` | Path file gambar cover di storage |
| `status` | `VARCHAR(30)` | Tidak | `'Draft Ulasan'` | Status (`'Draft Ulasan'` atau `'Terverifikasi'`) |
| `nilai` | `TINYINT UNSIGNED` | Ya | `NULL` | Nilai angka portofolio |

---

## Controller & Route
- **Controller:** `App\Http\Controllers\Student\ProfileController` (`index`, `updatePhoto`, `removePhoto`, `storePortfolio`, `updatePortfolio`, `destroyPortfolio`)

| Method | URL | Route name | Middleware |
| :--- | :--- | :--- | :--- |
| `GET` | `/profil` | `profil` | `auth` |
| `POST` | `/profil/foto` | `profil.foto.update` | `auth` |
| `POST` | `/profil/foto/hapus` | `profil.foto.remove` | `auth` |
| `POST` | `/profil/portfolio` | `profil.portfolio.store` | `auth` |
| `PUT` | `/profil/portfolio/{portfolio}` | `profil.portfolio.update` | `auth` |
| `DELETE` | `/profil/portfolio/{portfolio}` | `profil.portfolio.destroy` | `auth` |

- **Validasi:**
  - `foto`: `required|image|mimes:jpeg,png,jpg,webp|max:2048`
  - `portfolio`: `judul` (`required|string|max:255`), `tingkat_kelas` (`required|in:Kelas 10,Kelas 11`), `deskripsi` (`required|string`), `gambar_cover` (`nullable|image|mimes:jpeg,png,jpg,webp|max:3072`).
- **Hak akses:** Pengguna login (`auth`); operasi update & delete mengecek `$portfolio->user_id === Auth::id()`.

---

## View (Blade)
- `resources/views/student/profile/index.blade.php` — Kartu biodata kiri (avatar, metadata NIS/Sekolah/Kelas/Rayon/Wali Pengajar, 3 kotak statistik), daftar kartu portofolio kanan, serta modal ubah foto & modal tambah/edit portofolio.

---

## Flow
1. Siswa membuka `/profil`; `ProfileController@index` memuat relasi `rombel`, portofolio terbaru, dan menghitung ringkasan statistik.
2. Untuk ganti foto, siswa mengklik ikon kamera $\rightarrow$ upload file $\rightarrow$ `updatePhoto` menghapus foto lama, menyimpan foto baru ke `storage/app/public/avatars` + salinan `public/storage/avatars`.
3. Untuk menambah karya, siswa mengisi modal tambah portofolio (`status` awal otomatis `'Draft Ulasan'`).
4. Edit atau hapus portofolio memeriksa kepemilikan `$portfolio->user_id !== Auth::id()` sebelum mengubah database dan menghapus gambar cover lama.

---

## Example
`routes/web.php` (Fallback penyajian file storage di Windows tanpa symlink)
```php
Route::get('/storage/{path}', function ($path) {
    $publicPath = public_path('storage/' . $path);
    if (file_exists($publicPath)) {
        return response()->file($publicPath);
    }
    $storagePath = storage_path('app/public/' . $path);
    if (file_exists($storagePath)) {
        return response()->file($storagePath);
    }
    abort(404);
})->where('path', '.*');
```

---

## Edge Cases
- **Foto profil tidak tampil di server lokal Windows (`403 Forbidden`):** Diselesaikan dengan menonaktifkan private local serving (`'serve' => false` pada disk `local` di `config/filesystems.php`) dan fallback route `/storage/{path}` + sinkronisasi salinan file ke `public/storage`.
- **Upaya edit/hapus portofolio milik pengguna lain:** Ditolak dengan `abort(403)`.
- **File gambar melebihi batas (2MB avatar / 3MB cover):** Ditolak dengan pesan validasi Bahasa Indonesia.

---

## Testing
- [x] Upload foto profil langsung tampil di halaman profil dan navbar dengan `200 OK`.
- [x] Hapus foto profil mengembalikan tampilan ke avatar inisial 2 huruf.
- [x] Tambah, edit, dan hapus portofolio berfungsi normal beserta unggah gambar cover.
- [x] Kontras label metadata memenuhi WCAG AA (`text-slate-600`) dan tombol kamera dilengkapi `aria-label`.

---

## Deployment
- [x] `php artisan migrate`
- [x] `php artisan storage:link` (atau andalkan fallback route `/storage/{path}` di Windows)
- [x] `php artisan db:seed --class=PortfolioSeeder`
- **Rollback:** `php artisan migrate:rollback --step=2`.

---

## Changelog & Catatan
- **2026-11-28:** Implementasi `ProfileController`, upload foto profil, dan CRUD portofolio karya.
- **2026-11-29:** Perbaikan foto profil `403 Forbidden` lewat `config/filesystems.php` (`'serve' => false`), penghapusan tombol duplikat "+ Tambah Portofolio Baru" di header, dan perbaikan kontras WCAG AA (`R-25`).

---

## Definition of Done
- [x] Seluruh acceptance criteria terpenuhi.
- [x] Foto storage tampil `200 OK` dan CRUD portofolio berjalan lancar.
- [x] Engineering Docs diperbarui.
