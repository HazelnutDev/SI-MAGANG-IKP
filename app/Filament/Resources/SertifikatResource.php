<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SertifikatResource\Pages;
use App\Models\Sertifikat;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Filament\Notifications\Notification;

class SertifikatResource extends Resource
{
    protected static ?string $model = Sertifikat::class;
    protected static ?string $navigationIcon = 'heroicon-o-trophy';
    protected static ?string $navigationLabel = 'Sertifikat';
    protected static ?string $navigationGroup = 'Manajemen Magang';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Mahasiswa')
                ->schema([
                    Forms\Components\Select::make('user_id')
                        ->relationship('user', 'name', fn ($query) => $query->where('role', 'mahasiswa'))
                        ->label('Mahasiswa')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->name} - {$record->nim}")
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Informasi Sertifikat')
                ->schema([
                    Forms\Components\TextInput::make('nomor_sertifikat')
                        ->label('Nomor Sertifikat')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->default(fn () => '800.1.12.a/589/2/KOMINFOTIK/' . date('Y'))
                        ->helperText('Format: 800.1.12.a/589/2/KOMINFOTIK/YYYY')
                        ->placeholder('800.1.12.a/589/2/KOMINFOTIK/2024'),
                    
                    Forms\Components\DatePicker::make('tanggal_terbit')
                        ->label('Tanggal Terbit Sertifikat')
                        ->required()
                        ->default(now())
                        ->helperText('Tanggal penerbitan sertifikat'),
                ])
                ->columns(2),

            Forms\Components\Section::make('Periode Magang')
                ->schema([
                    Forms\Components\DatePicker::make('tanggal_mulai_magang')
                        ->label('Tanggal Mulai Magang')
                        ->required()
                        ->helperText('Tanggal mulai Program Praktik Kerja Lapangan (PKL)'),
                    
                    Forms\Components\DatePicker::make('tanggal_selesai_magang')
                        ->label('Tanggal Selesai Magang')
                        ->required()
                        ->helperText('Tanggal selesai Program Praktik Kerja Lapangan (PKL)')
                        ->afterStateUpdated(function ($state, $get, $set) {
                            $mulai = $get('tanggal_mulai_magang');
                            if ($mulai && $state) {
                                $durasi = \Carbon\Carbon::parse($mulai)->diffInDays(\Carbon\Carbon::parse($state)) + 1;
                                $set('durasi_magang', $durasi . ' hari');
                            }
                        }),
                    
                    Forms\Components\TextInput::make('durasi_magang')
                        ->label('Durasi Magang')
                        ->disabled()
                        ->helperText('Durasi akan dihitung otomatis berdasarkan tanggal mulai dan selesai')
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Forms\Components\Section::make('Informasi Instansi')
                ->schema([
                    Forms\Components\TextInput::make('nama_instansi')
                        ->label('Nama Instansi')
                        ->default('Dinas Komunikasi, Informatika dan Statistik Provinsi NTB')
                        ->required()
                        ->columnSpanFull(),
                    
                    Forms\Components\TextInput::make('lokasi_instansi')
                        ->label('Lokasi Instansi')
                        ->default('Mataram')
                        ->required(),
                    
                    Forms\Components\TextInput::make('kepala_dinas')
                        ->label('Kepala Dinas')
                        ->default('Dr. Najamuddin Amy, S.Sos., MM')
                        ->required(),
                ])
                ->columns(2),

            Forms\Components\Section::make('File Sertifikat')
                ->schema([
                    Forms\Components\FileUpload::make('file_sertifikat')
                        ->label('Upload File Sertifikat (PDF)')
                        ->disk('public')
                        ->directory('sertifikat')
                        ->acceptedFileTypes(['application/pdf'])
                        ->maxSize(5120) // 5MB
                        ->helperText('Upload file sertifikat dalam format PDF (maksimal 5MB)')
                        ->columnSpanFull(),
                ])
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Mahasiswa')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.nim')
                    ->label('NIM')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('user.kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'photographer' => 'success',
                        'videographer' => 'warning',
                        'prerelease' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                Tables\Columns\TextColumn::make('nomor_sertifikat')
                    ->label('Nomor Sertifikat')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Nomor sertifikat disalin!')
                    ->limit(30),
                Tables\Columns\TextColumn::make('tanggal_terbit')
                    ->label('Tanggal Terbit')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('periode_magang')
                    ->label('Periode Magang')
                    ->getStateUsing(function ($record) {
                        if ($record->tanggal_mulai_magang && $record->tanggal_selesai_magang) {
                            $mulai = \Carbon\Carbon::parse($record->tanggal_mulai_magang)->format('d/m/Y');
                            $selesai = \Carbon\Carbon::parse($record->tanggal_selesai_magang)->format('d/m/Y');
                            $durasi = \Carbon\Carbon::parse($record->tanggal_mulai_magang)
                                ->diffInDays(\Carbon\Carbon::parse($record->tanggal_selesai_magang)) + 1;
                            return "{$mulai} - {$selesai} ({$durasi} hari)";
                        }
                        return '-';
                    })
                    ->wrap(),
                Tables\Columns\TextColumn::make('nama_instansi')
                    ->label('Instansi')
                    ->limit(30)
                    ->tooltip(function ($record) {
                        return $record->nama_instansi;
                    }),
                Tables\Columns\IconColumn::make('file_sertifikat')
                    ->label('File')
                    ->boolean()
                    ->trueIcon('heroicon-o-document-check')
                    ->falseIcon('heroicon-o-document-minus')
                    ->trueColor('success')
                    ->falseColor('danger')
                    ->getStateUsing(fn ($record) => !empty($record->file_sertifikat)),
            ])
            ->headerActions([
                Tables\Actions\Action::make('exportSertifikat')
                    ->label('Export Data Sertifikat')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action(function () {
                        $sertifikats = Sertifikat::with('user')->orderBy('tanggal_terbit', 'desc')->get();

                        Log::info('Export Sertifikat: Fetched ' . $sertifikats->count() . ' records');

                        // Create proper CSV structure
                        $csvData = [];
                        
                        // Header row
                        $csvData[] = [
                            'No',
                            'NIM',
                            'Nama Mahasiswa',
                            'Kategori',
                            'Nomor Sertifikat',
                            'Tanggal Terbit',
                            'Tanggal Mulai Magang',
                            'Tanggal Selesai Magang',
                            'Durasi (Hari)',
                            'Nama Instansi',
                            'Lokasi Instansi',
                            'Kepala Dinas',
                            'Status File'
                        ];

                        // Data rows
                        $no = 1;
                        foreach ($sertifikats as $sertifikat) {
                            $mulai = \Carbon\Carbon::parse($sertifikat->tanggal_mulai_magang);
                            $selesai = \Carbon\Carbon::parse($sertifikat->tanggal_selesai_magang);
                            $durasi = $mulai->diffInDays($selesai) + 1;

                            $csvData[] = [
                                $no++,
                                $sertifikat->user->nim ?? '-',
                                $sertifikat->user->name ?? '-',
                                $sertifikat->user->kategori ? ucfirst($sertifikat->user->kategori) : '-',
                                $sertifikat->nomor_sertifikat ?? '-',
                                $sertifikat->tanggal_terbit ? \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('d/m/Y') : '-',
                                $sertifikat->tanggal_mulai_magang ? \Carbon\Carbon::parse($sertifikat->tanggal_mulai_magang)->format('d/m/Y') : '-',
                                $sertifikat->tanggal_selesai_magang ? \Carbon\Carbon::parse($sertifikat->tanggal_selesai_magang)->format('d/m/Y') : '-',
                                $durasi . ' hari',
                                $sertifikat->nama_instansi ?? 'Dinas Komunikasi, Informatika dan Statistik Provinsi NTB',
                                $sertifikat->lokasi_instansi ?? 'Mataram',
                                $sertifikat->kepala_dinas ?? 'Dr. Najamuddin Amy, S.Sos., MM',
                                $sertifikat->file_sertifikat ? 'Ada' : 'Belum Upload'
                            ];
                        }

                        Log::info('Export Sertifikat: Prepared ' . count($csvData) . ' rows');

                        $filename = 'data-sertifikat-' . date('Y-m-d') . '.csv';
                        
                        return new StreamedResponse(function () use ($csvData) {
                            $output = fopen('php://output', 'w');
                            
                            // Add BOM for proper UTF-8 encoding in Excel
                            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
                            
                            foreach ($csvData as $row) {
                                fputcsv($output, $row, ',', '"');
                            }
                            
                            fclose($output);
                        }, 200, [
                            'Content-Type' => 'text/csv; charset=UTF-8',
                            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                        ]);
                    }),

                Tables\Actions\Action::make('importSertifikat')
                    ->label('Import Data Sertifikat')
                    ->icon('heroicon-o-document-arrow-up')
                    ->color('primary')
                    ->form([
                        Forms\Components\FileUpload::make('csv_file')
                            ->label('File CSV')
                            ->acceptedFileTypes(['text/csv', '.csv'])
                            ->required()
                            ->helperText('Format: NIM, Nomor Sertifikat, Tanggal Terbit (dd/mm/yyyy), Tanggal Mulai (dd/mm/yyyy), Tanggal Selesai (dd/mm/yyyy)'),
                        
                        Forms\Components\Textarea::make('import_notes')
                            ->label('Catatan Import')
                            ->placeholder('Contoh format CSV:
NIM,Nomor Sertifikat,Tanggal Terbit,Tanggal Mulai,Tanggal Selesai
12345678,CERT-2024-ABC123,01/12/2024,01/10/2024,30/11/2024')
                            ->rows(4)
                            ->disabled(),
                    ])
                    ->action(function (array $data) {
                        $filePath = storage_path('app/public/' . $data['csv_file']);
                        
                        if (!file_exists($filePath)) {
                            Notification::make()
                                ->title('Error')
                                ->body('File tidak ditemukan.')
                                ->danger()
                                ->send();
                            return;
                        }

                        $csvData = array_map('str_getcsv', file($filePath));
                        $header = array_shift($csvData); // Remove header row
                        
                        $imported = 0;
                        $errors = [];

                        foreach ($csvData as $index => $row) {
                            $rowNumber = $index + 2; // +2 because we removed header and arrays are 0-indexed
                            
                            if (count($row) < 5) {
                                $errors[] = "Baris {$rowNumber}: Data tidak lengkap";
                                continue;
                            }

                            $nim = trim($row[0]);
                            $nomorSertifikat = trim($row[1]);
                            $tanggalTerbit = trim($row[2]);
                            $tanggalMulai = trim($row[3]);
                            $tanggalSelesai = trim($row[4]);

                            // Find user by NIM
                            $user = User::where('nim', $nim)->where('role', 'mahasiswa')->first();
                            if (!$user) {
                                $errors[] = "Baris {$rowNumber}: Mahasiswa dengan NIM {$nim} tidak ditemukan";
                                continue;
                            }

                            // Check if certificate already exists
                            if (Sertifikat::where('nomor_sertifikat', $nomorSertifikat)->exists()) {
                                $errors[] = "Baris {$rowNumber}: Nomor sertifikat {$nomorSertifikat} sudah ada";
                                continue;
                            }

                            try {
                                // Parse dates
                                $tanggalTerbitParsed = \Carbon\Carbon::createFromFormat('d/m/Y', $tanggalTerbit);
                                $tanggalMulaiParsed = \Carbon\Carbon::createFromFormat('d/m/Y', $tanggalMulai);
                                $tanggalSelesaiParsed = \Carbon\Carbon::createFromFormat('d/m/Y', $tanggalSelesai);

                                // Create certificate
                                Sertifikat::create([
                                    'user_id' => $user->id,
                                    'nomor_sertifikat' => $nomorSertifikat,
                                    'tanggal_terbit' => $tanggalTerbitParsed,
                                    'tanggal_mulai_magang' => $tanggalMulaiParsed,
                                    'tanggal_selesai_magang' => $tanggalSelesaiParsed,
                                ]);

                                $imported++;
                            } catch (\Exception $e) {
                                $errors[] = "Baris {$rowNumber}: Error - " . $e->getMessage();
                            }
                        }

                        // Clean up uploaded file
                        unlink($filePath);

                        // Show results
                        if ($imported > 0) {
                            Notification::make()
                                ->title('Import Berhasil')
                                ->body("Berhasil import {$imported} sertifikat." . 
                                      (count($errors) > 0 ? " {count($errors)} baris gagal diimport." : ""))
                                ->success()
                                ->send();
                        }

                        if (count($errors) > 0) {
                            Log::warning('Import Sertifikat Errors: ' . implode('; ', $errors));
                            
                            if ($imported === 0) {
                                Notification::make()
                                    ->title('Import Gagal')
                                    ->body('Tidak ada data yang berhasil diimport. Periksa format file CSV.')
                                    ->danger()
                                    ->send();
                            }
                        }
                    }),

                Tables\Actions\Action::make('downloadTemplate')
                    ->label('Download Template CSV')
                    ->icon('heroicon-o-document-text')
                    ->color('gray')
                    ->action(function () {
                        $csvData = [];
                        
                        // Header row
                        $csvData[] = [
                            'NIM',
                            'Nomor Sertifikat',
                            'Tanggal Terbit',
                            'Tanggal Mulai',
                            'Tanggal Selesai'
                        ];

                        // Example row
                        $csvData[] = [
                            '12345678',
                            'CERT-2024-ABC123',
                            '01/12/2024',
                            '01/10/2024',
                            '30/11/2024'
                        ];

                        $filename = 'template-import-sertifikat.csv';
                        
                        return new StreamedResponse(function () use ($csvData) {
                            $output = fopen('php://output', 'w');
                            
                            // Add BOM for proper UTF-8 encoding in Excel
                            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
                            
                            foreach ($csvData as $row) {
                                fputcsv($output, $row, ',', '"');
                            }
                            
                            fclose($output);
                        }, 200, [
                            'Content-Type' => 'text/csv; charset=UTF-8',
                            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                        ]);
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn ($record) => $record->file_sertifikat ? Storage::url($record->file_sertifikat) : null)
                    ->openUrlInNewTab()
                    ->visible(fn ($record) => $record->file_sertifikat),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => \App\Filament\Resources\SertifikatResource\Pages\ListSertifikats::route('/'),
            'create' => \App\Filament\Resources\SertifikatResource\Pages\CreateSertifikat::route('/create'),
            'edit' => \App\Filament\Resources\SertifikatResource\Pages\EditSertifikat::route('/{record}/edit'),
        ];
    }
}
