<?php
function getAllArticles(): array {
    return $_SESSION['articles'];
}

function findCategorieById(int $id): string {
    foreach($_SESSION['categories'] as $categorie){
        if($categorie['id'] == $id){
            return $categorie['libelle'];
        }
    }
    return '';
}

function findOneArticle($id): array {
    foreach($_SESSION['articles'] as $article){
        if($article['id'] == $id){
            return $article;
        }
    }
    return [];
}

function newId(): int {
    $maxId = 0;
    if(isset($_SESSION['articles'])) {
        foreach ($_SESSION['articles'] as $article) {
            if ($article['id'] > $maxId) {
                $maxId = $article['id'];
            }
        }
    }
    return $maxId + 1;
}

function addArticles($title, $categorie, $cont): array {
    $newArticle = [
        'id'          => newId(),
        'titre'       => $title,
        'categorie_id'=> $categorie,
        'contenue'    => $cont
    ];
    $_SESSION['articles'][] = $newArticle;
    return $newArticle;
}

function findAllCategories(): array {
    return $_SESSION['categories'];
}

function supprimerArticle(int $id): bool {
    foreach($_SESSION['articles'] as $key => $article) {
        if(isset($article['id']) && $article['id'] == $id) {
            unset($_SESSION['articles'][$key]);
            $_SESSION['articles'] = array_values($_SESSION['articles']);
            return true;
        }
    }
    return false;
}
