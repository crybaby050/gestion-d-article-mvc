<?php
define('WEBROOT', 'http://localhost:8000');
define('ROOT', __DIR__);

require_once ROOT . '/config/database.php';
require_once ROOT . '/helpers/helpers.php';
require_once ROOT . '/Categorie/CategorieModel.php';
require_once ROOT . '/Article/ArticleModel.php';
require_once ROOT . '/Article/ArticleController.php';
require_once ROOT . '/router/router.php';

router();