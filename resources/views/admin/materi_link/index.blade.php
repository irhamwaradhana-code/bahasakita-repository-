@extends('layout.admin')

@section('title', 'Kelola Link Google Form - Panel Admin')
@section('page_title', 'Kelola Link Google Form')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Tautan Google Form Per Bab</h1>
            <p class="text-xs text-slate-500 mt-1">
                Kelola link Google Form evaluasi mandiri yang akan muncul di akhir setiap modul materi siswa.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-purple-50 text-purple-700 text-xs font-bold border border-purple-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                </svg>
                <span>Google Form Terintegrasi</span>
            </span>
        </div>
    </div>

    <!-- TAB NAVIGASI KELAS 10 & 11 -->
    <div class="flex items-center gap-3 border-b border-slate-200 pb-3">
        <!-- Tab Kelas 10 -->
        <a href="{{ route('admin.materi-link.index', ['tingkat' => '10']) }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition {{ $currentTingkat === '10' ? 'bg-brand-navy text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <span class="w-2 h-2 rounded-full {{ $currentTingkat === '10' ? 'bg-emerald-400' : 'bg-brand-navy' }}"></span>
            <span>Materi Kelas 10</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $currentTingkat === '10' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700 font-extrabold' }}">
                {{ $countKelas10 }} Bab
            </span>
        </a>

        <!-- Tab Kelas 11 -->
        <a href="{{ route('admin.materi-link.index', ['tingkat' => '11']) }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition {{ $currentTingkat === '11' ? 'bg-brand-accent text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <span class="w-2 h-2 rounded-full {{ $currentTingkat === '11' ? 'bg-white' : 'bg-brand-accent' }}"></span>
            <span>Materi Kelas 11</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $currentTingkat === '11' ? 'bg-white/20 text-white' : 'bg-rose-50 text-brand-accent font-extrabold' }}">
                {{ $countKelas11 }} Bab
            </span>
        </a>

        <!-- Tab Semua -->
        <a href="{{ route('admin.materi-link.index', ['tingkat' => 'all']) }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition {{ $currentTingkat === 'all' ? 'bg-slate-800 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            <span>Semua Bab</span>
            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $currentTingkat === 'all' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">
                {{ $countKelas10 + $countKelas11 }}
            </span>
        </a>
    </div>

    <!-- TABEL DATA LINK GOOGLE FORM -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-800">
                @if($currentTingkat === '10')
                    Daftar Link Evaluasi Kelas 10
                @elseif($currentTingkat === '11')
                    Daftar Link Evaluasi Kelas 11
                @else
                    Daftar Seluruh Link Evaluasi (Kelas 10 & 11)
                @endif
            </h2>
            <span class="text-xs text-slate-400">Total: {{ $links->count() }} Bab</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-bold border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 w-14 text-center">Bab</th>
                        <th class="px-6 py-4">Judul Materi & Tugas</th>
                        <th class="px-6 py-4">Kelas</th>
                        <th class="px-6 py-4">URL Google Form Saat Ini</th>
                        <th class="px-6 py-4 text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($links as $l)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4 text-center">
                                <span class="w-8 h-8 rounded-xl font-extrabold text-xs inline-flex items-center justify-center {{ $l->kelas == 10 ? 'bg-brand-navy/10 text-brand-navy' : 'bg-brand-accent/10 text-brand-accent' }}">
                                    {{ $l->bab }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900 leading-snug">{{ $l->judul_bab }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $l->deskripsi_tugas ?? 'Evaluasi pemahaman materi bab' }}</p>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-md text-xs font-bold {{ $l->kelas == 10 ? 'bg-slate-100 text-slate-700' : 'bg-rose-50 text-brand-accent' }}">
                                    Kelas {{ $l->kelas }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2 max-w-xs sm:max-w-md truncate">
                                    <a href="{{ $l->google_form_url }}" target="_blank" rel="noopener noreferrer" 
                                       class="text-xs text-blue-600 hover:text-blue-800 hover:underline font-mono truncate flex items-center gap-1.5"
                                       title="{{ $l->google_form_url }}">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                        <span class="truncate">{{ $l->google_form_url }}</span>
                                    </a>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Tombol Edit Link -->
                                    <button type="button" 
                                            onclick="openModalEditLink('{{ $l->id }}', '{{ $l->kelas }}', '{{ $l->bab }}', '{{ addslashes($l->judul_bab) }}', '{{ addslashes($l->google_form_url) }}', '{{ addslashes($l->deskripsi_tugas) }}')"
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-brand-navy hover:bg-brand-dark text-white text-xs font-bold rounded-lg transition shadow-xs" 
                                            title="Ubah Tautan Google Form">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                        <span>Edit</span>
                                    </button>

                                    <!-- Tombol Reset Default Link -->
                                    <form action="{{ route('admin.materi-link.destroy', $l->id) }}" method="POST" onsubmit="return confirm('Reset link Google Form untuk BAB {{ $l->bab }} ke tautan default?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-1.5 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-lg transition" 
                                                title="Reset ke Link Default">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400 text-sm">
                                Belum ada data link materi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- ======================================================== -->
<!-- MODAL: UBAH LINK GOOGLE FORM -->
<!-- ======================================================== -->
<div id="modalEditLink" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <h3 class="text-lg font-extrabold text-slate-900">Ubah Tautan Google Form</h3>
                <p id="modal_subjudul" class="text-xs text-slate-400 mt-0.5">BAB 1 - Kelas 10</p>
            </div>
            <button type="button" onclick="closeModalEditLink()" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="formEditLink" method="POST" class="space-y-5 mt-5">
            @csrf
            @method('PUT')

            <!-- Judul Bab (Readonly Info) -->
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Judul Bab Modul:</p>
                <p id="modal_judul_bab" class="text-sm font-bold text-slate-800 mt-1 leading-snug"></p>
            </div>

            <!-- Input URL Google Form -->
            <div>
                <label for="google_form_url" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    URL Google Form <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input type="url" name="google_form_url" id="modal_google_form_url" 
                           placeholder="https://forms.gle/..." required 
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy text-sm font-mono">
                    <div class="absolute left-3 top-3 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                    </div>
                </div>
                <p class="text-[11px] text-slate-400 mt-1.5">
                    Tempelkan link formulir Google Form yang sudah dibuat guru pengampu mata pelajaran.
                </p>
            </div>

            <!-- Input Deskripsi Tugas / Petunjuk -->
            <div>
                <label for="deskripsi_tugas" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Keterangan / Petunjuk Latihan (Opsional)
                </label>
                <input type="text" name="deskripsi_tugas" id="modal_deskripsi_tugas" 
                       placeholder="Contoh: Kerjakan kuis 10 butir soal pilihan ganda berikut." 
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-navy text-sm">
            </div>

            <!-- Tombol Submit & Batal -->
            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                <button type="button" onclick="closeModalEditLink()" class="px-4 py-2 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 text-xs font-bold text-white bg-brand-navy hover:bg-brand-dark rounded-xl transition shadow-xs">
                    Simpan Tautan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModalEditLink(id, kelas, bab, judulBab, formUrl, deskripsi) {
        const form = document.getElementById('formEditLink');
        form.action = "{{ url('admin/materi-link') }}/" + id;

        document.getElementById('modal_subjudul').innerText = 'BAB ' + bab + ' – Kelas ' + kelas;
        document.getElementById('modal_judul_bab').innerText = judulBab;
        document.getElementById('modal_google_form_url').value = formUrl;
        document.getElementById('modal_deskripsi_tugas').value = deskripsi || '';

        const modal = document.getElementById('modalEditLink');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModalEditLink() {
        const modal = document.getElementById('modalEditLink');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
