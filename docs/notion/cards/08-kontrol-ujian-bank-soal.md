# Kontrol Ujian Admin, Bank Soal & Penugasan Remedial

- **Status:** `Done`
- **Priority:** `High`
- **Start date:** `11/29/2026`
- **End date:** `12/01/2026`
- **Start value:** `100` | **End value:** `100` | **Progress:** `100%`

---

## Objective
Memberikan kendali penuh kepada guru/admin untuk membuat ujian CBT, membuka atau mengunci akses ujian (*sakelar toggle*), mengelola bank soal pilihan ganda, memantau hasil dan log audit trigger database, serta menugaskan remedial atau reset sesi siswa.

---

## Acceptance Criteria
- [x] Admin dapat membuat, mengubah, menghapus ujian, serta membalik status `is_active` via tombol toggle.
- [x] Admin dapat menambah, mengubah, dan menghapus soal pilihan ganda; penghapusan soal otomatis merapikan kembali `nomor_urut`.
- [x] Daftar sesi selesai mendukung filter (`rombel_id`, `exam_id`, `status_kkm`, pencarian `q` nama/NIS) dan sorting (`terbaru`, `rombel`, `nilai_desc`, `nilai_asc`, `nama_asc`) dengan paginasi.
- [x] Admin dapat memberikan izin remedial (`grantRemedial`) maupun mereset langsung sesi ujian siswa (`resetSession`).
- [x] Panel menampilkan 10 catatan audit terbaru dari tabel `exam_logs` (hasil MySQL Trigger).
- **Out of scope:** Impor soal massal dari file Excel/Word.

---

## Table
- **Table name:** `exams`, `questions`, `exam_sessions`, `exam_logs`
- **Model:** `App\Models\Exam`, `App\Models\Question`, `App\Models\ExamSession`, `App\Models\ExamLog`
- **Migration:** `2026_11_29_000001_create_cbt_exams_tables.php`, `2026_11_29_000003_add_remedial_to_exam_sessions_table.php`
- **Relasi:** `Exam hasMany Question`, `Exam hasMany ExamSession`

| Kolom (`exams` & `questions`) | Tipe | Null | Default | Keterangan |
| :--- | :--- | :---: | :--- | :--- |
| `exams.judul` | `VARCHAR(255)` | Tidak | - | Judul paket ulangan CBT |
| `exams.tingkat_kelas` | `VARCHAR(10)` | Tidak | `'10'` | `'10'` atau `'11'` |
| `exams.durasi_menit` | `INT` | Tidak | `45` | Durasi pengerjaan (`5 - 180` menit) |
| `exams.is_active` | `TINYINT(1)` | Tidak | `0` | Sakelar Buka (`1`) / Kunci (`0`) |
| `exams.kkm` | `TINYINT UNSIGNED` | Tidak | `75` | Kriteria Ketuntasan Minimal (`50 - 100`) |
| `questions.nomor_urut` | `INT` | Tidak | `1` | Nomor urut soal dalam ujian |
| `questions.kunci_jawaban` | `CHAR(1)` | Tidak | - | Pilihan benar (`A`, `B`, `C`, atau `D`) |
| `questions.bobot` | `INT` | Tidak | `10` | Bobot nilai butir soal (`1 - 100`) |

---

## Controller & Route
- **Controller:** `App\Http\Controllers\Admin\ExamControlController`

| Method | URL | Route name | Middleware |
| :--- | :--- | :--- | :--- |
| `GET` | `/admin/ujian` | `admin.ujian.index` | `auth`, `EnsureUserIsAdmin` |
| `POST` | `/admin/ujian` | `admin.ujian.store` | `auth`, `EnsureUserIsAdmin` |
| `PUT` | `/admin/ujian/{exam}` | `admin.ujian.update` | `auth`, `EnsureUserIsAdmin` |
| `DELETE` | `/admin/ujian/{exam}` | `admin.ujian.destroy` | `auth`, `EnsureUserIsAdmin` |
| `POST` | `/admin/ujian/{exam}/toggle` | `admin.ujian.toggle` | `auth`, `EnsureUserIsAdmin` |
| `GET` | `/admin/ujian/{exam}/soal` | `admin.ujian.soal.index` | `auth`, `EnsureUserIsAdmin` |
| `POST` | `/admin/ujian/{exam}/soal` | `admin.ujian.soal.store` | `auth`, `EnsureUserIsAdmin` |
| `PUT` | `/admin/ujian/soal/{question}` | `admin.ujian.soal.update` | `auth`, `EnsureUserIsAdmin` |
| `DELETE` | `/admin/ujian/soal/{question}` | `admin.ujian.soal.destroy` | `auth`, `EnsureUserIsAdmin` |
| `POST` | `/admin/ujian/session/{session}/remedial` | `admin.ujian.session.remedial` | `auth`, `EnsureUserIsAdmin` |
| `POST` | `/admin/ujian/session/{session}/reset` | `admin.ujian.session.reset` | `auth`, `EnsureUserIsAdmin` |

- **Validasi:**
  - Exam: `judul`, `tingkat_kelas (in:10,11)`, `semester (in:1,2)`, `durasi_menit (min:5|max:180)`, `kkm (min:50|max:100)`.
  - Question: `pertanyaan`, `pilihan_a..d`, `kunci_jawaban (in:A,B,C,D)`, `bobot (min:1|max:100)`.
- **Hak akses:** Khusus Administrator (`EnsureUserIsAdmin`).

---

## View (Blade)
- `resources/views/admin/exam_control/index.blade.php` — Daftar ujian & sakelar buka/kunci, tabel hasil siswa dengan filter & sorting, modal remedial, dan log audit trigger.
- `resources/views/admin/exam_control/questions.blade.php` — Manajemen bank soal pilihan ganda per ujian.

---

## Flow
1. Admin membuka `/admin/ujian` $\rightarrow$ melihat daftar ujian beserta jumlah soal/peserta dan hasil ujian siswa.
2. Klik sakelar toggle pada ujian $\rightarrow$ mengubah `is_active` di database sehingga siswa langsung bisa/tidak bisa masuk ujian.
3. Buat ujian baru mengarahkan admin langsung ke halaman bank soal `/admin/ujian/{exam}/soal` untuk menambah soal.
4. Untuk siswa di bawah KKM, admin klik tugaskan remedial (`grantRemedial`) atau reset sesi (`resetSession`).

---

## Example
`app/Http/Controllers/Admin/ExamControlController.php`
```php
public function toggle(Exam $exam)
{
    $exam->is_active = !$exam->is_active;
    $exam->save();

    $statusText = $exam->is_active
        ? 'DIBUKA (Siswa dapat mengerjakan ujian sekarang)'
        : 'DIKUNCI (Akses ujian bagi siswa dinonaktifkan)';

    return redirect()->back()->with('success', "Sakelar ujian '{$exam->judul}' berhasil diubah menjadi: {$statusText}.");
}
```

---

## Edge Cases
- **Penghapusan butir soal di tengah urutan:** Controller mengurutkan ulang seluruh `nomor_urut` soal yang tersisa agar tetap berurutan `1..N`.
- **Sorting berdasarkan rombel (`join users & rombels`):** Menggunakan `select('exam_sessions.*')` agar ID `exam_sessions` tidak tertimpa ID `users`/`rombels`.

---

## Testing
- [x] Toggle sakelar ujian berhasil membuka dan mengunci akses ujian siswa secara langsung.
- [x] Tambah, edit, dan hapus soal memperbarui `nomor_urut` dengan benar.
- [x] Filter rombel, KKM (`remedial`/`tuntas`), pencarian, dan sorting pada hasil ujian bekerja normal.
- [x] Penugasan remedial memunculkan tombol remedial di halaman hasil ujian siswa.

---

## Deployment
- [x] `php artisan migrate`
- [x] `php artisan db:seed --class=CbtExamSeeder`
- **Rollback:** `php artisan migrate:rollback --step=2`.

---

## Changelog & Catatan
- **2026-11-29:** Pembuatan `ExamControlController`, manajemen bank soal, sakelar toggle, filter/sort peserta, dan fitur remedial.
- **2026-12-01:** Pembersihan elemen Anti-Slop (menghapus panah dekoratif, eyebrow badge duplikat, `animate-pulse`, serta label Fase E/F).

---

## Definition of Done
- [x] Seluruh acceptance criteria terpenuhi.
- [x] Kontrol ujian, bank soal, dan remedial teruji.
- [x] Engineering Docs diperbarui.
