<?php
// get_articles.php
require_once 'config.php';

$categorie_id = isset($_GET['categorie']) ? (int)$_GET['categorie'] : 0;

if ($categorie_id > 0) {
    $sql = "SELECT a.*, c.libelle AS categorie_libelle 
            FROM Article a 
            JOIN Categorie c ON a.categorie = c.id 
            WHERE a.categorie = :cat 
            ORDER BY a.dateCreation DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['cat' => $categorie_id]);
} else {
    $sql = "SELECT a.*, c.libelle AS categorie_libelle 
            FROM Article a 
            JOIN Categorie c ON a.categorie = c.id 
            ORDER BY a.dateCreation DESC";
    $stmt = $pdo->query($sql);
}
$articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
?>