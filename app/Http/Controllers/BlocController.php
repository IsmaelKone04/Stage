<?php

namespace App\Http\Controllers;

use App\Models\Bloc;
use App\Models\Puits;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class BlocController extends Controller
{
    /**
     * Affiche la liste de tous les blocs
     */
    public function index(): View
    {
        $blocs = Bloc::withCount('puits')->get();
        return view('blocs.index', compact('blocs'));
    }

    /**
     * Affiche le formulaire de création d'un nouveau bloc
     */
    public function create(): View
    {
        return view('blocs.create');
    }

    /**
     * Enregistre un nouveau bloc dans la base de données
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nom_blocs' => 'required|string|max:255|unique:blocs,nom_blocs'
        ]);

        Bloc::create([
            'nom_blocs' => $request->nom_blocs
        ]);

        return redirect()->route('blocs.index')
            ->with('success', 'Bloc créé avec succès.');
    }

    /**
     * Affiche les détails d'un bloc spécifique avec ses puits associés
     */
    public function show(Bloc $bloc): View
    {
        $bloc->load('puits');
        return view('blocs.show', compact('bloc'));
    }

    /**
     * Affiche le formulaire d'édition d'un bloc
     */
    public function edit(Bloc $bloc): View
    {
        return view('blocs.edit', compact('bloc'));
    }

    /**
     * Met à jour un bloc dans la base de données
     */
    public function update(Request $request, Bloc $bloc): RedirectResponse
    {
        $request->validate([
            'nom_blocs' => 'required|string|max:255|unique:blocs,nom_blocs,' . $bloc->id
        ]);

        $bloc->update([
            'nom_blocs' => $request->nom_blocs
        ]);

        return redirect()->route('blocs.index')
            ->with('success', 'Bloc mis à jour avec succès.');
    }

    /**
     * Supprime un bloc de la base de données
     */
    public function destroy(Bloc $bloc): RedirectResponse
    {
        if ($bloc->puits()->count() > 0) {
            return redirect()->route('blocs.index')
                ->with('error', 'Impossible de supprimer le bloc car il contient des puits.');
        }
        
        $bloc->delete();
        
        return redirect()->route('blocs.index')
            ->with('success', 'Bloc supprimé avec succès.');
    }

    /**
     * Affiche le formulaire pour ajouter des puits à un bloc
     */
    public function showAddPuitsForm(Bloc $bloc): View
    {
        return view('blocs.add-puits', compact('bloc'));
    }

    public function stats(): View
    {
        $totalBlocs = Bloc::count();
        $totalPuits = Puits::count();
        $mostPuitsBloc = Bloc::withCount('puits')->orderBy('puits_count', 'desc')->first();

        $stats = [
            'total_blocs' => $totalBlocs,
            'total_puits' => $totalPuits,
            'most_puits_bloc' => $mostPuitsBloc,
        ];

        return view('blocs.stats', compact('stats'));
    }

    /**
     * Traite l'ajout de plusieurs puits à un bloc
     */
    public function addPuits(Request $request, Bloc $bloc): RedirectResponse
    {
        $request->validate([
            'noms_puits' => 'required|string'
        ]);

        $nomsPuits = array_filter(
            array_map('trim', explode(',', $request->noms_puits))
        );

        foreach ($nomsPuits as $nomPuits) {
            // Validation individuelle pour chaque puits
            $validator = validator(['nom_puits' => $nomPuits], [
                'nom_puits' => 'required|string|unique:puits,nom_puits'
            ]);

            if ($validator->fails()) {
                continue; // Skip les noms invalides ou dupliqués
            }

            Puits::create([
                'nom_puits' => $nomPuits,
                'bloc_id' => $bloc->id
            ]);
        }

        return redirect()->route('blocs.show', $bloc)
            ->with('success', 'Puits ajoutés avec succès au bloc.');
    }
}