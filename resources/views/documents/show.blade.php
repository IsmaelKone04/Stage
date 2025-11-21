<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $document->titre }} - GED</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h1 class="text-2xl font-bold text-gray-800 mb-4">{{ $document->titre }}</h1>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <strong>Référence:</strong> {{ $document->reference }}
                </div>
                <div>
                    <strong>Catégorie:</strong> {{ $document->categorie }}
                </div>
                <div>
                    <strong>Année:</strong> {{ $document->annee }}
                </div>
                <div>
                    <strong>Auteur:</strong> {{ $document->auteur ?? 'Non spécifié' }}
                </div>
                <div>
                    <strong>Taille:</strong> {{ $document->taille }}
                </div>
                <div>
                    <strong>Format:</strong> {{ $document->extension }}
                </div>
            </div>

            <div class="mb-6">
                <strong>Description:</strong>
                <p class="text-gray-700">{{ $document->description ?? 'Aucune description' }}</p>
            </div>

            <div class="mb-6">
                <strong>Mots-clés:</strong>
                <p class="text-gray-700">{{ $document->mots_cles ?? 'Aucun mot-clé' }}</p>
            </div>

            <div class="flex space-x-4">
                <a href="{{ route('documents.download', $document) }}" class="bg-green-500 text-white px-4 py-2 rounded">
                    Télécharger
                </a>
                <a href="{{ route('documents.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
                    Retour
                </a>
            </div>
        </div>
    </div>
</body>
</html>