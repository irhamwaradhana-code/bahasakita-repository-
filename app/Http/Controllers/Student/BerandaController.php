<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ReadingProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BerandaController extends Controller
{
    /**
     * Menampilkan halaman beranda siswa beserta grafik progres membaca materi.
     */
    public function index()
    {
        $user = Auth::user();

        // Daftar 6 Bab Resmi Kelas 10 (Fase E)
        $babListKelas10 = [
            1 => 'Menyingkap Fakta Melalui Teks Laporan Hasil Observasi',
            2 => 'Mengungkapkan Kritik Lewat Teks Anekdot',
            3 => 'Menyusuri Nilai Kearifan dalam Hikayat',
            4 => 'Belajar Bernegosiasi untuk Kesepakatan Bersama',
            5 => 'Memetik Keteladanan dari Teks Biografi Tokoh',
            6 => 'Berkarya dan Berekspresi Lewat Antologi Puisi',
        ];

        // Daftar 6 Bab Resmi Kelas 11 (Fase F)
        $babListKelas11 = [
            1 => 'Mengenalkan Produk Pangan Lokal Indonesia (Teks Argumentasi)',
            2 => 'Menyajikan Berita Inovasi yang Menghibur dan Akurat',
            3 => 'Menggali Nilai Moral dan Kehidupan dalam Cerpen',
            4 => 'Menulis Puisi yang Menginspirasi Kebangsaan',
            5 => 'Mengenal Keberagaman Budaya Melalui Pementasan Drama',
            6 => 'Berperan dalam Konservasi Alam Melalui Karya Ilmiah',
        ];

        // Ambil riwayat membaca siswa dari database
        $userProgress = ReadingProgress::where('user_id', $user->id)->get();

        // Pemetaan bab yang sudah dibaca
        $readBabKelas10 = $userProgress->where('kelas', 10)->keyBy('bab');
        $readBabKelas11 = $userProgress->where('kelas', 11)->keyBy('bab');

        $countRead10 = $readBabKelas10->count();
        $percent10 = round(($countRead10 / 6) * 100);

        $countRead11 = $readBabKelas11->count();
        $percent11 = round(($countRead11 / 6) * 100);

        // Kelas aktif siswa (default: 10 jika belum diatur)
        $faseAktif = (int) ($user->fase_kelas ?: 10);
        $activePercent = ($faseAktif == 11) ? $percent11 : $percent10;
        $activeCountRead = ($faseAktif == 11) ? $countRead11 : $countRead10;

        // Total progres gabungan
        $totalBab = 12;
        $totalRead = $countRead10 + $countRead11;
        $totalPercent = round(($totalRead / $totalBab) * 100);

        return view('student.beranda', compact(
            'user',
            'babListKelas10',
            'babListKelas11',
            'readBabKelas10',
            'readBabKelas11',
            'countRead10',
            'percent10',
            'countRead11',
            'percent11',
            'faseAktif',
            'activePercent',
            'activeCountRead',
            'totalRead',
            'totalPercent'
        ));
    }
}
