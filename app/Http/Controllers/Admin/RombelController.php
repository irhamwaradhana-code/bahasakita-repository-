<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rombel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RombelController extends Controller
{
    /**
     * Menampilkan daftar rombel kelas (dengan pemisahan Kelas 10 & Kelas 11)
     */
    public function index(Request $request)
    {
        $currentTingkat = $request->query('tingkat', '10'); // Default tampilkan Kelas 10 terlebih dahulu

        $query = Rombel::withCount('users')->orderBy('nama_rombel');

        if (in_array($currentTingkat, ['10', '11'])) {
            $query->where('tingkat_kelas', $currentTingkat);
        }

        $rombels = $query->get();

        $countKelas10 = Rombel::where('tingkat_kelas', '10')->count();
        $countKelas11 = Rombel::where('tingkat_kelas', '11')->count();
        $countAll = $countKelas10 + $countKelas11;

        return view('admin.rombel.index', compact(
            'rombels',
            'currentTingkat',
            'countKelas10',
            'countKelas11',
            'countAll'
        ));
    }

    /**
     * Menampilkan detail rombel beserta daftar siswa di dalamnya
     */
    public function show(Rombel $rombel)
    {
        $rombel->load(['users' => function ($query) {
            $query->where('role', 'siswa')->orderBy('name');
        }]);

        return view('admin.rombel.show', compact('rombel'));
    }

    /**
     * Menyimpan rombel baru (Create)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_rombel'   => ['required', 'string', 'max:50', 'unique:rombels,nama_rombel'],
            'tingkat_kelas' => ['required', 'in:10,11'],
            'jurusan'       => ['required', 'string', 'max:50'],
        ], [
            'nama_rombel.required'   => 'Nama rombel wajib diisi.',
            'nama_rombel.unique'     => 'Nama rombel tersebut sudah ada di sistem.',
            'tingkat_kelas.required' => 'Pilih tingkatan kelas (10 atau 11).',
            'jurusan.required'       => 'Jurusan wajib diisi.',
        ]);

        Rombel::create($validated);

        return redirect()->route('admin.rombel.index', ['tingkat' => $validated['tingkat_kelas']])
            ->with('success', 'Rombel ' . $validated['nama_rombel'] . ' berhasil ditambahkan!');
    }

    /**
     * Memperbarui data rombel (Update)
     */
    public function update(Request $request, Rombel $rombel)
    {
        $validated = $request->validate([
            'nama_rombel'   => ['required', 'string', 'max:50', Rule::unique('rombels', 'nama_rombel')->ignore($rombel->id)],
            'tingkat_kelas' => ['required', 'in:10,11'],
            'jurusan'       => ['required', 'string', 'max:50'],
        ], [
            'nama_rombel.required'   => 'Nama rombel wajib diisi.',
            'nama_rombel.unique'     => 'Nama rombel tersebut sudah digunakan oleh rombel lain.',
            'tingkat_kelas.required' => 'Pilih tingkatan kelas (10 atau 11).',
            'jurusan.required'       => 'Jurusan wajib diisi.',
        ]);

        $rombel->update($validated);

        return redirect()->route('admin.rombel.index', ['tingkat' => $validated['tingkat_kelas']])
            ->with('success', 'Data Rombel ' . $rombel->nama_rombel . ' berhasil diperbarui!');
    }

    /**
     * Menghapus data rombel (Delete)
     */
    public function destroy(Rombel $rombel)
    {
        // Proteksi: jangan hapus rombel jika masih ada siswa yang terhubung
        if ($rombel->users()->count() > 0) {
            return redirect()->route('admin.rombel.index', ['tingkat' => $rombel->tingkat_kelas])
                ->with('error', 'Gagal menghapus! Rombel ' . $rombel->nama_rombel . ' masih memiliki siswa terdaftar.');
        }

        $nama = $rombel->nama_rombel;
        $tingkat = $rombel->tingkat_kelas;
        $rombel->delete();

        return redirect()->route('admin.rombel.index', ['tingkat' => $tingkat])
            ->with('success', 'Rombel ' . $nama . ' berhasil dihapus dari sistem.');
    }
}
