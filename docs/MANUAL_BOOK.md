# BUKU PANDUAN PENGGUNA (MANUAL BOOK)

## **BahasaKita** — Portal Belajar & Evaluasi Bahasa Indonesia

**SMK Wikrama Bogor**  
Kurikulum Merdeka · Kelas 10 (Fase E) & Kelas 11 (Fase F)

---

## Kata Pengantar

Puji dan syukur ke hadirat Tuhan Yang Maha Esa atas segala rahmat dan karunia-Nya sehingga **Buku Panduan Pengguna (User Manual) BahasaKita** dapat disusun dan diselesaikan dengan baik.

**BahasaKita** merupakan aplikasi berbasis web yang dikembangkan untuk mendukung proses pembelajaran, pengelolaan karya portofolio, serta evaluasi belajar mata pelajaran Bahasa Indonesia di **SMK Wikrama Bogor**. Aplikasi ini hadir untuk mempermudah siswa dalam mengakses modul materi Kurikulum Merdeka (Kelas 10 dan Kelas 11), memantau progres membaca, mengumpulkan portofolio karya, serta mengikuti ujian berbasis komputer (*Computer-Based Test* / CBT) secara mandiri dan terstruktur.

Di sisi lain, bagi Admin/Guru, BahasaKita menyediakan panel manajemen terpadu untuk mengelola data rombongan belajar (rombel), mengatur bank soal dan sakelar akses ujian, memperbarui tautan evaluasi Google Form per bab, memantau grafik statistik capaian belajar, hingga mengekspor rekapitulasi nilai resmi dalam format Excel, CSV, PDF, maupun cetak A4.

Buku panduan ini disusun sebagai acuan bagi **Siswa** maupun **Admin/Guru** dalam mengoperasikan seluruh fitur BahasaKita. Setiap bagian dilengkapi dengan diagram alur dan tangkapan layar (*screenshot*) antarmuka aplikasi beserta penomoran langkah agar mudah dipahami dan diikuti.

Semoga buku panduan ini dapat memberikan manfaat dan membantu seluruh pengguna dalam memanfaatkan sistem **BahasaKita** secara optimal.

---

## Daftar Isi

1. [Tentang Aplikasi BahasaKita](#1-tentang-aplikasi-bahasakita)
2. [Pengguna Aplikasi (Role)](#2-pengguna-aplikasi-role)
3. [Alur Program (Flowchart)](#3-alur-program-flowchart)
4. [Interface Aplikasi: Autentikasi & Onboarding](#4-interface-aplikasi-autentikasi--onboarding)
   - [4.1 Register Akun Siswa](#41-register-akun-siswa)
   - [4.2 Login Pengguna](#42-login-pengguna)
   - [4.3 Onboarding Siswa (Pilih Kelas, Rombel & Semester)](#43-onboarding-siswa-pilih-kelas-rombel--semester)
5. [Interface Aplikasi: Panduan Siswa](#5-interface-aplikasi-panduan-siswa)
   - [5.1 Beranda & Progres Membaca](#51-beranda--progres-membaca)
   - [5.2 Daftar Materi Pembelajaran (Kelas 10 & 11)](#52-daftar-materi-pembelajaran-kelas-10--11)
   - [5.3 Detail Bab Materi & Evaluasi](#53-detail-bab-materi--evaluasi)
   - [5.4 Pemantapan Materi & Ujian CBT](#54-pemantapan-materi--ujian-cbt)
   - [5.5 Profil Pengguna & Portofolio Karya](#55-profil-pengguna--portofolio-karya)
6. [Interface Aplikasi: Panduan Admin / Guru](#6-interface-aplikasi-panduan-admin--guru)
   - [6.1 Dashboard Ringkasan Admin](#61-dashboard-ringkasan-admin)
   - [6.2 Manajemen Ulangan, Bank Soal & Sakelar Akses](#62-manajemen-ulangan-bank-soal--sakelar-akses)
   - [6.3 Data Master Rombel Kelas](#63-data-master-rombel-kelas)
   - [6.4 Kelola Link Google Form Per Bab](#64-kelola-link-google-form-per-bab)
   - [6.5 Statistik & Grafik Nilai Siswa](#65-statistik--grafik-nilai-siswa)
   - [6.6 Rekapitulasi Laporan Nilai & Ekspor Dokumen](#66-rekapitulasi-laporan-nilai--ekspor-dokumen)

---

## 1. Tentang Aplikasi BahasaKita

**BahasaKita** adalah portal pembelajaran dan evaluasi Bahasa Indonesia berbasis web untuk jenjang SMK (Kelas 10 / Fase E dan Kelas 11 / Fase F) yang mengacu pada Kurikulum Merdeka.

Fitur utama yang tersedia di dalam sistem meliputi:
- **Modul Pembelajaran Terstruktur**: 6 Bab materi untuk Kelas 10 dan 6 Bab materi untuk Kelas 11, lengkap dengan tujuan pembelajaran, estimasi waktu baca, pencatatan progres membaca otomatis, serta tautan evaluasi Google Form.
- **Pemantapan & Ujian CBT**: Sistem evaluasi sumatif (UTS/UAS/Ulangan) dengan penghitung waktu mundur (*timer countdown*), penyimpanan jawaban aman, penilaian otomatis berbasis KKM, dan fitur remedial.
- **Profil & Portofolio Karya**: Halaman identitas akademik siswa (NIS, Rayon, Pembimbing Siswa, Rombel) serta pengelolaan portofolio karya sastra/literasi.
- **Panel Manajemen Admin/Guru**: Pengelolaan rombel, kontrol akses ujian (buka/kunci), bank soal, tautan Google Form, visualisasi grafik statistik (Chart.js), dan ekspor laporan nilai resmi (Excel, CSV, PDF, Cetak A4).

---

## 2. Pengguna Aplikasi (Role)

Aplikasi BahasaKita memiliki dua tingkat pengguna (*role*):

| No | Role | Hak Akses & Fungsi Utama |
| :--- | :--- | :--- |
| 1 | **Siswa** | Mendaftar akun, memilih kelas/rombel saat onboarding, membaca materi Kelas 10 & 11, memantau progres membaca, mengerjakan ujian CBT, dan mengelola portofolio karya di profil. |
| 2 | **Admin / Guru** | Mengakses panel admin untuk mengelola ulangan & bank soal, membuka/mengunci akses ujian, mengelola data master rombel, mengatur link Google Form per bab, melihat grafik statistik nilai, dan mencetak/mengekspor laporan nilai. |

---

## 3. Alur Program (Flowchart)

Berikut adalah alur penggunaan aplikasi BahasaKita untuk **Siswa** dan **Admin/Guru**:

```mermaid
flowchart TD
    Start([Buka Aplikasi BahasaKita]) --> Login{Sudah Punya Akun?}
    Login -- Belum --> Register[Halaman Register Siswa]
    Register --> Onboarding[Onboarding: Pilih Kelas, Rombel & Semester]
    Login -- Sudah --> FormLogin[Halaman Login]
    FormLogin --> CekRole{Cek Role Pengguna}

    CekRole -- Admin --> AdminDash[Dashboard Admin]
    AdminDash --> AdminUjian[Manajemen Ulangan & Bank Soal]
    AdminDash --> AdminRombel[Master Data Rombel]
    AdminDash --> AdminLink[Kelola Link Google Form]
    AdminDash --> AdminStat[Statistik & Grafik Nilai]
    AdminDash --> AdminLap[Rekap Laporan & Ekspor PDF/Excel]

    CekRole -- Siswa --> CekOnboard{Sudah Onboarding?}
    CekOnboard -- Belum --> Onboarding
    CekOnboard -- Sudah --> Beranda[Beranda Siswa & Progres Membaca]
    Onboarding --> Beranda

    Beranda --> Materi[Materi Kelas 10 / 11]
    Materi --> BacaBab[Baca Detail Bab & Isi Google Form]
    Beranda --> Ujian[Pemantapan / Ujian CBT]
    Ujian --> Hasil[Hasil Ujian & Remedial]
    Beranda --> Profil[Profil & Portofolio Karya]
```

---

## 4. Interface Aplikasi: Autentikasi & Onboarding

### 4.1 Register Akun Siswa

Halaman **Register** digunakan oleh siswa baru untuk membuat akun agar dapat mengakses portal BahasaKita.

![Halaman Register BahasaKita](./images/annotated/02_register.png)

**Langkah-langkah Pendaftaran:**
1. **(1) Nama Lengkap**: Masukkan nama lengkap siswa pada kolom yang tersedia.
2. **(2) NIS Siswa & Rayon**: Isi Nomor Induk Siswa (NIS) dan pilih **Rayon** dari daftar dropdown. Sistem akan otomatis menampilkan nama **Pembimbing Siswa (PS)** sesuai rayon yang dipilih.
3. **(3) Alamat Email & Password**: Masukkan alamat email aktif yang belum terdaftar dan buat password (minimal 8 karakter).
4. **(4) Daftar Sekarang**: Klik tombol **Daftar Sekarang** untuk menyimpan akun. Setelah berhasil, siswa akan langsung diarahkan ke halaman **Onboarding**. *(Jika sudah memiliki akun, klik tautan **Masuk di sini** di bagian bawah).*

---

### 4.2 Login Pengguna

Halaman **Login** digunakan oleh Siswa maupun Admin/Guru untuk masuk ke dalam sistem menggunakan email dan password yang telah terdaftar.

![Halaman Login BahasaKita](./images/annotated/01_login.png)

**Langkah-langkah Login:**
1. **(1) Alamat Email**: Masukkan alamat email akun BahasaKita Anda.
2. **(2) Password**: Masukkan kata sandi akun Anda (klik ikon mata di sisi kanan untuk menampilkan/menyembunyikan password). Centang **Ingat Saya** jika ingin sesi login tetap tersimpan.
3. **(3) Masuk Sekarang**: Klik tombol **Masuk Sekarang**. Sistem otomatis mengarahkan Admin ke **Dashboard Admin**, sedangkan Siswa ke **Onboarding** (jika baru pertama kali) atau langsung ke **Beranda Siswa**.
4. **(4) Daftar Sekarang**: Jika belum memiliki akun siswa, klik tautan **Daftar Sekarang** untuk menuju halaman registrasi.

---

### 4.3 Onboarding Siswa (Pilih Kelas, Rombel & Semester)

Halaman **Onboarding** muncul satu kali setelah siswa baru selesai mendaftar atau login pertama kali, untuk menyesuaikan modul pembelajaran dengan kelas dan rombel aktif.

![Halaman Onboarding Siswa](./images/annotated/03_onboarding.png)

**Langkah-langkah Onboarding:**
1. **(1) Pilih Tingkat Kelas**: Klik kartu **Kelas 10** atau **Kelas 11** sesuai tingkat kelas Anda saat ini.
2. **(2) Pilih Rombel**: Pilih rombongan belajar (rombel) Anda (misalnya `PPLG X-1`, `PPLG XI-1`, dan seterusnya).
3. **(3) Pilih Semester**: Pilih **Semester 1 (Ganjil)** atau **Semester 2 (Genap)**.
4. **(4) Mulai Belajar**: Klik tombol **Mulai Belajar** untuk menyimpan pengaturan dan masuk ke halaman Beranda Siswa.

---

## 5. Interface Aplikasi: Panduan Siswa

### 5.1 Beranda & Progres Membaca

Halaman **Beranda** merupakan tampilan utama siswa setelah login, yang menampilkan menu navigasi, *carousel* informasi, dan ringkasan progres membaca materi.

![Halaman Beranda Siswa](./images/annotated/04_student_beranda.png)

**Keterangan Elemen:**
1. **(1) Menu Navigasi Utama**: Akses cepat ke halaman **Beranda**, **Materi Kelas 10**, **Materi Kelas 11**, **Pemantapan**, dan **Profil**.
2. **(2) Info Akun & Tombol Logout**: Menampilkan nama siswa, asal sekolah, inisial/foto profil, serta tombol **Keluar (ikon pintu)** di pojok kanan atas untuk logout dari sistem.
3. **(3) Carousel Informasi**: Banner visual yang dapat digeser menggunakan tombol panah kiri/kanan.
4. **(4) Progres Membaca Bab Materi**: Menampilkan persentase ketuntasan membaca bab materi Kurikulum Merdeka. Gunakan tombol **Kelas 10** / **Kelas 11** di sisi kanan untuk beralih melihat progres masing-masing tingkat kelas.

---

### 5.2 Daftar Materi Pembelajaran (Kelas 10 & 11)

Halaman **Materi** menampilkan daftar 6 bab pembelajaran Bahasa Indonesia yang dibagi ke dalam **Semester 1 (Ganjil)** (Bab 1–3) dan **Semester 2 (Genap)** (Bab 4–6).

![Halaman Daftar Materi Siswa](./images/annotated/05_student_materi.png)

**Keterangan Elemen:**
1. **(1) Menu Materi Kelas 10 / 11**: Pilih tingkat kelas yang ingin dipelajari melalui bilah navigasi atas.
2. **(2) Kartu Bab Materi**: Setiap kartu menampilkan nomor bab, judul materi, deskripsi singkat kompetensi, dan estimasi durasi belajar.
3. **(3) Tombol Baca Materi**: Klik tombol **Baca Materi** pada bab yang dipilih untuk membuka halaman isi materi lengkap.

---

### 5.3 Detail Bab Materi & Evaluasi

Halaman **Detail Bab** menyajikan isi modul pembelajaran secara lengkap beserta tujuan pembelajaran dan tautan tugas/evaluasi mandiri.

![Halaman Detail Materi Siswa](./images/annotated/06_student_materi_detail.png)

**Keterangan Elemen:**
1. **(1) Breadcrumb Navigasi**: Menampilkan posisi halaman saat ini (`Beranda / Materi Kelas 10 / Bab 1`) dan memudahkan kembali ke daftar materi.
2. **(2) Header Bab & Estimasi Waktu**: Menampilkan informasi Bab, Kelas, Semester, judul lengkap materi, serta estimasi waktu baca.
3. **(3) Tujuan Pembelajaran & Isi Modul**: Berisi daftar capaian pembelajaran yang harus dikuasai siswa, diikuti uraian materi lengkap hingga bagian evaluasi Google Form di akhir halaman.

---

### 5.4 Pemantapan Materi & Ujian CBT

Halaman **Pemantapan** digunakan siswa untuk melihat daftar ujian sumatif (UTS, UAS, atau Ulangan Harian) yang aktif untuk tingkat kelasnya.

![Halaman Pemantapan Ujian Siswa](./images/annotated/07_student_ujian.png)

**Keterangan Elemen:**
1. **(1) Header Pemantapan Materi & Evaluasi Sumatif**: Judul dan keterangan halaman evaluasi mandiri siswa.
2. **(2) Tombol Kembali ke Beranda**: Tombol pintas untuk kembali ke halaman Beranda Siswa.
3. **(3) Daftar / Status Jadwal Ujian**: Menampilkan daftar ujian yang tersedia beserta status aksesnya (**Dibuka** atau **Dikunci** oleh pengawas). Jika belum ada jadwal ujian untuk kelas siswa, sistem akan menampilkan pemberitahuan seperti pada gambar. Saat ujian dibuka dan dikerjakan, siswa akan melihat soal pilihan ganda dengan *timer countdown* otomatis serta halaman hasil nilai dan status kelulusan KKM setelah selesai.

---

### 5.5 Profil Pengguna & Portofolio Karya

Halaman **Profil** menampilkan informasi akun, data akademik siswa, statistik portofolio, serta pengelolaan foto profil dan karya siswa.

![Halaman Profil Siswa](./images/annotated/08_student_profil.png)

**Keterangan Elemen:**
1. **(1) Identitas & Foto Profil**: Menampilkan foto profil (atau 2 huruf inisial nama jika belum mengunggah foto), nama lengkap, badge **Siswa Aktif**, dan alamat email.
2. **(2) Data Akademik**: Menampilkan detail **NIS**, **Sekolah**, **Kelas & Rombel**, **Rayon**, **Wali Pengajar (PS)**, dan tanggal **Bergabung**.
3. **(3) Statistik Portofolio**: Ringkasan jumlah **Portofolio** yang diunggah, jumlah karya **Terverifikasi**, dan **Rata-rata Nilai**.
4. **(4) Ganti / Hapus Foto Profil**: Klik tombol **Ganti / Hapus Foto Profil** untuk mengunggah foto baru (format JPEG, PNG, JPG, WEBP maks. 2MB) atau menghapus foto kustom. Di bagian bawah halaman profil juga tersedia bagian untuk menambah, mengedit, dan menghapus **Portofolio Karya**.

---

## 6. Interface Aplikasi: Panduan Admin / Guru

### 6.1 Dashboard Ringkasan Admin

Setelah login sebagai Admin (`role: admin`), pengguna akan diarahkan ke **Dashboard Ringkasan** sebagai pusat kendali utama.

![Dashboard Admin BahasaKita](./images/annotated/09_admin_dashboard.png)

**Keterangan Elemen:**
1. **(1) Tombol Lihat Halaman Siswa & Keluar**: Tombol **Lihat Halaman Siswa** membuka tampilan portal siswa di tab baru untuk pratinjau, sedangkan tombol **Keluar** digunakan untuk logout dari panel admin.
2. **(2) Tombol Kontrol Akses Ulangan**: Pintasan cepat menuju halaman Manajemen Ulangan & Sakelar Akses.
3. **(3) Ringkasan Data Utama**: Menampilkan jumlah **Total Siswa Terdaftar** dan **Total Rombel Aktif** (Kelas 10 & Kelas 11).
4. **(4) Kartu Akses Cepat**: Tiga kartu menu utama menuju **Kontrol & Kelola Ulangan**, **Grafik Nilai Siswa**, dan **Rekap Laporan Nilai**. Menu lengkap juga dapat diakses melalui tombol ikon garis tiga (*sidebar*) di pojok kiri atas.

---

### 6.2 Manajemen Ulangan, Bank Soal & Sakelar Akses

Halaman **Manajemen & Kontrol Ulangan** digunakan guru/admin untuk membuat jadwal ulangan, mengelola butir soal, membuka/mengunci akses ujian siswa, serta memantau peserta yang telah selesai mengerjakan.

![Halaman Manajemen Ujian Admin](./images/annotated/10_admin_ujian.png)

**Keterangan Elemen:**
1. **(1) + Buat Ulangan Baru**: Klik untuk membuka form pembuatan ulangan baru (mengisi Judul, Deskripsi, Tingkat Kelas 10/11, Semester 1/2, Durasi Menit, dan nilai KKM).
2. **(2) Kartu Daftar Ulangan / Ujian Aktif**: Menampilkan detail ujian meliputi tingkat kelas, semester, KKM, status akses (**DIBUKA** / **DIKUNCI**), jumlah butir **Bank Soal**, **Durasi**, dan jumlah **Peserta**.
3. **(3) Kelola Soal, Edit & Hapus**:
   - Klik **Kelola Soal** untuk menambah, mengedit, atau menghapus soal pilihan ganda pada ujian tersebut.
   - Klik **Edit** untuk mengubah informasi jadwal/durasi/KKM ujian, atau ikon **Tempat Sampah** untuk menghapus ujian.
4. **(4) Sakelar Buka / Kunci Ujian**: Klik tombol **Kunci Ujian** (atau **Buka Ujian**) untuk mengontrol secara *real-time* apakah siswa boleh masuk mengerjakan ujian tersebut.

Di bagian bawah halaman ini juga tersedia **Daftar Peserta Selesai & Kontrol Remedial** (dengan filter Rombel, Ujian, Status KKM, pencarian Nama/NIS, pengurutan, serta tombol pemberian izin remedial atau reset sesi ujian).

---

### 6.3 Data Master Rombel Kelas

Halaman **Data Master Rombel** digunakan untuk mengelola daftar rombongan belajar (kelas) peserta didik di Kelas 10 dan Kelas 11.

![Halaman Master Rombel Admin](./images/annotated/11_admin_rombel.png)

**Keterangan Elemen:**
1. **(1) + Tambah Rombel Baru**: Klik untuk menambahkan rombel baru dengan mengisi Nama Rombel (unik), Tingkat Kelas (10 atau 11), dan Jurusan.
2. **(2) Filter Tingkat Kelas**: Tab filter untuk menampilkan rombel **Kelas 10**, **Kelas 11**, atau **Semua Rombel**.
3. **(3) Tabel Daftar Rombel & Kolom Aksi**: Menampilkan Nama Rombel, Tingkat Kelas, Jurusan, dan Jumlah Siswa. Pada kolom **Aksi**, tersedia tiga ikon:
   - **Ikon Mata**: Melihat daftar siswa yang tergabung di dalam rombel tersebut.
   - **Ikon Pensil**: Mengedit nama rombel, tingkat kelas, atau jurusan.
   - **Ikon Tempat Sampah**: Menghapus data rombel.

---

### 6.4 Kelola Link Google Form Per Bab

Halaman **Kelola Link Google Form** digunakan untuk mengatur tautan evaluasi mandiri (Google Form) yang muncul di bagian akhir setiap bab materi siswa.

![Halaman Kelola Link Google Form Admin](./images/annotated/12_admin_materi_link.png)

**Keterangan Elemen:**
1. **(1) Filter Kelas Materi**: Pilih **Materi Kelas 10**, **Materi Kelas 11**, atau **Semua Bab** untuk menyaring daftar bab.
2. **(2) Tabel Daftar Link Evaluasi**: Menampilkan nomor Bab, Judul Materi & Deskripsi Tugas, Kelas, serta **URL Google Form Saat Ini**. Admin dapat memperbarui URL Google Form dan deskripsi tugas untuk masing-masing bab atau me-reset ke tautan default.

---

### 6.5 Statistik & Grafik Nilai Siswa

Halaman **Statistik & Grafik Nilai Siswa** menyajikan visualisasi interaktif capaian belajar dan portofolio siswa menggunakan grafik (*Chart.js*).

![Halaman Statistik Nilai Admin](./images/annotated/13_admin_statistik.png)

**Keterangan Elemen:**
1. **(1) Tombol Ekspor & Cetak**: Pintasan cepat untuk **Export Excel (.xls)** dan **Cetak Format A4** langsung dari halaman statistik.
2. **(2) Kartu Metrik Ringkasan**: Menampilkan **Rata-rata Nilai Umum**, **Total Siswa Aktif**, **Portofolio Terverifikasi**, dan **Draft Portofolio** yang menunggu review.
3. **(3) Grafik Perbandingan Rata-rata Nilai Antar Rombel**: Grafik batang interaktif yang membandingkan rata-rata nilai antar rombel, dilengkapi grafik distribusi status portofolio dan sebaran rentang nilai siswa di bagian bawah halaman.

---

### 6.6 Rekapitulasi Laporan Nilai & Ekspor Dokumen

Halaman **Rekapitulasi Nilai Siswa** digunakan untuk memfilter data nilai dan portofolio siswa secara terperinci serta mengunduh dokumen laporan resmi untuk keperluan rapor dan akreditasi.

![Halaman Laporan Nilai Admin](./images/annotated/14_admin_laporan.png)

**Keterangan Elemen:**
1. **(1) Tombol Ekspor & Cetak Resmi**:
   - **Export Excel (.xlsx)**: Mengunduh data rekap nilai dalam format spreadsheet Excel.
   - **CSV**: Mengunduh data dalam format `.csv`.
   - **Download PDF**: Mengunduh laporan resmi ukuran A4 dalam format `.pdf`.
   - **Cetak A4**: Membuka tampilan pratinjau dokumen resmi siap cetak berukuran kertas A4.
2. **(2) Filter & Pencarian Data**: Saring data siswa berdasarkan **Tingkat Kelas**, **Rombel**, atau cari berdasarkan **Nama / NIS / Rayon**, lalu klik tombol **Terapkan Filter**.
3. **(3) Tabel Rekapitulasi Nilai & Status Kelulusan**: Menampilkan daftar siswa lengkap dengan NIS, Nama & Email, Rombel, Rayon & PS, Total Karya Portofolio, Rata-rata Nilai, dan Status Kelulusan (**Tuntas KKM** / **Remedial**).

---

*Dokumen ini disusun secara otomatis berdasarkan antarmuka dan fitur aktual aplikasi **BahasaKita** (SMK Wikrama Bogor).*
