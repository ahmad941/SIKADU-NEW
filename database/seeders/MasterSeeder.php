<?php

namespace Database\Seeders;

use App\Models\ActionMaster;
use App\Models\CounselingMaster;
use Illuminate\Database\Seeder;

class MasterSeeder extends Seeder
{
    public function run(): void
    {
        $counselings = [
            ['code' => 'PL01', 'title' => 'ASI Eksklusif & MP-ASI', 'content' => '<p>Edukasi pemberian ASI eksklusif 0-6 bulan dan MP-ASI bergizi seimbang.</p>'],
            ['code' => 'PL02', 'title' => 'Gizi Seimbang Balita', 'content' => '<p>Panduan pemenuhan karbohidrat, protein hewani, sayur, dan buah untuk tumbuh kembang balita.</p>'],
            ['code' => 'PL03', 'title' => 'Pencegahan Stunting', 'content' => '<p>Pemantauan rutin berat badan, tinggi badan, serta kebersihan sanitasi lingkungan.</p>'],
        ];

        foreach ($counselings as $item) {
            CounselingMaster::updateOrCreate(['code' => $item['code']], $item);
        }

        $actions = [
            ['code' => 'TD01', 'name' => 'VITAMIN A / B', 'type' => 'vitamin', 'description' => 'Pemberian suplementasi vitamin'],
            ['code' => 'TD02', 'name' => 'HEPATITIS B', 'type' => 'imunisasi', 'description' => 'Imunisasi Hepatitis B (HB-0)'],
            ['code' => 'TD03', 'name' => 'BCG', 'type' => 'imunisasi', 'description' => 'Imunisasi BCG'],
            ['code' => 'TD04', 'name' => 'POLIO TETES 1', 'type' => 'imunisasi', 'description' => 'Imunisasi Polio Oral 1'],
            ['code' => 'TD05', 'name' => 'DPT-HB-HIB 1', 'type' => 'imunisasi', 'description' => 'Imunisasi Pentabio 1'],
            ['code' => 'TD06', 'name' => 'POLIO TETES 2', 'type' => 'imunisasi', 'description' => 'Imunisasi Polio Oral 2'],
            ['code' => 'TD07', 'name' => 'PCV 1', 'type' => 'imunisasi', 'description' => 'Imunisasi PCV 1'],
            ['code' => 'TD08', 'name' => 'DPT-HB-HIB 2', 'type' => 'imunisasi', 'description' => 'Imunisasi Pentabio 2'],
            ['code' => 'TD09', 'name' => 'POLIO TETES 3', 'type' => 'imunisasi', 'description' => 'Imunisasi Polio Oral 3'],
            ['code' => 'TD10', 'name' => 'PCV 2', 'type' => 'imunisasi', 'description' => 'Imunisasi PCV 2'],
            ['code' => 'TD11', 'name' => 'DPT-HB-HIB 3', 'type' => 'imunisasi', 'description' => 'Imunisasi Pentabio 3'],
            ['code' => 'TD12', 'name' => 'POLIO TETES 4', 'type' => 'imunisasi', 'description' => 'Imunisasi Polio Oral 4'],
            ['code' => 'TD13', 'name' => 'POLIO SUNTIK (IPV)', 'type' => 'imunisasi', 'description' => 'Imunisasi Polio Suntik'],
            ['code' => 'TD14', 'name' => 'CAMPAK-RUBELLA', 'type' => 'imunisasi', 'description' => 'Imunisasi MR'],
            ['code' => 'TD15', 'name' => 'JE', 'type' => 'imunisasi', 'description' => 'Imunisasi Japanese Encephalitis'],
            ['code' => 'TD16', 'name' => 'PCV 3', 'type' => 'imunisasi', 'description' => 'Imunisasi PCV 3'],
        ];

        foreach ($actions as $item) {
            ActionMaster::updateOrCreate(['code' => $item['code']], $item);
        }
    }
}
