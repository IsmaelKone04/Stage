<?php

namespace App\Imports;

use App\Models\Bloc;
use App\Models\Puits;
use App\Models\Operateurs;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class PuitsParBlocsImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (empty($row['PUITS'])) {
                continue;
            }

            $bloc = Bloc::firstOrCreate([
                'nom_blocs' => $row['BLOCS']
            ]);

            $operateur = Operateurs::firstOrCreate([
                'nom' => $row['OPERATEUR']
            ]);
            
            Puits::firstOrCreate(
                ['nom_puits' => $row['PUITS']],
                [
                    'bloc_id' => $bloc->id,
                    'date_debut' => isset($row['DEBUT']) ? Date::excelToDateTimeObject($row['DEBUT']) : null,
                    'kb' => $row['KB/RT(ft)'] ?? null,
                    'latitude_tete' => $row['LATITUDE (N)'] ?? null,
                    'longitude_tete' => $row['LONGITUDE (W)'] ?? null,
                    'coord_x_tete' => $row['X (mE)'] ?? null,
                    'coord_y_tete' => $row['Y (mN)'] ?? null,
                    'latitude_fond' => $row['LATITUDE'] ?? null,
                    'longitude_fond' => $row['LONGITUDE'] ?? null,
                    'coord_x_fond' => $row['X'] ?? null,
                    'coord_y_fond' => $row['Y'] ?? null,
                    'Status' => $row['STATUS'] ?? null,
                ]
            );
        }
    }

    public function chunkSize(): int
    {
        return 500; // Assurez-vous que cette valeur correspond à celle de BaseDonneesImport
    }
}