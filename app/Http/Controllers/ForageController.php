<?php

namespace App\Http\Controllers;

use App\Models\Bloc;
use App\Models\Rigs;
use App\Models\Puits;
use App\Models\Forage;
use Illuminate\View\View;
use App\Models\Operateurs;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class ForageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        // Récupération des filtres et recherche
        $search = $request->input('search');
        $bloc_id = $request->input('bloc_id');
        $type = $request->input('type');
        $sort = $request->input('sort', 'date_debut'); // tri par défaut : date_debut
        $order = $request->input('order', 'desc'); // ordre par défaut : décroissant

        // Base de la requête
        $query = Forage::with(['puits', 'operateur', 'bloc', 'rig']);

        // 🔍 Filtre recherche globale
        if ($search) {
            $query->whereHas('puits', fn($q) => $q->where('nom_puits', 'like', "%$search%"))
                ->orWhereHas('operateur', fn($q) => $q->where('nom', 'like', "%$search%"))
                ->orWhere('Type', 'like', "%$search%");
        }

        // 🎯 Filtrer par bloc
        if ($bloc_id) {
            $query->where('bloc_id', $bloc_id);
        }

        // 🎯 Filtrer par type de forage
        if ($type) {
            $query->where('Type', $type);
        }

        // 🔁 Tri
        $query->orderBy($sort, $order);

        // Pagination
        $forages = $query->paginate(20);

        // Récupération des options pour les filtres
        $blocs = Bloc::all();
        $types = ['Exploration', 'evaluation', 'Production', 'développement'];

        return view('forages.index', compact('forages', 'blocs', 'types', 'search', 'bloc_id', 'type', 'sort', 'order'));
        
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $puits = Puits::all();
        $blocs = Bloc::orderByRaw('SUBSTRING_INDEX(nom_blocs, "-", -1) + 0 ASC')->get();
        $operateurs = Operateurs::all();
        $rigs = Rigs::all();
        
        return view('forages.create', compact('puits', 'blocs', 'operateurs','rigs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'puits_id' => 'required|exists:puits,id',
            'bloc_id' => 'required|exists:blocs,id',
            'rigs_id' => 'nullable|exists:rigs,id',
            'operateurs_id' => 'nullable|exists:operateurs,id',
            'Type' => 'nullable|in:Exploration,evaluation,Production,dévéloppement,Expl_Dével,Expl_Eval',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'profondeur_eau' => 'nullable|numeric|min:0',
            'kb' => 'nullable|numeric|min:0',
            "WD_m" => 'nullable|string|max:255',
            "WD_ft" => 'nullable|string|max:255',
            "FTM_au_TD" => 'nullable|string|max:255',
            'td_ft' => 'nullable|numeric|min:0',
            'td_m' => 'nullable|numeric|min:0',
            'statuts' => 'nullable|string|max:255',
            'formation' => 'nullable|string|max:255',
            'horizons_fores' => 'nullable|string|max:255',
            'cout_usd' => 'nullable|numeric|min:0',
            'budget_afe' => 'nullable|numeric|min:0',
            'variations' => 'nullable|numeric',
            'duree' => 'nullable|integer|min:0',
            'objectifs' => 'nullable|string|max:255',
            'observations' => 'nullable|string',
        ]);

        Forage::create($validated);

        return redirect()->route('forages.index')
            ->with('success', 'Forage créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Forage $forage): View
    {
        $forage->load(['puits', 'operateur', 'bloc', 'rig']);
        return view('forages.show', compact('forage'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Forage $forage): View
    {
        $puits = Puits::all();
        $blocs = Bloc::orderByRaw('SUBSTRING_INDEX(nom_blocs, "-", -1) + 0 ASC')->get();
        $operateurs = Operateurs::all();
        $rigs = Rigs::all();
        
        return view('forages.edit', compact('forage', 'puits', 'blocs', 'operateurs', 'rigs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Forage $forage): RedirectResponse
    {
        $validated = $request->validate([
            'puits_id' => 'required|exists:puits,id',
            'bloc_id' => 'required|exists:blocs,id',
            'rigs_id' => 'nullable|exists:rigs,id',
            'operateurs_id' => 'nullable|exists:operateurs,id',
            'Type' => 'nullable|in:Exploration,evaluation,Production,dévéloppement,Expl_Devel,Expl_Eval',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
            'profondeur_eau' => 'nullable|numeric|min:0',
            'kb' => 'nullable|numeric|min:0',
            "WD_m" => 'nullable|numeric|min:0',
            "WD_ft" => 'nullable|numeric|min:0',
            "FTM_au_TD" => 'nullable|string|max:255',
            'td_ft' => 'nullable|numeric|min:0',
            'td_m' => 'nullable|numeric|min:0',
            'statuts' => 'nullable|string|max:255',
            'formation' => 'nullable|string|max:255',
            'horizons_fores' => 'nullable|string|max:255',
            'cout_usd' => 'nullable|numeric|min:0',
            'budget_afe' => 'nullable|numeric|min:0',
            'variations' => 'nullable|numeric',
            'duree' => 'nullable|integer|min:0',
            'objectifs' => 'nullable|string|max:255',
            'observations' => 'nullable|string',
        ]);
        

        $forage->update($validated);

        return redirect()->route('forages.index')
            ->with('success', 'Forage mis à jour avec succès.');
            
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Forage $forage): RedirectResponse
    {
        $forage->delete();

        return redirect()->route('forages.index')
            ->with('success', 'Forage supprimé avec succès.');
    }
}