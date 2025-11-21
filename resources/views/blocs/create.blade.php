<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Bloc</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Gestion Forages</a>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Créer un nouveau Bloc</h1>
        
        <form action="{{ route('blocs.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nom_blocs" class="form-label">Nom du bloc:</label>
                <input type="text" class="form-control" id="nom_blocs" name="nom_blocs" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Créer</button>
            <a href="{{ route('blocs.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>