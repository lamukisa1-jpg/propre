<?php
require_once 'config/database.php';
require_once 'config/config.php';

// Récupérer les catégories
$categories = $pdo->query('
    SELECT c.*, COUNT(i.id) as items_count 
    FROM categories c 
    LEFT JOIN items i ON i.category_id = c.id AND i.active = 1 
    GROUP BY c.id 
    ORDER BY c.name ASC
')->fetchAll();

// Récupérer tous les articles actifs
$items = $pdo->query('
    SELECT * FROM items 
    WHERE active = 1 
    ORDER BY category_id, name ASC
')->fetchAll();

// Grouper par catégorie
$items_by_category = [];
foreach ($items as $item) {
    $items_by_category[$item['category_id']][] = $item;
}

// Diviser les catégories en deux colonnes
$total_categories = count($categories);
$categories_per_column = ceil($total_categories / 2);
$left_categories = array_slice($categories, 0, $categories_per_column);
$right_categories = array_slice($categories, $categories_per_column);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - BYAMS Restaurant</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Courier New', monospace;
            background: #f5f5f5;
            padding: 20px;
        }

        .menu-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        /* En-tête du menu */
        .menu-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #000;
        }

        .menu-header h1 {
            font-size: 28px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .menu-header p {
            margin-top: 10px;
            font-size: 14px;
            color: #666;
        }

        /* Layout à deux colonnes */
        .two-columns {
            display: flex;
            gap: 40px;
            margin-bottom: 30px;
        }

        .column {
            flex: 1;
        }

        .category {
            margin-bottom: 30px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .category-title {
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 15px;
            text-transform: uppercase;
            border-bottom: 2px solid #000;
            display: inline-block;
            padding-bottom: 5px;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin: 8px 0;
            font-size: 14px;
        }

        .item-name {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 200px;
        }

        .dots {
            flex: 1;
            border-bottom: 1px dotted #000;
            margin: 0 5px;
            height: 1em;
        }

        .item-price {
            white-space: nowrap;
            font-weight: bold;
        }

        hr {
            margin: 15px 0;
            border: none;
            border-top: 1px dashed #ccc;
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 12px;
        }

        .footer .social-links {
            margin-top: 10px;
        }

        .footer a {
            color: #333;
            text-decoration: none;
            margin: 0 10px;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .two-columns {
                flex-direction: column;
                gap: 0;
            }
            
            .menu-container {
                padding: 15px;
            }
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            .menu-container {
                box-shadow: none;
                padding: 20px;
                max-width: 100%;
            }
            .footer a {
                color: #000;
            }
        }
    </style>
</head>
<body>
    <div class="menu-container">
        <!-- En-tête du menu -->
        <div class="menu-header">
            <h1>bYAMSE Menu</h1>
            <p>Découvrez nos spécialités</p>
        </div>

        <!-- Deux colonnes -->
        <div class="two-columns">
            <!-- Colonne gauche -->
            <div class="column">
                <?php foreach ($left_categories as $category): ?>
                    <?php if (isset($items_by_category[$category['id']])): ?>
                        <div class="category">
                            <div class="category-title">
                                <?php echo strtoupper(htmlspecialchars($category['name'])); ?>
                            </div>
                            <?php foreach ($items_by_category[$category['id']] as $item): ?>
                                <div class="item-row">
                                    <span class="item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                                    <span class="dots"></span>
                                    <span class="item-price"><?php echo number_format($item['price'], 0); ?> fc</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>

            <!-- Colonne droite -->
            <div class="column">
                <?php foreach ($right_categories as $category): ?>
                    <?php if (isset($items_by_category[$category['id']])): ?>
                        <div class="category">
                            <div class="category-title">
                                <?php echo strtoupper(htmlspecialchars($category['name'])); ?>
                            </div>
                            <?php foreach ($items_by_category[$category['id']] as $item): ?>
                                <div class="item-row">
                                    <span class="item-name"><?php echo htmlspecialchars($item['name']); ?></span>
                                    <span class="dots"></span>
                                    <span class="item-price"><?php echo number_format($item['price'], 0); ?> fc</span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 BYAMS - Restaurant & Bar</p>
            <div class="social-links">
                <a href="#" target="_blank">📱 Instagram</a>
                <a href="#" target="_blank">👍 Facebook</a>
                <a href="admin/login.php">🔒 espace byams menu</a>
            </div>
        </div>
    </footer>
</body>
</html>