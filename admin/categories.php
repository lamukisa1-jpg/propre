<?php
require_once '../config/database.php';
require_once '../config/config.php';
requireAdmin();

// Récupérer les catégories
$categories = $pdo->query('SELECT * FROM categories ORDER BY created_at DESC')->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Catégories - Admin</title>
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
                    <h5 class="fw-bold"><i class="fas fa-leaf"></i> Kiriri Garden</h5>
                </div>

                <ul class="nav flex-column gap-2">
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="dashboard.php">
                            <i class="fas fa-home"></i> Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active text-white" href="categories.php">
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
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-list"></i> Gestion des Catégories</h2>
                    <a href="add-category.php" class="btn btn-success">
                        <i class="fas fa-plus"></i> Ajouter une catégorie
                    </a>
                </div>

                <?php if (empty($categories)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Aucune catégorie trouvée. <a href="add-category.php">Créer la première catégorie</a>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($categories as $cat): ?>
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($cat['name']); ?></h5>
                                        <p class="card-text text-muted small"><?php echo htmlspecialchars($cat['description']); ?></p>
                                        <div class="btn-group" role="group">
                                            <a href="edit-category.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i> Modifier
                                            </a>
                                            <a href="delete-category.php?id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer la suppression?')">
                                                <i class="fas fa-trash"></i> Supprimer
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>