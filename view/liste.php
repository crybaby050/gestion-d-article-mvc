<body class="bg-gray-100 p-6 font-sans">

    <!-- Div principale -->
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-xl p-8 border border-gray-200">

        <!-- En-tête avec titre à droite, nom + cercle image à gauche -->
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8 pb-4 border-b border-gray-200">
            <!-- Partie gauche : nom + cercle image -->
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-xl font-bold shadow-md">
                    <i class="fas fa-user text-white text-lg"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Bienvenue dans votre application</p>
                </div>
            </div>
            <!-- Partie droite : titre -->
            <h1 class="text-2xl font-bold text-gray-800 bg-clip-text text-transparent bg-gradient-to-r from-blue-600 to-purple-600">
                Liste des articles
            </h1>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <!-- Bouton ajouter un article -->
            <button class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-medium py-2.5 px-5 rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                <i class="fas fa-plus-circle text-lg"></i>
                <a href="<?= WEBROOT ?>?page=ajout"><span>Ajouter un article</span></a>
            </button>
        </div>

        <!-- Tableau des articles -->
        <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <!-- En-têtes de colonnes -->
                <thead class="bg-gradient-to-r from-gray-100 to-gray-50 text-gray-700 text-xs uppercase tracking-wider font-semibold">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-left">Titre</th>
                        <th scope="col" class="px-6 py-4 text-left">Catégorie</th>
                        <th scope="col" class="px-6 py-4 text-left">Action</th>
                    </tr>
                </thead>
                <!-- Corps du tableau -->
                <tbody class="bg-white divide-y divide-gray-100">
                    <?php foreach($articles as $article): ?>
                    <tr class="hover:bg-gray-50 transition-colors">

                        <td class="px-6 py-4 font-medium text-gray-800"><?= $article['titre'] ?></td>

                        <td class="px-6 py-4 text-gray-600"><?= htmlspecialchars(findCategorieById($article['categorie_id'])) ?></td>
                        <td class="px-6 py-4">

                            <div class="flex items-center gap-2">

                                <a href="<?= WEBROOT ?>?page=detail&id=<?= $article['id'] ?>" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 hover:bg-blue-50 px-3 py-1 rounded-full transition-all bg-blue-200" title="Voir les détails de cet article">
                                    <i class="fas fa-info-circle text-lg"></i>
                                    <span class="text-xs font-medium">Détail</span>
                                </a>

                                <a href="<?= WEBROOT ?>?page=supprimer&id=<?= $article['id'] ?>" class="inline-flex items-center gap-1 text-red-600 hover:text-red-800 hover:bg-red-50 px-3 py-1 rounded-full transition-all bg-red-200" title="Supprimer cet article">
                                    <i class="fas fa-trash-alt text-lg"></i>
                                    <span class="text-xs font-medium">Supprimer</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
