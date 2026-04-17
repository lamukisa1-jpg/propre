<?php
require_once '../config/database.php';
require_once '../config/config.php';
requireAdmin();

$item_id = $_GET['id'] ?? null;

if (!$item_id) {
    header('Location: items.php');
    exit;
}

// Récupérer l'article
$stmt = $pdo->prepare('SELECT * FROM items WHERE id = ? LIMIT 1');
$stmt->execute([$item_id]);
$item = $stmt->fetch();

if ($item) {
    // Supprimer l'image
    if ($item['image'] && file_exists('../' . IMG_FOLDER . $item['image'])) {
        unlink('../' . IMG_FOLDER . $item['image']);
    }

    // Supprimer l'article
    $stmt = $pdo->prepare('DELETE FROM items WHERE id = ?');
    $stmt->execute([$item_id]);
}

header('Location: items.php');
exit;
?>