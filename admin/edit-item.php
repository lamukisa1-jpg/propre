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

if (!$item) {
    header('Location: items.php');
    exit;
}

// Récupérer les catégories
$categories = $pdo->query('SELECT * FROM categories ORDER BY name ASC')->fetchAll();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    $category_id = $_POST['category_id'] ?? '';
    $active = isset($_POST['active']) ? 1 : 0;
    $image = $item['image'];

    if ($name && $description && $price && $category_id) {
        // Upload new image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['image']['name'];
            $filetype = pathinfo($filename, PATHINFO_EXTENSION);

            if (in_array(strtolower($filetype), $allowed)) {
                // Delete old image
                if ($image && file_exists('../' . IMG_FOLDER . $image)) {
                    unlink('../' . IMG_FOLDER . $image);
                }

                $newname = uniqid() . '.' . $filetype;
                $target = '../' . IMG_FOLDER . $newname;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $image = $newname;
                }
            }
        }

        $stmt = $pdo->prepare('
            UPDATE items 
            SET name = ?, description = ?, price = ?, category_id = ?, image = ?, active = ?
            WHERE id = ?
        ');
        
        if ($stmt->execute([$name, $description, $price, $category_id, $image, $active, $item_id])) {
            $success = 'Article modifié avec succès!';
            // Refresh item data
            $stmt = $pdo->prepare('SELECT * FROM items WHERE id = ? LIMIT 1');
            $stmt->execute([$item_id]);
            $item = $stmt->fetch();
        } else {
            $error = 'Erreur lors de la modification de l\'article';
        }
    } else {
        $error = 'Veuillez remplir tous les champs obligatoires!';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Article - Admin</title>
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
                <a href="items.php" class="btn btn-secondary mb-3">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>

                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0"><i class="fas fa-edit"></i> Modifier: <?php echo htmlspecialchars($item['name']); ?></h4>
                    </div>

                    <div class="card-body p-4">
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label">Nom de l'article</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($item['name']); ?>" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="category_id" class="form-label">Catégorie</label>
                                    <select class="form-select" id="category_id" name="category_id" required>
                                        <option value="">-- Sélectionner une catégorie --</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?php echo $cat['id']; ?>" <?php echo ($cat['id'] == $item['category_id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($cat['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="price" class="form-label">Prix (€)</label>
                                    <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($item['price']); ?>" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="image" class="form-label">Changer l'image</label>
                                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                    <?php if ($item['image']): ?>
                                        <small class="text-muted d-block mt-2">Image actuelle: <img src="../<?php echo IMG_FOLDER . htmlspecialchars($item['image']); ?>" style="width: 80px; height: 60px; object-fit: cover; border-radius: 5px;"></small>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4" required><?php echo htmlspecialchars($item['description']); ?></textarea>
                            </div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="active" name="active" <?php echo ($item['active']) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="active">
                                    Actif (visible pour les clients)
                                </label>
                            </div>

                            <button type="submit" class="btn btn-info text-white">
                                <i class="fas fa-save"></i> Mettre à jour l'article
                            </button>
                        </form>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>