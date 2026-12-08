<?php

namespace App\Http\Controllers;

use App\Models\Rombel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnboardingController extends Controller
{
    // Menampilkan halaman onboarding pilih kelas & rombel
    public function index()
    {
        $user = Auth::user();

        // Jika siswa sudah pernah onboarding, langsung ke beranda
        if ($user && $user->hasCompletedOnboarding()) {
            return redirect()->route('beranda');
        }

        // Ambil rombel terurut per tingkat kelas dan nama
        $rombels = Rombel::orderBy('tingkat_kelas')->orderBy('nama_rombel')->get();

        return view('onboarding.index', compact('rombels'));
    }

    // Menyimpan pilihan kelas, rombel, dan semester siswa
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fase_kelas'     => ['required', 'in:10,11'],
            'rombel_id'      => ['required', 'exists:rombels,id'],
            'semester_aktif' => ['required', 'in:1,2'],
        ], [
            'fase_kelas.required'     => 'Silakan pilih kelas terlebih dahulu.',
            'rombel_id.required'      => 'Silakan pilih rombel kamu.',
            'semester_aktif.required' => 'Silakan pilih semester.',
        ]);

        $user = Auth::user();
        $user->update([
            'fase_kelas'     => $validated['fase_kelas'],
            'rombel_id'      => $validated['rombel_id'],
            'semester_aktif' => $validated['semester_aktif'],
        ]);

        return redirect()->route('beranda');
    }
}
