<?php
session_start();

include "../inclu/functions.php";

// Vérifie si l'utilisateur est connecté en vérifiant si 'Nom_Cl' est défini dans la session
if (!isset($_SESSION['Nom_Cl'])) {  // Si 'Nom_Cl' n'est pas défini 
    header('location:connexion.php'); // redirige l'utilisateur vers la page de connexion
}

if (isset($_POST['btnEditClient'])) {
    if (EditClient($_POST)) { // Si la modification est réussie
        $_SESSION['Nom_Cl'] = $_POST['Nom_Cl'];
        $_SESSION['email_Cl'] = $_POST['email_Cl'];
        $_SESSION['tel_Cl'] = $_POST['tel_Cl'];
        $_SESSION['Prénom_Cl'] = $_POST['Prénom_Cl'];
        $_SESSION['entreprise_Cl'] = $_POST['entreprise_Cl'];

        // Ajouter un message de succès à la session
        $_SESSION['success_message'] = "Profile modifié avec succès.";
    }
}

// Traitement du changement de mot de passe
if (isset($_POST['btnMotpClient'])) {
    // Vérifier que les deux nouveaux mots de passe correspondent
    if ($_POST['nouveau_mdp_Cl'] !== $_POST['confirmer_mdp_Cl']) {
        // Message d'erreur direct sans redirection
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Les nouveaux mots de passe ne correspondent pas.'
                });
            });
        </script>";
    } else {
        // Appeler la fonction de changement de mot de passe
        $result = EditMotPasseClient($_POST);
        
        // Vérifier le résultat de l'opération
        if ($result === true) {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès',
                        text: 'Mot de passe modifié avec succès.'
                    });
                });
            </script>";
        } else {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: 'L\\'ancien mot de passe est incorrect ou une erreur est survenue.'
                    });
                });
            </script>";
        }
    }
}

// Récupérer les paniers du client
$clientId = $_SESSION['Id_Cl'];
$paniers = array();
try {
    $pdo = new PDO("mysql:host=localhost;dbname=waialysformation", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->prepare("SELECT * FROM panier WHERE Id_Cl = :id_client ORDER BY Date_création DESC");
    $stmt->bindParam(':id_client', $clientId, PDO::PARAM_INT);
    $stmt->execute();
    
    $paniers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // En cas d'erreur, on peut logger l'erreur ou afficher un message
    error_log("Erreur lors de la récupération des paniers: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Profile</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css">

    <!-- appel style.css -->
    <link rel="stylesheet" href="../css/style1.css">

    <link rel="stylesheet" href="../css/profile.css">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.css">
   
   
     <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .footer-section {
            background-color: #3F5AE0;
            padding: 20px 0;
            margin-top: auto;
        }

        /* Style pour le tableau des paniers */
        .table-responsive {
            margin-top: 20px;
        }
        
        .table th {
            background-color: #3F5AE0;
            color: white;
        }
        
        .badge {
            font-size: 0.9em;
            padding: 5px 10px;
        }
        
        .badge-success {
            background-color: #28a745;
        }
        
        .badge-warning {
            background-color: #ffc107;
            color: #212529;
        }
        
        .badge-danger {
            background-color: #dc3545;
        }
        
        .etat-panier {
            display: inline-block;
            min-width: 100px;
            text-align: center;
        }
    </style>

</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <!-- Logo on the left -->
            <a class="navbar-brand" href="#">
                <img src="../images/logo.png" alt="Waialys Formation Logo" class="navbar-logo">
            </a>

            <!-- Toggler button for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Centered navigation links -->
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav" style="font-weight: 550;">
                    <li class="nav-item">
                        <a class="nav-link" href="../accueil.php">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../Catégorieformations.php">Formations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php">Produits</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact</a>
                    </li>
                </ul> 
            </div>

            <!-- Profil icon and dropdown -->
            <div class="d-flex align-items-center">
                <!-- Profil icon -->
                <div class="dropdown me-4">
                    <a class="btn btn-link text-white" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="../images-produits/profile.png" alt="Profile" style="width: 39px; height: 40px;" />
                    </a>

                    <!-- Menu déroulant -->
                    <ul class="dropdown-menu dropdown-menu-end shadow rounded" aria-labelledby="dropdownMenuLink" style="min-width: 220px;">
                        <li>
                            <h6 class="dropdown-header text-dark">
                                Bienvenue,<br>
                                <strong><?php echo $_SESSION['Nom_Cl'] . " " . $_SESSION['Prénom_Cl']; ?></strong>
                            </h6>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="profile.php"><i class="fa fa-user me-2"></i> Mon Profile</a></li>
                        <li><a class="dropdown-item" href="déconnexion.php"><i class="fa fa-sign-out-alt me-2"></i> Déconnexion</a></li>
                    </ul>
                </div>

                <!-- Panier image -->
                <a href="../panier.php" class="bnt-connexion me-5" title="Panier">
                    <img src="../images-produits/shopping_cart.png" alt="Panier" style="width: 35px; height: 35px;" />
                </a>
            </div>
        </div>
    </nav>
    <!-- Fin Navbar -->

    <div class="container mt-5 mb-5">
        <div class="profile-container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-md-3">
                    <div class="sidebar">
                        <div class="text-center mb-4">
                            <h4><?php echo $_SESSION['Nom_Cl']. " " .$_SESSION['Prénom_Cl']?></h4>
                        </div>
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link active" href="#" id="infosLink"><i class="fas fa-user me-2"></i> Profil Personnel</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" id="parametresLink"><i class="fas fa-cog me-2"></i> Paramètres</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#" id="statsLink"><i class="fas fa-chart-bar me-2"></i> Tableau de bord</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Contenu principal -->
                <div class="col-md-9">
                    <!-- Informations personnelles -->
                    <div id="infosSection" class="active">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h3 class="card-title"><i class="fas fa-user me-2"></i> Informations Personnelles</h3>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Nom :</strong> <?php echo $_SESSION['Nom_Cl']." ".$_SESSION['Prénom_Cl']?></p>
                                        <p><strong>Email :</strong> <?php echo $_SESSION['email_Cl']?></p>
                                        <p><strong>Téléphone :</strong> <?php echo $_SESSION['tel_Cl']?> </p>
                                        <p><strong>Entreprise :</strong> <?php echo $_SESSION['entreprise_Cl']?> </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paramètres -->
                    <div id="parametresSection">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h3 class="card-title"><i class="fas fa-cog me-2"></i> Paramètres</h3>
                                <div class="row">
                                    <div class="col-md-12">
                                        <p>Gérez vos informations personnelles et vos préférences de sécurité.</p>
                                        
                                        <div class="mt-4">
                                            <a data-bs-toggle="modal" data-bs-target="#profileEdit" class="btn mt-3 me-3" style="background-color:rgb(51, 184, 255); color: white;">
                                                <i class="fas fa-edit me-2"></i> Changer Profile
                                            </a>
                                            <a data-bs-toggle="modal" data-bs-target="#mot_de_passe_Edit_Client" class="btn mt-3" style="background-color:rgb(51, 184, 255); color: white;">
                                                <i class="fa fa-key me-2"></i> Changer mot de passe
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques -->
                    <div id="statsSection">
                        <div class="card mb-4">
                            <div class="card-body">
                                <h3 class="card-title"><i class="fas fa-shopping-cart me-2"></i> Historique des Paniers</h3>
                                
                                <?php if (count($paniers) > 0): ?>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>ID Panier</th>
                                                    <th>Date de création</th>
                                                    <th>Total</th>
                                                    <th>Mode de paiement</th>
                                                    <th>État</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($paniers as $panier): ?>
                                                    <tr>
                                                        <td><?php echo htmlspecialchars($panier['Id_Pn']); ?></td>
                                                        <td><?php echo date('d/m/Y', strtotime($panier['Date_création'])); ?></td>
                                                        <td><?php echo number_format($panier['Total_Pn'], 2, ',', ' '); ?> dt</td>
                                                        <td><?php echo htmlspecialchars($panier['mode_paiement']); ?></td>
                                                        <td>
                                                         <?php 
$etatOriginal = htmlspecialchars($panier['etat_Pn']);
$etat = strtolower(trim($etatOriginal)); // Supprime espaces + met en minuscules
$badgeClass = '';
$customStyle = '';

// Attribution des classes
switch($etat) {
    case 'en cours':
        $badgeClass = 'text-bg-warning'; // Jaune
        break;
    case 'en livraison':
        $customStyle = 'style="background-color: orange; color: white;"';
        break;
    case 'livré':
        $badgeClass = 'text-bg-success'; // Vert
        break;
    default:
        $badgeClass = 'text-bg-secondary'; // Par défaut
}
?>
<span class="badge <?php echo $badgeClass; ?>" <?php echo $customStyle; ?>>
    <?php echo ucfirst($etatOriginal); ?>
</span>

                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-info">
                                        Vous n'avez aucun panier enregistré.
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>  
            </div>

            <a href="déconnexion.php" class="btn btn-outline-danger mb-2">
                <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
            </a>  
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
                        <img src="../images/logo.png" alt="Waialys Formation Logo" class="footer-logo">
                    </a>
                </div>
                <!-- Navigation Links (Centered) -->
                <div class="col-md-6">
                    <ul class="nav justify-content-end footer-nav" style="font-weight: 550;">
                        <li class="nav-item">
                            <a class="nav-link" href="../accueil.php">Accueil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../Catégorieformations.php">Formations</a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link" href="../Index.php">Produits</a>
                        </li>
                       
                        <li class="nav-item">
                            <a class="nav-link" href="#">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Slogan (Centered) -->
            <div>
                <p class="slogan">Votre partenaire en formation qui vous <br> accompagne vers l'expertise.</p>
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

    <!-- Changer profile user-->
    <div class="modal fade" id="profileEdit" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" >
                    <h5 class="modal-title text-center" style="margin-left: 140px;" id="exampleModalLabel">
                        <i class="fa fa-hand fa-3x" style="color: #58b6fd;"></i>
                        <br> Modifier Vos Profile
                    </h5>
                </div>

                <div class="modal-body">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST">
                        <input type="hidden" value="<?php echo $_SESSION['Id_Cl']?>" name="Id_Cl">

                        <div class="form-groupe mb-3"> 
                            <div data-mdb-input-init class="form-outline flex-fill mb-0">
                                <input name="Nom_Cl" type="text" value="<?php echo $_SESSION['Nom_Cl']?>" class="form-control" />
                            </div>
                        </div>

                        <div class="form-groupe mb-3">
                            <div data-mdb-input-init class="form-outline flex-fill mb-0">
                                <input name="Prénom_Cl" type="text" value="<?php echo $_SESSION['Prénom_Cl']?>" class="form-control" />
                            </div>
                        </div>

                        <div class="form-groupe  mb-3">
                            <div data-mdb-input-init class="form-outline flex-fill mb-0">
                                <input name="email_Cl" type="email" value="<?php echo $_SESSION['email_Cl']?>" class="form-control" />
                            </div>
                        </div>

                        <div class="form-groupe mb-3">
                            <div data-mdb-input-init class="form-outline flex-fill mb-0">
                                <input name="entreprise_Cl" type="text" value="<?php echo isset($_SESSION['entreprise_Cl']) ? $_SESSION['entreprise_Cl'] : ''; ?>" class="form-control" placeholder="Entreprise"/>
                            </div>
                        </div>

                        <div class="form-groupe ">
                            <div data-mdb-input-init class="form-outline flex-fill mb-0">
                                <input name="tel_Cl" type="text" value="<?php echo $_SESSION['tel_Cl']?>" class="form-control" />
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="btnEditClient" class="btn btn-success">Comfirmer</button>
                </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Fin Changer profile User-->

    <!-- Changer mot de passe user-->
    <div class="modal fade" id="mot_de_passe_Edit_Client" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-center" style="margin-left: 130px;" id="exampleModalLabel"> <i class="fa fa-key fa-3x" style="color: #58b6fd;"></i> <br> Changer mot de passe</i></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" id="passwordChangeForm">
                        <input type="hidden" value="<?php echo $_SESSION['Id_Cl']?>" name="Id_Cl">

                        <div class="form-groupe mb-3"> 
                            <label for="mot_passe_Cl" class="form-label">Ancien mot de passe</label>
                            <div data-mdb-input-init class="form-outline flex-fill mb-0">
                                <input name="mot_passe_Cl" id="mot_passe_Cl" type="password" class="form-control" placeholder="Ancien mot de passe" required/>
                            </div>
                        </div>

                        <div class="form-groupe mb-3">
                            <label for="nouveau_mdp" class="form-label">Nouveau mot de passe</label>
                            <div data-mdb-input-init class="form-outline flex-fill mb-0">
                                <input name="nouveau_mdp_Cl" type="password" id="nouveau_mdp" class="form-control" placeholder="Nouveau mot de passe" required/>
                            </div>
                        </div>

                        <div class="form-groupe mb-3">
                            <label for="confirmer_mdp" class="form-label">Confirmer le nouveau mot de passe</label>
                            <div data-mdb-input-init class="form-outline flex-fill mb-0">
                                <input name="confirmer_mdp_Cl" type="password" id="confirmer_mdp" class="form-control" placeholder="Confirmation du nouveau mot de passe" required/>
                                <div id="password-match-feedback" class="invalid-feedback">
                                    Les mots de passe ne correspondent pas.
                                </div>
                            </div>
                        </div>
                    
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                            <button type="submit" name="btnMotpClient" class="btn btn-success">Confirmer</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Fin Changer mot de passe user-->

    <!-- Bootstrap JS Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Script pour la navigation entre les sections -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Récupérer les éléments
            const infosLink = document.getElementById('infosLink');
            const parametresLink = document.getElementById('parametresLink');
            const statsLink = document.getElementById('statsLink');
            
            const infosSection = document.getElementById('infosSection');
            const parametresSection = document.getElementById('parametresSection');
            const statsSection = document.getElementById('statsSection');
            
            // Fonction pour afficher une section et masquer les autres
            function showSection(section) {
                // Masquer toutes les sections
                infosSection.classList.remove('active');
                parametresSection.classList.remove('active');
                statsSection.classList.remove('active');
                
                // Afficher la section demandée
                section.classList.add('active');
                
                // Mettre à jour les classes actives des liens
                infosLink.classList.remove('active');
                parametresLink.classList.remove('active');
                statsLink.classList.remove('active');
            }
            
            // Ajouter les écouteurs d'événements
            infosLink.addEventListener('click', function(e) {
                e.preventDefault();
                showSection(infosSection);
                infosLink.classList.add('active');
            });
            
            parametresLink.addEventListener('click', function(e) {
                e.preventDefault();
                showSection(parametresSection);
                parametresLink.classList.add('active');
            });
            
            statsLink.addEventListener('click', function(e) {
                e.preventDefault();
                showSection(statsSection);
                statsLink.classList.add('active');
            });
            
            // Afficher la section Informations par défaut
            showSection(infosSection);
            infosLink.classList.add('active');
            
            // Validation du formulaire de changement de mot de passe
            const passwordForm = document.getElementById('passwordChangeForm');
            if (passwordForm) {
                const newPasswordInput = document.getElementById('nouveau_mdp');
                const confirmPasswordInput = document.getElementById('confirmer_mdp');
                const feedbackElement = document.getElementById('password-match-feedback');
                
                // Vérification en temps réel
                confirmPasswordInput.addEventListener('input', function() {
                    if (newPasswordInput.value !== confirmPasswordInput.value) {
                        confirmPasswordInput.classList.add('is-invalid');
                        feedbackElement.style.display = 'block';
                    } else {
                        confirmPasswordInput.classList.remove('is-invalid');
                        feedbackElement.style.display = 'none';
                    }
                });
                
                // Validation à la soumission
                passwordForm.addEventListener('submit', function(e) {
                    if (newPasswordInput.value !== confirmPasswordInput.value) {
                        e.preventDefault();
                        confirmPasswordInput.classList.add('is-invalid');
                        feedbackElement.style.display = 'block';
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Les nouveaux mots de passe ne correspondent pas.'
                        });
                    }
                });
            }

            <?php if (isset($_SESSION['alert_script'])): ?>
                <?php echo $_SESSION['alert_script']; ?>
                <?php unset($_SESSION['alert_script']); ?>
            <?php endif; ?>
        });
    </script>
</body>
</html>