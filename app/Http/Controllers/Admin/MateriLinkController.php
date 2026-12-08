<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MateriLink;
use Illuminate\Http\Request;

class MateriLinkController extends Controller
{
    /**
     * Menampilkan daftar link Google Form per bab (Kelas 10 & 11)
     */
    public function index(Request $request)
    {
        $currentTingkat = $request->query('tingkat', '10');

        $query = MateriLink::orderBy('kelas')->orderBy('bab');

        if (in_array($currentTingkat, ['10', '11'])) {
            $query->where('kelas', (int) $currentTingkat);
        }

        $links = $query->get();

        $countKelas10 = MateriLink::where('kelas', 10)->count();
        $countKelas11 = MateriLink::where('kelas', 11)->count();

        return view('admin.materi_link.index', compact(
            'links',
            'currentTingkat',
            'countKelas10',
            'countKelas11'
        ));
    }

    /**
     * Memperbarui URL Google Form dan deskripsi tugas per bab
     */
    public function update(Request $request, MateriLink $materiLink)
    {
        $validated = $request->validate([
            'google_form_url' => ['required', 'url', 'max:500'],
            'deskripsi_tugas' => ['nullable', 'string', 'max:255'],
        ], [
            'google_form_url.required' => 'URL Google Form wajib diisi.',
            'google_form_url.url'      => 'Format URL tidak valid (harus diawali http:// atau https://).',
        ]);

        $materiLink->update($validated);

        return redirect()->route('admin.materi-link.index', ['tingkat' => $materiLink->kelas])
            ->with('success', 'Tautan Google Form untuk BAB ' . $materiLink->bab . ' Kelas ' . $materiLink->kelas . ' berhasil diperbarui!');
    }

    /**
     * Mengosongkan / me-reset URL Google Form ke default
     */
    public function destroy(MateriLink $materiLink)
    {
        $materiLink->update([
            'google_form_url' => 'https://forms.google.com',
        ]);

        return redirect()->route('admin.materi-link.index', ['tingkat' => $materiLink->kelas])
            ->with('success', 'Tautan Google Form untuk BAB ' . $materiLink->bab . ' telah di-reset ke link default.');
    }
}
