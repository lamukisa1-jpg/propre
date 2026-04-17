<?php
require_once '../config/database.php';
require_once '../config/config.php';
requireAdmin();

$qr_url = SITE_URL;
$qr_image = 'https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=' . urlencode($qr_url);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code - Admin</title>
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
                        <a class="nav-link active text-white" href="qr-code.php">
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
                <h2 class="mb-4"><i class="fas fa-qrcode"></i> QR Code du Menu</h2>

                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="card text-center">
                            <div class="card-body p-5">
                                <h5 class="card-title mb-4">Partagez ce QR Code avec vos clients</h5>
                                <img src="<?php echo $qr_image; ?>" alt="QR Code" class="img-fluid" style="max-width: 400px;">
                                <p class="text-muted mt-4">URL: <small><?php echo $qr_url; ?></small></p>
                                <hr>
                                <div class="btn-group" role="group">
                                    <a href="<?php echo $qr_image; ?>" download="menu-qr-code.png" class="btn btn-success">
                                        <i class="fas fa-download"></i> Télécharger en PNG
                                    </a>
                                    <button type="button" class="btn btn-primary" onclick="printQR()">
                                        <i class="fas fa-print"></i> Imprimer
                                    </button>
                                    <button type="button" class="btn btn-info" onclick="copyToClipboard()">
                                        <i class="fas fa-copy"></i> Copier le lien
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info mt-4">
                            <strong><i class="fas fa-lightbulb"></i> Conseil:</strong> Imprimez ce QR Code et placez-le sur chaque table de votre restaurant pour que les clients accèdent facilement au menu!
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function printQR() {
            const printWindow = window.open('', '', 'height=400,width=400');
            printWindow.document.write('<img src="<?php echo $qr_image; ?>" style="width:100%;"/>');
            printWindow.document.close();
            printWindow.print();
        }

        function copyToClipboard() {
            const text = '<?php echo $qr_url; ?>';
            navigator.clipboard.writeText(text).then(() => {
                alert('Lien copié!');
            });
        }
    </script>
</body>
</html>