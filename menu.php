<?php
require_once 'config/database.php';
require_once 'config/config.php';

// Récupérer les catégories
$categories = $pdo->query('SELECT * FROM categories ORDER BY name ASC')->fetchAll();

// Récupérer les articles
$items = $pdo->query('SELECT * FROM items WHERE active = 1 ORDER BY category_id, name ASC')->fetchAll();

// Filtrer par catégorie si spécifiée
$selected_category = $_GET['category'] ?? 'all';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Kiriri Garden</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/modern.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background: linear-gradient(135deg, #1a3a1a 0%, #2d5016 100%); box-shadow: 0 4px 20px rgba(0,0,0,0.15);">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-leaf"></i> Kiriri Garden
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-3">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home"></i> Accueil
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="menu.php">
                            <i class="fas fa-book"></i> Menu
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero du Menu -->
    <section style="background: linear-gradient(135deg, #1a3a1a 0%, #2d5016 100%); color: white; padding: 80px 0; text-align: center;">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Notre Menu</h1>
            <p class="lead" style="opacity: 0.95; font-size: 1.2rem;">Découvrez nos délicieuses recettes préparées avec passion</p>
        </div>
    </section>

    <!-- Menu Principal -->
    <section class="py-5">
        <div class="container">
            <!-- Filtres Catégories -->
            <div class="mb-5">
                <div class="d-flex flex-wrap gap-2 justify-content-center">
                    <button class="btn filter-btn-all active" onclick="filterMenu('all')">
                        <i class="fas fa-th"></i> Tous les plats
                    </button>
                    <?php foreach ($categories as $cat): ?>
                        <button class="btn filter-btn" onclick="filterMenu(<?php echo $cat['id']; ?>)">
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Liste des Articles -->
            <div class="menu-container">
                <?php 
                $current_category = null;
                foreach ($items as $item): 
                    if ($current_category !== $item['category_id']): 
                        if ($current_category !== null): 
                            echo '</div>';
                        endif;
                        $current_category = $item['category_id'];
                        $category_name = '';
                        foreach ($categories as $cat) {
                            if ($cat['id'] == $current_category) {
                                $category_name = $cat['name'];
                                break;
                            }
                        }
                        ?>
                        <div class="category-section" data-category="<?php echo $current_category; ?>">
                            <h3 class="category-title">
                                <i class="fas fa-leaf"></i> <?php echo htmlspecialchars($category_name); ?>
                            </h3>
                            <div class="items-list">
                    <?php 
                    endif; 
                    ?>
                    
                    <div class="menu-item-modern" data-category="<?php echo $item['category_id']; ?>">
                        <div class="menu-item-content">
                            <div class="menu-item-left">
                                <h5 class="menu-item-title"><?php echo htmlspecialchars($item['name']); ?></h5>
                                <p class="menu-item-desc">
                                    <?php echo htmlspecialchars(substr($item['description'], 0, 100)); ?>
                                    <?php if (strlen($item['description']) > 100): ?>
                                        <span class="dots">...</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="menu-item-right">
                                <span class="menu-item-price"><?php echo number_format($item['price'], 2); ?> €</span>
                            </div>
                        </div>
                        <div class="menu-item-divider"></div>
                    </div>
                <?php 
                endforeach; 
                if ($current_category !== null): 
                    echo '</div></div>';
                endif; 
                ?>
            </div>

            <?php if (empty($items)): ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i> Aucun article disponible pour le moment.
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: linear-gradient(135deg, #1a3a1a 0%, #2d5016 100%); color: white; padding: 40px 0; text-align: center;">
        <div class="container">
            <p class="mb-2">&copy; 2026 Kiriri Garden - Tous droits réservés</p>
            <p style="opacity: 0.8;">Fait avec <i class="fas fa-heart" style="color: #6fba4f;"></i> pour vous</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function filterMenu(category) {
            // Mettre à jour les boutons
            document.querySelectorAll('.filter-btn, .filter-btn-all').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');

            // Filtrer les catégories
            document.querySelectorAll('.category-section').forEach(section => {
                if (category === 'all' || section.dataset.category == category) {
                    section.style.display = 'block';
                    section.style.animation = 'fadeIn 0.5s ease';
                } else {
                    section.style.display = 'none';
                }
            });
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </script>
</body>
</html>