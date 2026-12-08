@extends('layout.app')

@section('title', 'Materi Bahasa Indonesia - Kelas ' . $kelas . ' - BahasaKita')

@section('content')
<div class="space-y-10">

    <!-- Header Judul Halaman -->
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Materi Bahasa Indonesia : Kelas {{ $kelas }}
        </h1>
        <p class="text-sm text-slate-500 mt-2">
            Modul ajar lengkap berbasis Kurikulum Merdeka untuk Kelas {{ $kelas }}.
        </p>
    </div>

    <!-- SECTION 1: SEMESTER 1 (GANJIL) -->
    <div class="space-y-5">
        <div class="border-b border-slate-200 pb-3">
            <h2 class="text-lg font-bold text-slate-900">
                Semester 1 (Ganjil)
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($semester1 as $bab)
                <div class="bg-white rounded-2xl p-6 border border-slate-200 hover:border-slate-300 transition flex flex-col justify-between">
                    <div class="space-y-2">
                        <span class="text-xs font-bold text-brand-accent block">
                            Bab {{ $bab['nomor'] }}
                        </span>
                        <h3 class="text-base font-bold text-slate-900 leading-snug">
                            {{ $bab['judul'] }}
                        </h3>
                        <p class="text-xs text-slate-600 leading-relaxed pt-1">
                            {{ $bab['deskripsi'] }}
                        </p>
                    </div>
                    <div class="pt-5 mt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs text-slate-600 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Estimasi: {{ $bab['durasi'] }}
                        </span>
                        <a href="{{ route('materi.show', ['kelas' => $kelas, 'bab' => $bab['nomor']]) }}" 
                           class="px-4 py-2 border border-slate-300 hover:border-brand-navy hover:bg-brand-navy hover:text-white text-slate-800 text-xs font-semibold rounded-lg transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy">
                            Baca Materi
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- SECTION 2: SEMESTER 2 (GENAP) -->
    <div class="space-y-5">
        <div class="border-b border-slate-200 pb-3">
            <h2 class="text-lg font-bold text-slate-900">
                Semester 2 (Genap)
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($semester2 as $bab)
                <div class="bg-white rounded-2xl p-6 border border-slate-200 hover:border-slate-300 transition flex flex-col justify-between">
                    <div class="space-y-2">
                        <span class="text-xs font-bold text-brand-accent block">
                            Bab {{ $bab['nomor'] }}
                        </span>
                        <h3 class="text-base font-bold text-slate-900 leading-snug">
                            {{ $bab['judul'] }}
                        </h3>
                        <p class="text-xs text-slate-600 leading-relaxed pt-1">
                            {{ $bab['deskripsi'] }}
                        </p>
                    </div>
                    <div class="pt-5 mt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs text-slate-600 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Estimasi: {{ $bab['durasi'] }}
                        </span>
                        <a href="{{ route('materi.show', ['kelas' => $kelas, 'bab' => $bab['nomor']]) }}" 
                           class="px-4 py-2 border border-slate-300 hover:border-brand-navy hover:bg-brand-navy hover:text-white text-slate-800 text-xs font-semibold rounded-lg transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy">
                            Baca Materi
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
