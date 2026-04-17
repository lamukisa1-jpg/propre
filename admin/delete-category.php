<?php
require_once '../config/database.php';
require_once '../config/config.php';
requireAdmin();

$category_id = $_GET['id'] ?? null;

if ($category_id) {
    $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
    $stmt->execute([$category_id]);
}

header('Location: categories.php');
exit;
?>