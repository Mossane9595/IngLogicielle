<?php
require_once 'config.php';

// Récupération de toutes les catégories pour le menu
$stmt = $pdo->query("SELECT * FROM Categorie ORDER BY libelle");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Filtre par catégorie (0 = toutes)
$categorie_id = isset($_GET['categorie']) ? (int)$_GET['categorie'] : 0;

// Requête pour les articles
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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualités Polytech'</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>📰 Actualités Polytech'</h1>
        <p>Les dernières actualités du monde polytechnicien</p>
    </header>

    <nav>
        <ul>
            <li><a href="?categorie=0" class="<?= ($categorie_id == 0) ? 'active' : '' ?>">Accueil</a></li>
            <?php foreach ($categories as $cat): ?>
                <li>
                    <a href="?categorie=<?= $cat['id'] ?>" 
                       class="<?= ($categorie_id == $cat['id']) ? 'active' : '' ?>">
                        <?= htmlspecialchars($cat['libelle']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <main id="articles-container">
        <?php if (count($articles) > 0): ?>
            <?php foreach ($articles as $article): ?>
                <article class="article-item">
                    <h2><?= htmlspecialchars($article['titre']) ?></h2>
                    <p class="meta">
                        Catégorie : <?= htmlspecialchars($article['categorie_libelle']) ?> &bull; 
                        Publié le <?= date('d/m/Y', strtotime($article['dateCreation'])) ?>
                    </p>
                    <div class="content">
                        <?= nl2br(htmlspecialchars(substr($article['contenu'], 0, 300))) ?>...
                        <a href="#" class="read-more">Lire la suite</a>
                    </div>
                </article>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="no-articles">Aucun article dans cette catégorie.</p>
        <?php endif; ?>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="script.js"></script>
</body>
</html>