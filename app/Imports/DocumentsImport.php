<?php

namespace App\Imports;

use App\Models\Document;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use illuminate\Support\Facades\Auth;

class DocumentsImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Vérifier que les colonnes néccessaires existent
        if (!isset($row['titre']) || empty($row['titre'])) {
            return null;
        }

        return new Document([
            'titre' => $row['titre'] ?? '',
            'reference' => $row['reference'] ?? 'DOC_' . time(),
            'description' => $row['description'] ?? '',
            'categorie' => $row['categorie'] ?? 'Divers',
            'annee' => $row['annee'] ?? null,
            'auteur' => $row['auteur'] ?? '',
            'mots_cles' => $row['mots_cles'] ?? '',
            'user_id' => Auth::id() ?? 1,  // ID de l'admin
            'extension' => 'pdf', // par defaut pour l'import
            'taille' => 0, // taille par defaut
            'fichier' => 'import_' .time() . 'pdf' // Fichier fictif
        ]);
    }

    public function headingRow(): int
    {
        return 1; // La première ligne contient les en-têtes
    }
}