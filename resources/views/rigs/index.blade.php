<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Rigs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Direction Général des Hydraucarbures</a>
            <div class="navbar-nav">
                <a class="nav-link" href="{{ route('blocs.index') }}">Blocs</a>
                <a class="nav-link" href="{{ route('puits.index') }}">Puits</a>
                <a class="nav-link" href="{{ route('operateurs.index') }}">Opérateurs</a>
                <a class="nav-link active" href="{{ route('rigs.index') }}">Rigs</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Liste des Rigs</h1>
        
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

        <a href="{{ route('rigs.create') }}" class="btn btn-primary mb-3">Créer un nouveau rig</a>
        
        @if($rigs->count() > 0)
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Type</th>
                        <th>Nombre de forages</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rigs as $rig)
                    <tr>
                        <td>{{ $rig->nom_rig }}</td>
                        <td>{{ $rig->type_rig }}</td>
                        <td>{{ $rig->forage_count }}</td>
                        <td>
                            <a href="{{ route('rigs.show', $rig->id) }}" class="btn btn-info btn-sm">Voir</a>
                            <a href="{{ route('rigs.edit', $rig->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                            <form action="{{ route('rigs.destroy', $rig->id) }}" method="POST" style="display:inline;">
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
                Aucun rig trouvé. <a href="{{ route('rigs.create') }}">Créer le premier rig</a>.
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>