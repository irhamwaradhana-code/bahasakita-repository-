# LAPORAN CBT PPLG SEMESTER GANJIL

**BAHASAKITA**  
*Portal Belajar, Portofolio Karya & Evaluasi CBT Bahasa Indonesia*

- **Nama:** `[Isi Nama Lengkap]`
- **Rombel:** `[Isi Rombel, misal: PPLG XI-2]`
- **NIS:** `[Isi NIS]`
- **Rayon:** `[Isi Rayon]`
- **Sekolah:** SMK Wikrama Bogor

---

## Highlight

**BahasaKita** merupakan aplikasi website pembelajaran Bahasa Indonesia untuk siswa SMK Wikrama Bogor (Kurikulum Merdeka Kelas 10 Fase E dan Kelas 11 Fase F). Website ini menghubungkan data rombongan belajar (`rombels`), akun pengguna, materi pembelajaran per bab beserta tautan evaluasi eksternal, progres membaca siswa, portofolio karya, ujian berbasis komputer (*Computer-Based Test* / CBT) lengkap dengan *timer* dan fitur remedial, grafik statistik nilai, serta rekapitulasi laporan. Pengguna memiliki dua role utama, yaitu **Admin** (`admin`) dan **Siswa** (`siswa`), dengan hak akses yang dibatasi melalui *middleware*.

---

## Background and Problem Statement

Kegiatan pembelajaran mata pelajaran Bahasa Indonesia melibatkan berbagai aktivitas yang saling berkaitan, seperti penyampaian materi per tingkat kelas dan bab, pemantauan progres membaca siswa, pengumpulan karya portofolio, pelaksanaan ujian pemantapan (UTS/UAS) beserta remedial, hingga rekapitulasi nilai per rombongan belajar. Jika seluruh informasi tersebut dikelola secara terpisah, guru atau admin akan kesulitan memantau perkembangan belajar siswa dan menyusun laporan nilai, sedangkan siswa tidak memiliki satu pusat belajar yang terstruktur. Oleh karena itu, dibutuhkan website **BahasaKita** sebagai pusat pengelolaan pembelajaran, portofolio, dan evaluasi CBT Bahasa Indonesia agar proses belajar mengajar berjalan lebih terorganisasi dan mudah diakses sesuai hak akses masing-masing pengguna.

---

## Objective

Tujuan pembuatan **BahasaKita** adalah menyediakan sistem pembelajaran dan evaluasi terpadu yang membantu Admin/Guru dalam mengelola materi, ujian, serta laporan nilai, sekaligus memudahkan Siswa dalam mengakses materi, mencatat progres baca, mengunggah portofolio, dan mengikuti ujian CBT.

Fitur inti pada sistem meliputi:
1. **Autentikasi & Onboarding Siswa:** Registrasi dan login pengguna; siswa baru diarahkan mengisi kelas (`10`/`11`), rombel, dan semester aktif sebelum masuk ke beranda.
2. **Materi Pembelajaran & Progres Membaca:** Akses materi Kelas 10 dan Kelas 11 (Bab 1–6) beserta pencatatan otomatis riwayat baca (`reading_progress`) dan tautan Google Form evaluasi per bab (`materi_links`).
3. **Profil & Portofolio Karya:** Pengelolaan foto profil dan CRUD portofolio karya siswa (`portfolios`) lengkap dengan status ulasan dan nilai.
4. **Ujian CBT & Remedial:** Pengerjaan ujian pilihan ganda dengan *countdown timer*, kontrol buka/kunci ujian oleh Admin (`is_active`), penilaian otomatis, pengajuan/pemberian remedial, dan audit log hasil ujian.
5. **Manajemen Rombel, Statistik & Laporan:** CRUD data rombel, grafik statistik nilai (Chart.js), serta ekspor rekapitulasi nilai ke format Cetak A4, PDF, Excel (`.xlsx`), dan CSV.

---

## Tech Proposal

**BahasaKita** dikembangkan sebagai aplikasi web berbasis **Laravel** (versi `^13.17` pada PHP `^8.3`) dengan **Blade** sebagai *template engine* utama dan **Tailwind CSS v4** (`@tailwindcss/vite`) untuk antarmuka pengguna. Pengelolaan basis data menggunakan **Eloquent ORM** dengan dukungan transaksi database dan *trigger* SQL.

### Teknologi yang Digunakan
- **Laravel (`^13.17`) & PHP (`^8.3`):** Framework utama pengembangan aplikasi web.
- **Blade & Tailwind CSS (`^4.0.0`) + Vite (`^8.0.0`):** Penyusunan tampilan halaman antarmuka yang responsif.
- **Eloquent ORM:** Operasi CRUD, relasi antar tabel, filter, pencarian, dan pengurutan data.
- **Authentication & Middleware (`EnsureUserIsAdmin`):** Pembagian hak akses antara pengguna `admin` dan `siswa`.
- **Chart.js:** Visualisasi grafik statistik capaian nilai siswa pada halaman Admin.
- **Maatwebsite Excel (`^4.0`) & Barryvdh Laravel DomPDF (`^3.1`):** Kebutuhan ekspor laporan rekapitulasi nilai ke format `.xlsx`, `.csv`, dan `.pdf` (A4).

### Rencana Proses Database
Proses penyelesaian dan penilaian ujian CBT pada `ExamController::finalizeSession()` menggunakan `DB::transaction()` ketika sistem menyimpan seluruh jawaban siswa (`student_answers`) sekaligus mengunci status sesi ujian (`exam_sessions`) menjadi `'selesai'`. Seluruh operasi—mulai dari penghapusan jawaban sementara, penyisipan data `student_answers`, perhitungan skor total, hingga pembaruan status sesi—harus berhasil dijalankan sebagai satu kesatuan; jika terjadi kegagalan, perubahan dibatalkan (*rollback*) agar data jawaban dan nilai tidak tersimpan sebagian.

Selain itu, pada tingkat basis data terdapat *trigger* `after_exam_session_finished` (`AFTER UPDATE ON exam_sessions`) yang otomatis mencatat log resmi ke tabel `exam_logs` setiap kali status sesi ujian berubah menjadi `'selesai'`.

---

## ERD

```mermaid
erDiagram
    rombels ||--o{ users : "memiliki"
    users ||--o{ portfolios : "membuat"
    users ||--o{ reading_progress : "mencatat"
    users ||--o{ exam_sessions : "mengikuti"
    exams ||--o{ questions : "memiliki"
    exams ||--o{ exam_sessions : "memiliki"
    exam_sessions ||--o{ student_answers : "menyimpan"
    questions ||--o{ student_answers : "dijawab_pada"

    rombels {
        bigint id PK
        varchar nama_rombel
        varchar tingkat_kelas
        varchar jurusan
        timestamp created_at
        timestamp updated_at
    }

    users {
        bigint id PK
        varchar name
        varchar role
        varchar fase_kelas
        bigint rombel_id FK
        varchar semester_aktif
        varchar email UK
        varchar nis
        varchar rayon
        varchar pembimbing_siswa
        varchar sekolah
        varchar foto_profil
        text bio
        varchar password
        timestamp created_at
        timestamp updated_at
    }

    materi_links {
        bigint id PK
        tinyint kelas
        tinyint bab
        varchar judul_bab
        text google_form_url
        varchar deskripsi_tugas
        timestamp created_at
        timestamp updated_at
    }

    portfolios {
        bigint id PK
        bigint user_id FK
        varchar judul
        varchar tingkat_kelas
        text deskripsi
        varchar gambar_cover
        varchar status
        tinyint nilai
        timestamp created_at
        timestamp updated_at
    }

    reading_progress {
        bigint id PK
        bigint user_id FK
        tinyint kelas
        tinyint bab
        boolean is_completed
        datetime last_read_at
        timestamp created_at
        timestamp updated_at
    }

    exams {
        bigint id PK
        varchar judul
        text deskripsi
        varchar tingkat_kelas
        tinyint semester
        int durasi_menit
        boolean is_active
        tinyint kkm
        timestamp created_at
        timestamp updated_at
    }

    questions {
        bigint id PK
        bigint exam_id FK
        int nomor_urut
        text pertanyaan
        text pilihan_a
        text pilihan_b
        text pilihan_c
        text pilihan_d
        char kunci_jawaban
        int bobot
        text pembahasan
        timestamp created_at
        timestamp updated_at
    }

    exam_sessions {
        bigint id PK
        bigint user_id FK
        bigint exam_id FK
        datetime waktu_mulai
        datetime waktu_selesai
        decimal total_skor
        varchar status
        boolean is_remedial_granted
        varchar remedial_note
        int jumlah_benar
        int jumlah_salah
        timestamp created_at
        timestamp updated_at
    }

    student_answers {
        bigint id PK
        bigint exam_session_id FK
        bigint question_id FK
        char jawaban_dipilih
        boolean is_correct
        timestamp created_at
        timestamp updated_at
    }

    exam_logs {
        bigint id PK
        bigint exam_session_id
        bigint user_id
        decimal total_skor
        varchar status
        varchar keterangan
        datetime logged_at
    }
```

**Keterangan:** `PK` = Primary Key, `FK` = Foreign Key, `UK` = Unique Key. Satu rombel dapat memiliki banyak siswa (`users`). Satu siswa dapat memiliki banyak portofolio, catatan progres membaca (`reading_progress` unik per kombinasi `user_id`, `kelas`, `bab`), dan sesi ujian (`exam_sessions`). Satu ujian (`exams`) memiliki banyak butir soal (`questions`) dan banyak sesi pengerjaan siswa.

---

## Data Type

### 1. Table `users`
- `id`: BIGINT UNSIGNED (Primary Key, Auto Increment)
- `name`: VARCHAR(255) (NOT NULL)
- `role`: VARCHAR(20) (Default: `'siswa'`, NOT NULL)
- `fase_kelas`: VARCHAR(10) (Nullable; `'10'` atau `'11'`)
- `rombel_id`: BIGINT UNSIGNED (Foreign Key -> `rombels.id`, Nullable, `nullOnDelete`)
- `semester_aktif`: VARCHAR(10) (Nullable; `'1'` atau `'2'`)
- `email`: VARCHAR(255) (Unique, NOT NULL)
- `nis`: VARCHAR(20) (Nullable)
- `rayon`: VARCHAR(50) (Nullable)
- `pembimbing_siswa`: VARCHAR(100) (Nullable)
- `sekolah`: VARCHAR(100) (Default: `'SMK Wikrama Bogor'`)
- `foto_profil`: VARCHAR(255) (Nullable)
- `bio`: TEXT (Nullable)
- `email_verified_at`: TIMESTAMP (Nullable)
- `password`: VARCHAR(255) (NOT NULL)
- `remember_token`: VARCHAR(100) (Nullable)
- `created_at`: TIMESTAMP
- `updated_at`: TIMESTAMP

### 2. Table `rombels`
- `id`: BIGINT UNSIGNED (Primary Key, Auto Increment)
- `nama_rombel`: VARCHAR(50) (NOT NULL)
- `tingkat_kelas`: VARCHAR(10) (NOT NULL; `'10'` atau `'11'`)
- `jurusan`: VARCHAR(50) (Default: `'PPLG'`, NOT NULL)
- `created_at`: TIMESTAMP
- `updated_at`: TIMESTAMP

### 3. Table `materi_links`
- `id`: BIGINT UNSIGNED (Primary Key, Auto Increment)
- `kelas`: TINYINT UNSIGNED (NOT NULL; `10` atau `11`)
- `bab`: TINYINT UNSIGNED (NOT NULL; `1` s/d `6`)
- `judul_bab`: VARCHAR(255) (NOT NULL)
- `google_form_url`: TEXT (Nullable)
- `deskripsi_tugas`: VARCHAR(255) (Nullable)
- Unique: (`kelas`, `bab`)
- `created_at`: TIMESTAMP
- `updated_at`: TIMESTAMP

### 4. Table `portfolios`
- `id`: BIGINT UNSIGNED (Primary Key, Auto Increment)
- `user_id`: BIGINT UNSIGNED (Foreign Key -> `users.id`, NOT NULL, `cascadeOnDelete`)
- `judul`: VARCHAR(255) (NOT NULL)
- `tingkat_kelas`: VARCHAR(20) (Default: `'Kelas 10'`, NOT NULL)
- `deskripsi`: TEXT (NOT NULL)
- `gambar_cover`: VARCHAR(255) (Nullable)
- `status`: VARCHAR(30) (Default: `'Draft Ulasan'`, NOT NULL; `'Terverifikasi'` atau `'Draft Ulasan'`)
- `nilai`: TINYINT UNSIGNED (Nullable)
- `created_at`: TIMESTAMP
- `updated_at`: TIMESTAMP

### 5. Table `reading_progress`
- `id`: BIGINT UNSIGNED (Primary Key, Auto Increment)
- `user_id`: BIGINT UNSIGNED (Foreign Key -> `users.id`, NOT NULL, `cascadeOnDelete`)
- `kelas`: TINYINT UNSIGNED (NOT NULL; `10` atau `11`)
- `bab`: TINYINT UNSIGNED (NOT NULL; `1` s/d `6`)
- `is_completed`: BOOLEAN (Default: `true`)
- `last_read_at`: DATETIME (NOT NULL)
- Unique: (`user_id`, `kelas`, `bab`)
- `created_at`: TIMESTAMP
- `updated_at`: TIMESTAMP

### 6. Table `exams`
- `id`: BIGINT UNSIGNED (Primary Key, Auto Increment)
- `judul`: VARCHAR(255) (NOT NULL)
- `deskripsi`: TEXT (Nullable)
- `tingkat_kelas`: VARCHAR(10) (Default: `'10'`, NOT NULL)
- `semester`: TINYINT UNSIGNED (Default: `1`, NOT NULL)
- `durasi_menit`: INT (Default: `45`, NOT NULL)
- `is_active`: BOOLEAN (Default: `false`, NOT NULL)
- `kkm`: TINYINT UNSIGNED (Default: `75`, NOT NULL)
- `created_at`: TIMESTAMP
- `updated_at`: TIMESTAMP

### 7. Table `questions`
- `id`: BIGINT UNSIGNED (Primary Key, Auto Increment)
- `exam_id`: BIGINT UNSIGNED (Foreign Key -> `exams.id`, NOT NULL, `cascadeOnDelete`)
- `nomor_urut`: INT (Default: `1`, NOT NULL)
- `pertanyaan`: TEXT (NOT NULL)
- `pilihan_a`: TEXT (NOT NULL)
- `pilihan_b`: TEXT (NOT NULL)
- `pilihan_c`: TEXT (NOT NULL)
- `pilihan_d`: TEXT (NOT NULL)
- `kunci_jawaban`: CHAR(1) (NOT NULL; `'A'`, `'B'`, `'C'`, atau `'D'`)
- `bobot`: INT (Default: `10`, NOT NULL)
- `pembahasan`: TEXT (Nullable)
- `created_at`: TIMESTAMP
- `updated_at`: TIMESTAMP

### 8. Table `exam_sessions`
- `id`: BIGINT UNSIGNED (Primary Key, Auto Increment)
- `user_id`: BIGINT UNSIGNED (Foreign Key -> `users.id`, NOT NULL, `cascadeOnDelete`)
- `exam_id`: BIGINT UNSIGNED (Foreign Key -> `exams.id`, NOT NULL, `cascadeOnDelete`)
- `waktu_mulai`: DATETIME (NOT NULL)
- `waktu_selesai`: DATETIME (Nullable)
- `total_skor`: DECIMAL(5,2) (Default: `0`)
- `status`: VARCHAR(30) (Default: `'sedang_mengerjakan'`, NOT NULL; `'sedang_mengerjakan'` atau `'selesai'`)
- `is_remedial_granted`: BOOLEAN (Default: `false`)
- `remedial_note`: VARCHAR(255) (Nullable)
- `jumlah_benar`: INT (Default: `0`)
- `jumlah_salah`: INT (Default: `0`)
- `created_at`: TIMESTAMP
- `updated_at`: TIMESTAMP

### 9. Table `student_answers`
- `id`: BIGINT UNSIGNED (Primary Key, Auto Increment)
- `exam_session_id`: BIGINT UNSIGNED (Foreign Key -> `exam_sessions.id`, NOT NULL, `cascadeOnDelete`)
- `question_id`: BIGINT UNSIGNED (Foreign Key -> `questions.id`, NOT NULL, `cascadeOnDelete`)
- `jawaban_dipilih`: CHAR(1) (Nullable)
- `is_correct`: BOOLEAN (Default: `false`)
- `created_at`: TIMESTAMP
- `updated_at`: TIMESTAMP

### 10. Table `exam_logs`
- `id`: BIGINT UNSIGNED (Primary Key, Auto Increment)
- `exam_session_id`: BIGINT UNSIGNED (NOT NULL)
- `user_id`: BIGINT UNSIGNED (NOT NULL)
- `total_skor`: DECIMAL(5,2) (NOT NULL)
- `status`: VARCHAR(50) (NOT NULL)
- `keterangan`: VARCHAR(255) (NOT NULL)
- `logged_at`: DATETIME (NOT NULL)

---

## To Be Discussed

1. Apakah verifikasi dan pemberian nilai portofolio karya siswa (`status` & `nilai` pada tabel `portfolios`) akan diberikan fitur form khusus di panel Admin/Guru?
2. Apakah jumlah maksimal kesempatan remedial per ujian perlu dibatasi, atau tetap mengikuti persetujuan manual dari Admin/Guru?
3. Apakah perlu pemisahan role antara **Admin** (pengelola sistem & rombel) dan **Guru** (pengelola soal, nilai, dan laporan), atau cukup digabung dalam satu role `admin`?
4. Apakah pengerjaan soal CBT di masa mendatang perlu mendukung tipe soal selain pilihan ganda (seperti esai atau isian singkat)?
5. Apakah siswa diperbolehkan mengunduh sertifikat atau transkrip nilai ujian secara mandiri dari halaman hasil ujian?

---

## User and Data Flow Chart

```mermaid
flowchart TD
    A["Mulai<br/>Pengguna membuka website BahasaKita"] --> B["Login / Register<br/>Siswa dapat register mandiri; Admin via akun terdaftar"]
    B --> C{"Periksa Role<br/>Admin atau Siswa"}

    C -->|Admin| D["Dashboard Admin<br/>Ringkasan statistik & kontrol utama"]
    D --> D1["Kelola Rombel & Tautan Materi"]
    D --> D2["Kelola Ujian CBT, Bank Soal, Sakelar & Remedial"]
    D --> D3["Statistik Nilai & Export Laporan (A4/PDF/Excel/CSV)"]

    C -->|Siswa| E{"Sudah Onboarding?"}
    E -->|Belum| F["Halaman Onboarding<br/>Pilih Kelas, Rombel & Semester"]
    F --> G["Beranda Siswa"]
    E -->|Sudah| G
    G --> G1["Baca Materi Kelas 10/11 & Catat Progres"]
    G --> G2["Profil & CRUD Portofolio Karya"]
    G --> G3["Ikuti Ujian CBT (jika sakelar aktif) & Lihat Hasil"]

    D1 --> Z["Selesai / Kembali ke Dashboard"]
    D2 --> Z
    D3 --> Z
    G1 --> Z
    G2 --> Z
    G3 --> Z
```

**Catatan:** Setiap akun memiliki satu role utama (`admin` atau `siswa`). Siswa yang baru mendaftar wajib menyelesaikan tahap **Onboarding** (memilih `fase_kelas`, `rombel_id`, dan `semester_aktif`) sebelum diarahkan ke beranda. Siswa hanya dapat masuk ke halaman pengerjaan ujian apabila sakelar ujian (`is_active`) sedang dibuka oleh Admin.

---

## Stories, Data Source, Form Validation

### User Stories
- **Sebagai Admin/Guru**, saya dapat mengelola data rombel, mengatur tautan evaluasi per bab, membuat ujian beserta bank soalnya, membuka/mengunci akses ujian, memberikan izin remedial, memantau statistik nilai, dan mengekspor laporan nilai resmi agar kegiatan evaluasi berjalan terpusat.
- **Sebagai Siswa**, saya dapat mendaftar akun, memilih rombel dan semester pada onboarding, membaca materi Bahasa Indonesia sesuai tingkat kelas, melihat progres membaca, mengelola portofolio karya, serta mengerjakan ujian CBT dan melihat hasil evaluasinya.

### Data Source
Data pengguna (`users`) berasal dari proses registrasi mandiri siswa serta *seeder* akun Admin (`AdminSeeder`). Data rombel (`rombels`), tautan materi (`materi_links`), paket ujian (`exams`), dan bank soal (`questions`) dikelola oleh Admin. Data progres membaca (`reading_progress`), portofolio (`portfolios`), serta sesi dan jawaban ujian (`exam_sessions`, `student_answers`) dihasilkan dari aktivitas siswa saat menggunakan aplikasi.

### Form Validation
- **Login & Register (`AuthController`):**
  - `email` wajib diisi, berformat email valid, dan unik pada tabel `users` saat registrasi.
  - `password` wajib diisi dan minimal 8 karakter saat registrasi.
  - `name` (maks. 100 karakter), `nis` (maks. 20 karakter), dan `rayon` (harus sesuai daftar rayon resmi) wajib diisi saat registrasi.
- **Onboarding (`OnboardingController`):**
  - `fase_kelas` wajib bernilai `10` atau `11`, `rombel_id` harus terdaftar pada tabel `rombels`, dan `semester_aktif` bernilai `1` atau `2`.
- **Profil & Portofolio (`ProfileController`):**
  - Foto profil wajib berupa gambar (`jpeg`, `png`, `jpg`, `webp`) dengan ukuran maksimal 2MB (`max:2048`).
  - Portofolio mewajibkan `judul` (maks. 255 karakter), `tingkat_kelas` (`Kelas 10` atau `Kelas 11`), `deskripsi`, dan `gambar_cover` opsional berformat gambar maksimal 3MB (`max:3072`).
- **Ujian & Bank Soal (`ExamControlController`):**
  - Pembuatan ujian mewajibkan `judul`, `tingkat_kelas` (`10`/`11`), `semester` (`1`/`2`), `durasi_menit` (5–180 menit), dan `kkm` (50–100).
  - Penambahan soal mewajibkan `pertanyaan`, keempat pilihan (`pilihan_a` s/d `pilihan_d`), `kunci_jawaban` (`A`, `B`, `C`, atau `D`), dan `bobot` (1–100).

---

## Related and Impacted Feature

Fitur-fitur pada **BahasaKita** saling terhubung melalui relasi `users`, `rombels`, `exams`, `questions`, dan `exam_sessions`.

### Hubungan Antarfitur
- **Onboarding & Profil Siswa** menghubungkan `users` dengan `rombels` sehingga materi dan ujian yang tampil otomatis menyesuaikan tingkat kelas siswa.
- **Materi Pembelajaran & Progres Baca** menghubungkan aktivitas baca siswa ke tabel `reading_progress` serta menampilkan tautan tugas dari `materi_links`.
- **Ujian CBT & Bank Soal** menghubungkan `exams` dengan `questions`, lalu merekam pengerjaan siswa pada `exam_sessions` dan `student_answers`.
- **Audit Log & Laporan Nilai** memanfaatkan data `exam_sessions`, `exam_logs`, `portfolios`, dan `rombels` untuk menyusun grafik di `StatistikController` serta ekspor dokumen di `LaporanController`.

### Dampak Perubahan Data
- Perubahan data `rombel_id` atau `fase_kelas` pada siswa akan memengaruhi pengelompokan laporan per rombel serta daftar ujian yang muncul di halaman siswa.
- Penghapusan data pada `rombels` menggunakan `nullOnDelete()` sehingga akun siswa tidak ikut terhapus, namun `rombel_id` menjadi kosong.
- Penghapusan data pada `exams` menggunakan `cascadeOnDelete()` yang turut menghapus `questions` dan `exam_sessions` terkait, sehingga harus dilakukan secara hati-hati agar riwayat nilai siswa tidak hilang.
- Pengubahan status `is_active` pada ujian langsung berdampak pada akses siswa untuk memulai atau melanjutkan ujian CBT.

---

## User Interface

Antarmuka **BahasaKita** dirancang bersih dan terpisah antara tampilan **Siswa** dan **Admin** menggunakan Blade layout serta komponen Tailwind CSS.

### Rencana Halaman Utama
1. **Halaman Login & Register:** Akses masuk dan pendaftaran akun siswa.
2. **Halaman Onboarding Siswa:** Pemilihan kelas, rombel, dan semester aktif.
3. **Beranda Siswa:** Ringkasan progres membaca dan navigasi cepat materi/ujian.
4. **Halaman Materi Kelas 10 & Kelas 11 serta Detail Bab:** Tampilan modul belajar per bab dan tautan evaluasi Google Form.
5. **Halaman Profil & Portofolio:** Pengelolaan biodata, foto profil, dan karya portofolio siswa.
6. **Halaman Daftar Ujian, Pengerjaan CBT & Hasil:** Daftar ujian aktif, lembar soal dengan *timer*, serta rincian skor dan status ketuntasan KKM.
7. **Dashboard Admin:** Ringkasan data siswa, rombel, ujian, dan aktivitas sistem.
8. **Halaman Manajemen Rombel & Tautan Materi:** Pengelolaan kelas/rombel dan link evaluasi bab.
9. **Halaman Kontrol Ujian, Bank Soal & Audit Log:** Pengaturan sakelar ujian, CRUD soal, persetujuan remedial, dan log *trigger* ujian.
10. **Halaman Statistik & Laporan:** Grafik nilai Chart.js serta pratinjau cetak A4 dan tombol unduh PDF/Excel/CSV.

---

## Glossary

- **Authentication:** Proses memverifikasi identitas pengguna saat masuk (`login`) ke dalam aplikasi.
- **Authorization:** Pengaturan hak akses untuk membatasi halaman dan aksi berdasarkan role (`admin` atau `siswa`).
- **Blade:** *Template engine* bawaan Laravel untuk menyusun tampilan halaman web.
- **CBT (Computer-Based Test):** Sistem pelaksanaan ujian berbasis komputer dengan penilaian otomatis.
- **CRUD:** *Create, Read, Update, Delete*; operasi dasar pengolahan data.
- **Database Transaction:** Sekumpulan operasi database (`DB::transaction()`) yang dijalankan sebagai satu kesatuan atomik (*commit* atau *rollback*).
- **Database Trigger:** Prosedur otomatis di tingkat basis data (`after_exam_session_finished`) yang berjalan ketika terjadi perubahan data tertentu.
- **DomPDF:** Library Laravel untuk menghasilkan file PDF dari tampilan HTML/Blade.
- **Eloquent ORM:** Fitur Laravel untuk berinteraksi dengan database menggunakan model dan relasi objek.
- **KKM:** Kriteria Ketuntasan Minimal sebagai batas skor kelulusan ujian siswa.
- **Maatwebsite Excel:** Library Laravel untuk mengekspor data ke format spreadsheet (`.xlsx` / `.csv`).
- **Middleware:** Lapisan penyaring HTTP *request* sebelum masuk ke *controller* (contoh: `EnsureUserIsAdmin`).
- **Migration:** Berkas kode Laravel untuk mendefinisikan dan mengelola skema tabel database secara terstruktur.
- **Onboarding:** Tahap pengisian informasi awal akademik siswa (kelas, rombel, semester) setelah registrasi.
- **Rombel:** Rombongan belajar atau kelas tempat siswa terdaftar.

---

## Discussion

1. Bagaimana mekanisme penilaian dan verifikasi portofolio karya siswa oleh guru/admin ke depannya?
2. Apakah diperlukan fitur impor soal massal (misalnya dari template Excel) pada modul Bank Soal Admin?
3. Apakah batas maksimal percobaan remedial perlu diatur secara sistem pada setiap paket ujian?
4. Format laporan rekapitulasi nilai (A4, PDF, Excel, atau CSV) mana yang menjadi standar utama pengumpulan nilai di sekolah?
5. Apakah data `exam_logs` hasil *trigger* database perlu diekspor juga sebagai lampiran berita acara ujian CBT?
