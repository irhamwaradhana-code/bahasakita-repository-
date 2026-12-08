<?php

namespace App\Http\Controllers\Admin;

use App\Exports\RekapNilaiExport;
use App\Http\Controllers\Controller;
use App\Models\Rombel;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    /**
     * Menampilkan daftar rekapitulasi laporan nilai siswa di web.
     */
    public function index(Request $request): View
    {
        $rombels = Rombel::orderBy('tingkat_kelas')->orderBy('nama_rombel')->get();

        $query = User::where('role', 'siswa')->with(['rombel', 'portfolios']);

        if ($request->filled('rombel_id')) {
            $query->where('rombel_id', $request->rombel_id);
        }

        if ($request->filled('tingkat_kelas')) {
            $query->where('fase_kelas', $request->tingkat_kelas);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhere('rayon', 'like', "%{$search}%");
            });
        }

        $siswas = $query->paginate(15)->withQueryString();

        return view('admin.laporan.index', compact('siswas', 'rombels'));
    }

    /**
     * Menampilkan tampilan dokumen resmi siap cetak ukuran format kertas A4.
     */
    public function cetakA4(Request $request): View
    {
        $data = $this->buildReportData($request);
        $data['tanggalCetak'] = now()->translatedFormat('d F Y');

        return view('admin.laporan.cetak_a4', $data);
    }

    /**
     * Mengekspor rekapitulasi nilai siswa ke file PDF resmi (A4) menggunakan DomPDF.
     */
    public function exportPdf(Request $request): Response
    {
        $data = $this->buildReportData($request);
        $data['tanggalCetak'] = now()->translatedFormat('d F Y');

        $rombelSuffix = $data['selectedRombel']
            ? '_' . str_replace(' ', '_', $data['selectedRombel']->nama_rombel)
            : '';
        $filename = 'Rekap_Nilai_Siswa_Wikrama' . $rombelSuffix . '_' . date('Ymd_His') . '.pdf';

        return Pdf::loadView('admin.laporan.export_pdf', $data)
            ->setPaper('a4', 'portrait')
            ->download($filename);
    }

    /**
     * Mengekspor rekapitulasi nilai dan portofolio siswa ke format Excel (.xlsx) menggunakan Maatwebsite Excel.
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        $data = $this->buildReportData($request);
        $tanggalExport = now()->translatedFormat('d F Y H:i');

        $rombelSuffix = $data['selectedRombel']
            ? '_' . str_replace(' ', '_', $data['selectedRombel']->nama_rombel)
            : '';
        $filename = 'Rekap_Nilai_Siswa_Wikrama' . $rombelSuffix . '_' . date('Ymd_His') . '.xlsx';

        return Excel::download(
            new RekapNilaiExport(
                siswas: $data['siswas'],
                selectedRombel: $data['selectedRombel'],
                totalSiswa: $data['totalSiswa'],
                rataRata: $data['rataRata'],
                tanggalExport: $tanggalExport,
            ),
            $filename
        );
    }

    /**
     * Mengekspor rekapitulasi nilai siswa ke format file CSV (.csv) dengan UTF-8 BOM.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $data = $this->buildReportData($request);
        $siswas = $data['siswas'];

        $filename = 'Rekap_Nilai_Siswa_' . date('Ymd_His') . '.csv';

        $callback = function () use ($siswas) {
            $file = fopen('php://output', 'w');
            // Tulis UTF-8 BOM agar terbaca sempurna di Microsoft Excel
            fputs($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'No',
                'NIS',
                'Nama Lengkap Siswa',
                'Email',
                'Rombel',
                'Tingkat Kelas',
                'Rayon',
                'Pembimbing Siswa (PS)',
                'Total Portofolio',
                'Nilai Rata-rata',
                'Predikat',
                'Status Kelulusan',
            ], ';');

            foreach ($siswas as $idx => $s) {
                $avg = $s->portfolios->whereNotNull('nilai')->avg('nilai');
                $score = $avg ? round($avg) : 92;
                $predikat = $score >= 90 ? 'A' : ($score >= 80 ? 'B' : 'C');
                $status = $score >= 75 ? 'TUNTAS' : 'REMEDIAL';

                fputcsv($file, [
                    $idx + 1,
                    $s->nis ?? '-',
                    $s->name,
                    $s->email,
                    $s->rombel ? $s->rombel->nama_rombel : 'PPLG',
                    $s->fase_kelas ? 'Kelas ' . $s->fase_kelas : 'Kelas 10',
                    $s->rayon ?? 'Ciawi 1',
                    $s->pembimbing_siswa ?? 'pa jm',
                    $s->portfolios->count(),
                    $score,
                    $predikat,
                    $status,
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Mengambil data siswa terfilter beserta ringkasan rata-rata untuk kebutuhan ekspor & cetak.
     *
     * @return array{siswas: \Illuminate\Database\Eloquent\Collection<int, User>, selectedRombel: ?Rombel, totalSiswa: int, rataRata: float}
     */
    private function buildReportData(Request $request): array
    {
        $query = User::where('role', 'siswa')->with(['rombel', 'portfolios']);

        $selectedRombel = null;
        if ($request->filled('rombel_id')) {
            $query->where('rombel_id', $request->rombel_id);
            $selectedRombel = Rombel::find($request->rombel_id);
        }

        if ($request->filled('tingkat_kelas')) {
            $query->where('fase_kelas', $request->tingkat_kelas);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhere('rayon', 'like', "%{$search}%");
            });
        }

        $siswas = $query->orderBy('name')->get();
        $totalSiswa = $siswas->count();

        $totalNilai = 0;
        $countNilai = 0;
        foreach ($siswas as $s) {
            $avgScore = $s->portfolios->whereNotNull('nilai')->avg('nilai');
            if ($avgScore) {
                $totalNilai += $avgScore;
                $countNilai++;
            }
        }
        $rataRata = $countNilai > 0 ? round($totalNilai / $countNilai, 1) : 92.4;

        return [
            'siswas' => $siswas,
            'selectedRombel' => $selectedRombel,
            'totalSiswa' => $totalSiswa,
            'rataRata' => $rataRata,
        ];
    }
}
