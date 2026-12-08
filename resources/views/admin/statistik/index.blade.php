@extends('layout.admin')

@section('title', 'Statistik & Grafik Nilai Siswa - Panel Admin')
@section('page_title', 'Statistik & Grafik Nilai Siswa')

@section('content')
<div class="space-y-8">

    <!-- Header & Action Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-0.5 bg-emerald-50 text-emerald-700 text-[11px] font-bold rounded-md uppercase tracking-wider border border-emerald-200">
                    Statistik Nilai Siswa
                </span>
                <span class="px-2.5 py-0.5 bg-blue-50 text-blue-700 text-[11px] font-bold rounded-md">
                    Interaktif & Realtime
                </span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight mt-2">
                Visualisasi Capaian Belajar & Portofolio Siswa
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Grafik komparasi rata-rata nilai antar-rombel, persentase verifikasi portofolio, dan sebaran prestasi.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 self-start sm:self-auto">
            <a href="{{ route('admin.laporan.export-excel') }}" 
               class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Export Excel (.xls)</span>
            </a>

            <a href="{{ route('admin.laporan.cetak-a4') }}" 
               target="_blank"
               class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Cetak Format A4</span>
            </a>
        </div>
    </div>

    <!-- 4 Kartu Metrik Ringkasan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Rata-Rata Nilai Umum</p>
            <div class="flex items-baseline gap-2 mt-2">
                <span class="text-3xl font-extrabold text-slate-900">{{ $overallAverage }}</span>
                <span class="text-xs font-semibold text-emerald-600">/ 100</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Akumulasi seluruh rombel</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Siswa Aktif</p>
            <div class="flex items-baseline gap-2 mt-2">
                <span class="text-3xl font-extrabold text-slate-900">{{ $totalSiswa }}</span>
                <span class="text-xs font-semibold text-blue-600">Siswa</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Terbagi dalam {{ count($rombelLabels) }} rombel</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Portofolio Terverifikasi</p>
            <div class="flex items-baseline gap-2 mt-2">
                <span class="text-3xl font-extrabold text-emerald-600">{{ $totalVerified }}</span>
                <span class="text-xs font-semibold text-slate-400">/ {{ $totalPortofolio }} total</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Telah diperiksa guru</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Draft Portofolio</p>
            <div class="flex items-baseline gap-2 mt-2">
                <span class="text-3xl font-extrabold text-amber-500">{{ $totalDraft }}</span>
                <span class="text-xs font-semibold text-amber-600">Menunggu</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-1">Siap untuk direview</p>
        </div>
    </div>

    <!-- 2 Kolom Grafik Utama: Bar Chart & Doughnut Chart -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Kolom Kiri: Bar Chart Nilai Antar Rombel (Lebar 8 Kolom) -->
        <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Perbandingan Rata-rata Nilai Antar Rombel</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Nilai rata-rata tugas literasi dan portofolio per kelas</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded bg-[#1A324B]"></span>
                    <span class="text-xs text-slate-600 font-medium">Skor Rata-rata</span>
                </div>
            </div>
            
            <div class="flex-1 min-h-[300px] relative">
                <canvas id="barRombelChart"></canvas>
            </div>
        </div>

        <!-- Kolom Kanan: Doughnut Chart Status Verifikasi (Lebar 4 Kolom) -->
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col">
            <div class="pb-4 border-b border-slate-100 mb-4">
                <h2 class="text-base font-bold text-slate-900">Status Portofolio Karya</h2>
                <p class="text-xs text-slate-400 mt-0.5">Rasio Terverifikasi vs Draft Ulasan</p>
            </div>

            <div class="flex-1 min-h-[260px] flex items-center justify-center relative">
                <canvas id="donutStatusChart"></canvas>
            </div>

            <div class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-2 gap-2 text-center text-xs">
                <div class="p-2 bg-emerald-50/60 rounded-xl">
                    <p class="font-bold text-emerald-700">{{ $totalVerified }} Karya</p>
                    <span class="text-[10px] text-emerald-600">Terverifikasi</span>
                </div>
                <div class="p-2 bg-amber-50/60 rounded-xl">
                    <p class="font-bold text-amber-700">{{ $totalDraft }} Karya</p>
                    <span class="text-[10px] text-amber-600">Draft Ulasan</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Grafik Distribusi Rentang Prestasi Siswa -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 mb-6 gap-2">
            <div>
                <h2 class="text-base font-bold text-slate-900">Distribusi Rentang Nilai Siswa</h2>
                <p class="text-xs text-slate-400 mt-0.5">Klasifikasi ketuntasan belajar berdasarkan standar KKM Bahasa Indonesia (75)</p>
            </div>
            <span class="text-xs text-slate-400">Total Sampel: <strong>{{ array_sum($gradeDistribution) }}</strong> evaluasi</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @php
                $colors = [
                    'Sangat Baik (93-100)' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'bar' => 'bg-emerald-500'],
                    'Baik (85-92)'        => ['bg' => 'bg-blue-50', 'text' => 'text-blue-700', 'bar' => 'bg-blue-500'],
                    'Cukup (75-84)'       => ['bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'bar' => 'bg-amber-500'],
                    'Perlu Remedial (<75)' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'bar' => 'bg-rose-500'],
                ];
                $maxVal = max($gradeDistribution) ?: 1;
            @endphp

            @foreach($gradeDistribution as $label => $count)
                <div class="p-4 rounded-xl border border-slate-100 {{ $colors[$label]['bg'] }}">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold {{ $colors[$label]['text'] }}">{{ $label }}</span>
                        <span class="text-lg font-extrabold {{ $colors[$label]['text'] }}">{{ $count }}</span>
                    </div>
                    <div class="w-full bg-white/70 h-2.5 rounded-full mt-3 overflow-hidden">
                        <div class="h-full {{ $colors[$label]['bar'] }} rounded-full" style="width: {{ round(($count / $maxVal) * 100) }}%"></div>
                    </div>
                    <p class="text-[10px] text-slate-500 mt-2 text-right">
                        {{ round(($count / (array_sum($gradeDistribution) ?: 1)) * 100, 1) }}% dari total siswa
                    </p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Tabel Rekapitulasi Rombel & Navigasi ke Cetak A4 -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="font-bold text-base text-slate-900">Rincian Performa per Rombel</h3>
                <p class="text-xs text-slate-400 mt-0.5">Data rincian jumlah siswa, portofolio, dan rata-rata skor per rombel.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.laporan.cetak-a4') }}" 
                   target="_blank"
                   class="px-4 py-2 border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold rounded-lg transition flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <span>Buka Lembar A4 Siap Cetak</span>
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50/80 border-b border-slate-200 text-slate-400 uppercase text-[10px] font-bold tracking-wider">
                    <tr>
                        <th class="py-3.5 px-6">Nama Rombel</th>
                        <th class="py-3.5 px-6">Tingkat Kelas</th>
                        <th class="py-3.5 px-6 text-center">Jumlah Siswa</th>
                        <th class="py-3.5 px-6 text-center">Rata-rata Nilai</th>
                        <th class="py-3.5 px-6 text-center">Predikat</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @foreach($rombels as $idx => $rombel)
                        @php
                            $score = $rombelAvgScores[$idx] ?? 88;
                            $predikat = $score >= 90 ? 'A (Sangat Baik)' : ($score >= 80 ? 'B (Baik)' : 'C (Cukup)');
                            $badgeColor = $score >= 90 ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700';
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-6 font-bold text-slate-900">
                                {{ $rombel->nama_rombel }}
                            </td>
                            <td class="py-3.5 px-6 text-slate-500">
                                Kelas {{ $rombel->tingkat_kelas }}
                            </td>
                            <td class="py-3.5 px-6 text-center font-bold text-slate-800">
                                {{ $rombelStudentCounts[$idx] ?? 0 }} Siswa
                            </td>
                            <td class="py-3.5 px-6 text-center">
                                <span class="px-2.5 py-1 rounded-md text-xs font-bold {{ $badgeColor }}">
                                    {{ $score }}
                                </span>
                            </td>
                            <td class="py-3.5 px-6 text-center font-semibold text-slate-700">
                                {{ $predikat }}
                            </td>
                            <td class="py-3.5 px-6 text-right">
                                <a href="{{ route('admin.rombel.show', $rombel->id) }}" class="text-brand-navy hover:text-brand-accent font-bold hover:underline">
                                    Detail Siswa &rarr;
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- SCRIPT INSTANSIASI CHART.JS -->
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // 1. Inisialisasi Grafik Batang (Bar Chart) Rata-rata Nilai per Rombel
        const ctxBar = document.getElementById('barRombelChart').getContext('2d');
        const rombelLabels = {!! json_encode($rombelLabels) !!};
        const rombelScores = {!! json_encode($rombelAvgScores) !!};

        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: rombelLabels,
                datasets: [{
                    label: 'Skor Rata-rata Nilai',
                    data: rombelScores,
                    backgroundColor: '#1A324B',
                    borderRadius: 8,
                    hoverBackgroundColor: '#E63946',
                    maxBarThickness: 45
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rata-rata: ' + context.parsed.y + ' / 100';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            stepSize: 20,
                            font: { family: 'Plus Jakarta Sans', size: 11 }
                        },
                        grid: {
                            color: '#F1F5F9'
                        }
                    },
                    x: {
                        ticks: {
                            font: { family: 'Plus Jakarta Sans', size: 11, weight: 'bold' }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // 2. Inisialisasi Grafik Donut (Doughnut Chart) Status Portofolio
        const ctxDonut = document.getElementById('donutStatusChart').getContext('2d');
        new Chart(ctxDonut, {
            type: 'doughnut',
            data: {
                labels: ['Terverifikasi', 'Draft Ulasan'],
                datasets: [{
                    data: [{{ $totalVerified }}, {{ $totalDraft }}],
                    backgroundColor: ['#10B981', '#F59E0B'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF',
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { family: 'Plus Jakarta Sans', size: 12, weight: 'bold' },
                            boxWidth: 12,
                            padding: 15
                        }
                    }
                },
                cutout: '68%'
            }
        });
    });
</script>
@endsection
