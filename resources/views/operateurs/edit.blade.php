<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'Opérateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Gestion Forages</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('blocs.index') }}">Blocs</a>
                <a class="nav-link" href="{{ route('puits.index') }}">Puits</a>
                <a class="nav-link active" href="{{ route('operateurs.index') }}">Opérateurs</a>
                <a class="nav-link" href="{{ route('rigs.index') }}">Rigs</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Modifier l'Opérateur: {{ $operateur->nom }}</h1>
        
        <form action="{{ route('operateurs.update', $operateur->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="nom" class="form-label">Nom de l'opérateur:</label>
                <input type="text" class="form-control" id="nom" name="nom" value="{{ $operateur->nom }}" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('operateurs.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>