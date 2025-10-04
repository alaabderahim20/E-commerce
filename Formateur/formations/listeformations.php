
<?php

session_start();  // Démarre la session 

include "../../inclu/functions.php";

$categoriesFormations = getAllcategoriesFormations();

$formations =  getAllFormations();


if (!empty($_POST)) { 
 
    $formations = searchFormations($_POST ['search']);
  
  } 
  
  else{
  
    $formations =  getAllFormations();
  
  }


?>


<!doctype html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Liste des formations</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    
    <link rel="stylesheet" href="../../cssadmin/styleformation.css">
    <link rel="stylesheet" href="../../cssadmin/sidebar.css">
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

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


                    <li class="active">
                        <a href="#" > <img src="../../images-produits/online_education.png" alt="Formations" class="me-2" width="25" title="Formations">
                        Gestions des Formations
                        </a>
                    </li>

                    <li>
                        <a href="../participants/listesparticipants.php" > <img src="../../images-produits/participant.png" alt="Participants" class="me-2" width="25" title="Participants">
                        Listes des participants
                        </a>
                    </li>


                   

                    <li class="menu-item-has-children dropdown">
                        <a href="#" class="dropdown-toggle d-flex align-items-center" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <img src="../../images-produits/profile.png" alt="Profile" class="me-2" width="25" title="Profile">
                            <span>Profile</span>
                        </a>
                        <ul class="sub-menu children dropdown-menu">
                            <li>
                                <a href="../profile_formateur.php" class="d-flex align-items-center">
                                    <i class="fa-solid fa-user me-2" style="color: #f4f4f4;"></i>
                                    <span>Profile</span>
                                </a>
                            </li>
                            <li>
                                <a href="../déconnexionformateur.php" class="d-flex align-items-center">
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
                                    <img src="../../images-produits/formation.png" alt="Formations"  style="width:70px; height:70px; margin-right:10px;">
                                    Liste des Formations
                                </h4>

                                  

                                    <div class="d-flex align-items-center ">

                                    <!-- chercher formation -->

                                    <form class="d-flex align-items-center" action="" method="POST">
                    
                                        <input class="form-control me-2" type="search" placeholder="Chercher Formation ..." aria-label="Search" style="width: 200px; height: 38px;" name="search">
                                            <div>
                                                <button type="submit" name="btnSearch" class="btn ml-2" style="background-color: #00aaff; color: white;">Filtrer</button>
                                            </div>
                                    </form>

                                        <!-- Bouton Ajouter -->
                                        <button type="button" class="btn btn-outline-success rounded-pill border-2 px-4 py-1.8 d-flex align-items-center ml-2" data-toggle="modal" data-target="#exampleModal" style="font-family: 'Rubik', sans-serif;">
                                            <div class="ml-2">
                                                <i class="fa fa-check me-3"></i>
                                                Ajouter Formation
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
                                                text: "Formation Ajoutée Avec Succès",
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
                                                text: "Formation supprimée avec succès",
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
                                                text: "Formation Modifiée Avec Succès",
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
                                                text: "Cette Formation existe déjà",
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
                                                    <th>Titre</th>
                                                    <th>Détails</th>
                                                    <th>Prix</th>
                                                     <th>Durée</th>
                                                  

                                                    <th  style="text-align: start;">Action</th>
                                                  
                                                </tr>
                                            </thead>
                                            <tbody>
                                            
                                            <?php

                                                $i=0;


                                                foreach($formations as $index => $formation){
                                                    $i++;

                                                print ' <tr>

                                                            <td>'.$i.'</td>
                                                            <td>'.$formation['Titre_F'].'</td>
                                                            <td>'.$formation['Détails_F'].'</td>
                                                            <td>'.$formation['prix_F'].'  TND</td>
                                                            <td>'.$formation['durée_F'].'  Mois</td>
                                                            <td>
                                                                <div class="d-flex" style="gap: 10px; ">
                                                                    <a data-toggle="modal" data-target="#editModal'.$formation['Id_F'].'" title="Modifier" class="text-primary" style="cursor: pointer;">
                                                                        <i class="fa fa-pencil" style="color:rgb(27, 168, 238); border: 2px solid #66ccff; padding: 8px; border-radius: 5px;"></i>
                                                                    </a>
                                                                    <a onClick="return popUpDeleteFormation()" href="supprimer.php?Id_F='.$formation['Id_F'].'" title="Supprimer" class="text-danger" style="cursor: pointer;">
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

    <!-- Ajouter formation-->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center w-100" id="exampleModalLabel"> <i class="fa fa-plus-circle fa-3x" style="color: #58b6fd;"></i> <br> Ajouter Formation</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <form action="ajouter.php" id="addform" method="POST" enctype="multipart/form-data">

                <div class="form-groupe mb-3"> 
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <input name="Titre_F" type="text" id="TitreF" class="form-control" placeholder="Titre de Formation ..." />
                    </div>
                </div>

                <div class="form-groupe mb-3">
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <textarea name="Détails_F" id="DétailsF" class="form-control" placeholder="Détails de Formation ..."></textarea>
                    </div>
                </div>

                <div class="form-groupe mb-3"> 
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <input name="prix_F" type="number" id="prixF" class="form-control" placeholder="Prix de Formation ..." />
                    </div>
                </div>

                <div class="form-groupe mb-3"> 
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <input name="durée_F" type="number" id="duréeF" class="form-control" placeholder="Durée de Formation ..." />
                    </div>
                </div>


                <div class="form-group mb-3">
                    <div class="input-group" style="max-width: 300px;">
                        <label class="form-control bg-light pe-none">Choisir une image formation</label>
                        <label for="imageFormation" class="btn btn-primary">
                            <i class="bi bi-folder2-open" title="Open"></i>
                        </label>
                        <input type="file" class="form-control d-none" id="imageFormation" name="image_F">
                    </div>
                
                </div>

               <div class="form-groupe mb-3"> 
                    <select name="Id_CatégorieF" class="form-control">
                        <option value="" disabled selected> -- Choisir une Catégorie -- </option>
                        <?php foreach ($categoriesFormations as $index => $categoriesFormation) { 
                            if ($categoriesFormation['archivé'] == 1) { ?>
                                <option value="<?php echo $categoriesFormation['Id_CF']; ?>">
                                    <?php echo $categoriesFormation['Nom_CF']; ?>
                                </option>
                            <?php } 
                        } ?>
                    </select>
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


foreach($formations as $index => $formation){ ?>



<!-- Modifier formation-->
<div class="modal fade text-center w-100" id="editModal<?php echo $formation['Id_F']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center w-100" id="exampleModalLabel"><i class="fa fa-pencil-square-o fa-3x" style="color: #58b6fd;"></i> <br> Modifier Formation</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <form action="modifier.php" method="POST">

                <input type="hidden" value="<?php echo $formation['Id_F']; ?>" name="Id_F" />

                <div class="form-groupe mb-3" style="margin-left: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <label for="titreFormation" class="form-label" style="color: rgb(12, 152, 246); margin-bottom: 5px;">Titre de la formation :</label>
                        <input name="Titre_F" type="text" id="titreFormation" class="form-control" value="<?php echo $formation['Titre_F']; ?>" />
                    </div>
                </div>

                <div class="form-groupe mb-3" style="margin-left: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <label for="detailsFormation" class="form-label" style="color: rgb(12, 152, 246); margin-bottom: 5px;">Détails de la formation :</label>
                        <textarea name="Détails_F" id="detailsFormation" class="form-control"><?php echo $formation['Détails_F']; ?></textarea>
                    </div>
                </div>

                <div class="form-groupe mb-3" style="margin-left: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <label for="prixFormation" class="form-label" style="color: rgb(12, 152, 246); margin-bottom: 5px;">Prix de la formation :</label>
                        <input name="prix_F" type="number" id="prixFormation" class="form-control" value="<?php echo $formation['prix_F']; ?>" />
                    </div>
                </div>


                <div class="form-groupe mb-3" style="margin-left: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <label for="duréeFormation" class="form-label" style="color: rgb(12, 152, 246); margin-bottom: 5px;">Durée de la formation :</label>
                        <input name="durée_F" type="number" id="duréeFormation" class="form-control" value="<?php echo $formation['durée_F']; ?>" />
                    </div>
                </div>

                <div class="form-group mb-3" style="margin-left: 20px;">
                    <div class="input-group" style="max-width: 300px;">
                        <label class="form-control bg-light pe-none">Choisir une image Formation</label>
                        <label for="imageFormation" class="btn btn-primary">
                            <i class="bi bi-folder2-open" title="Open"></i>
                        </label>
                        <input type="file" class="form-control d-none" id="imageFormation" name="image_F">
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
      if ($('#TitreF').val() == "" &&  $('#DétailsF').val() == ""  &&  $('#PrixF').val() == "" &&  $('#duréeF').val() == ""  &&  $('#ImageF').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut remplir les champs ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }

      if ($('#TitreF').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut remplir le champs Titre ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }

      if ($('#DétailsF').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut remplir le champs Détails Formation ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }

      if ($('#PrixF').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut remplir le champs Prix ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }

       if ($('#duréeF').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut remplir le champs Durée ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }

      if ($('#ImageF').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut choisir un Image de Formation ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }
    })
</script>


<script>

function popUpDeleteFormation() {
    event.preventDefault(); // Empêche le lien de s'exécuter directement
    const lien = event.currentTarget.getAttribute('href');

    Swal.fire({
        title: 'Vous-Êtes sûr ?',
        text: `Vous Voulez supprimer cette formation`,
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

