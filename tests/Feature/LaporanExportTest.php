<?php

namespace Tests\Feature;

use App\Exports\RekapNilaiExport;
use App\Models\Rombel;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Tests\TestCase;

class LaporanExportTest extends TestCase
{
    public function test_rekap_nilai_excel_export_generates_xlsx_binary(): void
    {
        $admin = new User([
            'name' => 'Admin BahasaKita',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);
        $this->actingAs($admin);

        $rombel = new Rombel([
            'nama_rombel' => 'PPLG XI-1',
            'tingkat_kelas' => '11',
        ]);

        $siswa = new User([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'nis' => '12209001',
            'fase_kelas' => '11',
            'rayon' => 'Ciawi 1',
            'pembimbing_siswa' => 'Pak JM',
            'role' => 'siswa',
        ]);
        $siswa->setRelation('rombel', $rombel);
        $siswa->setRelation('portfolios', new Collection());

        $export = new RekapNilaiExport(
            siswas: new Collection([$siswa]),
            selectedRombel: $rombel,
            totalSiswa: 1,
            rataRata: 92.0,
            tanggalExport: '06 Desember 2026 18:40',
        );

        $binary = Excel::raw($export, ExcelWriter::XLSX);

        $this->assertNotEmpty($binary);
        $this->assertStringStartsWith('PK', $binary);
    }

    public function test_rekap_nilai_pdf_export_generates_pdf_binary(): void
    {
        $admin = new User([
            'name' => 'Admin BahasaKita',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);
        $this->actingAs($admin);

        $rombel = new Rombel([
            'nama_rombel' => 'PPLG XI-1',
            'tingkat_kelas' => '11',
        ]);

        $siswa = new User([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'nis' => '12209001',
            'fase_kelas' => '11',
            'rayon' => 'Ciawi 1',
            'pembimbing_siswa' => 'Pak JM',
            'role' => 'siswa',
        ]);
        $siswa->setRelation('rombel', $rombel);
        $siswa->setRelation('portfolios', new Collection());

        $pdfOutput = Pdf::loadView('admin.laporan.export_pdf', [
            'siswas' => new Collection([$siswa]),
            'selectedRombel' => $rombel,
            'totalSiswa' => 1,
            'rataRata' => 92.0,
            'tanggalCetak' => '06 Desember 2026',
        ])->setPaper('a4', 'portrait')->output();

        $this->assertNotEmpty($pdfOutput);
        $this->assertStringStartsWith('%PDF-', $pdfOutput);
    }
}
