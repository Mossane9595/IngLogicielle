<?php
// models/Categorie.php
require_once __DIR__ . '/../config/database.php';

class Categorie {
    public static function getAll() {
        global $pdo;
        $stmt = $pdo->query("SELECT * FROM Categorie ORDER BY libelle");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>