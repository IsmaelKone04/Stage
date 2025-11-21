<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class BaseDonneesImport implements WithMultipleSheets, WithChunkReading
{
    public function sheets(): array
    {
        return [
            // Le premier paramètre est le nom de la feuille
            // qui correspond au nom de votre fichier .csv
            'Puits par blocs' => new PuitsParBlocsImport(),
            'Puits forés depuis 1956' => new PuitsForesImport(),
            'Doc forage depuis 2011' => new DocForageImport(),
            'Puits Chrono' => new PuitsChronoImport(),
        ];
    }

    public function chunkSize(): int
    {
        return 500;
    }
}