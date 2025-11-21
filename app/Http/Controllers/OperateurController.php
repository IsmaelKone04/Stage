<?php

namespace App\Http\Controllers;

use App\Models\Operateurs;
use App\Models\Forage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class OperateurController extends Controller
{
    /**
     * Affiche la liste de tous les opérateurs
     *
     * @return View
     */
    public function index(): View
    {
        // Récupère tous les opérateurs avec le compte de leurs forages associés
        $operateurs = Operateurs::withCount('forage')->get();
        
        // Retourne la vue avec la liste des opérateurs
        return view('operateurs.index', compact('operateurs'));
    }

    /**
     * Affiche le formulaire de création d'un nouvel opérateur
     *
     * @return View
     */
    public function create(): View
    {
        // Retourne le formulaire de création d'un nouvel opérateur
        return view('operateurs.create');
    }

    /**
     * Enregistre un nouvel opérateur dans la base de données
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        // Validation des données du formulaire
        $request->validate([
            'nom' => 'required|string|max:255|unique:operateurs,nom'
        ]);

        // Création du nouvel opérateur avec les données validées
        Operateurs::create([
            'nom' => $request->nom
        ]);

        // Redirection vers la liste des opérateurs avec un message de succès
        return redirect()->route('operateurs.index')
            ->with('success', 'Opérateur créé avec succès.');
    }

    /**
     * Affiche les détails d'un opérateur spécifique avec ses forages associés
     *
     * @param  Operateurs  $operateur
     * @return View
     */
    public function show(Operateurs $operateur): View
    {
        // Charge les forages associés à cet opérateur
        $operateur->load('forage');
        
        // Retourne la vue avec les détails de l'opérateur et ses forages
        return view('operateurs.show', compact('operateur'));
    }

    /**
     * Affiche le formulaire d'édition d'un opérateur
     *
     * @param  Operateurs  $operateur
     * @return View
     */
    public function edit(Operateurs $operateur): View
    {
        // Retourne le formulaire d'édition avec l'opérateur à modifier
        return view('operateurs.edit', compact('operateur'));
    }

    /**
     * Met à jour un opérateur dans la base de données
     *
     * @param  Request  $request
     * @param  Operateurs  $operateur
     * @return RedirectResponse
     */
    public function update(Request $request, Operateurs $operateur): RedirectResponse
    {
        // Validation des données du formulaire
        // On ignore l'unicité du nom pour l'opérateur actuel
        $request->validate([
            'nom' => 'required|string|max:255|unique:operateurs,nom,' . $operateur->id
        ]);

        // Mise à jour de l'opérateur avec les nouvelles données
        $operateur->update([
            'nom' => $request->nom
        ]);

        // Redirection vers la liste des opérateurs avec un message de succès
        return redirect()->route('operateurs.index')
            ->with('success', 'Opérateur mis à jour avec succès.');
    }

    /**
     * Supprime un opérateur de la base de données
     *
     * @param  Operateurs  $operateur
     * @return RedirectResponse
     */
    public function destroy(Operateurs $operateur): RedirectResponse
    {
        // Vérification s'il y a des forages associés à cet opérateur
        if ($operateur->forage()->count() > 0) {
            // Redirection avec un message d'erreur si des forages sont associés
            return redirect()->route('operateurs.index')
                ->with('error', 'Impossible de supprimer l\'opérateur car il contient des forages.');
        }
        
        // Suppression de l'opérateur s'il n'y a pas de forages associés
        $operateur->delete();
        
        // Redirection vers la liste des opérateurs avec un message de succès
        return redirect()->route('operateurs.index')
            ->with('success', 'Opérateur supprimé avec succès.');
    }

    /**
     * API: Récupère les forages d'un opérateur spécifique
     *
     * @param  int  $id
     * @return JsonResponse
     */
    public function getForages(int $id): JsonResponse
    {
        // Récupère l'opérateur avec ses forages associés
        $operateur = Operateurs::with('forage')->findOrFail($id);
        
        // Retourne les forages au format JSON
        return response()->json($operateur->forage);
    }
}