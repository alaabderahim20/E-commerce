<?php

include "../inclu/functions.php"; 

// Appels des fonctions existantes
$modes = getModesPaiement();
$modesJson = json_encode($modes);

$paniersParDate = getNombrePaniersParDate();

$nbClients = nombreclient();
$nbParticipants = nombreParticipants();
$nombreproduit = nombreproduit();
$nbCatégorie = nombreCategorie();
$nbPaniers = nombrePaniers();
$TotalPaniersLivré = TotalPaniersLivré();
$NombrePaniersEnCours = NombrePaniersEnCours();
$NombrePaniersEnLivraison = NombrePaniersEnLivraison();
$NombrePaniersLivré = NombrePaniersLivré();

// Progression des paniers
$progression1 = ($nbPaniers > 0) ? ($NombrePaniersEnCours / $nbPaniers) * 100 : 0;
$progression2 = ($nbPaniers > 0) ? ($NombrePaniersEnLivraison / $nbPaniers) * 100 : 0;
$progression3 = ($nbPaniers > 0) ? ($NombrePaniersLivré / $nbPaniers) * 100 : 0;

// Appel de la fonction pour obtenir le nombre d'étudiants par formation
$inscriptions = getNombreParticipantsParFormation();

// Conversion des données des inscriptions en format JSON pour JavaScript
$formationsDataJs = "['Formation', 'Nombre d\'inscrits'],";
foreach ($inscriptions as $titre => $total) {
    $formationsDataJs .= "['" . addslashes($titre) . "', " . $total . "],";
}

?>

<!doctype html>
<html class="no-js" lang="">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Dashboard Administrateur</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">


   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/pixeden-stroke-7-icon@1.2.3/pe-icon-7-stroke/dist/pe-icon-7-stroke.min.css">
   
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    <link rel="stylesheet" href="../cssadmin/styletableaubord.css">

    <link rel="stylesheet" href="../cssadmin/sidebar.css">

    <link href="https://fonts.googleapis.com/css2?family=Rubik&display=swap" rel="stylesheet">


</head>

<body>
    <!-- Left Panel -->
    <aside id="left-panel" class="left-panel leftpanel">
        <nav class="navbar navbar-expand-sm navbar-default">
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">

                    <li class="active">
                        <a href="#">
                            <img src="../images-produits/tableau_bord.png" alt="Dashboard" class="me-2" width="25" title="Tableau de bord">
                            Tableau de bord
                        </a>
                    </li>


                    <li>
                        <a href="catégorieProduits/liste.php">
                            <img src="../images-produits/catégories.png" alt="Catégories Produits" class="me-2" width="25" title="Catégories Produits">
                            Gestions des Catégories Produits
                        </a>
                    </li>

                    <li>
                        <a href="produits/listeproduit.php">
                            <img src="../images-produits/produits.png" alt="Produits" class="me-2" width="25" title="Produits">
                           Gestions des Produits
                        </a>
                    </li>

                    <li>
                        <a href="catégorieformations/listecatégorieformations.php" > <img src="../images-produits/catégorieformation.png" alt="Catégories Formations" class="me-2" width="25" title="Catégories Formations">
                        Gestions des Catégories Formations
                        </a>
                    </li>


                    <li>
                        <a href="#">
                            <img src="../images-produits/online_education.png" alt="Formations" class="me-2" width="25" title="Formations">
                           Validé Formations
                        </a>
                    </li>

                    <li>
                        <a href="clients/listeclient.php">
                            <img src="../images-produits/client.png" alt="Clients" class="me-2" width="25" title="Clients">
                            Listes des Clients
                        </a>
                    </li>

                    <li>
                        <a href="participants/listesparticipants.php">
                            <img src="../images-produits/participant.png" alt="Participants" class="me-2" width="25" title="Participants">
                            Listes des Particpants
                        </a>
                    </li>

                    <li>
                        <a href="paniers/listepanier.php">
                            <img src="../images-produits/panier.png" alt="Paniers" class="me-2" width="25" title="Paniers">
                            Gestions des Paniers
                        </a>
                    </li>

                    <li>
                        <a href="stocks/listestock.php">
                            <img src="../images-produits/quantité.png" alt="Stocks" class="me-2" width="25" title="Stocks">
                           Gestions des Stocks
                        </a>
                    </li>

                    <li>
                        <a href="formateur/listeformateur.php" > <img src="../images-produits/formateur.png" alt="Formateurs" class="me-2" width="25" title="Formateurs">
                        Gestion des Formateurs
                        </a>
                    </li>

                    <li>
                        <a href="superadmin/listesuperadmin.php" > <img src="../images-produits/admin.png" alt="Superadmin" class="me-2" width="25" title="SuperAdmin">
                        Gestion des Super Administrateur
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
                    <a class="navbar-brand" href="#"><img src="../images/logo_page_admin.PNG" alt="Logo"></a>
                    <a id="menuToggle" class="menutoggle" role="button" tabindex="0"><i class="fa fa-bars"></i></a>
                </div>
            </div>
        </header>
        <!-- /#header -->
        <!-- Content -->
        <div class="content">
            <!-- Animated -->
            <div class="animated fadeIn">
                <!-- Widgets  -->
                <div class="row">
                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="stat-widget-five">
                                    <div class="stat-icon dib flat-color-1">
                                    <i class="pe-7s-cash" style="background-color:rgb(26, 240, 62); padding: 10px; border-radius: 45px;"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="text-left dib">
                                            <div class="stat-text">TND<span class="count"><?php echo $TotalPaniersLivré; ?></span></div>
                                            <div class="stat-heading">Revenue</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="stat-widget-five">
                                    <div class="stat-icon dib flat-color-2">
                                    <i class="pe-7s-cart" style="background-color:rgb(175, 109, 242); padding: 10px; border-radius: 45px;"></i>

                                    </div>
                                    <div class="stat-content">
                                        <div class="text-left dib">
                                            <div class="stat-text"><span class="count"><?php echo $nbPaniers; ?></span></div>
                                            <div class="stat-heading">Paniers</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="stat-widget-five">
                                    <div class="stat-icon dib flat-color-3">
                                    <i class="pe-7s-shopbag" style="background-color:rgb(69, 195, 241); padding: 10px; border-radius: 45px;"></i>

                                    </div>
                                    <div class="stat-content">
                                        <div class="text-left dib">
                                            <div class="stat-text"><span class="count"><?php echo $nombreproduit; ?></span></div>
                                            <div class="stat-heading">Produits</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <div class="stat-widget-five">
                                    <div class="stat-icon dib flat-color-4">
                                    <i class="pe-7s-users" style="background-color:rgb(250, 200, 106); padding: 10px; border-radius: 45px;"></i>
                                    </div>
                                    <div class="stat-content">
                                        <div class="text-left dib">
                                            <div class="stat-text"><span class="count"><?php echo $nbClients; ?></span></div>
                                            <div class="stat-heading">Clients</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /Widgets -->


                
<!-- Nouvelle section avec Google Chart -->



<div class="row">
    <!-- Graphique Nombre d'utilisateur -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title m-0 text-center">Nombre d'utilisateur</h4>
                <div id="donutchart_users" style="width: 100%; height: 400px;"></div>
            </div>
        </div>
    </div>

    <!-- Graphique Mode de paiement -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title m-0 text-center">Mode de Paiement</h4>
                <div id="donutchart_paiement" style="width: 100%; height: 400px;"></div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">


     <!-- Participants par formation -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title m-0 text-center">Participants par formation</h4>
                <div id="barchart_formations" style="width: 100%; height: 500px;"></div>
            </div>
        </div>
    </div>
    

    <!-- Participants par formation -->
    <!-- Participants par mode de formation -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title m-0 text-center">Participants par mode de formation</h4>
                <div id="barchart_modes_formation" style="width: 100%; height: 500px;"></div>
            </div>
        </div>
    </div>
</div>




<div class="row mt-4">
    <!-- Nombre de paniers créés par jour -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title m-0 text-center">Nombre de paniers créés par jour</h4>
                <div id="columnchart_material" style="width: 100%; height: 500px;"></div>
            </div>
        </div>
    </div>


    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <div class="progress-box progress-1 mb-4">
                    <h4 class="por-title">Paniers En cours de traitement</h4>
                    <div class="por-txt"><?php echo $NombrePaniersEnCours; ?> Paniers</div>
                    <div class="progress mb-2" style="height: 5px;">
                        <div class="progress-bar" role="progressbar"
                            style="width: <?= $progression1 ?>%; background-color:rgb(240, 229, 68);">
                        </div>
                    </div>
                </div>

                <div class="progress-box progress-2 mb-4">
                    <h4 class="por-title">Paniers En Livraison</h4>
                    <div class="por-txt"><?php echo $NombrePaniersEnLivraison; ?> Paniers</div>
                    <div class="progress mb-2" style="height: 5px;">
                        <div class="progress-bar" role="progressbar"
                            style="width: <?= $progression2 ?>%; background-color:rgb(237, 151, 29);">
                        </div>
                    </div>
                </div>

                <div class="progress-box progress-3">
                    <h4 class="por-title">Paniers Livrés</h4>
                    <div class="por-txt"><?php echo $NombrePaniersLivré; ?> Paniers</div>
                    <div class="progress mb-2" style="height: 5px;">
                        <div class="progress-bar" role="progressbar"
                            style="width: <?= $progression3 ?>%; background-color:rgb(5, 187, 111);">
                        </div>
                    </div>
                </div>
            </div> <!-- /.card-body -->
        </div> <!-- /.card -->
    </div>

</div>



<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>
<script src="../js/main.js"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.7.3/dist/Chart.bundle.min.js"></script>

<!-- Google Chart -->
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script>
google.charts.load("current", {packages:["corechart"]});
google.charts.setOnLoadCallback(drawCharts);

function drawCharts() {
    // Graphique utilisateurs
    var dataUsers = google.visualization.arrayToDataTable([
        ['Type', 'Nombre'],
        ['Client', <?php echo $nbClients; ?>],
        ['Participaant', <?php echo $nbParticipants; ?>]
    ]);

    var optionsUsers = {
        pieHole: 0.4,
        slices: {
            0: { color: '#124660' },
            1: { color: '#1B9476' }
        }
    };

    var chartUsers = new google.visualization.PieChart(document.getElementById('donutchart_users'));
    chartUsers.draw(dataUsers, optionsUsers);

    // Graphique dynamique des modes de paiement
    var modes = <?php echo $modesJson; ?>;

    var dataCategoriesArray = [['Mode de Paiement', 'Nombre']];
    for (var mode in modes) {
        dataCategoriesArray.push([mode, parseInt(modes[mode])]);
    }

    var dataCategories = google.visualization.arrayToDataTable(dataCategoriesArray);

    var optionsCategories = {
    pieHole: 0, // optionnel : conserve le style donut
    colors: ['#FEC606', '#5D0D6E']
};


    var chartCategories = new google.visualization.PieChart(document.getElementById('donutchart_paiement'));
    chartCategories.draw(dataCategories, optionsCategories);
}
</script>

<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script type="text/javascript">
google.charts.load('current', {'packages':['bar']});
google.charts.setOnLoadCallback(drawChart);

function drawChart() {
  var data = google.visualization.arrayToDataTable([
    ['Date', 'Nombre de paniers'],
    <?php
      foreach ($paniersParDate as $row) {
          echo "['" . $row['date'] . "', " . $row['total'] . "],";
      }
    ?>
  ]);

  var options = {
    chart: {
      
      subtitle: 'Répartition quotidienne',
    },
    bars: 'vertical',
    height: 400,
    colors: ['#1796A4']
  };

  var chart = new google.charts.Bar(document.getElementById('columnchart_material'));
  chart.draw(data, google.charts.Bar.convertOptions(options));


  // Graphique : Étudiants par formation
var dataFormations = google.visualization.arrayToDataTable([
    <?php echo $formationsDataJs; ?>
]);

var optionsFormations = {
    chart: {
        title: "Inscriptions par formation"
    },
    bars: 'vertical',  
    height: 400,
    colors: ['#9281C0']  
};

// Créer le graphique avec un graphique à barres verticales
var chartFormations = new google.charts.Bar(document.getElementById('barchart_formations'));
chartFormations.draw(dataFormations, google.charts.Bar.convertOptions(optionsFormations));

 var dataModesFormation = google.visualization.arrayToDataTable([
        ['Mois', 'En ligne', 'Présentiel'],
        <?php
        $donnees = getParticipantsParMoisEtMode();
        foreach ($donnees as $mois => $modes) {
            echo "['$mois', {$modes['En ligne']}, {$modes['Présentiel']}],";
        }
        ?>
    ]);

    var optionsModesFormation = {
        chart: {
            title: 'Participants par mode de formation',
            subtitle: 'Comparaison mensuelle entre formation en ligne et présentielle'
        },
        bars: 'vertical',
        vAxis: {title: 'Nombre de participants'},
        hAxis: {title: 'Mois'},
        colors: ['#1b9e77', '#7570b3'],
        height: 400
    };

    var chartModesFormation = new google.charts.Bar(document.getElementById('barchart_modes_formation'));
    chartModesFormation.draw(dataModesFormation, google.charts.Bar.convertOptions(optionsModesFormation));
}
   

</script>





<script src="https://cdn.jsdelivr.net/npm/chartist@0.11.0/dist/chartist.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartist-plugin-legend@0.6.2/chartist-plugin-legend.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/jquery.flot@0.8.3/jquery.flot.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flot-pie@1.0.0/src/jquery.flot.pie.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flot-spline@0.0.1/js/jquery.flot.spline.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>


</body>

</html>
