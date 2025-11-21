<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Liste des Forages</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #f8f9fa;
    color: #212529;
    transition: background-color 0.3s, color 0.3s;
}

/* NAVBAR */
.navbar {
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
    transition: background-color 0.3s;
}

/* FILTRE */
.filter-card {
    background: #ffffff;
    padding: 1rem 1.5rem;
    border-radius: 0.75rem;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    margin-bottom: 1.5rem;
    transition: background-color 0.3s, transform 0.2s;
}
.filter-card:hover {
    transform: translateY(-2px);
}

/* TABLE */
.table-responsive {
    border-radius: 0.75rem;
    overflow: hidden;
    box-shadow: 0 4px 25px rgba(0,0,0,0.05);
    transition: box-shadow 0.3s;
}
table {
    border-radius: 0.75rem;
    overflow: hidden;
    min-width: 800px;
}
th {
    background-color: #212529;
    color: #ffffff;
    text-align: center;
}
td {
    vertical-align: middle;
    text-align: center;
    transition: background-color 0.2s;
}
tr:hover td {
    background-color: #e3f2fd;
    transition: background-color 0.3s;
}

/* HEADER & TITRES */
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
}

/* BOUTONS */
.btn {
    border-radius: 12px;
    padding: 6px 14px;
    font-weight: 500;
    transition: transform 0.2s, box-shadow 0.2s;
}
.btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}

/* DARK MODE */
body.dark-mode {
    background-color: #121212;
    color: #f8f9fa;
}
body.dark-mode .navbar {
    background-color: #1f1f1f !important;
}
body.dark-mode .filter-card {
    background-color: #1e1e1e;
    box-shadow: 0 4px 20px rgba(255,255,255,0.05);
}
body.dark-mode table {
    background-color: #1e1e1e;
    color: #f8f9fa;
}
body.dark-mode th {
    background-color: #333;
    color: white;
}
body.dark-mode td {
    background-color: #2a2a2a;
    color: #e0e0e0;
}
body.dark-mode tr:hover td {
    background-color: #0d6efd33;
}

/* ICONES */
i.bi {
    vertical-align: middle;
    margin-right: 0.25rem;
}

/* ALERTES */
.alert {
    border-radius: 12px;
    font-size: 0.95rem;
    padding: 0.75rem 1.25rem;
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
<div class="container">
<a class="navbar-brand fw-bold" href="/">Direction Générale des Hydrocarbures</a>
<div class="navbar-nav ms-auto">
    <a class="nav-link" href="{{ route('blocs.index') }}">Blocs</a>
    <a class="nav-link" href="{{ route('puits.index') }}">Puits</a>
    <a class="nav-link" href="{{ route('operateurs.index') }}">Opérateurs</a>
    <a class="nav-link" href="{{ route('rigs.index') }}">Rigs</a>
    <a class="nav-link active" href="{{ route('forages.index') }}">Forages</a>
    <button id="toggleTheme" class="btn btn-outline-light ms-3"><i class="bi bi-moon-stars"></i></button>
</div>
</div>
</nav>

<div class="container">

<!-- Zone filtre -->
<div class="filter-card">
<form method="GET" action="{{ route('forages.index') }}" class="row g-3 align-items-end">
<div class="col-md-3">
    <label class="form-label fw-semibold">Recherche</label>
    <input type="text" name="search" class="form-control" placeholder="🔎 Nom du puits, opérateur..." value="{{ request('search') }}">
</div>
<div class="col-md-3">
    <label class="form-label fw-semibold">Bloc</label>
    <select name="bloc_id" class="form-select">
        <option value="">🧱 Tous les blocs</option>
        @foreach($blocs as $bloc)
        <option value="{{ $bloc->id }}" {{ request('bloc_id') == $bloc->id ? 'selected' : '' }}>{{ $bloc->nom_blocs }}</option>
        @endforeach
    </select>
</div>
<div class="col-md-3">
    <label class="form-label fw-semibold">Type de forage</label>
    <select name="type" class="form-select">
        <option value="">🌍 Tous les types</option>
        @foreach($types as $t)
        <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
        @endforeach
    </select>
</div>
<div class="col-md-3">
    <label class="form-label fw-semibold">Trier par</label>
    <div class="d-flex gap-2">
        <select name="sort" class="form-select">
            <option value="date_debut" {{ request('sort') == 'date_debut' ? 'selected' : '' }}>Date début</option>
            <option value="date_fin" {{ request('sort') == 'date_fin' ? 'selected' : '' }}>Date fin</option>
            <option value="duree" {{ request('sort') == 'duree' ? 'selected' : '' }}>Durée</option>
            <option value="cout_usd" {{ request('sort') == 'cout_usd' ? 'selected' : '' }}>Coût</option>
            <option value="bloc_id" {{ request('sort') == 'bloc_id' ? 'selected' : '' }}>Bloc</option>
        </select>
        <select name="order" class="form-select">
            <option value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>Croissant</option>
            <option value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>Décroissant</option>
        </select>
    </div>
</div>
<div class="col-12 d-flex justify-content-end gap-2">
    <button type="submit" class="btn btn-success me-2"><i class="bi bi-filter"></i> Filtrer</button>
    <a href="{{ route('forages.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-clockwise"></i> Réinitialiser</a>
</div>
</form>
</div>

<!-- En-tête -->
<div class="page-header mb-3">
<h2 class="fw-bold">Liste des Forages</h2>
<a href="{{ route('forages.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nouveau forage</a>
</div>

<!-- Messages flash -->
@if(session('success'))
<div class="alert alert-success"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> {{ session('error') }}</div>
@endif

<!-- Tableau -->
@if($forages->count() > 0)
<div class="table-responsive shadow-sm rounded">
<table class="table table-hover align-middle">
<thead>
<tr>
<th>Puits</th>
<th>Opérateur</th>
<th>Rig</th>
<th>Statuts</th>
<th>Date début</th>
<th>Date fin</th>
<th>Durée</th>
<th>Actions</th>
<th>Bloc</th>
</tr>
</thead>
<tbody>
@foreach($forages as $forage)
<tr>
<td>{{ $forage->puits->nom_puits ?? 'N/A' }}</td>
<td>{{ $forage->operateur->nom ?? 'N/A' }}</td>
<td>{{ $forage->rig->nom_rig ?? 'N/A' }}</td>
<td>{{ $forage->statuts ?? 'N/A' }}</td>
<td>{{ $forage->date_debut }}</td>
<td>{{ $forage->date_fin ?? 'En cours' }}</td>
<td>{{ $forage->duree_calculee }}</td>
<td class="d-flex flex-wrap gap-1 justify-content-center">
    <a href="{{ route('forages.show', $forage->id) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i> Voir</a>
    <a href="{{ route('forages.edit', $forage->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Modifier</a>
    <form action="{{ route('forages.destroy', $forage->id) }}" method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce forage ?')"><i class="bi bi-trash"></i> Supprimer</button>
    </form>
</td>
<td>{{ $forage->bloc->nom_blocs }}</td>
</tr>
@endforeach
</tbody>
</table>
</div>

<!-- Pagination -->
<div class="mt-3">
{{ $forages->appends(request()->query())->links() }}
</div>
@else
<div class="alert alert-info mt-4">
Aucun forage trouvé. <a href="{{ route('forages.create') }}">Créer le premier forage</a>.
</div>
@endif

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Dark mode toggle
const toggleBtn = document.getElementById('toggleTheme');
toggleBtn.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    toggleBtn.innerHTML = document.body.classList.contains('dark-mode')
        ? '<i class="bi bi-sun-fill"></i>'
        : '<i class="bi bi-moon-stars"></i>';
});
</script>

</body>
</html>
