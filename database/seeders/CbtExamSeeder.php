<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Question;
use Illuminate\Database\Seeder;

class CbtExamSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Ujian UTS Kelas 10
        $exam10 = Exam::updateOrCreate([
            'tingkat_kelas' => '10',
            'semester'      => 1,
        ], [
            'judul'         => 'Ulangan Tengah Semester (UTS) Ganjil - Kelas 10',
            'deskripsi'     => 'Evaluasi Pemahaman Materi Bahasa Indonesia Fase E (Teks Laporan Hasil Observasi, Teks Anekdot, dan Hikayat).',
            'durasi_menit'  => 45,
            'is_active'     => true, // Default aktif (bisa dikunci oleh admin lewat sakelar)
            'kkm'           => 75,
        ]);

        $soalKelas10 = [
            [
                'nomor_urut'    => 1,
                'pertanyaan'    => 'Ciri utama dari teks laporan hasil observasi (LHO) yang membedakannya dengan teks deskripsi rekaan adalah bersifat...',
                'pilihan_a'     => 'Subjektif dan penuh imajinasi penulis',
                'pilihan_b'     => 'Objektif, faktual, dan dapat dibuktikan kebenarannya',
                'pilihan_c'     => 'Fiktif dengan gaya bahasa kiasan metafora',
                'pilihan_d'     => 'Persuasif mengajak pembaca membeli produk',
                'kunci_jawaban' => 'B',
                'bobot'         => 10,
                'pembahasan'    => 'Teks LHO disusun berdasarkan pengamatan fakta nyata secara objektif di lapangan tanpa opini bias.',
            ],
            [
                'nomor_urut'    => 2,
                'pertanyaan'    => 'Struktur teks laporan hasil observasi yang memuat klasifikasi pengenalan umum objek yang diamati disebut...',
                'pilihan_a'     => 'Pernyataan umum / definisi umum',
                'pilihan_b'     => 'Deskripsi bagian',
                'pilihan_c'     => 'Deskripsi manfaat',
                'pilihan_d'     => 'Penutup / simpulan',
                'kunci_jawaban' => 'A',
                'bobot'         => 10,
                'pembahasan'    => 'Pernyataan umum berisi pembuka atau informasi pengantar tentang objek yang dilaporkan.',
            ],
            [
                'nomor_urut'    => 3,
                'pertanyaan'    => 'Unsur utama dalam teks anekdot yang membedakannya dari lelucon biasa adalah adanya...',
                'pilihan_a'     => 'Tokoh binatang yang bisa berbicara',
                'pilihan_b'     => 'Kritik sosial atau sindiran yang mendidik di balik kelucuannya',
                'pilihan_c'     => 'Alur cerita yang sangat panjang dan rumit',
                'pilihan_d'     => 'Pantun pembuka di setiap paragraf',
                'kunci_jawaban' => 'B',
                'bobot'         => 10,
                'pembahasan'    => 'Anekdot tidak hanya bertujuan menghibur, melainkan menyampaikan kritik sosial secara halus.',
            ],
            [
                'nomor_urut'    => 4,
                'pertanyaan'    => 'Struktur teks anekdot yang menunjukkan awal terjadinya peristiwa atau puncak keganjilan cerita disebut bagian...',
                'pilihan_a'     => 'Abstraksi',
                'pilihan_b'     => 'Orientasi',
                'pilihan_c'     => 'Krisis',
                'pilihan_d'     => 'Koda',
                'kunci_jawaban' => 'C',
                'bobot'         => 10,
                'pembahasan'    => 'Krisis adalah bagian inti yang memuat konflik unik atau masalah menggelikan.',
            ],
            [
                'nomor_urut'    => 5,
                'pertanyaan'    => 'Ciri khas karya sastra Melayu klasik berbentuk hikayat yang menonjolkan kehidupan keluarga istana disebut...',
                'pilihan_a'     => 'Anonim',
                'pilihan_b'     => 'Istana sentris',
                'pilihan_c'     => 'Pralogis',
                'pilihan_d'     => 'Arkaisme',
                'kunci_jawaban' => 'B',
                'bobot'         => 10,
                'pembahasan'    => 'Istana sentris mengartikan bahwa latar cerita berfokus pada raja, pangeran, dan kehidupan kerajaan.',
            ],
            [
                'nomor_urut'    => 6,
                'pertanyaan'    => 'Kata-kata kuno yang sering muncul dalam hikayat seperti "hatta", "syahdan", dan "sebermula" digolongkan sebagai kata...',
                'pilihan_a'     => 'Arkaisme',
                'pilihan_b'     => 'Slang',
                'pilihan_c'     => 'Neologisme',
                'pilihan_d'     => 'Jargon',
                'kunci_jawaban' => 'A',
                'bobot'         => 10,
                'pembahasan'    => 'Kata arkais adalah kata-kata kuno yang sudah jarang digunakan dalam percakapan modern.',
            ],
            [
                'nomor_urut'    => 7,
                'pertanyaan'    => 'Kalimat yang mengandung konjungsi temporal kronologis dalam teks eksposisi/laporan adalah...',
                'pilihan_a'     => 'Hutan bakau sangat bermanfaat bagi ekosistem pesisir pantai.',
                'pilihan_b'     => 'Setelah air laut surut, para nelayan kemudian mulai mencari kepiting bakau.',
                'pilihan_c'     => 'Kondisi udara di kota besar semakin memprihatinkan karena polusi.',
                'pilihan_d'     => 'Wayang kulit merupakan warisan budaya adiluhung nusantara.',
                'kunci_jawaban' => 'B',
                'bobot'         => 10,
                'pembahasan'    => 'Kata "setelah" dan "kemudian" merupakan konjungsi penanda urutan waktu (temporal).',
            ],
            [
                'nomor_urut'    => 8,
                'pertanyaan'    => 'Tujuan utama penulisan teks laporan hasil observasi adalah untuk...',
                'pilihan_a'     => 'Mempengaruhi emosi pembaca agar menyetujui pendapat pribadi',
                'pilihan_b'     => 'Memberikan informasi faktual yang sistematis mengenai suatu objek atau situasi',
                'pilihan_c'     => 'Menghibur pembaca dengan petualangan tokoh utama',
                'pilihan_d'     => 'Mengajarkan cara memasak suatu makanan tradisional',
                'kunci_jawaban' => 'B',
                'bobot'         => 10,
                'pembahasan'    => 'LHO bertujuan mendokumentasikan dan memaparkan fakta hasil pengamatan secara transparan.',
            ],
            [
                'nomor_urut'    => 9,
                'pertanyaan'    => 'Nilai moral dalam karya sastra berkaitan erat dengan...',
                'pilihan_a'     => 'Adat istiadat turun-temurun suatu suku bangsa',
                'pilihan_b'     => 'Ajaran budi pekerti, etika, dan perilaku baik-buruk manusia',
                'pilihan_c'     => 'Hubungan manusia dengan Tuhan dan keyakinan spiritual',
                'pilihan_d'     => 'Kondisi ekonomi dan mata pencaharian tokoh',
                'kunci_jawaban' => 'B',
                'bobot'         => 10,
                'pembahasan'    => 'Nilai moral mengkaji etika perbuatan tokoh dalam berinteraksi dengan sesama.',
            ],
            [
                'nomor_urut'    => 10,
                'pertanyaan'    => 'Perhatikan kalimat: "D\'Topeng Museum memiliki lebih dari seribu koleksi topeng dari berbagai penjuru nusantara." Kalimat tersebut merupakan jenis kalimat...',
                'pilihan_a'     => 'Opini subjektif',
                'pilihan_b'     => 'Fakta empiris yang dapat diverifikasi',
                'pilihan_c'     => 'Pertanyaan retoris',
                'pilihan_d'     => 'Kritik tajam',
                'kunci_jawaban' => 'B',
                'bobot'         => 10,
                'pembahasan'    => 'Kalimat menyatakan data kuantitatif yang terbukti keberadaannya di lapangan (fakta).',
            ],
        ];

        // Hapus soal lama dan masukkan soal baru kelas 10
        Question::where('exam_id', $exam10->id)->delete();
        foreach ($soalKelas10 as $soal) {
            Question::create(array_merge($soal, ['exam_id' => $exam10->id]));
        }

        // 2. Ujian UTS Kelas 11
        $exam11 = Exam::updateOrCreate([
            'tingkat_kelas' => '11',
            'semester'      => 1,
        ], [
            'judul'         => 'Ulangan Tengah Semester (UTS) Ganjil - Kelas 11',
            'deskripsi'     => 'Evaluasi Pemahaman Materi Bahasa Indonesia Fase F (Teks Argumentasi, Teks Berita, dan Resensi Cerpen/Novel).',
            'durasi_menit'  => 45,
            'is_active'     => true, // Default aktif
            'kkm'           => 75,
        ]);

        $soalKelas11 = [
            [
                'nomor_urut'    => 1,
                'pertanyaan'    => 'Teks argumentasi bertujuan untuk meyakinkan pembaca melalui...',
                'pilihan_a'     => 'Alasan logis, bukti faktual, dan data objektif',
                'pilihan_b'     => 'Cerita fiktif penuh kejutan dan imajinasi',
                'pilihan_c'     => 'Runtutan langkah-langkah pembuatan barang',
                'pilihan_d'     => 'Deskripsi fisik suatu objek secara detail puitis',
                'kunci_jawaban' => 'A',
                'bobot'         => 10,
                'pembahasan'    => 'Teks argumentasi bersandar pada logika akal sehat yang diperkuat oleh data empiris.',
            ],
            [
                'nomor_urut'    => 2,
                'pertanyaan'    => 'Unsur 5W+1H dalam teks berita yang menjawab aspek latar tempat kejadian perkara adalah...',
                'pilihan_a'     => 'Who',
                'pilihan_b'     => 'Where',
                'pilihan_c'     => 'When',
                'pilihan_d'     => 'Why',
                'kunci_jawaban' => 'B',
                'bobot'         => 10,
                'pembahasan'    => 'Where menerangkan lokasi geografis berlangsungnya peristiwa berita.',
            ],
            [
                'nomor_urut'    => 3,
                'pertanyaan'    => 'Bagian teks berita yang memuat ringkasan fakta terpenting di awal tulisan disebut...',
                'pilihan_a'     => 'Ekor berita (tail)',
                'pilihan_b'     => 'Tubuh berita (body)',
                'pilihan_c'     => 'Kepala berita (lead)',
                'pilihan_d'     => 'Judul tambahan (sub-headline)',
                'kunci_jawaban' => 'C',
                'bobot'         => 10,
                'pembahasan'    => 'Kepala berita (lead) memuat pokok utama 5W+1H paling esensial dalam piramida terbalik.',
            ],
            [
                'nomor_urut'    => 4,
                'pertanyaan'    => 'Tujuan utama penulisan resensi buku sastra adalah...',
                'pilihan_a'     => 'Menjatuhkan martabat penulis di depan publik',
                'pilihan_b'     => 'Memberikan ulasan kritis mengenai kelebihan dan kelemahan karya sebagai panduan pembaca',
                'pilihan_c'     => 'Menyalin seluruh isi bab buku ke dalam media sosial',
                'pilihan_d'     => 'Menjual buku dengan potongan harga promosi',
                'kunci_jawaban' => 'B',
                'bobot'         => 10,
                'pembahasan'    => 'Resensi menyajikan pertimbangan berimbang nilai estetika dan mutu karya sastra.',
            ],
            [
                'nomor_urut'    => 5,
                'pertanyaan'    => 'Kalimat yang memuat konjungsi kausalitas (sebab-akibat) yang tepat adalah...',
                'pilihan_a'     => 'Diversifikasi pangan lokal terus digencarkan agar ketergantungan beras berkurang.',
                'pilihan_b'     => 'Petani menanam jagung kemudian memanennya saat musim kemarau tiba.',
                'pilihan_c'     => 'Sagu memiliki kandungan karbohidrat kompleks sehingga cocok untuk penderita diabetes.',
                'pilihan_d'     => 'Meskipun harga beras fluktuatif, masyarakat tetap mengonsumsinya.',
                'kunci_jawaban' => 'C',
                'bobot'         => 10,
                'pembahasan'    => 'Konjungsi "sehingga" menandakan hubungan akibat dari kandungan karbohidrat kompleks.',
            ],
            [
                'nomor_urut'    => 6,
                'pertanyaan'    => 'Dalam teks argumentasi, sebuah paragraf yang ide pokoknya terletak di akhir paragraf disebut...',
                'pilihan_a'     => 'Paragraf Deduktif',
                'pilihan_b'     => 'Paragraf Induktif',
                'pilihan_c'     => 'Paragraf Campuran',
                'pilihan_d'     => 'Paragraf Deskriptif',
                'kunci_jawaban' => 'B',
                'bobot'         => 10,
                'pembahasan'    => 'Paragraf induktif memaparkan penjelasan khusus terlebih dahulu lalu ditutup simpulan umum.',
            ],
            [
                'nomor_urut'    => 7,
                'pertanyaan'    => 'Unsur intrinsik cerpen yang menggambarkan perwatakan atau sifat para pelaku cerita disebut...',
                'pilihan_a'     => 'Latar (setting)',
                'pilihan_b'     => 'Alur (plot)',
                'pilihan_c'     => 'Penokohan (karakterisasi)',
                'pilihan_d'     => 'Sudut pandang (point of view)',
                'kunci_jawaban' => 'C',
                'bobot'         => 10,
                'pembahasan'    => 'Penokohan menyajikan profil mental, psikologis, dan tabiat tokoh di cerita.',
            ],
            [
                'nomor_urut'    => 8,
                'pertanyaan'    => 'Ciri khas bahasa jurnalistik yang efektif dan lugas adalah...',
                'pilihan_a'     => 'Bertele-tele dan penuh majas perbandingan yang sulit dipahami',
                'pilihan_b'     => 'Ringkas, padat, jelas, sederhana, dan mudah dimengerti khalayak',
                'pilihan_c'     => 'Menggunakan istilah kuno arkaik',
                'pilihan_d'     => 'Penuh singkatan gaul yang tidak baku',
                'kunci_jawaban' => 'B',
                'bobot'         => 10,
                'pembahasan'    => 'Bahasa jurnalistik mengutamakan keterbacaan tinggi dan kejelasan informasi.',
            ],
            [
                'nomor_urut'    => 9,
                'pertanyaan'    => 'Perhatikan kutipan: "Ubi jalar oranye kaya akan beta karoten yang dapat meningkatkan sistem kekebalan tubuh." Kalimat tersebut termasuk kategori...',
                'pilihan_a'     => 'Fakta ilmiah',
                'pilihan_b'     => 'Asumsi pribadi',
                'pilihan_c'     => 'Slogan komersial',
                'pilihan_d'     => 'Majas personifikasi',
                'kunci_jawaban' => 'A',
                'bobot'         => 10,
                'pembahasan'    => 'Kandungan nutrisi beta karoten pada ubi jalar adalah fakta sains yang teruji secara laboratoris.',
            ],
            [
                'nomor_urut'    => 10,
                'pertanyaan'    => 'Kelemahan atau kritik terhadap cerpen dalam teks resensi sebaiknya disampaikan dengan bahasa yang...',
                'pilihan_a'     => 'Menghina dan mengejek kemampuan penulis',
                'pilihan_b'     => 'Sopan, santun, objektif, dan bersifat membangun (konstruktif)',
                'pilihan_c'     => 'Menyindir dengan kata-kata kasar',
                'pilihan_d'     => 'Mengabaikan fakta isi buku',
                'kunci_jawaban' => 'B',
                'bobot'         => 10,
                'pembahasan'    => 'Kritik sastra yang bermutu selalu mengedepankan etika kebahasaan dan masukan konstruktif.',
            ],
        ];

        Question::where('exam_id', $exam11->id)->delete();
        foreach ($soalKelas11 as $soal) {
            Question::create(array_merge($soal, ['exam_id' => $exam11->id]));
        }
    }
}
