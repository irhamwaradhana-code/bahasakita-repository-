@extends('layout.app')

@section('title', 'Profil Pengguna - BahasaKita')

@section('content')
<div class="space-y-8">

    <!-- Header Atas: Judul Halaman -->
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Profil Pengguna
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Kelola data akun, informasi belajar, dan seluruh portofolio yang telah kamu unggah.
        </p>
    </div>

    <!-- Alert Notifikasi Flash -->
    @if(session('success'))
        <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-emerald-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-800 shadow-sm">
            <div class="font-bold mb-1 flex items-center gap-2">
                <svg class="w-5 h-5 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Terjadi kendala pada isian:</span>
            </div>
            <ul class="list-disc list-inside text-xs space-y-0.5 ml-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Layout 2 Kolom: Profil Kiri & Portofolio Kanan -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Kolom Kiri: Profil Siswa -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-7">
            
            <!-- Foto Profil & Inisial -->
            <div class="flex items-center gap-4">
                <div class="relative group">
                    @if($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" 
                             alt="{{ $user->name }}" 
                             onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                             class="w-16 h-16 sm:w-20 sm:h-20 rounded-full object-cover border-2 border-slate-100 shadow-sm">
                        <div class="hidden w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-brand-navy text-white text-xl sm:text-2xl font-bold items-center justify-center border-2 border-slate-100 shadow-sm">
                            {{ $user->initials }}
                        </div>
                    @else
                        <!-- Inisial 2 Huruf Nama Sesuai Permintaan User -->
                        <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-brand-navy text-white text-xl sm:text-2xl font-bold flex items-center justify-center border-2 border-slate-100 shadow-sm">
                            {{ $user->initials }}
                        </div>
                    @endif

                    <!-- Tombol Ubah Foto -->
                    <button type="button" 
                            onclick="openModal('modalUbahFoto')" 
                            title="Ubah Foto Profil"
                            aria-label="Ubah Foto Profil"
                            class="absolute -bottom-1 -right-1 p-1.5 bg-brand-navy hover:bg-brand-accent text-white rounded-full shadow transition duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-accent">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </button>
                </div>

                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900 leading-tight">
                        {{ strtolower($user->name) }}
                    </h2>
                    <span class="inline-block mt-1 px-2.5 py-0.5 bg-rose-50 text-rose-700 text-[11px] font-bold rounded-full">
                        Siswa Aktif
                    </span>
                    <p class="text-xs text-slate-500 mt-1 truncate max-w-[190px]">
                        {{ strtolower($user->email) }}
                    </p>
                </div>
            </div>

            <!-- Informasi Detail Akun (Key-Value) -->
            <div class="mt-6 pt-5 border-t border-slate-100 space-y-3.5 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-slate-600 font-medium">NIS</span>
                    <span class="font-bold text-slate-800">{{ $user->nis ?? '-' }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-slate-600 font-medium">Sekolah</span>
                    <span class="font-bold text-slate-800">{{ $user->sekolah ?? 'SMK Wikrama bogor' }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-slate-600 font-medium">Kelas</span>
                    <span class="font-bold text-slate-800">
                        {{ $user->fase_kelas ? 'Kelas ' . $user->fase_kelas : 'Kelas 11' }} {{ $user->rombel ? strtolower($user->rombel->nama_rombel) : 'pplg' }}
                    </span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-slate-600 font-medium">Rayon</span>
                    <span class="font-bold text-slate-800">{{ $user->rayon ?? 'Ciawi 1' }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-slate-600 font-medium">Wali Pengajar</span>
                    <span class="font-bold text-slate-800">{{ $user->pembimbing_siswa ?? 'pa jm' }}</span>
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-slate-600 font-medium">Bergabung</span>
                    <span class="font-bold text-slate-800">
                        {{ $user->created_at ? $user->created_at->translatedFormat('F Y') : 'September 2025' }}
                    </span>
                </div>
            </div>

            <!-- Tiga Kotak Statistik -->
            <div class="mt-6 pt-5 border-t border-slate-100 grid grid-cols-3 gap-2 text-center">
                <div class="p-2.5 rounded-xl bg-slate-50/70 border border-slate-100">
                    <p class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-none">
                        {{ $totalPortfolio }}
                    </p>
                    <p class="text-[10px] text-slate-500 font-semibold mt-1">
                        Portofolio
                    </p>
                </div>

                <div class="p-2.5 rounded-xl bg-slate-50/70 border border-slate-100">
                    <p class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-none">
                        {{ $totalVerified }}
                    </p>
                    <p class="text-[10px] text-slate-400 font-semibold mt-1">
                        Terverifikasi
                    </p>
                </div>

                <div class="p-2.5 rounded-xl bg-slate-50/70 border border-slate-100">
                    <p class="text-xl sm:text-2xl font-extrabold text-slate-900 leading-none">
                        {{ $averageNilai }}
                    </p>
                    <p class="text-[10px] text-slate-400 font-semibold mt-1">
                        Rata-rata Nilai
                    </p>
                </div>
            </div>

            <!-- Tombol Kelola Foto Profil -->
            <div class="mt-6">
                <button type="button" 
                        onclick="openModal('modalUbahFoto')"
                        class="w-full py-2.5 px-3 border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold rounded-lg transition flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Ganti / Hapus Foto Profil</span>
                </button>
            </div>
        </div>

        <!-- Kolom Kanan: Portofolio Siswa -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-7">
            
            <!-- Header Portofolio Saya -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-100 gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">
                        Portofolio Saya
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Tambah, edit, atau hapus karya yang sudah kamu unggah ke dalam profil ini.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <span class="text-xs text-slate-400 font-medium">
                        {{ $totalPortfolio }} karya tersimpan
                    </span>
                    <button type="button" 
                            onclick="openModal('modalTambahPortfolio')"
                            class="px-3.5 py-1.5 bg-brand-accent hover:bg-rose-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                        + Tambah Portofolio
                    </button>
                </div>
            </div>

            <!-- Daftar Kartu Portofolio -->
            <div class="mt-6 space-y-6">
                @forelse($portfolios as $portfolio)
                    <div class="border border-slate-200/80 rounded-xl overflow-hidden hover:shadow-md transition duration-200 bg-white">
                        
                        <!-- Gambar Cover Karya -->
                        <div class="w-full h-44 sm:h-56 bg-slate-100 overflow-hidden relative">
                            @if($portfolio->cover_url)
                                <img src="{{ $portfolio->cover_url }}" 
                                     alt="{{ $portfolio->judul }}" 
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200 text-slate-400">
                                    <svg class="w-12 h-12 stroke-[1.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-xs font-medium mt-1">Belum ada cover karya</span>
                                </div>
                            @endif
                        </div>

                        <!-- Konten Deskripsi & Aksi -->
                        <div class="p-5">
                            <!-- Badges Status & Tingkat Kelas -->
                            <div class="flex items-center gap-2">
                                @if($portfolio->status === 'Terverifikasi')
                                    <span class="px-2.5 py-0.5 bg-emerald-50 text-emerald-700 text-[11px] font-bold rounded">
                                        Terverifikasi
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 bg-amber-50 text-amber-700 text-[11px] font-bold rounded">
                                        Draft Ulasan
                                    </span>
                                @endif

                                <span class="px-2.5 py-0.5 bg-slate-100 text-slate-600 text-[11px] font-bold rounded">
                                    {{ $portfolio->tingkat_kelas }}
                                </span>
                            </div>

                            <!-- Judul Karya -->
                            <h3 class="text-base font-bold text-slate-900 mt-2.5">
                                {{ $portfolio->judul }}
                            </h3>

                            <!-- Deskripsi Singkat -->
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed line-clamp-3">
                                {{ $portfolio->deskripsi }}
                            </p>

                            <!-- Footer Bar: Penulis, Nilai & Tombol Edit/Hapus -->
                            <div class="mt-5 pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                <div class="text-slate-400 font-medium">
                                    @if($portfolio->nilai)
                                        <span>Oleh: {{ $portfolio->user->name }} • <strong class="text-slate-700 font-semibold">{{ $portfolio->nilai }}/100</strong></span>
                                    @else
                                        <span>Belum Dinilai • Disimpan {{ $portfolio->created_at->diffForHumans() }}</span>
                                    @endif
                                </div>

                                <div class="flex items-center gap-2 self-end sm:self-auto">
                                    <!-- Tombol Edit -->
                                    <button type="button" 
                                            onclick="openEditPortfolioModal({{ json_encode($portfolio) }})"
                                            class="px-3.5 py-1.5 bg-[#1B2A4A] hover:bg-slate-900 text-white text-xs font-semibold rounded-md transition shadow-sm">
                                        Edit
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('profil.portfolio.destroy', $portfolio->id) }}" 
                                          method="POST" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus karya portofolio ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="px-3.5 py-1.5 border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-semibold rounded-md transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                @empty
                    <!-- State Kosong jika belum ada portofolio -->
                    <div class="text-center py-12 px-4 border-2 border-dashed border-slate-200 rounded-xl">
                        <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center mx-auto text-slate-400 mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </div>
                        <h4 class="text-sm font-bold text-slate-800">Belum Ada Portofolio</h4>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto mt-1">
                            Kamu belum menambahkan karya projek literasi atau esai. Mulai unggah karyamu sekarang!
                        </p>
                        <button type="button" 
                                onclick="openModal('modalTambahPortfolio')"
                                class="mt-4 px-4 py-2 bg-brand-accent hover:bg-rose-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                            + Unggah Karya Sekarang
                        </button>
                    </div>
                @endforelse
            </div>

        </div>

    </div>

</div>

<!-- Modal Tambah Portofolio -->
<div id="modalTambahPortfolio" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Tambah Portofolio Karya Baru</h3>
            <button type="button" onclick="closeModal('modalTambahPortfolio')" class="text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form action="{{ route('profil.portfolio.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf

            <div>
                <label for="judul" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Judul Portofolio / Karya <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       id="judul" 
                       name="judul" 
                       required 
                       placeholder="Contoh: Esai: Revitalisasi Bahasa Daerah di Era Digital"
                       class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy">
            </div>

            <div>
                <label for="tingkat_kelas" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Tingkat Kelas <span class="text-rose-500">*</span>
                </label>
                <select id="tingkat_kelas" 
                        name="tingkat_kelas" 
                        required 
                        class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy">
                    <option value="Kelas 10">Kelas 10</option>
                    <option value="Kelas 11">Kelas 11</option>
                </select>
            </div>

            <div>
                <label for="deskripsi" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Deskripsi Karya <span class="text-rose-500">*</span>
                </label>
                <textarea id="deskripsi" 
                          name="deskripsi" 
                          rows="3" 
                          required 
                          placeholder="Jelaskan ringkasan atau abstraksi karya yang kamu buat..."
                          class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy"></textarea>
            </div>

            <div>
                <label for="gambar_cover" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Gambar Cover / Foto Karya (Opsional, Maks 3MB)
                </label>
                <input type="file" 
                       id="gambar_cover" 
                       name="gambar_cover" 
                       accept="image/jpeg,image/png,image/jpg,image/webp"
                       class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" 
                        onclick="closeModal('modalTambahPortfolio')" 
                        class="px-4 py-2 border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold rounded-lg transition">
                    Batal
                </button>
                <button type="submit" 
                        class="px-5 py-2 bg-brand-accent hover:bg-rose-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    Simpan Portofolio
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Portofolio -->
<div id="modalEditPortfolio" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Edit Portofolio Karya</h3>
            <button type="button" onclick="closeModal('modalEditPortfolio')" class="text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="formEditPortfolio" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_judul" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Judul Portofolio / Karya <span class="text-rose-500">*</span>
                </label>
                <input type="text" 
                       id="edit_judul" 
                       name="judul" 
                       required 
                       class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy">
            </div>

            <div>
                <label for="edit_tingkat_kelas" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Tingkat Kelas <span class="text-rose-500">*</span>
                </label>
                <select id="edit_tingkat_kelas" 
                        name="tingkat_kelas" 
                        required 
                        class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy">
                    <option value="Kelas 10">Kelas 10</option>
                    <option value="Kelas 11">Kelas 11</option>
                </select>
            </div>

            <div>
                <label for="edit_deskripsi" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Deskripsi Karya <span class="text-rose-500">*</span>
                </label>
                <textarea id="edit_deskripsi" 
                          name="deskripsi" 
                          rows="3" 
                          required 
                          class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy"></textarea>
            </div>

            <div>
                <label for="edit_gambar_cover" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Ganti Cover / Foto Karya (Opsional, biarkan kosong jika tidak diubah)
                </label>
                <input type="file" 
                       id="edit_gambar_cover" 
                       name="gambar_cover" 
                       accept="image/jpeg,image/png,image/jpg,image/webp"
                       class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" 
                        onclick="closeModal('modalEditPortfolio')" 
                        class="px-4 py-2 border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold rounded-lg transition">
                    Batal
                </button>
                <button type="submit" 
                        class="px-5 py-2 bg-brand-navy hover:bg-brand-dark text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ubah Foto Profil -->
<div id="modalUbahFoto" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Ubah Foto Profil</h3>
            <button type="button" onclick="closeModal('modalUbahFoto')" class="text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-6">
            <!-- Preview Saat Ini -->
            <div class="flex flex-col items-center justify-center mb-6 text-center">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" 
                         alt="{{ $user->name }}" 
                         onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                         class="w-24 h-24 rounded-full object-cover border-2 border-slate-200 shadow mb-2">
                    <div class="hidden w-24 h-24 rounded-full bg-brand-navy text-white text-3xl font-bold items-center justify-center border-2 border-slate-200 shadow mb-2">
                        {{ $user->initials }}
                    </div>
                    <p class="text-xs text-slate-500">Foto profil kustom Anda saat ini</p>
                @else
                    <div class="w-24 h-24 rounded-full bg-brand-navy text-white text-3xl font-bold flex items-center justify-center border-2 border-slate-200 shadow mb-2">
                        {{ $user->initials }}
                    </div>
                    <p class="text-xs text-slate-500">Saat ini menggunakan 2 huruf inisial: <strong>{{ $user->initials }}</strong></p>
                @endif
            </div>

            <!-- Form Upload Foto Baru -->
            <form action="{{ route('profil.foto.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="foto" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Pilih Foto Baru (JPG, PNG, WEBP maks 2MB)
                    </label>
                    <input type="file" 
                           id="foto" 
                           name="foto" 
                           required 
                           accept="image/jpeg,image/png,image/jpg,image/webp"
                           class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>

                <button type="submit" 
                        class="w-full py-2.5 px-4 bg-brand-accent hover:bg-rose-700 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                    Unggah & Terapkan Foto
                </button>
            </form>

            @if($user->foto_profil)
                <!-- Opsi Hapus Foto Profil (Kembali ke 2 inisial) -->
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <form action="{{ route('profil.foto.remove') }}" method="POST" onsubmit="return confirm('Kembali menggunakan 2 inisial huruf nama?')">
                        @csrf
                        <button type="submit" class="w-full py-2 px-3 border border-slate-200 text-slate-600 hover:text-rose-600 hover:bg-rose-50 text-xs font-medium rounded-lg transition">
                            Hapus Foto & Gunakan Inisial ({{ $user->initials }})
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- JavaScript untuk Pengendalian Modal -->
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

    function openEditPortfolioModal(portfolio) {
        document.getElementById('edit_judul').value = portfolio.judul;
        document.getElementById('edit_tingkat_kelas').value = portfolio.tingkat_kelas;
        document.getElementById('edit_deskripsi').value = portfolio.deskripsi;
        
        const form = document.getElementById('formEditPortfolio');
        form.action = `/profil/portfolio/${portfolio.id}`;

        openModal('modalEditPortfolio');
    }

    // Tutup modal jika klik di luar box
    window.addEventListener('click', function(e) {
        ['modalTambahPortfolio', 'modalEditPortfolio', 'modalUbahFoto'].forEach(function(modalId) {
            const modal = document.getElementById(modalId);
            if (modal && e.target === modal) {
                closeModal(modalId);
            }
        });
    });
</script>
@endsection
