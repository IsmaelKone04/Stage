<?php

namespace App\Imports;

use Exception;
use App\Models\Bloc;
use App\Models\Rigs;
use App\Models\Puits;
use App\Models\Forage;
use App\Models\Operateurs;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class DocForageImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    public function collection(Collection $rows)
    {
        $foragesBatch = [];

        foreach ($rows as $row) {
            // On saute les lignes vides
            if (empty($row['PUITS'])) continue;

            // === 1️⃣ Bloc ===
            $bloc = Bloc::firstOrCreate([
                'nom_blocs' => trim($row['BLOCS '] ?? $row['BLOCS'] ?? 'Inconnu'),
            ]);

            // === 2️⃣ Opérateur ===
            $operateur = Operateurs::firstOrCreate([
                'nom' => trim($row['OPERATEUR'] ?? 'Inconnu'),
            ]);

            // === 3️⃣ Puits ===
            $puits = Puits::updateOrCreate(
                ['nom_puits' => trim($row['PUITS'])],
                [
                    'bloc_id' => $bloc->id,
                    'latitude_tete' => $row['LATITUDE (N)'] ?? null,
                    'longitude_tete' => $row['LONGITUDE (W)'] ?? null,
                    'coord_x_tete' => $row['X (mE)'] ?? null,
                    'coord_y_tete' => $row['Y (mN)'] ?? null,
                    'latitude_fond' => $row['LATITUDE'] ?? null,
                    'longitude_fond' => $row['LONGITUDE'] ?? null,
                    'coord_x_fond' => $row['X'] ?? null,
                    'coord_y_fond' => $row['Y'] ?? null,
                ]
            );

            // === 4️⃣ Rig (optionnel, ici générique) ===
            $rig = Rigs::firstOrCreate([
                'nom_rig' => 'Inconnu',
                'type_rig' => $row['TYPE'] ?? 'N/A',
            ]);

            // === 5️⃣ Dates ===
            $dateDebut = null;
            $dateFin = null;

            try {
                if (!empty($row['DEBUT'])) {
                    $dateDebut = Date::excelToDateTimeObject($row['DEBUT']);
                }
            } catch (\Throwable $e) {
                $dateDebut = $row['DEBUT']; // si c’est une date texte
            }

            try {
                if (!empty($row['FIN au TD'])) {
                    $dateFin = Date::excelToDateTimeObject($row['FIN au TD']);
                }
            } catch (\Throwable $e) {
                $dateFin = $row['FIN au TD'];
            }

            // === 6️⃣ Préparation du forage ===
            $foragesBatch[] = [
                'puits_id' => $puits->id,
                'bloc_id' => $bloc->id,
                'operateurs_id' => $operateur->id,
                'rigs_id' => $rig->id,
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
                'kb' => $row['KB/RT(ft)'] ?? null,
                'statuts' => $row['STATUS'] ?? null,
                'type' => $row['TYPE'] ?? null,
                'td_ft' => $row['TD ft'] ?? null,
                'td_m' => $row['TD m'] ?? null,
                'FTM_au_TD' => $row['FTM au T.D'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        // === 7️⃣ Insertion en bloc (10 lignes max par chunk) ===
        if (!empty($foragesBatch)) {
            DB::transaction(function () use ($foragesBatch) {
                foreach (array_chunk($foragesBatch, 10) as $chunk) {
                    Forage::insert($chunk);
                }
            });
        }
    }

    // === 8️⃣ Taille de chunk Excel ===
    public function chunkSize(): int
    {
        return 10; // 10 lignes à la fois
    }

    public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv'
    ]);

    try {
        // Exécution de l'import
        Excel::import(new DocForageImport, $request->file('file'));

        // Message de succès
        return back()->with('success', '✅ Import terminé avec succès ! Les forages ont été ajoutés à la base de données.');
    } catch (Exception $e) {
        // Journalise l’erreur dans storage/logs/laravel.log
        Log::error('Erreur import Forages : '.$e->getMessage(), ['trace' => $e->getTraceAsString()]);

        // Message d’erreur utilisateur
        return back()->with('error', '⚠️ Une erreur est survenue pendant l’import : '.$e->getMessage());
    }
}
}


