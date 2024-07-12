<?php
include 'db.php';

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM shortlinks WHERE id = ?");
        $stmt->execute([$id]);

        header("Location:" . SITE_URL);
        exit();
    } catch (PDOException $e) {
        echo "Erreur de suppression : " . $e->getMessage();
    }
} else {
    header("Location: erreur.php");
    exit();
}
