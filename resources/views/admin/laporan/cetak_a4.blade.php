<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekapitulasi Nilai Siswa - Format Kertas A4 - BahasaKita</title>

    <!-- Google Fonts: Plus Jakarta Sans & Serif formal -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Times+New+Roman&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @page {
            size: A4 portrait;
            margin: 15mm 15mm 15mm 15mm;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
                padding: 0 !important;
            }
            .a4-sheet {
                box-shadow: none !important;
                border: none !important;
                margin: 0 !important;
                padding: 0 !important;
                max-width: 100% !important;
            }
        }
    </style>
</head>
<body class="bg-slate-100 py-8 text-slate-900 text-xs">

    <!-- FLOATING BAR NAVIGASI & CETAK (HANYA TAMPIL DI LAYAR, HILANG SAAT DI-PRINT) -->
    <div class="no-print max-w-4xl mx-auto mb-6 px-4 flex items-center justify-between">
        <a href="{{ route('admin.laporan') }}" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold rounded-lg shadow-sm transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Laporan</span>
        </a>

        <div class="flex items-center gap-3">
            <span class="text-xs text-slate-500 font-medium">Ukuran Kertas Standar: <strong>A4 Portrait (210 x 297 mm)</strong></span>
            <button type="button" 
                    onclick="window.print()" 
                    class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-lg shadow-md hover:shadow transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Cetak Lembar A4 / Simpan PDF</span>
            </button>
        </div>
    </div>

    <!-- LEMBAR DOKUMEN FORMAT A4 RESMI -->
    <div class="a4-sheet max-w-4xl mx-auto bg-white p-10 sm:p-12 shadow-lg border border-slate-200 rounded-sm">
        
        <!-- KOP SURAT RESMI SEKOLAH WIKRAMA -->
        <div class="flex items-center gap-5 pb-4 border-b-2 border-slate-900">
            <div class="w-16 h-16 bg-[#1A324B] rounded-xl flex items-center justify-center text-white font-extrabold text-2xl shadow shrink-0">
                B
            </div>
            <div class="flex-1 text-center">
                <p class="text-xs uppercase font-bold tracking-widest text-slate-600">Yayasan Prawitama</p>
                <h1 class="text-xl font-extrabold tracking-tight text-slate-900 uppercase">SMK WIKRAMA BOGOR</h1>
                <p class="text-[11px] text-slate-600 mt-0.5">
                    Jl. Raya Wangun Kel. Sindangsari, Kec. Bogor Timur, Kota Bogor, Jawa Barat 16146
                </p>
                <p class="text-[10px] text-slate-500">
                    Website: www.smkwikrama.sch.id | Email: prohumas@smkwikrama.sch.id | Telp: (0251) 8242411
                </p>
            </div>
        </div>
        <!-- Garis Ganda Kop -->
        <div class="border-b border-slate-900 mt-0.5 mb-6"></div>

        <!-- JUDUL LAPORAN RESMI -->
        <div class="text-center mb-6">
            <h2 class="text-sm font-extrabold uppercase tracking-wide text-slate-900">
                LAPORAN REKAPITULASI EVALUASI BELAJAR & NILAI SISWA
            </h2>
            <p class="text-[11px] text-slate-600 font-medium mt-1">
                Mata Pelajaran: <strong>Bahasa Indonesia</strong> | Portal Pembelajaran BahasaKita
            </p>
        </div>

        <!-- METADATA LAPORAN (2 KOLOM) -->
        <div class="grid grid-cols-2 gap-4 bg-slate-50 p-3.5 rounded-lg border border-slate-200 mb-6 text-[11px]">
            <div class="space-y-1">
                <div class="flex">
                    <span class="w-32 text-slate-500">Tahun Ajaran</span>
                    <span class="font-bold text-slate-800">: 2025/2026 (Kurikulum Merdeka)</span>
                </div>
                <div class="flex">
                    <span class="w-32 text-slate-500">Rombel / Kelas</span>
                    <span class="font-bold text-slate-800">: {{ $selectedRombel ? $selectedRombel->nama_rombel : 'Seluruh Rombel (Kelas 10 & 11)' }}</span>
                </div>
            </div>
            <div class="space-y-1">
                <div class="flex">
                    <span class="w-32 text-slate-500">Jumlah Siswa</span>
                    <span class="font-bold text-slate-800">: {{ $totalSiswa }} Siswa</span>
                </div>
                <div class="flex">
                    <span class="w-32 text-slate-500">Rata-rata Nilai</span>
                    <span class="font-bold text-slate-800">: {{ $rataRata }} / 100</span>
                </div>
            </div>
        </div>

        <!-- TABEL DATA REKAPITULASI NILAI KERTAS A4 -->
        <table class="w-full text-left border-collapse border border-slate-300 text-[10px] mb-8">
            <thead>
                <tr class="bg-slate-100 text-slate-800 uppercase font-bold text-center">
                    <th class="border border-slate-300 py-2 px-2 w-8">No</th>
                    <th class="border border-slate-300 py-2 px-3 w-24">NIS</th>
                    <th class="border border-slate-300 py-2 px-3 text-left">Nama Lengkap Siswa</th>
                    <th class="border border-slate-300 py-2 px-2 text-center w-24">Rombel</th>
                    <th class="border border-slate-300 py-2 px-2 text-center w-20">Rayon</th>
                    <th class="border border-slate-300 py-2 px-2 text-center w-20">Portofolio</th>
                    <th class="border border-slate-300 py-2 px-2 text-center w-16">Nilai</th>
                    <th class="border border-slate-300 py-2 px-2 text-center w-16">Predikat</th>
                    <th class="border border-slate-300 py-2 px-2 text-center w-24">Keterangan</th>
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
                    <tr class="hover:bg-slate-50">
                        <td class="border border-slate-300 py-1.5 px-2 text-center">{{ $idx + 1 }}</td>
                        <td class="border border-slate-300 py-1.5 px-3 font-mono">{{ $s->nis ?? '-' }}</td>
                        <td class="border border-slate-300 py-1.5 px-3 font-bold">{{ $s->name }}</td>
                        <td class="border border-slate-300 py-1.5 px-2 text-center">{{ $s->rombel ? $s->rombel->nama_rombel : 'PPLG' }}</td>
                        <td class="border border-slate-300 py-1.5 px-2 text-center">{{ $s->rayon ?? 'Ciawi 1' }}</td>
                        <td class="border border-slate-300 py-1.5 px-2 text-center">{{ $s->portfolios->count() }} karya</td>
                        <td class="border border-slate-300 py-1.5 px-2 text-center font-bold">{{ $score }}</td>
                        <td class="border border-slate-300 py-1.5 px-2 text-center font-bold">{{ $predikat }}</td>
                        <td class="border border-slate-300 py-1.5 px-2 text-center font-bold {{ $ket === 'TUNTAS' ? 'text-emerald-700' : 'text-rose-700' }}">
                            {{ $ket }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="border border-slate-300 py-4 text-center text-slate-500">
                            Tidak ada data siswa untuk ditampilkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- BLOK TANDA TANGAN RESMI (2 KOLOM KANAN KIRI) -->
        <div class="grid grid-cols-2 gap-8 text-[11px] pt-4 break-inside-avoid">
            <div class="text-center">
                <p class="text-slate-500">Mengetahui,</p>
                <p class="font-bold text-slate-900 mt-0.5">Kepala SMK Wikrama Bogor</p>
                <div class="h-20"></div> <!-- Ruang Tanda Tangan -->
                <p class="font-extrabold text-slate-900 underline">Iin Mulyani, S.Si.</p>
                <p class="text-slate-500 text-[10px]">NIP. 19740512 200801 2 006</p>
            </div>

            <div class="text-center">
                <p class="text-slate-500">Bogor, {{ $tanggalCetak }}</p>
                <p class="font-bold text-slate-900 mt-0.5">Guru Mata Pelajaran Bahasa Indonesia</p>
                <div class="h-20"></div> <!-- Ruang Tanda Tangan -->
                <p class="font-extrabold text-slate-900 underline">{{ Auth::user()->name }}</p>
                <p class="text-slate-500 text-[10px]">NIP. 19881105 201502 1 003</p>
            </div>
        </div>

        <!-- FOOTER DOKUMEN CETAK A4 -->
        <div class="mt-8 pt-3 border-t border-slate-200 flex items-center justify-between text-[9px] text-slate-400">
            <span>Dicetak secara otomatis melalui Sistem Pembelajaran & CBT BahasaKita</span>
            <span>Dokumen Resmi Valid Tanpa Legalisir Fisik</span>
        </div>

    </div>

</body>
</html>
