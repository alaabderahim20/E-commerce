
<?php

session_start();  // Démarre la session 

include "../../inclu/functions.php";

$categories = getAllcategories();
$produits = getAllProduits();


if (!empty($_POST)) { 
 
  $produits = searchProduits($_POST ['search']);

} 

else{

  $produits =  getAllProduits();

}

?>


<!doctype html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Liste des produits</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    
    <link rel="stylesheet" href="../../cssadmin/styleproduit.css">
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

                    <li class="active">
                        <a href="#"> <img src="../../images-produits/produits.png" alt="Produits" class="me-2" width="25" title="Produits">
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

                    <li >
                        <a href="../clients/listeclient.php" > <img src="../../images-produits/client.png" alt="Clients" class="me-2" width="25" title="Clients">
                        Listes des Clients
                        </a>
                    </li>

                    <li>
                        <a href="../participants/listesparticipants.php" ><img src="../../images-produits/participant.png" alt="Participants" class="me-2" width="25" title="Participants">
                        Listes des participants
                        </a>
                    </li>


                    <li>
                        <a href="../paniers/listepanier.php">  <img src="../../images-produits/panier.png" alt="Paniers" class="me-2" width="25" title="Paniers">
                        Gestions des Paniers
                        </a>
                    </li>

                    <li>
                        <a href="../stocks/listestock.php" >  <img src="../../images-produits/quantité.png" alt="Stocks" class="me-2" width="25" title="Stocks">
                       Gestions des  Stocks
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
                                <div class="d-flex justify-content-between align-items-center ">
                                <h4 class="box-title mb-0 d-flex align-items-center">
                                    <img src="../../images-produits/produit.png"  alt="Ajouter produit" style="width:70px; height:70px; margin-right:10px;">
                                    Liste des produits
                                    
                                </h4>


                                <div class="d-flex align-items-center ">


                                    <!-- chercher produit -->

                                    <form id="voiceSearchForm" class="d-flex align-items-center" action="" method="POST">
                                            <!-- Champ de recherche utilisé pour le filtre -->
                                            <input class="form-control me-2" type="search" id="searchInput" placeholder="Chercher Produit ..." aria-label="Search" style="width: 180px; height: 38px;" name="search">

                                            <!-- Bouton filtrer -->
                                            <div>
                                                <button type="submit" name="btnSearch" class="btn ml-2" style="background-color: #00aaff; color: white;">Filtrer</button>
                                            </div>

                                            <!-- Bouton micro -->
                                            <button type="button" onclick="startVoiceRecognition()" title="Effectuer une recherche vocale" style="margin-left: 8px; background: none; border: none; cursor: pointer;">
                                                    <i class="fas fa-microphone" style="font-size: 20px; color: #007bff;"></i>
                                            </button>
                                    </form>

                                        <script>
                                        function startVoiceRecognition() {
                                            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

                                            if (!SpeechRecognition) {
                                                alert("La reconnaissance vocale n'est pas supportée par ce navigateur.");
                                                return;
                                            }

                                            const recognition = new SpeechRecognition();
                                            recognition.lang = 'fr-FR';
                                            recognition.interimResults = false;
                                            recognition.maxAlternatives = 1;

                                            // Afficher un indicateur visuel que l'écoute est active
                                            Swal.fire({
                                                title: 'Écoute en cours...',
                                                text: 'Parlez maintenant',
                                                icon: 'info',
                                                showConfirmButton: false,
                                                timer: 5000,
                                                timerProgressBar: true
                                            });


                                            recognition.start();

                                            recognition.onresult = (event) => {
                                                const voiceResult = event.results[0][0].transcript;

                                                // Injecte le résultat dans le champ de recherche (sans soumettre le formulaire)
                                                document.getElementById('searchInput').value = voiceResult;
                                            };

                                            recognition.onerror = (event) => {
                                                console.error('Erreur de reconnaissance vocale:', event.error);
                                            };
                                        }
                                        </script>


                                       
                                        

                                        <!-- Bouton Ajouter -->
                                        <button type="button" class="btn btn-outline-success rounded-pill border-2 px-4 py-1.8 d-flex align-items-center ml-2" data-toggle="modal" data-target="#exampleModal" style="font-family: 'Rubik', sans-serif;">
                                            <div class="ml-2">
                                                <i class="fa fa-check me-3"></i>
                                                Ajouter Produit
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
                                                text: "Produit Ajoutée Avec Succès",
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
                                                text: "Produit supprimée avec succès",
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
                                                text: "Produit Modifiée Avec Succès",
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
                                                text: "Cette Produit existe déjà",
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
                                                    <th>Prix</th>
                                                    <th>TVA</th>
                                                  

                                                    <th style="text-align: center;">Action</th>
                                                  
                                                </tr>
                                            </thead>
                                            <tbody>
                                            
                                            <?php

                                                $i=0;


                                                foreach($produits as $index => $produit){
                                                    $i++;

                                                print ' <tr>

                                                            <td>'.$i.'</td>
                                                            <td>'.$produit['Nom_p'].'</td>
                                                            <td>'.implode(' ', array_slice(explode(' ', $produit['Description_p']), 0, 10)).(str_word_count($produit['Description_p']) > 10 ? '...' : '').'</td>
                                                            <td>'.$produit['Prix_p'].'  DT</td>
                                                             <td>'.$produit['TVA_p'].'  %</td>
                                                            
                                                            <td>
                                                                <div class="d-flex" style="gap: 10px;">
                                                                    <a data-toggle="modal" data-target="#editModal'.$produit['Id_p'].'" title="Modifier" class="text-primary" style="cursor: pointer;">
                                                                        <i class="fa fa-pencil" style="color:rgb(27, 168, 238); border: 2px solid #66ccff; padding: 8px; border-radius: 5px;"></i>
                                                                    </a>
                                                                    <a onClick="return popUpDeleteCategorie()" href="supprimer.php?Id_p='.$produit['Id_p'].'" title="Supprimer" class="text-danger" style="cursor: pointer;">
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

    <!-- Ajouter produit-->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center w-100" id="exampleModalLabel"> <i class="fa fa-plus-circle fa-3x" style="color: #58b6fd;"></i> <br> Ajouter Produit</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <form action="ajout.php" id="addform" method="POST" enctype="multipart/form-data">

                <div class="form-groupe mb-3"> 
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <input name="Nom_p" type="text" id="NomP" class="form-control" placeholder="Nom de produit ..." />
                    </div>
                </div>

                <div class="form-groupe mb-3">
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <textarea name="Description_p" id="DescriptionP" class="form-control" placeholder="Description de produit ..." maxlength="25"></textarea>
                    </div>
                </div>

                <div class="form-groupe mb-3"> 
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <input name="Prix_p" type="number" id="PrixP" class="form-control" placeholder="Prix de produit ..." />
                    </div>
                </div>

                <div class="form-groupe mb-3"> 
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <input name="TVA_p" type="number" id="TVAP" class="form-control" placeholder="TVA de produit ..." />
                    </div>
                </div>


                <div class="form-group mb-3">
                    <div class="input-group" style="max-width: 300px;">
                        <label class="form-control bg-light pe-none">Choisir une image produit</label>
                        <label for="imageProduit" class="btn btn-primary">
                            <i class="bi bi-folder2-open" title="Open"></i>
                        </label>
                        <input type="file" class="form-control d-none" id="imageProduit" name="Image_p">
                    </div>
                
                </div>

                
               <div class="form-groupe mb-3"> 
                    <select name="Id_Catégorie" class="form-control">
                        <option value="" disabled selected> -- Choisir une Catégorie -- </option>
                        <?php foreach ($categories as $index => $categorie) { 
                            if ($categorie['archivé'] == 1) { ?>
                                <option value="<?php echo $categorie['Id_CP']; ?>"><?php echo $categorie['Nom_CP']; ?></option>
                            <?php } 
                        } ?>
                    </select>
                </div>

                <div class="form-groupe mb-3"> 
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                        <input name="Quantité" type="number" class="form-control" placeholder="Quantité de produit ..." />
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


foreach($produits as $index => $produit){ ?>



<!-- Modifier produit-->
<div class="modal fade text-center w-100" id="editModal<?php echo $produit['Id_p']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center w-100" id="exampleModalLabel"><i class="fa fa-pencil-square-o fa-3x" style="color: #58b6fd;"></i><br> Modifier Produit</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <form action="modifier.php" method="POST">

                <input type="hidden" value="<?php echo $produit['Id_p']; ?>" name="Id_p" />

                <div class="form-groupe mb-3" style="margin-left: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <label for="form3Example1c" class="form-label" style="color: rgb(12, 152, 246); margin-bottom: 5px;">  Nom du produit : </label>
                        <input name="Nom_p" type="text" id="form3Example1c" class="form-control" value="<?php echo $produit['Nom_p']; ?>" />
                    </div>
                </div>

                <div class="form-groupe mb-3" style="margin-left: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <label for="descriptionProduit" class="form-label" style="color: rgb(12, 152, 246); margin-bottom: 5px;">Description du produit :</label>
                        <textarea name="Description_p" id="descriptionProduit" class="form-control"><?php echo $produit['Description_p']; ?></textarea>
                    </div>
                </div>

                <div class="form-groupe mb-3" style="margin-left: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <label for="prixProduit" class="form-label" style="color: rgb(12, 152, 246); margin-bottom: 5px;">Prix du produit :</label>
                        <input name="Prix_p" type="number" step="0.01" id="prixProduit" class="form-control" value="<?php echo $produit['Prix_p']; ?>" />
                    </div>
                </div>


                <div class="form-groupe mb-3" style="margin-left: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <label for="prixProduit" class="form-label" style="color: rgb(12, 152, 246); margin-bottom: 5px;">TVA du produit :</label>
                        <input name="TVA_p" type="number" id="TVAProduit" class="form-control" value="<?php echo $produit['TVA_p']; ?>" />
                    </div>
                </div>


                <div class="form-group mb-3" style="margin-left: 20px;">
                    <div class="input-group" style="max-width: 300px;">
                        <label class="form-control bg-light pe-none">Choisir une image produit</label>
                        <label for="imageProduit" class="btn btn-primary">
                            <i class="bi bi-folder2-open" title="Open"></i>
                        </label>
                        <input type="file" class="form-control d-none" id="imageProduit" name="Image_p">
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
      if ($('#NomP').val() == "" &&  $('#DescriptionP').val() == ""  &&  $('#PrixP').val() == ""  &&  $('#TVAP').val() == ""  &&  $('#ImageP').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut remplir les champs ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }

      if ($('#NomP').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut remplir le champs Nom ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }

      if ($('#DescriptionP').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut remplir le champs Description ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }

      if ($('#PrixP').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut remplir le champs Prix ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }


      if ($('#TVAP').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut remplir le champs TVA ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }

      if ($('#ImageP').val() == "") {
        Swal.fire({
          icon: 'warning',
          title: 'Champ requis',
          text: 'Il faut choisir un Image de produit ...',
         
          confirmButtonText: 'OK',

        });

        return false; // Empêche l'envoi
      }
    })
</script>


<script>

function popUpDeleteCategorie() {
    event.preventDefault(); // Empêche le lien de s'exécuter directement
    const lien = event.currentTarget.getAttribute('href');

    Swal.fire({
        title: 'Vous-Êtes sûr ?',
        text: `Voulez allez supprimer cette produit`,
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

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const textarea = document.getElementById("Description_p");

        textarea.addEventListener("blur", function () {
            let words = textarea.value.trim().split(/\s+/);

            if (words.length > 25) {
                let shortText = words.slice(0, 25).join(" ") + " ...";
                textarea.value = shortText;
            }
        });
    });
</script>

</body>
</html>

