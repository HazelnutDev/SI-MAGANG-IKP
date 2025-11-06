<?php

namespace App\Filament\Resources\TugasKegiatanHarianResource\Pages;

use App\Filament\Resources\TugasKegiatanHarianResource;
use App\Models\TugasMahasiswa;
use Filament\Resources\Pages\CreateRecord;

class CreateTugasKegiatanHarian extends CreateRecord
{
    protected static string $resource = TugasKegiatanHarianResource::class;

    protected $mahasiswaAssignments;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Store mahasiswa assignments temporarily
        if (isset($data['mahasiswa_assignments'])) {
            $this->mahasiswaAssignments = $data['mahasiswa_assignments'];
            unset($data['mahasiswa_assignments']);
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        // Assign tugas to selected mahasiswa with their categories
        if (isset($this->mahasiswaAssignments) && is_array($this->mahasiswaAssignments)) {
            foreach ($this->mahasiswaAssignments as $assignment) {
                if (isset($assignment['user_id']) && isset($assignment['kategori'])) {
                    TugasMahasiswa::create([
                        'tugas_id' => $this->record->id,
                        'user_id' => $assignment['user_id'],
                        'kategori' => $assignment['kategori'],
                        'catatan' => $assignment['catatan'] ?? null,
                        'status_pengerjaan' => 'belum',
                    ]);
                }
            }
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
