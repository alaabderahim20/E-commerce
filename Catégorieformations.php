<?php

session_start();


include "inclu/functions.php";

 $categoriesFormations =  getAllcategoriesFormations();

if (!empty($_POST)) { 
  $categoriesFormations = searchCatégorieformations($_POST['search']);
} else {
  $categoriesFormations = getAllcategoriesFormations();
}


?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Catégorie formations</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  
    <link rel="stylesheet" href="css/style1.css">

    <style>
    .bg-gradient {
    background-image: linear-gradient(to right,rgb(10, 145, 217),rgb(55, 213, 245)); /* Dégradé bleu */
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
    
    .bg-gradient:hover {
        background-image: linear-gradient(to right,rgb(13, 108, 233),rgb(126, 204, 245)); /* Dégradé plus foncé */
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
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
                        <a class="nav-link" href="#">Formations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Produits</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                    
                    </ul> </div>


           
            <!-- Barre de recherche -->
              
               



             <!-- Sign-up button on the right -->
        
            <div class="d-flex align-items-center">
                <a href="Participant/connexionparticipant.php" class="bnt-connexion me-2">
                    <img src="images-produits/add.png" alt="Connecter" class="me-2" width="48" title="Connecter">  
                </a>
                <a href="Participant/inscription_participant.php" class="btn btn-outline-light ms-auto me-2">S'inscrire</a>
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
                   
                    <h1 class="section-title">Développez Vos Compétences <br> avec Nos Formations</h1>
                    <div class="d-flex justify-content-center justify-content-lg-start gap-3 mt-4">
                        <a href="#" class="btn btn-light">S'inscrire</a>
                        <a href="#" class="btn btn-outline-light">Voir plus</a>
                    </div>
                </div>
                <!-- Right: Image -->
               <div class="col-lg-6 text-center">
                    <div class="image-container">
                        <img 
                            src="images/7.jpg" 
                            alt="Nos formations" 
                            class="hero-image" 
                            style="height: 520px;  border-radius: 170px;"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

<div class="container text-center my-5" style="background-color: #f8f9fa; border-radius: 10px; padding: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">

    <div class="mb-5">
        <h2 style="color: #2c3e50;">Nos Catégories de Formations</h2>
        <p style="color: #7f8c8d;">Explorez nos différentes catégories de formations professionnelles adaptées à vos besoins.</p>
    </div>

    <form class="d-flex justify-content-center align-items-center" action="" method="POST">
        <input class="form-control me-2" type="search" 
               placeholder="Trouver une catégorie de formation ..." 
               aria-label="search" 
               style="width: 410px; height: 37px; border-color: #3498db;"
               name="search">
        <button class="btn" type="submit" style="background-color: #3498db; color: white; border: none; height: 37px;">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
    </form>

</div>

             


  <div class="produit">
    <div class="row col-12">

    <?php if (!empty($categoriesFormations)): ?>
    <div class="row g-4 mb-5"> <!-- Ajout de mb-5 pour le margin-bottom -->
        <?php foreach($categoriesFormations as $categorie): ?>
            <div class="col-md-6 col-lg-4 col-xl-3 mb-4"> <!-- Ajout de mb-4 pour chaque carte -->
                <div class="card h-100 shadow-sm"> <!-- Ajout de shadow-sm pour une légère ombre -->
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($categorie['Nom_CF']) ?></h5>
                        <p class="card-text flex-grow-1"><?= htmlspecialchars($categorie['Description_CF']) ?></p>
                        <div class="mt-auto">
                            <a href="formations.php?id=<?= $categorie['Id_CF'] ?>" 
                               class="btn btn-primary w-100 bg-gradient"> <!-- Classe bg-gradient ajoutée -->
                                Voir les formations
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="alert alert-info">Aucune catégorie de formation disponible pour le moment.</div>
<?php endif; ?>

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
                            <a class="nav-link" href="#">Formations</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="Index.php">Produits</a>
                        </li>
                       
                        <li class="nav-item">
                            <a class="nav-link" href="#">Contact</a>
                        </li>
                    </ul>
                </div>
              
            </div>

            <!-- Slogan (Centered) -->
            
                <div>
                    <p class="slogan">Votre partenaire en formation qui vous <br> accompagne vers l’expertise.</p>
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

  </body>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</html>