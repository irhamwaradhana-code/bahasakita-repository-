# Dashboard Admin & Manajemen Data Rombel

- **Status:** `Done`
- **Priority:** `Medium`
- **Start date:** `11/26/2026`
- **End date:** `12/03/2026`
- **Start value:** `100` | **End value:** `100` | **Progress:** `100%`

---

## Objective
Menyediakan pusat ringkasan administrator beserta manajemen CRUD master data rombongan belajar (`rombels`) untuk Kelas 10 dan Kelas 11 beserta daftar siswa di masing-masing rombel.

---

## Acceptance Criteria
- [x] Dashboard admin menampilkan jumlah riil `totalSiswa`, `totalRombel`, pintasan navigasi utama berikon konsisten, dan tabel ringkasan rombel.
- [x] Layout admin responsif dengan drawer sidebar untuk mobile, sidebar *sticky* di desktop, dan tombol **Keluar** di navbar kanan sebelah **Lihat Halaman Siswa**.
- [x] Admin dapat memfilter daftar rombel (`Kelas 10`, `Kelas 11`, `Semua Rombel`), menambah, mengedit, melihat detail siswa per rombel, dan menghapus rombel.
- [x] Proteksi hapus rombel: rombel yang masih memiliki siswa terdaftar tidak boleh dihapus.
- **Out of scope:** Pindah rombel massal (*bulk transfer*) siswa dari halaman detail rombel.

---

## Table
- **Table name:** `rombels`
- **Model:** `App\Models\Rombel`
- **Migration:** `2026_11_24_144902_create_rombels_table.php`
- **Relasi:** `Rombel hasMany User` (`users.rombel_id` $\rightarrow$ `rombels.id`)

| Kolom | Tipe | Null | Default | Keterangan |
| :--- | :--- | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary key rombel |
| `nama_rombel` | `VARCHAR(50)` | Tidak | - | Nama rombel unik (mis. `PPLG X-1`) |
| `tingkat_kelas` | `VARCHAR(10)` | Tidak | - | Tingkat kelas (`'10'` atau `'11'`) |
| `jurusan` | `VARCHAR(50)` | Tidak | `'PPLG'` | Program keahlian |

---

## Controller & Route
- **Controller:** `App\Http\Controllers\Admin\DashboardController@index` & `App\Http\Controllers\Admin\RombelController` (`index`, `store`, `show`, `update`, `destroy`)

| Method | URL | Route name | Middleware |
| :--- | :--- | :--- | :--- |
| `GET` | `/admin/dashboard` | `admin.dashboard` | `auth`, `EnsureUserIsAdmin` |
| `GET` | `/admin/rombel` | `admin.rombel.index` | `auth`, `EnsureUserIsAdmin` |
| `POST` | `/admin/rombel` | `admin.rombel.store` | `auth`, `EnsureUserIsAdmin` |
| `GET` | `/admin/rombel/{rombel}` | `admin.rombel.show` | `auth`, `EnsureUserIsAdmin` |
| `PUT/PATCH` | `/admin/rombel/{rombel}` | `admin.rombel.update` | `auth`, `EnsureUserIsAdmin` |
| `DELETE` | `/admin/rombel/{rombel}` | `admin.rombel.destroy` | `auth`, `EnsureUserIsAdmin` |

- **Validasi (`store` & `update`):**
  - `nama_rombel`: `required|string|max:50|unique:rombels,nama_rombel` (mengabaikan ID saat update via `Rule::unique()->ignore($rombel->id)`)
  - `tingkat_kelas`: `required|in:10,11`
  - `jurusan`: `required|string|max:50`
- **Hak akses:** Khusus Administrator (`auth`, `EnsureUserIsAdmin`).

---

## View (Blade)
- `resources/views/layout/admin.blade.php` — Layout admin (sidebar sticky terkelompok, drawer mobile, navbar header dengan tombol Lihat Halaman Siswa & Keluar).
- `resources/views/admin/dashboard.blade.php` — Header solid navy, 2 kartu statistik riil berikon SVG, 3 kartu pintasan berikon SVG, dan tabel ringkasan rombel.
- `resources/views/admin/rombel/index.blade.php` — Tab filter tingkat kelas, tabel rombel, modal tambah & modal edit rombel.
- `resources/views/admin/rombel/show.blade.php` — Detail profil rombel dan daftar siswa terdaftar di dalamnya.

---

## Flow
1. Admin login $\rightarrow$ diarahkan ke `/admin/dashboard`; `DashboardController` menghitung `totalSiswa`, `totalRombel`, dan `rombels` dengan `withCount('users')`.
2. Admin membuka `/admin/rombel` untuk memfilter kelas `10`/`11`/`all`, atau membuka modal tambah/edit rombel.
3. Saat menghapus rombel, `RombelController@destroy` memeriksa `$rombel->users()->count() > 0`; jika masih ada siswa, penghapusan dibatalkan dengan flash `error`.
4. Klik nama rombel membuka `/admin/rombel/{rombel}` yang memuat relasi siswa (`where('role', 'siswa')`).

---

## Example
`app/Http/Controllers/Admin/RombelController.php`
```php
public function destroy(Rombel $rombel)
{
    if ($rombel->users()->count() > 0) {
        return redirect()->route('admin.rombel.index', ['tingkat' => $rombel->tingkat_kelas])
            ->with('error', 'Gagal menghapus! Rombel ' . $rombel->nama_rombel . ' masih memiliki siswa terdaftar.');
    }

    $rombel->delete();
    return redirect()->route('admin.rombel.index', ['tingkat' => $rombel->tingkat_kelas])
        ->with('success', 'Rombel berhasil dihapus dari sistem.');
}
```

---

## Edge Cases
- **Menghapus rombel yang masih berisi siswa:** Diblokir di controller agar siswa tidak kehilangan rombel secara tidak sengaja.
- **Duplikasi nama rombel saat edit rombel lain:** Dicegah dengan `Rule::unique('rombels', 'nama_rombel')->ignore($rombel->id)`.
- **Sidebar terpotong/hilang saat halaman panjang di-scroll:** Diatasi dengan `lg:sticky lg:top-0 h-screen` dan tombol Keluar di header sticky atas.

---

## Testing
- [x] Dashboard menampilkan angka `totalSiswa` dan `totalRombel` sesuai database.
- [x] Tambah, edit, detail, dan hapus rombel kosong berjalan normal.
- [x] Hapus rombel yang berisi siswa ditolak dengan notifikasi error.
- [x] Sidebar tetap tampil saat scroll dan tombol **Keluar** di navbar kanan berfungsi.

---

## Deployment
- [x] `php artisan migrate` (`create_rombels_table.php`)
- [x] `php artisan view:clear`
- **Rollback:** `php artisan migrate:rollback --step=1`.

---

## Changelog & Catatan
- **2026-11-26:** Pembuatan `DashboardController`, `RombelController`, dan tampilan admin panel.
- **2026-12-01:** Perombakan desain Anti-Slop (hapus badge dekoratif sidebar, emoji, glow orb, kartu filler statis; tambah drawer mobile + hapus label Fase E/F + pindah tombol Keluar ke navbar atas).
- **2026-12-03:** Penambahan kembali ikon SVG konsisten (`brand-navy` & `brand-accent`) pada seluruh kartu dashboard admin.

---

## Definition of Done
- [x] Seluruh acceptance criteria terpenuhi.
- [x] Layout admin, dashboard, dan CRUD rombel terverifikasi.
- [x] Engineering Docs diperbarui.
