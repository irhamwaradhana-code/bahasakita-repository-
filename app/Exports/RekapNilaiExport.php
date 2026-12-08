<?php

namespace App\Exports;

use App\Models\Rombel;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;

class RekapNilaiExport implements FromView, ShouldAutoSize, WithTitle
{
    /**
     * @param  Collection<int, \App\Models\User>  $siswas
     */
    public function __construct(
        public Collection $siswas,
        public ?Rombel $selectedRombel,
        public int $totalSiswa,
        public float $rataRata,
        public string $tanggalExport,
    ) {}

    public function view(): View
    {
        return view('admin.laporan.export_excel', [
            'siswas' => $this->siswas,
            'selectedRombel' => $this->selectedRombel,
            'totalSiswa' => $this->totalSiswa,
            'rataRata' => $this->rataRata,
            'tanggalExport' => $this->tanggalExport,
        ]);
    }

    public function title(): string
    {
        return 'Rekap Nilai Siswa';
    }
}
