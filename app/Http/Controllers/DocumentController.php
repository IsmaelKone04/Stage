<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\DocForageimport;
use Maatwebsite\Excel\Facades\Excel;

class DocumentController extends Controller
{
    /**
     * Affiche le formulaire d'import Excel.
     */
    public function showForm()
    {
        return view('forages.import'); // chemin de la vue (à créer ci-dessous)
    }

    /**
     * Traite l'import Excel.
     */
    public function import(Request $request)
    {
        // Validation du fichier
        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        try {
            Excel::import(new DocForageimport, $request->file('file_excel'));

            return redirect()->back()->with('success', 'Import terminé avec succès !');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de l\'import : ' . $e->getMessage());
        }
    }
}
