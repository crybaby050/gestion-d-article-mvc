<body class="bg-gray-100 p-6 font-sans">

    <!-- Div principale -->
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl p-8 border border-gray-200">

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
                Ajouter un article
            </h1>
        </div>

        <!-- Formulaire d'ajout d'article -->
        <form method="POST" action="" class="space-y-6">
            <!-- Champ titre -->
            <div>
                <label for="titre" class="block text-sm font-medium text-gray-700 mb-2">Titre</label>
                <input type="text" id="titre" name="titre" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                    placeholder="Ex: Chaussure">
            </div>

            <!-- Champ categorie -->
            <div>
                <label for="categorie" class="block text-sm font-medium text-gray-700 mb-2">Categorie</label>
                <select name="categorie" id="categorie" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors">
                    <?php foreach($categories as $categorie): ?>
                        <option value="<?= $categorie['id'] ?>">
                            <?= $categorie['libelle'] ?>
                        </option>
                    <?php endforeach ?>
                </select>
            </div>

            <!-- Champ contenue (text area) -->
            <div>
                <label for="contenue" class="block text-sm font-medium text-gray-700 mb-2">Contenue</label>
                <textarea id="contenue" name="contenue" rows="5" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors resize-y"
                    placeholder="Décrivez l'article en détail..."></textarea>
            </div>

            <!-- Boutons d'action -->
            <div class="flex items-center gap-4 pt-4">
                <button type="submit" name="enregistrer"
                    class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 
                    text-white font-medium py-3 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                    <i class="fas fa-save mr-2"></i>
                    Enregistrer
                </button>
                <a href="<?= WEBROOT ?>?page=liste"
                    class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-medium py-3 px-6 rounded-xl shadow-md hover:shadow-lg transition-all duration-200 text-center">
                    <i class="fas fa-times mr-2"></i>
                    Annuler
                </a>
            </div>
        </form>
    </div>

</body>
</html>
