<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TugasKegiatanHarianResource\Pages;
use App\Models\TugasKegiatanHarian;
use App\Models\User;
use App\Models\TugasMahasiswa;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TugasKegiatanHarianResource extends Resource
{
    protected static ?string $model = TugasKegiatanHarian::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Tugas Kegiatan';

    protected static ?string $navigationGroup = 'Manajemen Magang';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Tugas')
                    ->schema([
                        Forms\Components\TextInput::make('judul_tugas')
                            ->label('Judul Tugas')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi Tugas')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'active' => 'Active',
                                'completed' => 'Completed',
                            ])
                            ->default('active')
                            ->required(),
                        Forms\Components\DatePicker::make('tanggal_mulai')
                            ->label('Tanggal Mulai')
                            ->required(),
                        Forms\Components\DatePicker::make('tanggal_selesai')
                            ->label('Tanggal Selesai')
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Assign Mahasiswa')
                    ->schema([
                        Forms\Components\Repeater::make('mahasiswa_assignments')
                            ->label('Penugasan Mahasiswa')
                            ->schema([
                                Forms\Components\Select::make('user_id')
                                    ->label('Mahasiswa')
                                    ->options(function () {
                                        return User::where('role', 'mahasiswa')
                                            ->get()
                                            ->mapWithKeys(function ($user) {
                                                return [$user->id => $user->name . ' (' . ($user->nim ?? 'No NIM') . ')'];
                                            });
                                    })
                                    ->searchable()
                                    ->required()
                                    ->placeholder('Cari berdasarkan nama atau NIM'),
                                Forms\Components\Select::make('kategori')
                                    ->label('Kategori Tugas')
                                    ->options([
                                        'photographer' => 'Photographer',
                                        'videographer' => 'Videographer',
                                        'pressrelease' => 'Press Release',
                                    ])
                                    ->required(),
                                Forms\Components\Textarea::make('catatan')
                                    ->label('Catatan Khusus')
                                    ->placeholder('Catatan khusus untuk mahasiswa ini (opsional)')
                                    ->rows(2),
                            ])
                            ->columns(3)
                            ->addActionLabel('Tambah Mahasiswa')
                            ->defaultItems(1)
                            ->columnSpanFull()
                            ->helperText('Tambahkan mahasiswa dan tentukan kategori tugas untuk masing-masing mahasiswa'),
                    ])
                    ->hidden(fn (string $context): bool => $context === 'edit'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('judul_tugas')
                    ->label('Judul Tugas')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tugasMahasiswa.user.name')
                    ->label('Mahasiswa Ditugaskan')
                    ->badge()
                    ->separator(',')
                    ->limit(50),
                Tables\Columns\TextColumn::make('tugasMahasiswa.kategori')
                    ->label('Kategori')
                    ->badge()
                    ->colors([
                        'primary' => 'photographer',
                        'success' => 'videographer',
                        'warning' => 'pressrelease',
                    ])
                    ->separator(','),
                Tables\Columns\TextColumn::make('tanggal_mulai')
                    ->label('Mulai')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tanggal_selesai')
                    ->label('Selesai')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'active',
                        'secondary' => 'completed',
                    ]),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tugasMahasiswa.kategori')
                    ->label('Kategori')
                    ->options([
                        'photographer' => 'Photographer',
                        'videographer' => 'Videographer',
                        'pressrelease' => 'Press Release',
                    ])
                    ->relationship('tugasMahasiswa', 'kategori'),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'active' => 'Active',
                        'completed' => 'Completed',
                    ]),
                Tables\Filters\SelectFilter::make('tugasMahasiswa.user_id')
                    ->label('Mahasiswa')
                    ->options(function () {
                        return User::where('role', 'mahasiswa')
                            ->pluck('name', 'id');
                    })
                    ->relationship('tugasMahasiswa', 'user_id'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListTugasKegiatanHarians::route('/'),
            'create' => Pages\CreateTugasKegiatanHarian::route('/create'),
            'edit' => Pages\EditTugasKegiatanHarian::route('/{record}/edit'),
            'view' => Pages\ViewTugasKegiatanHarian::route('/{record}'),
        ];
    }


}
