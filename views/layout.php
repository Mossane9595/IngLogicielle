<?php
/**
 * Layout principal
 * @var array $categories       Liste des catégories
 * @var int $categorieId        ID de la catégorie active
 * @var string $content         Contenu HTML des articles
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualités Polytech'</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="script.js"></script>
</head>
<body>
    <header>
        <h1>📰 Actualités Polytech'</h1>
        <p>Les dernières actualités du monde polytechnicien</p>
    </header>
    <nav>
        <ul>
            <?php
            // Sécurité : si les variables ne sont pas définies, on les initialise
            if (!isset($categories) || !is_array($categories)) {
                $categories = [];
            }
            if (!isset($categorieId)) {
                $categorieId = 0;
            }
            if (!isset($content)) {
                $content = '';
            }
            ?>
            <li><a href="?categorie=0" class="<?= ($categorieId == 0) ? 'active' : '' ?>">Toutes</a></li>
            <?php foreach ($categories as $cat): ?>
                <li>
                    <a href="?categorie=<?= $cat['id'] ?>" 
                       class="<?= ($categorieId == $cat['id']) ? 'active' : '' ?>">
                        <?= htmlspecialchars($cat['libelle']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>
    <main id="articles-container">
        <?= $content ?>
    </main>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="script.js"></script>
</body>
</html>