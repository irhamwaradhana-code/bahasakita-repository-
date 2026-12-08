# Modul Materi Pembelajaran (Kelas 10 & 11) + Link Google Form

- **Status:** `Done`
- **Priority:** `High`
- **Start date:** `11/26/2026`
- **End date:** `12/01/2026`
- **Start value:** `100` | **End value:** `100` | **Progress:** `100%`

---

## Objective
Menyediakan katalog materi Bahasa Indonesia Semester 1 & 2 untuk Kelas 10 (6 Bab) dan Kelas 11 (6 Bab) beserta halaman baca terstruktur, pencatatan progres otomatis, dan tautan latihan Google Form yang dapat dikelola admin.

---

## Acceptance Criteria
- [x] Daftar materi Kelas 10 (`/materi-kelas-10`) dan Kelas 11 (`/materi-kelas-11`) menggunakan satu template dinamis `student/materi/index.blade.php` yang terbagi ke Semester 1 & Semester 2.
- [x] Membuka halaman detail `/materi/kelas-{kelas}/bab-{bab}` otomatis mencatat/memperbarui `ReadingProgress` untuk akun siswa.
- [x] Tautan Google Form dan deskripsi tugas pada bagian bawah bab mengambil nilai terbaru dari tabel `materi_links` bila tersedia.
- [x] Admin dapat mengedit URL Google Form, deskripsi tugas, atau mereset tautan ke default via `/admin/materi-link`.
- **Out of scope:** Editor WYSIWYG isi teks materi dari panel admin (konten uraian materi dikelola melalui `MateriController::getAllMateriData()`).

---

## Table
- **Table name:** `materi_links` (dan `reading_progress`)
- **Model:** `App\Models\MateriLink`
- **Migration:** `2026_11_28_000001_create_materi_links_table.php`
- **Relasi:** Independen berdasarkan composite unique `(kelas, bab)`

| Kolom | Tipe | Null | Default | Keterangan |
| :--- | :--- | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary key |
| `kelas` | `TINYINT UNSIGNED` | Tidak | - | Tingkat kelas (`10` atau `11`) |
| `bab` | `TINYINT UNSIGNED` | Tidak | - | Nomor bab (`1` s/d `6`) |
| `judul_bab` | `VARCHAR(255)` | Tidak | - | Judul bab materi |
| `google_form_url` | `TEXT` | Ya | `NULL` | Link evaluasi Google Form bab terkait |
| `deskripsi_tugas` | `VARCHAR(255)` | Ya | `NULL` | Penjelasan singkat tugas refleksi |

---

## Controller & Route
- **Controller:** `App\Http\Controllers\MateriController` (`kelas10`, `kelas11`, `show`) & `App\Http\Controllers\Admin\MateriLinkController` (`index`, `update`, `destroy`)

| Method | URL | Route name | Middleware |
| :--- | :--- | :--- | :--- |
| `GET` | `/materi-kelas-10` | `materi.kelas10` | `auth` |
| `GET` | `/materi-kelas-11` | `materi.kelas11` | `auth` |
| `GET` | `/materi/kelas-{kelas}/bab-{bab}` | `materi.show` | `auth` |
| `GET` | `/admin/materi-link` | `admin.materi-link.index` | `auth`, `EnsureUserIsAdmin` |
| `PUT/PATCH` | `/admin/materi-link/{materi_link}` | `admin.materi-link.update` | `auth`, `EnsureUserIsAdmin` |
| `DELETE` | `/admin/materi-link/{materi_link}` | `admin.materi-link.destroy` | `auth`, `EnsureUserIsAdmin` |

- **Validasi (`MateriLinkController@update`):**
  - `google_form_url`: `required|url|max:500`
  - `deskripsi_tugas`: `nullable|string|max:255`
- **Hak akses:** Siswa & Admin dapat membaca materi (`auth`); pengelolaan link hanya Admin (`EnsureUserIsAdmin`).

---

## View (Blade)
- `resources/views/student/materi/index.blade.php` — Grid daftar bab Semester 1 & 2 (konsolidasi halaman kelas 10 & 11).
- `resources/views/student/materi/show.blade.php` — Tampilan baca bab: breadcrumb, tujuan pembelajaran, uraian per seksi, poin kunci, dan kotak Evaluasi Google Form.
- `resources/views/admin/materi_link/index.blade.php` — Tabel manajemen link Google Form per bab dengan filter Kelas 10 / 11 / Semua.

---

## Flow
1. Siswa memilih Kelas 10 atau Kelas 11 di navbar $\rightarrow$ `MateriController` memuat 6 bab dan memisahkannya ke Semester 1 dan Semester 2.
2. Saat siswa mengklik `Baca Materi`, `MateriController@show` mengecek apakah kombinasi `kelas` dan `bab` valid (`abort(404)` jika tidak ada), lalu menimpa URL Google Form default dengan record dari `MateriLink`.
3. Jika pengguna ber-role `siswa`, sistem menjalankan `ReadingProgress::updateOrCreate(...)` untuk menandai bab telah dibaca.
4. Admin dapat memperbarui link Google Form tiap bab di `/admin/materi-link` lewat modal edit atau meresetnya ke `https://forms.google.com`.

---

## Example
`app/Http/Controllers/MateriController.php`
```php
if (Auth::check() && Auth::user()->isSiswa()) {
    ReadingProgress::updateOrCreate(
        ['user_id' => Auth::id(), 'kelas' => $kelas, 'bab' => $bab],
        ['is_completed' => true, 'last_read_at' => now()]
    );
}
```

---

## Edge Cases
- **Parameter URL bab/kelas tidak valid (misal `/materi/kelas-99/bab-10`):** Otomatis mengembalikan halaman `404`.
- **Admin membuka halaman materi untuk preview ("Lihat Halaman Siswa"):** Kondisi `Auth::user()->isSiswa()` menjaga agar akun admin tidak mengotori tabel `reading_progress`.
- **URL Google Form tanpa protokol `http://` atau `https://`:** Ditolak oleh validasi Laravel `url`.

---

## Testing
- [x] `/materi-kelas-10` dan `/materi-kelas-11` menampilkan 6 bab yang sesuai per semester.
- [x] Membuka `/materi/kelas-10/bab-1` sebagai siswa mencatat row baru di `reading_progress`.
- [x] Update link Google Form dari admin langsung berubah di tombol evaluasi halaman materi siswa.
- [x] Akses bab tidak terdaftar menghasilkan status HTTP `404`.

---

## Deployment
- [x] `php artisan migrate`
- [x] `php artisan db:seed --class=MateriLinkSeeder`
- [x] `php artisan view:clear`
- **Rollback:** `php artisan migrate:rollback --step=1`.

---

## Changelog & Catatan
- **2026-11-28:** Penambahan fitur kelola link Google Form (`MateriLink`) di sisi admin & materi.
- **2026-11-29:** Penggabungan `kelas10.blade.php` & `kelas11.blade.php` menjadi satu view `student/materi/index.blade.php`.
- **2026-12-01:** Penghapusan garis dekoratif kiri, `rounded-3xl`, label Fase E/F, serta penyesuaian kontras teks.

---

## Definition of Done
- [x] Seluruh acceptance criteria terpenuhi.
- [x] Konsolidasi view dan fitur edit link teruji tanpa error.
- [x] Engineering Docs diperbarui.
