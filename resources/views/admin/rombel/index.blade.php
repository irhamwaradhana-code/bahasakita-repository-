@extends('layout.admin')

@section('title', 'Data Master Rombel - Panel Admin BahasaKita')
@section('page_title', 'Data Master Rombel')

@section('content')
<div class="space-y-6">

    <!-- Header Section dengan Tombol Tambah -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Master Rombel Kelas</h1>
            <p class="text-xs text-slate-500 mt-1">Kelola data kelas dan rombongan belajar peserta didik.</p>
        </div>
        <button type="button" onclick="openModalTambah()" class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand-navy hover:bg-brand-dark text-white text-xs font-bold rounded-xl transition shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Tambah Rombel Baru</span>
        </button>
    </div>

    <!-- TAB NAVIGASI PEMISAHAN KELAS 10 & KELAS 11 -->
    <div class="flex items-center gap-3 border-b border-slate-200 pb-3">
        <!-- Tab Kelas 10 -->
        <a href="{{ route('admin.rombel.index', ['tingkat' => '10']) }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition {{ $currentTingkat === '10' ? 'bg-brand-navy text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <span class="w-2 h-2 rounded-full {{ $currentTingkat === '10' ? 'bg-emerald-400' : 'bg-brand-navy' }}"></span>
            <span>Kelas 10</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $currentTingkat === '10' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700 font-extrabold' }}">
                {{ $countKelas10 }}
            </span>
        </a>

        <!-- Tab Kelas 11 -->
        <a href="{{ route('admin.rombel.index', ['tingkat' => '11']) }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition {{ $currentTingkat === '11' ? 'bg-brand-accent text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <span class="w-2 h-2 rounded-full {{ $currentTingkat === '11' ? 'bg-white' : 'bg-brand-accent' }}"></span>
            <span>Kelas 11</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $currentTingkat === '11' ? 'bg-white/20 text-white' : 'bg-rose-50 text-brand-accent font-extrabold' }}">
                {{ $countKelas11 }}
            </span>
        </a>

        <!-- Tab Semua Rombel -->
        <a href="{{ route('admin.rombel.index', ['tingkat' => 'all']) }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition {{ $currentTingkat === 'all' ? 'bg-slate-800 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <span>Semua Rombel</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $currentTingkat === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">
                {{ $countAll }}
            </span>
        </a>
    </div>

    <!-- Tabel Data Rombel -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-800">
                @if($currentTingkat === '10')
                    Daftar Rombel Kelas 10
                @elseif($currentTingkat === '11')
                    Daftar Rombel Kelas 11
                @else
                    Daftar Semua Rombel (Kelas 10 & 11)
                @endif
            </h2>
            <span class="text-xs text-slate-400">Total: {{ $rombels->count() }} Rombel</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-bold border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 w-16 text-center">No</th>
                        <th class="px-6 py-4">Nama Rombel</th>
                        <th class="px-6 py-4">Tingkat Kelas</th>
                        <th class="px-6 py-4">Jurusan</th>
                        <th class="px-6 py-4 text-center">Jumlah Siswa</th>
                        <th class="px-6 py-4 text-center w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($rombels as $index => $r)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4 text-center text-xs text-slate-400 font-bold">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900">
                                <a href="{{ route('admin.rombel.show', $r->id) }}" class="flex items-center gap-2.5 hover:text-brand-accent transition group" title="Klik untuk lihat detail kelas">
                                    <span class="w-2.5 h-2.5 rounded-full {{ $r->tingkat_kelas == '10' ? 'bg-brand-navy' : 'bg-brand-accent' }}"></span>
                                    <span class="group-hover:underline">{{ $r->nama_rombel }}</span>
                                </a>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $r->tingkat_kelas == '10' ? 'bg-slate-100 text-slate-700' : 'bg-rose-50 text-brand-accent' }}">
                                    Kelas {{ $r->tingkat_kelas }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="text-xs font-semibold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-md">
                                    {{ $r->jurusan }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.rombel.show', $r->id) }}" class="inline-flex items-center gap-1.5 text-xs font-bold px-2.5 py-1 rounded-full transition {{ $r->users_count > 0 ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-slate-100 text-slate-400 hover:bg-slate-200' }}" title="Lihat detail siswa">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    {{ $r->users_count }} Siswa
                                </a>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- Tombol Lihat Detail -->
                                    <a href="{{ route('admin.rombel.show', $r->id) }}" 
                                       class="p-2 text-slate-500 hover:text-brand-navy hover:bg-slate-100 rounded-lg transition" 
                                       title="Lihat Detail Kelas & Siswa">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    <!-- Tombol Edit -->
                                    <button type="button" 
                                            onclick="openModalEdit('{{ $r->id }}', '{{ $r->nama_rombel }}', '{{ $r->tingkat_kelas }}', '{{ $r->jurusan }}')"
                                            class="p-2 text-slate-500 hover:text-amber-600 hover:bg-amber-50 rounded-lg transition" 
                                            title="Edit Rombel">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <form action="{{ route('admin.rombel.destroy', $r->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus rombel {{ $r->nama_rombel }}? Data yang dihapus tidak dapat dikembalikan.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" 
                                                title="Hapus Rombel">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-slate-400 text-sm">
                                <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                    </svg>
                                </div>
                                <p class="font-bold text-slate-600">Tidak ada data rombel untuk kategori ini</p>
                                <p class="text-xs text-slate-400 mt-1">Silakan klik tombol "Tambah Rombel Baru" di atas untuk menambahkan data.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- ======================================================== -->
<!-- MODAL 1: TAMBAH ROMBEL BARU -->
<!-- ======================================================== -->
<div id="modalTambah" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <h3 class="text-lg font-extrabold text-slate-900">Tambah Rombel Baru</h3>
            <button type="button" onclick="closeModalTambah()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form action="{{ route('admin.rombel.store') }}" method="POST" class="space-y-5 mt-5">
            @csrf

            <!-- Tingkat Kelas -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tingkat Kelas <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition">
                        <input type="radio" name="tingkat_kelas" value="10" {{ $currentTingkat === '11' ? '' : 'checked' }} class="text-brand-navy focus:ring-brand-navy">
                        <div>
                            <span class="block text-sm font-bold text-slate-800">Kelas 10</span>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition">
                        <input type="radio" name="tingkat_kelas" value="11" {{ $currentTingkat === '11' ? 'checked' : '' }} class="text-brand-navy focus:ring-brand-navy">
                        <div>
                            <span class="block text-sm font-bold text-slate-800">Kelas 11</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Nama Rombel -->
            <div>
                <label for="nama_rombel" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Rombel <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_rombel" id="nama_rombel" placeholder="Contoh: PPLG X-4 atau PPLG XI-6" required 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy text-sm font-medium">
            </div>

            <!-- Jurusan -->
            <div>
                <label for="jurusan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Jurusan <span class="text-rose-500">*</span></label>
                <input type="text" name="jurusan" id="jurusan" value="PPLG" required 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy text-sm font-medium">
            </div>

            <!-- Tombol Submit & Batal -->
            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                <button type="button" onclick="closeModalTambah()" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 text-xs font-bold text-white bg-brand-navy hover:bg-brand-dark rounded-xl transition shadow-xs">
                    Simpan Rombel
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================== -->
<!-- MODAL 2: EDIT ROMBEL -->
<!-- ======================================================== -->
<div id="modalEdit" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 sm:p-8 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <h3 class="text-lg font-extrabold text-slate-900">Edit Data Rombel</h3>
            <button type="button" onclick="closeModalEdit()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="formEditRombel" method="POST" class="space-y-5 mt-5">
            @csrf
            @method('PUT')

            <!-- Tingkat Kelas -->
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tingkat Kelas <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition">
                        <input type="radio" name="tingkat_kelas" id="edit_tingkat_10" value="10" class="text-brand-navy focus:ring-brand-navy">
                        <div>
                            <span class="block text-sm font-bold text-slate-800">Kelas 10</span>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-slate-50 transition">
                        <input type="radio" name="tingkat_kelas" id="edit_tingkat_11" value="11" class="text-brand-navy focus:ring-brand-navy">
                        <div>
                            <span class="block text-sm font-bold text-slate-800">Kelas 11</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Nama Rombel -->
            <div>
                <label for="edit_nama_rombel" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nama Rombel <span class="text-rose-500">*</span></label>
                <input type="text" name="nama_rombel" id="edit_nama_rombel" required 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy text-sm font-medium">
            </div>

            <!-- Jurusan -->
            <div>
                <label for="edit_jurusan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Jurusan <span class="text-rose-500">*</span></label>
                <input type="text" name="jurusan" id="edit_jurusan" required 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy text-sm font-medium">
            </div>

            <!-- Tombol Simpan Perubahan -->
            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                <button type="button" onclick="closeModalEdit()" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 text-xs font-bold text-white bg-brand-navy hover:bg-brand-dark rounded-xl transition shadow-xs">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- ======================================================== -->
<!-- JAVASCRIPT MODAL POPUP -->
<!-- ======================================================== -->
<script>
    function openModalTambah() {
        const modal = document.getElementById('modalTambah');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModalTambah() {
        const modal = document.getElementById('modalTambah');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openModalEdit(id, namaRombel, tingkatKelas, jurusan) {
        const form = document.getElementById('formEditRombel');
        form.action = "{{ url('admin/rombel') }}/" + id;

        document.getElementById('edit_nama_rombel').value = namaRombel;
        document.getElementById('edit_jurusan').value = jurusan;

        if (tingkatKelas == '10') {
            document.getElementById('edit_tingkat_10').checked = true;
        } else {
            document.getElementById('edit_tingkat_11').checked = true;
        }

        const modal = document.getElementById('modalEdit');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModalEdit() {
        const modal = document.getElementById('modalEdit');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
