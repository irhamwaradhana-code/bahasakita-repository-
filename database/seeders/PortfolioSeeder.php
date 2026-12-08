<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', 'siswa')->get();

        foreach ($students as $student) {
            // Update fields jika belum ada
            if (!$student->sekolah) {
                $student->sekolah = 'SMK Wikrama Bogor';
            }
            if (!$student->rayon) {
                $student->rayon = 'Ciawi 1';
            }
            if (!$student->pembimbing_siswa) {
                $student->pembimbing_siswa = 'pa jm';
            }
            if (!$student->nis) {
                $student->nis = '12209' . str_pad($student->id, 3, '0', STR_PAD_LEFT);
            }
            $student->save();

            // Beri sample portofolio jika belum punya
            if ($student->portfolios()->count() === 0) {
                Portfolio::create([
                    'user_id'       => $student->id,
                    'judul'         => 'Esai: Revitalisasi Bahasa Daerah di Era Digital',
                    'tingkat_kelas' => 'Kelas 10',
                    'deskripsi'     => 'Analisis mendalam mengenai tantangan eksistensi aksara dan bahasa daerah di media sosial, serta rekomendasi solutif berbasis gamifikasi untuk gen-Z.',
                    'gambar_cover'  => 'portfolios/cover-1.jpg',
                    'status'        => 'Terverifikasi',
                    'nilai'         => 98,
                ]);

                Portfolio::create([
                    'user_id'       => $student->id,
                    'judul'         => 'Peta Pikiran Unsur Intrinsik Hikayat',
                    'tingkat_kelas' => 'Kelas 10',
                    'deskripsi'     => 'Visualisasi relasi karakter, latar istana sentris, kemustahilan, dan kesaktian tokoh utama dalam hikayat klasik Indonesia menggunakan diagram alir interaktif.',
                    'gambar_cover'  => 'portfolios/cover-2.jpg',
                    'status'        => 'Terverifikasi',
                    'nilai'         => 92,
                ]);

                Portfolio::create([
                    'user_id'       => $student->id,
                    'judul'         => 'Resensi Novel Ronggeng Dukuh Paruk',
                    'tingkat_kelas' => 'Kelas 11',
                    'deskripsi'     => 'Tinjauan kritis mengenai sosiologi masyarakat pedesaan Jawa tengah, penggambaran realisme magis, dan gaya bahasa puitis khas Ahmad Tohari.',
                    'gambar_cover'  => 'portfolios/cover-3.jpg',
                    'status'        => 'Draft Ulasan',
                    'nilai'         => null,
                ]);
            }
        }
    }
}
