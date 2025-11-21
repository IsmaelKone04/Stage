<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter des Puits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>Ajouter des Puits au Bloc : {{ $bloc->nom_blocs }}</h2>
            </div>
            <div class="card-body">
                <form action="{{ route('blocs.add-Puits', $bloc) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="noms_puits" class="form-label">Nom(s) des Puits</label>
                        <textarea class="form-control" id="noms_puits" name="noms_puits" rows="3" placeholder="Séparez les noms par une virgule, ex: Puits A, Puits B, Puits C" required>{{ old('noms_puits') }}</textarea>
                        @error('noms_puits')
                            <div class="text-danger mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Ajouter</button>
                    <a href="{{ route('blocs.show', $bloc) }}" class="btn btn-secondary">Annuler</a>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>