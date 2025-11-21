<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <div class="container mx-auto px-6 py-12">
        <h1 class="text-4xl font-bold text-center text-gray-800 mb-8">Contactez-nous</h1>
        <p class="text-center text-gray-600 mb-12">Pour toute question ou demande d'information, n'hésitez pas à nous contacter. Nos équipes se tiennent à votre disposition.</p>

        <div class="max-w-xl mx-auto bg-white p-8 rounded-lg shadow-md">
            <div class="space-y-6">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Adresse</h2>
                    <p class="text-gray-700">
                        Ministère des Mines, du Pétrole et de l'Énergie<br>
                        Direction Générale des Hydrocarbures (DGH)<br>
                        Abidjan Plateau<br>
                        Côte d'Ivoire
                    </p>
                </div>

                <div>
                    <h2 class="text-xl font-semibold text-gray-800">Coordonnées</h2>
                    <p class="text-gray-700">
                        <strong>Téléphone :</strong> [À COMPLÉTER]<br>
                        <strong>E-mail :</strong> [À COMPLÉTER]<br>
                    </p>
                </div>

                <form action="#" method="POST">
                    <div class="space-y-4">
                        <div>
                            <label for="name" class="block text-gray-700 font-semibold mb-1">Nom</label>
                            <input type="text" id="name" name="name" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="email" class="block text-gray-700 font-semibold mb-1">E-mail</label>
                            <input type="email" id="email" name="email" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="message" class="block text-gray-700 font-semibold mb-1">Message</label>
                            <textarea id="message" name="message" rows="4" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">Envoyer le message</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>