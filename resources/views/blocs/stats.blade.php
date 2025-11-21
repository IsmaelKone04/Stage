<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques des Blocs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>Statistiques des Blocs</h2>
            </div>
            <div class="card-body">
                @if(isset($stats))
                    <ul class="list-group">
                        <li class="list-group-item"><strong>Nombre total de blocs :</strong> {{ $stats['total_blocs'] }}</li>
                        <li class="list-group-item"><strong>Nombre total de puits :</strong> {{ $stats['total_puits'] }}</li>
                        <li class="list-group-item"><strong>Bloc avec le plus de puits :</strong> {{ $stats['most_puits_bloc']->nom_blocs ?? 'N/A' }} ({{ $stats['most_puits_bloc']->puits_count ?? 0 }} puits)</li>
                    </ul>
                @else
                    <p class="text-muted">Aucune donnée statistique n'est disponible.</p>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('blocs.index') }}" class="btn btn-secondary">Retour à la liste des blocs</a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>