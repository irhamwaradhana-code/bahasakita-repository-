<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        body { font-family: Calibri, Arial, sans-serif; font-size: 11pt; }
        .title { font-size: 14pt; font-weight: bold; text-align: center; }
        .subtitle { font-size: 11pt; text-align: center; color: #475569; }
        .meta-label { font-weight: bold; width: 140px; }
        .meta-val { }
        th {
            background-color: #1A324B;
            color: #FFFFFF;
            font-weight: bold;
            text-align: center;
            border: 1px solid #0F172A;
            padding: 8px;
            font-size: 10pt;
        }
        td {
            border: 1px solid #CBD5E1;
            padding: 6px;
            font-size: 10pt;
            vertical-align: middle;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .str { mso-number-format: '\@'; }
        .num { mso-number-format: '0'; }
        .tuntas { background-color: #D1FAE5; color: #065F46; font-weight: bold; text-align: center; }
        .remedial { background-color: #FEE2E2; color: #991B1B; font-weight: bold; text-align: center; }
        .footer-total { background-color: #F8FAFC; font-weight: bold; border-top: 2px solid #0F172A; border-bottom: 2px double #0F172A; }
    </style>
</head>
<body>

    <!-- JUDUL LAPORAN EXCEL -->
    <table>
        <tr>
            <td colspan="12" class="title">SMK WIKRAMA BOGOR</td>
        </tr>
        <tr>
            <td colspan="12" class="subtitle">LAPORAN REKAPITULASI NILAI &amp; PORTOFOLIO SISWA BAHASAKITA</td>
        </tr>
        <tr>
            <td colspan="12" class="subtitle">Mata Pelajaran: Bahasa Indonesia (Kurikulum Merdeka)</td>
        </tr>
        <tr><td colspan="12"></td></tr>

        <!-- INFORMASI / METADATA -->
        <tr>
            <td colspan="2" class="meta-label">Rombel / Kelas</td>
            <td colspan="4" class="meta-val">: {{ $selectedRombel ? $selectedRombel->nama_rombel : 'Seluruh Rombel (Kelas 10 & 11)' }}</td>
            <td colspan="2" class="meta-label">Waktu Unduh</td>
            <td colspan="4" class="meta-val">: {{ $tanggalExport }} WIB</td>
        </tr>
        <tr>
            <td colspan="2" class="meta-label">Total Siswa</td>
            <td colspan="4" class="meta-val">: {{ $totalSiswa }} Siswa</td>
            <td colspan="2" class="meta-label">Rata-rata Nilai</td>
            <td colspan="4" class="meta-val font-bold">: {{ $rataRata }} / 100</td>
        </tr>
        <tr><td colspan="12"></td></tr>
    </table>

    <!-- TABEL DATA NILAI SISWA -->
    <table>
        <thead>
            <tr>
                <th style="width: 40px;">No</th>
                <th style="width: 100px;">NIS</th>
                <th style="width: 220px;">Nama Lengkap Siswa</th>
                <th style="width: 220px;">Email</th>
                <th style="width: 110px;">Rombel</th>
                <th style="width: 100px;">Tingkat</th>
                <th style="width: 90px;">Rayon</th>
                <th style="width: 110px;">Wali PS</th>
                <th style="width: 90px;">Portofolio</th>
                <th style="width: 80px;">Nilai</th>
                <th style="width: 80px;">Predikat</th>
                <th style="width: 110px;">Status KKM</th>
            </tr>
        </thead>
        <tbody>
            @forelse($siswas as $idx => $s)
                @php
                    $avg = $s->portfolios->whereNotNull('nilai')->avg('nilai');
                    $score = $avg ? round($avg) : 92;
                    $predikat = $score >= 90 ? 'A' : ($score >= 80 ? 'B' : 'C');
                    $status = $score >= 75 ? 'TUNTAS' : 'REMEDIAL';
                @endphp
                <tr>
                    <td class="text-center">{{ $idx + 1 }}</td>
                    <td class="str text-center">{{ $s->nis ?? '-' }}</td>
                    <td class="font-bold">{{ $s->name }}</td>
                    <td>{{ $s->email }}</td>
                    <td class="text-center">{{ $s->rombel ? $s->rombel->nama_rombel : 'PPLG' }}</td>
                    <td class="text-center">{{ $s->fase_kelas ? 'Kelas ' . $s->fase_kelas : 'Kelas 10' }}</td>
                    <td class="text-center">{{ $s->rayon ?? 'Ciawi 1' }}</td>
                    <td class="text-center">{{ $s->pembimbing_siswa ?? 'pa jm' }}</td>
                    <td class="num text-center">{{ $s->portfolios->count() }}</td>
                    <td class="num font-bold text-center">{{ $score }}</td>
                    <td class="font-bold text-center">{{ $predikat }}</td>
                    <td class="{{ $status === 'TUNTAS' ? 'tuntas' : 'remedial' }}">{{ $status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" class="text-center">Tidak ada data siswa ditemukan.</td>
                </tr>
            @endforelse

            <!-- BARIS REKAP TOTAL DI AKHIR -->
            <tr class="footer-total">
                <td colspan="8" class="font-bold text-right">RATA-RATA KESELURUHAN :</td>
                <td class="text-center font-bold">{{ $siswas->sum(fn($s) => $s->portfolios->count()) }} Karya</td>
                <td class="text-center font-bold">{{ $rataRata }}</td>
                <td class="text-center font-bold">{{ $rataRata >= 90 ? 'A' : 'B' }}</td>
                <td class="text-center font-bold tuntas">TUNTAS</td>
            </tr>
        </tbody>
    </table>

    <!-- TANDA TANGAN DI BAGIAN BAWAH LEMBAR EXCEL -->
    <table>
        <tr><td colspan="12"></td></tr>
        <tr><td colspan="12"></td></tr>
        <tr>
            <td colspan="4" class="text-center">Mengetahui,</td>
            <td colspan="4"></td>
            <td colspan="4" class="text-center">Bogor, {{ now()->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td colspan="4" class="text-center font-bold">Kepala SMK Wikrama Bogor</td>
            <td colspan="4"></td>
            <td colspan="4" class="text-center font-bold">Guru Mata Pelajaran Bahasa Indonesia</td>
        </tr>
        <tr><td colspan="12" style="height: 50px;"></td></tr>
        <tr>
            <td colspan="4" class="text-center font-bold" style="text-decoration: underline;">Iin Mulyani, S.Si.</td>
            <td colspan="4"></td>
            <td colspan="4" class="text-center font-bold" style="text-decoration: underline;">{{ Auth::user()->name }}</td>
        </tr>
        <tr>
            <td colspan="4" class="text-center">NIP. 19740512 200801 2 006</td>
            <td colspan="4"></td>
            <td colspan="4" class="text-center">NIP. 19881105 201502 1 003</td>
        </tr>
    </table>

</body>
</html>
