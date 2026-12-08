# [Template Engineering Docs]

## Objective
*[ Jelaskan apa yang ingin dicapai dan kenapa task ini dibutuhkan, dalam 1-2 kalimat. Cantumkan juga link referensi (desain, atau lainnya) ]*

---

## Acceptance Criteria
*[ Daftar syarat yang bisa dijawab ya/tidak untuk menentukan task dianggap selesai. Tulis juga apa yang tidak termasuk dalam task ini (out of scope) ]*

---

## Table
*[ Informasi database yang dipakai atau diubah ]*

- **Table name:** `[ nama tabel ]`
- **Model:** `[ class model beserta namespace-nya ]`
- **Migration:** `[ nama file migration ]`
- **Relasi:** `[ hubungan dengan model lain (hasMany, belongsTo, dst.) ]`
- **Kolom:** `[ tabel berisi nama kolom, tipe, null/tidak, default, dan keterangan ]`

---

## Controller & Route
*[ Bagian backend yang menangani request ]*

- **Controller:** `[ class dan method yang dipakai ]`
- **Route:** `method HTTP, URL, nama route, dan middleware`
- **Validasi:** `aturan validasi tiap field`
- **Hak akses:** `role atau policy yang boleh mengakses`

---

## View (Blade)
*[ Lokasi file Blade dan komponen tampilan yang dipakai, misalnya form, tabel, modal, atau grafik ]*

---

## Flow
*[ Alur kerja dari aksi user sampai hasil akhir, ditulis berurutan dalam beberapa langkah singkat ]*

---

## Code
*[ Contoh potongan kode, query, atau request/response yang memperjelas cara kerjanya ]*

---

## Edge Cases
*[ Kondisi tidak biasa atau risiko yang bisa membuat fitur bermasalah, beserta cara penanganannya ]*

---

## Testing
*[ Daftar skenario yang harus diuji: kondisi normal, input tidak valid, perbedaan role, dan performa data besar ]*

---

## Deployment
*[ Langkah yang perlu dijalankan saat rilis (migrate, seeder, clear cache, perubahan .env) dan cara rollback jika ada masalah ]*

---

## Changelog & Catatan
*[ Riwayat perubahan per tanggal beserta alasannya, termasuk keputusan penting selama pengerjaan ]*

---

## Definition of Done
*[ Checklist akhir sebelum task dipindah ke Done: sesuai acceptance criteria, testing selesai, dan dokumen ini sudah diperbarui ]*
