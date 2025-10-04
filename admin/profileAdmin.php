
<?php
session_start();

include "../inclu/functions.php";


// Vérifie si l'utilisateur est connecté en vérifiant si 'Nom_Cl' est défini dans la session
if (!isset($_SESSION['Nom_Ad'])) {  // Si 'Nom_Cl' n'est pas défini 
    
    header('location:login.php'); // redirige l'utilisateur vers la page de connexion
    
}

if (isset($_POST['btnEdit'])){

   if(EditAdmin($_POST)) { // Si la fonction editAdmin return (true) modifier les nouvels valeurs de la session

    $_SESSION['Nom_Ad'] = $_POST['Nom_Ad'];
    $_SESSION['Email_Ad'] = $_POST['Email_Ad'];
    $_SESSION['Tel_Ad'] = $_POST['Tel_Ad'];

   }

}

if (isset($_POST['btnMotp'])) {
    EditMotPasse($_POST);
}

?>

<!doctype html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Profile Administrateur</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    
    <link rel="stylesheet" href="../cssadmin/styleadmin.css">
    <link rel="stylesheet" href="../cssadmin/sidebar.css">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.css">
   
    <link href="https://fonts.googleapis.com/css2?family=Rubik&display=swap" rel="stylesheet">

</head>

<body>
    <!-- Left Panel -->
    <aside id="left-panel" class="left-panel">
        <nav class="navbar navbar-expand-sm navbar-default">
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">

                    <li>
                        <a href="dashboardAdmin.php"><img src="../images-produits/tableau_bord.png" alt="Dashboard" class="me-2" width="25" title="Tableau de bord">
                        Tableau de bord
                        </a>
                    </li>

                    <li>
                        <a href="catégorieProduits/liste.php" >  <img src="../images-produits/catégories.png" alt="Catégories Produits" class="me-2" width="25" title="Catégories Produits">
                        Gestions des Catégories Produits
                        </a>
                    </li>

                    <li>
                        <a href="produits/listeproduit.php"> <img src="../images-produits/produits.png" alt="Produits" class="me-2" width="25" title="Produits">
                        Gestions des Produits
                        </a>
                    </li>


                    <li>
                        <a href="catégorieformations/listecatégorieformations.php" > <img src="../images-produits/catégorieformation.png" alt="Catégories Formations" class="me-2" width="25" title="Catégories Formations">
                        Gestions des Catégories Formations
                        </a>
                    </li>

                    <li>
                        <a href="#" ><img src="../images-produits/online_education.png" alt="Formations" class="me-2" width="25" title="Formations">
                        Validé Formations
                        </a>
                    </li>

                    <li>
                        <a href="clients/listeclient.php">  <img src="../images-produits/client.png" alt="Clients" class="me-2" width="25" title="Clients">
                        Listes des Clients
                        </a>
                    </li>

                    <li>
                        <a href="participants/listesparticipants.php"> <img src="../images-produits/participant.png" alt="Participants" class="me-2" width="25" title="Participants">
                        Listes des participants 
                        </a>
                    </li>

                    <li>
                        <a href="paniers/listepanier.php">  <img src="../images-produits/panier.png" alt="Paniers" class="me-2" width="25" title="Paniers">
                        Gestions des Paniers
                        </a>
                    </li>

                    <li>
                        <a href="stocks/listestock.php" > <img src="../images-produits/quantité.png" alt="Stocks" class="me-2" width="25" title="Stocks">
                        Gestions des Stocks
                        </a>
                    </li>


                     <li>
                        <a href="superadmin/listesuperadmin.php" > <img src="../images-produits/admin.png" alt="Superadmin" class="me-2" width="25" title="SuperAdmin">
                        Gestion des Super Administrateur
                        </a>
                    </li>

                    <li>
                        <a href="formateur/listeformateur.php" > <img src="../images-produits/formateur.png" alt="Formateurs" class="me-2" width="25" title="Formateurs">
                        Gestion des Formateurs
                        </a>
                    </li>

                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle d-flex align-items-center" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img src="../images-produits/profile.png" alt="Profile" class="me-2" width="25" title="Profile">
                            <span>Profile</span>
                        </a>
                        <ul class="sub-menu children dropdown-menu">
                            <li>
                                <a href="profileAdmin.php" class="d-flex align-items-center">
                                    <i class="fa-solid fa-user me-2" style="color: #f4f4f4;"></i>
                                    <span>Profile</span>
                                </a>
                            </li>
                            <li>
                                <a href="logout.php" class="d-flex align-items-center">
                                    <i class="fa-solid fa-right-from-bracket me-2" style="color: #ffffff;"></i>
                                    <span>Déconnexion</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div><!-- /.navbar-collapse -->
        </nav>
    </aside>
    <!-- /#left-panel -->
    <!-- Right Panel -->
    <div id="right-panel" class="right-panel">
        <!-- Header-->
        <header id="header" class="header">
            <div class="top-left">
                <div class="navbar-header">
                    <a class="navbar-brand" href="./"><img src="../images/logo_page_admin.PNG" alt="Logo"></a>
                    <a id="menuToggle" class="menutoggle"><i class="fa fa-bars"></i></a>
                </div>
            </div>
        </header>
        <!-- /#header -->
        
        
        <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 sidebar ms-3">
                <h4><?php echo $_SESSION['Nom_Ad']?></h4>
                <p>Administrateur Waialys-Formation</p>
                <div class="social-icons">
                    <a href="https://www.linkedin.com/company/waialys-formation/" class="social-icon linkedin"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="https://www.facebook.com/WaialysFormation?locale=fr_FR" class="social-icon facebook"><i class="fa-brands fa-facebook"></i></a>
                    <a href="https://www.instagram.com/waialys_formation/" class="social-icon instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://api.whatsapp.com/send?phone=%2B21622044645&context=ARDsaaIARDfoSFM698KJwQRYT9Qh2IVu-DKqgZsZ-CMkGMHpCCxmXtY0BkwJ0Ck2znWZiAAlDOxGH8-CkgKajlhyel8ZULSVGeU_BIaxEut7t8Ou5A0fupS9kEjOFUyslv8p9zssV5AE-CLpU0UBird1mg&source=FB_Page&app=facebook&entry_point=page_cta&fbclid=IwY2xjawJMa-xleHRuA2FlbQIxMAABHaqviOMUAO4iBTqJgsA524vLLAoRXUYWvz6WwgB1s9DBKwUYV-988KoCzw_aem_JLiltRK5a-QOGBGwgPqWrQ" class="social-icon whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <div class="main-content">

                    <!-- Navigation Tabs -->
                    <ul class="nav nav-tabs">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" aria-current="page">
                                <i class="fa fa-user-shield text-primary mr-1"></i>
                                <span style="color:rgb(77, 163, 255);">Profile</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a data-toggle="modal" data-target="#profileEdit" class="nav-link" aria-current="page" style="cursor: pointer;">
                                <i class="fa fa-user-cog text-primary mr-1"></i>
                                <span style="color: rgb(126, 197, 248);">Changer Profile</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a data-toggle="modal" data-target="#mot_de_passe_Edit" class="nav-link" aria-current="page" style="cursor: pointer;">
                                <i class="fa fa-unlock-alt text-primary mr-1"></i>
                                <span style="color: rgb(126, 197, 248);">Changer mot de passe</span>
                            </a>
                        </li>

                      

                    </ul>

                    <!-- Profile Details -->
                    <div class="profile-details">
                        <h5>Détails Profile</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Nom</strong><br><?php echo $_SESSION['Nom_Ad']?></p>
                                <p><strong>Société</strong><br>Waialys Formation</p>
                                <p><strong>Rôle</strong><br>Administrateur</p>
                               
                            </div>
                            <div class="col-md-6">
                                <p><strong>Téléphone</strong><br><?php echo $_SESSION['Tel_Ad']?></p>
                                <p><strong>Email</strong><br><?php echo $_SESSION['Email_Ad']?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>
    
    <!-- Changer profile-->
<div class="modal fade" id="profileEdit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center" id="exampleModalLabel"> <i class="fa fa-hand fa-3x" style="color: #58b6fd;"></i> <br> Modifier Vos Profile</i></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">

            <input type="hidden" value="<?php echo $_SESSION['Id_Ad']?>" name="Id_Ad">

            <div class="form-groupe mb-3"> 
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <input name="Nom_Ad" type="text" value="<?php echo $_SESSION['Nom_Ad']?>" class="form-control" />
                    </div>
            </div>

            <div class="form-groupe mb-3">
                <div data-mdb-input-init class="form-outline flex-fill mb-0">
                    <input name="Email_Ad" type="email" value="<?php echo $_SESSION['Email_Ad']?>" class="form-control" />
                </div>
            </div>

            <div class="form-groupe">
                <div data-mdb-input-init class="form-outline flex-fill mb-0">
                    <input name="Tel_Ad" type="text" value="<?php echo $_SESSION['Tel_Ad']?>" class="form-control" />
                </div>
            </div>

      </div>
      <div class="modal-footer">
        <button type="submit" name="btnEdit" class="btn btn-success">Comfirmer</button>
      </div>
    </form>
    </div>
  </div>
</div>

    <!-- Fin changer profile -->

    <!-- changer mot de passe -->

    <div class="modal fade" id="mot_de_passe_Edit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center" id="exampleModalLabel"> <i class="fa fa-key fa-3x" style="color: #58b6fd;"></i> <br> Changer mot de passe</i></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <form action=" <?php $_SERVER['PHP_SELF']; ?> " method="POST">

            <input type="hidden" value="<?php echo $_SESSION['Id_Ad']?>" name="Id_Ad">

            <div class="form-groupe mb-3"> 
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <input name="Mot_pass_Ad" type="password" value="" class="form-control" placeholder="Ancien mot de passe"/>
                    </div>
            </div>

            <div class="form-groupe mb-3">
                <div data-mdb-input-init class="form-outline flex-fill mb-0">
                    <input name="nouveau_mdp" type="password" value="" class="form-control" placeholder="Nouveau mot de passe"/>
                </div>
            </div>

            <div class="form-groupe">
                <div data-mdb-input-init class="form-outline flex-fill mb-0">
                    <input name="confirmer_mdp" type="password" value="" class="form-control" placeholder="Comfirmation du nouveau mot de passe" />
                </div>
            </div>

      </div>
      <div class="modal-footer">
        <button type="submit" name="btnMotp" class="btn btn-success">Comfirmer</button>
      </div>
    </form>
    </div>
  </div>
</div>

    <!-- Fin changer mot de passe -->



    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
    <script src="../js/main.js"></script>

    <!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php
// Vérifie si un message est défini dans la session
if (isset($_SESSION['alert_script'])) {
    // Affiche le message SweetAlert
    echo $_SESSION['alert_script'];
    unset($_SESSION['alert_script']); // Nettoie la session pour ne pas afficher à nouveau
}
?>


</body>
</html>
