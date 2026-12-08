@extends('layout.auth')

@section('title', 'Buat Akun Baru - BahasaKita')

@section('content')
<div class="min-h-screen flex flex-col md:flex-row">

    <!-- Kolom Kiri: Visual & Branding Register (Foto Sawah Asli Terasering) -->
    <div class="relative hidden md:flex md:w-7/12 bg-cover bg-center flex-col justify-between p-12 text-white overflow-hidden" 
         style="background-image: url('{{ asset('images/sawah-bg.jpg') }}');">
        
        <!-- Overlay gelap biru navy pekat sesuai gaya Figma -->
        <div class="absolute inset-0 bg-slate-950/65 mix-blend-multiply pointer-events-none"></div>
        <div class="absolute inset-0 bg-[#0F2238]/70 pointer-events-none"></div>

        <!-- Logo BahasaKita -->
        <div class="relative z-10 flex items-center gap-3">
            <div class="w-10 h-10 bg-brand-accent rounded-lg flex items-center justify-center font-bold text-xl text-white">
                B
            </div>
            <div>
                <span class="font-bold text-lg tracking-tight leading-none text-white block">BahasaKita</span>
                <span class="text-xs text-slate-200 font-medium block mt-0.5">Bahasa, Sastra, & Karya</span>
            </div>
        </div>

        <!-- Headline & Tagline Register -->
        <div class="relative z-10 max-w-lg mb-12">
            <h1 class="text-3xl lg:text-4xl font-extrabold leading-tight tracking-tight mb-4">
                Mulai Perjalanan Literasi & Sastra Indonesia
            </h1>
            <p class="text-slate-200 text-sm lg:text-base leading-relaxed">
                Daftar sekarang untuk mengakses materi Bahasa Indonesia, portofolio karya, dan evaluasi belajar.
            </p>
        </div>

        <!-- Footer Kiri -->
        <div class="relative z-10 flex items-center gap-4 text-xs text-slate-200 font-medium">
            <span>© 2026 BahasaKita</span>
            <span>•</span>
            <span>Pendidikan Bahasa Indonesia</span>
        </div>
    </div>

    <!-- Kolom Kanan: Form Buat Akun Baru -->
    <div class="flex-1 flex flex-col justify-center px-8 sm:px-14 lg:px-20 py-12 bg-white">
        <div class="max-w-md w-full mx-auto">
            
            <!-- Header Form -->
            <div class="mb-8">
                <h2 class="text-2xl lg:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Buat Akun Baru
                </h2>
                <p class="text-sm text-slate-500 mt-2">
                    Lengkapi data diri kamu untuk bergabung di BahasaKita.
                </p>
            </div>

            <!-- Pesan Error / Validasi -->
            @if (isset($errors) && $errors->any())
                <div class="mb-5 p-3 rounded-lg bg-red-50 border border-red-200 text-xs text-red-600">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Formulir Register Simpel (Nama, Email, Password) -->
            <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Input Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Nama Lengkap
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}" 
                           placeholder="Contoh: Irham Waradhana"
                           required
                           class="w-full px-4 py-2.5 text-sm rounded-lg border border-slate-200 bg-slate-50/50 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-navy focus:border-transparent transition">
                </div>

                <!-- Input NIS & Rayon (2 Kolom) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="nis" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            NIS Siswa
                        </label>
                        <input type="text" 
                               id="nis" 
                               name="nis" 
                               value="{{ old('nis') }}" 
                               placeholder="Contoh: 12209123"
                               required
                               class="w-full px-4 py-2.5 text-sm rounded-lg border border-slate-200 bg-slate-50/50 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-navy focus:border-transparent transition">
                    </div>

                    <div>
                        <label for="rayon" class="block text-xs font-semibold text-slate-700 mb-1.5">
                            Rayon
                        </label>
                        <select id="rayon" 
                                name="rayon" 
                                required
                                onchange="updatePembimbingSiswa(this.value)"
                                class="w-full px-4 py-2.5 text-sm rounded-lg border border-slate-200 bg-slate-50/50 text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-navy focus:border-transparent transition">
                            <option value="" disabled {{ old('rayon') ? '' : 'selected' }}>Pilih Rayon</option>
                            @foreach($rayonList as $rayonName => $psName)
                                <option value="{{ $rayonName }}" data-ps="{{ $psName }}" {{ old('rayon') == $rayonName ? 'selected' : '' }}>
                                    {{ $rayonName }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Info Otomatis Pembimbing Siswa (PS) -->
                <div id="ps-box" class="p-2.5 rounded-lg bg-blue-50/80 border border-blue-200/60 flex items-center gap-2 text-xs text-blue-900 transition-all duration-200">
                    <svg class="w-4 h-4 text-brand-navy flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <span>Pembimbing Siswa (PS): <strong id="ps-text" class="font-bold text-brand-navy">{{ old('rayon') ? ($rayonList[old('rayon')] ?? 'pa jm') : 'Pilih rayon di atas' }}</strong></span>
                </div>

                <!-- Input Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Alamat Email
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           placeholder="nama@email.com"
                           required
                           class="w-full px-4 py-2.5 text-sm rounded-lg border border-slate-200 bg-slate-50/50 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-navy focus:border-transparent transition">
                </div>

                <!-- Input Password -->
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-2">
                        Password
                    </label>
                    <div class="relative">
                        <input type="password" 
                               id="password" 
                               name="password" 
                               placeholder="Minimal 8 karakter" 
                               required
                               minlength="8"
                               class="w-full px-4 py-3 text-sm rounded-lg border border-slate-200 bg-slate-50/50 text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-navy focus:border-transparent transition pr-10">
                        
                        <!-- Tombol Lihat Password -->
                        <button type="button" onclick="togglePasswordVisibility('password')" aria-label="Tampilkan atau sembunyikan password" class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-500 hover:text-slate-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-navy rounded-r-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Catatan: Konfirmasi Password & Syarat Ketentuan sudah dihapus sesuai permintaan -->

                <!-- Tombol Submit -->
                <button type="submit" 
                        class="w-full mt-2 py-3.5 px-4 bg-brand-navy hover:bg-brand-dark text-white text-sm font-semibold rounded-lg shadow-md transition duration-150">
                    Daftar Sekarang
                </button>
            </form>

            <!-- Link Masuk -->
            <p class="text-center text-xs text-slate-500 mt-6">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-brand-accent font-semibold hover:underline">
                    Masuk di sini
                </a>
            </p>

        </div>
    </div>
</div>

<script>
    function togglePasswordVisibility(id) {
        const input = document.getElementById(id);
        input.type = input.type === 'password' ? 'text' : 'password';
    }

    function updatePembimbingSiswa(val) {
        const select = document.getElementById('rayon');
        const selectedOption = select.options[select.selectedIndex];
        const ps = selectedOption.getAttribute('data-ps');
        const psText = document.getElementById('ps-text');
        if (ps) {
            psText.innerText = ps;
        } else {
            psText.innerText = 'Pilih rayon di atas';
        }
    }
</script>
@endsection
