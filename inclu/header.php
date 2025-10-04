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
                <a href="inscription.php" class="btn btn-outline-light ms-auto me-2">S'inscrire</a>
            </div>
    
        </div>
    </nav>

<!-- Fin Navbar -->