<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Liste des Puits</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; color: #212529; }
.navbar { box-shadow: 0 2px 10px rgba(0,0,0,0.2); }
.filter-card { background: #fff; padding: 1rem 1.5rem; border-radius: 0.75rem; box-shadow: 0 4px 20px rgba(0,0,0,0.1); margin-bottom: 1.5rem; }
.table-responsive { border-radius: 0.75rem; overflow: hidden; box-shadow: 0 4px 25px rgba(0,0,0,0.05);}
th { background-color: #212529; color: #fff; text-align: center; cursor:pointer; }
td { vertical-align: middle; text-align: center; }
tr:hover td { background-color: #e3f2fd; }
.page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
.btn { border-radius: 12px; padding: 6px 14px; font-weight:500; }
body.dark-mode { background-color: #121212; color: #f8f9fa; }
body.dark-mode .navbar { background-color: #1f1f1f !important; }
body.dark-mode .filter-card { background-color: #1e1e1e; box-shadow: 0 4px 20px rgba(255,255,255,0.05); }
body.dark-mode table { background-color: #1e1e1e; color: #f8f9fa; }
body.dark-mode th { background-color: #333; }
body.dark-mode td { background-color: #2a2a2a; color: #e0e0e0; }
body.dark-mode tr:hover td { background-color: #0d6efd33; }
i.bi { vertical-align: middle; margin-right: 0.25rem; }
.table-secondary { background-color: #e9ecef !important; font-weight: bold; }
.toggle-btn { cursor:pointer; font-weight:bold; margin-right:8px; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
<div class="container">
<a class="navbar-brand fw-bold" href="/">Direction Générale des Hydrocarbures</a>
<div class="navbar-nav ms-auto">
    <a class="nav-link" href="{{ route('blocs.index') }}">Blocs</a>
    <a class="nav-link active" href="{{ route('puits.index') }}">Puits</a>
    <a class="nav-link" href="{{ route('operateurs.index') }}">Opérateurs</a>
    <a class="nav-link" href="{{ route('rigs.index') }}">Rigs</a>
    <button id="toggleTheme" class="btn btn-outline-light ms-3"><i class="bi bi-moon-stars"></i></button>
</div>
</div>
</nav>

<div class="container">

<!-- Zone filtre -->
<div class="filter-card">
<div class="row g-3 align-items-end">
    <div class="col-md-4">
        <label class="form-label fw-semibold">Recherche</label>
        <input type="text" id="searchInput" class="form-control" placeholder="🔎 Nom du puits...">
    </div>
    <div class="col-md-4">
        <label class="form-label fw-semibold">Bloc</label>
        <select id="blocFilter" class="form-select">
            <option value="">🧱 Tous les blocs</option>
            @foreach($blocs as $bloc)
                <option value="{{ $bloc->nom_blocs }}">{{ $bloc->nom_blocs }}</option>
            @endforeach
        </select>
    </div>
</div>
</div>

<!-- En-tête -->
<div class="page-header mb-3">
    <h2 class="fw-bold">Liste des Puits</h2>
    <a href="{{ route('puits.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Nouveau puits</a>
</div>

<!-- Messages flash -->
@if(session('success'))
<div class="alert alert-success"><i class="bi bi-check-circle"></i> {{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-danger"><i class="bi bi-exclamation-circle"></i> {{ session('error') }}</div>
@endif

<!-- Tableau -->
<div class="table-responsive shadow-sm rounded">
<table class="table table-hover align-middle" id="puitsTable">
<thead>
<tr>
<th data-sort="nom">Nom du puits <i class="bi bi-arrow-down-up"></i></th>
<th data-sort="bloc">Bloc <i class="bi bi-arrow-down-up"></i></th>
<th>Localisation</th>
<th>Status</th>
<th>Actions</th>
</tr>
</thead>
<tbody id="puitsBody">
@foreach($puits as $puit)
<tr data-bloc="{{ $puit->bloc->nom_blocs ?? 'Non défini' }}" data-nom="{{ $puit->nom_puits }}">
    <td>{{ $puit->nom_puits }}</td>
    <td>{{ $puit->bloc->nom_blocs ?? 'N/A' }}</td>
    <td>{{ $puit->localisation ?? 'Non défini' }}</td>
    <td>{{ $puit->Status ?? 'Non défini' }}</td>
    <td class="d-flex flex-wrap gap-1 justify-content-center">
        <a href="{{ route('puits.show', $puit) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i> Voir</a>
        <a href="{{ route('puits.edit', $puit) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Modifier</a>
        <form action="{{ route('puits.destroy', $puit) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce puits ?')">
                <i class="bi bi-trash"></i> Supprimer
            </button>
        </form>
    </td>
</tr>
@endforeach
</tbody>
</table>
</div>

<div class="mt-3">
<p id="puitsCount">Total de puits : {{ $puits->count() }}</p>
</div>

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

// Données initiales
const tbody = document.getElementById('puitsBody');
const originalRows = Array.from(tbody.rows);
const searchInput = document.getElementById('searchInput');
const blocFilter = document.getElementById('blocFilter');

function renderTable() {
    const search = searchInput.value.toLowerCase();
    const blocVal = blocFilter.value.toLowerCase();
    tbody.innerHTML = '';

    const grouped = {};
    originalRows.forEach(row => {
        const nom = row.dataset.nom.toLowerCase();
        const bloc = row.dataset.bloc.toLowerCase();
        const visible = (!search || nom.includes(search)) && (!blocVal || bloc === blocVal);
        if (!visible) return;

        if (!grouped[row.dataset.bloc]) grouped[row.dataset.bloc] = [];
        grouped[row.dataset.bloc].push(row);
    });

    let total = 0;
    Object.keys(grouped).sort().forEach(bloc => {
        const groupRows = grouped[bloc];
        total += groupRows.length;

        // Ligne de bloc avec bouton +/- 
        const trBloc = document.createElement('tr');
        trBloc.className = 'table-secondary';
        const tdBloc = document.createElement('td');
        tdBloc.colSpan = 5;
        tdBloc.className = 'fw-bold text-start ps-4';

        const toggleBtn = document.createElement('span');
        toggleBtn.textContent = '➖';
        toggleBtn.className = 'toggle-btn';
        toggleBtn.addEventListener('click', () => {
            const hidden = groupRows[0].style.display === 'none';
            groupRows.forEach(r => r.style.display = hidden ? '' : 'none');
            toggleBtn.textContent = hidden ? '➖' : '➕';
        });

        tdBloc.appendChild(toggleBtn);
        tdBloc.appendChild(document.createTextNode(` Bloc : ${bloc} — Total : ${groupRows.length} puits`));
        trBloc.appendChild(tdBloc);
        tbody.appendChild(trBloc);

        // Ajouter les puits visibles
        groupRows.forEach(r => tbody.appendChild(r));
    });

    document.getElementById('puitsCount').textContent = "Total de puits : " + total;
}

searchInput.addEventListener('input', renderTable);
blocFilter.addEventListener('change', renderTable);
renderTable();

// Tri dynamique
document.querySelectorAll('th[data-sort]').forEach(header => {
    let asc = true;
    header.addEventListener('click', () => {
        const sortKey = header.dataset.sort;
        originalRows.sort((a,b) => {
            const valA = a.dataset[sortKey].toLowerCase();
            const valB = b.dataset[sortKey].toLowerCase();
            return (valA > valB ? 1 : -1) * (asc ? 1 : -1);
        });
        asc = !asc;
        renderTable();
    });
});
</script>

</body>
</html>