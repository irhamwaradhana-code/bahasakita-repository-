<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rombel;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama Dashboard Admin
     */
    public function index()
    {
        $totalSiswa = User::where('role', 'siswa')->count();
        $totalRombel = Rombel::count();
        $rombels = Rombel::withCount('users')->orderBy('tingkat_kelas')->orderBy('nama_rombel')->get();

        return view('admin.dashboard', compact('totalSiswa', 'totalRombel', 'rombels'));
    }
}
