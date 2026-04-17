<?php
// Démarrer la session
session_start();

// URLs
define('SITE_URL', 'http://localhost/propre/');
define('ADMIN_URL', SITE_URL . 'admin/');

// Dossiers
define('IMG_FOLDER', 'img/');
define('QR_FOLDER', 'qr-codes/');

// Vérifier si l'utilisateur est admin
function isAdmin() {
    return isset($_SESSION['admin_id']);
}

// Redirection si pas admin
function requireAdmin() {
    if (!isAdmin()) {
        header('Location: ' . ADMIN_URL . 'login.php');
        exit;
    }
}
?>