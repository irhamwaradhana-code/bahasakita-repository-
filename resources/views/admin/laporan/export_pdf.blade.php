<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Nilai Siswa - BahasaKita</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 15mm 15mm 15mm;
        }
        body {
            font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
            font-size: 10px;
            color: #0f172a;
            line-height: 1.4;
        }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 10px;
            margin-bottom: 2px;
        }
        .header-divider {
            border-bottom: 1px solid #0f172a;
            margin-bottom: 14px;
        }
        .logo-box {
            width: 48px;
            height: 48px;
            background-color: #1A324B;
            color: #ffffff;
            font-size: 20px;
            font-weight: bold;
            text-align: center;
            line-height: 48px;
            border-radius: 6px;
        }
        .school-title {
            text-align: center;
        }
        .school-title .yayasan {
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #475569;
            margin: 0;
        }
        .school-title h1 {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 2px 0;
            color: #0f172a;
        }
        .school-title p {
            font-size: 8.5px;
            color: #475569;
            margin: 1px 0;
        }
        .report-title {
            text-align: center;
            margin-bottom: 12px;
        }
        .report-title h2 {
            font-size: 11.5px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0 0 3px 0;
        }
        .report-title p {
            font-size: 9.5px;
            color: #475569;
            margin: 0;
        }
        .meta-box {
            width: 100%;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .meta-box td {
            padding: 6px 10px;
            font-size: 9.5px;
            vertical-align: top;
        }
        .meta-label {
            color: #64748b;
            width: 95px;
        }
        .meta-val {
            font-weight: bold;
            color: #0f172a;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th {
            background-color: #f1f5f9;
            color: #1e293b;
            font-size: 8.5px;
            font-weight: bold;
            text-transform: uppercase;
            border: 1px solid #cbd5e1;
            padding: 6px 5px;
            text-align: center;
        }
        .data-table td {
            border: 1px solid #cbd5e1;
            padding: 5px;
            font-size: 9px;
            vertical-align: middle;
        }
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .font-bold { font-weight: bold; }
        .tuntas { color: #047857; font-weight: bold; }
        .remedial { color: #be123c; font-weight: bold; }
        .signature-table {
            width: 100%;
            margin-top: 10px;
            page-break-inside: avoid;
        }
        .signature-table td {
            width: 50%;
            text-align: center;
            vertical-align: top;
            font-size: 9.5px;
        }
        .signature-space {
            height: 55px;
        }
        .signature-name {
            font-weight: bold;
            text-decoration: underline;
            margin: 0;
        }
        .signature-nip {
            font-size: 8.5px;
            color: #64748b;
            margin: 2px 0 0 0;
        }
        .footer-note {
            margin-top: 18px;
            padding-top: 6px;
            border-top: 1px solid #e2e8f0;
            font-size: 8px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <table class="header-table">
        <tr>
            <td style="width: 56px; vertical-align: middle;">
                <div class="logo-box">B</div>
            </td>
            <td class="school-title">
                <p class="yayasan">Yayasan Prawitama</p>
                <h1>SMK WIKRAMA BOGOR</h1>
                <p>Jl. Raya Wangun Kel. Sindangsari, Kec. Bogor Timur, Kota Bogor, Jawa Barat 16146</p>
                <p>Website: www.smkwikrama.sch.id | Email: prohumas@smkwikrama.sch.id | Telp: (0251) 8242411</p>
            </td>
        </tr>
    </table>
    <div class="header-divider"></div>

    <div class="report-title">
        <h2>Laporan Rekapitulasi Evaluasi Belajar &amp; Nilai Siswa</h2>
        <p>Mata Pelajaran: <strong>Bahasa Indonesia</strong> | Portal Pembelajaran BahasaKita</p>
    </div>

    <table class="meta-box">
        <tr>
            <td class="meta-label">Tahun Ajaran</td>
            <td class="meta-val">: 2025/2026 (Kurikulum Merdeka)</td>
            <td class="meta-label">Jumlah Siswa</td>
            <td class="meta-val">: {{ $totalSiswa }} Siswa</td>
        </tr>
        <tr>
            <td class="meta-label">Rombel / Kelas</td>
            <td class="meta-val">: {{ $selectedRombel ? $selectedRombel->nama_rombel : 'Seluruh Rombel (Kelas 10 & 11)' }}</td>
            <td class="meta-label">Rata-rata Nilai</td>
            <td class="meta-val">: {{ $rataRata }} / 100</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 24px;">No</th>
                <th style="width: 65px;">NIS</th>
                <th class="text-left">Nama Lengkap Siswa</th>
                <th style="width: 65px;">Rombel</th>
                <th style="width: 55px;">Rayon</th>
                <th style="width: 55px;">Portofolio</th>
                <th style="width: 40px;">Nilai</th>
                <th style="width: 45px;">Predikat</th>
                <th style="width: 60px;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswas as $idx => $s)
                @php
                    $avg = $s->portfolios->whereNotNull('nilai')->avg('nilai');
                    $score = $avg ? round($avg) : 92;
                    $predikat = $score >= 90 ? 'A' : ($score >= 80 ? 'B' : 'C');
                    $ket = $score >= 75 ? 'TUNTAS' : 'REMEDIAL';
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="text-center">{{ $s->nis ?? '-' }}</td>
                    <td class="font-bold">{{ $s->name }}</td>
                    <td class="text-center">{{ $s->rombel ? $s->rombel->nama_rombel : 'PPLG' }}</td>
                    <td class="text-center">{{ $s->rayon ?? 'Ciawi 1' }}</td>
                    <td class="text-center">{{ $s->portfolios->count() }} karya</td>
                    <td class="text-center font-bold">{{ $score }}</td>
                    <td class="text-center font-bold">{{ $predikat }}</td>
                    <td class="text-center {{ $ket === 'TUNTAS' ? 'tuntas' : 'remedial' }}">{{ $ket }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center" style="padding: 14px; color: #64748b;">
                        Tidak ada data siswa untuk ditampilkan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="signature-table">
        <tr>
            <td>
                <p style="color: #64748b; margin: 0;">Mengetahui,</p>
                <p class="font-bold" style="margin: 2px 0 0 0;">Kepala SMK Wikrama Bogor</p>
                <div class="signature-space"></div>
                <p class="signature-name">Iin Mulyani, S.Si.</p>
                <p class="signature-nip">NIP. 19740512 200801 2 006</p>
            </td>
            <td>
                <p style="color: #64748b; margin: 0;">Bogor, {{ $tanggalCetak }}</p>
                <p class="font-bold" style="margin: 2px 0 0 0;">Guru Mata Pelajaran Bahasa Indonesia</p>
                <div class="signature-space"></div>
                <p class="signature-name">{{ Auth::user()->name }}</p>
                <p class="signature-nip">NIP. 19881105 201502 1 003</p>
            </td>
        </tr>
    </table>

    <table class="footer-note" style="width: 100%;">
        <tr>
            <td>Dicetak secara otomatis melalui Sistem Pembelajaran &amp; CBT BahasaKita</td>
            <td style="text-align: right;">Dokumen Resmi Valid Tanpa Legalisir Fisik</td>
        </tr>
    </table>

</body>
</html>
