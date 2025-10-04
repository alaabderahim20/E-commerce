<?php
session_start();  // Démarre la session

include "../../inclu/functions.php";

// Récupération de toutes les catégories par défaut
$categoriesFormations = getAllcategoriesFormations();

if (isset($_POST['btnSearch']) && !empty($_POST['search'])) {
    if ($_POST['search'] == "Tous") {
        $categoriesFormations = getAllcategoriesFormations();
    } else {
        $categoriesFormations = searchCatégorieformations($_POST['search']);
    }
}
?>


<!doctype html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Liste des catégorie Formations</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="../../cssadmin/stylecatégorie.css">
    <link rel="stylesheet" href="../../cssadmin/sidebar.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
   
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

                    <li>
                        <a href="../catégorieProduits/liste.php" > <img src="../../images-produits/catégories.png" alt="Catégories Produits" class="me-2" width="25" title="Catégories Produits">
                        Gestions des Catégories Produits
                        </a>
                    </li>

                    <li>
                        <a href="../Produits/listeproduit.php"> <img src="../../images-produits/produits.png" alt="Produits" class="me-2" width="25" title="Produits">
                        Gestions des Produits
                        </a>
                    </li>

                    <li class="active">
                        <a href="#" > <img src="../../images-produits/catégorieformation.png" alt="Catégories Formations" class="me-2" width="25" title="Catégories Formations">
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
                        Gestions des Stocks
                        </a>
                    </li>


                    <li>
                        <a href="../formateur/listeformateur.php" > <img src="../../images-produits/formateur.png" alt="Formateurs" class="me-2" width="25" title="Formateurs">
                        Gestion des Formateurs
                        </a>
                    </li>

                     <li>
                        <a href="../superadmin/listesuperadmin.php" > <img src="../../images-produits/admin.png" alt="Superadmin" class="me-2" width="25" title="SuperAdmin">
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
                                    <img src="../../images-produits/catégorie.png" alt="Catégories" style="width:70px; height:70px; margin-right:10px;">
                                    Liste des catégories Formations
                                </h4>

                                    <h4 class="box-title mb-0"></h4>

                                    <div class="d-flex align-items-center ">
                                        <!-- chercher catégorie -->
                                   <form class="d-flex align-items-center gap-2" action="" method="POST">
                                        <select class="form-select border-2 py-2 px-3 rounded me-2" name="search" 
                                                style="width: 220px; height: 42px; border-color: #ddd;">
                                            <option value="">-- Choisir un statut --</option>
                                            <option value="Tous">Tous</option>
                                            <option value="actif">Actif</option>
                                            <option value="archivé">Archivé</option>
                                        </select>
                                        <button type="submit" name="btnSearch" class="btn ml-2 "
                                                class="btn text-white py-2 px-3 rounded"
                                                style="background-color: #00aaff; height: 42px;">
                                            Filtrer
                                        </button>
                                    </form>



                                        <!-- Bouton Ajouter -->
                                        <button type="button" class="btn btn-outline-success rounded-pill border-2 px-4 py-1.8 d-flex align-items-center ml-2" data-toggle="modal" data-target="#exampleModal" style="font-family: 'Rubik', sans-serif;">
                                            <div class="ml-2">
                                                <i class="fa fa-check me-3"></i>
                                                Ajouter Catégorie Formation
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
                                                text: "Catégorie Ajoutée Avec Succès",
                                                icon: "success",
                                                showConfirmButton: false,
                                                timer: 3000
                                            });
                                        </script>
                                        ';
                                    }
                                    ?>

                                    <?php
                                   if (isset($_GET['archive']) && $_GET['archive'] == "ok") {
                                        echo '
                                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                        <script>
                                            Swal.fire({
                                                title: "Archivé",
                                                text: "Catégorie archivée avec succès",
                                                icon: "success",
                                                showConfirmButton: false,
                                                timer: 3000
                                            });
                                        </script>
                                        ';
                                    }

                                    if (isset($_GET['rearchive']) && $_GET['rearchive'] == "ok") {
                                        echo '
                                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                        <script>
                                            Swal.fire({
                                                title: "Réarchivé",
                                                text: "Catégorie réactivée avec succès",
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
                                                text: "Catégorie Modifiée Avec Succès",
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
                                                text: "Cette catégorie existe déjà",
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
                                                    <th>Description</th>
                                                    <th>Statut</th>
                                                    <th style="text-align: center;">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            
                                            <?php
                                            $i=0;
                                                foreach($categoriesFormations as $categorie){
                                                    $i++;
                                               print ' <tr>
                                                        <td>'.$i.'</td>
                                                        <td>'.$categorie['Nom_CF'].'</td>
                                                        <td>'.$categorie['Description_CF'].'</td>
                                                        <td>'.$categorie['statut'].'</td>

                                                        <td>
                                                            <div class="d-flex align-items-center" style="gap: 10px;">';
                                                                if($categorie['statut'] == "Archiver") {
                                                                    print '<a onClick="return popUpRearchiveCategorie()" href="rearchiver.php?Id_CF='.$categorie['Id_CF'].'" title="Réarchiver" class="text-success" style="cursor: pointer;">
                                                                        <i class="fa fa-undo" style="color:green; border: 2px solid green; padding: 8px; border-radius: 5px;"></i>
                                                                    </a>';
                                                                } else {
                                                                    print '<a data-toggle="modal" data-target="#editModal'.$categorie['Id_CF'].'" title="Modifier" class="text-primary" style="cursor: pointer;">
                                                                        <i class="fa fa-pencil" style="color:rgb(27, 168, 238); border: 2px solid #66ccff; padding: 8px; border-radius: 5px;"></i>
                                                                    </a>
                                                                    <a onClick="return popUpArchiveCategorie()" href="archive.php?Id_CF='.$categorie['Id_CF'].'" title="Archiver" class="text-warning" style="cursor: pointer;">
                                                                        <i class="fa fa-archive" style="color:orange; border: 2px solid orange; padding: 8px; border-radius: 5px;"></i>
                                                                    </a>';
                                                                }
                                                            print '</div>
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

    <!-- Ajouter catégorie-->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center w-100" id="exampleModalLabel"><i class="fa fa-plus-circle fa-3x" style="color: #58b6fd;"></i> <br> Ajouter Catégorie Formation</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <form action="ajouter.php" id="addform" method="POST">
                <div class="form-groupe mb-3"> 
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <input name="Nom_CF" type="text" id="NomCF" class="form-control" placeholder="Nom de catégorie ..." />
                    </div>
                </div>

                <div class="form-groupe">
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <textarea name="Description_CF" id="DescriptionCF" class="form-control" placeholder="Description de catégorie ..."></textarea>
                    </div>
                </div>

                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Enregistrer</button>
                </div>
             </form>
         </div>
    </div>
</div>

<?php
foreach($categoriesFormations as $index => $categorie){ ?>

<!-- Modifierer catégorie-->
<div class="modal fade" id="editModal<?php echo $categorie['Id_CF']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center w-100" id="exampleModalLabel"><i class="fa fa-pencil-square-o fa-3x" style="color: #58b6fd;"></i> <br> Modifier Catégorie << <?php echo $categorie['Nom_CF']; ?> >> </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <form action="modifier.php" method="POST">

                <input type="hidden" value="<?php echo $categorie['Id_CF']; ?>" name="Id_CF" />

                <div class="form-groupe mb-3" style="margin-left: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <label for="nomCategorie" class="form-label" style="color: rgb(12, 152, 246); margin-bottom: 5px;">Nom de catégorie formation :</label>
                        <input name="Nom_CF" type="text" id="nomCategorie" class="form-control" value="<?php echo $categorie['Nom_CF']; ?>" placeholder="Nom de catégorie ..." />
                    </div>
                </div>

                <div class="form-groupe mb-3" style="margin-left: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <label for="descriptionCategorie" class="form-label" style="color: rgb(12, 152, 246); margin-bottom: 5px;">Description de catégorie formation :</label>
                        <textarea name="Description_CF" id="descriptionCategorie" class="form-control" placeholder="Description de catégorie ..."><?php echo $categorie['Description_CF']; ?></textarea>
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
            if ($('#NomCF').val() == "" &&  $('#DescriptionCF').val() == "") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Champ requis',
                    text: 'Il faut remplir les champs ...',
                    confirmButtonText: 'OK',
                });
                return false; // Empêche l'envoi
            }

            if ($('#NomCF').val() == "") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Champ requis',
                    text: 'Il faut remplir le champs Nom du catégorie du formation ...',
                    confirmButtonText: 'OK',
                });
                return false;
            }

            if ($('#DescriptionCF').val() == "") {
                Swal.fire({
                    icon: 'warning',
                    title: 'Champ requis',
                    text: 'Il faut remplir le champs Description du catégorie du formation...',
                    confirmButtonText: 'OK',
                });
                return false;
            }
        });

        function popUpArchiveCategorie() {
            event.preventDefault(); // Empêche le lien de se déclencher immédiatement
            const lien = event.currentTarget.getAttribute('href');

            Swal.fire({
                title: 'Archiver la catégorie ?',
                text: 'Cette action va archiver la catégorie, elle ne sera plus visible mais conservée.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ffa500',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Oui, archiver',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = lien;
                }
            });

            return false;
        }

        function popUpRearchiveCategorie() {
            event.preventDefault(); // Empêche le lien de se déclencher immédiatement
            const lien = event.currentTarget.getAttribute('href');

            Swal.fire({
                title: 'Réarchiver la catégorie ?',
                text: 'Cette action va restaurer la catégorie et elle sera à nouveau visible.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Oui, réarchiver',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = lien;
                }
            });

            return false;
        }
    </script>
</body>
</html>