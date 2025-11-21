<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Forages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8fafc;
        }
        .card-filtres {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        .table th {
            background-color: #f1f5f9;
        }
        .table-hover tbody tr:hover {
            background-color: #f9fafb;
        }
        .navbar-brand {
            font-weight: 600;
        }
        .page-header {
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .page-header h1 {
            font-size: 1.8rem;
            font-weight: 600;
            color: #1e293b;
        }
    </style>
</head>
<body>
    <!-- Barre de navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="/">Direction Générale des Hydrocarbures</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="{{ route('blocs.index') }}">Blocs</a>
                <a class="nav-link" href="{{ route('puits.index') }}">Puits</a>
                <a class="nav-link" href="{{ route('operateurs.index') }}">Opérateurs</a>
                <a class="nav-link" href="{{ route('rigs.index') }}">Rigs</a>
                <a class="nav-link active" href="{{ route('forages.index') }}">Forages</a>
            </div>
        </div>
    </nav>

    <div class="container my-4">

        <div class="page-header">
            <h1><i class="bi bi-droplet"></i> Liste des Forages</h1>
            <a href="{{ route('forages.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nouveau forage
            </a>
        </div>

        <!-- 🔍 Zone de recherche et filtres -->
        <div class="card card-filtres mb-4 p-3">
            <form method="GET" action="{{ route('forages.index') }}" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="search" class="form-control" placeholder="🔎 Rechercher un forage..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="bloc_id" class="form-select">
                        <option value="">🧱 Tous les blocs</option>
                        @foreach($blocs as $bloc)
                            <option value="{{ $bloc->id }}" {{ request('bloc_id') == $bloc->id ? 'selected' : '' }}>
                                {{ $bloc->nom_blocs }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="type" class="form-select">
                        <option value="">🌍 Tous les types</option>
                        @foreach($types as $t)
                            <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>
                                {{ ucfirst($t) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-center">
                    <select name="sort" class="form-select me-2">
                        <option value="date_debut" {{ request('sort') == 'date_debut' ? 'selected' : '' }}>Date début</option>
                        <option value="date_fin" {{ request('sort') == 'date_fin' ? 'selected' : '' }}>Date fin</option>
                        <option value="duree" {{ request('sort') == 'duree' ? 'selected' : '' }}>Durée</option>
                        <option value="cout_usd" {{ request('sort') == 'cout_usd' ? 'selected' : '' }}>Coût</option>
                    </select>

                    <select name="order" class="form-select me-2">
                        <option value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>↑ Croissant</option>
                        <option value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>↓ Décroissant</option>
                    </select>

                    <button type="submit" class="btn btn-success me-2">
                        <i class="bi bi-filter"></i> Filtrer
                    </button>

                    <a href="{{ route('forages.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise"></i> Réinitialiser
                    </a>
                </div>
            </form>
        </div>

        <!-- 🔽 Messages flash -->
        @if(session('success'))
            <div class="alert alert-success"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> {{ session('error') }}</div>
        @endif

        <!-- 🧾 Tableau des forages -->
        @if($forages->count() > 0)
            <div class="table-responsive shadow-sm rounded">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Puits</th>
                            <th>Opérateur</th>
                            <th>Rig</th>
                            <th>Statut</th>
                            <th>Date début</th>
                            <th>Date fin</th>
                            <th>Durée</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($forages as $forage)
                        <tr>
                            <td>{{ $forage->puits->nom_puits ?? 'N/A' }}</td>
                            <td>{{ $forage->operateur->nom ?? 'N/A' }}</td>
                            <td>{{ $forage->rig->nom_rig ?? 'N/A' }}</td>
                            <td><span class="badge bg-info text-dark">{{ $forage->statuts ?? 'N/A' }}</span></td>
                            <td>{{ $forage->date_debut }}</td>
                            <td>{{ $forage->date_fin ?? 'En cours' }}</td>
                            <td>{{ $forage->duree_calculee }}</td>
                            <td class="text-center">
                                <a href="{{ route('forages.show', $forage->id) }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('forages.edit', $forage->id) }}" class="btn btn-sm btn-outline-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('forages.destroy', $forage->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Êtes-vous sûr ?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $forages->appends(request()->query())->links() }}
            </div>
        @else
            <div class="alert alert-info mt-3">
                <i class="bi bi-info-circle"></i> Aucun forage trouvé.
                <a href="{{ route('forages.create') }}">Créer le premier forage</a>.
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
