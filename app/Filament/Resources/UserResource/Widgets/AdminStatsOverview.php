<?php

namespace App\Filament\Resources\UserResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\User;
use App\Models\Absensi;
use App\Models\TugasKegiatanHarian;
use App\Models\TugasMahasiswa;

class AdminStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $today = today();
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();
        $absensiHariIni = Absensi::whereDate('tanggal', $today)->count();
        $tugasAktif = TugasKegiatanHarian::where('status', 'active')->count();
        $tugasSelesai = TugasMahasiswa::where('status_pengerjaan', 'selesai')->count();
        
        return [
            Stat::make('Total Mahasiswa', $totalMahasiswa)
                ->description('Mahasiswa magang aktif')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
                
            Stat::make('Kehadiran Hari Ini', $absensiHariIni . '/' . $totalMahasiswa)
                ->description('Mahasiswa yang sudah absen')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('primary'),
                
            Stat::make('Tugas Aktif', $tugasAktif)
                ->description('Tugas yang sedang berjalan')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('warning'),
                
            Stat::make('Tugas Selesai', $tugasSelesai)
                ->description('Total tugas yang diselesaikan')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
        ];
    }
}
