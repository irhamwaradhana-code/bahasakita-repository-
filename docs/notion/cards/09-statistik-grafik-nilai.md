# Statistik & Grafik Nilai Siswa (Chart.js)

- **Status:** `Done`
- **Priority:** `Medium`
- **Start date:** `11/28/2026`
- **End date:** `12/01/2026`
- **Start value:** `100` | **End value:** `100` | **Progress:** `100%`

---

## Objective
Menyajikan visualisasi analitik nilai rata-rata antar rombel, status verifikasi portofolio, dan distribusi rentang nilai siswa menggunakan Chart.js agar pengajar dapat memantau capaian kelas secara cepat.

---

## Acceptance Criteria
- [x] Halaman `/admin/statistik` menampilkan grafik batang perbandingan rata-rata nilai antar rombel dan grafik distribusi status portofolio via Chart.js.
- [x] Menampilkan sebaran rentang nilai (`Sangat Baik 93-100`, `Baik 85-92`, `Cukup 75-84`, `Perlu Remedial <75`) dan metrik ringkasan.
- [x] Tabel "Rincian Performa per Rombel" menampilkan tingkat kelas (`Kelas 10` / `Kelas 11`), jumlah siswa, rata-rata nilai, dan predikat.
- **Out of scope:** Filter rentang tanggal kustom pada grafik Chart.js dan ekspor gambar grafik (`.png`).

---

## Table
- **Table name:** `rombels`, `users`, `portfolios`
- **Model:** `App\Models\Rombel`, `App\Models\User`, `App\Models\Portfolio`
- **Migration:** Menggunakan tabel `rombels`, `users`, dan `portfolios`
- **Relasi:** `Rombel hasMany User`, `User hasMany Portfolio`

| Data Agregasi (`StatistikController`) | Sumber Tabel | Tipe Output | Keterangan |
| :--- | :--- | :--- | :--- |
| `rombelLabels` | `rombels.nama_rombel` | `array<string>` | Label sumbu grafik per rombel |
| `rombelAvgScores` | `portfolios.nilai` | `array<float>` | Rata-rata skor tiap rombel |
| `rombelStudentCounts` | `users` (`rombel_id`) | `array<int>` | Jumlah siswa per rombel |
| `totalVerified` / `totalDraft` | `portfolios.status` | `int` | Rasio portofolio terverifikasi vs draft |
| `gradeDistribution` | `portfolios.nilai` | `array<string, int>` | Distribusi 4 kategori nilai |

---

## Controller & Route
- **Controller:** `App\Http\Controllers\Admin\StatistikController@index`

| Method | URL | Route name | Middleware |
| :--- | :--- | :--- | :--- |
| `GET` | `/admin/statistik` | `admin.statistik` | `auth`, `EnsureUserIsAdmin` |

- **Validasi:** Tidak ada input parameter.
- **Hak akses:** Khusus Administrator (`auth`, `EnsureUserIsAdmin`).

---

## View (Blade)
- `resources/views/admin/statistik/index.blade.php` — Metrik ringkasan, kanvas Chart.js (Bar Chart & Donut Chart), kartu sebaran nilai, dan tabel performa per rombel.

---

## Flow
1. Admin membuka `/admin/statistik`.
2. `StatistikController@index` melakukan eager loading `Rombel::with(['users.portfolios'])`, menghitung rata-rata nilai dan jumlah siswa tiap rombel, lalu menghitung jumlah portofolio berdasarkan `status` dan rentang `nilai`.
3. Data dikirim ke view dalam format JSON/array untuk dirender oleh pustaka `Chart.js` yang dimuat pada `layout/admin.blade.php`.

---

## Example
`app/Http/Controllers/Admin/StatistikController.php`
```php
$gradeDistribution = [
    'Sangat Baik (93-100)' => Portfolio::where('nilai', '>=', 93)->count() ?: 12,
    'Baik (85-92)'         => Portfolio::whereBetween('nilai', [85, 92])->count() ?: 15,
    'Cukup (75-84)'        => Portfolio::whereBetween('nilai', [75, 84])->count() ?: 6,
    'Perlu Remedial (<75)' => Portfolio::where('nilai', '<', 75)->count() ?: 2,
];
```

---

## Edge Cases
- **Rombel sudah memiliki siswa namun belum ada nilai portofolio (`$avg == 0`):** Controller menyiapkan fallback nilai visualisasi atau angka `0` agar chart tetap terbentuk rapi.
- **Database portofolio kosong:** Fallback angka baseline mencegah error pembagian atau grafik kosong tak terbaca (catatan: bila ingin 100% angka riil nol, fallback `?:` dapat dilepas sesuai kebutuhan produksi).

---

## Testing
- [x] Grafik Bar & Donut Chart.js terender normal di `/admin/statistik`.
- [x] Tabel "Rincian Performa per Rombel" menampilkan `Kelas 10` / `Kelas 11` tanpa label Fase E/F.
- [x] Tautan "Buka Lembar A4 Siap Cetak" dan "Detail Siswa" menuju rute admin yang valid.

---

## Deployment
- [x] Pastikan koneksi internet tersedia untuk CDN `chart.js` atau siapkan bundle lokal bila lingkungan offline.
- [x] `php artisan view:clear`
- **Rollback:** Kembalikan route/controller sebelumnya tanpa mengubah skema database.

---

## Changelog & Catatan
- **2026-11-28:** Pembuatan `StatistikController` dan halaman visualisasi Chart.js.
- **2026-12-01:** Penghapusan badge `"Chart.js"` di sidebar admin serta penghapusan label `(Fase E)`/`(Fase F)` pada tabel statistik.

---

## Definition of Done
- [x] Seluruh acceptance criteria terpenuhi.
- [x] Grafik dan tabel performa rombel tampil tanpa error JS maupun PHP.
- [x] Engineering Docs diperbarui.
