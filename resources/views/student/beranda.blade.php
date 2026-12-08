@extends('layout.app')

@section('title', 'Beranda - BahasaKita')

@section('content')
<div class="space-y-8">

    <!-- SLIDE BANNER FOTO KEGIATAN (LEBAR PENUH & BERSIH TANPA TEKS KIRI) -->
    <div class="relative w-full rounded-2xl overflow-hidden shadow-xl border border-slate-200/80 group bg-slate-900">
        
        <!-- Frame Carousel Gambar Full-Width -->
        <div class="relative w-full h-64 sm:h-80 md:h-96">
            
            <!-- Slide 1 -->
            <div class="carousel-slide absolute inset-0 transition-opacity duration-700 opacity-100">
                <img src="{{ asset('images/kegiatan-1.jpg') }}" alt="Foto Kegiatan Siswa BahasaKita 1" width="1200" height="400" fetchpriority="high" class="w-full h-full object-cover">
            </div>

            <!-- Slide 2 -->
            <div class="carousel-slide absolute inset-0 transition-opacity duration-700 opacity-0 pointer-events-none">
                <img src="{{ asset('images/kegiatan-2.jpg') }}" alt="Foto Kegiatan Siswa BahasaKita 2" width="1200" height="400" loading="lazy" class="w-full h-full object-cover">
            </div>

            <!-- Slide 3 -->
            <div class="carousel-slide absolute inset-0 transition-opacity duration-700 opacity-0 pointer-events-none">
                <img src="{{ asset('images/kegiatan-3.jpg') }}" alt="Foto Kegiatan Siswa BahasaKita 3" width="1200" height="400" loading="lazy" class="w-full h-full object-cover">
            </div>

            <!-- Slide 4 -->
            <div class="carousel-slide absolute inset-0 transition-opacity duration-700 opacity-0 pointer-events-none">
                <img src="{{ asset('images/kegiatan-4.jpg') }}" alt="Foto Kegiatan Siswa BahasaKita 4" width="1200" height="400" loading="lazy" class="w-full h-full object-cover">
            </div>

            <!-- Tombol Navigasi Panah Kiri -->
            <button type="button" 
                    onclick="prevSlide()" 
                    aria-label="Slide sebelumnya"
                    class="absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/40 hover:bg-black/70 text-white flex items-center justify-center transition shadow-lg backdrop-blur-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>

            <!-- Tombol Navigasi Panah Kanan -->
            <button type="button" 
                    onclick="nextSlide()" 
                    aria-label="Slide berikutnya"
                    class="absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-black/40 hover:bg-black/70 text-white flex items-center justify-center transition shadow-lg backdrop-blur-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            <!-- Titik Indikator Slide (Dots) di Bawah Gambar -->
            <div class="absolute bottom-4 inset-x-0 flex items-center justify-center gap-2 z-20">
                <button type="button" onclick="setSlide(0)" aria-label="Buka slide 1" class="slide-dot w-3 h-3 rounded-full bg-white transition-all shadow focus-visible:ring-2 focus-visible:ring-brand-accent"></button>
                <button type="button" onclick="setSlide(1)" aria-label="Buka slide 2" class="slide-dot w-3 h-3 rounded-full bg-white/50 transition-all shadow focus-visible:ring-2 focus-visible:ring-brand-accent"></button>
                <button type="button" onclick="setSlide(2)" aria-label="Buka slide 3" class="slide-dot w-3 h-3 rounded-full bg-white/50 transition-all shadow focus-visible:ring-2 focus-visible:ring-brand-accent"></button>
                <button type="button" onclick="setSlide(3)" aria-label="Buka slide 4" class="slide-dot w-3 h-3 rounded-full bg-white/50 transition-all shadow focus-visible:ring-2 focus-visible:ring-brand-accent"></button>
            </div>
        </div>

    </div>

    <!-- SEKSI GRAFIK & PELACAKAN PROGRES MEMBACA MATERI SISWA -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        
        <!-- Header Seksi Progres -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-200/80 gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                    Progres Membaca Bab Materi
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">
                    Pantau bab yang telah kamu pelajari dan persentase ketuntasan membaca Kurikulum Merdeka.
                </p>
            </div>

            <!-- Tab Pemilih Tingkat Kelas 10 vs 11 -->
            <div class="flex items-center gap-1.5 p-1 bg-slate-100 rounded-xl self-start sm:self-auto text-xs font-bold">
                <button type="button" 
                        onclick="switchTabKelas(10)" 
                        id="tab-btn-10" 
                        class="px-4 py-2 rounded-lg transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy {{ $faseAktif == 10 ? 'bg-white text-brand-navy shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                    Kelas 10
                </button>
                <button type="button" 
                        onclick="switchTabKelas(11)" 
                        id="tab-btn-11" 
                        class="px-4 py-2 rounded-lg transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy {{ $faseAktif == 11 ? 'bg-white text-brand-navy shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                    Kelas 11
                </button>
            </div>
        </div>

        <!-- Konten 2 Kolom: Kiri Grafik Ringkasan, Kanan Rincian Bab -->
        <div class="mt-6 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Kolom Kiri: Visualisasi Grafik Lingkaran & Bar Persentase -->
            <div class="lg:col-span-4 bg-slate-50/80 rounded-2xl p-6 border border-slate-100 flex flex-col items-center justify-center text-center">
                
                <!-- Lingkaran Grafik Persentase Progress SVG -->
                <div class="relative w-40 h-40 flex items-center justify-center">
                    <svg class="w-full h-full -rotate-90" viewBox="0 0 120 120">
                        <!-- Background Circle -->
                        <circle cx="60" cy="60" r="50" stroke="#E2E8F0" stroke-width="10" fill="none"/>
                        <!-- Animated Progress Circle -->
                        <circle id="progress-circle-bar" 
                                cx="60" cy="60" r="50" 
                                stroke="#1A324B" 
                                stroke-width="10" 
                                stroke-linecap="round" 
                                stroke-dasharray="314.159" 
                                stroke-dashoffset="{{ 314.159 - (314.159 * $activePercent / 100) }}" 
                                fill="none"
                                class="transition-all duration-700 ease-out"/>
                    </svg>

                    <!-- Angka Persentase di Tengah Lingkaran -->
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span id="progress-percent-text" class="text-3xl font-black text-slate-900 tracking-tight leading-none tabular-nums">
                            {{ $activePercent }}%
                        </span>
                        <span class="text-[11px] font-bold text-slate-600 uppercase tracking-wide mt-1">
                            Selesai
                        </span>
                    </div>
                </div>

                <!-- Keterangan Jumlah Bab Selesai -->
                <div class="mt-4">
                    <h2 id="progress-summary-title" class="text-sm font-extrabold text-slate-900">
                        Kelas {{ $faseAktif }}: {{ $activeCountRead }} dari 6 Bab
                    </h2>
                    <p class="text-xs text-slate-600 mt-0.5">
                        Telah dibaca dan dipelajari secara mandiri.
                    </p>
                </div>

                <!-- Bar Progres Keseluruhan -->
                <div class="w-full mt-5 pt-5 border-t border-slate-200/80">
                    <div class="flex items-center justify-between text-xs mb-1.5 font-bold">
                        <span class="text-slate-700">Total Progres Semua Kelas</span>
                        <span class="text-brand-accent tabular-nums">{{ $totalRead }} / 12 Bab ({{ $totalPercent }}%)</span>
                    </div>
                    <div class="w-full bg-slate-200 h-2 rounded-full overflow-hidden">
                        <div class="bg-brand-navy h-full rounded-full transition-all duration-500" style="width: {{ $totalPercent }}%"></div>
                    </div>
                    <p class="text-[11px] text-slate-600 mt-2 text-left leading-relaxed">
                        Catatan: Bab otomatis tercatat selesai setelah kamu membuka dan membaca halaman materi.
                    </p>
                </div>

            </div>

            <!-- Kolom Kanan: Rincian Daftar 6 Bab dengan Status Checklist -->
            <div class="lg:col-span-8">
                
                <!-- TAB KELAS 10 (FASE E) -->
                <div id="content-tab-10" class="space-y-3 {{ $faseAktif == 10 ? '' : 'hidden' }}">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-xs font-bold uppercase tracking-wide text-slate-600">
                            Daftar Bab Materi Kelas 10
                        </h3>
                        <span class="text-xs font-bold text-brand-navy tabular-nums">
                            {{ $countRead10 }} / 6 Bab Selesai ({{ $percent10 }}%)
                        </span>
                    </div>

                    @foreach($babListKelas10 as $babNum => $judulBab)
                        @php
                            $isRead = isset($readBabKelas10[$babNum]);
                            $progressItem = $readBabKelas10[$babNum] ?? null;
                        @endphp
                        <div class="p-3.5 sm:p-4 rounded-xl border transition duration-150 flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $isRead ? 'bg-emerald-50/40 border-emerald-200 hover:bg-emerald-50/70' : 'bg-white border-slate-200 hover:border-slate-300' }}">
                            <div class="flex items-start sm:items-center gap-3">
                                <!-- Lingkaran Nomor / Centang -->
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 font-bold text-xs {{ $isRead ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-700' }}">
                                    @if($isRead)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @else
                                        <span>{{ $babNum }}</span>
                                    @endif
                                </div>

                                <div>
                                    <h4 class="text-xs sm:text-sm font-bold text-slate-900 leading-snug">
                                        Bab {{ $babNum }}: {{ $judulBab }}
                                    </h4>
                                    <p class="text-[11px] text-slate-600 mt-0.5">
                                        @if($isRead)
                                            <span class="text-emerald-700 font-medium">
                                                Dibaca {{ $progressItem->last_read_at ? $progressItem->last_read_at->diffForHumans() : 'baru saja' }}
                                            </span>
                                        @else
                                            <span class="text-slate-600">Belum dipelajari</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="self-end sm:self-auto shrink-0">
                                @if($isRead)
                                    <a href="{{ route('materi.show', ['kelas' => 10, 'bab' => $babNum]) }}" class="px-3.5 py-1.5 bg-white border border-emerald-300 hover:bg-emerald-50 text-emerald-800 text-xs font-bold rounded-lg transition shadow-2xs flex items-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600">
                                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>Sudah Dibaca</span>
                                    </a>
                                @else
                                    <a href="{{ route('materi.show', ['kelas' => 10, 'bab' => $babNum]) }}" class="px-3.5 py-1.5 bg-brand-navy hover:bg-brand-accent text-white text-xs font-bold rounded-lg transition shadow-xs flex items-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy">
                                        <span>Baca Bab Ini</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- TAB KELAS 11 (FASE F) -->
                <div id="content-tab-11" class="space-y-3 {{ $faseAktif == 11 ? '' : 'hidden' }}">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="text-xs font-bold uppercase tracking-wide text-slate-600">
                            Daftar Bab Materi Kelas 11
                        </h3>
                        <span class="text-xs font-bold text-brand-navy tabular-nums">
                            {{ $countRead11 }} / 6 Bab Selesai ({{ $percent11 }}%)
                        </span>
                    </div>

                    @foreach($babListKelas11 as $babNum => $judulBab)
                        @php
                            $isRead = isset($readBabKelas11[$babNum]);
                            $progressItem = $readBabKelas11[$babNum] ?? null;
                        @endphp
                        <div class="p-3.5 sm:p-4 rounded-xl border transition duration-150 flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $isRead ? 'bg-emerald-50/40 border-emerald-200 hover:bg-emerald-50/70' : 'bg-white border-slate-200 hover:border-slate-300' }}">
                            <div class="flex items-start sm:items-center gap-3">
                                <!-- Lingkaran Nomor / Centang -->
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 font-bold text-xs {{ $isRead ? 'bg-emerald-700 text-white' : 'bg-slate-100 text-slate-700' }}">
                                    @if($isRead)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @else
                                        <span>{{ $babNum }}</span>
                                    @endif
                                </div>

                                <div>
                                    <h4 class="text-xs sm:text-sm font-bold text-slate-900 leading-snug">
                                        Bab {{ $babNum }}: {{ $judulBab }}
                                    </h4>
                                    <p class="text-[11px] text-slate-600 mt-0.5">
                                        @if($isRead)
                                            <span class="text-emerald-700 font-medium">
                                                Dibaca {{ $progressItem->last_read_at ? $progressItem->last_read_at->diffForHumans() : 'baru saja' }}
                                            </span>
                                        @else
                                            <span class="text-slate-600">Belum dipelajari</span>
                                        @endif
                                    </p>
                                </div>
                            </div>

                            <div class="self-end sm:self-auto shrink-0">
                                @if($isRead)
                                    <a href="{{ route('materi.show', ['kelas' => 11, 'bab' => $babNum]) }}" class="px-3.5 py-1.5 bg-white border border-emerald-300 hover:bg-emerald-50 text-emerald-800 text-xs font-bold rounded-lg transition shadow-2xs flex items-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-600">
                                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>Sudah Dibaca</span>
                                    </a>
                                @else
                                    <a href="{{ route('materi.show', ['kelas' => 11, 'bab' => $babNum]) }}" class="px-3.5 py-1.5 bg-brand-navy hover:bg-brand-accent text-white text-xs font-bold rounded-lg transition shadow-xs flex items-center gap-1.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy">
                                        <span>Baca Bab Ini</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>

        </div>

    </div>

    <!-- KARTU MENU CEPAT BELAJAR & UJIAN CBT (RHYTHM 2: FOKUS EVALUASI + 3 AKSES UTAMA) -->
    <div class="space-y-5">
        <!-- Fokus Utama: Pemantapan Materi (UTS & UAS) -->
        <a href="{{ route('ujian.index') }}" class="bg-brand-navy hover:bg-brand-dark text-white p-6 rounded-2xl border border-brand-navy transition group flex flex-col sm:flex-row sm:items-center justify-between gap-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent focus-visible:ring-offset-2">
            <div>
                <span class="text-xs font-bold text-slate-300">Evaluasi Sumatif CBT</span>
                <h2 class="font-extrabold text-lg text-white mt-0.5">Pemantapan Materi (UTS & UAS)</h2>
                <p class="text-xs sm:text-sm text-slate-200 mt-1 max-w-2xl">
                    Kerjakan ujian online langsung di portal dengan batas waktu resmi dan rekap skor otomatis.
                </p>
            </div>
            <span class="px-5 py-2.5 bg-brand-accent group-hover:bg-rose-700 text-white text-xs font-bold rounded-lg transition shrink-0 self-start sm:self-center">
                Masuk Pemantapan
            </span>
        </a>

        <!-- Akses Sekunder: Materi & Portofolio (Palet Seragam Navy/Slate, Tanpa Pastel Box Acak) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <a href="{{ route('materi.kelas10') }}" class="bg-white p-5 rounded-2xl border border-slate-200 hover:border-brand-navy transition group flex flex-col justify-between focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy">
                <div>
                    <span class="text-xs font-bold text-brand-navy">Kelas 10 · 6 Bab</span>
                    <h3 class="font-bold text-base text-slate-900 mt-1 group-hover:text-brand-navy transition">Materi Kelas 10</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">Materi Bahasa Indonesia Semester 1 & 2 sesuai Kurikulum Merdeka.</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-xs font-bold text-brand-navy">
                    Buka Materi Kelas 10
                </div>
            </a>

            <a href="{{ route('materi.kelas11') }}" class="bg-white p-5 rounded-2xl border border-slate-200 hover:border-brand-accent transition group flex flex-col justify-between focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy">
                <div>
                    <span class="text-xs font-bold text-brand-accent">Kelas 11 · 6 Bab</span>
                    <h3 class="font-bold text-base text-slate-900 mt-1 group-hover:text-brand-accent transition">Materi Kelas 11</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">Materi tingkat lanjut Semester 1 & 2 dilengkapi latihan pemahaman.</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-xs font-bold text-brand-accent">
                    Buka Materi Kelas 11
                </div>
            </a>

            <a href="{{ route('profil') }}" class="bg-white p-5 rounded-2xl border border-slate-200 hover:border-slate-900 transition group flex flex-col justify-between focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy">
                <div>
                    <span class="text-xs font-bold text-slate-700">Arsip Karya Siswa</span>
                    <h3 class="font-bold text-base text-slate-900 mt-1">Portofolio & Profil</h3>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">Kelola biodata siswa, unggah esai, dan pantau penilaian portofolio.</p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-100 text-xs font-bold text-slate-800">
                    Kelola Portofolio
                </div>
            </a>
        </div>
    </div>

</div>

<!-- SCRIPT SLIDE CAROUSEL -->
<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.slide-dot');
    let autoSlideInterval;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            if (i === index) {
                slide.classList.remove('opacity-0', 'pointer-events-none');
                slide.classList.add('opacity-100');
            } else {
                slide.classList.remove('opacity-100');
                slide.classList.add('opacity-0', 'pointer-events-none');
            }
        });

        dots.forEach((dot, i) => {
            if (i === index) {
                dot.classList.remove('bg-white/50');
                dot.classList.add('bg-white', 'w-7');
            } else {
                dot.classList.remove('bg-white', 'w-7');
                dot.classList.add('bg-white/50');
            }
        });

        currentSlide = index;
    }

    function nextSlide() {
        let next = (currentSlide + 1) % slides.length;
        showSlide(next);
        resetAutoSlide();
    }

    function prevSlide() {
        let prev = (currentSlide - 1 + slides.length) % slides.length;
        showSlide(prev);
        resetAutoSlide();
    }

    function setSlide(index) {
        showSlide(index);
        resetAutoSlide();
    }

    function startAutoSlide() {
        autoSlideInterval = setInterval(() => {
            let next = (currentSlide + 1) % slides.length;
            showSlide(next);
        }, 4000); // Ganti otomatis tiap 4 detik
    }

    function resetAutoSlide() {
        clearInterval(autoSlideInterval);
        startAutoSlide();
    }

    // FUNGSI SWITCH TAB PROGRES KELAS 10 & 11
    function switchTabKelas(kelas) {
        const tab10 = document.getElementById('content-tab-10');
        const tab11 = document.getElementById('content-tab-11');
        const btn10 = document.getElementById('tab-btn-10');
        const btn11 = document.getElementById('tab-btn-11');
        const circleBar = document.getElementById('progress-circle-bar');
        const percentText = document.getElementById('progress-percent-text');
        const summaryTitle = document.getElementById('progress-summary-title');

        const percent10 = {{ $percent10 }};
        const read10 = {{ $countRead10 }};
        const percent11 = {{ $percent11 }};
        const read11 = {{ $countRead11 }};

        const circumference = 314.159;

        if (kelas === 10) {
            tab10.classList.remove('hidden');
            tab11.classList.add('hidden');
            btn10.className = "px-4 py-2 rounded-lg transition bg-white text-brand-navy shadow-xs";
            btn11.className = "px-4 py-2 rounded-lg transition text-slate-500 hover:text-slate-800";
            
            percentText.innerText = percent10 + '%';
            summaryTitle.innerText = 'Kelas 10: ' + read10 + ' dari 6 Bab';
            const offset = circumference - (circumference * percent10 / 100);
            circleBar.style.strokeDashoffset = offset;
        } else {
            tab11.classList.remove('hidden');
            tab10.classList.add('hidden');
            btn11.className = "px-4 py-2 rounded-lg transition bg-white text-brand-navy shadow-xs";
            btn10.className = "px-4 py-2 rounded-lg transition text-slate-500 hover:text-slate-800";
            
            percentText.innerText = percent11 + '%';
            summaryTitle.innerText = 'Kelas 11: ' + read11 + ' dari 6 Bab';
            const offset = circumference - (circumference * percent11 / 100);
            circleBar.style.strokeDashoffset = offset;
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        showSlide(0);
        startAutoSlide();
    });
</script>
@endsection
