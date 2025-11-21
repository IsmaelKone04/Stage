<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du Puits</title>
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
        <h1>Détails du Puits: {{ $puits->nom_puits }}</h1>
        
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Informations générales</h5>
                <p><strong>Nom:</strong> {{ $puits->nom_puits }}</p>
                <p><strong>Bloc:</strong> {{ $puits->bloc->nom_blocs ?? 'N/A' }}</p>
                <p><strong>Localisation:</strong> {{ $puits->localisation ?? 'Non défini' }}</p>
                <p><strong>Status:</strong> {{ $puits->Status ?? 'Non défini' }}</p>
                
                <h5 class="card-title mt-4">Coordonnées de la tête</h5>
                <p><strong>Latitude:</strong> {{ $puits->latitude_tete ?? 'Non défini' }}</p>
                <p><strong>Longitude:</strong> {{ $puits->longitude_tete ?? 'Non défini' }}</p>
                <p><strong>Coord X:</strong> {{ $puits->coord_x_tete ?? 'Non défini' }}</p>
                <p><strong>Coord Y:</strong> {{ $puits->coord_y_tete ?? 'Non défini' }}</p>
                
                <h5 class="card-title mt-4">Coordonnées du fond</h5>
                <p><strong>Latitude:</strong> {{ $puits->latitude_fond ?? 'Non défini' }}</p>
                <p><strong>Longitude:</strong> {{ $puits->longitude_fond ?? 'Non défini' }}</p>
                <p><strong>Coord X:</strong> {{ $puits->coord_x_fond ?? 'Non défini' }}</p>
                <p><strong>Coord Y:</strong> {{ $puits->coord_y_fond ?? 'Non défini' }}</p>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="{{ route('puits.edit', $puits) }}" class="btn btn-warning">Modifier</a>
            <a href="{{ route('puits.index') }}" class="btn btn-secondary">Retour à la liste</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>