
<?php

session_start();  // Démarre la session 

include "../../inclu/functions.php";

$paniers = getAllpaniers();

$commandes = getAllcommandes();

if (isset($_POST['btnSearch']) && !empty($_POST['etat'])) {

    if ($_POST['etat'] == "Tous"){


        $paniers = getPaniersByEtat($paniers, $_POST['etat']);

    }

    $paniers = getPaniersByEtat($paniers, $_POST['etat']);
}


?>


<!doctype html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Paniers de clients</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    
    <link rel="stylesheet" href="../../cssadmin/stylepaniers.css">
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
                        <a href="../dashboardAdmin.php"> <img src="../../images-produits/tableau_bord.png" alt="Dashboard" class="me-2" width="25" title="Tableau de bord">
                        Tableau de bord
                        </a>
                    </li>

                    <li>
                        <a href="../catégorieProduits/liste.php" ><img src="../../images-produits/catégories.png" alt="Catégories Produits" class="me-2" width="25" title="Catégories Produits">
                        Gestions dss Catégories Produits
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

                    <li class="active">
                        <a href="#"> <img src="../../images-produits/panier.png" alt="Paniers" class="me-2" width="25" title="Paniers">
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
                                     <img src="../../images-produits/paniers.png" alt="Panier" style="width:70px; height:70px; margin-right:10px;">
                                     Paniers des clients
  
                                </h4>


                                    <form action=" <?php $_SERVER['PHP_SELF']; ?> " method="POST">

                                        <div class="form-group d-flex">

                                            <select name="etat" class="form-control">

                                                <option value=""> -- Choisir l'état -- </option>
                                                <option value="Tous"> Tous </option>
                                                <option value="En Cours"> En Cours </option>
                                                <option value="En Livraison"> En Livraison </option>
                                                <option value="Livré"> Livré </option>
                                                
                                            </select>

                                            <button type="submit" name="btnSearch" class="btn ml-2 " style="background-color: #00aaff; color: white;" >Filtrer</button>

                                        </div>

                                    </form>

                                   
                                </div>
                             
                                
                                    <?php
                                        if (isset($_GET['etat']) && $_GET['etat'] == "en_livraison") {
                                            echo '
                                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                            <script>
                                                Swal.fire({
                                                    title: "Succès",
                                                    html: `<i class="fas fa-truck fa-2x" style="color: orange; margin-bottom: 10px;"></i><br>Ce panier est <strong>En Livraison</strong>`,
                                                    icon: "success",
                                                    showConfirmButton: false,
                                                    timer: 5000
                                                });
                                            </script>
                                            ';
                                        }
                                    ?>



                                    <?php
                                        if (isset($_GET['etat1']) && $_GET['etat1'] == "Livré") {
                                            echo '
                                            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                            <script>
                                                Swal.fire({
                                                    title: "Succès",
                                                    html: `<i class="fas fa-check-circle fa-2x" style="color: #4cd137; margin-bottom: 10px;"></i><br>Ce panier est <strong>Livré</strong>`,
                                                    icon: "success",
                                                    showConfirmButton: false,
                                                    timer: 5000
                                                });
                                            </script>
                                            ';
                                        }
                                    ?>


                            </div>
                                        
                            

                                <div class="card-body--">
                                    <div class="table-stats order-table ov-h">
                                        <table class="table ">
                                            <thead>
                                                <tr>
                                                    <th>Nombre</th>
                                                    <th>Client</th>
                                                    <th>Total</th>
                                                    <th scope="col">Date</th>
                                                    <th>Etat</th>
                                                    <th>Mode de Paiement</th>
                                                    <th style="text-align: start;">Action</th>

                                                  
                                                </tr>
                                            </thead>
                                            <tbody>
                                            
                                                <?php
                                                $i = 0;

                                                        foreach ($paniers as $panier) {
                                                    $i++;

                                                    print '<tr>
                                                            <td>' . $i . '</td>
                                                            <td>' . $panier['Nom_Cl'] . ' ' . $panier['Prénom_Cl'] . '</td>
                                                            <td>' . $panier['Total_Pn'] . ' DT</td>
                                                            <td>' . $panier['Date_création'] . '</td>
                                                            <td>' . $panier['etat_Pn'] . '</td>
                                                             <td>' . $panier['mode_paiement'] . '</td>

                                                            <td>
                                                                <div class="d-flex align-items-center" style="gap: 10px;">

                                                                    <a data-toggle="modal" data-target="#Commandes' . $panier['Id_Pn'] . '" title="Afficher" class="text-primary" style="cursor: pointer;">
                                                                        <i class="fa fa-clipboard-list fa-2x"></i>
                                                                    </a>';

                                                    // Condition sur l'état du panier
                                                    if ($panier['etat_Pn'] == 'En Livraison') {
                                                        print ' <a onClick="return popUpChangerEtatPanier1()" href="etat1.php?Id_Pn=' . $panier['Id_Pn'] . '">
                                                                    <i class="fas fa-truck fa-2x text-orange" title="En Livraison" style="cursor: pointer; color: #ff7f50 !important;"></i>
                                                                </a>';


                                                    }
                                                    elseif($panier['etat_Pn'] == 'Livré') {
                                                        print '<i class="fas fa-check-circle fa-2x " title="Déjà Livré" style="cursor: pointer; color: #4cd137 !important;"></i>';


                                                    }  else {
                                                        print ' <a onClick="return popUpChangerEtatPanier()" href="etat.php?Id_Pn=' . $panier['Id_Pn'] . '" title="Traiter" class="text-warning" style="cursor: pointer;">
                                                                    <i class="fa fa-cogs fa-2x"></i>
                                                                </a>';
                                                    }

                                                    print '   </div>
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


    <?php


foreach($paniers as $panier){ ?>



<!-- liste des commandes -->
<div class="modal fade" id="Commandes<?php echo $panier['Id_Pn']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center w-100" id="exampleModalLabel"><i class="fa fa-clipboard fa-2x" style="color: #58b6fd;"></i> <br> Liste des Commandes de<span class="text-primary"> <?php echo $panier['Nom_Cl'].' '.$panier['Prénom_Cl']?> </span></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            
      <table class="table">

<thead>

    <tr>

        <th> Nom de produit</th>
        <th> Quantité commandé</th>
        <th> Total de commande</th>

    </tr>

</thead>

<tbody>

<?php


    foreach($commandes as $index => $commande){

        if ($commande['panier'] == $panier['Id_Pn']){ //teste pour afficher juste les commandes de cette panier 


            print'

            <tr>
    
    
                <td> '.$commande['Nom_produit'].' </td>
                <td> '.$commande['quantité_CM'].' Piéces </td>
                <td> '.$commande['total_CM'].' DT </td>
            
            
            </tr>
            
            ';



        }

    }   
    
?>



</tbody>
</table>
      


      </div>
      <div class="modal-footer">
      </div>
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


<script>

function popUpChangerEtatPanier() {
    event.preventDefault(); // Empêche le lien de s'exécuter directement
    const lien = event.currentTarget.getAttribute('href');

    Swal.fire({
        title: 'Confirmez-vous cette action?',
        text: `Vous Voulez Changer l'état de Ce Panier`,
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#ff7f50',
        cancelButtonColor: '#00aaff',
        confirmButtonText: '<i class="fas fa-truck"></i> En Livraison',
        cancelButtonText: '<i class="fas fa-times-circle"></i> Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            // Redirection vers le lien de suppression
            window.location.href = lien;
        }
    });

    return false; // Toujours false pour bloquer le lien initial
} 




function popUpChangerEtatPanier1() {
    event.preventDefault(); // Empêche le lien de s'exécuter directement
    const lien = event.currentTarget.getAttribute('href');

    Swal.fire({
        title: 'Confirmez-vous cette action?',
        text: `Vous Voulez Changer l'état de Ce Panier`,
        icon: 'info',
        showCancelButton: true,
        confirmButtonColor: '#4cd137',
        cancelButtonColor: '#00aaff',
        confirmButtonText: '<i class="fas fa-check-circle"></i> Livré',
        cancelButtonText: '<i class="fas fa-times-circle"></i> Annuler'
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

