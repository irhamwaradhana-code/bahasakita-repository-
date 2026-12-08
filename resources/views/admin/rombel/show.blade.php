@extends('layout.admin')

@section('title', 'Detail Rombel ' . $rombel->nama_rombel . ' - Panel Admin')
@section('page_title', 'Detail Rombel: ' . $rombel->nama_rombel)

@section('content')
<div class="space-y-6">

    <!-- Tombol Kembali & Breadcrumb -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.rombel.index', ['tingkat' => $rombel->tingkat_kelas]) }}" 
           class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-brand-navy bg-white px-3.5 py-2 rounded-xl border border-slate-200 transition shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
            </svg>
            <span>Kembali ke Daftar Rombel Kelas {{ $rombel->tingkat_kelas }}</span>
        </a>

        <div class="flex items-center gap-2">
            <button type="button" 
                    onclick="openModalEdit('{{ $rombel->id }}', '{{ $rombel->nama_rombel }}', '{{ $rombel->tingkat_kelas }}', '{{ $rombel->jurusan }}')"
                    class="px-3.5 py-2 bg-amber-50 hover:bg-amber-100 text-amber-700 text-xs font-bold rounded-xl border border-amber-200 transition flex items-center gap-1.5 shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span>Edit Rombel</span>
            </button>
        </div>
    </div>

    <!-- Banner Ringkasan Detail Rombel -->
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center font-extrabold text-2xl text-white shadow-sm {{ $rombel->tingkat_kelas == '10' ? 'bg-brand-navy' : 'bg-brand-accent' }}">
                    {{ $rombel->tingkat_kelas == '10' ? 'X' : 'XI' }}
                </div>
                <div>
                    <div class="flex items-center gap-2.5">
                        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ $rombel->nama_rombel }}</h1>
                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $rombel->tingkat_kelas == '10' ? 'bg-slate-100 text-slate-700' : 'bg-rose-50 text-brand-accent' }}">
                            Kelas {{ $rombel->tingkat_kelas }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">
                        Jurusan: <strong class="text-slate-600">{{ $rombel->jurusan }}</strong> &bull; Dibuat pada: {{ $rombel->created_at ? $rombel->created_at->format('d M Y') : '-' }}
                    </p>
                </div>
            </div>

            <!-- Kartu Statistik Siswa Terdaftar -->
            <div class="flex items-center gap-3 bg-slate-50 px-5 py-3.5 rounded-xl border border-slate-100 self-start sm:self-auto">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Total Siswa Terdaftar</p>
                    <p class="text-xl font-extrabold text-slate-900 leading-none mt-0.5">
                        {{ $rombel->users->count() }} <span class="text-xs font-normal text-slate-400">Orang</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Siswa yang ada di Rombel Ini -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Daftar Siswa Terdaftar</h3>
                <p class="text-xs text-slate-400 mt-0.5">Siswa yang memilih rombel {{ $rombel->nama_rombel }} saat proses onboarding.</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg">
                {{ $rombel->users->count() }} Siswa
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-bold border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-4 w-16 text-center">No</th>
                        <th class="px-6 py-4">Nama Siswa</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4 text-center">Semester Aktif</th>
                        <th class="px-6 py-4 text-right">Tanggal Bergabung</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($rombel->users as $idx => $student)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-6 py-4 text-center text-xs text-slate-400 font-bold">
                                {{ $idx + 1 }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900 flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-brand-navy/10 text-brand-navy font-extrabold text-xs flex items-center justify-center">
                                    {{ strtoupper(substr($student->name, 0, 1)) }}
                                </div>
                                <span>{{ $student->name }}</span>
                            </td>
                            <td class="px-6 py-4 text-slate-500 font-normal">
                                {{ $student->email }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-blue-50 text-blue-700">
                                    Semester {{ $student->semester_aktif ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right text-xs text-slate-400">
                                {{ $student->created_at ? $student->created_at->format('d M Y, H:i') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400 text-sm">
                                <div class="w-12 h-12 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                </div>
                                <p class="font-bold text-slate-600">Belum ada siswa di rombel ini</p>
                                <p class="text-xs text-slate-400 mt-1">Siswa yang mendaftar dan memilih rombel {{ $rombel->nama_rombel }} akan otomatis muncul di sini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- MODAL EDIT ROMBEL -->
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

<script>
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
