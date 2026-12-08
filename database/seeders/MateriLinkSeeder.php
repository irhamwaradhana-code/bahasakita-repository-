<?php

namespace Database\Seeders;

use App\Models\MateriLink;
use Illuminate\Database\Seeder;

class MateriLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            // Kelas 10
            [
                'kelas' => 10,
                'bab' => 1,
                'judul_bab' => 'Mengungkap Fakta Alam Secara Objektif (Teks Laporan Hasil Observasi)',
                'google_form_url' => 'https://forms.google.com',
                'deskripsi_tugas' => 'Latihan Pemahaman Teks Laporan Hasil Observasi (LHO)',
            ],
            [
                'kelas' => 10,
                'bab' => 2,
                'judul_bab' => 'Mengungkapkan Kritik Lewat Humor (Teks Anekdot)',
                'google_form_url' => 'https://forms.google.com',
                'deskripsi_tugas' => 'Kuis Analisis Kritik dan Struktur Teks Anekdot',
            ],
            [
                'kelas' => 10,
                'bab' => 3,
                'judul_bab' => 'Menyusuri Nilai dalam Cerita Lintas Zaman (Hikayat)',
                'google_form_url' => 'https://forms.google.com',
                'deskripsi_tugas' => 'Evaluasi Karakteristik dan Nilai Kehidupan Hikayat',
            ],
            [
                'kelas' => 10,
                'bab' => 4,
                'judul_bab' => 'Belajar Menjadi Negosiator Ulung (Teks Negosiasi)',
                'google_form_url' => 'https://forms.google.com',
                'deskripsi_tugas' => 'Latihan Praktik Tawar Menawar Teks Negosiasi',
            ],
            [
                'kelas' => 10,
                'bab' => 5,
                'judul_bab' => 'Memetik Keteladanan dari Biografi Tokoh Inspiratif (Teks Biografi)',
                'google_form_url' => 'https://forms.google.com',
                'deskripsi_tugas' => 'Refleksi Nilai Keteladanan dan Struktur Teks Biografi',
            ],
            [
                'kelas' => 10,
                'bab' => 6,
                'judul_bab' => 'Berkarya dan Berekspresi melalui Puisi (Teks Puisi)',
                'google_form_url' => 'https://forms.google.com',
                'deskripsi_tugas' => 'Apresiasi Unsur Fisik & Batin Karya Puisi',
            ],

            // Kelas 11
            [
                'kelas' => 11,
                'bab' => 1,
                'judul_bab' => 'Mengenalkan dan Mempromosikan Produk Pangan Lokal Indonesia (Teks Argumentasi & Poster)',
                'google_form_url' => 'https://forms.google.com',
                'deskripsi_tugas' => 'Uji Pemahaman Teks Argumentasi & Desain Poster Persuasi',
            ],
            [
                'kelas' => 11,
                'bab' => 2,
                'judul_bab' => 'Menyajikan Berita Inovasi yang Menghibur (Teks Berita & Vlog)',
                'google_form_url' => 'https://forms.google.com',
                'deskripsi_tugas' => 'Latihan Piramida Terbalik & Produksi Naskah Berita Vlog',
            ],
            [
                'kelas' => 11,
                'bab' => 3,
                'judul_bab' => 'Menggali Nilai Sejarah Bangsa lewat Cerita Pendek (Cerpen & Resensi)',
                'google_form_url' => 'https://forms.google.com',
                'deskripsi_tugas' => 'Analisis Unsur Intrinsik Cerpen & Sistematika Resensi',
            ],
            [
                'kelas' => 11,
                'bab' => 4,
                'judul_bab' => 'Menulis Puisi yang Menginspirasikan Adanya Kesempatan untuk Semua (Puisi & Musikalisasi)',
                'google_form_url' => 'https://forms.google.com',
                'deskripsi_tugas' => 'Transformasi Cerpen ke Puisi & Konsep Musikalisasi',
            ],
            [
                'kelas' => 11,
                'bab' => 5,
                'judul_bab' => 'Mengenal Keberagaman Indonesia lewat Pertunjukan Drama',
                'google_form_url' => 'https://forms.google.com',
                'deskripsi_tugas' => 'Bedah Naskah Drama (Wawancang & Kramagung) serta Pementasan',
            ],
            [
                'kelas' => 11,
                'bab' => 6,
                'judul_bab' => 'Berperan dalam Konservasi Alam Indonesia lewat Karya Ilmiah',
                'google_form_url' => 'https://forms.google.com',
                'deskripsi_tugas' => 'Evaluasi Sistematika & Kaidah Ragam Bahasa Karya Ilmiah',
            ],
        ];

        foreach ($links as $link) {
            MateriLink::updateOrCreate(
                ['kelas' => $link['kelas'], 'bab' => $link['bab']],
                $link
            );
        }
    }
}
