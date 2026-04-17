<?php
require_once '../config/database.php';
require_once '../config/config.php';
requireAdmin();

// Récupérer les articles avec leurs catégories
$items = $pdo->query('
    SELECT i.*, c.name as category_name 
    FROM items i 
    LEFT JOIN categories c ON i.category_id = c.id 
    ORDER BY i.created_at DESC
')->fetchAll();

// Récupérer les catégories pour le filtre
$categories = $pdo->query('SELECT * FROM categories ORDER BY name ASC')->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Articles - Admin</title>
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
                        <a class="nav-link text-white-50" href="dashboard.php">
                            <i class="fas fa-home"></i> Tableau de bord
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="categories.php">
                            <i class="fas fa-list"></i> Catégories
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active text-white" href="items.php">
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
                    <h2><i class="fas fa-utensils"></i> Gestion des Articles</h2>
                    <a href="add-item.php" class="btn btn-success">
                        <i class="fas fa-plus"></i> Ajouter un article
                    </a>
                </div>

                <?php if (empty($items)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Aucun article trouvé. <a href="add-item.php">Créer le premier article</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Image</th>
                                    <th>Nom</th>
                                    <th>Catégorie</th>
                                    <th>Prix</th>
                                    <th>Description</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td>
                                            <?php if ($item['image']): ?>
                                                <img src="../<?php echo IMG_FOLDER . htmlspecialchars($item['image']); ?>" 
                                                     alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                                            <?php else: ?>
                                                <span class="badge bg-light text-dark">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?php echo htmlspecialchars($item['category_name'] ?? 'N/A'); ?>
                                            </span>
                                        </td>
                                        <td><strong><?php echo number_format($item['price'], 2); ?> €</strong></td>
                                        <td><?php echo htmlspecialchars(substr($item['description'], 0, 50)); ?>...</td>
                                        <td>
                                            <?php if ($item['active']): ?>
                                                <span class="badge bg-success">Actif</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inactif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="edit-item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i> Modifier
                                            </a>
                                            <a href="delete-item.php?id=<?php echo $item['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer la suppression?')">
                                                <i class="fas fa-trash"></i> Supprimer
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>