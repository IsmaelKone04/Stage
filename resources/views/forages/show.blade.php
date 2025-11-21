<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Détails du Forage</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    /* Couleurs Light Mode par défaut */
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

    /* CARD */
    .card {
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      transition: all 0.3s ease;
      background-color: #ffffff;
    }

    .card:hover {
      transform: translateY(-3px);
    }

    /* TITRES DE SECTION */
    .card-title {
      border-left: 4px solid #0d6efd;
      padding-left: 8px;
      color: #0d6efd;
      font-weight: 600;
      margin-bottom: 15px;
    }

    /* INFO ITEM */
    .info-item {
      display: flex;
      justify-content: space-between;
      padding: 8px 12px;
      border-bottom: 1px solid #e9ecef;
      border-radius: 5px;
      transition: background-color 0.2s;
    }

    /* Hover effet */
    .info-item:hover {
      background-color: #e3f2fd; /* Bleu clair */
    }

    .info-label {
      font-weight: 500;
      color: #495057;
    }

    .info-value {
      text-align: right;
      font-weight: 600;
    }

    h1 {
      color: #0d6efd;
      font-weight: 700;
      margin-bottom: 25px;
      text-align: center;
    }

    /* Boutons */
    .btn {
      border-radius: 10px;
      padding: 8px 20px;
      font-weight: 500;
    }

    /* DARK MODE */
    body.dark-mode {
      background-color: #121212;
      color: #f8f9fa;
    }

    body.dark-mode .navbar {
      background-color: #1f1f1f !important;
    }

    body.dark-mode .card {
      background-color: #1e1e1e;
      box-shadow: 0 4px 15px rgba(255,255,255,0.05);
    }

    body.dark-mode .card-title {
      color: #0dcaf0;
      border-left-color: #0dcaf0;
    }

    body.dark-mode .info-item {
      border-bottom: 1px solid #2c2c2c;
    }

    body.dark-mode .info-item:hover {
      background-color: #0d6efd33;
    }

    body.dark-mode .info-label {
      color: #cfcfcf;
    }

    body.dark-mode .info-value {
      color: #ffffff;
    }
  </style>
</head>
<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="/">Gestion Forages</a>
      <div class="navbar-nav ms-auto">
        <a class="nav-link" href="{{ route('blocs.index') }}">Blocs</a>
        <a class="nav-link" href="{{ route('puits.index') }}">Puits</a>
        <a class="nav-link" href="{{ route('operateurs.index') }}">Opérateurs</a>
        <a class="nav-link" href="{{ route('rigs.index') }}">Rigs</a>
        <a class="nav-link active" href="{{ route('forages.index') }}">Forages</a>
        <!-- Bouton dark mode -->
        <button id="toggleTheme" class="btn btn-outline-light ms-3"><i class="bi bi-moon-stars"></i></button>
      </div>
    </div>
  </nav>

  <!-- CONTENU -->
  <div class="container my-5">
    <h1>Détails du Forage : {{ $forage->puits->nom_puits }}</h1>

    <div class="card p-4">
      <div class="card-body">

        <!-- Section 1 -->
        <div class="section">
          <h5 class="card-title">Informations générales</h5>
          <div class="info-item"><span class="info-label">Puits :</span> <span class="info-value">{{ $forage->puits->nom_puits ?? 'N/A' }}</span></div>
          <div class="info-item"><span class="info-label">Bloc :</span> <span class="info-value">{{ $forage->bloc->nom_blocs ?? 'N/A' }}</span></div>
          <div class="info-item"><span class="info-label">Opérateur :</span> <span class="info-value">{{ $forage->operateur->nom ?? 'N/A' }}</span></div>
          <div class="info-item"><span class="info-label">Rig :</span> <span class="info-value">{{ $forage->rig->nom_rig ?? 'N/A' }}</span></div>
          <div class="info-item"><span class="info-label">Type :</span> <span class="info-value">{{ $forage->Type ?? 'N/A' }}</span></div>
          <div class="info-item"><span class="info-label">Date de début :</span> <span class="info-value">{{ $forage->date_debut }}</span></div>
          <div class="info-item"><span class="info-label">Date de fin :</span> <span class="info-value">{{ $forage->date_fin ?? 'En cours' }}</span></div>
          <div class="info-item"><span class="info-label">Durée calculée :</span> <span class="info-value">{{ $forage->duree_calculee ?? 'N/A' }}</span></div>
        </div>

        <!-- Section 2 -->
        <div class="section">
          <h5 class="card-title">Données Techniques</h5>
          <div class="info-item"><span class="info-label">Profondeur d’eau (m) :</span> <span class="info-value">{{ $forage->profondeur_eau ?? 'N/A' }}</span></div>
          <div class="info-item"><span class="info-label">KB/RT :</span> <span class="info-value">{{ $forage->kb ?? 'N/A' }}</span></div>
          <div class="info-item"><span class="info-label">WD (m) :</span> <span class="info-value">{{ $forage->WD_m ?? 'N/A' }}</span></div>
          <div class="info-item"><span class="info-label">WD (ft) :</span> <span class="info-value">{{ $forage->WD_ft ?? 'N/A' }}</span></div>
          <div class="info-item"><span class="info-label">TD (ft) :</span> <span class="info-value">{{ $forage->td_ft ?? 'N/A' }}</span></div>
          <div class="info-item"><span class="info-label">TD (m) :</span> <span class="info-value">{{ $forage->td_m ?? 'N/A' }}</span></div>
          <div class="info-item"><span class="info-label">FTM au TD :</span> <span class="info-value">{{ $forage->FTM_au_TD ?? 'N/A' }}</span></div>
          <div class="info-item"><span class="info-label">Statut :</span> <span class="info-value">{{ $forage->statuts ?? 'N/A' }}</span></div>
          <div class="info-item"><span class="info-label">Durée prévue (jours) :</span> <span class="info-value">{{ $forage->duree ?? 'N/A' }}</span></div>
        </div>

        <!-- Section 3 -->
        <div class="section">
          <h5 class="card-title">Coûts & Budget</h5>
          <div class="info-item"><span class="info-label">Coût (USD) :</span> <span class="info-value">{{ number_format($forage->cout_usd, 2) }}</span></div>
          <div class="info-item"><span class="info-label">Budget AFE :</span> <span class="info-value">{{ number_format($forage->budget_afe, 2) }}</span></div>
          <div class="info-item"><span class="info-label">Variation :</span> <span class="info-value">{{ number_format($forage->Variation, 2) }}</span></div>
        </div>

        <!-- Section 4 -->
        <div class="section">
          <h5 class="card-title">Informations Supplémentaires</h5>
          <div class="info-item"><span class="info-label">Formation :</span> <span class="info-value">{{ $forage->formation ?? 'N/A' }}</span></div>
          <div class="info-item"><span class="info-label">Objectifs :</span> <span class="info-value">{{ $forage->objectifs ?? 'N/A' }}</span></div>
          <div class="info-item"><span class="info-label">Observations :</span> <span class="info-value">{{ $forage->observations ?? 'N/A' }}</span></div>
        </div>

      </div>
    </div>

    <!-- BOUTONS -->
    <div class="text-center mt-4">
      <a href="{{ route('forages.edit', $forage->id) }}" class="btn btn-warning me-2"><i class="bi bi-pencil-square"></i> Modifier</a>
      <a href="{{ route('forages.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
    </div>
  </div>

  <script>
    // Dark mode toggle
    const toggleBtn = document.getElementById('toggleTheme');
    toggleBtn.addEventListener('click', () => {
      document.body.classList.toggle('dark-mode');
      // Changer icône
      if(document.body.classList.contains('dark-mode')){
        toggleBtn.innerHTML = '<i class="bi bi-sun-fill"></i>';
      } else {
        toggleBtn.innerHTML = '<i class="bi bi-moon-stars"></i>';
      }
    });
  </script>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
