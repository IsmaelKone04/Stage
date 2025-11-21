<?php

namespace App\Http\Controllers;

use App\Models\Rigs;
use App\Models\Forage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class CopyRigController extends Controller
{
    /**
     * Affiche la liste de tous les rigs
     */
    public function index(): View
    {
        $rigs = Rigs::withCount('forage')->get();
        return view('rigs.index', compact('rigs'));
    }

    /**
     * Affiche le formulaire de création d'un nouveau rig
     */
    public function create(): View
    {
        return view('rigs.create');
    }

    /**
     * Enregistre un nouveau rig dans la base de données
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nom_rig' => 'required|string|max:255|unique:rigs,nom_rig',
            'type_rig' => 'required|string|max:255'
        ]);

        Rigs::create([
            'nom_rig' => $request->nom_rig,
            'type_rig' => $request->type_rig
        ]);

        return redirect()->route('rigs.index')
            ->with('success', 'Rig créé avec succès.');
    }

    /**
     * Affiche les détails d'un rig spécifique avec ses forages associés
     */
    public function show(Rigs $rig): View
    {
        $rig->load('forage');
        return view('rigs.show', compact('rig'));
    }

    /**
     * Affiche le formulaire d'édition d'un rig
     */
    public function edit(Rigs $rig): View
    {
        return view('rigs.edit', compact('rig'));
    }

    /**
     * Met à jour un rig dans la base de données
     */
    public function update(Request $request, Rigs $rig): RedirectResponse
    {
        $request->validate([
            'nom_rig' => 'required|string|max:255|unique:rigs,nom_rig,' . $rig->id,
            'type_rig' => 'required|string|max:255'
        ]);

        $rig->update([
            'nom_rig' => $request->nom_rig,
            'type_rig' => $request->type_rig
        ]);

        return redirect()->route('rigs.index')
            ->with('success', 'Rig mis à jour avec succès.');
    }

    /**
     * Supprime un rig de la base de données
     */
    public function destroy(Rigs $rig): RedirectResponse
    {
        if ($rig->forage()->count() > 0) {
            return redirect()->route('rigs.index')
                ->with('error', 'Impossible de supprimer le rig car il contient des forages.');
        }
        
        $rig->delete();
        
        return redirect()->route('rigs.index')
            ->with('success', 'Rig supprimé avec succès.');
    }

    /**
     * API: Récupère les forages d'un rig spécifique
     */
    public function getForages(int $id): JsonResponse
    {
        $rig = Rigs::with('forage')->findOrFail($id);
        return response()->json($rig->forage);
    }

    /**
     * Filtre les rigs par type
     */
    public function filterByType(Request $request): View
    {
        $request->validate([
            'type_rig' => 'required|string|max:255'
        ]);

        $rigs = Rigs::where('type_rig', $request->type_rig)
                    ->withCount('forage')
                    ->get();
        
        return view('rigs.index', compact('rigs'))
            ->with('selectedType', $request->type_rig);
    }
}