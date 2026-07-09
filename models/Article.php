<?php
// models/Article.php
require_once __DIR__ . '/../config/database.php';

class Article {
    public static function getByCategorie($categorieId = 0) {
    global $pdo;
    $articles = []; // initialisation

    try {
        // Récupération des catégories
        $stmtCat = $pdo->query("SELECT id, libelle FROM Categorie");
        $categories = [];
        while ($row = $stmtCat->fetch(PDO::FETCH_ASSOC)) {
            $categories[$row['id']] = $row['libelle'];
        }

        // Récupération des articles
        if ($categorieId > 0) {
            $sql = "SELECT * FROM Article WHERE categorie = $categorieId ORDER BY dateCreation DESC";
        } else {
            $sql = "SELECT * FROM Article ORDER BY dateCreation DESC";
        }
        $stmt = $pdo->query($sql);
        $articles = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Ajout du libellé de catégorie
        foreach ($articles as &$article) {
            $catId = $article['categorie'];
            $article['categorie_libelle'] = isset($categories[$catId]) ? $categories[$catId] : 'Inconnue';
        }
    } catch (PDOException $e) {
        // En cas d'erreur, on garde $articles = []
        error_log("Erreur SQL : " . $e->getMessage());
    }

    return $articles;
}
}
?>