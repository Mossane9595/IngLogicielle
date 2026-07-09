<?php
// controllers/ArticleController.php
require_once __DIR__ . '/../models/Categorie.php';
require_once __DIR__ . '/../models/Article.php';

class ArticleController {
    public function index() {
        // Récupération des catégories (toujours un tableau)
        $categories = Categorie::getAll();
        if (!is_array($categories)) {
            $categories = [];
        }

        $categorieId = isset($_GET['categorie']) ? (int)$_GET['categorie'] : 0;

        // Récupération des articles (toujours un tableau)
        $articles = Article::getByCategorie($categorieId);
        if (!is_array($articles)) {
            $articles = [];
        }

        // Inclusion de la vue (les variables sont disponibles dans la vue)
        require_once __DIR__ . '/../views/articles.php';
    }

    public function getArticlesAjax() {
        $categorieId = isset($_GET['categorie']) ? (int)$_GET['categorie'] : 0;
        $articles = Article::getByCategorie($categorieId);
        if (!is_array($articles)) {
            $articles = [];
        }

        // Affichage direct du HTML
        foreach ($articles as $article) {
            echo '<article class="article-item">';
            echo '<h2>' . htmlspecialchars($article['titre']) . '</h2>';
            echo '<p class="meta">Catégorie : ' . htmlspecialchars($article['categorie_libelle']) . ' &bull; Publié le ' . date('d/m/Y', strtotime($article['dateCreation'])) . '</p>';
            echo '<div class="content">' . nl2br(htmlspecialchars(substr($article['contenu'], 0, 300))) . '... <a href="#" class="read-more">Lire la suite</a></div>';
            echo '</article>';
        }
        if (empty($articles)) {
            echo '<p class="no-articles">Aucun article dans cette catégorie.</p>';
        }
    }
}
?>