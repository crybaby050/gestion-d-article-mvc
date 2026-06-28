<?php
function findAllCategories(): array {
    $pdo  = getPDO();
    $stmt = $pdo->query('SELECT * FROM categories ORDER BY libelle');
    return $stmt->fetchAll();
}

function findCategorieById(int $id): string {
    $pdo  = getPDO();
    $stmt = $pdo->prepare('SELECT libelle FROM categories WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row  = $stmt->fetch();
    return $row ? $row['libelle'] : '';
}