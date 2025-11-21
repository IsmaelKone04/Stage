<?php

namespace App\Http\Controllers;

use App\Models\Puits;
use App\Models\Bloc;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PuitsControllerCopy extends Controller
{
    /**
     * Affiche la liste de tous les puits
     *
     * @return View
     */
    public function index(): View
    {
        // Récupère tous les puits avec leurs relations (bloc)
        $puits = Puits::with('bloc')->get();
        
        // Retourne la vue avec la liste des puits
        return view('puits.index', compact('puits'));
    }

    /**
     * Affiche le formulaire de création d'un nouveau puits
     *
     * @return View
     */
    public function create(): View
    {
        // Récupère tous les blocs pour les afficher dans le formulaire de sélection
        $blocs = Bloc::all();
        
        // Retourne le formulaire de création avec la liste des blocs
        return view('puits.create', compact('blocs'));
    }

    /**
     * Enregistre un nouveau puits dans la base de données
     *
     * @param  \Illuminate\Http\Request  $request
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        // Validation des données du formulaire
        $request->validate([
            'nom_puits' => 'required|unique:puits|max:255',
            'bloc_id' => 'required|exists:blocs,id',
            'localisation' => 'nullable|in:Onshore,Offshore',
            'latitude_tete' => 'nullable|numeric|between:-90,90',
            'longitude_tete' => 'nullable|numeric|between:-180,180',
            'coord_x_tete' => 'nullable|numeric',
            'coord_y_tete' => 'nullable|numeric',
            'latitude_fond' => 'nullable|numeric|between:-90,90',
            'longitude_fond' => 'nullable|numeric|between:-180,180',
            'coord_x_fond' => 'nullable|numeric',
            'coord_y_fond' => 'nullable|numeric',
            'Status' => 'nullable|string|max:255'
        ]);

        // Création du nouveau puits avec les données validées
        Puits::create([
            'nom_puits' => $request->nom_puits,
            'bloc_id' => $request->bloc_id,
            'localisation' => $request->localisation,
            'latitude_tete' => $request->latitude_tete,
            'longitude_tete' => $request->longitude_tete,
            'coord_x_tete' => $request->coord_x_tete,
            'coord_y_tete' => $request->coord_y_tete,
            'latitude_fond' => $request->latitude_fond,
            'longitude_fond' => $request->longitude_fond,
            'coord_x_fond' => $request->coord_x_fond,
            'coord_y_fond' => $request->coord_y_fond,
            'Status' => $request->Status
        ]);

        // Redirection vers la liste des puits avec un message de succès
        return redirect()->route('puits.index')
            ->with('success', 'Puits créé avec succès.');
    }

    /**
     * Affiche les détails d'un puits spécifique
     *
     * @param  Puits  $puits
     * @return View
     */
    public function show(Puits $puits): View
    {
        // Charge les relations pour l'affichage
        $puits->load('bloc', 'forages');
        
        // Retourne la vue avec les détails du puits
        return view('puits.show', compact('puits'));
    }

    /**
     * Affiche le formulaire d'édition d'un puits
     *
     * @param  Puits  $puits
     * @return View
     */
    public function edit(Puits $puits): View
    {
        // Récupère tous les blocs pour les afficher dans le formulaire de sélection
        $blocs = Bloc::all();
        
        // Retourne le formulaire d'édition avec le puits et la liste des blocs
        return view('puits.edit', compact('puits', 'blocs'));
    }

    /**
     * Met à jour un puits dans la base de données
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  Puits  $puits
     * @return RedirectResponse
     */
    public function update(Request $request, Puits $puits): RedirectResponse
    {
        // Validation des données du formulaire
        // Note: On ignore l'unicité du nom pour le puits actuel
        $request->validate([
            'nom_puits' => 'required|unique:puits,nom_puits,' . $puits->id . '|max:255',
            'bloc_id' => 'required|exists:blocs,id',
            'localisation' => 'nullable|in:Onshore,Offshore',
            'latitude_tete' => 'nullable|numeric|between:-90,90',
            'longitude_tete' => 'nullable|numeric|between:-180,180',
            'coord_x_tete' => 'nullable|numeric',
            'coord_y_tete' => 'nullable|numeric',
            'latitude_fond' => 'nullable|numeric|between:-90,90',
            'longitude_fond' => 'nullable|numeric|between:-180,180',
            'coord_x_fond' => 'nullable|numeric',
            'coord_y_fond' => 'nullable|numeric',
            'Status' => 'nullable|string|max:255'
        ]);

        // Mise à jour du puits avec les nouvelles données
        $puits->update([
            'nom_puits' => $request->nom_puits,
            'bloc_id' => $request->bloc_id,
            'localisation' => $request->localisation,
            'latitude_tete' => $request->latitude_tete,
            'longitude_tete' => $request->longitude_tete,
            'coord_x_tete' => $request->coord_x_tete,
            'coord_y_tete' => $request->coord_y_tete,
            'latitude_fond' => $request->latitude_fond,
            'longitude_fond' => $request->longitude_fond,
            'coord_x_fond' => $request->coord_x_fond,
            'coord_y_fond' => $request->coord_y_fond,
            'Status' => $request->Status
        ]);

        // Redirection vers la liste des puits avec un message de succès
        return redirect()->route('puits.index')
            ->with('success', 'Puits mis à jour avec succès.');
    }

    /**
     * Supprime un puits de la base de données
     *
     * @param  Puits  $puits
     * @return RedirectResponse
     */
    public function destroy(Puits $puits): RedirectResponse
    {
        // Suppression du puits
        $puits->delete();
        
        // Redirection vers la liste des puits avec un message de succès
        return redirect()->route('puits.index')
            ->with('success', 'Puits supprimé avec succès.');
    }
}