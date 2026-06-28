<?php
require_once __DIR__ . '/../model/ArticleModel.php';

function handleRequest(): void {
    $page = $_REQUEST['page'] ?? 'liste';

    if ($page === 'liste') {
        $articles    = getAllArticles();
        $categories  = findAllCategories();
        require_once __DIR__ . '/../view/liste.php';

    } elseif ($page === 'ajout') {
        $categories = findAllCategories();

        if (isset($_POST['enregistrer'])) {
            $titre     = trim($_POST['titre']);
            $categorie = intval($_POST['categorie'] ?? 0);
            $cont      = trim($_POST['contenue']);
            addArticles($titre, $categorie, $cont);
            header('Location: ' . WEBROOT . '?page=liste');
            exit;
        }

        require_once __DIR__ . '/../view/ajout.php';

    } elseif ($page === 'detail') {
        if (isset($_GET['id']) && !empty($_GET['id'])) {
            $id      = (int)$_GET['id'];
            $article = findOneArticle($id);
        }
        require_once __DIR__ . '/../view/detail.php';

    } elseif ($page === 'supprimer') {
        if (isset($_GET['id']) && !empty($_GET['id'])) {
            $id      = (int)$_GET['id'];
            $resultat = supprimerArticle($id);
            if ($resultat) {
                header('Location: ' . WEBROOT . '?page=liste&success=supprime');
            } else {
                header('Location: ' . WEBROOT . '?page=liste&error=tache_non_trouvee');
            }
            exit;
        }

    } else {
        echo 'Page vide';
    }
}
