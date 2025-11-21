<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'Opérateur</title>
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
        <h1>Détails de l'Opérateur: {{ $operateur->nom }}</h1>
        
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Informations générales</h5>
                <p><strong>Nom:</strong> {{ $operateur->nom }}</p>
                <p><strong>Nombre de forages:</strong> {{ $operateur->forage_count }}</p>
                
                @if($operateur->forage->count() > 0)
                    <h5 class="card-title mt-4">Forages associés</h5>
                    <ul>
                        @foreach($operateur->forage as $forage)
                            <li>{{ $forage->nom }} ({{ $forage->date_debut }})</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
        
        <div class="mt-3">
            <a href="{{ route('operateurs.edit', $operateur->id) }}" class="btn btn-warning">Modifier</a>
            <a href="{{ route('operateurs.index') }}" class="btn btn-secondary">Retour à la liste</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>