<?php

namespace App\Filament\Resources\AbsensiResource\Widgets;

use Filament\Widgets\ChartWidget;

class AbsensiChart extends ChartWidget
{
    protected static ?string $heading = 'Status Absensi Bulan ' . '';
    
    // Membuat chart lebih besar dengan mengatur column span
    protected int | string | array $columnSpan = 'full';
    
    // Mengatur tinggi chart
    protected static ?string $maxHeight = '400px';

    public function getHeading(): ?string
    {
        return 'Status Absensi Bulan ' . now()->format('F Y');
    }

    protected function getData(): array
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;
        
        $hadir = \App\Models\Absensi::whereMonth('tanggal', $currentMonth)
            ->whereYear('tanggal', $currentYear)
            ->where('status', 'hadir')->count();
            
        $izin = \App\Models\Absensi::whereMonth('tanggal', $currentMonth)
            ->whereYear('tanggal', $currentYear)
            ->where('status', 'izin')->count();
            
        $sakit = \App\Models\Absensi::whereMonth('tanggal', $currentMonth)
            ->whereYear('tanggal', $currentYear)
            ->where('status', 'sakit')->count();
            
        $alpha = \App\Models\Absensi::whereMonth('tanggal', $currentMonth)
            ->whereYear('tanggal', $currentYear)
            ->where('status', 'alpha')->count();

        return [
            'datasets' => [
                [
                    'data' => [$hadir, $izin, $sakit, $alpha],
                    'backgroundColor' => [
                        '#10B981', // Green untuk Hadir
                        '#F59E0B', // Yellow untuk Izin  
                        '#3B82F6', // Blue untuk Sakit
                        '#EF4444'  // Red untuk Alpha
                    ],
                    'borderWidth' => 2,
                    'borderColor' => '#ffffff',
                ],
            ],
            'labels' => [
                'Hadir (' . $hadir . ')',
                'Izin (' . $izin . ')', 
                'Sakit (' . $sakit . ')',
                'Alpha (' . $alpha . ')'
            ],
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                    'labels' => [
                        'usePointStyle' => true,
                        'padding' => 20,
                        'font' => [
                            'size' => 14,
                        ],
                    ],
                ],
            ],
            'maintainAspectRatio' => false,
            'responsive' => true,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
