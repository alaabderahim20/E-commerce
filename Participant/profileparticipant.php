<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['Id_Part'])) {
    header('location:connexionparticipant.php');
    exit();
}

include "../inclu/functions.php";

$nom_participant = $_SESSION['Nom_Part'];


// Assurez-vous que participant est bien connecté et que son nom est disponible en session
$nomParticipant = isset($_SESSION['Nom_Part']) ? $_SESSION['Nom_Part'] : null;

// Vérifiez si le nom de participant est disponible
if ($nomParticipant) {
    $formations = getFormationsEtMode($nomParticipant);
} else {
    echo "Nom de participant non défini.";
}

// Récupérer les informations de participant
$id_etudiant = $_SESSION['Id_Part'];
$nom = $_SESSION['Nom_Part'];
$prenom = $_SESSION['Prénom_Part'];
$email = $_SESSION['email_Part'];
$telephone = $_SESSION['tel_Part'];

// Récupérer les formations de participant (à implémenter dans functions.php)
$formations = []; // Tableau vide par défaut

// Traitement de la déconnexion
if (isset($_GET['logout'])) {
    // Détruire toutes les variables de session
    $_SESSION = array();
    
    // Détruire la session
    session_destroy();
    
    // Rediriger vers la page de connexion
    header('location:connexionparticipant.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Participant - Waialys Formation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <link rel="stylesheet" href="../css/style1.css">

    <link rel="stylesheet" href="../css/profileparticipants.css">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.css">
    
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

        <!-- User dropdown on the right -->
       <div class="dropdown me-4">
                    <a class="btn btn-link text-white" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="../images-produits/profile.png" alt="Profile" style="width: 39px; height: 40px;" />
                    </a>

                    <!-- Menu déroulant -->
                    <ul class="dropdown-menu dropdown-menu-end shadow rounded" aria-labelledby="dropdownMenuLink" style="min-width: 220px;">
                        <li>
                            <h6 class="dropdown-header text-dark">
                                Bienvenue,<br>
                                <strong><?php echo $_SESSION['Nom_Part'] . " " . $_SESSION['Prénom_Part']; ?></strong>
                            </h6>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="profileparticipant.php"><i class="fa fa-user me-2"></i> Mon Profile</a></li>
                        <li><a class="dropdown-item" href="déconnexionparticipant.php"><i class="fa fa-sign-out-alt me-2"></i> Déconnexion</a></li>
                    </ul>
                </div>
    </div>
</nav>
<!-- Fin Navbar -->

<!-- Main Content -->
<div class="container py-5">
    <div class="row">
        <!-- Sidebar / Navigation -->
        <div class="col-md-3 mb-4">
            <div class="profile-section">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <?php echo strtoupper(substr($prenom, 0, 1) . substr($nom, 0, 1)); ?>
                    </div>
                    
                </div>
                
                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <button class="nav-link active" id="v-pills-dashboard-tab" data-bs-toggle="pill" data-bs-target="#v-pills-dashboard" type="button" role="tab" aria-controls="v-pills-dashboard" aria-selected="true">
                        <i class="fas fa-tachometer-alt me-2"></i> Tableau de bord
                    </button>
                    <button class="nav-link" id="v-pills-formations-tab" data-bs-toggle="pill" data-bs-target="#v-pills-formations" type="button" role="tab" aria-controls="v-pills-formations" aria-selected="false">
                        <i class="fas fa-graduation-cap me-2"></i> Mes formations
                    </button>
                    <button class="nav-link" id="v-pills-profile-tab" data-bs-toggle="pill" data-bs-target="#v-pills-profile" type="button" role="tab" aria-controls="v-pills-profile" aria-selected="false">
                        <i class="fas fa-user me-2"></i> Profil personnel
                    </button>
                    <button class="nav-link" id="v-pills-settings-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settings" type="button" role="tab" aria-controls="v-pills-settings" aria-selected="false">
                        <i class="fas fa-cog me-2"></i> Paramètres
                    </button>
                    <a href="déconnexionparticipant.php" class="btn btn-outline-danger mb-2">
                        <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                    </a> 
                </div>
            </div>
        </div>
        
        <!-- Main Content Area -->
        <div class="col-md-9">
            <div class="tab-content" id="v-pills-tabContent">
                <!-- Dashboard Tab -->
                <div class="tab-pane fade show active" id="v-pills-dashboard" role="tabpanel" aria-labelledby="v-pills-dashboard-tab">
                    <div class="profile-section">
                        <h3 class="mb-4"><i class="fas fa-tachometer-alt me-2"></i> Tableau de bord</h3>
                        
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="card text-center h-100">
                                    <div class="card-body">
                                        <i class="fas fa-graduation-cap fa-3x mb-3" style="color: #058df5;"></i>
                                        <h5 class="card-title">Formations</h5>
                                        <p class="card-text display-6">
                                            <?php echo getNombreFormationsParticipantParNom($nom_participant); ?>
                                        </p>

                                    </div>
                                </div>
                            </div>
                            
                            
                        </div>
                        
                        <h4 class="mb-3">Formations récentes</h4>
                        <?php if (empty($formations)): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i> Vous êtes inscrit à <?php echo getNombreFormationsParticipantParNom($nom_participant); ?> formations pour le moment.
                                <a href="../Catégorieformations.php" class="alert-link">Découvrez nos formations</a>
                            </div>
                        <?php else: ?>
                            <div class="row">
                                <?php foreach ($formations as $formation): ?>
                                <div class="col-md-6 mb-4">
                                    <div class="card formation-card">
                                        <img src="<?php echo htmlspecialchars($formation['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($formation['titre']); ?>">
                                        <div class="card-body">
                                            <h5 class="card-title"><?php echo htmlspecialchars($formation['titre']); ?></h5>
                                            <div class="progress mb-3">
                                                <div class="progress-bar" role="progressbar" style="width: <?php echo $formation['progression']; ?>%" aria-valuenow="<?php echo $formation['progression']; ?>" aria-valuemin="0" aria-valuemax="100"><?php echo $formation['progression']; ?>%</div>
                                            </div>
                                            <a href="#" class="btn btn-primary">Continuer</a>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
               <!-- Formations Tab -->
                    <div class="tab-pane fade" id="v-pills-formations" role="tabpanel" aria-labelledby="v-pills-formations-tab">
                        <div class="profile-section">
                            <h3 class="mb-4"><i class="fas fa-graduation-cap me-2"></i> Mes formations</h3>
                            
                    <?php 
                        $formations = getFormationsEtMode($nomParticipant);
                            
                            if (empty($formations)): ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i> Vous n'êtes inscrit à aucune formation pour le moment.
                                </div>
                                
                                <div class="text-center mt-4">
                                    <a href="../formations.php" class="btn btn-primary">Découvrir les formations</a>
                                </div>
                            <?php else: ?>
                                <div class="row">
                                    <?php foreach ($formations as $formation): ?>
                                        <div class="col-md-6 mb-4">
                                            <div class="card formation-card">
                                                <div class="card-body">
                                                    <h5 class="card-title"><?php echo htmlspecialchars($formation['Titre_F']); ?></h5>
                                                    <p class="card-text">
                                                        <strong> Mode :  </strong>
                                                        <span style="color: <?php echo ($formation['mode'] === 'Présentiel') ? 'green' : 'blue'; ?>">
                                                            <?php echo htmlspecialchars($formation['mode']); ?>
                                                        </span>
                                                    </p>

                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                <!-- Profile Tab -->
                <div class="tab-pane fade" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                    <div class="profile-section">
                        <h3 class="mb-4"><i class="fas fa-user me-2"></i> Profil personnel</h3>
                        
                        <form id="profile-form">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="nom" class="form-label">Nom</label>
                                    <input type="text" class="form-control" id="nom" value="<?php echo htmlspecialchars($nom); ?>" readonly>
                                </div>
                                <div class="col-md-6">
                                    <label for="prenom" class="form-label">Prénom</label>
                                    <input type="text" class="form-control" id="prenom" value="<?php echo htmlspecialchars($prenom); ?>" readonly>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" value="<?php echo htmlspecialchars($email); ?>" readonly>
                            </div>
                            
                            <div class="mb-3">
                                <label for="telephone" class="form-label">Téléphone</label>
                                <input type="tel" class="form-control" id="telephone" value="<?php echo htmlspecialchars($telephone); ?>" readonly>
                            </div>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i> Pour modifier vos informations personnelles, veuillez passer la section paramétres.
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Settings Tab -->
                <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="v-pills-settings-tab">
                    <div class="profile-section">
                        <h3 class="mb-4"><i class="fas fa-cog me-2"></i> Paramètres</h3>
                        
                        <div class="mb-4">
                            <h5>Changer le mot de passe</h5>
                            <form id="password-form">
                                <div class="mb-3">
                                    <label for="current-password" class="form-label">Mot de passe actuel</label>
                                    <input type="password" class="form-control" id="current-password" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="new-password" class="form-label">Nouveau mot de passe</label>
                                    <input type="password" class="form-control" id="new-password" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="confirm-password" class="form-label">Confirmer le nouveau mot de passe</label>
                                    <input type="password" class="form-control" id="confirm-password" required>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
                            </form>
                        </div>
                        
                        <hr>
                        
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3 text-center text-md-start">
                <a href="#">
                    <img src="../images/logo.png" alt="Waialys Formation Logo" class="footer-logo">
                </a>
            </div>
            <div class="col-md-6">
                <ul class="nav justify-content-end footer-nav" style="font-weight: 550;">
                    <li class="nav-item"><a class="nav-link" href="../accueil.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="../Catégorieformations.php">Formations</a></li>
                    <li class="nav-item"><a class="nav-link" href="../index.php">Produits</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                </ul>
            </div>
        </div>
        <div><p class="slogan">Votre partenaire en formation qui vous accompagne vers l'expertise.</p></div>
        <div class="row align-items-center footer-bottom">
            <div class="col-md-6 text-center text-md-start">
                <p class="copyright">© <?php echo date('Y'); ?> Waialys Tous les droits sont réservés.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="#" class="legal-link">Mentions Légales</a>
                <a href="#" class="legal-link">CGV</a>
                <div class="social-icons d-inline-block ms-2 text-md-end">
                    <a href="https://www.linkedin.com/company/waialys-formation/" class="social-icon linkedin"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="https://www.facebook.com/WaialysFormation?locale=fr_FR" class="social-icon facebook"><i class="fa-brands fa-facebook"></i></a>
                    <a href="https://www.instagram.com/waialys_formation/" class="social-icon instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://api.whatsapp.com/send?phone=%2B21622044645" class="social-icon whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.js"></script>
<script>
$(document).ready(function() {
    // Gestion du formulaire de changement de mot de passe
    $('#password-form').submit(function(e) {
        e.preventDefault();
        
        var currentPassword = $('#current-password').val();
        var newPassword = $('#new-password').val();
        var confirmPassword = $('#confirm-password').val();
        
        if (newPassword !== confirmPassword) {
            Swal.fire({
                icon: 'error',
                title: 'Erreur',
                text: 'Les nouveaux mots de passe ne correspondent pas.',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        // Simulation de changement de mot de passe réussi
        Swal.fire({
            icon: 'success',
            title: 'Succès',
            text: 'Votre mot de passe a été modifié avec succès.',
            confirmButtonText: 'OK'
        });
        
        // Réinitialiser le formulaire
        this.reset();
    });
    
    // Gestion des préférences de notification
    $('.form-check-input').change(function() {
        // Ici, vous pourriez ajouter du code pour enregistrer les préférences en temps réel
    });
    
    // Bouton d'enregistrement des préférences
    $('.btn-primary').click(function() {
        if ($(this).text() === 'Enregistrer les préférences') {
            Swal.fire({
                icon: 'success',
                title: 'Succès',
                text: 'Vos préférences ont été enregistrées.',
                confirmButtonText: 'OK'
            });
        }
    });
});
</script>
</body>
</html>