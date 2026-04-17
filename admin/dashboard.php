<?php
require_once '../config/database.php';
require_once '../config/config.php';
requireAdmin();

// Stats
$categories = $pdo->query('SELECT COUNT(*) as count FROM categories')->fetch()['count'];
$items = $pdo->query('SELECT COUNT(*) as count FROM items')->fetch()['count'];

// QR Code URL
$qr_url = SITE_URL;
$qr_image = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($qr_url);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - espace-byams</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container-fluid">
        <div class="row min-vh-100">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-dark text-white sidebar p-3">
                <div class="mb-4">
                    <h5 class="fw-bold"><i class="fas fa-leaf"></i> espace-byams</h5>
                    <small>Admin Panel</small>
                </div>

                <ul class="nav flex-column gap-2">
                    <li class="nav-item">
                        <a class="nav-link active text-white" href="dashboard.php">
                            <i class="fas fa-home"></i> Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="categories.php">
                            <i class="fas fa-list"></i> Catégories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="items.php">
                            <i class="fas fa-utensils"></i> Articles
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="qr-code.php">
                            <i class="fas fa-qrcode"></i> QR Code
                        </a>
                    </li>
                    <li class="nav-item mt-4">
                        <a class="nav-link text-danger" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> Déconnexion
                        </a>
                    </li>
                </ul>

                <div class="mt-5 pt-3 border-top">
                    <small class="text-muted">Connecté: <?php echo htmlspecialchars($_SESSION['admin_name']); ?></small>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 p-4">
                <h2 class="mb-4"><i class="fas fa-chart-line"></i> Tableau de bord</h2>

                <!-- Stats Cards -->
                <div class="row mb-5">
                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h5 class="card-title">Catégories</h5>
                                <p class="display-6 mb-0"><?php echo $categories; ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h5 class="card-title">Articles</h5>
                                <p class="display-6 mb-0"><?php echo $items; ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h5 class="card-title">QR Code</h5>
                                <p class="small mb-0">Scannez pour accéder au menu</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 mb-3">
                        <div class="card bg-secondary text-white">
                            <div class="card-body">
                                <h5 class="card-title">Statut</h5>
                                <p class="small mb-0"><i class="fas fa-check-circle"></i> Actif</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row mb-5">
                    <div class="col-12">
                        <h4 class="mb-3">Actions rapides</h4>
                        <div class="btn-group" role="group">
                            <a href="add-category.php" class="btn btn-success">
                                <i class="fas fa-plus"></i> Ajouter une catégorie
                            </a>
                            <a href="add-item.php" class="btn btn-success">
                                <i class="fas fa-plus"></i> Ajouter un article
                            </a>
                            <a href="qr-code.php" class="btn btn-primary">
                                <i class="fas fa-qrcode"></i> Générer QR Code
                            </a>
                        </div>
                    </div>
                </div>

                <!-- QR Code Preview -->
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body text-center">
                                <h5 class="card-title mb-3">QR Code du Menu</h5>
                                <img src="<?php echo $qr_image; ?>" alt="QR Code" class="img-fluid" style="max-width: 300px;">
                                <p class="small text-muted mt-3">Scannez ce code pour accéder au menu public</p>
                                <a href="qr-code.php" class="btn btn-sm btn-primary">
                                    <i class="fas fa-download"></i> Télécharger
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Informations du système</h5>
                                <ul class="list-unstyled">
                                    <li class="mb-2"><strong>URL du menu:</strong><br> <small class="text-success"><?php echo SITE_URL; ?></small></li>
                                    <li class="mb-2"><strong>Restaurant:</strong><br> espace-byams</li>
                                    <li class="mb-2"><strong>Version:</strong><br> 1.0.0</li>
                                    <li><strong>Dernière mise à jour:</strong><br> <?php echo date('d/m/Y H:i'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>