@extends('layout.app')

@section('title', 'BAB ' . $bab . ': ' . $materi['judul'] . ' - BahasaKita')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">

    <!-- BREADCRUMB NAVIGASI -->
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-semibold text-slate-600">
        <a href="{{ route('beranda') }}" class="hover:text-slate-900 transition">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('materi.kelas' . $kelas) }}" class="hover:text-slate-900 transition">
            Materi Kelas {{ $kelas }}
        </a>
        <span aria-hidden="true">/</span>
        <span class="text-slate-900 font-bold">Bab {{ $bab }}</span>
    </nav>

    <!-- HEADER MATERI -->
    <div class="bg-white rounded-2xl p-6 sm:p-10 border border-slate-200 space-y-4">
        <p class="text-xs font-bold {{ $kelas == 10 ? 'text-brand-navy' : 'text-brand-accent' }}">
            Bab {{ $bab }} · Kelas {{ $kelas }} · {{ $materi['semester'] }}
        </p>

        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">
            {{ $materi['judul'] }}
        </h1>

        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-600">
            <span class="flex items-center gap-1.5">
                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Estimasi Waktu Baca: <strong class="text-slate-800">{{ $materi['estimasi'] }}</strong>
            </span>
            <span class="hidden sm:inline font-medium">Kurikulum Merdeka</span>
        </div>
    </div>

    <!-- TUJUAN PEMBELAJARAN -->
    <div class="bg-slate-100/80 border border-slate-200 rounded-2xl p-6 sm:p-7">
        <h2 class="text-sm font-bold text-slate-900 mb-3">
            Tujuan Pembelajaran Bab Ini
        </h2>
        <ul class="space-y-2 text-xs sm:text-sm text-slate-800 font-medium">
            @foreach($materi['tujuan_pembelajaran'] as $tujuan)
                <li class="flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-brand-navy shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ $tujuan }}</span>
                </li>
            @endforeach
        </ul>
    </div>

    <!-- ISI URAIAN MATERI -->
    <div class="space-y-6">
        @foreach($materi['sections'] as $sec)
            <div id="{{ $sec['id'] }}" class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 space-y-4">
                <h3 class="text-lg sm:text-xl font-bold text-slate-900 border-b border-slate-100 pb-2">
                    {{ $sec['judul'] }}
                </h3>

                <p class="text-slate-700 text-sm leading-relaxed">
                    {{ $sec['isi'] }}
                </p>

                @if(!empty($sec['poin_kunci']))
                    <div class="bg-slate-50 rounded-xl p-4 sm:p-5 border border-slate-100 space-y-2">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Poin Kunci & Karakteristik:</p>
                        <ul class="space-y-1.5 text-xs sm:text-sm text-slate-700">
                            @foreach($sec['poin_kunci'] as $poin)
                                <li class="flex items-start gap-2">
                                    <span class="text-brand-accent font-bold">&bull;</span>
                                    <span>{{ $poin }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(!empty($sec['contoh_teks']))
                    <div class="border-l-4 border-brand-navy bg-slate-50/80 pl-4 py-3 pr-4 rounded-r-xl">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-brand-navy mb-1">Contoh Kutipan Teks:</p>
                        <p class="text-xs sm:text-sm text-slate-800 italic leading-relaxed">
                            "{{ $sec['contoh_teks'] }}"
                        </p>
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    <!-- EVALUASI & LATIHAN MANDIRI (GOOGLE FORM BOX) -->
    <div class="bg-brand-navy rounded-2xl p-6 sm:p-8 text-white border border-brand-navy">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div class="space-y-2 max-w-xl">
                <span class="text-xs font-bold text-slate-300 block">
                    Latihan Mandiri & Refleksi
                </span>
                <h3 class="text-xl font-bold tracking-tight text-white">
                    Evaluasi Pemahaman BAB {{ $bab }}
                </h3>
                <p class="text-slate-200 text-xs sm:text-sm leading-relaxed">
                    {{ $materi['deskripsi_tugas'] ?? 'Uji pemahaman Anda terhadap konsep bab ini dengan mengisi formulir latihan mandiri yang telah disediakan guru pembimbing melalui tautan Google Form berikut.' }}
                </p>
            </div>

            <div class="shrink-0">
                <a href="{{ $materi['google_form_url'] }}" target="_blank" rel="noopener noreferrer" 
                   class="inline-flex items-center gap-2.5 px-6 py-3.5 bg-brand-accent hover:bg-rose-700 text-white text-xs sm:text-sm font-bold rounded-xl transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span>Buka Google Form Latihan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- TOMBOL NAVIGASI BAWAH -->
    <div class="pt-4 flex flex-col sm:flex-row items-center justify-between gap-4 border-t border-slate-200">
        <!-- Tombol Bab Sebelumnya / Kembali -->
        @if($bab > 1)
            <a href="{{ route('materi.show', ['kelas' => $kelas, 'bab' => $bab - 1]) }}" 
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 transition shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>BAB {{ $bab - 1 }} Sebelumnya</span>
            </a>
        @else
            <a href="{{ route('materi.kelas' . $kelas) }}" 
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold rounded-xl border border-slate-200 transition shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>Daftar Materi Kelas {{ $kelas }}</span>
            </a>
        @endif

        <!-- Tombol Bab Berikutnya -->
        @if($bab < 6)
            <a href="{{ route('materi.show', ['kelas' => $kelas, 'bab' => $bab + 1]) }}" 
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-brand-navy hover:bg-brand-dark text-white text-xs font-bold rounded-xl transition shadow-xs">
                <span>Lanjut ke BAB {{ $bab + 1 }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        @else
            <a href="{{ route('materi.kelas' . $kelas) }}" 
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition shadow-xs">
                <span>Selesai Seluruh Bab Kelas {{ $kelas }}</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                </svg>
            </a>
        @endif
    </div>

</div>
@endsection
