<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $exam->judul }} - CBT BahasaKita</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            navy: '#1A324B',
                            dark: '#102235',
                            accent: '#E63946',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-100 font-sans text-slate-800 antialiased min-h-screen flex flex-col select-none">

    <!-- TOP BAR CBT: KONTROL WAKTU & IDENTITAS UJIAN -->
    <header class="bg-[#1A324B] text-white h-20 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-30 shadow-md">
        
        <!-- Identitas Kiri -->
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-white/10 backdrop-blur rounded-xl flex items-center justify-center font-extrabold text-xl text-white border border-white/20">
                B
            </div>
            <div>
                <h1 class="font-bold text-sm sm:text-base leading-tight">{{ $exam->judul }}</h1>
                <p class="text-[11px] text-slate-300">
                    Siswa: <strong>{{ Auth::user()->name }}</strong> (NIS: {{ Auth::user()->nis ?? '-' }})
                </p>
            </div>
        </div>

        <!-- Sisa Waktu & Tombol Selesai Kanan -->
        <div class="flex items-center gap-4">
            
            <!-- Timer Countdown Box -->
            <div class="bg-slate-900/90 px-4 py-2 rounded-xl border border-slate-700 flex items-center gap-2.5">
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="text-right">
                    <span class="text-[11px] text-slate-300 block font-semibold">Sisa Waktu</span>
                    <span id="timerDisplay" class="font-mono text-base sm:text-lg font-extrabold text-white tabular-nums">--:--</span>
                </div>
            </div>

            <button type="button" 
                    onclick="openSubmitModal()" 
                    class="hidden sm:flex items-center gap-2 px-4 py-2.5 bg-brand-accent hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-md transition">
                <span>Kumpulkan Jawaban</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </button>
        </div>
    </header>

    <!-- FORM UTAMA CBT -->
    <form id="formExamCbt" action="{{ route('ujian.submit', $exam->id) }}" method="POST" class="flex-1 max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-8">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <!-- ==================== AREA KIRI: LEMBAR SOAL AKTIF (8 KOLOM) ==================== -->
            <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 sm:p-8 flex flex-col justify-between min-h-[500px]">
                
                @foreach($questions as $index => $q)
                    <div id="soal-box-{{ $index + 1 }}" class="soal-container {{ $index === 0 ? '' : 'hidden' }}">
                        
                        <!-- Header Nomor Soal -->
                        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
                            <span class="px-3 py-1 bg-slate-100 text-slate-800 text-xs font-extrabold rounded-lg">
                                SOAL NOMOR {{ $index + 1 }} DARI {{ count($questions) }}
                            </span>
                            <span class="text-xs text-slate-400 font-semibold">
                                Bobot Nilai: {{ $q->bobot }} Poin
                            </span>
                        </div>

                        <!-- Teks Pertanyaan -->
                        <div class="text-sm sm:text-base font-semibold text-slate-900 leading-relaxed mb-6">
                            {!! nl2br(e($q->pertanyaan)) !!}
                        </div>

                        <!-- Pilihan Jawaban A, B, C, D -->
                        <div class="space-y-3">
                            @foreach(['A' => $q->pilihan_a, 'B' => $q->pilihan_b, 'C' => $q->pilihan_c, 'D' => $q->pilihan_d] as $opsi => $teksOpsi)
                                @php
                                    $isChosen = isset($savedAnswers[$q->id]) && $savedAnswers[$q->id] === $opsi;
                                @endphp
                                <label class="flex items-start gap-3.5 p-3.5 sm:p-4 rounded-xl border border-slate-200 hover:border-slate-400 hover:bg-slate-50/70 transition cursor-pointer group">
                                    <input type="radio" 
                                           name="answers[{{ $q->id }}]" 
                                           value="{{ $opsi }}" 
                                           {{ $isChosen ? 'checked' : '' }}
                                           onchange="handleAnswerSelect({{ $index + 1 }})"
                                           class="mt-1 w-4 h-4 text-brand-navy border-slate-300 focus:ring-brand-navy">
                                    
                                    <div class="flex items-start gap-2.5 text-xs sm:text-sm text-slate-700 group-hover:text-slate-900 leading-snug">
                                        <span class="w-6 h-6 rounded-md bg-slate-100 text-slate-700 font-bold flex items-center justify-center shrink-0 text-xs group-hover:bg-brand-navy group-hover:text-white transition">
                                            {{ $opsi }}
                                        </span>
                                        <span class="pt-0.5">{{ $teksOpsi }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                    </div>
                @endforeach

                <!-- Tombol Navigasi Bawah -->
                <div class="pt-8 mt-8 border-t border-slate-100 flex items-center justify-between gap-3">
                    <button type="button" 
                            id="btnPrev" 
                            onclick="changeQuestion(currentQuestion - 1)" 
                            class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition flex items-center gap-2">
                        <span>&larr;</span>
                        <span>Sebelumnya</span>
                    </button>

                    <div class="flex items-center gap-2">
                        <button type="button" 
                                id="btnNext" 
                                onclick="changeQuestion(currentQuestion + 1)" 
                                class="px-5 py-2.5 bg-[#1A324B] hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition flex items-center gap-2 shadow-xs">
                            <span>Berikutnya</span>
                            <span>&rarr;</span>
                        </button>

                        <button type="button" 
                                id="btnSubmitInline" 
                                onclick="openSubmitModal()" 
                                class="hidden px-5 py-2.5 bg-brand-accent hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition shadow-md flex items-center gap-2">
                            <span>Selesai & Kumpulkan</span>
                            <span>&check;</span>
                        </button>
                    </div>
                </div>

            </div>

            <!-- ==================== AREA KANAN: PALET NOMOR SOAL (4 KOLOM) ==================== -->
            <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6">
                
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                    <h3 class="font-bold text-sm text-slate-900">Palet Nomor Soal</h3>
                    <span id="answeredCount" class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">
                        0 / {{ count($questions) }} Terjawab
                    </span>
                </div>

                <p class="text-[11px] text-slate-400 mb-4">
                    Klik nomor untuk berpindah langsung ke soal yang diinginkan.
                </p>

                <!-- Grid Kotak Nomor Soal -->
                <div class="grid grid-cols-5 gap-2.5">
                    @foreach($questions as $index => $q)
                        @php
                            $isAnswered = isset($savedAnswers[$q->id]);
                        @endphp
                        <button type="button" 
                                id="palet-btn-{{ $index + 1 }}" 
                                onclick="changeQuestion({{ $index + 1 }})" 
                                class="h-10 rounded-xl font-bold text-xs flex items-center justify-center transition border {{ $isAnswered ? 'bg-[#1A324B] text-white border-[#1A324B]' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100' }} {{ $index === 0 ? 'ring-2 ring-brand-accent ring-offset-1' : '' }}">
                            {{ $index + 1 }}
                        </button>
                    @endforeach
                </div>

                <!-- Petunjuk Warna -->
                <div class="mt-6 pt-5 border-t border-slate-100 space-y-2 text-[11px] text-slate-500">
                    <div class="flex items-center gap-2.5">
                        <span class="w-4 h-4 rounded-md bg-[#1A324B] shrink-0"></span>
                        <span>Sudah dijawab</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-4 h-4 rounded-md bg-slate-50 border border-slate-200 shrink-0"></span>
                        <span>Belum dijawab</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="w-4 h-4 rounded-md ring-2 ring-brand-accent shrink-0"></span>
                        <span>Soal yang sedang dibuka</span>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100">
                    <button type="button" 
                            onclick="openSubmitModal()" 
                            class="w-full py-3 bg-brand-accent hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-md transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Selesaikan Ujian Sekarang</span>
                    </button>
                </div>

            </div>

        </div>

    </form>

    <!-- MODAL KONFIRMASI PENGUMPULAN JAWABAN -->
    <div id="modalConfirmSubmit" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl p-6 text-center border border-slate-100">
            <div class="w-14 h-14 bg-amber-50 text-amber-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>

            <h3 class="text-base font-bold text-slate-900">Selesaikan Ujian?</h3>
            <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                Pastikan Anda telah memeriksa seluruh jawaban. Setelah dikumpulkan, jawaban akan dinilai secara otomatis dan tidak dapat diubah kembali.
            </p>

            <div class="mt-6 grid grid-cols-2 gap-3">
                <button type="button" 
                        onclick="closeSubmitModal()" 
                        class="py-2.5 px-4 border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold rounded-xl transition">
                    Periksa Lagi
                </button>
                <button type="button" 
                        onclick="document.getElementById('formExamCbt').submit()" 
                        class="py-2.5 px-4 bg-brand-accent hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    Ya, Kumpulkan
                </button>
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT TIMER COUNTDOWN & NAVIGASI SOAL CBT -->
    <script>
        let currentQuestion = 1;
        const totalQuestions = {{ count($questions) }};
        let timeLeft = {{ $sisaDetik }};

        // 1. Timer Countdown
        function updateTimer() {
            if (timeLeft <= 0) {
                document.getElementById('timerDisplay').innerText = "00:00";
                alert("Waktu ujian telah berakhir! Sistem akan otomatis mengumpulkan jawaban Anda.");
                document.getElementById('formExamCbt').submit();
                return;
            }

            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            const formatted = String(minutes).padStart(2, '0') + ":" + String(seconds).padStart(2, '0');
            
            const timerElem = document.getElementById('timerDisplay');
            timerElem.innerText = formatted;

            if (timeLeft < 300) { // Kurang dari 5 menit
                timerElem.classList.add('text-rose-400');
            }

            timeLeft--;
        }

        setInterval(updateTimer, 1000);
        updateTimer();

        // 2. Navigasi Soal
        function changeQuestion(target) {
            if (target < 1 || target > totalQuestions) return;

            // Sembunyikan soal lama
            document.getElementById('soal-box-' + currentQuestion).classList.add('hidden');
            document.getElementById('palet-btn-' + currentQuestion).classList.remove('ring-2', 'ring-brand-accent', 'ring-offset-1');

            // Tampilkan soal baru
            currentQuestion = target;
            document.getElementById('soal-box-' + currentQuestion).classList.remove('hidden');
            document.getElementById('palet-btn-' + currentQuestion).classList.add('ring-2', 'ring-brand-accent', 'ring-offset-1');

            // Atur tombol prev & next
            document.getElementById('btnPrev').disabled = (currentQuestion === 1);
            document.getElementById('btnPrev').style.opacity = (currentQuestion === 1) ? '0.5' : '1';

            if (currentQuestion === totalQuestions) {
                document.getElementById('btnNext').classList.add('hidden');
                document.getElementById('btnSubmitInline').classList.remove('hidden');
            } else {
                document.getElementById('btnNext').classList.remove('hidden');
                document.getElementById('btnSubmitInline').classList.add('hidden');
            }
        }

        // 3. Update Warna Palet saat Jawaban Dipilih
        function handleAnswerSelect(soalNumber) {
            const btn = document.getElementById('palet-btn-' + soalNumber);
            btn.classList.remove('bg-slate-50', 'text-slate-700', 'border-slate-200');
            btn.classList.add('bg-[#1A324B]', 'text-white', 'border-[#1A324B]');
            updateAnsweredCount();
        }

        function updateAnsweredCount() {
            const checkedRadios = document.querySelectorAll('input[type="radio"]:checked');
            document.getElementById('answeredCount').innerText = checkedRadios.length + " / " + totalQuestions + " Terjawab";
        }

        updateAnsweredCount();
        changeQuestion(1);

        // 4. Modal
        function openSubmitModal() {
            document.getElementById('modalConfirmSubmit').classList.remove('hidden');
        }
        function closeSubmitModal() {
            document.getElementById('modalConfirmSubmit').classList.add('hidden');
        }
    </script>

</body>
</html>
