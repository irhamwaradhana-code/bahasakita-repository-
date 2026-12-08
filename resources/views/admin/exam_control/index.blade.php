@extends('layout.admin')

@section('title', 'Manajemen Ulangan & Pemantapan - Panel Admin')
@section('page_title', 'Manajemen & Kontrol Ulangan')

@section('content')
<div class="space-y-8">

    <!-- Header Section: Judul, Status & Tombol Buat Ulangan Baru -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <span class="inline-block px-2.5 py-0.5 bg-blue-50 text-blue-700 text-[11px] font-bold rounded-md">
                Manajemen Evaluasi
            </span>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-2">
                Manajemen Ulangan & Sakelar Akses
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Buat ulangan mandiri, kelola bank soal, buka/kunci pengerjaan, dan berikan penugasan remedial bagi siswa di bawah KKM.
            </p>
        </div>

        <div class="flex items-center gap-2 self-start sm:self-auto">
            <button type="button" 
                    onclick="openModal('modalTambahUjian')"
                    class="px-4 py-2.5 bg-brand-accent hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition flex items-center gap-2 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>+ Buat Ulangan Baru</span>
            </button>

            <a href="{{ route('ujian.index') }}" target="_blank" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition flex items-center gap-1.5 border border-slate-200">
                <span>Lihat Sisi Siswa</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- Alert Notifikasi Flash -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800 flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-sm">✕</button>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-800 shadow-xs">
            <p class="font-bold mb-1">Terjadi kesalahan validasi:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Daftar Ulangan Aktif -->
    <div>
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Daftar Ulangan / Ujian Aktif</h2>
                <p class="text-xs text-slate-400">Pilih ulangan untuk mengedit soal atau mengatur akses pengerjaan siswa.</p>
            </div>
            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-3 py-1 rounded-lg">
                Total: {{ $exams->count() }} Ulangan
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($exams as $exam)
                <div class="bg-white rounded-2xl border {{ $exam->is_active ? 'border-emerald-300 ring-2 ring-emerald-50' : 'border-slate-200/80' }} shadow-xs p-6 flex flex-col justify-between transition duration-200">
                    
                    <div>
                        <!-- Header Kartu: Label Kelas & Status Sakelar -->
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2">
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-bold {{ $exam->tingkat_kelas == '10' ? 'bg-slate-100 text-slate-700' : 'bg-purple-50 text-purple-700' }}">
                                    Kelas {{ $exam->tingkat_kelas }} (Semester {{ $exam->semester }})
                                </span>
                                <span class="text-[11px] font-semibold text-slate-600">
                                    KKM: <strong>{{ $exam->kkm }}</strong>
                                </span>
                            </div>

                            @if($exam->is_active)
                                <span class="px-3 py-1 bg-emerald-50 text-emerald-800 text-xs font-bold rounded-full flex items-center gap-1.5 border border-emerald-200">
                                    <span class="w-2 h-2 rounded-full bg-emerald-600" aria-hidden="true"></span>
                                    <span>DIBUKA</span>
                                </span>
                            @else
                                <span class="px-3 py-1 bg-rose-50 text-rose-700 text-xs font-bold rounded-full flex items-center gap-1.5 border border-rose-200">
                                    <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    <span>DIKUNCI</span>
                                </span>
                            @endif
                        </div>

                        <!-- Judul Ujian -->
                        <h3 class="text-base font-bold text-slate-900 leading-snug">
                            {{ $exam->judul }}
                        </h3>
                        <p class="text-xs text-slate-500 mt-1 leading-relaxed line-clamp-2">
                            {{ $exam->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}
                        </p>

                        <!-- Statistik Cepat -->
                        <div class="mt-4 grid grid-cols-3 gap-2 text-center text-xs">
                            <div class="p-2.5 bg-slate-50 rounded-xl">
                                <span class="text-slate-400 block text-[10px] font-semibold">BANK SOAL</span>
                                <span class="font-bold text-slate-800">{{ $exam->questions_count }} Butir</span>
                            </div>
                            <div class="p-2.5 bg-slate-50 rounded-xl">
                                <span class="text-slate-400 block text-[10px] font-semibold">DURASI</span>
                                <span class="font-bold text-slate-800">{{ $exam->durasi_menit }} Menit</span>
                            </div>
                            <div class="p-2.5 bg-slate-50 rounded-xl">
                                <span class="text-slate-400 block text-[10px] font-semibold">PESERTA</span>
                                <span class="font-bold text-slate-800">{{ $exam->sessions_count }} Sesi</span>
                            </div>
                        </div>
                    </div>

                    <!-- Action Bar Kartu -->
                    <div class="mt-6 pt-5 border-t border-slate-100 flex flex-col gap-3">
                        <div class="flex items-center justify-between gap-2">
                            <!-- Link ke Kelola Bank Soal -->
                            <a href="{{ route('admin.ujian.soal.index', $exam->id) }}" 
                               class="flex-1 py-2 px-3 bg-brand-navy hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition flex items-center justify-center gap-1.5 shadow-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                <span>Kelola Soal ({{ $exam->questions_count }})</span>
                            </a>

                            <!-- Tombol Edit Ujian -->
                            <button type="button" 
                                    onclick="openEditExamModal({{ json_encode($exam) }})"
                                    class="py-2 px-3 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold rounded-xl transition">
                                Edit
                            </button>

                            <!-- Tombol Hapus Ujian -->
                            <form action="{{ route('admin.ujian.destroy', $exam->id) }}" method="POST" onsubmit="return confirm('Hapus ujian ini beserta seluruh butir soal di dalamnya?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="py-2 px-2.5 border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold rounded-xl transition" title="Hapus Ujian">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>

                        <!-- Sakelar Toggle Switch Akses Siswa -->
                        <div class="flex items-center justify-between pt-2 border-t border-slate-100/70">
                            <span class="text-xs font-medium text-slate-500">
                                Akses Pengerjaan:
                            </span>

                            <form action="{{ route('admin.ujian.toggle', $exam->id) }}" method="POST">
                                @csrf
                                @if($exam->is_active)
                                    <button type="submit" 
                                            onclick="return confirm('Kunci ujian ini? Siswa tidak akan dapat memulai pengerjaan ujian baru.')"
                                            class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-[11px] font-bold rounded-lg transition flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                        </svg>
                                        <span>Kunci Ujian</span>
                                    </button>
                                @else
                                    <button type="submit" 
                                            class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-[11px] font-bold rounded-lg transition flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                                        </svg>
                                        <span>Buka Akses</span>
                                    </button>
                                @endif
                            </form>
                        </div>
                    </div>

                </div>
            @empty
                <div class="col-span-2 text-center py-12 bg-white rounded-2xl border border-slate-200">
                    <p class="text-sm font-bold text-slate-700">Belum ada ulangan yang dibuat.</p>
                    <p class="text-xs text-slate-400 mt-1">Klik tombol "+ Buat Ulangan Baru" di pojok kanan atas untuk memulai.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Monitoring Siswa & Filter Rombel -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        
        <!-- Header Tabel & Filter Bar -->
        <div class="p-6 border-b border-slate-100 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="font-bold text-base text-slate-900">Rekap Nilai & Sorting Siswa per Rombel</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Pantau nilai siswa, sortir per rombel, dan berikan penugasan remedial bagi siswa di bawah KKM (&lt; 75).</p>
                </div>
                <span class="text-xs text-slate-500 font-semibold bg-slate-100 px-3 py-1 rounded-lg self-start sm:self-auto">
                    {{ $completedSessions->total() }} Siswa Telah Mengisi
                </span>
            </div>

            <!-- Form Filter & Sorting -->
            <form method="GET" action="{{ route('admin.ujian.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 pt-2 text-xs">
                
                <!-- Filter Rombel -->
                <div>
                    <label for="filter_rombel" class="block font-semibold text-slate-700 mb-1">Filter Rombel</label>
                    <select id="filter_rombel" name="rombel_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-1 focus:ring-brand-navy">
                        <option value="">Semua Rombel</option>
                        @foreach($rombels as $r)
                            <option value="{{ $r->id }}" {{ request('rombel_id') == $r->id ? 'selected' : '' }}>
                                {{ $r->nama_rombel }} (Kelas {{ $r->tingkat_kelas }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Ulangan -->
                <div>
                    <label for="filter_exam" class="block font-semibold text-slate-700 mb-1">Filter Ulangan</label>
                    <select id="filter_exam" name="exam_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-1 focus:ring-brand-navy">
                        <option value="">Semua Ulangan</option>
                        @foreach($exams as $ex)
                            <option value="{{ $ex->id }}" {{ request('exam_id') == $ex->id ? 'selected' : '' }}>
                                {{ $ex->judul }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter KKM -->
                <div>
                    <label for="filter_kkm" class="block font-semibold text-slate-700 mb-1">Status KKM</label>
                    <select id="filter_kkm" name="status_kkm" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-1 focus:ring-brand-navy">
                        <option value="">Semua Status</option>
                        <option value="remedial" {{ request('status_kkm') == 'remedial' ? 'selected' : '' }}>Remedial (&lt; 75)</option>
                        <option value="tuntas" {{ request('status_kkm') == 'tuntas' ? 'selected' : '' }}>Tuntas (≥ 75)</option>
                    </select>
                </div>

                <!-- Sorting Siswa -->
                <div>
                    <label for="filter_sort" class="block font-semibold text-slate-700 mb-1">Urutkan Berdasarkan</label>
                    <select id="filter_sort" name="sort" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-1 focus:ring-brand-navy">
                        <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Waktu Selesai Terbaru</option>
                        <option value="rombel" {{ request('sort') == 'rombel' ? 'selected' : '' }}>Rombel Siswa (A-Z)</option>
                        <option value="nilai_desc" {{ request('sort') == 'nilai_desc' ? 'selected' : '' }}>Nilai Tertinggi ke Terendah</option>
                        <option value="nilai_asc" {{ request('sort') == 'nilai_asc' ? 'selected' : '' }}>Nilai Terendah (Prioritas Remedial)</option>
                        <option value="nama_asc" {{ request('sort') == 'nama_asc' ? 'selected' : '' }}>Nama Siswa (A-Z)</option>
                    </select>
                </div>

                <!-- Tombol Aksi Filter -->
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 py-2 px-3 bg-brand-navy hover:bg-slate-900 text-white font-semibold rounded-lg shadow-xs transition">
                        Terapkan
                    </button>
                    @if(request()->hasAny(['rombel_id', 'exam_id', 'status_kkm', 'sort', 'q']))
                        <a href="{{ route('admin.ujian.index') }}" class="py-2 px-3 border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold rounded-lg transition" title="Reset Filter">
                            Reset
                        </a>
                    @endif
                </div>

            </form>
        </div>

        <!-- Tabel Rekapitulasi Sesi Siswa -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-6">Siswa &amp; NIS</th>
                        <th class="py-3 px-4">Rombel</th>
                        <th class="py-3 px-4">Ulangan</th>
                        <th class="py-3 px-4 text-center">Nilai Akhir</th>
                        <th class="py-3 px-4 text-center">Status KKM</th>
                        <th class="py-3 px-4 text-center">Remedial</th>
                        <th class="py-3 px-6 text-right">Aksi Guru</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($completedSessions as $session)
                        @php
                            $isRemedial = $session->total_skor < $session->exam->kkm;
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition {{ $isRemedial ? 'bg-amber-50/30' : '' }}">
                            
                            <!-- Siswa & NIS -->
                            <td class="py-3.5 px-6 font-bold text-slate-900">
                                {{ $session->user->name }}
                                <span class="block text-[10px] text-slate-400 font-normal">NIS: {{ $session->user->nis ?? '-' }} • Rayon: {{ $session->user->rayon ?? '-' }}</span>
                            </td>

                            <!-- Rombel -->
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded font-bold text-[11px] {{ $session->user->rombel ? 'bg-slate-100 text-slate-800' : 'text-slate-400' }}">
                                    {{ $session->user->rombel ? $session->user->rombel->nama_rombel : 'Belum Ada' }}
                                </span>
                            </td>

                            <!-- Ulangan -->
                            <td class="py-3.5 px-4 text-slate-600">
                                {{ $session->exam->judul }}
                                <span class="block text-[10px] text-slate-400">KKM: {{ $session->exam->kkm }} • {{ $session->jumlah_benar }}B / {{ $session->jumlah_salah }}S</span>
                            </td>

                            <!-- Nilai Akhir -->
                            <td class="py-3.5 px-4 text-center">
                                <span class="text-sm font-extrabold {{ $isRemedial ? 'text-rose-700' : 'text-emerald-700' }}">
                                    {{ round($session->total_skor) }}
                                </span>
                                <span class="text-[10px] text-slate-400 block">/ 100</span>
                            </td>

                            <!-- Status KKM -->
                            <td class="py-3.5 px-4 text-center">
                                @if($isRemedial)
                                    <span class="px-2.5 py-0.5 rounded-full bg-rose-50 text-rose-700 font-bold text-[10px] border border-rose-200">
                                        Remedial (&lt; {{ $session->exam->kkm }})
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[10px] border border-emerald-200">
                                        Tuntas
                                    </span>
                                @endif
                            </td>

                            <!-- Status Penugasan Remedial -->
                            <td class="py-3.5 px-4 text-center">
                                @if($session->is_remedial_granted)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold text-[10px] border border-amber-300" title="{{ $session->remedial_note }}">
                                        <svg class="w-3 h-3 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>Aktif Diberikan</span>
                                    </span>
                                @elseif($isRemedial)
                                    <span class="text-[10px] text-amber-600 font-semibold">
                                        Perlu Tindakan
                                    </span>
                                @else
                                    <span class="text-[10px] text-slate-300">-</span>
                                @endif
                            </td>

                            <!-- Aksi Guru: Tugaskan Remedial / Reset Sesi -->
                            <td class="py-3.5 px-6 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    @if($isRemedial)
                                        <button type="button" 
                                                onclick="openRemedialModal({{ $session->id }}, '{{ addslashes($session->user->name) }}', '{{ addslashes($session->exam->judul) }}', '{{ addslashes($session->remedial_note ?? '') }}')"
                                                class="px-2.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white font-bold text-[11px] rounded-lg shadow-xs transition flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            <span>{{ $session->is_remedial_granted ? 'Edit Remedial' : 'Tugaskan Remedial' }}</span>
                                        </button>
                                    @endif

                                    <!-- Reset Sesi -->
                                    <form action="{{ route('admin.ujian.session.reset', $session->id) }}" method="POST" onsubmit="return confirm('Reset sesi ujian siswa {{ $session->user->name }}? Seluruh lembar jawaban akan dihapus dan siswa harus mengulang dari awal.')">
                                        @csrf
                                        <button type="submit" class="px-2 py-1.5 border border-slate-200 text-slate-500 hover:text-rose-600 hover:bg-rose-50 text-[11px] font-semibold rounded-lg transition" title="Reset Sesi Penuh">
                                            Reset
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400 text-xs">
                                Tidak ada data pengerjaan ujian siswa yang cocok dengan filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($completedSessions->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $completedSessions->links() }}
            </div>
        @endif
    </div>

    <!-- Audit Log MySQL Trigger -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2 py-0.5 bg-purple-50 text-purple-700 font-bold text-[10px] rounded uppercase">
                        Rubrik Database: MySQL Trigger
                    </span>
                    <span class="text-xs font-mono text-slate-400">Trigger: after_exam_session_finished</span>
                </div>
                <h3 class="font-bold text-base text-slate-900 mt-1">Audit Log Otomatis MySQL Trigger</h3>
                <p class="text-xs text-slate-400 mt-0.5">Catatan riwayat yang dieksekusi otomatis oleh basis data MySQL saat ujian disubmit (tabel <code>exam_logs</code>).</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[10px] font-bold tracking-wider border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-6">ID Log</th>
                        <th class="py-3 px-4">Sesi ID</th>
                        <th class="py-3 px-4">User ID</th>
                        <th class="py-3 px-4 text-center">Skor Terkunci</th>
                        <th class="py-3 px-6">Keterangan Audit DBMS</th>
                        <th class="py-3 px-4 text-right">Waktu Eksekusi Trigger</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-mono text-[11px]">
                    @forelse($auditLogs as $log)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3 px-6 font-bold text-slate-900">#LOG-{{ $log->id }}</td>
                            <td class="py-3 px-4 text-slate-600">SESI-{{ $log->exam_session_id }}</td>
                            <td class="py-3 px-4 text-slate-600">USER-{{ $log->user_id }}</td>
                            <td class="py-3 px-4 text-center font-bold text-emerald-700">{{ $log->total_skor }}</td>
                            <td class="py-3 px-6 font-sans text-slate-600 text-xs">{{ $log->keterangan }}</td>
                            <td class="py-3 px-4 text-right text-slate-400">{{ $log->logged_at }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400 text-xs font-sans">
                                Log audit trigger akan otomatis terisi saat siswa menyelesaikan ujian pertama kali.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Buat Ulangan Baru -->
<div id="modalTambahUjian" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Buat Ulangan Mandiri Baru</h3>
            <button type="button" onclick="closeModal('modalTambahUjian')" class="text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form action="{{ route('admin.ujian.store') }}" method="POST" class="p-6 space-y-4">
            @csrf

            <div>
                <label for="create_judul" class="block text-xs font-semibold text-slate-700 mb-1">
                    Judul Ulangan / Evaluasi <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       id="create_judul" 
                       name="judul" 
                       required 
                       placeholder="Contoh: Ulangan Harian Bab Hikayat & Cerpen"
                       class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="create_tingkat_kelas" class="block text-xs font-semibold text-slate-700 mb-1">
                        Tingkat Kelas <span class="text-rose-500">*</span>
                    </label>
                    <select id="create_tingkat_kelas" name="tingkat_kelas" required class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy">
                        <option value="10">Kelas 10</option>
                        <option value="11">Kelas 11</option>
                    </select>
                </div>

                <div>
                    <label for="create_semester" class="block text-xs font-semibold text-slate-700 mb-1">
                        Semester <span class="text-rose-500">*</span>
                    </label>
                    <select id="create_semester" name="semester" required class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy">
                        <option value="1">Semester 1 (Ganjil)</option>
                        <option value="2">Semester 2 (Genap)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="create_durasi_menit" class="block text-xs font-semibold text-slate-700 mb-1">
                        Durasi (Menit) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" 
                           id="create_durasi_menit" 
                           name="durasi_menit" 
                           value="60" 
                           min="5" 
                           max="180" 
                           required 
                           class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy">
                </div>

                <div>
                    <label for="create_kkm" class="block text-xs font-semibold text-slate-700 mb-1">
                        Nilai Standar KKM <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" 
                           id="create_kkm" 
                           name="kkm" 
                           value="75" 
                           min="50" 
                           max="100" 
                           required 
                           class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy">
                </div>
            </div>

            <div>
                <label for="create_deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">
                    Deskripsi / Petunjuk Pengerjaan
                </label>
                <textarea id="create_deskripsi" 
                          name="deskripsi" 
                          rows="3" 
                          placeholder="Tuliskan petunjuk pengerjaan soal bagi siswa..."
                          class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" 
                        onclick="closeModal('modalTambahUjian')" 
                        class="px-4 py-2 border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold rounded-lg transition">
                    Batal
                </button>
                <button type="submit" 
                        class="px-5 py-2 bg-brand-accent hover:bg-rose-700 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                    Simpan &amp; Lanjut Buat Soal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Ulangan -->
<div id="modalEditUjian" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Edit Pengaturan Ulangan</h3>
            <button type="button" onclick="closeModal('modalEditUjian')" class="text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="formEditUjian" method="POST" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_judul" class="block text-xs font-semibold text-slate-700 mb-1">
                    Judul Ulangan <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       id="edit_judul" 
                       name="judul" 
                       required 
                       class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="edit_tingkat_kelas" class="block text-xs font-semibold text-slate-700 mb-1">
                        Tingkat Kelas <span class="text-rose-500">*</span>
                    </label>
                    <select id="edit_tingkat_kelas" name="tingkat_kelas" required class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy">
                        <option value="10">Kelas 10</option>
                        <option value="11">Kelas 11</option>
                    </select>
                </div>

                <div>
                    <label for="edit_semester" class="block text-xs font-semibold text-slate-700 mb-1">
                        Semester <span class="text-rose-500">*</span>
                    </label>
                    <select id="edit_semester" name="semester" required class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy">
                        <option value="1">Semester 1 (Ganjil)</option>
                        <option value="2">Semester 2 (Genap)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="edit_durasi_menit" class="block text-xs font-semibold text-slate-700 mb-1">
                        Durasi (Menit) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" 
                           id="edit_durasi_menit" 
                           name="durasi_menit" 
                           min="5" 
                           max="180" 
                           required 
                           class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy">
                </div>

                <div>
                    <label for="edit_kkm" class="block text-xs font-semibold text-slate-700 mb-1">
                        Nilai Standar KKM <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" 
                           id="edit_kkm" 
                           name="kkm" 
                           min="50" 
                           max="100" 
                           required 
                           class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy">
                </div>
            </div>

            <div>
                <label for="edit_deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">
                    Deskripsi / Petunjuk Pengerjaan
                </label>
                <textarea id="edit_deskripsi" 
                          name="deskripsi" 
                          rows="3" 
                          class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" 
                        onclick="closeModal('modalEditUjian')" 
                        class="px-4 py-2 border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold rounded-lg transition">
                    Batal
                </button>
                <button type="submit" 
                        class="px-5 py-2 bg-brand-navy hover:bg-slate-900 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Penugasan Remedial -->
<div id="modalRemedial" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Beri Penugasan Remedial</h3>
            <button type="button" onclick="closeModal('modalRemedial')" class="text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="formRemedial" method="POST" class="p-6 space-y-4">
            @csrf

            <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-xs text-amber-900">
                <p>Siswa: <strong id="remedial_student_name">-</strong></p>
                <p class="mt-0.5">Ujian: <span id="remedial_exam_title">-</span></p>
                <p class="mt-1 text-[11px] text-amber-800">
                    Dengan mengaktifkan penugasan ini, siswa akan mendapatkan akses untuk mengulang ujian remedial dari portal siswa.
                </p>
            </div>

            <div>
                <label for="remedial_note" class="block text-xs font-semibold text-slate-700 mb-1">
                    Catatan Guru / Penugasan Khusus <span class="text-slate-400">(Opsional)</span>
                </label>
                <textarea id="remedial_note" 
                          name="remedial_note" 
                          rows="4" 
                          placeholder="Contoh: Silakan pelajari kembali Bab 2 materi Hikayat halaman 45-60 sebelum mengulang pengerjaan ujian."
                          class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" 
                        onclick="closeModal('modalRemedial')" 
                        class="px-4 py-2 border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold rounded-lg transition">
                    Batal
                </button>
                <button type="submit" 
                        class="px-5 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-lg shadow-xs transition">
                    Kirim Penugasan Remedial
                </button>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript Kontrol Modal -->
<script>
    function openModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    }

    function closeModal(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }

    function openEditExamModal(exam) {
        document.getElementById('edit_judul').value = exam.judul;
        document.getElementById('edit_tingkat_kelas').value = exam.tingkat_kelas;
        document.getElementById('edit_semester').value = exam.semester;
        document.getElementById('edit_durasi_menit').value = exam.durasi_menit;
        document.getElementById('edit_kkm').value = exam.kkm;
        document.getElementById('edit_deskripsi').value = exam.deskripsi || '';

        const form = document.getElementById('formEditUjian');
        form.action = `/admin/ujian/${exam.id}`;

        openModal('modalEditUjian');
    }

    function openRemedialModal(sessionId, studentName, examTitle, currentNote) {
        document.getElementById('remedial_student_name').innerText = studentName;
        document.getElementById('remedial_exam_title').innerText = examTitle;
        document.getElementById('remedial_note').value = currentNote || '';

        const form = document.getElementById('formRemedial');
        form.action = `/admin/ujian/session/${sessionId}/remedial`;

        openModal('modalRemedial');
    }

    window.addEventListener('click', function(e) {
        ['modalTambahUjian', 'modalEditUjian', 'modalRemedial'].forEach(function(modalId) {
            const modal = document.getElementById(modalId);
            if (modal && e.target === modal) {
                closeModal(modalId);
            }
        });
    });
</script>
@endsection
