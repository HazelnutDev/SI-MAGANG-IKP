<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Mahasiswa';

    protected static ?string $navigationGroup = 'Manajemen User';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Akun')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->dehydrateStateUsing(fn($state) => Hash::make($state))
                            ->dehydrated(fn($state) => filled($state))
                            ->required(fn(string $context): bool => $context === 'create')
                            ->maxLength(255),
                        Forms\Components\Select::make('role')
                            ->options([
                                'admin' => 'Admin',
                                'mahasiswa' => 'Mahasiswa',
                            ])
                            ->default('mahasiswa')
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Informasi Mahasiswa')
                    ->schema([
                        Forms\Components\TextInput::make('nim')
                            ->label('NIM')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\TextInput::make('asal_sekolah')
                            ->label('Asal Sekolah')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('no_telp')
                            ->label('No. Telepon')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('alamat')
                            ->label('Alamat')
                            ->rows(3)
                            ->columnSpanFull(),
                        Forms\Components\FileUpload::make('foto_profil')
                            ->label('Foto Profil')
                            ->image()
                            ->disk('public')
                            ->directory('profile-photos')
                            ->imageEditor()
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->hidden(fn(Forms\Get $get) => $get('role') === 'admin'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('foto_profil')
                    ->label('Foto')
                    ->circular(),
                Tables\Columns\TextColumn::make('nim')
                    ->label('NIM')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('asal_sekolah')
                    ->label('Asal Sekolah'),
                Tables\Columns\TextColumn::make('no_telp')
                    ->label('Telepon'),
                Tables\Columns\TextColumn::make('alamat')
                    ->label('Alamat'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Terdaftar')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('nim')
                    ->label('Filter by NIM')
                    ->options(User::where('role', 'mahasiswa')->pluck('nim', 'nim')->toArray()),
                Tables\Filters\SelectFilter::make('name')
                    ->label('Filter by Nama')
                    ->options(User::where('role', 'mahasiswa')->pluck('name', 'name')->toArray()),
                Tables\Filters\SelectFilter::make('asal_sekolah')
                    ->label('Filter by Asal Sekolah')
                    ->options(User::where('role', 'mahasiswa')->pluck('asal_sekolah', 'asal_sekolah')->toArray()),
            ])
            ->headerActions([
                Tables\Actions\Action::make('exportMahasiswaNames')
                    ->label('Export Data Mahasiswa')
                    ->icon('heroicon-o-document-arrow-down')
                    ->action(function () {
                        $mahasiswa = User::where('role', 'mahasiswa')
                            ->orderBy('nim')
                            ->get();

                        Log::info('Export Mahasiswa Names: Fetched ' . $mahasiswa->count() . ' records');

                        // Buat struktur CSV yang tepat dengan bidang yang dikutip untuk menangani koma dan karakter khusus
                        $csvData = [];

                        // Header row
                        $csvData[] = [
                            'No',
                            'NIM',
                            'Nama Lengkap',
                            'Email',
                            'No. Telepon',
                            'Alamat',
                            'Tanggal Daftar'
                        ];

                        // Data rows
                        $no = 1;
                        foreach ($mahasiswa as $user) {
                            $csvData[] = [
                                $no++,
                                $user->nim ?? '-',
                                $user->name ?? '-',
                                $user->email ?? '-',
                                $user->no_telp ?? '-',
                                $user->alamat ?? '-',
                                $user->created_at ? $user->created_at->format('d/m/Y') : '-'
                            ];
                        }

                        Log::info('Export Mahasiswa Names: Prepared ' . count($csvData) . ' rows');

                        return Response::streamDownload(function () use ($csvData) {
                            $output = fopen('php://output', 'w');

                            // untuk pengkodean UTF-8 yang tepat di Excel
                            fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

                            foreach ($csvData as $row) {
                                fputcsv($output, $row, ',', '"');
                            }

                            fclose($output);
                        }, 'data-mahasiswa-' . date('Y-m-d') . '.csv', [
                            'Content-Type' => 'text/csv; charset=UTF-8',
                            'Content-Disposition' => 'attachment; filename="data-mahasiswa-magang-' . date('Y-m-d') . '.csv"',
                        ]);
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getWidgets(): array
    {
        return [
            UserResource\Widgets\AdminStatsOverview::class,
        ];
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
