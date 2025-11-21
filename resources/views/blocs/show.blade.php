<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du Bloc</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>Détails du Bloc : {{ $bloc->nom_blocs }}</h2>
            </div>
            <div class="card-body">
                <p><strong>Nom du Bloc :</strong> {{ $bloc->nom_blocs }}</p>
                <p><strong>Nombre de Puits :</strong> {{ $bloc->puits->count() }}</p>
                
                <h5 class="mt-4">Puits associés</h5>
                @if($bloc->puits->count() > 0)
                    <ul class="list-group">
                        @foreach($bloc->puits as $puit)
                            <li class="list-group-item">{{ $puit->nom_puits }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">Aucun puits associé à ce bloc.</p>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('blocs.index') }}" class="btn btn-secondary">Retour à la liste des blocs</a>
                <a href="{{ route('blocs.edit', $bloc) }}" class="btn btn-warning">Modifier le bloc</a>
                <a href="{{ route('blocs.add-puits-form', $bloc) }}" class="btn btn-info">Ajouter des puits</a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>