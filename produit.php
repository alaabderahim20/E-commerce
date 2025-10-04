<?php
include "inclu/functions.php";

if (isset($_GET['id'])) {
    $produit = getProduitById($_GET['id']);
}

session_start();

$stocks = getStocks();
$categories = getAllcategories();
$produits = getAllProduits();

// Vérifier la quantité disponible
$quantite_disponible = 0;
$en_stock = false;
foreach ($stocks as $stock) {
    if ($stock['Id_produit'] == $produit['Id_p']) {
        $quantite_disponible = $stock['Quantité'];
        $en_stock = ($quantite_disponible > 0);
        break;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails Produit</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style1.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        .quantity-control.disabled {
            opacity: 0.5;
            pointer-events: none;
        }
        .quantity-control.disabled button {
            cursor: not-allowed;
        }
        .quantity-control.disabled input {
            background-color: #f8f9fa;
        }
        .btn-disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }
        .btn-plus-disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .btn-quantity {
            transition: all 0.3s ease;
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
                        <a class="nav-link"  href="accueil.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="Catégorieformations.php">Formations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Produits</a>
                    </li>
                   
                    <li class="nav-item">
                        <a class="nav-link" href="accueil.php/#contact">Contact</a>
                    </li>
                    
                    </ul> </div>


           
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
    <section class="py-5">
        <div class="container">
            <div class="row gx-5">
                <aside class="col-lg-6">
                    <div class="border rounded-4 mb-3 d-flex justify-content-center">
                        <a data-fslightbox="mygalley" class="rounded-4" target="_blank" data-type="image">
                            <img style="max-width: 100%; max-height: 100vh; margin: auto;" class="rounded-4 fit" src="images/<?php echo $produit['Image_p'] ?>" />
                        </a>
                    </div>
                    <div class="d-flex justify-content-center mb-3">
                        <?php for ($i = 0; $i < 3; $i++): ?>
                            <a data-fslightbox="mygalley" class="border mx-1 rounded-2" target="_blank" data-type="image">
                                <img width="60" height="60" class="rounded-2" src="images/<?php echo $produit['Image_p'] ?>" />
                            </a>
                        <?php endfor; ?>
                    </div>
                </aside>
                <main class="col-lg-6">
                    <div class="ps-lg-3">
                        <h4 class="title text-dark"><?php echo $produit['Nom_p'] ?></h4>
                        <div class="text-warning mb-1 me-2">
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fa fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="ms-1">4.5</span><br>
                        </div>
                        <div class="row mb-2 align-items-center" style="font-size: 1.25rem;">
                            <div class="col-9" style="margin-top: 17px; ">
                               <?php 
                                    if ($en_stock) {
                                        echo $quantite_disponible .' '. 'Pièce(s)' .' '.' <span style="background-color:rgb(220, 219, 219);color:rgb(8, 156, 104); padding: 3px 8px; border-radius: 20px; display: inline-block; color:rgb(8, 156, 104); font-weight: bold;">En stock</span> ';
                                    } else {
                                        echo '<span style="background-color: #ffcccc; padding: 3px 8px; border-radius: 20px; display: inline-block; color: #d9534f; font-weight: bold;">En rupture de stock</span>';
                                    }
                                ?>
                            </div>
                        </div>
                        <div class="mb-5"></div>
                        <p><?php echo $produit['Description_p']; ?></p>
                        <div class="row mb-5">
                            <dt class="col-3">Catégorie:</dt>
                            <dd class="col-9">
                                <?php 
                                    foreach ($categories as $categorie) {
                                        if ($categorie['Id_CP'] == $produit['Id_Catégorie']) {
                                            echo $categorie['Nom_CP'];
                                            break;
                                        }
                                    }
                                ?>
                            </dd>
                        </div>
                        <hr />
                        <!-- Sélecteur de quantité -->
                        <div class="col-md-4 col-6 mb-4">
                            <label class="mb-2 ms-1">Quantité</label>
                            <div class="d-flex align-items-center quantity-control <?= !$en_stock ? 'disabled' : '' ?>" style="width: 140px; height:38px;">
                                <button class="text-secondary btn-quantity" type="button" id="decrement" style="background-color: transparent; border-radius: 8px;" <?= !$en_stock ? 'disabled' : '' ?>>
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="text" id="quantityInput" class="form-control text-center border-0 shadow-none" value="1" style="width: 50px;" <?= !$en_stock ? 'disabled' : '' ?> max="<?= $quantite_disponible ?>" />
                                <button class="text-secondary btn-quantity" type="button" id="increment" style="background-color: transparent; border-radius: 8px;" <?= !$en_stock ? 'disabled' : '' ?>>
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <?php if ($en_stock): ?>
                                <form action="action/commander.php" method="POST" id="addToCartForm">
                                    <input type="hidden" name="Nom_p" value="<?php echo $produit['Nom_p']; ?>">
                                    <input type="hidden" name="Id_p" value="<?php echo $produit['Id_p']; ?>">
                                    <input type="hidden" name="quantité_CM" id="hiddenQuantity" value="1">
                                    <button class="btn btn-primary shadow-0" type="submit">
                                        <i class="me-1 fa fa-cart-shopping"></i> Ajouter au Panier
                                    </button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-primary shadow-0 btn-disabled" onclick="produitEnRupture()" type="button">
                                    <i class="me-1 fa fa-cart-shopping"></i> Ajouter au Panier
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </main>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const quantityInput = document.getElementById('quantityInput');
                const hiddenQuantity = document.getElementById('hiddenQuantity');
                const incrementBtn = document.getElementById('increment');
                const decrementBtn = document.getElementById('decrement');
                const enStock = <?= $en_stock ? 'true' : 'false' ?>;
                const quantiteDisponible = <?= $quantite_disponible ?>;

                if (enStock) {
                    const updateUI = () => {
                        const currentValue = parseInt(quantityInput.value) || 1;
                        hiddenQuantity.value = currentValue;

                        // Gestion du bouton +
                        if (currentValue >= quantiteDisponible) {
                            incrementBtn.classList.add('btn-plus-disabled');
                            incrementBtn.disabled = true;
                            quantityInput.value = quantiteDisponible; // Forcer la valeur max
                        } else {
                            incrementBtn.classList.remove('btn-plus-disabled');
                            incrementBtn.disabled = false;
                        }

                        // Gestion du bouton -
                        decrementBtn.disabled = currentValue <= 1;
                        decrementBtn.classList.toggle('btn-plus-disabled', currentValue <= 1);
                    };

                    incrementBtn.addEventListener('click', () => {
                        let currentValue = parseInt(quantityInput.value) || 1;
                        if (currentValue < quantiteDisponible) {
                            quantityInput.value = currentValue + 1;
                            updateUI();
                        }
                    });

                    decrementBtn.addEventListener('click', () => {
                        let currentValue = parseInt(quantityInput.value) || 1;
                        if (currentValue > 1) {
                            quantityInput.value = currentValue - 1;
                            updateUI();
                        }
                    });

                    quantityInput.addEventListener('input', () => {
                        quantityInput.value = quantityInput.value.replace(/[^0-9]/g, '');
                        
                        if (quantityInput.value === '' || parseInt(quantityInput.value) < 1) {
                            quantityInput.value = 1;
                        } else if (parseInt(quantityInput.value) > quantiteDisponible) {
                            quantityInput.value = quantiteDisponible;
                            Swal.fire({
                                icon: 'info',
                                title: 'Quantité maximale',
                                text: `Stock disponible: ${quantiteDisponible} pièces`,
                                confirmButtonText: 'OK',
                            });
                        }
                        updateUI();
                    });

                    // Initialisation
                    updateUI();
                }
            });

            function produitEnRupture() {
                Swal.fire({
                    icon: 'info',
                    title: 'Produit en rupture de stock',
                    text: 'Vous ne pouvez pas l\'ajouter au panier.',
                    confirmButtonText: 'OK',
                });
            }
        </script>
    </section>

    <footer class="footer-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-3 text-center text-md-start">
                    <a href="#">
                        <img src="images/logo.png" alt="Waialys Formation Logo" class="footer-logo">
                    </a>
                </div>
                <div class="col-md-6">
                    <ul class="nav justify-content-end footer-nav" style="font-weight: 550;">
                        <li class="nav-item">
                            <a class="nav-link" href="accueil.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Catégorieformations.php">Formations</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="Index.php">Produits</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="accueil.php/#contact">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div>
                <p class="slogan">Votre partenaire en formation qui vous <br> accompagne vers l'expertise.</p>
            </div>
            <div class="row align-items-center footer-bottom">
                <div class="col-md-6 text-center text-md-start">
                    <p class="copyright">© 2025 Waialys Tous les droits sont réservés.</p>
                </div>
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

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>