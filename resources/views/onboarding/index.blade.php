@extends('layout.auth')

@section('title', 'Pilih Kelas & Semester - BahasaKita')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-slate-50 to-white flex flex-col items-center justify-center px-4 py-12">
    
    <!-- Logo BahasaKita -->
    <div class="flex items-center gap-3 mb-8">
        <div class="w-11 h-11 bg-brand-navy rounded-xl flex items-center justify-center font-bold text-xl text-white shadow-lg">
            B
        </div>
        <div>
            <span class="font-bold text-lg tracking-tight leading-none text-brand-navy block">BahasaKita</span>
            <span class="text-[11px] text-slate-600 font-medium block mt-0.5">Portal Belajar</span>
        </div>
    </div>

    <!-- Card Utama (Presisi sesuai Figma) -->
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 w-full max-w-2xl p-8 sm:p-12">
        
        <!-- Header Judul -->
        <div class="text-center mb-8">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Pilih Kelas & Semester Kamu
            </h1>
            <p class="text-sm text-slate-600 mt-2">
                Sesuaikan modul belajar BahasaKita dengan kurikulum kelas kamu saat ini.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 p-3 rounded-lg bg-red-50 border border-red-200 text-xs text-red-600">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('onboarding.store') }}" method="POST">
            @csrf

            <!-- 1. PILIH TINGKAT KELAS -->
            <div class="mb-7">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">
                    Pilih Tingkat Kelas
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Kartu Kelas 10 -->
                    <label class="relative cursor-pointer block">
                        <input type="radio" name="fase_kelas" value="10" class="peer sr-only" {{ old('fase_kelas') == '10' ? 'checked' : '' }} required onchange="filterRombel('10')">
                        <div class="border-2 border-slate-200 rounded-xl p-5 transition-all peer-checked:border-brand-accent peer-checked:bg-red-50/25 hover:border-slate-300">
                            <div class="flex items-start gap-3">
                                <div class="w-5 h-5 mt-0.5 rounded-full border-2 border-slate-300 flex items-center justify-center shrink-0">
                                    <div class="w-2.5 h-2.5 rounded-full bg-brand-accent hidden peer-checked:block"></div>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base">Kelas 10</h3>
                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Dasar-dasar teks LHO, hikayat, anekdot & cerpen.</p>
                                </div>
                            </div>
                        </div>
                    </label>

                    <!-- Kartu Kelas 11 (Default Terpilih sesuai Figma) -->
                    <label class="relative cursor-pointer block">
                        <input type="radio" name="fase_kelas" value="11" class="peer sr-only" {{ old('fase_kelas', '11') == '11' ? 'checked' : '' }} onchange="filterRombel('11')">
                        <div class="border-2 border-slate-200 rounded-xl p-5 transition-all peer-checked:border-brand-accent peer-checked:bg-red-50/25 hover:border-slate-300">
                            <div class="flex items-start gap-3">
                                <div class="w-5 h-5 mt-0.5 rounded-full border-2 border-slate-300 flex items-center justify-center shrink-0">
                                    <div class="w-2.5 h-2.5 rounded-full bg-brand-accent hidden peer-checked:block"></div>
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-base">Kelas 11</h3>
                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">Pengembangan negosiasi, biografi, & apresiasi puisi.</p>
                                </div>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- 2. PILIH ROMBEL (DINAMIS SESUAI KELAS YANG DIPILIH) -->
            <div class="mb-7">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">
                    Pilih Rombel
                </label>
                <div class="flex flex-wrap gap-2.5" id="rombelContainer">
                    @foreach($rombels as $rombel)
                        <label class="cursor-pointer rombel-item" data-tingkat="{{ $rombel->tingkat_kelas }}">
                            <input type="radio" name="rombel_id" value="{{ $rombel->id }}" class="peer sr-only rombel-radio" {{ old('rombel_id') == $rombel->id ? 'checked' : '' }} required>
                            <div class="px-5 py-2.5 rounded-full border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600 transition-all peer-checked:bg-brand-navy peer-checked:text-white peer-checked:border-brand-navy hover:border-slate-300">
                                {{ $rombel->nama_rombel }}
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- 3. PILIH SEMESTER -->
            <div class="mb-8">
                <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">
                    Pilih Semester
                </label>
                <div class="flex flex-wrap gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="semester_aktif" value="1" class="peer sr-only" {{ old('semester_aktif', '1') == '1' ? 'checked' : '' }} required>
                        <div class="px-5 py-2.5 rounded-full border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600 transition-all peer-checked:bg-brand-navy peer-checked:text-white peer-checked:border-brand-navy hover:border-slate-300">
                            Semester 1 (Ganjil)
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="semester_aktif" value="2" class="peer sr-only" {{ old('semester_aktif') == '2' ? 'checked' : '' }}>
                        <div class="px-5 py-2.5 rounded-full border border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600 transition-all peer-checked:bg-brand-navy peer-checked:text-white peer-checked:border-brand-navy hover:border-slate-300">
                            Semester 2 (Genap)
                        </div>
                    </label>
                </div>
            </div>

            <!-- Footer Card & Tombol Submit -->
            <div class="flex items-center justify-between pt-5 border-t border-slate-100">
                <p class="text-xs text-slate-600">
                    Dapat diubah kapan saja di pengaturan profil.
                </p>
                <button type="submit" 
                        class="px-7 py-3 bg-brand-navy hover:bg-brand-dark text-white text-xs font-semibold rounded-lg shadow-md transition duration-150 flex items-center gap-2">
                    Mulai Belajar
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- SCRIPT FILTER DINAMIS ROMBEL SESUAI KELAS -->
<script>
    function filterRombel(tingkat) {
        const items = document.querySelectorAll('.rombel-item');
        
        items.forEach(item => {
            const radio = item.querySelector('.rombel-radio');
            if (item.getAttribute('data-tingkat') === tingkat) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
                if (radio.checked) {
                    radio.checked = false;
                }
            }
        });

        // Pilih otomatis rombel pertama yang tampil jika belum ada yang terpilih
        const visibleRadios = document.querySelectorAll(`.rombel-item[data-tingkat="${tingkat}"] .rombel-radio`);
        const anyChecked = Array.from(visibleRadios).some(r => r.checked);
        if (!anyChecked && visibleRadios.length > 0) {
            visibleRadios[0].checked = true;
        }
    }

    // Jalankan saat halaman pertama kali dibuka
    document.addEventListener('DOMContentLoaded', function () {
        const selectedKelas = document.querySelector('input[name="fase_kelas"]:checked');
        if (selectedKelas) {
            filterRombel(selectedKelas.value);
        } else {
            filterRombel('11');
        }
    });
</script>
@endsection
