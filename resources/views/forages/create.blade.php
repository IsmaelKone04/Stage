<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Forage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Gestion Forages</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('blocs.index') }}">Blocs</a>
                <a class="nav-link" href="{{ route('puits.index') }}">Puits</a>
                <a class="nav-link" href="{{ route('operateurs.index') }}">Opérateurs</a>
                <a class="nav-link" href="{{ route('rigs.index') }}">Rigs</a>
                <a class="nav-link active" href="{{ route('forages.index') }}">Forages</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="card-header">
            <h4>Créer un nouveau Forage</h4>
        </div>
        
        <div class="card-body" style="background-color: gold">
            <form action="{{ route('forages.store') }}" method="POST">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <h5>Veuillez corriger les erreurs suivantes :</h5>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            
                            @endforeach
                        </ul>
                    </div>
                
                @endif
                @csrf
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="puits_id" class="form-label">Puits:</label>
                        <select class="form-control" id="puits_id" name="puits_id" required>
                            <option value="">Sélectionner un puits</option>
                            @foreach($puits as $puit)
                                <option value="{{ $puit->id }}">{{ $puit->nom_puits }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="rigs_id" class="form-label">Rig:</label>
                        <select class="form-control" id="rigs_id" name="rigs_id">
                            <option value="">Sélectionner un rig</option>
                            @foreach($rigs as $rig)
                                <option value="{{ $rig->id }}">{{ $rig->nom_rig }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="bloc_id" class="form-label">Bloc:</label>
                        <select class="form-control" id="bloc_id" name="bloc_id" required>
                            <option value="">Sélectionner un bloc</option>
                            @foreach($blocs as $bloc)
                                <option value="{{ $bloc->id }}">{{ $bloc->nom_blocs }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="operateurs_id" class="form-label">Opérateur:</label>
                        <select class="form-control" id="operateur_id" name="operateurs_id">
                            <option value="">Sélectionner un opérateur</option>
                            @foreach($operateurs as $operateur)
                                <option value="{{ $operateur->id }}">{{ $operateur->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="Type" class="form-label">Type de forage:</label>
                        <select class="form-control" id="Type" name="Type" required>
                            <option value="">Sélectionner un type</option>
                            <option value="Exploration">Exploration</option>
                            <option value="Evaluation">Evaluation</option>
                            <option value="Production">Production</option>
                            <option value="dévéloppement">dévéloppement</option>
                            <option value="Expl_Devel">Expl/Devel</option>
                            <option value="Expl_Eval">Expl/Eval</option>
                        </select>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="date_debut" class="form-label">Date de début:</label>
                        <input type="date" class="form-control" id="date_debut" name="date_debut" required>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="date_fin" class="form-label">Date de fin:</label>
                        <input type="date" class="form-control" id="date_fin" name="date_fin">
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="profondeur_eau" class="form-label">Profondeur d'eau (m):</label>
                        <input type="float" step="0.01" class="form-control" id="profondeur_eau" name="profondeur_eau">
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <label for="kb" class="form-label">KB/RT</label>
                        <input type="float" step="0.01" class="form-control" name="kb" id="kb">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="WD_m" class="form-label">WD en mètres</label>
                        <input type="float" step="0.01" class="form-control" name="WD_m" id="WD_m" placeholder="wd_m egal à wd_ft/3.28">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="WD_ft" class="form-label">WD en ft</label>
                        <input type="float" step="0.01" class="form-control" name="WD_ft" id="WD_ft" placeholder="wd_ft egal à wd_m*3.28">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="td_ft" class="form-label">td_ft</label>
                        <input type="td_ft" step="0.01" class="form-control" name="td_ft" id="td_ft">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="td_m" class="form-label">td_m</label>
                        <input type="td_m" step="0.01" class="form-control" name="td_m" id="td_m" >
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="FTM_au_TD" class="form-label">FTM_au_TD</label>
                        <input type="text" step="0.01" class="form-control" name="FTM_au_TD" id="FTM_au_TD">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="statuts" class="form-label">Statut</label>
                        <input type="text" class="form-control" name="statuts" id="statuts" placeholder="sec, gaz, huile, etc.">
                    </div>

                    <!-- Coûts -->
                    <div class="col-md-3 mb-3">
                        <label for="cout_usd" class="form-label">Coût (USD)</label>
                        <input type="number" step="0.01" class="form-control" name="cout_usd" id="cout_usd">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="budget_afe" class="form-label">Budget AFE</label>
                        <input type="number" step="0.01" class="form-control" name="budget_afe" id="budget_afe">
                    </div>

                    <div class="col-md-3 mb-3">
                        <label for="duree" class="form-label">Durée prévue (jours)</label>
                        <input type="number" class="form-control" step="0.01" name="duree" id="duree">
                    </div>

                    <!-- Informations supplémentaires -->
                    <div class="col-md-3 mb-3">
                        <label for="formation" class="form-label">Formation</label>
                        <input type="text" class="form-control" name="formation" id="formation">
                    </div>

                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="objectifs" class="form-label">Objectifs</label>
                            <input type="text" class="form-control" name="objectifs" id="objectifs">
                        </div>                  
                    </div>

                    <!-- Observations -->
                    <div class="col-md-12 mb-3">
                        <label for="observations" class="form-label">Observations</label>
                        <textarea class="form-control" name="observations" id="observations"></textarea>
                    </div>
                </div>
                
                <div class="mt3"></div>
                    <button type="submit" class="btn btn-primary">Créer</button>
                    <a href="{{ route('forages.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new TomSelect("#puits_id", {
                create: false, // Empêche la création de nouvelles options
                sortField: {
                    field: "text",
                    direction: "asc"
                },
                placeholder: 'Sélectionner ou chercher un puits...',
                // Utilisez le thème Bootstrap 5 (si vous avez inclus le CSS ci-dessus)
                plugins: ['dropdown_input']
            });
            // 2. Initialisation pour les Blocs (ID: #bloc_id)
            // Note : J'ai gardé les options minimales pour une recherche simple
            new TomSelect("#bloc_id", {
                create: false,
                placeholder: 'Sélectionner ou chercher un bloc...',
                plugins: ['dropdown_input']
            });

            // 3. Initialisation pour les Opérateurs (ID: #operateur_id, d'après votre HTML)
            new TomSelect("#operateur_id", {
                create: false,
                placeholder: 'Sélectionner ou chercher un opérateur...',
                plugins: ['dropdown_input']
            });

            // 4. Initialisation pour les Rig
            new TomSelect("#rigs_id", {
                create: false,
                placeholder: 'Sélectionner ou chercher un Rig...',
                plugins: ['dropdown_input']
            });

            // Si vous voulez le faire aussi pour le Rig:
            // new TomSelect("#rigs_id", {
            //     create: false,
            //     placeholder: 'Sélectionner ou chercher un rig...',
            //     plugins: ['dropdown_input']
            // });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>