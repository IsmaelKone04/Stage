<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Rig</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Gestion Forages</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('blocs.index') }}">Blocs</a>
                <a class="nav-link" href="{{ route('puits.index') }}">Puits</a>
                <a class="nav-link" href="{{ route('operateurs.index') }}">Opérateurs</a>
                <a class="nav-link active" href="{{ route('rigs.index') }}">Rigs</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Créer un nouveau Rig</h1>
        
        <form action="{{ route('rigs.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nom_rig" class="form-label">Nom du rig:</label>
                <input type="text" class="form-control" id="nom_rig" name="nom_rig" required>
            </div>
            
            <div class="mb-3">
                <label for="type_rig" class="form-label">Type de rig:</label>
                <input type="text" class="form-control" id="type_rig" name="type_rig" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Créer</button>
            <a href="{{ route('rigs.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>