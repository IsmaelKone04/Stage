<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le Forage - {{ $forage->id }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Modifier le Forage sur {{ $forage->puits->nom_puits }}</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('forages.update', $forage->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <!-- Puits -->
                                <div class="col-md-3 mb-3">
                                    <label for="puits_id" class="form-label">Puits *</label>
                                    <select name="puits_id" id="puits_id" class="form-select" required>
                                        <option value="">Sélectionner un puits</option>
                                        @foreach($puits as $puit)
                                            <option value="{{ $puit->id }}" {{ $forage->puits_id == $puit->id ? 'selected' : '' }}>
                                                {{ $puit->nom_puits ?? 'Puit #' . $puit->id }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('puits_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Bloc -->
                                <div class="col-md-3 mb-3">
                                    <label for="bloc_id" class="form-label">Bloc *</label>
                                    <select name="bloc_id" id="bloc_id" class="form-select" required>
                                        <option value="">Sélectionner un bloc</option>
                                        @foreach($blocs as $bloc)
                                            <option value="{{ $bloc->id }}" {{ $forage->bloc_id == $bloc->id ? 'selected' : '' }}>
                                                {{ $bloc->nom_blocs ?? 'Bloc #' . $bloc->id }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('bloc_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Opérateur -->
                                <div class="col-md-3 mb-3">
                                    <label for="operateurs_id" class="form-label">Opérateur *</label>
                                    <select name="operateurs_id" id="operateurs_id" class="form-select">
                                        <option value="">Sélectionner un opérateur</option>
                                        @foreach($operateurs as $operateur)
                                            <option value="{{ $operateur->id }}" {{ $forage->operateurs_id == $operateur->id ? 'selected' : '' }}>
                                                {{ $operateur->nom ?? 'Opérateur #' . $operateur->id }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('operateurs_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Rig -->
                                <div class="col-md-3 mb-3">
                                    <label for="rigs_id" class="form-label">Rig *</label>
                                    <select name="rigs_id" id="rigs_id" class="form-select">
                                        <option value="">Sélectionner un rig</option>
                                        @foreach($rigs as $rig)
                                            <option value="{{ $rig->id }}" {{ $forage->rigs_id == $rig->id ? 'selected' : '' }}>
                                                {{ $rig->nom_rig }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('rigs_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Type -->
                                <div class="col-md-3 mb-3">
                                    <label for="Type" class="form-label">Type de forage</label>
                                    <select name="Type" id="Type" class="form-select">
                                        <option value="">Sélectionner un type</option>
                                        <option value="Exploration" {{ $forage->Type == 'Exploration' ? 'selected' : '' }}>Exploration</option>
                                        <option value="evaluation" {{ $forage->Type == 'evaluation' ? 'selected' : '' }}>Évaluation</option>
                                        <option value="Production" {{ $forage->Type == 'Production' ? 'selected' : '' }}>Production</option>
                                        <option value="dévéloppement" {{ $forage->Type == 'dévéloppement' ? 'selected' : '' }}>dévéloppement</option>
                                        <option value="Expl_Devel" {{ $forage->Type == 'Expl_Devel' ? 'selected' : '' }}>Expl/Dével</option>
                                        <option value="Expl_Eval" {{ $forage->Type == 'Expl_Eval' ? 'selected' : '' }}>Expl/Eval</option>
                                    </select>
                                    @error('Type')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Durée calculée (affichage seulement) -->
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Durée calculée</label>
                                    <div class="form-control bg-light">
                                        {{ $forage->duree_calculee ?? 'N/A' }}
                                    </div>
                                    <small class="text-muted">Calculée automatiquement à partir des dates</small>
                                </div>


                                <!-- Dates -->
                                <div class="col-md-3 mb-3">
                                    <label for="date_debut" class="form-label">Date de début *</label>
                                    <input type="date" name="date_debut" id="date_debut" 
                                           class="form-control" value="{{ old('date_debut', $forage->date_debut) }}" required>
                                    @error('date_debut')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="date_fin" class="form-label">Date de fin</label>
                                    <input type="date" name="date_fin" id="date_fin" 
                                           class="form-control" value="{{ old('date_fin', $forage->date_fin) }}">
                                    @error('date_fin')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Données techniques -->
                                <div class="col-md-3 mb-3">
                                    <label for="profondeur_eau" class="form-label">Profondeur d'eau (m)</label>
                                    <input type="number" step="0.01" name="profondeur_eau" id="profondeur_eau" 
                                           class="form-control" value="{{ old('profondeur_eau', $forage->profondeur_eau) }}">
                                    @error('profondeur_eau')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="kb" class="form-label">KB/RT</label>
                                    <input type="float" step="0.01" name="kb" id="kb" 
                                           class="form-control" value="{{ old('kb', $forage->kb) }}">
                                    @error('kb')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="WD_m" class="form-label">WD en mètres</label>
                                    <input type="float" step="0.01" name="WD_m" id="WD_m" 
                                           class="form-control" value="{{ old('WD_m', $forage->WD_m) }}"
                                           placeholder="wd_m egal à wd_ft/3.28">
                                    @error('WD en mètres')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="WD_ft" class="form-label">WD en ft</label>
                                    <input type="float" step="0.01" name="WD_ft" id="WD_ft" 
                                           class="form-control" value="{{ old('WD_ft', $forage->WD_ft) }}"
                                           placeholder="wd_ft egal à wd_m*3.28">
                                    @error('WD_ft')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="td_ft" class="form-label">td_ft</label>
                                    <input type="td_ft" step="0.01" name="td_ft" id="td_ft" 
                                           class="form-control" value="{{ old('td_ft', $forage->td_ft) }}">
                                    @error('td_ft')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="td_m" class="form-label">td_m</label>
                                    <input type="td_m" step="0.01" name="td_m" id="td_m" 
                                           class="form-control" value="{{ old('td_m', $forage->td_m) }}">
                                    @error('td_m')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="FTM_au_TD" class="form-label">FTM_au_TD</label>
                                    <input type="text" step="0.01" name="FTM_au_TD" id="FTM_au_TD" 
                                           class="form-control" value="{{ old('FTM_au_TD', $forage->FTM_au_TD) }}">
                                    @error('FTM_au_TD')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="statuts" class="form-label">Statut</label>
                                    <input type="text" name="statuts" id="statuts" 
                                           class="form-control" value="{{ old('statuts', $forage->statuts) }}"
                                           placeholder="sec, gaz, huile, etc.">
                                    @error('statuts')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Coûts -->
                                <div class="col-md-3 mb-3">
                                    <label for="cout_usd" class="form-label">Coût (USD)</label>
                                    <input type="number" step="0.01" name="cout_usd" id="cout_usd" 
                                           class="form-control" value="{{ old('cout_usd', $forage->cout_usd) }}">
                                    @error('cout_usd')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="budget_afe" class="form-label">Budget AFE</label>
                                    <input type="number" step="0.01" name="budget_afe" id="budget_afe" 
                                           class="form-control" value="{{ old('budget_afe', $forage->budget_afe) }}">
                                    @error('budget_afe')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- variartion calculée (affichage seulement) -->
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Variation </label>
                                    <div class="form-control bg-light">
                                        {{ number_format($forage->Variation,2)}}
                                    </div>
                                    <small class="text-muted">Calculée automatiquement à partir du budget et coût</small>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="duree" class="form-label">Durée prévue (jours)</label>
                                    <input type="number" name="duree" id="duree" 
                                           class="form-control" value="{{ old('duree', $forage->duree) }}"
                                           placeholder="Durée estimée en jours">
                                    @error('duree')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Informations supplémentaires -->
                                <div class="col-md-3 mb-3">
                                    <label for="formation" class="form-label">Formation</label>
                                    <input type="text" name="formation" id="formation" 
                                           class="form-control" value="{{ old('formation', $forage->formation) }}">
                                    @error('formation')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="objectifs" class="form-label">Objectifs</label>
                                    <input type="text" name="objectifs" id="objectifs" 
                                           class="form-control" value="{{ old('objectifs', $forage->objectifs) }}">
                                    @error('objectifs')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Observations -->
                                <div class="col-md-12 mb-3">
                                    <label for="observations" class="form-label">Observations</label>
                                    <textarea name="observations" id="observations" 
                                              class="form-control" rows="3">{{ old('observations', $forage->observations) }}</textarea>
                                    @error('observations')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">Mettre à jour</button>
                                <a href="{{ route('forages.index') }}" class="btn btn-secondary">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>