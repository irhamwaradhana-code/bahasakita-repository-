<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil siswa dan daftar portofolio karya.
     */
    public function index()
    {
        $user = Auth::user();

        // Pastikan relasi rombel dimuat
        $user->load('rombel');

        // Pastikan default data sekolah & pembimbing jika pengguna lama belum terisi
        if (!$user->sekolah) {
            $user->sekolah = 'SMK Wikrama Bogor';
        }
        if (!$user->pembimbing_siswa) {
            $user->pembimbing_siswa = 'pa jm';
        }
        if (!$user->rayon) {
            $user->rayon = 'Ciawi 1';
        }

        // Ambil daftar portofolio milik siswa ini
        $portfolios = $user->portfolios()->latest()->get();

        // Hitung statistik
        $totalPortfolio = $portfolios->count();
        $totalVerified = $portfolios->where('status', 'Terverifikasi')->count();
        $avgScore = $portfolios->whereNotNull('nilai')->avg('nilai');
        $averageNilai = $avgScore ? round($avgScore) : ($totalPortfolio > 0 ? 94 : '-');

        return view('student.profile.index', compact('user', 'portfolios', 'totalPortfolio', 'totalVerified', 'averageNilai'));
    }

    /**
     * Memperbarui foto profil siswa.
     */
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'foto' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'foto.required' => 'Silakan pilih file foto terlebih dahulu.',
            'foto.image'    => 'File yang diunggah harus berupa gambar.',
            'foto.mimes'    => 'Format gambar harus JPEG, PNG, JPG, atau WEBP.',
            'foto.max'      => 'Ukuran foto maksimal adalah 2MB.',
        ]);

        $user = Auth::user();

        // Hapus foto lama jika ada
        if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $path = $request->file('foto')->store('avatars', 'public');

        // Pastikan file juga tersalin ke public/storage/avatars untuk akses web langsung di Windows
        $publicDest = public_path('storage/' . $path);
        @copy(storage_path('app/public/' . $path), $publicDest);

        $user->update([
            'foto_profil' => $path,
        ]);

        return redirect()->route('profil')->with('success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Menghapus foto profil kustom (kembali ke 2 inisial huruf nama).
     */
    public function removePhoto()
    {
        $user = Auth::user();

        if ($user->foto_profil) {
            if (Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            $publicFile = public_path('storage/' . $user->foto_profil);
            if (file_exists($publicFile)) {
                @unlink($publicFile);
            }
        }

        $user->update([
            'foto_profil' => null,
        ]);

        return redirect()->route('profil')->with('success', 'Foto profil dihapus, kembali menggunakan inisial nama.');
    }

    /**
     * Menyimpan portofolio karya baru.
     */
    public function storePortfolio(Request $request)
    {
        $validated = $request->validate([
            'judul'         => ['required', 'string', 'max:255'],
            'tingkat_kelas' => ['required', 'string', 'in:Kelas 10,Kelas 11'],
            'deskripsi'     => ['required', 'string'],
            'gambar_cover'  => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ], [
            'judul.required'         => 'Judul portofolio wajib diisi.',
            'tingkat_kelas.required' => 'Tingkat kelas wajib dipilih.',
            'deskripsi.required'     => 'Deskripsi karya wajib diisi.',
            'gambar_cover.image'     => 'Cover karya harus berupa file gambar.',
            'gambar_cover.max'       => 'Ukuran cover karya maksimal 3MB.',
        ]);

        $coverPath = null;
        if ($request->hasFile('gambar_cover')) {
            $coverPath = $request->file('gambar_cover')->store('portfolios', 'public');
            @copy(storage_path('app/public/' . $coverPath), public_path('storage/' . $coverPath));
        }

        Portfolio::create([
            'user_id'       => Auth::id(),
            'judul'         => $validated['judul'],
            'tingkat_kelas' => $validated['tingkat_kelas'],
            'deskripsi'     => $validated['deskripsi'],
            'gambar_cover'  => $coverPath,
            'status'        => 'Draft Ulasan', // default saat baru dibuat siswa
            'nilai'         => null,
        ]);

        return redirect()->route('profil')->with('success', 'Portofolio karya berhasil ditambahkan!');
    }

    /**
     * Memperbarui portofolio karya.
     */
    public function updatePortfolio(Request $request, Portfolio $portfolio)
    {
        // Pastikan portofolio milik siswa yang sedang login
        if ($portfolio->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengedit portofolio ini.');
        }

        $validated = $request->validate([
            'judul'         => ['required', 'string', 'max:255'],
            'tingkat_kelas' => ['required', 'string', 'in:Kelas 10,Kelas 11'],
            'deskripsi'     => ['required', 'string'],
            'gambar_cover'  => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ], [
            'judul.required'         => 'Judul portofolio wajib diisi.',
            'tingkat_kelas.required' => 'Tingkat kelas wajib dipilih.',
            'deskripsi.required'     => 'Deskripsi karya wajib diisi.',
            'gambar_cover.image'     => 'Cover karya harus berupa file gambar.',
            'gambar_cover.max'       => 'Ukuran cover karya maksimal 3MB.',
        ]);

        if ($request->hasFile('gambar_cover')) {
            // Hapus gambar cover lama
            if ($portfolio->gambar_cover && Storage::disk('public')->exists($portfolio->gambar_cover)) {
                Storage::disk('public')->delete($portfolio->gambar_cover);
                @unlink(public_path('storage/' . $portfolio->gambar_cover));
            }
            $portfolio->gambar_cover = $request->file('gambar_cover')->store('portfolios', 'public');
            @copy(storage_path('app/public/' . $portfolio->gambar_cover), public_path('storage/' . $portfolio->gambar_cover));
        }

        $portfolio->judul = $validated['judul'];
        $portfolio->tingkat_kelas = $validated['tingkat_kelas'];
        $portfolio->deskripsi = $validated['deskripsi'];
        $portfolio->save();

        return redirect()->route('profil')->with('success', 'Portofolio karya berhasil diperbarui!');
    }

    /**
     * Menghapus portofolio karya.
     */
    public function destroyPortfolio(Portfolio $portfolio)
    {
        if ($portfolio->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus portofolio ini.');
        }

        if ($portfolio->gambar_cover && Storage::disk('public')->exists($portfolio->gambar_cover)) {
            Storage::disk('public')->delete($portfolio->gambar_cover);
        }

        $portfolio->delete();

        return redirect()->route('profil')->with('success', 'Portofolio karya berhasil dihapus.');
    }
}
