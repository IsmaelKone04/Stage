<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GED - Gestion Électronique des Documents</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Gestion des Documents</h1>
        
        <!-- Boutons d'action -->
        <div class="flex space-x-4 mb-6">
            <a href="{{ route('documents.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
                + Nouveau Document
            </a>
            
            <!-- Formulaire d'importation -->
            <form action="{{ route('documents.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center">
                @csrf
                <input type="file" name="fichier_excel" accept=".xlsx,.xls,.csv" required 
                       class="border p-2 rounded">
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded ml-2">
                    📤 Importer Excel
                </button>
            </form>
        </div>

        <!-- Messages de succès/erreur -->
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
        @endif

        <style>
            th, td {
                text-align: left;
                padding: 10px;
                border: 1px solid #ddd;
            }
            th {
                background-color: #f4f4f4;
            }
        </style>

        <!-- Tableau des documents -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="min-w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left">Référence</th>
                        <th class="px-6 py-3 text-left">Titre</th>
                        <th class="px-6 py-3 text-left">Catégorie</th>
                        <th class="px-6 py-3 text-left">Année</th>
                        <th class="px-6 py-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($documents as $document)
                    <tr class="border-b">
                        <td class="px-6 py-4">{{ $document->reference }}</td>
                        <td class="px-6 py-4">{{ $document->titre }}</td>
                        <td class="px-6 py-4">{{ $document->categorie }}</td>
                        <td class="px-6 py-4">{{ $document->annee }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('documents.show', $document) }}" class="text-blue-500">👁️ Voir</a>
                            <a href="{{ route('documents.edit', $document) }}" class="text-yellow-500 ml-4">✏️ Modifier</a>
                            <a href="{{ route('documents.download', $document) }}" class="text-green-500 ml-4">📥 Télécharger</a>
                            <form action="{{ route('documents.destroy', $document) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 ml-4" 
                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce document?')">
                                    🗑️ Supprimer
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $documents->links() }}
        </div>
    </div>
</body>
</html>