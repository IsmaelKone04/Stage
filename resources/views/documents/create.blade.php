<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un document - GED</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Ajouter un document</h1>

        <form action="{{ route('documents.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow-md">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700">Titre *</label>
                    <input type="text" name="titre" required class="w-full p-2 border rounded">
                </div>

                <div>
                    <label class="block text-gray-700">Fichier *</label>
                    <input type="file" name="fichier" required class="w-full p-2 border rounded">
                </div>

                <div>
                    <label class="block text-gray-700">Catégorie *</label>
                    <select name="categorie" required class="w-full p-2 border rounded">
                        <option value="">Sélectionner...</option>
                        <option value="Administratif">Administratif</option>
                        <option value="Technique">Technique</option>
                        <option value="Commercial">Commercial</option>
                        <option value="Financier">Financier</option>
                    </select>
                </div>

                <div>
                    <label class="block text-gray-700">Année</label>
                    <input type="number" name="annee" min="1954" max="{{ date('Y') }}" class="w-full p-2 border rounded">
                </div>

                <div>
                    <label class="block text-gray-700">Auteur</label>
                    <input type="text" name="auteur" class="w-full p-2 border rounded">
                </div>

                <div>
                    <label class="block text-gray-700">Mots-clés</label>
                    <input type="text" name="mots_cles" placeholder="Séparés par des virgules" class="w-full p-2 border rounded">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-gray-700">Description</label>
                    <textarea name="description" rows="3" class="w-full p-2 border rounded"></textarea>
                </div>
            </div>

            <div class="mt-6">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded">Enregistrer</button>
                <a href="{{ route('documents.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded ml-4">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>