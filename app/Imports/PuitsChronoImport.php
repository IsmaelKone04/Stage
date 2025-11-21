<?php

namespace App\Imports;

use App\Models\Bloc;
use App\Models\Rigs;
use App\Models\Puits;
use App\Models\Forage;
use App\Models\Operateurs;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class PuitsChronoImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (empty($row['puits'])) {
                continue;
            }

            $bloc = Bloc::firstOrCreate(['nom_blocs' => $row['blocs']]);
            $operateur = Operateurs::firstOrCreate(['nom' => $row['opérateurs']]);
            
            $puits = Puits::firstOrCreate(
                ['nom_puits' => $row['puits']],
                ['bloc_id' => $bloc->id]
            );

            Forage::create([
                'puits_id' => $puits->id,
                'bloc_id' => $bloc->id,
                'operateurs_id' => $operateur->id,
                'rigs_id' => null, // Pas de données de rig
                'date_debut' => isset($row['debut']) ? Date::excelToDateTimeObject($row['debut']) : null,
                'date_fin' => isset($row['fin_au_td']) ? Date::excelToDateTimeObject($row['fin_au_td']) : null,
                'profondeur_eau' => $row['profondeur_deau_m'] ?? null,
                'statuts' => $row['statut'] ?? null,
                'cout_usd' => $row['cout_des_opérations_usd'] ?? null,
            ]);
        }
    }
    public function chunkSize(): int
    {
        return 500; // Assurez-vous que cette valeur correspond à celle de BaseDonneesImport
    }
}