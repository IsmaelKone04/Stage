<?php

namespace App\Http\Controllers;

use App\Models\Rigs;
use App\Models\Forage;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class RigController extends Controller
{
    /**
     * Affiche la liste de tous les rigs
     *
     * @return View
     */
    public function index(): View
    {
        // Récupère tous les rigs avec le compte de leurs forages associés
        $rigs = Rigs::withCount('forage')->get();
        
        // Retourne la vue avec la liste des rigs
        return view('rigs.index', compact('rigs'));
    }

    /**
     * Affiche le formulaire de création d'un nouveau rig
     *
     * @return View
     */
    public function create(): View
    {
        // Retourne le formulaire de création d'un nouveau rig
        return view('rigs.create');
    }

    /**
     * Enregistre un nouveau rig dans la base de données
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        // Validation des données du formulaire
        $request->validate([
            'nom_rig' => 'required|string|max:255|unique:rigs,nom_rig',
            'type_rig' => 'required|string|max:255'
        ]);

        // Création du nouveau rig avec les données validées
        Rigs::create([
            'nom_rig' => $request->nom_rig,
            'type_rig' => $request->type_rig
        ]);

        // Redirection vers la liste des rigs avec un message de succès
        return redirect()->route('rigs.index')
            ->with('success', 'Rig créé avec succès.');
    }

    /**
     * Affiche les détails d'un rig spécifique avec ses forages associés
     *
     * @param  Rigs  $rig
     * @return View
     */
    public function show(Rigs $rig): View
    {
        // Charge les forages associés à ce rig
        $rig->load('forage');
        
        // Retourne la vue avec les détails du rig et ses forages
        return view('rigs.show', compact('rig'));
    }

    /**
     * Affiche le formulaire d'édition d'un rig
     *
     * @param  Rigs  $rig
     * @return View
     */
    public function edit(Rigs $rig): View
    {
        // Retourne le formulaire d'édition avec le rig à modifier
        return view('rigs.edit', compact('rig'));
    }

    /**
     * Met à jour un rig dans la base de données
     *
     * @param  Request  $request
     * @param  Rigs  $rig
     * @return RedirectResponse
     */
    public function update(Request $request, Rigs $rig): RedirectResponse
    {
        // Validation des données du formulaire
        // On ignore l'unicité du nom pour le rig actuel
        $request->validate([
            'nom_rig' => 'required|string|max:255|unique:rigs,nom_rig,' . $rig->id,
            'type_rig' => 'required|string|max:255'
        ]);

        // Mise à jour du rig avec les nouvelles données
        $rig->update([
            'nom_rig' => $request->nom_rig,
            'type_rig' => $request->type_rig
        ]);

        // Redirection vers la liste des rigs avec un message de succès
        return redirect()->route('rigs.index')
            ->with('success', 'Rig mis à jour avec succès.');
    }

    /**
     * Supprime un rig de la base de données
     *
     * @param  Rigs  $rig
     * @return RedirectResponse
     */
    public function destroy(Rigs $rig): RedirectResponse
    {
        // Vérification s'il y a des forages associés à ce rig
        if ($rig->forage()->count() > 0) {
            // Redirection avec un message d'erreur si des forages sont associés
            return redirect()->route('rigs.index')
                ->with('error', 'Impossible de supprimer le rig car il contient des forages.');
        }
        
        // Suppression du rig s'il n'y a pas de forages associés
        $rig->delete();
        
        // Redirection vers la liste des rigs avec un message de succès
        return redirect()->route('rigs.index')
            ->with('success', 'Rig supprimé avec succès.');
    }

    /**
     * API: Récupère les forages d'un rig spécifique
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function getForages(int $id): JsonResponse
    {
        // Récupère le rig avec ses forages associés
        $rig = Rigs::with('forage')->findOrFail($id);
        
        // Retourne les forages au format JSON
        return response()->json($rig->forage);
    }

    /**
     * Filtre les rigs par type
     *
     * @param  Request  $request
     * @return View
     */
    public function filterByType(Request $request): View
    {
        // Validation du type de rig
        $request->validate([
            'type_rig' => 'required|string|max:255'
        ]);

        // Récupère les rigs filtrés par type
        $rigs = Rigs::where('type_rig', $request->type_rig)
                    ->withCount('forage')
                    ->get();
        
        // Retourne la vue avec les rigs filtrés
        return view('rigs.index', compact('rigs'))
            ->with('selectedType', $request->type_rig);
    }
}