<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le Puits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Gestion Forages</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('blocs.index') }}">Blocs</a>
                <a class="nav-link active" href="{{ route('puits.index') }}">Puits</a>
                <a class="nav-link" href="{{ route('operateurs.index') }}">Opérateurs</a>
                <a class="nav-link" href="{{ route('rigs.index') }}">Rigs</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Modifier le Puits: {{ $puits->nom_puits }}</h1>
        
        <form action="{{ route('puits.update', $puits->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="nom_puits" class="form-label">Nom du puits:</label>
                <input type="text" class="form-control" id="nom_puits" name="nom_puits" value="{{ $puits->nom_puits }}" required>
            </div>
            
            <div class="mb-3">
                <label for="bloc_id" class="form-label">Bloc:</label>
                <select class="form-control" id="bloc_id" name="bloc_id" required>
                    <option value="">Sélectionner un bloc</option>
                    @foreach($blocs as $bloc)
                        <option value="{{ $bloc->id }}" {{ $puits->bloc_id == $bloc->id ? 'selected' : '' }}>
                            {{ $bloc->nom_blocs }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="localisation" class="form-label">Localisation:</label>
                <select class="form-control" id="localisation" name="localisation">
                    <option value="">Sélectionner une localisation</option>
                    <option value="Onshore" {{ $puits->localisation == 'Onshore' ? 'selected' : '' }}>Onshore</option>
                    <option value="Offshore" {{ $puits->localisation == 'Offshore' ? 'selected' : '' }}>Offshore</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="Status" class="form-label">Status:</label>
                <input type="text" class="form-control" id="Status" name="Status" value="{{ $puits->Status }}">
            </div>
            
            <h4 class="mt-4">Coordonnées de la tête</h4>
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="latitude_tete" class="form-label">Latitude:</label>
                        <input type="text" step="any" class="form-control" id="latitude_tete" name="latitude_tete" value="{{ $puits->latitude_tete }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="longitude_tete" class="form-label">Longitude:</label>
                        <input type="text" step="any" class="form-control" id="longitude_tete" name="longitude_tete" value="{{ $puits->longitude_tete }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="coord_x_tete" class="form-label">Coord X:</label>
                        <input type="text" step="any" class="form-control" id="coord_x_tete" name="coord_x_tete" value="{{ $puits->coord_x_tete }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="coord_y_tete" class="form-label">Coord Y:</label>
                        <input type="text" step="any" class="form-control" id="coord_y_tete" name="coord_y_tete" value="{{ $puits->coord_y_tete }}">
                    </div>
                </div>
            </div>
            
            <h4 class="mt-4">Coordonnées du fond</h4>
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="latitude_fond" class="form-label">Latitude:</label>
                        <input type="text" step="any" class="form-control" id="latitude_fond" name="latitude_fond" value="{{ $puits->latitude_fond }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="longitude_fond" class="form-label">Longitude:</label>
                        <input type="text" step="any" class="form-control" id="longitude_fond" name="longitude_fond" value="{{ $puits->longitude_fond }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="coord_x_fond" class="form-label">Coord X:</label>
                        <input type="text" step="any" class="form-control" id="coord_x_fond" name="coord_x_fond" value="{{ $puits->coord_x_fond }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label for="coord_y_fond" class="form-label">Coord Y:</label>
                        <input type="text" step="any" class="form-control" id="coord_y_fond" name="coord_y_fond" value="{{ $puits->coord_y_fond }}">
                    </div>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('puits.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>