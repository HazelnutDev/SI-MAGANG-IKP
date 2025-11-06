<?php

namespace App\Filament\Resources\UserResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            // Statistik Mahasiswa
            Stat::make('Total Mahasiswa', \App\Models\User::where('role', 'mahasiswa')->count())
                ->description('Mahasiswa magang aktif')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
                
            // Statistik Absensi Hari Ini
            Stat::make('Hadir Hari Ini', \App\Models\Absensi::whereDate('tanggal', today())->count())
                ->description('Mahasiswa yang sudah absen')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),
                
            // Statistik Tugas
            Stat::make('Tugas Aktif', \App\Models\TugasKegiatanHarian::where('status', 'active')->count())
                ->description('Tugas yang sedang berjalan')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('warning'),
                
            // Statistik Progress
            Stat::make('Tugas Selesai', \App\Models\TugasMahasiswa::where('status_pengerjaan', 'selesai')->count())
                ->description('Total tugas yang sudah diselesaikan')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
        ];
    }
}
