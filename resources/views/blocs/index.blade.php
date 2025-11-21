<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Liste des Blocs</title>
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

    /* CARD / FILTER */
    .filter-card {
      background: #ffffff;
      padding: 1rem 1.5rem;
      border-radius: 0.75rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      margin-bottom: 1.5rem;
      transition: background-color 0.3s;
    }

    /* TABLE */
    .table-responsive {
      border-radius: 0.75rem;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.05);
      transition: box-shadow 0.3s;
    }

    table {
      border-radius: 0.75rem;
      overflow: hidden;
      min-width: 600px;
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
    }

    /* PAGE HEADER */
    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 1rem;
    }

    /* BUTTONS */
    .btn {
      border-radius: 10px;
      transition: transform 0.2s;
    }

    .btn:hover {
      transform: translateY(-2px);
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
      box-shadow: 0 2px 8px rgba(255,255,255,0.05);
    }

    body.dark-mode table {
      background-color: #1e1e1e;
      color: #f8f9fa;
    }

    body.dark-mode th {
      background-color: #333;
      color: #f8f9fa;
    }

    body.dark-mode td {
      background-color: #333;
      color: #e0e0e0;
    }

    body.dark-mode tr:hover td {
      background-color: #0d6efd33;
    }

    i.bi {
      vertical-align: middle;
      margin-right: 0.25rem;
    }
  </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">Direction Général des Hydrocarbures</a>
            <div class="navbar-nav">
                <a class="nav-link active" href="{{ route('blocs.index') }}">Blocs</a>
                <a class="nav-link" href="{{ route('puits.index') }}">Puits</a>
                <a class="nav-link" href="{{ route('operateurs.index') }}">Opérateurs</a>
                <a class="nav-link" href="{{ route('rigs.index') }}">Rigs</a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Liste des Blocs</h1>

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

        <div class="filter-card">
            <!-- Tu peux ajouter ici des filtres plus tard si besoin -->
            <p class="mb-0">Filtres disponibles à configurer...</p>
        </div>

        <a href="{{ route('blocs.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Créer un nouveau bloc</a>
        <a href="{{ route('blocs.stats') }}" class="btn btn-secondary mb-3"><i class="bi bi-bar-chart-line"></i> Statistiques</a>

        @if($blocs->count() > 0)
        <div class="table-responsive shadow-sm rounded">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Nombre de puits</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($blocs as $bloc)
                    <tr>
                        <td>{{ $bloc->nom_blocs }}</td>
                        <td>{{ $bloc->nb_puits }}</td>
                        <td>
                            <a href="{{ route('blocs.show', $bloc->id) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i> Voir</a>
                            <a href="{{ route('blocs.edit', $bloc->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Modifier</a>
                            <form action="{{ route('blocs.destroy', $bloc->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr?')"><i class="bi bi-trash"></i> Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <div class="alert alert-info mt-4">
                Aucun bloc trouvé. <a href="{{ route('blocs.create') }}">Créer le premier bloc</a>.
            </div>
        @endif
    </div>

    <script>
      // Dark mode toggle
      const toggleBtn = document.createElement('button');
      toggleBtn.id = "toggleTheme";
      toggleBtn.className = "btn btn-outline-light position-fixed top-0 end-0 m-3";
      toggleBtn.innerHTML = '<i class="bi bi-moon-stars"></i>';
      document.body.appendChild(toggleBtn);

      toggleBtn.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        toggleBtn.innerHTML = document.body.classList.contains('dark-mode') ? '<i class="bi bi-sun-fill"></i>' : '<i class="bi bi-moon-stars"></i>';
      });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
