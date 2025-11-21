<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DGH - Accueil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <nav class="bg-white shadow">
        <div class="container mx-auto px-6 py-3 flex justify-between items-center">
            <a href="/" class="flex items-center">
                <img src="/images/DGH.png" alt="Logo DGH" class="h-10 w-10 mr-2">
                <span class="text-xl font-bold text-gray-800">Direction Générale des Hydrocarbures</span>
            </a>

            <div class="hidden md:flex items-center space-x-4">
                <a href="/" class="text-gray-600 hover:text-blue-500 transition duration-300">Accueil</a>
                <a href="/a-propos" class="text-gray-600 hover:text-blue-500 transition duration-300">À propos</a>
                <a href="/services" class="text-gray-600 hover:text-blue-500 transition duration-300">Services</a>
                <a href="/actualites" class="text-gray-600 hover:text-blue-500 transition duration-300">Actualités</a>
                <a href="/contact" class="text-gray-600 hover:text-blue-500 transition duration-300">Contact</a>
            </div>

            <div class="md:hidden" x-data="{ open: false }">
                <button @click="open = !open" class="text-gray-500 hover:text-gray-600 focus:outline-none focus:text-gray-600">
                    <svg class="h-6 w-6 fill-current" viewBox="0 0 24 24">
                        <path x-show="!open" fill-rule="evenodd" d="M4 5h16a1 1 0 010 2H4a1 1 0 110-2zm0 6h16a1 1 0 010 2H4a1 1 0 010-2zm0 6h16a1 1 0 010 2H4a1 1 0 010-2z" clip-rule="evenodd"></path>
                        <path x-show="open" fill-rule="evenodd" d="M18.278 16.864a1 1 0 01-1.414 1.414l-4.829-4.828-4.828 4.828a1 1 0 01-1.414-1.414l4.828-4.829-4.828-4.828a1 1 0 011.414-1.414l4.829 4.828 4.828-4.828a1 1 0 111.414 1.414l-4.828 4.829 4.828 4.828z" clip-rule="evenodd"></path>
                    </svg>
                </button>

                <div x-show="open" @click.away="open = false" class="absolute right-0 w-full mt-2 py-2 bg-white rounded shadow-xl md:hidden">
                    <a href="/" class="block px-4 py-2 text-gray-800 hover:bg-blue-500 hover:text-white">Accueil</a>
                    <a href="/a-propos" class="block px-4 py-2 text-gray-800 hover:bg-blue-500 hover:text-white">À propos</a>
                    <a href="/services" class="block px-4 py-2 text-gray-800 hover:bg-blue-500 hover:text-white">Services</a>
                    <a href="/actualites" class="block px-4 py-2 text-gray-800 hover:bg-blue-500 hover:text-white">Actualités</a>
                    <a href="/contact" class="block px-4 py-2 text-gray-800 hover:bg-blue-500 hover:text-white">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-6 py-16">
        <h1 class="text-4xl font-bold text-center text-gray-800">Bienvenue sur le site de la DGH</h1>
        <p class="mt-4 text-center text-gray-600">Votre source d'information sur les ressources en hydrocarbures.</p>
    </div>

</body>
</html>