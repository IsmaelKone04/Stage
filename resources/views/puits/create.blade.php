<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Puits</title>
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
        <h1>Créer un nouveau Puits</h1>
        
        <form action="{{ route('puits.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nom_puits" class="form-label">Nom du puits:</label>
                <input type="text" class="form-control" id="nom_puits" name="nom_puits" required>
            </div>
            
            <div class="mb-3">
                <label for="bloc_id" class="form-label">Bloc:</label>
                <select class="form-control" id="bloc_id" name="bloc_id" required>
                    <option value="">Sélectionner un bloc</option>
                    @foreach($blocs as $bloc)
                        <option value="{{ $bloc->id }}">{{ $bloc->nom_blocs }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="localisation" class="form-label">Localisation:</label>
                <select class="form-control" id="localisation" name="localisation">
                    <option value="">Sélectionner une localisation</option>
                    <option value="Onshore">Onshore</option>
                    <option value="Offshore">Offshore</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label for="Status" class="form-label">Status:</label>
                <input type="text" class="form-control" id="Status" name="Status">
            </div>
            
            <button type="submit" class="btn btn-primary">Créer</button>
            <a href="{{ route('puits.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>