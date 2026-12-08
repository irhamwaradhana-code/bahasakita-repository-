# Ujian CBT Pemantapan Siswa, Timer & Remedial

- **Status:** `Done`
- **Priority:** `High`
- **Start date:** `11/29/2026`
- **End date:** `12/01/2026`
- **Start value:** `100` | **End value:** `100` | **Progress:** `100%`

---

## Objective
Menyediakan ruang evaluasi CBT online bagi siswa lengkap dengan sakelar akses ujian dari admin, timer hitung mundur server-side, penyimpanan hasil atomik menggunakan `DB::transaction()`, pencatatan audit via MySQL Trigger, serta fitur remedial.

---

## Acceptance Criteria
- [x] Siswa hanya dapat mengakses ujian yang berstatus `is_active === true`; ujian terkunci menampilkan peringatan.
- [x] Membuka halaman ujian membuat sesi tunggal via `ExamSession::firstOrCreate` dan menghitung sisa waktu dari `waktu_mulai`.
- [x] Pengumpulan jawaban berjalan di dalam `DB::transaction()`: menghitung skor berbasis bobot, menyimpan `StudentAnswer`, dan mengunci status sesi menjadi `'selesai'`.
- [x] Perubahan status ke `'selesai'` otomatis memicu MySQL Trigger `after_exam_session_finished` ke tabel `exam_logs`.
- [x] Siswa yang diberi izin `is_remedial_granted` oleh admin dapat memulai ulang ujian via tombol remedial.
- **Out of scope:** Pengacakan urutan soal (*randomization*) dan kunci browser penuh (*Safe Exam Browser*).

---

## Table
- **Table name:** `exams`, `questions`, `exam_sessions`, `student_answers`, `exam_logs`
- **Model:** `App\Models\Exam`, `App\Models\Question`, `App\Models\ExamSession`, `App\Models\StudentAnswer`, `App\Models\ExamLog`
- **Migration:** `2026_11_29_000001_create_cbt_exams_tables.php`, `2026_11_29_000003_add_remedial_to_exam_sessions_table.php`
- **Relasi:** `Exam hasMany Question`, `Exam hasMany ExamSession`, `ExamSession belongsTo User & Exam`, `ExamSession hasMany StudentAnswer`, `StudentAnswer belongsTo Question`

| Kolom (`exam_sessions`) | Tipe | Null | Default | Keterangan |
| :--- | :--- | :---: | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | Tidak | Auto Increment | Primary key sesi ujian |
| `user_id` | `BIGINT UNSIGNED` | Tidak | - | Foreign key ke `users.id` |
| `exam_id` | `BIGINT UNSIGNED` | Tidak | - | Foreign key ke `exams.id` |
| `waktu_mulai` | `DATETIME` | Tidak | - | Waktu mulai sesi ujian |
| `waktu_selesai` | `DATETIME` | Ya | `NULL` | Waktu submit / selesai |
| `total_skor` | `DECIMAL(5,2)` | Tidak | `0.00` | Skor akhir skala `0 - 100` |
| `status` | `VARCHAR(30)` | Tidak | `'sedang_mengerjakan'` | `'sedang_mengerjakan'` atau `'selesai'` |
| `is_remedial_granted` | `TINYINT(1)` | Tidak | `0` | Izin remedial dari pengajar |
| `remedial_note` | `VARCHAR(255)` | Ya | `NULL` | Catatan tugas remedial |
| `jumlah_benar` | `INT` | Tidak | `0` | Total jawaban benar |
| `jumlah_salah` | `INT` | Tidak | `0` | Total jawaban salah |

---

## Controller & Route
- **Controller:** `App\Http\Controllers\Student\ExamController` (`index`, `show`, `submit`, `result`, `startRemedial`)

| Method | URL | Route name | Middleware |
| :--- | :--- | :--- | :--- |
| `GET` | `/ujian` | `ujian.index` | `auth` |
| `GET` | `/ujian/{exam}` | `ujian.show` | `auth` |
| `POST` | `/ujian/{exam}/submit` | `ujian.submit` | `auth` |
| `GET` | `/ujian/hasil/{session}` | `ujian.result` | `auth` |
| `POST` | `/ujian/remedial/{session}` | `ujian.remedial.start` | `auth` |

- **Validasi:** Pemeriksaan status aktif ujian, waktu sisa `sisaDetik`, kepemilikan sesi (`$session->user_id === Auth::id()`), dan izin `is_remedial_granted`.
- **Hak akses:** Pengguna terotentikasi (`auth`); hasil ujian hanya dapat dibuka oleh pemilik sesi (`abort(403)`).

---

## View (Blade)
- `resources/views/student/exam/index.blade.php` — Daftar ujian sesuai tingkat kelas, status kunci/buka, skor terakhir, dan notifikasi remedial.
- `resources/views/student/exam/show.blade.php` — Halaman pengerjaan soal pilihan ganda + timer countdown.
- `resources/views/student/exam/result.blade.php` — Ringkasan skor, status tuntas KKM, pembahasan per nomor, dan tombol mulai remedial.

---

## Flow
1. Siswa membuka `/ujian` $\rightarrow$ melihat daftar ujian sesuai tingkat kelasnya.
2. Klik mulai ujian $\rightarrow$ `ExamController@show` mengecek `$exam->is_active`, membuat/mengambil `ExamSession`, dan menghitung `sisaDetik`.
3. Jika `sisaDetik <= 0`, controller otomatis menjalankan `finalizeSession($session, [])` dan mengarahkan ke hasil.
4. Saat siswa menekan Submit, `finalizeSession()` berjalan di dalam `DB::transaction()`: menghapus jawaban lama, `StudentAnswer::insert()`, menghitung skor, lalu update `exam_sessions.status = 'selesai'` (memicu Trigger `after_exam_session_finished` ke `exam_logs`).
5. Jika pengajar mengaktifkan `is_remedial_granted`, siswa dapat menekan tombol remedial (`startRemedial`) yang mereset jawaban & sesi dalam `DB::transaction()`.

---

## Example
`app/Http/Controllers/Student/ExamController.php`
```php
DB::transaction(function () use ($session, $questions, $submittedAnswers, $totalBobot, &$skorDidapat, &$jumlahBenar, &$jumlahSalah) {
    StudentAnswer::where('exam_session_id', $session->id)->delete();
    // ... hitung benar/salah & kumpulkan $insertData
    StudentAnswer::insert($insertData);
    $skorAkhir = round(($skorDidapat / $totalBobot) * 100, 2);

    $session->update([
        'status'        => 'selesai',
        'waktu_selesai' => now(),
        'total_skor'    => $skorAkhir,
        'jumlah_benar'  => $jumlahBenar,
        'jumlah_salah'  => $jumlahSalah,
    ]);
});
```

---

## Edge Cases
- **Waktu habis saat siswa masih membuka halaman:** Cek `sisaDetik <= 0` di server melakukan auto-finalize sebelum merender soal.
- **Double submit saat status sudah `'selesai'`:** Langsung di-redirect ke `ujian.result` tanpa memproses ulang skor.
- **Siswa membuka `/ujian/hasil/{session}` milik teman:** Diblokir dengan `abort(403)`.
- **Siswa memulai remedial saat ujian masih dikunci admin:** Ditolak dan kembali dengan pesan error pengawas.

---

## Testing
- [x] Ujian berstatus `is_active = false` tidak bisa dimasuki siswa.
- [x] Submit jawaban menyimpan rincian `student_answers`, skor akhir di `exam_sessions`, dan row baru di `exam_logs` (via Trigger).
- [x] Halaman hasil menampilkan kunci jawaban dan pembahasan tiap butir soal.
- [x] Tombol remedial mereset sesi di `DB::transaction` dan mengembalikan status ke `'sedang_mengerjakan'`.

---

## Deployment
- [x] `php artisan migrate` (membuat 5 tabel CBT + Trigger MySQL `after_exam_session_finished` + kolom remedial)
- [x] `php artisan db:seed --class=CbtExamSeeder`
- **Rollback:** `php artisan migrate:rollback --step=2` (otomatis menjalankan `DROP TRIGGER IF EXISTS after_exam_session_finished`).

---

## Changelog & Catatan
- **2026-11-29:** Implementasi skema CBT 5 tabel, `DB::transaction`, MySQL Trigger audit log, serta alur remedial.
- **2026-12-01:** Audit Anti-Slop (menghapus animasi `animate-pulse`, menyeragamkan `rounded-2xl`, serta menaikkan kontras label durasi/KKM).

---

## Definition of Done
- [x] Seluruh acceptance criteria terpenuhi.
- [x] Transaksi database, trigger, dan alur remedial terverifikasi di source code.
- [x] Engineering Docs diperbarui.
