<?php

namespace App\Http\Controllers;

use App\Models\Puits;
use App\Models\Bloc;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PuitsController extends Controller
{
    /**
     * Affiche la liste de tous les puits
     *
     * @return View
     */
    public function index(Request $request): View
    {
        // Recherche et filtrage
        $search = $request->input('search');
        $bloc_id = $request->input('bloc_id');
        $sort = $request->input('sort', 'nom_puits');
        $order = $request->input('order', 'asc');

        // Requête de base
        $query = Puits::with('bloc');

        // 🔍 Filtre par recherche
        if ($search) {
            $query->where('nom_puits', 'like', "%$search%");
        }

        // 🎯 Filtre par bloc
        if ($bloc_id) {
            $query->where('bloc_id', $bloc_id);
        }

        // 🔁 Tri
        $query->orderBy($sort, $order);

        // Récupération
        $puits = $query->get();

        // 🔹 Ajout des blocs pour le filtre
        $blocs = Bloc::orderByRaw('SUBSTRING_INDEX(nom_blocs, "-", -1) + 0 ASC')->get();

        // Envoi à la vue
        return view('puits.index', compact('puits', 'blocs', 'search', 'bloc_id', 'sort', 'order'));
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
        // Les coordonnées sont maintenant validées comme des chaînes de caractères (string)
        $request->validate([
            'nom_puits' => 'required|unique:puits|max:255',
            'bloc_id' => 'required|exists:blocs,id',
            'localisation' => 'nullable|in:Onshore,Offshore',
            'latitude_tete' => 'nullable|string|max:255',
            'longitude_tete' => 'nullable|string|max:255',
            'coord_x_tete' => 'nullable|string|max:255',
            'coord_y_tete' => 'nullable|string|max:255',
            'latitude_fond' => 'nullable|string|max:255',
            'longitude_fond' => 'nullable|string|max:255',
            'coord_x_fond' => 'nullable|string|max:255',
            'coord_y_fond' => 'nullable|string|max:255',
            'Status' => 'nullable|string|max:255'
        ]);

        // Création du nouveau puits avec les données validées
        Puits::create($request->all());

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
        // Les coordonnées sont maintenant validées comme des chaînes de caractères (string)
        $request->validate([
            'nom_puits' => 'required|unique:puits,nom_puits,' . $puits->id . '|max:255',
            'bloc_id' => 'required|exists:blocs,id',
            'localisation' => 'nullable|in:Onshore,Offshore',
            'latitude_tete' => 'nullable|string|max:255',
            'longitude_tete' => 'nullable|string|max:255',
            'coord_x_tete' => 'nullable|string|max:255',
            'coord_y_tete' => 'nullable|string|max:255',
            'latitude_fond' => 'nullable|string|max:255',
            'longitude_fond' => 'nullable|string|max:255',
            'coord_x_fond' => 'nullable|string|max:255',
            'coord_y_fond' => 'nullable|string|max:255',
            'Status' => 'nullable|string|max:255'
        ]);

        // Mise à jour du puits avec les nouvelles données
        $puits->update($request->all());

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