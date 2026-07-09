<?php
/**
 * Vue qui affiche la liste des articles
 * @var array $articles Tableau des articles à afficher
 */
ob_start();

if (count($articles) > 0) {
    foreach ($articles as $article) {
        echo '<article class="article-item">';
        echo '<h2>' . htmlspecialchars($article['titre']) . '</h2>';
        echo '<p class="meta">Catégorie : ' . htmlspecialchars($article['categorie_libelle']) . ' &bull; Publié le ' . date('d/m/Y', strtotime($article['dateCreation'])) . '</p>';
        echo '<div class="content">' . nl2br(htmlspecialchars(substr($article['contenu'], 0, 300))) . '... <a href="#" class="read-more">Lire la suite</a></div>';
        echo '</article>';
    }
} else {
    echo '<p class="no-articles">Aucun article dans cette catégorie.</p>';
}

$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>