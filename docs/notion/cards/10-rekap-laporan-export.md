# Rekap Laporan Nilai, Cetak A4 & Export Excel/CSV

- **Status:** `Done`
- **Priority:** `High`
- **Start date:** `11/28/2026`
- **End date:** `12/01/2026`
- **Start value:** `100` | **End value:** `100` | **Progress:** `100%`

---

## Objective
Menyediakan halaman rekapitulasi nilai dan portofolio seluruh siswa dengan filter rombel, tingkat kelas, dan pencarian, dilengkapi fitur cetak dokumen resmi format kertas A4 serta unduhan laporan dalam format Excel (`.xls`) dan CSV (UTF-8 BOM).

---

## Acceptance Criteria
- [x] Admin dapat menyaring data rekap siswa berdasarkan `rombel_id`, `tingkat_kelas` (`10`/`11`), dan kata kunci pencarian (`name`, `nis`, `rayon`).
- [x] Tombol **Cetak A4** membuka tampilan kop surat resmi sekolah SMK Wikrama Bogor (`/admin/laporan/cetak-a4`) yang siap dicetak via browser (`window.print()`).
- [x] Tombol **Export Excel** menghasilkan unduhan `.xls` (`application/vnd.ms-excel`) berbasis template tabel HTML yang terformat rapi.
- [x] Tombol **Export CSV** melakukan streaming `.csv` dengan header UTF-8 BOM (`\xEF\xBB\xBF`) dan pemisah titik koma `;` agar langsung terbuka rapi di Microsoft Excel.
- **Out of scope:** Penjadwalan pengiriman laporan otomatis via email dan ekspor PDF berbasis library server-side (memakai Print-to-PDF browser dari halaman Cetak A4).

---

## Table
- **Table name:** `users`, `rombels`, `portfolios`
- **Model:** `App\Models\User`, `App\Models\Rombel`, `App\Models\Portfolio`
- **Migration:** Menggunakan skema `users`, `rombels`, dan `portfolios`
- **Relasi:** `User belongsTo Rombel`, `User hasMany Portfolio`

| Parameter Filter & Kolom Ekspor | Sumber | Tipe | Keterangan |
| :--- | :--- | :--- | :--- |
| `rombel_id` | Query request | `INT` (opsional) | Filter siswa berdasarkan rombel |
| `tingkat_kelas` | Query request | `VARCHAR` (`10`/`11`) | Filter pada kolom `users.fase_kelas` |
| `q` | Query request | `STRING` (opsional) | Pencarian `name`, `nis`, atau `rayon` |
| Kolom CSV / Excel | `User`, `Rombel`, `Portfolio` | 12 Kolom | `No`, `NIS`, `Nama`, `Email`, `Rombel`, `Tingkat Kelas`, `Rayon`, `PS`, `Total Portofolio`, `Nilai Rata-rata`, `Predikat`, `Status Kelulusan` |

---

## Controller & Route
- **Controller:** `App\Http\Controllers\Admin\LaporanController` (`index`, `cetakA4`, `exportExcel`, `exportCsv`)

| Method | URL | Route name | Middleware |
| :--- | :--- | :--- | :--- |
| `GET` | `/admin/laporan` | `admin.laporan` | `auth`, `EnsureUserIsAdmin` |
| `GET` | `/admin/laporan/cetak-a4` | `admin.laporan.cetak-a4` | `auth`, `EnsureUserIsAdmin` |
| `GET` | `/admin/laporan/export-excel` | `admin.laporan.export-excel` | `auth`, `EnsureUserIsAdmin` |
| `GET` | `/admin/laporan/export-csv` | `admin.laporan.export-csv` | `auth`, `EnsureUserIsAdmin` |

- **Validasi:** Input filter bersifat opsional melalui `$request->filled(...)` dengan query parameterized Eloquent untuk mencegah SQL Injection.
- **Hak akses:** Khusus Administrator (`auth`, `EnsureUserIsAdmin`).

---

## View (Blade)
- `resources/views/admin/laporan/index.blade.php` — Filter bar, tabel paginasi 15 data siswa per halaman, dan tombol aksi Cetak A4 / Export Excel / Export CSV.
- `resources/views/admin/laporan/cetak_a4.blade.php` — Lembar laporan resmi kop SMK Wikrama Bogor siap cetak (`@media print`).
- `resources/views/admin/laporan/export_excel.blade.php` — Template tabel HTML untuk response unduhan `.xls`.

---

## Flow
1. Admin membuka `/admin/laporan` dan memilih filter `rombel_id`, `tingkat_kelas`, atau mengetik kata kunci `q`.
2. Parameter filter diteruskan ke tombol **Cetak A4**, **Export Excel**, dan **Export CSV** sehingga hasil unduhan/cetak selalu mengikuti filter yang sedang aktif.
3. Pada `exportExcel`, `export_excel.blade.php` di-render lalu dikirim dengan header `Content-Type: application/vnd.ms-excel; charset=utf-8`.
4. Pada `exportCsv`, `response()->stream(...)` menulis UTF-8 BOM + baris CSV ber-delimiter `;`.

---

## Example
`app/Http/Controllers/Admin/LaporanController.php`
```php
return response()->stream($callback, 200, [
    'Content-Type'        => 'text/csv; charset=utf-8',
    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
    'Pragma'              => 'no-cache',
    'Expires'             => '0',
]);
```

---

## Edge Cases
- **Karakter non-ASCII atau kolom berantakan saat dibuka di Excel Windows:** Ditangani dengan menambahkan UTF-8 BOM (`"\xEF\xBB\xBF"`) dan delimiter titik koma (`;`) pada `exportCsv`.
- **Hasil filter pencarian tidak menemukan siswa:** Menampilkan state kosong yang jelas di tabel maupun hasil cetak.

---

## Testing
- [x] Filter rombel, tingkat kelas, dan pencarian nama/NIS/rayon menyaring data dengan tepat.
- [x] Halaman `/admin/laporan/cetak-a4` menampilkan kop resmi bersih tanpa em dash (`—`) atau label Fase.
- [x] Unduhan Excel `.xls` dan CSV `.csv` berjalan dengan nama file bertanggal (`Ymd_His`).

---

## Deployment
- [x] Pastikan ekstensi PHP `mbstring` & `fileinfo` aktif.
- [x] `php artisan route:clear && php artisan view:clear`
- **Rollback:** Hapus route dan file `LaporanController.php` bila fitur dinonaktifkan.

---

## Changelog & Catatan
- **2026-11-28:** Pembuatan `LaporanController`, halaman rekap, lembar cetak A4, dan ekspor Excel/CSV.
- **2026-12-01:** Penghapusan badge `"Excel / A4"` pada sidebar admin, penghapusan em dash (`—`) pada `cetak_a4.blade.php`, dan penghapusan label Fase E/F pada filter laporan.

---

## Definition of Done
- [x] Seluruh acceptance criteria terpenuhi.
- [x] Semua endpoint laporan, cetak A4, Excel, dan CSV berjalan lancar.
- [x] Engineering Docs diperbarui.
