<?php
// public/index.php
require_once __DIR__ . '/../controllers/ArticleController.php';

$controller = new ArticleController();

if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
    $controller->getArticlesAjax();
} else {
    $controller->index();
}
?>