@extends('layout.admin')

@section('title', 'Kelola Soal - ' . $exam->judul . ' - Panel Admin')
@section('page_title', 'Kelola Bank Soal: ' . $exam->judul)

@section('content')
<div class="space-y-6">

    <!-- Header & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <a href="{{ route('admin.ujian.index') }}" class="text-xs font-semibold text-brand-navy hover:underline flex items-center gap-1">
                    &larr; Kembali ke Daftar Ulangan
                </a>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                {{ $exam->judul }}
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Tingkat Kelas {{ $exam->tingkat_kelas }} (Semester {{ $exam->semester }}) &bull; Durasi: {{ $exam->durasi_menit }} Menit &bull; KKM: {{ $exam->kkm }} &bull; Total: <strong>{{ $questions->count() }} Butir Soal</strong>
            </p>
        </div>

        <div class="flex items-center gap-2.5 self-start sm:self-auto">
            <button type="button" 
                    onclick="openModal('modalTambahSoal')"
                    class="px-4 py-2.5 bg-brand-accent hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span> Tambah Butir Soal Baru</span>
            </button>
        </div>
    </div>

    <!-- Alert Notifikasi Flash -->
    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-sm text-emerald-800 flex items-center gap-3 shadow-xs">
            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-800 shadow-xs">
            <p class="font-bold mb-1">Periksa isian soal:</p>
            <ul class="list-disc list-inside text-xs space-y-0.5">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Daftar Soal -->
    <div class="space-y-4">
        @forelse($questions as $q)
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-6 hover:border-slate-300 transition">
                <div class="flex items-start justify-between gap-4 pb-4 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-xl bg-brand-navy text-white text-xs font-bold flex items-center justify-center shrink-0">
                            {{ $q->nomor_urut }}
                        </span>
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                                Bobot Nilai: {{ $q->bobot }} Poin &bull; Kunci Jawaban: <strong class="text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded border border-emerald-200">{{ $q->kunci_jawaban }}</strong>
                            </span>
                        </div>
                    </div>

                    <!-- Tombol Aksi Edit & Hapus Soal -->
                    <div class="flex items-center gap-2">
                        <button type="button" 
                                onclick="openEditSoalModal({{ json_encode($q) }})"
                                class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                            Edit Soal
                        </button>

                        <form action="{{ route('admin.ujian.soal.destroy', $q->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus soal nomor {{ $q->nomor_urut }} ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 border border-rose-200 hover:bg-rose-50 text-rose-600 text-xs font-semibold rounded-lg transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Teks Pertanyaan -->
                <div class="pt-4">
                    <p class="text-sm font-semibold text-slate-900 leading-relaxed">
                        {{ $q->pertanyaan }}
                    </p>

                    <!-- Pilihan Ganda A, B, C, D -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 mt-4 text-xs">
                        <div class="p-3 rounded-xl border {{ $q->kunci_jawaban === 'A' ? 'bg-emerald-50/70 border-emerald-300 font-bold text-emerald-900' : 'bg-slate-50 border-slate-100 text-slate-700' }}">
                            <span class="font-bold mr-1">A.</span> {{ $q->pilihan_a }}
                        </div>
                        <div class="p-3 rounded-xl border {{ $q->kunci_jawaban === 'B' ? 'bg-emerald-50/70 border-emerald-300 font-bold text-emerald-900' : 'bg-slate-50 border-slate-100 text-slate-700' }}">
                            <span class="font-bold mr-1">B.</span> {{ $q->pilihan_b }}
                        </div>
                        <div class="p-3 rounded-xl border {{ $q->kunci_jawaban === 'C' ? 'bg-emerald-50/70 border-emerald-300 font-bold text-emerald-900' : 'bg-slate-50 border-slate-100 text-slate-700' }}">
                            <span class="font-bold mr-1">C.</span> {{ $q->pilihan_c }}
                        </div>
                        <div class="p-3 rounded-xl border {{ $q->kunci_jawaban === 'D' ? 'bg-emerald-50/70 border-emerald-300 font-bold text-emerald-900' : 'bg-slate-50 border-slate-100 text-slate-700' }}">
                            <span class="font-bold mr-1">D.</span> {{ $q->pilihan_d }}
                        </div>
                    </div>

                    @if($q->pembahasan)
                        <div class="mt-3 p-3 rounded-xl bg-blue-50/60 border border-blue-100 text-xs text-blue-900">
                            <strong>Pembahasan:</strong> {{ $q->pembahasan }}
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-12 bg-white rounded-2xl border border-dashed border-slate-300 p-8">
                <p class="text-sm font-bold text-slate-700">Belum ada butir soal dalam ulangan ini.</p>
                <p class="text-xs text-slate-400 mt-1">Klik tombol di bawah untuk mulai membuat soal pilihan ganda.</p>
                <button type="button" 
                        onclick="openModal('modalTambahSoal')"
                        class="mt-4 px-4 py-2 bg-brand-accent hover:bg-rose-700 text-white text-xs font-bold rounded-lg shadow-xs transition">
                    + Tambah Soal Pertama
                </button>
            </div>
        @endforelse
    </div>

</div>

<!-- Modal Tambah Soal -->
<div id="modalTambahSoal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full shadow-2xl border border-slate-100 overflow-hidden my-8">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Tambah Butir Soal Baru</h3>
            <button type="button" onclick="closeModal('modalTambahSoal')" class="text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form action="{{ route('admin.ujian.soal.store', $exam->id) }}" method="POST" class="p-6 space-y-4 text-xs">
            @csrf

            <div>
                <label for="pertanyaan" class="block font-bold text-slate-700 mb-1">Pertanyaan / Soal <span class="text-rose-500">*</span></label>
                <textarea id="pertanyaan" name="pertanyaan" rows="3" required placeholder="Tuliskan teks pertanyaan soal..." class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="pilihan_a" class="block font-bold text-slate-700 mb-1">Pilihan A <span class="text-rose-500">*</span></label>
                    <input type="text" id="pilihan_a" name="pilihan_a" required placeholder="Jawaban A" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy">
                </div>
                <div>
                    <label for="pilihan_b" class="block font-bold text-slate-700 mb-1">Pilihan B <span class="text-rose-500">*</span></label>
                    <input type="text" id="pilihan_b" name="pilihan_b" required placeholder="Jawaban B" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy">
                </div>
                <div>
                    <label for="pilihan_c" class="block font-bold text-slate-700 mb-1">Pilihan C <span class="text-rose-500">*</span></label>
                    <input type="text" id="pilihan_c" name="pilihan_c" required placeholder="Jawaban C" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy">
                </div>
                <div>
                    <label for="pilihan_d" class="block font-bold text-slate-700 mb-1">Pilihan D <span class="text-rose-500">*</span></label>
                    <input type="text" id="pilihan_d" name="pilihan_d" required placeholder="Jawaban D" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="kunci_jawaban" class="block font-bold text-slate-700 mb-1">Kunci Jawaban Benar <span class="text-rose-500">*</span></label>
                    <select id="kunci_jawaban" name="kunci_jawaban" required class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy font-bold text-emerald-800">
                        <option value="A">Pilihan A</option>
                        <option value="B">Pilihan B</option>
                        <option value="C">Pilihan C</option>
                        <option value="D">Pilihan D</option>
                    </select>
                </div>
                <div>
                    <label for="bobot" class="block font-bold text-slate-700 mb-1">Bobot Poin Soal <span class="text-rose-500">*</span></label>
                    <input type="number" id="bobot" name="bobot" value="10" min="1" max="100" required class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy">
                </div>
            </div>

            <div>
                <label for="pembahasan" class="block font-bold text-slate-700 mb-1">Pembahasan / Penjelasan Kunci (Opsional)</label>
                <textarea id="pembahasan" name="pembahasan" rows="2" placeholder="Jelaskan alasan kunci jawaban untuk referensi siswa saat melihat nilai..." class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeModal('modalTambahSoal')" class="px-4 py-2 border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold rounded-lg">Batal</button>
                <button type="submit" class="px-5 py-2 bg-brand-accent hover:bg-rose-700 text-white font-bold rounded-lg shadow-xs">Simpan Soal</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Soal -->
<div id="modalEditSoal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-2xl w-full shadow-2xl border border-slate-100 overflow-hidden my-8">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Edit Butir Soal Nomor <span id="edit_nomor_display"></span></h3>
            <button type="button" onclick="closeModal('modalEditSoal')" class="text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <form id="formEditSoal" method="POST" class="p-6 space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div>
                <label for="edit_pertanyaan" class="block font-bold text-slate-700 mb-1">Pertanyaan / Soal <span class="text-rose-500">*</span></label>
                <textarea id="edit_pertanyaan" name="pertanyaan" rows="3" required class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="edit_pilihan_a" class="block font-bold text-slate-700 mb-1">Pilihan A <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_pilihan_a" name="pilihan_a" required class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy">
                </div>
                <div>
                    <label for="edit_pilihan_b" class="block font-bold text-slate-700 mb-1">Pilihan B <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_pilihan_b" name="pilihan_b" required class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy">
                </div>
                <div>
                    <label for="edit_pilihan_c" class="block font-bold text-slate-700 mb-1">Pilihan C <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_pilihan_c" name="pilihan_c" required class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy">
                </div>
                <div>
                    <label for="edit_pilihan_d" class="block font-bold text-slate-700 mb-1">Pilihan D <span class="text-rose-500">*</span></label>
                    <input type="text" id="edit_pilihan_d" name="pilihan_d" required class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="edit_kunci_jawaban" class="block font-bold text-slate-700 mb-1">Kunci Jawaban Benar <span class="text-rose-500">*</span></label>
                    <select id="edit_kunci_jawaban" name="kunci_jawaban" required class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy font-bold text-emerald-800">
                        <option value="A">Pilihan A</option>
                        <option value="B">Pilihan B</option>
                        <option value="C">Pilihan C</option>
                        <option value="D">Pilihan D</option>
                    </select>
                </div>
                <div>
                    <label for="edit_bobot" class="block font-bold text-slate-700 mb-1">Bobot Poin Soal <span class="text-rose-500">*</span></label>
                    <input type="number" id="edit_bobot" name="bobot" min="1" max="100" required class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy">
                </div>
            </div>

            <div>
                <label for="edit_pembahasan" class="block font-bold text-slate-700 mb-1">Pembahasan / Penjelasan Kunci (Opsional)</label>
                <textarea id="edit_pembahasan" name="pembahasan" rows="2" class="w-full px-3 py-2 rounded-lg border border-slate-200 focus:ring-2 focus:ring-brand-navy"></textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeModal('modalEditSoal')" class="px-4 py-2 border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold rounded-lg">Batal</button>
                <button type="submit" class="px-5 py-2 bg-brand-navy hover:bg-brand-dark text-white font-bold rounded-lg shadow-xs">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }

    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }

    function openEditSoalModal(q) {
        document.getElementById('edit_nomor_display').innerText = q.nomor_urut;
        document.getElementById('edit_pertanyaan').value = q.pertanyaan;
        document.getElementById('edit_pilihan_a').value = q.pilihan_a;
        document.getElementById('edit_pilihan_b').value = q.pilihan_b;
        document.getElementById('edit_pilihan_c').value = q.pilihan_c;
        document.getElementById('edit_pilihan_d').value = q.pilihan_d;
        document.getElementById('edit_kunci_jawaban').value = q.kunci_jawaban;
        document.getElementById('edit_bobot').value = q.bobot;
        document.getElementById('edit_pembahasan').value = q.pembahasan || '';

        document.getElementById('formEditSoal').action = '/admin/ujian/soal/' + q.id;
        openModal('modalEditSoal');
    }
</script>
@endsection
