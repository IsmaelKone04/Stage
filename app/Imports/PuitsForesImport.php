<?php

namespace App\Imports;

use App\Models\Rig;
use App\Models\Bloc;
use App\Models\Puits;
use App\Models\Forage;
use App\Models\Operateurs;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class PuitsForesImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (empty($row['puits'])) {
                continue;
            }

            // Récupère ou crée les entités parentes
            $bloc = Bloc::firstOrCreate(['nom_blocs' => $row['bloc']]);
            $operateur = Operateurs::firstOrCreate(['nom' => $row['operateur']]);
            
            $puits = Puits::firstOrCreate(
                ['nom_puits' => $row['puits']],
                ['bloc_id' => $bloc->id]
            );

            Forage::create([
                'puits_id' => $puits->id,
                'bloc_id' => $bloc->id,
                'operateurs_id' => $operateur->id,
                'rigs_id' => null, // Pas de données de rig dans cette feuille
                'date_debut' => isset($row['debut']) ? Date::excelToDateTimeObject($row['debut']) : null,
                'date_fin' => isset($row['fin_au_td']) ? Date::excelToDateTimeObject($row['fin_au_td']) : null,
                'profondeur_eau' => $row['wd_m'] ?? null,
                'statuts' => $row['statut_forage'] ?? null,
                'formation' => $row['formation'] ?? null,
                'horizons_fores' => $row['horizons_fores'] ?? null,
                'cout_usd' => $row['coüt_usd'] ?? null,
            ]);
        }
    }
    public function chunkSize(): int
    {
        return 500;
    }
}