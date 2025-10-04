
<?php

session_start();  // Démarre la session 

include "../../inclu/functions.php";

$admins = getAlladmins();


if (!empty($_POST)) { 
 
    $admins = searchAdmins($_POST ['search']);
  
  } 
  
  else{
  
    $admins =  getAlladmins();
  
  }
  

?>


<!doctype html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Liste des admins</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="../../cssadmin/stylesuperadmin.css">
    <link rel="stylesheet" href="../../cssadmin/sidebar.css">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   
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
                        <a href="../dashboardAdmin.php"><img src="../../images-produits/tableau_bord.png" alt="Dashboard" class="me-2" width="25" title="Tableau de bord">
                        Tableau de bord
                        </a>
                    </li>

                    <li >
                        <a href="../catégorieProduits/liste.php" > <img src="../../images-produits/catégories.png" alt="Catégories Produits" class="me-2" width="25" title="Catégories Produits">
                        Gestions des Catégories Produits
                        </a>
                    </li>

                    <li>
                        <a href="../Produits/listeproduit.php"> <img src="../../images-produits/produits.png" alt="Produits" class="me-2" width="25" title="Produits">
                        Gestions des Produits
                        </a>
                    </li>


                    <li>
                        <a href="../catégorieformations/listecatégorieformations.php" > <img src="../../images-produits/catégorieformation.png" alt="Catégories Formations" class="me-2" width="25" title="Catégories Formations">
                        Gestions des Catégories Formations
                        </a>
                    </li>


                    <li>
                        <a href="#" > <img src="../../images-produits/online_education.png" alt="Formations" class="me-2" width="25" title="Formations">
                        Validé Formations
                        </a>
                    </li>

                    <li>
                        <a href="../clients/listeclient.php"> <img src="../../images-produits/client.png" alt="Clients" class="me-2" width="25" title="Clients">
                        Listes des Clients
                        </a>
                    </li>

                    <li>
                        <a href="../participants/listesparticipants.php" > <img src="../../images-produits/participant.png" alt="Participants" class="me-2" width="25" title="Participants">
                        Listes des participants
                        </a>
                    </li>

                    <li>
                        <a href="../paniers/listepanier.php"> <img src="../../images-produits/panier.png" alt="Paniers" class="me-2" width="25" title="Paniers">
                        Gestions des Paniers
                        </a>
                    </li>

                    <li>
                        <a href="../stocks/listestock.php" > <img src="../../images-produits/quantité.png" alt="Stocks" class="me-2" width="25" title="Stocks">
                        Gestion des Stocks
                        </a>
                    </li>

                    <li>
                        <a href="../formateur/listeformateur.php" > <img src="../../images-produits/formateur.png" alt="Formateurs" class="me-2" width="25" title="Formateurs">
                        Gestion des Formateurs
                        </a>
                    </li>

                    <li class="active">
                        <a href="#" > <img src="../../images-produits/admin.png" alt="Superadmin" class="me-2" width="25" title="SuperAdmin">
                        Gestion des Super Administrateur
                        </a>
                    </li>


                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle d-flex align-items-center" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img src="../../images-produits/profile.png" alt="Profile" class="me-2" width="25" title="Profile">
                            <span>Profile</span>
                        </a>
                        <ul class="sub-menu children dropdown-menu">
                            <li>
                                <a href="../profileAdmin.php" class="d-flex align-items-center">
                                    <i class="fa-solid fa-user me-2" style="color: #f4f4f4;"></i>
                                    <span>Profile</span>
                                </a>
                            </li>
                            <li>
                                <a href="../logout.php" class="d-flex align-items-center">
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
                    <a class="navbar-brand" href="#"><img src="../../images/logo_page_admin.PNG" alt="Logo"></a>
                    <a id="menuToggle" class="menutoggle"><i class="fa fa-bars"></i></a>
                </div>
            </div>
        </header>
        <!-- /#header -->
        <!-- Content -->
        <div class="content">
            <!-- Animated -->
            <div class="animated fadeIn">
               
                <div class="clearfix"></div>
                <!-- Orders -->
                <div class="orders">
                    <div class="row">
                        <div class="col-xl-11">
                            <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">

                                <h4 class="box-title mb-0 d-flex align-items-center">
                                    <img src="../../images-produits/superadmin.png" alt="SuperAdministrateur" style="width:70px; height:70px; margin-right:10px;">
                                    Liste des Super Administrateur
                                </h4>

                                    <h4 class="box-title mb-0"></h4>

                                    <div class="d-flex align-items-center ">
                                        <!-- chercher catégorie -->

                                    <form class="d-flex align-items-center" action="" method="POST">
                    
                                        <input class="form-control me-2" type="search" placeholder="Chercher super administrateur..." aria-label="Search" style="width: 270px; height: 38px;" name="search">
                                            <div>
                                                <button type="submit" name="btnSearch" class="btn ml-2" style="background-color: #00aaff; color: white;">Filtrer</button>
                                            </div>
                                    </form>

                                        <!-- Bouton Ajouter -->
                                        <button type="button" class="btn btn-outline-success rounded-pill border-2 px-4 py-1.8 d-flex align-items-center ml-2" data-toggle="modal" data-target="#exampleModal" style="font-family: 'Rubik', sans-serif;">
                                            <div class="ml-2">
                                                <i class="fa fa-check me-3"></i>
                                                Ajouter super administrateur
                                            </div>    
                                        </button>
                                    </div>
                                    
                                </div>
                            </div>

                            <?php
                                    if (isset($_GET['ajout']) && $_GET['ajout'] == "ok") {
                                        echo '
                                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                        <script>
                                            Swal.fire({
                                                title: "Succès",
                                                text: "Super Administrateur Ajoutée Avec Succès",
                                                icon: "success",
                                                showConfirmButton: false,
                                                timer: 3000
                                            });
                                        </script>
                                        ';
                                    }
                                    ?>


                                    <?php
                                    if (isset($_GET['delete']) && $_GET['delete'] == "ok") {
                                        echo '
                                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                        <script>
                                            Swal.fire({
                                                title: "Succès",
                                                text: "Super Administrateur supprimée avec succès",
                                                icon: "success",
                                                showConfirmButton: false,
                                                timer: 3000
                                            });
                                        </script>
                                        ';
                                    }
                                    ?>





                                    <?php
                                    if (isset($_GET['modifier']) && $_GET['modifier'] == "ok") {
                                        echo '
                                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                        <script>
                                            Swal.fire({
                                                title: "Succès",
                                                text: "Super Administrateur Modifiée Avec Succès",
                                                icon: "success",
                                                showConfirmButton: false,
                                                timer: 3000
                                            });
                                        </script>
                                        ';
                                    }
                                    ?>

                                    <?php
                                    if (isset($_GET['erreur']) && $_GET['erreur'] == "duplicate") {
                                        echo '
                                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                        <script>
                                            Swal.fire({
                                                title: "Erreur",
                                                text: "Cette Super Administrateur existe déjà",
                                                icon: "error",
                                                confirmButtonText: "OK"
                                                
                                            });
                                        </script>
                                        ';
                                    }
                                    ?>






                                <div class="card-body--">
                                    <div class="table-stats order-table ov-h">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th>Nombre</th>
                                                    <th>Nom</th>
                                                    <th>Email</th>
                                                    <th>Téléphone</th>
                                                    <th style="text-align: center;">Action</th>
                                                  
                                                </tr>
                                            </thead>
                                            <tbody>
                                            
                                            <?php

                                            $i=0;

                                                foreach($admins as $admin){
                                                    $i++;

                                                print ' <tr>

                                                            <td>'.$i.'</td>
                                                            <td>'.$admin['Nom_Ad'].'</td>
                                                            <td>'.$admin['Email_Ad'].'</td>
                                                            <td>'.$admin['Tel_Ad'].'</td>
                                                            
                                                            <td>
                                                                <div class="d-flex align-items-center" style="gap: 10px;">
                                                                    <a data-toggle="modal" data-target="#editModal'.$admin['Id_Ad'].'" title="Modifier" class="text-primary" style="cursor: pointer;">
                                                                        <i class="fa fa-pencil" style="color:rgb(27, 168, 238); border: 2px solid #66ccff; padding: 8px; border-radius: 5px;"></i>
                                                                    </a>
                                                                    <a color="red" onClick="return popUpDeleteadmin()" href="supprimer.php?Id_Ad='.$admin['Id_Ad'].'"  title ="Supprimer" class="text-danger" style="cursor: pointer;">
                                                                        <i class="fa fa-trash" style="color:rgb(250, 96, 96); border: 2px solid #ff6666; padding: 8px; border-radius: 5px;"></i>
                                                                    </a>

                                                                </div>
                                                            </td>
                                                        </tr>';


                                                }
                                                ?>      
                                               
                                            </tbody>
                                        </table>
                                    </div> <!-- /.table-stats -->
                                </div>
                            </div> <!-- /.card -->
                        </div>  

                    </div>
                </div>
                
                
            </div>
           
        </div>
    </div>


    <!-- Ajouter super admin-->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center w-100" id="exampleModalLabel"><i class="fa fa-plus-circle fa-3x" style="color: #58b6fd;"></i> <br> Ajouter Super Administrateur</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <form action="ajouter.php" id="addform" method="POST">
                                                

                <div class="form-groupe mb-3"> 
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <input name="Nom_Ad" type="text" id="NomAD" class="form-control" placeholder="Nom du super Administrateur ..." />
                    </div>
                </div>

                <div class="form-groupe mb-3">
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <input name="Email_Ad" type="email" id="EmailAD" class="form-control" placeholder="Email du super Administrateur ..." />
                    </div>
                </div>

                <div class="form-groupe mb-3"> 
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <input name="Tel_Ad" type="text" id="TelAD" class="form-control" placeholder="Numéro du téléphone du super Administrateur ..." />
                    </div>
                </div>

                <div class="form-groupe">
                    <div data-mdb-input-init class="form-outline flex-fill mb-0" style="position: relative;">
                        <input name="Mot_pass_Ad" type="password" id="MotpasseAD" class="form-control" placeholder="Mot de passe du super Administrateur ..." style="padding-right: 35px;" />
                        <i class="fa fa-eye password-toggle-icon" onclick="togglePassword('MotpasseAD')"></i>
                    </div>
                </div>

                <script>
                    function togglePassword(inputId) {
                        const passwordInput = document.getElementById(inputId);
                        const icon = passwordInput.nextElementSibling; // Sélectionne l'icône juste après l'input
                        
                        if (passwordInput.type === 'password') {
                            passwordInput.type = 'text';
                            icon.classList.replace('fa-eye', 'fa-eye-slash');
                        } else {
                            passwordInput.type = 'password';
                            icon.classList.replace('fa-eye-slash', 'fa-eye');
                        }
                    }
                </script>

                <style>
                    .password-toggle-icon {
                        position: absolute;
                        right: 10px;
                        top: 50%;
                        transform: translateY(-50%);
                        cursor: pointer;
                        color:rgb(12, 100, 188); /* Couleur grise discrète */
                        z-index: 10;
                    }
                    .password-toggle-icon:hover {
                        color:rgb(12, 100, 188); /* Couleur plus foncée au survol */
                    }
                </style>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Enregistrer</button>
                </div>
             </form>
         </div>
    </div>
</div>

<?php


foreach($admins as $index => $admin){ ?>



<!-- Modifierer super admin-->
<div class="modal fade" id="editModal<?php echo $admin['Id_Ad']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center w-100" id="exampleModalLabel"><i class="fa fa-pencil-square-o fa-3x" style="color: #58b6fd;"></i> <br> Modifier Super Administrateur</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <form action="modifier.php" method="POST">

                <input type="hidden" value="<?php echo $admin['Id_Ad']; ?>" name="Id_Ad" />

                <div class="form-groupe mb-3" style="margin-left: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <label for="nomsuperadmin" class="form-label" style="color: rgb(12, 152, 246); margin-bottom: 5px;">Nom du super administrateur :</label>
                        <input name="Nom_Ad" type="text" id="nomsuperadmin" class="form-control" value="<?php echo $admin['Nom_Ad']; ?>" placeholder="Nom du super administrateur ..." />
                    </div>
                </div>

                <div class="form-groupe mb-3" style="margin-left: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <label for="emailsuperadmin" class="form-label" style="color: rgb(12, 152, 246); margin-bottom: 5px;">Email du super administrateur :</label>
                        <input name="Email_Ad" type="email" id="emailsuperadmin" class="form-control" value="<?php echo $admin['Email_Ad']; ?>" placeholder="Email du super administrateur ..." />
                    </div>
                </div>

                <div class="form-groupe mb-3" style="margin-left: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <label for="telsuperadmin" class="form-label" style="color: rgb(12, 152, 246); margin-bottom: 5px;">Numéro du téléphone du super administrateur :</label>
                        <input name="Tel_Ad" type="text" id="telsuperadmin" class="form-control" value="<?php echo $admin['Tel_Ad']; ?>" placeholder="Numéro du téléphone du super administrateur ..." />
                    </div>
                </div>

      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Modifier</button>
      </div>
    </form>
    </div>
  </div>
</div>


<?php
}

?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
    <script src="../../js/main.js"></script>
      <!-- SweetAlert2 -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.all.min.js"></script>
  
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $('#addform').submit(function () {

      // Vérifie si le champ est vide
      if ($('#NomAD').val() == "" &&  $('#EmailAD').val() == "" &&  $('#TelAD').val() == "" &&  $('#MotpasseAD').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut remplir les champs ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }

      if ($('#NomAD').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut saisi un Nom du super administrateur ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }

      if ($('#EmailAD').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut saisi un Email du super administrateur ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }

       if ($('#TelAD').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut saisi un Numéro du téléphone du super administrateur ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }

       if ($('#MotpasseAD').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut saisi un Mot de passe du super administrateur ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }
    })


</script>

<script>

function popUpDeleteadmin() {
    event.preventDefault(); // Empêche le lien de s'exécuter directement
    const lien = event.currentTarget.getAttribute('href');

    Swal.fire({
        title: 'Vous-Êtes sûr ?',
        text: `Voulez allez supprimer cette super administrateur`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirection vers le lien de suppression
            window.location.href = lien;
        }
    });

    return false; // Toujours false pour bloquer le lien initial
}
</script>

</body>
</html>

