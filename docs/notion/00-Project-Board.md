# Project Board

> 💡 **Rancangan Proyek :**
> - **Product Docs** : Portal Pembelajaran & Evaluasi Bahasa Indonesia (BahasaKita — SMK Wikrama Bogor)
> - **ERD** : *[Lampirkan gambar ERD dari DrawSQL yang dihasilkan dari 10 tabel migrasi]*
>
> > **Engineering Docs**
> > Tersedia di dalam card tiap-tiap task. Klik card `[Template Engineering Docs]` untuk template dan card fitur di bawah untuk dokumentasi teknis BahasaKita yang sudah terisi.
>
> **\*satu card engineering docs di bawah digunakan untuk satu fitur atau satu halaman sistem yang dibuat.**

---

## Database: `BahasaKita`

Gunakan file [BahasaKita-Project-Board.csv](./BahasaKita-Project-Board.csv) untuk langsung mengimpor struktur 9 properti ke Notion (**Settings & Members / Import -> CSV** atau **+ Add a page -> Import -> CSV**), lalu atur 3 tampilan view:
1. **By Status** (`Board` — Group by `Status`: `Not started`, `In progress`, `Done`; Card preview tampilkan `Progress` dan `Priority`)
2. **All Projects** (`Table` — tampilkan semua 9 kolom)
3. **Gantt** (`Timeline` — Start date & End date, Group by `Status`)

### Properti Database
| No | Nama Properti | Tipe Notion | Opsi / Format |
| :---: | --- | --- | --- |
| 1 | `Project name` | Title | Judul fitur / halaman |
| 2 | `Status` | Status | `Not started` (Abu-abu), `In progress` (Biru), `Done` (Hijau) |
| 3 | `Start date` | Date | `MM/DD/YYYY` |
| 4 | `End date` | Date | `MM/DD/YYYY` |
| 5 | `Priority` | Select | `Low` (Hijau), `Medium` (Kuning), `High` (Merah/Pink) |
| 6 | `Start value` | Number | `0` – `100` |
| 7 | `End value` | Number | `100` |
| 8 | `Progress` | Formula / Number | Percent (`prop("Start value") / prop("End value")`) + Progress Bar Hijau |
| 9 | `Attach file` | Files & media | Lampiran screenshot / file pendukung |

### Daftar Card Engineering Docs
| Card | Status | Priority | Progress | File Dokumentasi |
| :--- | :--- | :--- | :---: | :--- |
| `[Template Engineering Docs]` | `Not started` | `Medium` | `0%` | [cards/00-template-engineering-docs.md](./cards/00-template-engineering-docs.md) |
| `Otentikasi (Login, Register & Ingat Saya)` | `Done` | `High` | `100%` | [cards/01-otentikasi-login-register.md](./cards/01-otentikasi-login-register.md) |
| `Onboarding Siswa (Pilih Kelas, Rombel & Semester)` | `Done` | `High` | `100%` | [cards/02-onboarding-siswa.md](./cards/02-onboarding-siswa.md) |
| `Beranda Siswa & Pelacakan Progres Membaca` | `Done` | `High` | `100%` | [cards/03-beranda-progres-membaca.md](./cards/03-beranda-progres-membaca.md) |
| `Modul Materi Pembelajaran (Kelas 10 & 11) + Link Google Form` | `Done` | `High` | `100%` | [cards/04-modul-materi-google-form.md](./cards/04-modul-materi-google-form.md) |
| `Profil Pengguna & Portofolio Karya Siswa` | `Done` | `Medium` | `100%` | [cards/05-profil-portofolio-siswa.md](./cards/05-profil-portofolio-siswa.md) |
| `Ujian CBT Pemantapan Siswa, Timer & Remedial` | `Done` | `High` | `100%` | [cards/06-ujian-cbt-siswa.md](./cards/06-ujian-cbt-siswa.md) |
| `Dashboard Admin & Manajemen Data Rombel` | `Done` | `Medium` | `100%` | [cards/07-dashboard-manajemen-rombel.md](./cards/07-dashboard-manajemen-rombel.md) |
| `Kontrol Ujian Admin, Bank Soal & Penugasan Remedial` | `Done` | `High` | `100%` | [cards/08-kontrol-ujian-bank-soal.md](./cards/08-kontrol-ujian-bank-soal.md) |
| `Statistik & Grafik Nilai Siswa (Chart.js)` | `Done` | `Medium` | `100%` | [cards/09-statistik-grafik-nilai.md](./cards/09-statistik-grafik-nilai.md) |
| `Rekap Laporan Nilai, Cetak A4 & Export Excel/CSV` | `Done` | `High` | `100%` | [cards/10-rekap-laporan-export.md](./cards/10-rekap-laporan-export.md) |
