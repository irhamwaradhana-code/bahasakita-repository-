<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MateriController extends Controller
{
    /**
     * Menampilkan daftar materi Bahasa Indonesia Kelas 10 (Fase E)
     */
    public function kelas10()
    {
        return $this->renderMateriIndex(10);
    }

    /**
     * Menampilkan daftar materi Bahasa Indonesia Kelas 11 (Fase F)
     */
    public function kelas11()
    {
        return $this->renderMateriIndex(11);
    }

    /**
     * Render daftar materi untuk kelas 10 atau 11 menggunakan view terpadu.
     */
    private function renderMateriIndex(int $kelas)
    {
        $fase = $kelas == 10 ? 'E' : 'F';
        $materiList = $this->getDaftarBabByKelas($kelas);
        $semester1 = array_slice($materiList, 0, 3, true);
        $semester2 = array_slice($materiList, 3, 3, true);

        return view('student.materi.index', compact('kelas', 'fase', 'semester1', 'semester2'));
    }

    /**
     * Data metadata 6 bab per kelas.
     */
    private function getDaftarBabByKelas(int $kelas): array
    {
        if ($kelas === 10) {
            return [
                1 => [
                    'nomor' => 1,
                    'judul' => 'Teks Laporan Hasil Observasi',
                    'deskripsi' => 'Memahami cara menganalisis keakuratan fakta, struktur teks, ciri kebahasaan, serta menuliskan laporan hasil observasi yang valid tentang lingkungan sekitar.',
                    'durasi' => '45 Menit',
                ],
                2 => [
                    'nomor' => 2,
                    'judul' => 'Teks Anekdot',
                    'deskripsi' => 'Mengapresiasi cerita singkat lucu yang mengandung sindiran sosial. Menganalisis humor, menyampaikan kritik tersirat, dan memproduksi teks anekdot secara kritis.',
                    'durasi' => '45 Menit',
                ],
                3 => [
                    'nomor' => 3,
                    'judul' => 'Menyusuri Nilai dalam Hikayat',
                    'deskripsi' => 'Mengeksplorasi nilai kearifan lokal, religi, dan moral dalam prosa lama hikayat serta mengadaptasikannya menjadi cerita pendek kontemporer yang relevan.',
                    'durasi' => '50 Menit',
                ],
                4 => [
                    'nomor' => 4,
                    'judul' => 'Belajar Bernegosiasi',
                    'deskripsi' => 'Menguasai teknik komunikasi persuasif untuk mencapai kesepakatan win-win solution dalam berbagai konteks sosial dan formal.',
                    'durasi' => '40 Menit',
                ],
                5 => [
                    'nomor' => 5,
                    'judul' => 'Memetik Keteladanan dari Biografi',
                    'deskripsi' => 'Meneladani karakter unggul dan perjuangan tokoh bangsa melalui analisis teks biografi serta mempublikasikannya secara menarik.',
                    'durasi' => '45 Menit',
                ],
                6 => [
                    'nomor' => 6,
                    'judul' => 'Berkarya Puisi',
                    'deskripsi' => 'Memahami unsur fisik dan batin puisi, mengekspresikan gagasan estetis, serta mementaskan pembacaan puisi dengan penghayatan mendalam.',
                    'durasi' => '50 Menit',
                ],
            ];
        }

        return [
            1 => [
                'nomor' => 1,
                'judul' => 'Mengenalkan dan Mempromosikan Produk Pangan Lokal Indonesia',
                'deskripsi' => 'Memahami struktur dan ciri kebahasaan teks argumentasi serta menyusun teks persuasi berupa pamflet dan poster promosi kekayaan pangan nusantara.',
                'durasi' => '45 Menit',
            ],
            2 => [
                'nomor' => 2,
                'judul' => 'Menyajikan Berita Inovasi yang Menghibur',
                'deskripsi' => 'Menemukan informasi aktual dan akurat, memilah fakta dan opini secara kritis, serta memproduksi teks berita dan vlog inovasi yang komunikatif.',
                'durasi' => '45 Menit',
            ],
            3 => [
                'nomor' => 3,
                'judul' => 'Menggali Nilai Moral dalam Cerpen',
                'deskripsi' => 'Mengapresiasi karya fiksi cerpen, menganalisis unsur intrinsik-ekstrinsik, dan memetik pesan moral kehidupan untuk diterapkan dalam keseharian.',
                'durasi' => '50 Menit',
            ],
            4 => [
                'nomor' => 4,
                'judul' => 'Menulis Puisi yang Menginspirasi Kebangsaan',
                'deskripsi' => 'Memahami pesan patriotisme dan kebangsaan dalam karya puisi serta menyusun antologi puisi bertema kecintaan pada tanah air.',
                'durasi' => '45 Menit',
            ],
            5 => [
                'nomor' => 5,
                'judul' => 'Mengenal Keberagaman Budaya Lewat Seni Drama',
                'deskripsi' => 'Mengidentifikasi dialog, konflik, dan penokohan dalam naskah drama serta menyelenggarakan pementasan drama budaya kolaboratif.',
                'durasi' => '60 Menit',
            ],
            6 => [
                'nomor' => 6,
                'judul' => 'Berperan dalam Konservasi Alam Lewat Karya Ilmiah',
                'deskripsi' => 'Mengembangkan daya kritis melalui penyusunan karya ilmiah bertema kelestarian lingkungan hidup dan mempresentasikannya secara akademik.',
                'durasi' => '55 Menit',
            ],
        ];
    }

    /**
     * Menampilkan halaman detail baca materi per BAB beserta Google Form latihan
     */
    public function show($kelas, $bab)
    {
        $bab = (int) $bab;
        $kelas = (int) $kelas;

        if (!in_array($kelas, [10, 11]) || $bab < 1 || $bab > 6) {
            abort(404, 'Materi pembelajaran tidak ditemukan.');
        }

        $materi = $this->getMateriDetail($kelas, $bab);

        // Ambil URL Google Form dinamis dari database jika admin telah mengubahnya
        $linkDb = \App\Models\MateriLink::where('kelas', $kelas)->where('bab', $bab)->first();
        if ($linkDb && !empty($linkDb->google_form_url)) {
            $materi['google_form_url'] = $linkDb->google_form_url;
            if (!empty($linkDb->deskripsi_tugas)) {
                $materi['deskripsi_tugas'] = $linkDb->deskripsi_tugas;
            }
        }

        // Catat otomatis progres membaca siswa
        if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->isSiswa()) {
            \App\Models\ReadingProgress::updateOrCreate(
                [
                    'user_id' => \Illuminate\Support\Facades\Auth::id(),
                    'kelas'   => $kelas,
                    'bab'     => $bab,
                ],
                [
                    'is_completed' => true,
                    'last_read_at' => now(),
                ]
            );
        }

        return view('student.materi.show', compact('materi', 'kelas', 'bab'));
    }

    /**
     * Data bank materi Kurikulum Merdeka Fase E & F
     */
    private function getMateriDetail(int $kelas, int $bab): array
    {
        $database = [
            10 => [
                1 => [
                    'bab' => 1,
                    'kelas' => 10,
                    'fase' => 'Fase E',
                    'semester' => 'Semester 1 (Ganjil)',
                    'judul' => 'Mengungkap Fakta Alam Secara Objektif (Teks Laporan Hasil Observasi)',
                    'estimasi' => '45 Menit',
                    'google_form_url' => 'https://forms.google.com',
                    'tujuan_pembelajaran' => [
                        'Memahami pengertian dan tujuan teks Laporan Hasil Observasi (LHO).',
                        'Mengidentifikasi ciri-ciri teks LHO (objektif, universal/global, dan sistematis).',
                        'Menganalisis struktur teks LHO (pernyataan umum, deskripsi bagian, deskripsi manfaat).',
                        'Menguasai kaidah kebahasaan teks LHO: kalimat definisi, deskripsi, imbuhan di-, dan istilah ilmiah.',
                    ],
                    'sections' => [
                        [
                            'id' => 'pengertian',
                            'judul' => '1. Pengertian dan Tujuan Teks LHO',
                            'isi' => 'Teks Laporan Hasil Observasi (LHO) adalah teks yang menyajikan informasi faktual, objektif, dan sistematis mengenai suatu objek—seperti fenomena alam, hewan, tumbuhan, atau peristiwa sosial—berdasarkan pengamatan langsung. Tujuan utamanya adalah memberikan wawasan kepada pembaca mengenai klasifikasi dan karakteristik suatu objek tanpa memasukkan opini pribadi penulis.',
                            'poin_kunci' => [
                                'Objektif: Disajikan apa adanya sesuai fakta di lapangan, bukan berdasarkan asumsi atau perasaan penulis.',
                                'Universal dan Global: Objek yang dibahas bersifat umum (misalnya membahas "Kucing" sebagai spesies, bukan "Kucing peliharaan saya yang bernama Miko").',
                                'Sistematis: Disusun berurutan dari hal yang paling umum menuju rincian yang paling khusus.',
                            ],
                            'contoh_teks' => 'Belalang anggrek (Hymenopus coronatus) adalah salah satu jenis belalang sentadu yang hidup di hutan hujan Asia Tenggara. Objek ini diobservasi secara menyeluruh mulai dari ciri morfologi hingga perilakunya.',
                        ],
                        [
                            'id' => 'struktur',
                            'judul' => '2. Struktur Teks LHO',
                            'isi' => 'Teks LHO disusun atas tiga bagian utama yang runtut dan logis:',
                            'poin_kunci' => [
                                'Pernyataan Umum / Klasifikasi: Pembuka yang memuat definisi objek, nama ilmiah (jika ada), serta pengelompokan objek secara garis besar.',
                                'Deskripsi Bagian: Inti laporan yang merinci bagian-bagian objek, ciri fisik, anatomi, habitat, makanan, atau perilakunya secara mendalam.',
                                'Deskripsi Manfaat / Simpulan: Penutup yang memaparkan kegunaan atau peran objek tersebut bagi manusia maupun ekosistem, diikuti ringkasan singkat.',
                            ],
                            'contoh_teks' => 'Pernyataan Umum: "Belalang anggrek adalah belalang sentadu yang memiliki bentuk menyerupai bunga anggrek."',
                        ],
                        [
                            'id' => 'kebahasaan',
                            'judul' => '3. Kaidah Kebahasaan Teks LHO',
                            'isi' => 'Ciri kebahasaan penting yang harus diperhatikan dalam penulisan teks LHO:',
                            'poin_kunci' => [
                                'Kalimat Definisi: Menjelaskan pengertian objek menggunakan kata penghubung adalah, merupakan, yaitu, ialah. (Contoh: Belalang anggrek adalah salah satu jenis belalang sentadu yang hidup di Asia Tenggara).',
                                'Kalimat Deskripsi: Menggambarkan sifat atau ciri fisik objek. (Contoh: Tubuhnya berwarna putih kemerahan menyerupai kelopak bunga).',
                                'Penggunaan Imbuhan di-: Membedakan di- sebagai awalan kata kerja pasif yang ditulis serangkai (ditemukan, dimakan) dan di sebagai kata depan penunjuk tempat yang ditulis terpisah (di hutan, di atas pohon).',
                                'Istilah Ilmiah: Menggunakan kosakata teknis sesuai bidang ilmu, seperti ekosistem, mamalia, fotosintesis, atau nokturnal.',
                            ],
                            'contoh_teks' => 'Penulisan awalan vs kata depan: "Belalang anggrek ditemukan (serangkai) oleh peneliti di hutan (terpisah) tropis."',
                        ],
                    ],
                ],
                2 => [
                    'bab' => 2,
                    'kelas' => 10,
                    'fase' => 'Fase E',
                    'semester' => 'Semester 1 (Ganjil)',
                    'judul' => 'Mengungkapkan Kritik Lewat Humor (Teks Anekdot)',
                    'estimasi' => '45 Menit',
                    'google_form_url' => 'https://forms.google.com',
                    'tujuan_pembelajaran' => [
                        'Memahami pengertian dan fungsi sosial teks anekdot sebagai sarana kritik yang santun.',
                        'Menganalisis struktur teks anekdot: Orientasi, Komplikasi, dan Evaluasi.',
                        'Membedakan pertanyaan retoris, majas sindiran (ironi, sinisme, sarkasme), kata kerja material, dan konjungsi temporal.',
                    ],
                    'sections' => [
                        [
                            'id' => 'pengertian',
                            'judul' => '1. Pengertian dan Fungsi Teks Anekdot',
                            'isi' => 'Teks anekdot adalah cerita singkat yang menarik dan mengundang tawa, namun menyimpan kritik sosial terhadap fenomena masyarakat, layanan publik, atau perilaku tokoh penting. Berbeda dengan humor biasa yang hanya bertujuan menghibur, anekdot menggunakan kelucuan sebagai "bungkus" agar kritik tersampaikan secara santun dan tidak menyinggung secara frontal.',
                            'poin_kunci' => [
                                'Bukan sekadar lelucon kosong, melainkan memiliki muatan pesan kritik sosial.',
                                'Menyampaikan sindiran terhadap kebijakan publik, pejabat, atau kebiasaan buruk masyarakat.',
                                'Menggunakan bahasa santun dan tersirat (halus).',
                            ],
                            'contoh_teks' => 'Seorang warga melapor: "Pak RT, lampu jalan sudah mati 3 bulan." Pak RT menjawab: "Bagus dong, warga kita jadi lebih hemat listrik dan romantis saat pulang malam!"',
                        ],
                        [
                            'id' => 'struktur',
                            'judul' => '2. Struktur Teks Anekdot',
                            'isi' => 'Teks anekdot tersusun atas 3 bagian pokok:',
                            'poin_kunci' => [
                                'Orientasi: Bagian awal cerita yang memperkenalkan latar waktu, tempat, suasana, dan tokoh-tokoh yang terlibat.',
                                'Komplikasi: Bagian utama tempat konflik mulai muncul hingga memuncak pada unsur kelucuan (punchline) atau sindiran tajam yang menjadi inti kritik.',
                                'Evaluasi: Bagian penutup yang berisi komentar penulis, reaksi tokoh, atau penyelesaian masalah (bagian ini bersifat opsional).',
                            ],
                            'contoh_teks' => 'Puncak kelucuan (punchline) pada bagian komplikasi adalah kunci keberhasilan sebuah teks anekdot.',
                        ],
                        [
                            'id' => 'kebahasaan',
                            'judul' => '3. Kaidah Kebahasaan Teks Anekdot',
                            'isi' => 'Unsur kebahasaan khas yang sering digunakan dalam teks anekdot:',
                            'poin_kunci' => [
                                'Pertanyaan Retoris: Kalimat tanya yang tidak memerlukan jawaban karena jawabannya sudah jelas, digunakan untuk menyindir. (Contoh: “Apakah Bapak tidak tahu kalau jalan ini sudah berlubang sejak tahun lalu?”)',
                                'Majas Sindiran Ironi: Sindiran halus menggunakan kata berkebalikan. (Contoh: "Rapi sekali kamarmu sampai lantai tidak terlihat.").',
                                'Majas Sindiran Sinisme: Sindiran langsung yang agak kasar. (Contoh: "Untuk apa belajar tinggi kalau masih suka membuang sampah sembarangan.").',
                                'Majas Sindiran Sarkasme: Sindiran sangat tajam dan menyakitkan.',
                                'Kata Kerja Material: Kata kerja yang menunjukkan aktivitas fisik (mengetuk, berlari, menandatangani).',
                                'Konjungsi Temporal: Kata hubung penanda urutan waktu (kemudian, lalu, setelah itu, akhirnya).',
                            ],
                            'contoh_teks' => 'Penggunaan ironi: "Bagus sekali nilaimu, merah semua seperti bendera upacara."',
                        ],
                    ],
                ],
                3 => [
                    'bab' => 3,
                    'kelas' => 10,
                    'fase' => 'Fase E',
                    'semester' => 'Semester 1 (Ganjil)',
                    'judul' => 'Menyusuri Nilai dalam Cerita Lintas Zaman (Hikayat)',
                    'estimasi' => '45 Menit',
                    'google_form_url' => 'https://forms.google.com',
                    'tujuan_pembelajaran' => [
                        'Memahami pengertian hikayat sebagai karya sastra Melayu klasik.',
                        'Mengidentifikasi karakteristik hikayat (kemustahilan, kesaktian tokoh, anonim, istana sentris, alur berbingkai).',
                        'Menemukan nilai-nilai kehidupan dalam hikayat (agama, moral, sosial, budaya).',
                        'Mengenali kaidah kebahasaan kata arkais dan majas klasik.',
                    ],
                    'sections' => [
                        [
                            'id' => 'pengertian',
                            'judul' => '1. Pengertian dan Fungsi Hikayat',
                            'isi' => 'Hikayat adalah karya sastra Melayu klasik berbentuk prosa panjang yang mengisahkan kehidupan keluarga kerajaan, kaum bangsawan, atau tokoh-tokoh sakti. Pada masa lalu, hikayat berfungsi sebagai media hiburan, pembangkit semangat juang, sekaligus sarana pewarisan nilai moral kepada masyarakat.',
                            'poin_kunci' => [
                                'Prosa narasi Melayu klasik.',
                                'Berisi teladan kepahlawanan, moral, dan tata krama.',
                                'Disebarkan secara turun-temurun dalam tradisi lisan dan manuskrip kuno.',
                            ],
                            'contoh_teks' => 'Hikayat Si Miskin, Hikayat Hang Tuah, dan Hikayat Indera Bangsawan.',
                        ],
                        [
                            'id' => 'karakteristik',
                            'judul' => '2. Karakteristik Hikayat',
                            'isi' => 'Hikayat memiliki ciri khas yang membedakannya dengan cerpen modern:',
                            'poin_kunci' => [
                                'Kemustahilan: Mengandung peristiwa yang tidak masuk akal di dunia nyata (misalnya bayi lahir membawa pedang atau manusia bisa terbang).',
                                'Kesaktian Tokoh: Tokoh utama digambarkan memiliki kekuatan supranatural untuk mengalahkan musuh.',
                                'Anonim: Pengarangnya tidak diketahui karena awalnya disebarkan secara lisan dari mulut ke mulut.',
                                'Istana Sentris: Latar tempat dan konflik berpusat di lingkungan kerajaan atau istana.',
                                'Alur Berbingkai: Terdapat cerita lain yang disisipkan di dalam cerita utama.',
                            ],
                            'contoh_teks' => 'Kemustahilan: Putri bungsu keluar dari kuntum bunga teratai emas di tengah danau terlarang.',
                        ],
                        [
                            'id' => 'nilai-nilai',
                            'judul' => '3. Nilai-Nilai Kehidupan dalam Hikayat',
                            'isi' => 'Meskipun bernuansa kuno, hikayat sarat akan nilai luhur yang abadi:',
                            'poin_kunci' => [
                                'Nilai Agama (Religi): Ajaran ketuhanan, doa, dan kepasrahan kepada Sang Pencipta.',
                                'Nilai Moral: Sikap jujur, adil, menepati janji, dan berbakti kepada orang tua.',
                                'Nilai Sosial: Sikap saling menolong, dermawan, dan tidak membeda-bedakan status sosial.',
                                'Nilai Budaya: Adat istiadat, tata krama kerajaan, serta tradisi masyarakat Melayu kuno.',
                            ],
                            'contoh_teks' => 'Nilai Moral: Raja yang bijaksana selalu mendengarkan nasihat para alim ulama sebelum memutuskan perkara rakyatnya.',
                        ],
                        [
                            'id' => 'kebahasaan',
                            'judul' => '4. Kaidah Kebahasaan Hikayat',
                            'isi' => 'Bahasa hikayat ditandai dengan penggunaan kata-kata klasik:',
                            'poin_kunci' => [
                                'Kata Arkais: Kosakata klasik yang sudah jarang digunakan dalam bahasa modern, seperti hatta (lalu), syahdan (selanjutnya), titah (perintah raja), upeti (pajak), dan mahligai (istana).',
                                'Majas: Sering memakai antonomasia (menyebut tokoh berdasarkan ciri khasnya, seperti Si Miskin), hiperbola (melebih-lebihkan), simile (perbandingan dengan kata bagai, seperti), dan personifikasi.',
                            ],
                            'contoh_teks' => '"Hatta maka beberapa lamanya baginda pun berjalan, sampailah baginda di tepi sungai yang berpasir emas."',
                        ],
                    ],
                ],
                4 => [
                    'bab' => 4,
                    'kelas' => 10,
                    'fase' => 'Fase E',
                    'semester' => 'Semester 2 (Genap)',
                    'judul' => 'Belajar Menjadi Negosiator Ulung (Teks Negosiasi)',
                    'estimasi' => '45 Menit',
                    'google_form_url' => 'https://forms.google.com',
                    'tujuan_pembelajaran' => [
                        'Memahami pengertian dan tujuan teks negosiasi untuk mencapai kesepakatan adil (win-win solution).',
                        'Mengidentifikasi struktur teks negosiasi: Orientasi, Pengajuan, Penawaran, dan Persetujuan.',
                        'Menguasai kaidah kebahasaan: bahasa persuasif, tuturan pasangan, kalimat bersyarat, dan pronomina.',
                    ],
                    'sections' => [
                        [
                            'id' => 'pengertian',
                            'judul' => '1. Pengertian dan Tujuan Teks Negosiasi',
                            'isi' => 'Teks negosiasi adalah teks yang merekam proses interaksi sosial antara dua pihak atau lebih yang memiliki perbedaan kepentingan untuk mencapai kesepakatan bersama (win-win solution). Negosiasi yang baik tidak mencari pihak yang menang atau kalah, melainkan titik tengah yang saling menguntungkan.',
                            'poin_kunci' => [
                                'Mencari jalan keluar bersama atas perbedaan sudut pandang atau kepentingan.',
                                'Menghasilkan kesepakatan yang saling menguntungkan kedua pihak (win-win solution).',
                                'Didasari atas musyawarah dan komunikasi yang beradab dan santun.',
                            ],
                            'contoh_teks' => 'Negosiasi jual beli antara pembeli dan pedagang, atau negosiasi antara pengurus OSIS dengan pihak sekolah terkait anggaran kegiatan.',
                        ],
                        [
                            'id' => 'struktur',
                            'judul' => '2. Struktur Teks Negosiasi',
                            'isi' => 'Tahapan alur teks negosiasi:',
                            'poin_kunci' => [
                                'Orientasi: Pembukaan interaksi, biasanya berupa salam, sapaan, dan penyampaian maksud awal.',
                                'Pengajuan: Pihak pertama menyampaikan permintaan, keinginan, atau usulan awal.',
                                'Penawaran: Bagian paling krusial tempat terjadinya tawar-menawar, penyampaian argumen logis, dan pencarian solusi alternatif.',
                                'Persetujuan: Tercapainya kata sepakat yang diterima kedua belah pihak, biasanya ditutup dengan ucapan terima kasih atau salam perpisahan.',
                            ],
                            'contoh_teks' => 'Penawaran: "Bagaimana jika kami sediakan potongan harga 10% dengan syarat pembayaran diselesaikan dalam 14 hari kerja?"',
                        ],
                        [
                            'id' => 'kebahasaan',
                            'judul' => '3. Kaidah Kebahasaan Negosiasi',
                            'isi' => 'Ciri kebahasaan dalam teks negosiasi:',
                            'poin_kunci' => [
                                'Bahasa Persuasif: Kalimat yang bersifat membujuk dan meyakinkan secara halus tanpa memaksa. (Contoh: “Jika Kakak ambil dua pasang, saya bisa beri potongan harga khusus.”)',
                                'Tuturan Pasangan: Pola dialog yang saling merespons secara alami (mengucapkan salam–membalas salam, menawarkan–menerima/menolak, mengusulkan–menyetujui).',
                                'Kalimat Bersyarat: Menggunakan kata hubung syarat seperti jika, apabila, kalau, asalkan.',
                                'Pronomina (Kata Ganti Orang): Menggunakan kata ganti seperti saya, Anda, kami, Bapak/Ibu untuk menjaga kesantunan.',
                            ],
                            'contoh_teks' => 'Tuturan pasangan: Penjual: "Selamat pagi Kak, ada yang bisa dibantu?" &bull; Pembeli: "Selamat pagi, saya mau cari kain batik tulis."',
                        ],
                    ],
                ],
                5 => [
                    'bab' => 5,
                    'kelas' => 10,
                    'fase' => 'Fase E',
                    'semester' => 'Semester 2 (Genap)',
                    'judul' => 'Memetik Keteladanan dari Biografi Tokoh Inspiratif (Teks Biografi)',
                    'estimasi' => '45 Menit',
                    'google_form_url' => 'https://forms.google.com',
                    'tujuan_pembelajaran' => [
                        'Memahami pengertian teks biografi dan perbedaannya dengan autobiografi.',
                        'Menganalisis struktur teks biografi: Orientasi, Masalah dan Peristiwa Penting, serta Reorientasi.',
                        'Mengidentifikasi kaidah kebahasaan: kata ganti orang ketiga tunggal, kata kerja tindakan, adjektiva, kata kerja pasif, dan penanda waktu.',
                    ],
                    'sections' => [
                        [
                            'id' => 'pengertian',
                            'judul' => '1. Pengertian Teks Biografi',
                            'isi' => 'Teks biografi adalah teks yang mengisahkan riwayat hidup seorang tokoh—baik pahlawan, ilmuwan, seniman, maupun pengusaha—yang ditulis oleh orang lain. Berbeda dengan autobiografi (yang ditulis sendiri oleh tokohnya), biografi berfokus pada perjalanan hidup, perjuangan menghadapi rintangan, pencapaian, serta nilai keteladanan yang dapat menginspirasi pembaca.',
                            'poin_kunci' => [
                                'Memaparkan fakta nyata kehidupan tokoh terkemuka.',
                                'Ditulis oleh orang lain (sudut pandang orang ketiga).',
                                'Mengedepankan keteladanan karakter, etos kerja, dan kontribusi bagi masyarakat.',
                            ],
                            'contoh_teks' => 'Biografi Ki Hajar Dewantara, B.J. Habibie, Dewi Sartika, atau Mohammad Hatta.',
                        ],
                        [
                            'id' => 'struktur',
                            'judul' => '2. Struktur Teks Biografi',
                            'isi' => 'Struktur baku teks biografi terdiri dari tiga komponen:',
                            'poin_kunci' => [
                                'Orientasi: Pengenalan identitas tokoh secara umum, meliputi nama lengkap, tempat dan tanggal lahir, latar belakang keluarga, serta riwayat pendidikan awal.',
                                'Masalah dan Peristiwa Penting: Rangkaian kisah kronologis mengenai perjalanan karier, tantangan besar yang dihadapi, kegagalan, hingga keberhasilan tokoh tersebut.',
                                'Reorientasi: Bagian penutup yang berisi simpulan, pandangan penulis terhadap tokoh, atau rangkuman nilai keteladanan yang bisa dipetik (bersifat opsional).',
                            ],
                            'contoh_teks' => 'Masalah dan Peristiwa: Masa-masa perjuangan B.J. Habibie saat menempuh studi teknik penerbangan di Jerman di tengah keterbatasan finansial.',
                        ],
                        [
                            'id' => 'kebahasaan',
                            'judul' => '3. Kaidah Kebahasaan Biografi',
                            'isi' => 'Ciri kebahasaan dalam teks biografi:',
                            'poin_kunci' => [
                                'Kata Ganti Orang Ketiga Tunggal: Menggunakan ia, dia, atau beliau (digunakan sebagai bentuk penghormatan).',
                                'Kata Kerja Tindakan: Menggambarkan aktivitas nyata yang dilakukan tokoh (mendirikan, memperjuangkan, menulis, meneliti).',
                                'Kata Sifat (Adjektiva): Menjelaskan karakter atau kepribadian tokoh (gigih, ulet, disiplin, dermawan).',
                                'Kata Kerja Pasif: Menjelaskan peristiwa yang dialami tokoh (dianugerahi penghargaan, diasingkan, diangkat menjadi menteri).',
                                'Penanda Waktu: Menggunakan kata hubung dan keterangan waktu (pada tahun 1945, sejak kecil, setelah lulus).',
                            ],
                            'contoh_teks' => 'Penggunaan kata sifat dan kerja pasif: "Beliau dikenal sangat ulet dan gigih, hingga akhirnya dianugerahi bintang jasa tertinggi."',
                        ],
                    ],
                ],
                6 => [
                    'bab' => 6,
                    'kelas' => 10,
                    'fase' => 'Fase E',
                    'semester' => 'Semester 2 (Genap)',
                    'judul' => 'Berkarya dan Berekspresi melalui Puisi (Teks Puisi)',
                    'estimasi' => '45 Menit',
                    'google_form_url' => 'https://forms.google.com',
                    'tujuan_pembelajaran' => [
                        'Memahami pengertian dan hakikat karya puisi.',
                        'Menganalisis unsur fisik puisi (diksi, imaji/citraan, rima/irama, tipografi).',
                        'Menganalisis unsur batin puisi (tema, rasa, nada/suasana, amanat).',
                        'Menguasai empat teknik mendemonstrasikan puisi (lafal, intonasi, jeda, ekspresi/gestur).',
                    ],
                    'sections' => [
                        [
                            'id' => 'pengertian',
                            'judul' => '1. Pengertian Teks Puisi',
                            'isi' => 'Puisi adalah karya sastra yang bahasanya dipadatkan, dipilih dengan cermat, serta terikat oleh irama, rima, larik, dan bait. Puisi digunakan penyair untuk mengekspresikan perasaan, pengalaman batin, maupun kritik sosial melalui bahasa yang indah dan sarat makna kiasan.',
                            'poin_kunci' => [
                                'Karya sastra imajinatif dengan bahasa padat makna.',
                                'Mengutamakan keindahan bunyi, rima, dan diksi konotatif.',
                                'Menggugah emosi dan refleksi batin pembaca.',
                            ],
                            'contoh_teks' => 'Puisi "Aku" karya Chairil Anwar, "Hujan Bulan Juni" karya Sapardi Djoko Damono.',
                        ],
                        [
                            'id' => 'unsur-puisi',
                            'judul' => '2. Unsur Pembangun Puisi',
                            'isi' => 'Puisi dibangun oleh dua unsur fundamental:',
                            'poin_kunci' => [
                                'Unsur Fisik (Lahiriah): Diksi (pemilihan kata konotatif), Imaji/Citraan (penglihatan, pendengaran, perabaan), Rima dan Irama (pengulangan bunyi dan alunan nada), serta Tipografi (tata wajah visual bait puisi).',
                                'Unsur Batin (Makna): Tema (gagasan pokok/pokok persoalan), Rasa (sikap emosi penyair), Nada dan Suasana (sikap penyair kepada pembaca dan efek psikologis yang ditimbulkan), serta Amanat (pesan moral/pelajaran hidup).',
                            ],
                            'contoh_teks' => 'Citraan pendengaran: "Kudengar seruling di kejauhan malam, mengalun lembut merayu duka."',
                        ],
                        [
                            'id' => 'teknik-pembacaan',
                            'judul' => '3. Teknik Mendemonstrasikan Puisi',
                            'isi' => 'Saat membacakan puisi (deklamasi) atau membuat musikalisasi puisi, perhatikan empat hal utama:',
                            'poin_kunci' => [
                                'Lafal: Kejelasan pengucapan setiap huruf vokal dan konsonan secara lugas.',
                                'Intonasi: Pengaturan naik-turunnya nada suara sesuai emosi dan penghayatan larik puisi.',
                                'Jeda: Pemenggalan kalimat atau frasa yang tepat agar makna bait puisi tidak berubah.',
                                'Ekspresi dan Gestur: Mimik wajah dan gerakan tubuh yang selaras dengan suasana puisi tanpa terlihat berlebihan.',
                            ],
                            'contoh_teks' => 'Memberi tanda jeda: / (berhenti sebentar), // (berhenti agak lama), /// (berhenti penuh di akhir bait).',
                        ],
                    ],
                ],
            ],
            11 => [
                1 => [
                    'bab' => 1,
                    'kelas' => 11,
                    'fase' => 'Fase F',
                    'semester' => 'Semester 1 (Ganjil)',
                    'judul' => 'Mengenalkan dan Mempromosikan Produk Pangan Lokal Indonesia (Teks Argumentasi & Poster)',
                    'estimasi' => '45 Menit',
                    'google_form_url' => 'https://forms.google.com',
                    'tujuan_pembelajaran' => [
                        'Memahami pengertian dan tujuan teks argumentasi tentang ketahanan pangan lokal.',
                        'Membedakan ide pokok, ide penjelas, serta pola pengembangan deduksi dan induksi.',
                        'Membedakan kalimat fakta yang valid dengan kalimat opini.',
                        'Memahami syarat kohesi, koherensi, serta konjungsi penanda hubungan.',
                        'Merancang poster persuasi yang efektif dan menarik untuk mempromosikan pangan lokal.',
                    ],
                    'sections' => [
                        [
                            'id' => 'argumentasi',
                            'judul' => '1. Teks Argumentasi dan Pola Pengembangan Paragraf',
                            'isi' => 'Teks argumentasi adalah teks yang digunakan penulis untuk menyampaikan ide, gagasan, atau opini tentang suatu masalah, lalu meyakinkan pembaca agar mengikuti gagasan tersebut dengan menyertakan data berupa fakta yang valid.',
                            'poin_kunci' => [
                                'Ide Pokok & Ide Penjelas: Ide pokok adalah gagasan utama yang dituangkan dalam kalimat utama (kalimat topik), lalu dijabarkan melalui kalimat-kalimat penjelas.',
                                'Pola Deduksi: Kalimat utama terletak di awal paragraf, diikuti kalimat-kalimat penjelas (umum ke khusus).',
                                'Pola Induksi: Diawali kalimat-kalimat penjelas, lalu diakhiri kalimat utama sebagai simpulan di akhir paragraf (khusus ke umum).',
                            ],
                            'contoh_teks' => 'Ketergantungan bangsa ini terhadap beras sebagai makanan pokok utama sudah berada pada taraf yang mengkhawatirkan (ide pokok deduksi). Berdasarkan data BPS, konsumsi beras per kapita mencapai 94 kg per tahun...',
                        ],
                        [
                            'id' => 'fakta-opini',
                            'judul' => '2. Kalimat Fakta vs. Kalimat Opini',
                            'isi' => 'Penulis argumentasi harus cermat membedakan pernyataan faktual dengan penilaian subjektif:',
                            'poin_kunci' => [
                                'Kalimat Fakta: Berisi informasi yang benar-benar terjadi, dapat dibuktikan kebenarannya, memuat data akurat (kuantitatif/angka maupun kualitatif), serta menyatakan kejadian yang sedang atau telah terjadi.',
                                'Kalimat Opini: Berisi pendapat, pikiran, atau perkiraan yang bersifat subjektif dan belum pasti kebenarannya; biasanya ditandai kata: bisa jadi, sepertinya, mungkin, seharusnya, atau sebaiknya.',
                            ],
                            'contoh_teks' => 'Fakta: "Sagu mengandung karbohidrat kompleks sebesar 85%." &bull; Opini: "Seharusnya masyarakat lebih menyukai olahan sagu dibanding gandum."',
                        ],
                        [
                            'id' => 'kohesi-koherensi',
                            'judul' => '3. Kohesi, Koherensi, dan Konjungsi',
                            'isi' => 'Agar teks argumentasi padu, paragraf harus memenuhi dua syarat utama:',
                            'poin_kunci' => [
                                'Kohesi: Keserasian hubungan antarunsur dalam teks melalui pengacuan, substitusi, repetisi, sinonim, atau konjungsi.',
                                'Koherensi: Kepaduan dan keteraturan makna antargagasan sehingga alur berpikir runtut dan mudah dipahami.',
                                'Konjungsi yang Digunakan: Urutan waktu (setelah itu, kemudian), pertentangan (namun, akan tetapi), kesesuaian (demikian juga), tambahan (selain itu), sebab-akibat (akibatnya, oleh karena itu), dan simpulan (jadi).',
                            ],
                            'contoh_teks' => 'Penggunaan konjungsi: "Ubi jalar kaya akan serat dan vitamin. Selain itu (tambahan), komoditas ini mudah dibudidayakan di lahan kering."',
                        ],
                        [
                            'id' => 'poster-persuasi',
                            'judul' => '4. Poster sebagai Teks Persuasi',
                            'isi' => 'Poster adalah plakat yang dipasang di tempat umum untuk memberi informasi, mengajak, dan mengimbau masyarakat melakukan sesuatu.',
                            'poin_kunci' => [
                                'Syarat Poster Baik: Komposisi huruf dan gambar seimbang, warna kuat dan kontras, bahasa singkat dan jelas, memuat kalimat ajakan (langsung/tidak langsung), serta mudah dibaca sambil lalu.',
                                'Jenis Poster Menurut Tujuannya: Poster Niaga (menawarkan produk pangan), Poster Kegiatan, Poster Layanan Masyarakat, dan Poster Kelas.',
                            ],
                            'contoh_teks' => 'Slogan poster: "Kenyang Tak Harus Nasi! Nikmati Sehatnya Singkong Nusantara."',
                        ],
                    ],
                ],
                2 => [
                    'bab' => 2,
                    'kelas' => 11,
                    'fase' => 'Fase F',
                    'semester' => 'Semester 1 (Ganjil)',
                    'judul' => 'Menyajikan Berita Inovasi yang Menghibur (Teks Berita & Vlog)',
                    'estimasi' => '45 Menit',
                    'google_form_url' => 'https://forms.google.com',
                    'tujuan_pembelajaran' => [
                        'Memahami pengertian dan sifat teks berita (akurat dan aktual).',
                        'Menganalisis struktur piramida terbalik: kepala berita (lead/ADIKSIMBA), leher, tubuh, dan kaki berita.',
                        'Menilai kelayakan suatu peristiwa untuk diangkat menjadi berita.',
                        'Menyajikan berita inovasi ke dalam bentuk rekaman vlog yang komunikatif dan profesional.',
                    ],
                    'sections' => [
                        [
                            'id' => 'pengertian',
                            'judul' => '1. Pengertian dan Sifat Teks Berita',
                            'isi' => 'Berita adalah laporan tercepat mengenai fakta atau peristiwa hangat/terkini yang benar, menarik, dan penting bagi khalayak. Berita wajib bersifat akurat (data benar, bersumber dari situs resmi/terverifikasi, dan dilakukan cek silang) serta aktual (baru saja terjadi/kekinian).',
                            'poin_kunci' => [
                                'Akurat: Berdasarkan fakta yang sudah diverifikasi, bukan desas-desus atau hoaks.',
                                'Aktual: Peristiwa terkini yang sedang hangat dibicarakan khalayak ramai.',
                                'Penting & Menarik: Menyangkut hajat hidup orang banyak atau menginspirasi.',
                            ],
                            'contoh_teks' => 'Berita penemuan alat pemilah sampah otomatis berbasis sensor kecerdasan buatan buatan siswa SMK di Jawa Barat.',
                        ],
                        [
                            'id' => 'piramida-terbalik',
                            'judul' => '2. Struktur Piramida Terbalik',
                            'isi' => 'Teks berita disusun dari informasi terpenting menuju informasi yang kurang penting agar memudahkan penyuntingan:',
                            'poin_kunci' => [
                                'Kepala Berita (Lead): Bagian pembuka yang memuat informasi paling penting dan menjawab unsur ADIKSIMBA (apa, di mana, kapan, siapa, mengapa, bagaimana).',
                                'Leher Berita: Kelanjutan kepala berita yang mengembangkan unsur berita lebih luas dan menjadi jembatan menuju tubuh berita.',
                                'Tubuh Berita: Menjabarkan rincian gagasan dari kepala dan leher berita secara lebih mendalam (kronologi, kutipan narasumber).',
                                'Kaki Berita: Memuat kesimpulan atau informasi tambahan yang tidak terlalu penting.',
                            ],
                            'contoh_teks' => 'Lead berita: "Tiga pelajar SMK Negeri 1 Cibinong (Who) berhasil meluncurkan inovasi turbin angin mikro (What) di Desa Sukamaju (Where) pada Senin (15/10) (When) guna mengatasi krisis listrik pedalaman (Why)."',
                        ],
                        [
                            'id' => 'kelayakan-berita',
                            'judul' => '3. Kelayakan Suatu Berita & Produksi Vlog',
                            'isi' => 'Peristiwa layak diangkat menjadi berita jika memenuhi unsur aktual, penting, kedekatan lokasi, ekspresi emosional (human interest), serta melibatkan tokoh terkemuka.',
                            'poin_kunci' => [
                                'Vlog (Video Blogging): Blog yang unggahannya berupa video berita.',
                                'Faktor Penting Vlog: Pemilihan tema bermanfaat & menghibur, visual jernih proporsional, audio jelas, serta artikulasi naravlog yang percaya diri dan komunikatif.',
                                'Langkah Produksi: Brainstorming ide → Menyiapkan alat (kamera, tripod, mikrofon) → Pengambilan gambar (shooting) → Editing (titel, tagar, thumbnail) → Publikasi & promosi.',
                            ],
                            'contoh_teks' => 'Narasi vlogger: "Halo teman-teman, hari ini kita sedang berada di laboratorium robotik untuk melihat langsung cara kerja purwarupa perahu pembersih sungai!"',
                        ],
                    ],
                ],
                3 => [
                    'bab' => 3,
                    'kelas' => 11,
                    'fase' => 'Fase F',
                    'semester' => 'Semester 1 (Ganjil)',
                    'judul' => 'Menggali Nilai Sejarah Bangsa lewat Cerita Pendek (Cerpen & Resensi)',
                    'estimasi' => '45 Menit',
                    'google_form_url' => 'https://forms.google.com',
                    'tujuan_pembelajaran' => [
                        'Memahami pengertian dan ciri khas cerpen menurut KBBI.',
                        'Menganalisis unsur intrinsik cerpen: tema, penokohan, sudut pandang, alur 5 tahap, latar, gaya bahasa, dan amanat.',
                        'Menggali unsur ekstrinsik (nilai moral, sosial, budaya, politik, dan agama).',
                        'Menulis resensi cerpen sejarah secara objektif dan sistematis.',
                    ],
                    'sections' => [
                        [
                            'id' => 'pengertian-cerpen',
                            'judul' => '1. Pengertian dan Ciri Cerpen',
                            'isi' => 'Menurut KBBI, cerpen adalah kisahan pendek (kurang dari 10.000 kata) yang memberikan kesan tunggal dominan dan memusatkan diri pada satu tokoh dalam satu situasi. Cerpen biasanya selesai dibaca dalam sekali duduk (kurang dari 10 menit).',
                            'poin_kunci' => [
                                'Fokus pada satu peristiwa utama atau konflik tunggal.',
                                'Jumlah kata padat (umumnya antara 1.000 s/d 5.000 kata).',
                                'Karakter tokoh mengalami perubahan nasib atau kesadaran batin.',
                            ],
                            'contoh_teks' => 'Cerpen sejarah di buku teks: "Tukang Cukur" karya Budi Darma dan "Tanah Air" karya Martin Aleida.',
                        ],
                        [
                            'id' => 'unsur-intrinsik',
                            'judul' => '2. Unsur Intrinsik Pembangun Cerpen',
                            'isi' => 'Unsur dari dalam yang membangun keutuhan cerita cerpen:',
                            'poin_kunci' => [
                                'Tema: Gagasan utama cerita (tema pokok dan tema tambahan).',
                                'Tokoh dan Penokohan: Tokoh utama & pendukung; watak protagonis (baik), antagonis (lawan/jahat), dan campuran.',
                                'Sudut Pandang: Orang pertama (akuan) dan orang ketiga (diaan).',
                                'Alur (Plot) 5 Tahap: Pengenalan (orientasi) → Kemunculan konflik (rising action) → Konflik memuncak (klimaks) → Konflik menurun (antiklimaks) → Penyelesaian (resolusi).',
                                'Latar: Latar tempat, waktu (era perjuangan), dan suasana batin.',
                                'Gaya Bahasa & Amanat: Pilihan kata estetik dan pesan moral tersirat.',
                            ],
                            'contoh_teks' => 'Klimaks: Detik-detik ketika rahasia penyamaran tokoh pejuang gerilya terbongkar di hadapan komandan patroli.',
                        ],
                        [
                            'id' => 'resensi-cerpen',
                            'judul' => '3. Unsur Ekstrinsik & Struktur Resensi Cerpen',
                            'isi' => 'Resensi adalah tulisan objektif untuk menilai layak tidaknya sebuah karya dibaca masyarakat.',
                            'poin_kunci' => [
                                'Nilai-Nilai Kehidupan: Nilai Moral (etika), Nilai Sosial (hubungan masyarakat), Nilai Budaya (adat istiadat), Nilai Politik (pemerintahan), dan Nilai Agama.',
                                'Struktur Resensi 6 Bagian: 1. Judul resensi, 2. Identitas buku/karya, 3. Sinopsis, 4. Kelebihan karya (disertai bukti kutipan), 5. Kelemahan karya, 6. Penutup (simpulan & rekomendasi ajakan membaca).',
                            ],
                            'contoh_teks' => 'Kelebihan karya: "Pengarang berhasil melukiskan ketegangan perang revolusi kemerdekaan lewat bahasa yang sangat puitis dan hidup."',
                        ],
                    ],
                ],
                4 => [
                    'bab' => 4,
                    'kelas' => 11,
                    'fase' => 'Fase F',
                    'semester' => 'Semester 2 (Genap)',
                    'judul' => 'Menulis Puisi yang Menginspirasikan Adanya Kesempatan untuk Semua (Puisi & Musikalisasi)',
                    'estimasi' => '45 Menit',
                    'google_form_url' => 'https://forms.google.com',
                    'tujuan_pembelajaran' => [
                        'Memahami konsep transformasi karya sastra (mengubah cerpen menjadi puisi).',
                        'Membedakan karakteristik puisi lama dengan puisi modern bebas.',
                        'Menganalisis struktur fisik dan struktur batin pembangun puisi.',
                        'Memahami 3 bentuk musikalisasi puisi dan 6 langkah persiapan pementasannya.',
                    ],
                    'sections' => [
                        [
                            'id' => 'transformasi-sastra',
                            'judul' => '1. Transformasi Cerpen Menjadi Puisi',
                            'isi' => 'Transformasi karya sastra adalah mengubah satu bentuk karya sastra ke bentuk lain (misalnya cerpen naratif menjadi bait-bait puisi) dengan mengubah strukturnya saja, tanpa mengubah tema pokok, maksud, dan pesan yang ingin disampaikan penulis aslinya.',
                            'poin_kunci' => [
                                'Contoh di buku: Transformasi cerpen "Malaikat Juga Tahu" karya Dee Lestari menjadi bait puisi bertema ketulusan cinta tanpa batas.',
                                'Puisi Lama vs Modern: Puisi lama (pantun/syair) terikat rima dan aturan baris ketat; Puisi modern (bebas) tidak terikat rima kaku dan banyak memakai bahasa ekspresif kekinian.',
                            ],
                            'contoh_teks' => 'Transformasi menangkap sari rasa dan konflik batin tokoh cerpen lalu memadatkannya ke dalam larik-larik penuh imaji.',
                        ],
                        [
                            'id' => 'struktur-puisi',
                            'judul' => '2. Struktur Fisik dan Batin Puisi',
                            'isi' => 'Dua pilar pembentuk keindahan puisi modern:',
                            'poin_kunci' => [
                                'Struktur Fisik: Diksi (pilihan kata tepat), Kata Konkret (pemicu perlambangan imajinatif), Pengimajian (citraan visual, auditif, taktil), Bahasa Figuratif (majas), dan Tipografi (tata wajah baris bait).',
                                'Struktur Batin: Tema (gagasan pokok penyair), Perasaan (sikap emosi penyair), Nada dan Suasana (sikap penyair kepada pembaca dan efek psikologis yang timbul), serta Pesan/Amanat (nasihat hidup).',
                            ],
                            'contoh_teks' => 'Kata konkret: "Batu karang" melambangkan keteguhan pendirian di tengah hantaman ombak ujian hidup.',
                        ],
                        [
                            'id' => 'musikalisasi-puisi',
                            'judul' => '3. Musikalisasi Puisi',
                            'isi' => 'Musikalisasi puisi menggabungkan puisi dengan aransemen musik untuk memperkuat imaji auditif, nada, dan suasana makna bait.',
                            'poin_kunci' => [
                                'Tiga Bentuk Musikalisasi: 1. Musikalisasi Awal (puisi dibacakan dengan iringan instrumen), 2. Musikalisasi Terapan (puisi diubah menjadi lirik lagu dan dinyanyikan), 3. Musikalisasi Campuran (paduan deklamasi dan nyanyian).',
                                'Enam Langkah Persiapan: Memilih naskah cerpen/puisi → Memahami tema/nada → Menentukan alat musik (akustik, elektrik, atau akapela) → Menentukan irama lagu → Mempersiapkan kostum & efek suara → Mementaskan dengan artikulasi dan vokal prima.',
                            ],
                            'contoh_teks' => 'Iringan petikan gitar akustik bertempo lambat memperdalam suasana haru dalam bait-bait puisi bertema kerinduan.',
                        ],
                    ],
                ],
                5 => [
                    'bab' => 5,
                    'kelas' => 11,
                    'fase' => 'Fase F',
                    'semester' => 'Semester 2 (Genap)',
                    'judul' => 'Mengenal Keberagaman Indonesia lewat Pertunjukan Drama',
                    'estimasi' => '45 Menit',
                    'google_form_url' => 'https://forms.google.com',
                    'tujuan_pembelajaran' => [
                        'Memahami pengertian dan perbedaan drama dengan prosa dan puisi.',
                        'Menganalisis struktur naskah drama: prolog, dialog (wawancang & kramagung), dan epilog.',
                        'Membedakan jenis drama berdasarkan tema (tragedi, komedi, tragedi-komedi) dan teknik penyajian (realis vs simbolik).',
                        'Mengubah cerpen menjadi naskah drama pementasan bertema keberagaman budaya.',
                    ],
                    'sections' => [
                        [
                            'id' => 'pengertian-drama',
                            'judul' => '1. Pengertian dan Hakikat Drama',
                            'isi' => 'Kata drama berasal dari bahasa Yunani "dran" yang berarti berbuat atau bertindak. Berbeda dengan puisi (berbentuk baris/bait) dan prosa (paragraf naratif), drama adalah cerita yang mengutamakan dialog antartokoh dan lakuan/gerak (acting) untuk menjelaskan jalan cerita di atas panggung.',
                            'poin_kunci' => [
                                'Drama ditulis untuk dipentaskan, bukan sekadar dibaca dalam hati.',
                                'Menggambarkan miniatur realitas kehidupan sosial masyarakat.',
                                'Menonjolkan konflik antartokoh melalui interaksi lisan dan gestur tubuh.',
                            ],
                            'contoh_teks' => 'Contoh naskah adaptasi di buku: "Semangkuk Perpisahan di Meja Makan" dan "Wayang Potehi: Cinta yang Pupus".',
                        ],
                        [
                            'id' => 'struktur-drama',
                            'judul' => '2. Struktur dan Unsur Pembangun Drama',
                            'isi' => 'Komponen pembangun naskah drama pementasan:',
                            'poin_kunci' => [
                                'Struktur Naskah: Terdiri atas Prolog (bagian pembuka pengantar suasana), Dialog (bagian tengah tempat konflik bergulir), dan Epilog (penutup berisi intisari pesan lakon).',
                                'Dua Unsur Dialog: Wawancang (kata-kata atau ucapan yang harus dilafalkan aktor) dan Kramagung (petunjuk teknis perilaku/gerak aktor yang ditulis dalam tanda kurung).',
                                'Unsur Teatrikal: Tata panggung (setting), tata lampu (lighting), tata suara/musik, kostum, dan rias wajah.',
                            ],
                            'contoh_teks' => 'Format naskah: Wayan: (menghela napas panjang sembari meletakkan kendi tanah liat di meja) "Kita tidak bisa membiarkan tradisi leluhur ini pudar begitu saja."',
                        ],
                        [
                            'id' => 'jenis-drama',
                            'judul' => '3. Jenis dan Teknik Penyajian Drama',
                            'isi' => 'Klasifikasi pementasan drama:',
                            'poin_kunci' => [
                                'Berdasarkan Tema: Tragedi (kesedihan/kemalangan mendalam), Komedi (kelucuan yang menghibur), dan Tragedi Komedi (perpaduan duka dan tawa).',
                                'Berdasarkan Teknik Penyajian: Realis (meniru kenyataan apa adanya dari segi tata panggung, kostum, dan bahasa) dan Simbolik (tidak meniru kenyataan secara harfiah, melainkan mengandalkan simbol gerak tari, puisi, dan musik estetik).',
                                'Promosi Pertunjukan: Menggunakan pamflet dan media sosial untuk menarik minat apresiator drama.',
                            ],
                            'contoh_teks' => 'Pementasan realis menyajikan replika ruang tamu rumah adat lengkap dengan perabotan kayu antik sesuai era cerita.',
                        ],
                    ],
                ],
                6 => [
                    'bab' => 6,
                    'kelas' => 11,
                    'fase' => 'Fase F',
                    'semester' => 'Semester 2 (Genap)',
                    'judul' => 'Berperan dalam Konservasi Alam Indonesia lewat Karya Ilmiah',
                    'estimasi' => '45 Menit',
                    'google_form_url' => 'https://forms.google.com',
                    'tujuan_pembelajaran' => [
                        'Mengenal karakteristik karya ilmiah berbasis riset konservasi alam nusantara.',
                        'Memahami struktur baku dan sistematika penulisan karya ilmiah.',
                        'Menganalisis ragam bahasa ilmiah yang objektif, denotatif, dan baku.',
                        'Menulis dan mempresentasikan karya ilmiah populer bertema pelestarian lingkungan hidup.',
                    ],
                    'sections' => [
                        [
                            'id' => 'pengertian-kti',
                            'judul' => '1. Karakteristik Karya Ilmiah Konservasi Alam',
                            'isi' => 'Karya Ilmiah adalah laporan tertulis yang memaparkan hasil penelitian orisinal yang disusun menurut metodologi ilmiah yang diakui. Pada bab ini, karya ilmiah difokuskan pada observasi ekosistem nusantara, seperti pengamatan terumbu karang di Teluk Ambon dan tumbuhan pakan orang utan di hutan tropis Kalimantan.',
                            'poin_kunci' => [
                                'Berbasis Data Lapangan: Dilengkapi peta lokasi pengamatan, tabel hasil pengukuran, dan grafik analitik.',
                                'Objektif & Faktual: Fakta diuji secara empiris tanpa rekayasa data.',
                                'Solutif: Menawarkan rekomendasi konkrit untuk konservasi keanekaragaman hayati.',
                            ],
                            'contoh_teks' => 'Contoh judul: "Analisis Tutupan Karang Hidup di Perairan Teluk Ambon Bagian Dalam sebagai Indikator Kesehatan Ekosistem Pesisir".',
                        ],
                        [
                            'id' => 'struktur-kti',
                            'judul' => '2. Struktur Sistematika Karya Ilmiah',
                            'isi' => 'Sistematika baku penulisan karya ilmiah akademik:',
                            'poin_kunci' => [
                                'Bagian Awal: Halaman Judul, Abstrak (ringkasan padat latar belakang, metode, hasil), dan Kata Pengantar.',
                                'BAB I Pendahuluan: Latar belakang masalah, rumusan masalah, tujuan penelitian, dan manfaat penelitian.',
                                'BAB II Landasan Teori / Tinjauan Pustaka: Kajian teori pendukung dan penelitian terdahulu yang relevan.',
                                'BAB III Metodologi Penelitian: Waktu dan lokasi riset, alat dan bahan, metode pengumpulan data, serta teknik analisis data.',
                                'BAB IV Hasil dan Pembahasan: Sajian data (tabel/grafik) disertai interpretasi ilmiah yang mendalam.',
                                'BAB V Penutup: Simpulan hasil riset dan saran rekomendasi praktis.',
                                'Bagian Akhir: Daftar Pustaka (sitasi APA style) dan Lampiran dokumentasi foto lapangan.',
                            ],
                            'contoh_teks' => 'Rumusan masalah: "Bagaimana pengaruh aktivitas pemukiman terhadap laju sedimentasi pada habitat terumbu karang di Teluk Ambon?"',
                        ],
                        [
                            'id' => 'kebahasaan-kti',
                            'judul' => '3. Ragam Bahasa dan Presentasi Karya Ilmiah',
                            'isi' => 'Kaidah kebahasaan yang wajib dipenuhi dalam karya ilmiah:',
                            'poin_kunci' => [
                                'Bahasa Baku: Taat pada PUEBI / EYD dan kaidah tata bahasa formal.',
                                'Makna Denotatif: Kata-kata bermakna sebenarnya, lugas, dan bebas dari tafsir ambigu/konotatif.',
                                'Kalimat Pasif: Menekankan pada peristiwa penelitian, bukan pada peneliti (misalnya: "Pengambilan sampel dilakukan pada kedalaman 5 meter", bukan "Saya mengambil sampel...").',
                                'Teknik Presentasi: Menggunakan slide visual yang ringkas (poin penting, bagan, dan diagram) serta penyampaian argumentasi yang runtut saat sesi tanya jawab.',
                            ],
                            'contoh_teks' => 'Sitasi: Menurut Odum (1993), ekosistem terumbu karang memiliki produktivitas primer tertinggi di antara ekosistem laut lainnya.',
                        ],
                    ],
                ],
            ],
        ];

        return $database[$kelas][$bab];
    }
}
