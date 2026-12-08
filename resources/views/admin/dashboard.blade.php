@extends('layout.admin')

@section('title', 'Dashboard - Panel Admin BahasaKita')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
<div class="space-y-8">

    <!-- Header Ringkas Admin (Solid Navy, Tanpa Orb Glow & Tanpa Emoji) -->
    <div class="bg-brand-navy rounded-2xl p-6 sm:p-8 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-5">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Selamat Datang, {{ Auth::user()->name }}
            </h1>
            <p class="text-slate-200 text-sm mt-1.5 max-w-2xl leading-relaxed">
                Kelola data rombel kelas, pantau statistik belajar siswa, dan atur jadwal evaluasi CBT Bahasa Indonesia.
            </p>
        </div>
        <a href="{{ route('admin.ujian.index') }}" class="px-5 py-2.5 bg-brand-accent hover:bg-rose-700 text-white text-xs font-bold rounded-lg transition shrink-0 self-start sm:self-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
            Kontrol Akses Ulangan
        </a>
    </div>

    <!-- Angka Nyata Basis Data -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="bg-white rounded-2xl p-6 border border-slate-200 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-slate-100 text-brand-navy flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-600">Total Siswa Terdaftar</p>
                    <p class="text-xs text-slate-600 mt-0.5">Akun siswa aktif pada sistem BahasaKita</p>
                </div>
            </div>
            <span class="text-3xl font-black text-brand-navy tabular-nums">{{ $totalSiswa }}</span>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-slate-100 text-brand-navy flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-bold text-slate-600">Total Rombel Aktif</p>
                    <p class="text-xs text-slate-600 mt-0.5">Kelas 10 & Kelas 11</p>
                </div>
            </div>
            <span class="text-3xl font-black text-brand-navy tabular-nums">{{ $totalRombel }}</span>
        </div>
    </div>

    <!-- Pintasan Kerja Utama Admin -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl p-6 border border-slate-200 hover:border-brand-navy transition flex flex-col justify-between">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Kontrol & Kelola Ulangan</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">Buka atau kunci akses pengerjaan UTS & UAS siswa serta kelola bank soal.</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-brand-navy flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
            </div>
            <div class="pt-4 mt-4 border-t border-slate-100">
                <a href="{{ route('admin.ujian.index') }}" class="text-xs font-bold text-brand-navy hover:text-brand-accent transition inline-block focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy rounded">
                    Kelola Ulangan & Bank Soal
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200 hover:border-brand-navy transition flex flex-col justify-between">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Grafik Nilai Siswa</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">Visualisasi perbandingan rata-rata nilai antar rombel dan progres belajar.</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-brand-navy flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
            <div class="pt-4 mt-4 border-t border-slate-100">
                <a href="{{ route('admin.statistik') }}" class="text-xs font-bold text-brand-navy hover:text-brand-accent transition inline-block focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy rounded">
                    Buka Grafik Statistik
                </a>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-200 hover:border-brand-accent transition flex flex-col justify-between">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Rekap Laporan Nilai</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">Ekspor berkas Excel (.xls/.csv) dan cetak lembar rekap nilai resmi A4.</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-rose-50 text-brand-accent flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                </div>
            </div>
            <div class="pt-4 mt-4 border-t border-slate-100">
                <a href="{{ route('admin.laporan') }}" class="text-xs font-bold text-brand-accent hover:text-rose-700 transition inline-block focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy rounded">
                    Buka Laporan Nilai
                </a>
            </div>
        </div>
    </div>

    <!-- Ringkasan Cepat Data Rombel -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-base text-slate-900">Daftar Rombel & Jumlah Siswa</h3>
                <p class="text-xs text-slate-600 mt-0.5">Ringkasan jumlah siswa yang tergabung di masing-masing rombel.</p>
            </div>
            <a href="{{ route('admin.rombel.index') }}" class="px-4 py-2 bg-brand-navy hover:bg-brand-dark text-white text-xs font-semibold rounded-lg transition self-start sm:self-auto focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy">
                Kelola Data Rombel
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-700">
                <thead class="bg-slate-50 text-slate-700 text-xs uppercase font-bold border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3.5">Nama Rombel</th>
                        <th class="px-6 py-3.5">Tingkat Kelas</th>
                        <th class="px-6 py-3.5">Jurusan</th>
                        <th class="px-6 py-3.5">Jumlah Siswa</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($rombels as $r)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-bold text-slate-900">
                                <a href="{{ route('admin.rombel.show', $r->id) }}" class="hover:text-brand-accent transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy rounded">
                                    {{ $r->nama_rombel }}
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-md text-xs font-semibold {{ $r->tingkat_kelas == '10' ? 'bg-slate-100 text-slate-800' : 'bg-rose-50 text-brand-accent' }}">
                                    Kelas {{ $r->tingkat_kelas }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $r->jurusan }}</td>
                            <td class="px-6 py-4 tabular-nums">
                                <span class="text-xs font-bold text-slate-900">{{ $r->users_count }}</span>
                                <span class="text-xs text-slate-600"> siswa</span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.rombel.show', $r->id) }}" class="text-xs font-bold text-brand-navy hover:text-brand-accent transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy rounded">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-600 text-sm">
                                <p>Belum ada data rombel kelas.</p>
                                <a href="{{ route('admin.rombel.index') }}" class="inline-block mt-2 text-xs font-bold text-brand-navy hover:underline">
                                    Tambah Rombel Baru
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
