<?php
function router(): void {
    $page = $_REQUEST['page'] ?? 'liste';

    $routes = [
        'liste'     => 'articleListe',
        'ajout'     => 'articleAjout',
        'detail'    => 'articleDetail',
        'modifier'  => 'articleModifier',
        'supprimer' => 'articleSupprimer',
    ];

    if (array_key_exists($page, $routes)) {
        $handler = $routes[$page];
        $handler();
    } else {
        http_response_code(404);
        echo '<p style="text-align:center;margin-top:4rem;font-family:sans-serif;">Page introuvable.</p>';
    }
}