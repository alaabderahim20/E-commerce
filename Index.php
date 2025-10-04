<?php
session_start();
include "inclu/functions.php";

// Récupérer les stocks dès le début
$stocks = getStocks();

if (!empty($_POST)) { 
    $produits = searchProduits($_POST['search']);
} else {
    $produits = getAllProduits();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Produit</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style1.css">

    <style>
        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .card {
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .card-body {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .card .btn {
            width: 100%;
        }

        /* Bouton personnalisé avec dégradé */
        .btn-custom {
            background-image: linear-gradient(to right,rgb(10, 145, 217),rgb(55, 213, 245));
            color: white;
            border: none;
            transition: all 0.3s ease;
            font-weight: 500;
            border-radius: 5px;
            padding: 10px 16px;
            text-align: center;
            display: inline-block;
            text-decoration: none;
        }

        /* Effet au survol (hover) */
        .btn-custom:hover {
            background-image: linear-gradient(to right,rgb(13, 108, 233),rgb(126, 204, 245));
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        /* Style pour le statut de stock */
        .stock-status {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .in-stock {
            background-color: rgb(220, 219, 219);
            color: rgb(8, 156, 104);
        }

        .out-of-stock {
            background-color: #ffcccc;
            color: #d9534f;
        }
    </style>

</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <!-- Logo on the left -->
            <a class="navbar-brand" href="#">
                <img src="images/logo.png" alt="Waialys Formation Logo" class="navbar-logo">
            </a>

            <!-- Toggler button for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Centered navigation links -->
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav" style="font-weight: 550;">
                    <li class="nav-item">
                        <a class="nav-link" href="accueil.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="Catégorieformations.php">Formations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Produits</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="accueil.php/#contact">Contact</a>
                    </li>
                </ul>
            </div>

            <!-- Barre de recherche -->
            <form class="d-flex align-items-center" action="index.php" method="POST">
                <input class="form-control me-2" type="search" placeholder="Chercher Produit ..." aria-label="Search" style="width: 180px; height: 38px;" name="search">
                <div>
                    <button class="btn btn1-outline-light ms-auto me-5" type="submit"><i class="fa-solid fa-magnifying-glass fa-beat-fade"></i></button>
                </div>
            </form>

            <!-- Sign-up button on the right -->
            <div class="d-flex align-items-center">
                <a href="Client/connexion.php" class="bnt-connexion me-2">
                    <img src="images-produits/add.png" alt="Connecter" class="me-2" width="48" title="Connecter">
                </a>
                <a href="Client/inscription_client.php" class="btn btn-outline-light ms-auto me-2">S'inscrire</a>
            </div>
        </div>
    </nav>

    <!-- Fin Navbar -->

    <!-- Main Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left: Text and Buttons -->
                <div class="col-lg-6 text-center text-lg-start">
                    <h1 class="section-title">Équipement de <br> formation</h1>
                    <div class="d-flex justify-content-center justify-content-lg-start gap-3 mt-4">
                        <a href="#" class="btn btn-light">S'inscrire</a>
                        <a href="#" class="btn btn-outline-light">Voir plus</a>
                    </div>
                </div>
                <!-- Right: Image -->
                <div class="col-lg-6 text-center">
                    <div class="image-container">
                        <img src="images/image-page-produit.png" alt="Équipement de formation" class="hero-image">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container my-5">
        <div class="row g-4">
            <?php foreach($produits as $produit): 
                // Vérifier le stock pour ce produit
                $stockTrouve = false;
                $quantite_disponible = 0;
                foreach ($stocks as $stock) {
                    if ($stock['Id_produit'] == $produit['Id_p']) {
                        $stockTrouve = true;
                        $quantite_disponible = $stock['Quantité'];
                        break;
                    }
                }
            ?>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex">
                <div class="card w-100 h-100">
                    <img class="card-img-top" src="images/<?= $produit['Image_p'] ?>" alt="Image Produit">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= $produit['Nom_p'] ?></h5>
                        <!-- Afficher le statut du stock -->
                        <div class="mb-2">
                            <span class="stock-status <?= ($stockTrouve && $quantite_disponible > 0) ? 'in-stock' : 'out-of-stock' ?>">
                                <?= ($stockTrouve && $quantite_disponible > 0) ? 'En stock ('.$quantite_disponible.')' : 'Rupture de stock' ?>
                            </span>
                        </div>
                        <p class="card-text flex-grow-1">
                            <?= implode(' ', array_slice(explode(' ', $produit['Description_p']), 0, 10)) ?>
                            <?= str_word_count($produit['Description_p']) > 100 ? '...' : '' ?>
                        </p>
                        <a href="produit.php?id=<?= $produit['Id_p'] ?>" class="btn btn-custom mt-auto">Voir Plus</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-section">
        <div class="container">
            <!-- Top Row: Logo, Navigation Links -->
            <div class="row align-items-center">
                <!-- Logo on the left -->
                <div class="col-md-3 text-center text-md-start">
                    <a href="#">
                        <img src="images/logo.png" alt="Waialys Formation Logo" class="footer-logo">
                    </a>
                </div>
                <!-- Navigation Links (Centered) -->
                <div class="col-md-6">
                    <ul class="nav justify-content-end footer-nav" style="font-weight: 550;">
                        <li class="nav-item">
                            <a class="nav-link" href="accueil.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Catégorieformations.php">Formations</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Produits</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Slogan (Centered) -->
            <div>
                <p class="slogan">Votre partenaire en formation qui vous <br> accompagne vers l'expertise.</p>
            </div>

            <!-- Bottom Row: Copyright and Legal Links/Social Icons -->
            <div class="row align-items-center footer-bottom">
                <!-- Copyright on the left -->
                <div class="col-md-6 text-center text-md-start">
                    <p class="copyright">© 2025 Waialys Tous les droits sont réservés.</p>
                </div>
                <!-- Legal Links and Social Icons on the right -->
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="legal-link">Mentions Légales</a>
                    <a href="#" class="legal-link">CGV</a>
                    <div class="social-icons d-inline-block ms-2 text-md-end">
                        <a href="https://www.linkedin.com/company/waialys-formation/" class="social-icon linkedin"><i class="fa-brands fa-linkedin"></i></a>
                        <a href="https://www.facebook.com/WaialysFormation?locale=fr_FR" class="social-icon facebook"><i class="fa-brands fa-facebook"></i></a>
                        <a href="https://www.instagram.com/waialys_formation/" class="social-icon instagram"><i class="fa-brands fa-instagram"></i></a>
                        <a href="https://api.whatsapp.com/send?phone=%2B21622044645&context=ARDsaaIARDfoSFM698KJwQRYT9Qh2IVu-DKqgZsZ-CMkGMHpCCxmXtY0BkwJ0Ck2znWZiAAlDOxGH8-CkgKajlhyel8ZULSVGeU_BIaxEut7t8Ou5A0fupS9kEjOFUyslv8p9zssV5AE-CLpU0UBird1mg&source=FB_Page&app=facebook&entry_point=page_cta&fbclid=IwY2xjawJMa-xleHRuA2FlbQIxMAABHaqviOMUAO4iBTqJgsA524vLLAoRXUYWvz6WwgB1s9DBKwUYV-988KoCzw_aem_JLiltRK5a-QOGBGwgPqWrQ" class="social-icon whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>