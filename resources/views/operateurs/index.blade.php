<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Opérateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Direction Général des Hydraucarbures</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('blocs.index') }}">Blocs</a>
                <a class="nav-link" href="{{ route('puits.index') }}">Puits</a>
                <a class="nav-link active" href="{{ route('operateurs.index') }}">Opérateurs</a>
                <a class="nav-link" href="{{ route('rigs.index') }}">Rigs</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Liste des Opérateurs</h1>
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <a href="{{ route('operateurs.create') }}" class="btn btn-primary mb-3">Créer un nouvel opérateur</a>
        
        @if($operateurs->count() > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Nombre de forages</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($operateurs as $operateur)
                    <tr>
                        <td>{{ $operateur->nom }}</td>
                        <td>{{ $operateur->forage_count }}</td>
                        <td>
                            <a href="{{ route('operateurs.show', $operateur->id) }}" class="btn btn-info btn-sm">Voir</a>
                            <a href="{{ route('operateurs.edit', $operateur->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                            <form action="{{ route('operateurs.destroy', $operateur->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="alert alert-info">
                Aucun opérateur trouvé. <a href="{{ route('operateurs.create') }}">Créer le premier opérateur</a>.
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>