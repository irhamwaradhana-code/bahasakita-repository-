@extends('layout.app')

@section('title', 'Hasil Evaluasi Ujian CBT - BahasaKita')

@section('content')
<div class="max-w-4xl mx-auto space-y-8">

    <!-- Card Ringkasan Skor Utama -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-10 text-center">
        
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider mb-4 {{ $session->total_skor >= $session->exam->kkm ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-rose-50 text-rose-700 border border-rose-200' }}">
            <span class="w-2 h-2 rounded-full {{ $session->total_skor >= $session->exam->kkm ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
            <span>{{ $session->total_skor >= $session->exam->kkm ? 'Selamat, Anda Tuntas KKM!' : 'Belum Memenuhi Standar KKM' }}</span>
        </div>

        <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
            {{ $session->exam->judul }}
        </h1>
        <p class="text-xs text-slate-500 mt-1">
            Selesai pada: {{ $session->waktu_selesai ? $session->waktu_selesai->translatedFormat('d F Y - H:i') : now()->translatedFormat('d F Y - H:i') }} WIB
        </p>

        @if($session->is_remedial_granted)
            <div class="my-6 p-5 rounded-2xl bg-amber-50 border-2 border-amber-300 text-left shadow-sm">
                <div class="flex items-start gap-3">
                    <div class="p-2 bg-amber-200 text-amber-900 rounded-xl shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-200 text-amber-900 text-[10px] font-bold uppercase tracking-wider mb-1">
                            Penugasan Remedial Diberikan Guru
                        </span>
                        <h3 class="text-sm font-bold text-amber-950">
                            Kesempatan Pengerjaan Ulang Remedial
                        </h3>
                        @if($session->remedial_note)
                            <div class="text-xs text-amber-900 mt-2 bg-amber-100/70 p-3 rounded-lg border border-amber-200 font-medium">
                                <strong>Catatan dari Guru / Pengajar:</strong><br>
                                {{ $session->remedial_note }}
                            </div>
                        @endif
                        <form action="{{ route('ujian.remedial.start', $session->id) }}" method="POST" class="mt-4" onsubmit="return confirm('Mulai pengerjaan ulang remedial sekarang?')">
                            @csrf
                            <button type="submit" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                <span>Mulai Pengerjaan Ulang Ujian (Remedial)</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif

        <!-- Lingkaran Nilai Utama -->
        <div class="my-8 flex flex-col items-center justify-center">
            <div class="w-36 h-36 rounded-full flex flex-col items-center justify-center shadow-inner border-4 {{ $session->total_skor >= $session->exam->kkm ? 'border-emerald-500 bg-emerald-50/50 text-emerald-800' : 'border-rose-500 bg-rose-50/50 text-rose-800' }}">
                <span class="text-4xl sm:text-5xl font-black tracking-tight leading-none">
                    {{ round($session->total_skor) }}
                </span>
                <span class="text-[11px] font-bold text-slate-500 mt-1">DARI 100 POIN</span>
            </div>
            
            <div class="mt-3 flex items-center gap-2">
                <span class="text-xs text-slate-500">Standar KKM: <strong>{{ $session->exam->kkm }}</strong></span>
                <span>&bull;</span>
                <span class="text-xs text-slate-500">Predikat: 
                    <strong class="{{ $session->total_skor >= 90 ? 'text-emerald-700' : ($session->total_skor >= 80 ? 'text-blue-700' : 'text-amber-700') }}">
                        {{ $session->total_skor >= 90 ? 'A (Sangat Baik)' : ($session->total_skor >= 80 ? 'B (Baik)' : 'C (Cukup)') }}
                    </strong>
                </span>
            </div>
        </div>

        <!-- 3 Kotak Rincian Statistik -->
        <div class="grid grid-cols-3 gap-3 max-w-lg mx-auto text-xs">
            <div class="p-3 bg-emerald-50/80 rounded-2xl border border-emerald-100">
                <span class="text-emerald-600 block text-[10px] font-bold uppercase tracking-wider">Benar</span>
                <span class="text-xl font-extrabold text-emerald-800">{{ $session->jumlah_benar }}</span>
                <span class="text-[10px] text-emerald-600 block">Soal</span>
            </div>

            <div class="p-3 bg-rose-50/80 rounded-2xl border border-rose-100">
                <span class="text-rose-600 block text-[10px] font-bold uppercase tracking-wider">Salah</span>
                <span class="text-xl font-extrabold text-rose-800">{{ $session->jumlah_salah }}</span>
                <span class="text-[10px] text-rose-600 block">Soal</span>
            </div>

            <div class="p-3 bg-blue-50/80 rounded-2xl border border-blue-100">
                <span class="text-blue-600 block text-[10px] font-bold uppercase tracking-wider">Total Soal</span>
                <span class="text-xl font-extrabold text-blue-800">{{ $session->exam->questions->count() }}</span>
                <span class="text-[10px] text-blue-600 block">Butir</span>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('ujian.index') }}" class="px-5 py-2.5 bg-brand-navy hover:bg-slate-900 text-white text-xs font-bold rounded-xl shadow-xs transition">
                Daftar Ujian CBT
            </a>
            <a href="{{ route('beranda') }}" class="px-5 py-2.5 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold rounded-xl transition">
                Kembali ke Beranda
            </a>
        </div>

    </div>

    <!-- Rincian Pembahasan Soal per Nomor -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
            <div>
                <h2 class="text-base font-bold text-slate-900">Pembahasan & Kunci Jawaban</h2>
                <p class="text-xs text-slate-600 mt-0.5">Tinjau kembali jawaban yang Anda pilih dengan kunci jawaban resmi.</p>
            </div>
            <span class="text-xs font-bold text-slate-600 bg-slate-100 px-3 py-1 rounded-lg">
                {{ count($session->exam->questions) }} Butir Soal
            </span>
        </div>

        <div class="space-y-6">
            @foreach($session->exam->questions as $idx => $q)
                @php
                    $ans = $answersMap[$q->id] ?? null;
                    $pilihanSiswa = $ans ? $ans->jawaban_dipilih : '-';
                    $isCorrect = $ans ? $ans->is_correct : false;
                @endphp
                <div class="p-5 rounded-2xl border {{ $isCorrect ? 'border-emerald-200 bg-emerald-50/20' : 'border-rose-200 bg-rose-50/20' }}">
                    
                    <!-- Header Soal -->
                    <div class="flex items-center justify-between mb-3 text-xs">
                        <span class="font-bold text-slate-800">Soal Nomor {{ $idx + 1 }}</span>
                        @if($isCorrect)
                            <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-800 font-bold rounded-md flex items-center gap-1">
                                &check; Jawaban Benar (+{{ $q->bobot }})
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 bg-rose-100 text-rose-800 font-bold rounded-md flex items-center gap-1">
                                &cross; Jawaban Salah
                            </span>
                        @endif
                    </div>

                    <!-- Pertanyaan -->
                    <p class="text-xs sm:text-sm font-semibold text-slate-900 leading-relaxed mb-4">
                        {!! nl2br(e($q->pertanyaan)) !!}
                    </p>

                    <!-- Status Jawaban Siswa vs Kunci -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs mb-4">
                        <div class="p-2.5 bg-white rounded-xl border border-slate-200 flex items-center justify-between">
                            <span class="text-slate-500">Jawaban Anda:</span>
                            <span class="font-bold {{ $isCorrect ? 'text-emerald-700' : 'text-rose-700' }}">
                                Opsi {{ $pilihanSiswa ?: 'Tidak Dijawab' }}
                            </span>
                        </div>
                        <div class="p-2.5 bg-white rounded-xl border border-slate-200 flex items-center justify-between">
                            <span class="text-slate-500">Kunci Jawaban:</span>
                            <span class="font-bold text-emerald-700">Opsi {{ $q->kunci_jawaban }}</span>
                        </div>
                    </div>

                    <!-- Pembahasan Guru -->
                    @if($q->pembahasan)
                        <div class="p-3 bg-white/80 rounded-xl border border-slate-200 text-xs text-slate-600">
                            <span class="font-bold text-slate-800 block mb-0.5">Penjelasan / Pembahasan:</span>
                            <p class="leading-relaxed">{{ $q->pembahasan }}</p>
                        </div>
                    @endif

                </div>
            @endforeach
        </div>
    </div>

</div>
@endsection
