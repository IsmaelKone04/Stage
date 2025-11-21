<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le document - GED</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Modifier le document</h1>

        <form action="{{ route('documents.update', $document) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-md">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700">Titre *</label>
                    <input type="text" name="titre" value="{{ old('titre', $document->titre) }}" required class="w-full p-2 border rounded">
                </div>

                <div>
                    <label class="block text-gray-700">Nouveau fichier (laisser vide pour conserver l'actuel)</label>
                    <input type="file" name="fichier" class="w-full p-2 border rounded">
                    @if($document->fichier)
                    <p class="text-sm text-gray-600 mt-2">Fichier actuel: {{ $document->fichier }}</p>
                    @endif
                </div>

                <div>
                    <label class="block text-gray-700">Catégorie *</label>
                    <select name="categorie" required class="w-full p-2 border rounded">
                        <option value="">Sélectionner...</option>
                        <option value="Administratif" {{ $document->categorie == 'Administratif' ? 'selected' : '' }}>Administratif</option>
                        <option value="Technique" {{ $document->categorie == 'Technique' ? 'selected' : '' }}>Technique</option>
                        <option value="Commercial" {{ $document->categorie == 'Commercial' ? 'selected' : '' }}>Commercial</option>
                        <option value="Financier" {{ $document->categorie == 'Financier' ? 'selected' : '' }}>Financier</option>
                        <option value="Historique" {{ $document->categorie == 'Historique' ? 'selected' : '' }}>Historique</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700">Année</label>
                    <input type="number" name="annee" value="{{ old('annee', $document->annee) }}" min="1954" max="{{ date('Y') }}" class="w-full p-2 border rounded">
                </div>

                <div>
                    <label class="block text-gray-700">Auteur</label>
                    <input type="text" name="auteur" value="{{ old('auteur', $document->auteur) }}" class="w-full p-2 border rounded">
                </div>

                <div>
                    <label class="block text-gray-700">Mots-clés</label>
                    <input type="text" name="mots_cles" value="{{ old('mots_cles', $document->mots_cles) }}" placeholder="Séparés par des virgules" class="w-full p-2 border rounded">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-700">Description</label>
                    <textarea name="description" rows="3" class="w-full p-2 border rounded">{{ old('description', $document->description) }}</textarea>
                </div>
            </div>

            <div class="mt-6">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded">Mettre à jour</button>
                <a href="{{ route('documents.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded ml-4">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>