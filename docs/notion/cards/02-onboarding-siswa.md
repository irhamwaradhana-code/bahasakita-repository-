# Onboarding Siswa (Pilih Kelas, Rombel & Semester)

- **Status:** `Done`
- **Priority:** `High`
- **Start date:** `11/24/2026`
- **End date:** `11/25/2026`
- **Start value:** `100` | **End value:** `100` | **Progress:** `100%`

---

## Objective
Memastikan setiap siswa yang baru mendaftar melengkapi data akademik awal (tingkat kelas 10 atau 11, rombel sesuai tingkat kelas, dan semester aktif) sebelum masuk ke beranda belajar.

---

## Acceptance Criteria
- [x] Siswa yang belum memiliki `fase_kelas`, `rombel_id`, atau `semester_aktif` diarahkan ke halaman `/onboarding`.
- [x] Dropdown rombel otomatis tersaring di frontend berdasarkan pilihan radio tingkat kelas (`10` atau `11`).
- [x] Siswa yang sudah menyelesaikan onboarding (`hasCompletedOnboarding() === true`) otomatis dialihkan ke `/beranda`.
- **Out of scope:** Perubahan data rombel mandiri oleh siswa setelah onboarding selesai.

---

## Table
- **Table name:** `users` & `rombels`
- **Model:** `App\Models\User`, `App\Models\Rombel`
- **Migration:** `2026_11_24_144902_create_rombels_table.php`, `2026_11_24_144940_add_academic_info_to_users_table.php`
- **Relasi:** `User belongsTo Rombel` (`users.rombel_id` $\rightarrow$ `rombels.id`, `nullOnDelete`), `Rombel hasMany User`

| Kolom | Tipe | Null | Default | Keterangan |
| :--- | :--- | :---: | :--- | :--- |
| `fase_kelas` | `VARCHAR(10)` | Ya | `NULL` | Pilihan tingkat kelas (`'10'` atau `'11'`) |
| `rombel_id` | `BIGINT UNSIGNED` | Ya | `NULL` | Foreign key ke `rombels.id` |
| `semester_aktif` | `VARCHAR(10)` | Ya | `NULL` | Semester aktif (`'1'` atau `'2'`) |
| `nama_rombel` | `VARCHAR(50)` | Tidak | - | Nama rombel pada tabel `rombels` (mis. `PPLG X-1`) |
| `tingkat_kelas` | `VARCHAR(10)` | Tidak | - | Tingkat kelas rombel (`'10'` atau `'11'`) |

---

## Controller & Route
- **Controller:** `App\Http\Controllers\OnboardingController` (`index`, `store`)

| Method | URL | Route name | Middleware |
| :--- | :--- | :--- | :--- |
| `GET` | `/onboarding` | `onboarding` | `auth` |
| `POST` | `/onboarding` | `onboarding.store` | `auth` |

- **Validasi:**
  - `fase_kelas`: `required|in:10,11`
  - `rombel_id`: `required|exists:rombels,id`
  - `semester_aktif`: `required|in:1,2`
- **Hak akses:** Pengguna terotentikasi (`auth`).

---

## View (Blade)
- `resources/views/onboarding/index.blade.php` — Kartu pemilihan Kelas (`10` / `11`), dropdown `<select>` rombel terfilter dinamis JavaScript (`filterRombel()`), dan pilihan Semester `1` / `2`.

---

## Flow
1. Siswa baru selesai register atau login pertama kali saat `hasCompletedOnboarding()` bernilai `false`.
2. `OnboardingController@index` mengambil seluruh data `Rombel` terurut `tingkat_kelas` dan `nama_rombel`.
3. Siswa memilih tingkat kelas (`10` atau `11`), dropdown rombel hanya menampilkan opsi dengan `data-tingkat` sesuai pilihan kelas, lalu memilih semester (`1` atau `2`).
4. `OnboardingController@store` memvalidasi input, menyimpan ke record `User`, lalu redirect ke `route('beranda')`.

---

## Example
`app/Http/Controllers/OnboardingController.php`
```php
$validated = $request->validate([
    'fase_kelas'     => ['required', 'in:10,11'],
    'rombel_id'      => ['required', 'exists:rombels,id'],
    'semester_aktif' => ['required', 'in:1,2'],
]);

Auth::user()->update([
    'fase_kelas'     => $validated['fase_kelas'],
    'rombel_id'      => $validated['rombel_id'],
    'semester_aktif' => $validated['semester_aktif'],
]);

return redirect()->route('beranda');
```

---

## Edge Cases
- **Siswa sudah pernah onboarding mengakses `/onboarding` kembali:** Langsung dialihkan ke `route('beranda')`.
- **Rombel belum ada di database:** Seeder atau Admin Rombel harus terisi lebih dulu agar `exists:rombels,id` lolos validasi.

---

## Testing
- [x] Siswa baru tidak bisa langsung melewati onboarding saat login sebelum mengisi kelas & rombel.
- [x] Memilih Kelas 10 hanya memunculkan rombel `tingkat_kelas = 10`.
- [x] Submit dengan `rombel_id` kosong memicu pesan validasi Bahasa Indonesia.
- [x] Setelah submit sukses, kolom `fase_kelas`, `rombel_id`, `semester_aktif` tersimpan dan masuk `/beranda`.

---

## Deployment
- [x] `php artisan migrate`
- [x] Pastikan data master `rombels` sudah terisi sebelum siswa mendaftar.
- **Rollback:** `php artisan migrate:rollback` pada migrasi `add_academic_info_to_users_table`.

---

## Changelog & Catatan
- **2026-11-24:** Implementasi `OnboardingController` dan migrasi kolom akademik siswa + tabel `rombels`.
- **2026-12-01:** Penghapusan label "Fase E / Fase F" menjadi "Pilih Tingkat Kelas" serta peningkatan kontras teks dan heading `<h1>`.

---

## Definition of Done
- [x] Seluruh acceptance criteria terpenuhi.
- [x] Controller, validasi, dan tampilan onboarding teruji.
- [x] Engineering Docs diperbarui.
