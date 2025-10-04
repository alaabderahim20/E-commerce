<?php
session_start();
include "inclu/functions.php";

if (!isset($_GET['id'])) {
    die("Formation introuvable.");
}

$id_formation = $_GET['id'];
$formation = getFormation($id_formation);

if (!$formation) {
    die("Aucune formation trouvée avec cet ID.");
}

// Pour titre dynamique dans le header
$titre_formation = $formation['Titre_F'];
$sous_titre_formation = "Découvrez tous les détails de cette formation professionnelle";

// Traitement du bouton "S'inscrire pour continuer"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_inscrire'])) {
    if (isset($_SESSION['Id_Part'])) {
        header("Location: inscrire_formation.php?id=" . urlencode($id_formation));
        exit();
    } else {
        $alerte_inscription = true;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails de la Formation - WaialysFormation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Styles externes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style1.css">
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.3/dist/sweetalert2.all.min.js"></script>

    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background: #f7f9fc;
        }

        .header {
            background: linear-gradient(135deg, #28c9e4, #165bba);
            color: white;
            padding: 60px 0;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
        }

        .formation-img {
            max-width: 100%;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .details-section {
            padding: 40px 0;
        }

        .btn-gradient {
            background: linear-gradient(to right, #28c9e4, #165bba);
            color: #fff;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-gradient:hover {
            background: linear-gradient(to right, #165bba, #28c9e4);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#"><img src="images/logo.png" alt="Waialys Logo" class="navbar-logo"></a>
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav" style="font-weight: 550;">
                <li class="nav-item"><a class="nav-link" href="accueil.php">Accueil</a></li>
                <li class="nav-item"><a class="nav-link" href="Catégorieformations.php">Formations</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php">Produits</a></li>
                <li class="nav-item"><a class="nav-link" href="accueil.php/#contact">Contact</a></li>
            </ul>
        </div>
        <div class="d-flex align-items-center">
            <a href="Participant/connexionparticipant.php" class="bnt-connexion me-2">
                <img src="images-produits/add.png" alt="Connecter" class="me-2" width="48" title="Connecter">            
            </a>
            <a href="Participant/inscription_participant.php" class="btn btn-outline-light ms-auto me-2">S'inscrire</a>
        </div>
    </div>
</nav>

<!-- Header dynamique -->
<?php if (isset($titre_formation)) : ?>
    <div class="header text-center">
        <h1><?= htmlspecialchars($titre_formation) ?></h1>
        <p class="lead mt-3"><?= htmlspecialchars($sous_titre_formation) ?></p>
    </div>
<?php endif; ?>

<!-- Contenu principal -->
<div class="container details-section">
    <div class="row g-5" data-aos="fade-up">
        <div class="col-lg-6">
            <img src="images/<?= htmlspecialchars($formation['image_F']) ?>" alt="Image formation" class="formation-img">
        </div>
        <div class="col-lg-6">
            <h3 class="mb-3">Description</h3>
            <p><?= nl2br(htmlspecialchars($formation['Détails_F'])) ?></p>

            <div class="p-4 bg-light rounded shadow-sm mb-4">
                <h5>Durée de formation : <span class="text-primary fw-bold"><?= $formation['durée_F'] ?> Mois</span></h5>
                <h5><i class="fa-solid fa-award me-2" style="color: #28a745;"></i> <span class="text-success fw-bold">Certification reconnue par l'État</span></h5>
                <h5 class="mt-3"><i class="fa-solid fa-award me-2" style="color:rgb(97, 158, 244);"></i> <span class="fw-bold" style="color:rgb(97, 158, 244);">Stage de 1 mois</span></h5>
            </div>

            <!-- Alerte SweetAlert2 si non connecté -->
            <?php if (isset($alerte_inscription) && $alerte_inscription): ?>
                <script>
                   Swal.fire({
                        icon: 'warning',
                        title: 'Inscription requise',
                        html: "Vous devez d'abord vous <strong>inscrire</strong> sur la plateforme pour continuer.",
                        showCancelButton: true,
                        cancelButtonText: 'Fermer',
                        confirmButtonText: 'Créer un compte',
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#d33',
                        footer: '<a href="Participant/connexionparticipant.php">Vous avez déjà un compte ? Connectez-vous ici</a>'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = 'Participant/inscription_participant.php';
                        }
                    });

                </script>
            <?php endif; ?>

            <!-- Bouton d'inscription -->
            <form method="post">

                <button type="submit" name="btn_inscrire" class="btn btn-gradient mt-4 w-100">
                    <i class="fa-solid fa-user-plus me-2"></i> S'inscrire pour continuer
                </button>
            </form>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="formations.php" class="btn btn-outline-secondary">&larr; Retour aux Formations</a>
    </div>
</div>

<!-- Footer -->
<footer class="footer-section mt-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3 text-center text-md-start">
                <a href="#"><img src="images/logo.png" alt="Waialys Logo" class="footer-logo"></a>
            </div>
            <div class="col-md-6">
                <ul class="nav justify-content-end footer-nav" style="font-weight: 550;">
                    <li class="nav-item"><a class="nav-link" href="accueil.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="Catégorieformations.php">Formations</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php">Produits</a></li>
                    <li class="nav-item"><a class="nav-link" href="accueil.php/#contact">Contact</a></li>
                </ul>
            </div>
        </div>
        <div class="text-center mt-3">
            <p class="slogan">Votre partenaire en formation qui vous <br> accompagne vers l’expertise.</p>
        </div>
        <div class="row align-items-center footer-bottom mt-3">
            <div class="col-md-6 text-center text-md-start">
                <p class="copyright">© 2025 Waialys Tous les droits sont réservés.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="#" class="legal-link">Mentions Légales</a>
                <a href="#" class="legal-link">CGV</a>
                <div class="social-icons d-inline-block ms-2 text-md-end">
                    <a href="https://www.linkedin.com/company/waialys-formation/" class="social-icon linkedin"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="https://www.facebook.com/WaialysFormation" class="social-icon facebook"><i class="fa-brands fa-facebook"></i></a>
                    <a href="https://www.instagram.com/waialys_formation/" class="social-icon instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://api.whatsapp.com/send?phone=+21622044645" class="social-icon whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init();
</script>
</body>
</html>
