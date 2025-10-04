
<?php

session_start();  // Démarre la session 

include "../../inclu/functions.php";

$stocks = getStocks();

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
    <title>Stocks</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">
    
    <link rel="stylesheet" href="../../cssadmin/stylestock.css">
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
                        <a href="../Produits/listeproduit.php">  <img src="../../images-produits/produits.png" alt="Produits" class="me-2" width="25" title="Produits">
                        gestions des Produits
                        </a>
                    </li>


                    <li>
                        <a href="../catégorieformations/listecatégorieformations.php" > <img src="../../images-produits/catégorieformation.png" alt="Catégories Formations" class="me-2" width="25" title="Catégories Formations">
                        Gestions des Catégories Formations
                        </a>
                    </li>

                    <li>
                        <a href="#">  <img src="../../images-produits/online_education.png" alt="Formations" class="me-2" width="25" title="Formations">
                        Validé Formations
                        </a>
                    </li>

                    <li>
                        <a href="../clients/listeclient.php">  <img src="../../images-produits/client.png" alt="Clients" class="me-2" width="25" title="Clients">
                       Listes des Clients
                        </a>
                    </li>

                    <li>
                        <a href="../participants/listesparticipants.php">
                            <img src="../../images-produits/participant.png" alt="Participants" class="me-2" width="25" title="Participants">
                            Listes des participants
                        </a>
                    </li>

                    <li>
                        <a href="../paniers/listepanier.php"> <img src="../../images-produits/panier.png" alt="Paniers" class="me-2" width="25" title="Paniers">
                        Gestions des Paniers
                        </a>
                    </li>

                    <li class="active">
                        <a href="#" >  <img src="../../images-produits/quantité.png" alt="Stocks" class="me-2" width="25" title="Stocks">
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
                                    <img src="../../images-produits/stocks.png" alt="Liste stocks" style="width:70px; height:70px; margin-right:10px;">
                                    Stocks des produits
                                </h4>

                                <div class="d-flex align-items-center ">


                                    <!-- chercher produit -->

                                    <form id="voiceSearchForm" class="d-flex align-items-center" action="" method="POST" style="gap: 10px;">
                                        <!-- Champ de recherche -->
                                        <input class="form-control" type="search" id="searchInput" placeholder="Chercher Produit ..." aria-label="Search" name="search" style="width: 180px; height: 38px;">

                                        <!-- Bouton filtrer -->
                                        <button type="submit" name="btnSearch" class="btn" style="background-color: #00aaff; color: white; height: 38px;">
                                            Filtrer
                                        </button>

                                        
                                    </form>


                                        

                                 </div>
                                       


                                </div>
                            </div>
                                    <?php
                                    if (isset($_GET['modifier']) && $_GET['modifier'] == "ok") {
                                        echo '
                                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                        <script>
                                            Swal.fire({
                                                title: "Succès",
                                                text: "Quantité de produit Modifiée Avec Succès",
                                                icon: "success",
                                                showConfirmButton: false,
                                                timer: 3000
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
                                                   
                                                    <th>Nom de produit</th>
                                                    <th>Quantité</th>
                                                    <th> Action</th>
                                                  
                                                </tr>
                                            </thead>
                                            <tbody>
                                            
                                            <?php

                                                foreach($stocks as $stock){
                                                   

                                                print ' 

                                                    <tr>
                                                        <td>'.$stock['Nom_p'].'</td>
                                                        <td>'.($stock['Quantité'] == 0 ? '<span style="color:red; background-color:#ffcccc; padding:3px 8px; border-radius:16px; display:inline-block;">Produit en rupture de stock</span>' : '<span style="color:green; background-color:#ccffcc; padding:3px 8px; border-radius:16px; display:inline-block;">'.$stock['Quantité'].' Pièce(s) en stock</span>').'</td>
                                                        <td>
                                                            <div class="d-flex justify-content-end" style="gap: 10px;">
                                                                <a data-toggle="modal" data-target="#editModal'.$stock['Id_S'].'" title="Modifier" class="text-primary" style="cursor: pointer; margin-right:20px;">
                                                                    <i class="fa fa-pencil" style="color:rgb(27, 168, 238); border: 2px solid #66ccff; padding: 8px; border-radius: 5px;"></i>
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


    <?php


foreach($stocks as $stock){ ?>



<!-- Modifierer catégorie-->
<div class="modal fade" id="editModal<?php echo $stock['Id_S']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-center w-100" id="exampleModalLabel"><i class="fa fa-pencil-square-o fa-3x" style="color: #58b6fd;"></i> <br> Modifier le Stock de <span class="text-primary"> <?php echo $stock['Nom_p']?> </span></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <form action="modifier.php" method="POST">

                <input type="hidden" value="<?php echo $stock['Id_S']; ?>" name="Id_S" />

                <div class="form-groupe mb-3" style="margin-left: 20px;">
                    <div style="display: flex; flex-direction: column; align-items: flex-start;">
                        <label for="quantiteProduit" class="form-label" style="color: rgb(12, 152, 246); margin-bottom: 5px;">Quantité de produit :</label>
                        <input name="Quantité" type="number" id="quantiteProduit" class="form-control" value="<?php echo $stock['Quantité']; ?>" placeholder="Quantité de produit ..." />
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
  
 
</body>
</html>

