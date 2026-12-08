@extends('layout.app')

@section('title', 'Pemantapan Materi & Evaluasi - BahasaKita')

@section('content')
<div class="space-y-8">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="inline-block px-2.5 py-0.5 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-md">
                Kurikulum Merdeka
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mt-2">
                Pemantapan Materi & Evaluasi Sumatif
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kerjakan Ulangan Tengah Semester (UTS) dan Ujian Akhir secara mandiri dengan sistem pemantapan terstandar.
            </p>
        </div>

        <a href="{{ route('beranda') }}" class="px-4 py-2 border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold rounded-lg transition self-start sm:self-auto flex items-center gap-1.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Beranda</span>
        </a>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('error'))
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-800 flex items-center gap-3 shadow-xs">
            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if(session('info'))
        <div class="mb-6 p-4 rounded-xl bg-blue-50 border border-blue-200 text-sm text-blue-800 flex items-center gap-3 shadow-xs">
            <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('info') }}</span>
        </div>
    @endif

    <!-- Daftar Kartu Ujian CBT -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($exams as $exam)
            @php
                $session = $userSessions[$exam->id] ?? null;
                $isFinished = $session && $session->status === 'selesai';
                $isWorking = $session && $session->status === 'sedang_mengerjakan';
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs hover:shadow-md transition duration-200 overflow-hidden flex flex-col justify-between">
                
                <div class="p-6">
                    <!-- Status Badge -->
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-bold {{ $exam->tingkat_kelas == '10' ? 'bg-slate-100 text-slate-800' : 'bg-rose-50 text-brand-accent' }}">
                            Kelas {{ $exam->tingkat_kelas }} (Semester {{ $exam->semester }})
                        </span>

                        @if($isFinished)
                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-800 text-[11px] font-bold rounded-md flex items-center gap-1 border border-emerald-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Telah Selesai</span>
                            </span>
                        @elseif(!$exam->is_active)
                            <span class="px-2.5 py-1 bg-rose-50 text-rose-800 text-[11px] font-bold rounded-md flex items-center gap-1 border border-rose-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                <span>Terkunci oleh Pengawas</span>
                            </span>
                        @else
                            <span class="px-2.5 py-1 bg-emerald-50 text-emerald-800 text-[11px] font-bold rounded-md flex items-center gap-1.5 border border-emerald-200">
                                <span class="w-2 h-2 rounded-full bg-emerald-600" aria-hidden="true"></span>
                                <span>Ujian Dibuka</span>
                            </span>
                        @endif
                    </div>

                    <!-- Judul Ujian -->
                    <h2 class="text-lg font-bold text-slate-900 leading-snug">
                        {{ $exam->judul }}
                    </h2>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">
                        {{ $exam->deskripsi }}
                    </p>

                    <!-- Informasi Rincian Ujian -->
                    <div class="mt-5 pt-4 border-t border-slate-100 grid grid-cols-3 gap-2 text-center text-xs">
                        <div class="p-2.5 bg-slate-50 rounded-xl">
                            <span class="text-slate-600 block text-[11px] font-semibold">Durasi</span>
                            <span class="font-bold text-slate-900 tabular-nums">{{ $exam->durasi_menit }} Menit</span>
                        </div>
                        <div class="p-2.5 bg-slate-50 rounded-xl">
                            <span class="text-slate-600 block text-[11px] font-semibold">Jumlah Soal</span>
                            <span class="font-bold text-slate-900 tabular-nums">{{ $exam->questions->count() }} Butir</span>
                        </div>
                        <div class="p-2.5 bg-slate-50 rounded-xl">
                            <span class="text-slate-600 block text-[11px] font-semibold">KKM</span>
                            <span class="font-bold text-slate-900 tabular-nums">{{ $exam->kkm }} Poin</span>
                        </div>
                    </div>

                    <!-- Skor Jika Sudah Selesai -->
                    @if($isFinished)
                        @if($session->is_remedial_granted)
                            <div class="mt-4 p-3.5 rounded-xl bg-amber-50 border border-amber-300">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] text-amber-800 font-bold uppercase tracking-wider">Tugas Remedial Diberikan</span>
                                    <span class="px-2 py-0.5 bg-amber-600 text-white text-[10px] font-bold rounded">
                                        Remedial Aktif
                                    </span>
                                </div>
                                <div class="text-xs text-slate-700 mb-2">
                                    Nilai sebelumnya: <strong class="text-rose-600 font-bold">{{ $session->total_skor }}/100</strong> (KKM: {{ $exam->kkm }})
                                </div>
                                @if($session->remedial_note)
                                    <p class="text-xs text-amber-900 mb-3 italic bg-white/70 p-2.5 rounded-lg border border-amber-200">
                                        "{{ $session->remedial_note }}"
                                    </p>
                                @endif
                                <form action="{{ route('ujian.remedial.start', $session->id) }}" method="POST" onsubmit="return confirm('Mulai pengerjaan ujian remedial sekarang?')">
                                    @csrf
                                    <button type="submit" class="w-full py-2.5 px-3 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-lg shadow-sm transition flex items-center justify-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                        </svg>
                                        <span>Mulai Ujian Remedial</span>
                                    </button>
                                </form>
                            </div>
                        @else
                            <div class="mt-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] text-emerald-600 font-bold uppercase tracking-wider block">Nilai Ujian Anda</span>
                                    <span class="text-2xl font-extrabold text-emerald-800">{{ $session->total_skor }} <span class="text-xs font-semibold text-emerald-600">/ 100</span></span>
                                </div>
                                <span class="px-3 py-1 {{ $session->total_skor >= $exam->kkm ? 'bg-emerald-600' : 'bg-rose-600' }} text-white text-xs font-bold rounded-lg shadow-xs">
                                    {{ $session->total_skor >= $exam->kkm ? 'TUNTAS KKM' : 'REMEDIAL' }}
                                </span>
                            </div>
                        @endif
                    @endif
                </div>

                <!-- Footer Aksi -->
                <div class="p-6 pt-0">
                    @if($isFinished)
                        <a href="{{ route('ujian.result', $session->id) }}" 
                           class="w-full py-3 px-4 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition flex items-center justify-center gap-2 shadow-xs">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Lihat Hasil & Pembahasan Soal</span>
                        </a>
                    @elseif(!$exam->is_active)
                        <button type="button" disabled class="w-full py-3 px-4 bg-slate-100 text-slate-400 text-xs font-bold rounded-xl cursor-not-allowed flex items-center justify-center gap-2 border border-slate-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <span>Ujian Belum Dibuka Pengawas</span>
                        </button>
                    @else
                        <a href="{{ route('ujian.show', $exam->id) }}" 
                           onclick="return confirm('Mulai mengerjakan {{ $exam->judul }}? Timer waktu {{ $exam->durasi_menit }} menit akan langsung berjalan.')"
                           class="w-full py-3 px-4 bg-brand-accent hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition flex items-center justify-center gap-2 shadow-md">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ $isWorking ? 'Lanjutkan Pengerjaan Ujian' : 'Mulai Kerjakan Ujian Sekarang' }}</span>
                        </a>
                    @endif
                </div>

            </div>
        @empty
            <div class="col-span-2 text-center py-12 bg-white rounded-2xl border border-slate-200">
                <p class="text-sm font-bold text-slate-700">Belum ada jadwal ujian untuk kelas Anda.</p>
            </div>
        @endforelse
    </div>

</div>
@endsection
