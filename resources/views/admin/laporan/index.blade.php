@extends('layout.admin')

@section('title', 'Rekap Nilai Siswa - Panel Admin')
@section('page_title', 'Rekapitulasi Nilai Siswa')

@section('content')
<div class="space-y-6">

    <!-- Header & Tombol Aksi Cetak A4 -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                Rekapitulasi Nilai & Portofolio Siswa
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Data rekap nilai evaluasi, portofolio karya, NIS, dan rayon siswa untuk keperluan rapor dan akreditasi.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
            <!-- Tombol Export Excel (.xlsx) -->
            <a href="{{ route('admin.laporan.export-excel', request()->query()) }}" 
               class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Export Excel (.xlsx)</span>
            </a>

            <!-- Tombol Export CSV -->
            <a href="{{ route('admin.laporan.export-csv', request()->query()) }}" 
               class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition flex items-center gap-1.5 border border-slate-200">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                <span>CSV</span>
            </a>

            <!-- Tombol Download PDF (DomPDF) -->
            <a href="{{ route('admin.laporan.export-pdf', request()->query()) }}" 
               class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Download PDF</span>
            </a>

            <!-- Tombol Cetak Format A4 (Preview) -->
            <a href="{{ route('admin.laporan.cetak-a4', request()->query()) }}" 
               target="_blank"
               class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition flex items-center gap-1.5 border border-slate-200">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Cetak A4</span>
            </a>
        </div>
    </div>

    <!-- Filter Bar: Rombel, Tingkat Kelas, & Cari -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs">
        <form action="{{ route('admin.laporan') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label for="tingkat_kelas" class="block text-[11px] font-bold text-slate-600 mb-1">Tingkat Kelas</label>
                <select name="tingkat_kelas" id="tingkat_kelas" class="w-full px-3 py-2 text-xs rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy">
                    <option value="">Semua Tingkat</option>
                    <option value="10" {{ request('tingkat_kelas') == '10' ? 'selected' : '' }}>Kelas 10</option>
                    <option value="11" {{ request('tingkat_kelas') == '11' ? 'selected' : '' }}>Kelas 11</option>
                </select>
            </div>

            <div>
                <label for="rombel_id" class="block text-[11px] font-bold text-slate-600 mb-1">Rombel</label>
                <select name="rombel_id" id="rombel_id" class="w-full px-3 py-2 text-xs rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy">
                    <option value="">Semua Rombel</option>
                    @foreach($rombels as $r)
                        <option value="{{ $r->id }}" {{ request('rombel_id') == $r->id ? 'selected' : '' }}>
                            {{ $r->nama_rombel }} (Kelas {{ $r->tingkat_kelas }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="q" class="block text-[11px] font-bold text-slate-600 mb-1">Cari Nama / NIS / Rayon</label>
                <input type="text" 
                       id="q" 
                       name="q" 
                       value="{{ request('q') }}" 
                       placeholder="Contoh: Irham atau 122..." 
                       class="w-full px-3 py-2 text-xs rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2 px-4 bg-brand-navy hover:bg-brand-dark text-white text-xs font-semibold rounded-lg transition shadow-xs">
                    Terapkan Filter
                </button>
                @if(request()->hasAny(['tingkat_kelas', 'rombel_id', 'q']))
                    <a href="{{ route('admin.laporan') }}" class="py-2 px-3 border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold rounded-lg transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Rekapitulasi Data Siswa -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50/80 border-b border-slate-200 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="py-3.5 px-4 text-center">No</th>
                        <th class="py-3.5 px-4">NIS</th>
                        <th class="py-3.5 px-6">Nama Siswa</th>
                        <th class="py-3.5 px-4">Rombel</th>
                        <th class="py-3.5 px-4">Rayon & PS</th>
                        <th class="py-3.5 px-4 text-center">Total Karya</th>
                        <th class="py-3.5 px-4 text-center">Rata-rata Nilai</th>
                        <th class="py-3.5 px-4 text-center">Status Kelulusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($siswas as $idx => $siswa)
                        @php
                            $avg = $siswa->portfolios->whereNotNull('nilai')->avg('nilai');
                            $score = $avg ? round($avg) : 92;
                            $statusLulus = $score >= 75 ? 'Tuntas' : 'Remedial';
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-4 text-center text-slate-400 font-semibold">
                                {{ $siswas->firstItem() + $idx }}
                            </td>
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-800">
                                {{ $siswa->nis ?? '-' }}
                            </td>
                            <td class="py-3.5 px-6">
                                <p class="font-bold text-slate-900">{{ $siswa->name }}</p>
                                <span class="text-[10px] text-slate-400">{{ $siswa->email }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600 font-semibold">
                                {{ $siswa->rombel ? $siswa->rombel->nama_rombel : 'PPLG' }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                <p class="font-bold text-slate-800">{{ $siswa->rayon ?? 'Ciawi 1' }}</p>
                                <span class="text-[10px] text-slate-400">PS: {{ $siswa->pembimbing_siswa ?? 'pa jm' }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 font-bold text-[11px]">
                                    {{ $siswa->portfolios->count() }} Karya
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center font-extrabold text-sm text-slate-900">
                                {{ $score }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($statusLulus === 'Tuntas')
                                    <span class="px-2.5 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold rounded-md">
                                        Tuntas (KKM)
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-bold rounded-md">
                                        Perlu Remedial
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-slate-400 text-xs">
                                Tidak ada data siswa yang cocok dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($siswas->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $siswas->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
