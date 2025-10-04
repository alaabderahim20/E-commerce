<?php
session_start();

include "inclu/functions.php";

$conn = connect();

// Initialize cart if not set
if (!isset($_SESSION['panier'])) {
    $_SESSION['panier'] = [
        1 => 0, // Total
        3 => []  // Commands
    ];
}

$total_panier = isset($_SESSION['panier'][1]) ? $_SESSION['panier'][1] : 0;
$commandes = isset($_SESSION['panier'][3]) && is_array($_SESSION['panier'][3]) ? $_SESSION['panier'][3] : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Page Panier</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Styles & Librairies -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style1.css">
    <link rel="stylesheet" href="css/stylepanier.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <!-- Sweet Alert 2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- html2pdf pour télécharger le devis -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>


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



    </style>

</head>
<body>



<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <!-- Logo on the left -->
        <a class="navbar-brand" href="#">
            <img src="images/logo.png" alt="Waialys Formation Logo" class="navbar-logo">
        </a>

        <!-- Toggler button for mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Centered navigation links -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav" style="font-weight: 550;">
                <li class="nav-item">
                    <a class="nav-link" href="accueil.php">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="Catégorieformations.php">Formations</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Produits</a>
                </li>
               
                <li class="nav-item">
                    <a class="nav-link" href="accueil.php/#contact">Contact</a>
                </li>
            </ul>
        </div>

        <!-- Barre de recherche -->
        <form class="d-flex align-items-center" action="index.php" method="POST">
            <input class="form-control me-2" type="search" placeholder="Chercher Produit ..." aria-label="Search" style="width: 180px; height: 38px;" name="search">
            <div>
                <button class="btn btn1-outline-light ms-auto me-5" type="submit"><i class="fa-solid fa-magnifying-glass fa-beat-fade"></i></button>
            </div>
        </form>

        <!-- Profil icon -->
        <div class="dropdown me-4">
            <a class="btn btn-link text-white" href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="images-produits/profile.png" alt="Profile" style="width: 39px; height: 40px;" />
            </a>

            <!-- Menu déroulant -->
            <ul class="dropdown-menu dropdown-menu-end shadow rounded" aria-labelledby="dropdownMenuLink" style="min-width: 220px;">
                <li>
                    <h6 class="dropdown-header text-dark">
                        Bienvenue,<br>
                        <strong><?php echo htmlspecialchars($_SESSION['Nom_Cl'] . " " . $_SESSION['Prénom_Cl']); ?></strong>
                    </h6>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="Client/profile.php"><i class="fa fa-user me-2"></i> Mon Profile</a></li>
                <li><a class="dropdown-item" href="Client/déconnexion.php"><i class="fa fa-sign-out-alt me-2"></i> Déconnexion</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Fin Navbar -->

<div class="container padding-bottom-3x mb-1">
    <div class="alert alert-info alert-dismissible fade show text-center fs-4 mt-4">
        <i class="fa fa-shopping-cart text-success me-2"></i> Votre Panier de Produit
    </div>

    <?php if (empty($commandes)) : ?>
        <div class="alert alert-warning text-center mt-5 p-5 fs-3" style="font-weight: 800; font-size: 2.5rem; border: 3px solid #ffc107; border-radius: 1rem;">
            <i class="fa fa-info-circle text-danger me-4" style="font-size: 3rem;"></i>
            Votre panier est vide.
        </div>


        <div class="text-center my-4">
            <a class="btn btn-outline-primary btn-lg shadow-sm" href="index.php">
                <i class="fas fa-arrow-left me-2"></i> Retour à la page produit
            </a>
        </div>


    <?php else : ?>
        <div class="table-responsive shopping-cart">
            <table class="table">
                <thead>
                    <tr>
                        <th class="text-center">Numéro</th>
                        <th class="text-center">Produit</th>
                        <th class="text-center">Quantité</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach ($commandes as $index => $commade) {
                        echo '
                        <tr>
                            <td class="text-center">'.($index + 1).'</td>
                            <td class="text-center">
                                <h4 class="product-title">'.htmlspecialchars($commade[3]).'</h4>
                            </td>
                            <td class="text-center">'.htmlspecialchars($commade[0]).' Pièce(s)</td>
                            <td class="text-center">
                                <a class="btn btn-sm btn-outline-primary me-2" href="#" onclick="editQuantity(event, '.$index.','.$commade[0].')" title="Modifier">
                                    <i class="fa fa-edit"></i>
                                </a>
                                <a class="btn btn-sm btn-outline-danger" onclick="return popUpDeleteCategorie(event, \''.$index.'\')" href="action/supprimer_produit_de_panier.php?id='.$index.'" title="Supprimer">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </td>
                        </tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- Bouton Demande de devis -->
        <?php
            $nomClient = htmlspecialchars($_SESSION['Nom_Cl'].' '. $_SESSION['Prénom_Cl']); 
            $emailClient = htmlspecialchars($_SESSION['email_Cl']);
            $entrepriseClient = isset($_SESSION['entreprise_Cl']) ? htmlspecialchars($_SESSION['entreprise_Cl']) : 'Non spécifiée';
            $annee = date("Y");
            $numero = 456; // récupère ce numéro dynamiquement depuis la BDD si besoin
            $numeroDevis = $annee . '-' . str_pad($numero, 5, '0', STR_PAD_LEFT);

            
            $tauxTVA = [];

            foreach ($commandes as $commande) {
                $Nomproduit = $commande[3]; // Nom du produit
                $stmt = $conn->prepare("SELECT TVA_p FROM produits WHERE Nom_p = ?");
                $stmt->execute([$Nomproduit]);
                $produit = $stmt->fetch();

                if ($produit) {
                    $tauxTVA[$Nomproduit] = $produit['TVA_p'];
                } else {
                    $tauxTVA[$Nomproduit] = 0.19; // Valeur par défaut si le produit n'est pas trouvé
                }
            }


            // Convertir les taux de TVA en JSON pour l'utiliser en JavaScript
            $tauxTVAJson = json_encode($tauxTVA);
            ?>

        

        <button type="button" class="btn btn-outline-secondary mt-3" id="demandeDevisBtn">
            <i class="fa fa-file-invoice"></i> Demander un devis
        </button>

        <div class="shopping-cart-footer">
            
            <div class="my-5 d-flex justify-content-center">
                <a class="btn btn-outline-primary btn-lg shadow-sm ms-n3" href="index.php">
                    <i class="fas fa-arrow-left me-2"></i> Retour à la page produit
                </a>
            </div>


            <div class="column">
                <button class="btn btn-success btn-lg" id="validerPanierBtn">
                    <i class="fa fa-check-circle me-1"></i> Valider Panier
                </button>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Footer -->
<footer class="footer-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-3 text-center text-md-start">
                <a href="#">
                    <img src="images/logo.png" alt="Waialys Formation Logo" class="footer-logo">
                </a>
            </div>
            <div class="col-md-6">
                <ul class="nav justify-content-end footer-nav" style="font-weight: 550;">
                    <li class="nav-item"><a class="nav-link" href="accueil.php">Accueil</a></li>
                    <li class="nav-item"><a class="nav-link" href="Catégorieformations.php">Formations</a></li>
                    <li class="nav-item"><a class="nav-link" href="Index.php">Produits</a></li>
                    <li class="nav-item"><a class="nav-link" href="accueil.php/#contact">Contact</a></li>
                </ul>
            </div>
        </div>
        <div>
            <p class="slogan">Votre partenaire en formation qui vous <br> accompagne vers l'expertise.</p>
        </div>
        <div class="row align-items-center footer-bottom">
            <div class="col-md-6 text-center text-md-start">
                <p class="copyright">© 2025 Waialys Tous les droits sont réservés.</p>
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="#" class="legal-link">Mentions Légales</a>
                <a href="#" class="legal-link">CGV</a>
                <div class="social-icons d-inline-block ms-2 text-md-end">
                    <a href="https://www.linkedin.com/company/waialys-formation/" class="social-icon linkedin"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="https://www.facebook.com/WaialysFormation?locale=fr_FR" class="social-icon facebook"><i class="fa-brands fa-facebook"></i></a>
                    <a href="https://www.instagram.com/waialys_formation/" class="social-icon instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://api.whatsapp.com/send?phone=+21622044645" class="social-icon whatsapp"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Zone invisible pour l'export PDF -->
<div id="devisPrintArea" style="display: none;"></div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- jsPDF -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>


<script>
document.getElementById("demandeDevisBtn")?.addEventListener("click", function() {
    // Récupérer les données du panier
    const commandes = <?php echo json_encode($commandes); ?>;
    const nomClient = "<?php echo addslashes($nomClient); ?>";
    const emailClient = "<?php echo addslashes($emailClient); ?>";
    const entrepriseClient = "<?php echo addslashes($entrepriseClient); ?>";
    const numeroDevis = "<?php echo $numeroDevis; ?>";
    const tauxTVA = <?php echo $tauxTVAJson; ?>;
    
    // Générer le contenu du devis
    let produitsHTML = '';
    let totalHT = 0;
    let totalTVA = 0;
    
    commandes.forEach((commande, index) => {
        const quantite = parseInt(commande[0]) || 0;
        const prix = parseFloat(commande[1]) || 0;
        const nomProduit = commande[3] || 'Produit inconnu';
        const montantLigne = prix * quantite;
        totalHT += montantLigne;
        
        const taux = tauxTVA[nomProduit] || 0.19;
        const tvaLigne = montantLigne * taux ;
        totalTVA += tvaLigne;
        
        produitsHTML += `
            <tr>
                <td>${nomProduit}</td>
                <td>${quantite}</td>
                <td>${prix.toFixed(2)} TND</td>
                <td>${montantLigne.toFixed(2)} TND</td>
            </tr>`;
    });

    const tauxTVAMoyen = totalHT > 0 ? (totalTVA / totalHT) * 1 : 0;
    const totalTTC = totalHT + tauxTVAMoyen; // Corrected calculation
    
    const date = new Date().toLocaleDateString('fr-FR');
    const validite = new Date();
    validite.setMonth(validite.getMonth() + 1);
    const validiteStr = validite.toLocaleDateString('fr-FR');
    
    const devisHTML = `
        <div style="font-family: Arial; font-size: 15px; padding: 20px; line-height: 1.7;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <img src="images/logo_page_admin.png" style="width: 200px;" onerror="this.src='images/logo.png';">
                <div style="text-align: right;">
                    <p><strong>WAIALYS FORMATION</strong><br>
                    info@waialysformation.com<br>
                     22 044 645<br>
                    2éme étage, Planet Food, <br> Avenue Yasser Arafat Sahloul, <br> Sousse, Tunisia, 4050</p>
                </div>
            </div>

            <h2 style="text-align: center; margin: 30px 0 20px;"><strong>DEMANDE DE DEVIS</strong></h2>

            <p><strong>Nom & Prénom :</strong> ${nomClient}<br>
            <strong>Email :</strong> ${emailClient}<br>
            <strong>Entreprise :</strong> ${entrepriseClient}<br>
            <strong>Numéro de devis :</strong> ${numeroDevis}<br>
            <strong>Date :</strong> ${date}</p>

            <table border="1" cellspacing="0" cellpadding="10" style="width: 100%; border-collapse: collapse; margin-top: 20px;">
                <thead style="background-color: #f0f0f0;">
                    <tr>
                        <th>DESCRIPTION</th>
                        <th>QUANTITÉ</th>
                        <th>PRIX UNIT.</th>
                        <th>MONTANT</th>
                    </tr>
                </thead>
                <tbody>
                    ${produitsHTML}
                </tbody>
            </table>

            <div style="margin-top: 20px; text-align: center;">
                <p><strong>Total HT :</strong> ${totalHT.toFixed(2)} TND</p>
                <p><strong>TVA :</strong> ${tauxTVAMoyen.toFixed(0)}%</p>
                <p><strong>Total TTC :</strong> ${totalTTC.toFixed(2)} TND</p>
            </div>

            <p style="margin-top: 30px;">
                Le présent devis est valable jusqu'au <strong>${validiteStr}</strong>.
            </p>
            <p>Cordialement,<br>Waialys Formation</p>
        </div>`;
    
    // Ici vous pouvez ajouter le code pour afficher ou envoyer le devis
    console.log(devisHTML);
    // Insère le HTML dans la zone invisible pour l'export PDF
    document.getElementById("devisPrintArea").innerHTML = devisHTML;
    
    // Affiche dans SweetAlert avec bouton de validation
    Swal.fire({
        title: 'Demande de Devis',
        html: devisHTML,
        width: "70%",
        showCancelButton: true,
        showDenyButton: true,
        confirmButtonText: '<i class="fas fa-download"></i> Télécharger PDF',
        denyButtonText: 'Valider le devis',
        cancelButtonText: 'Fermer',
        confirmButtonColor: '#3085d6',
        denyButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        preConfirm: () => {
            // Utiliser html2pdf au lieu de jsPDF
            return new Promise((resolve) => {
                // Créer une copie du contenu pour le PDF
                const element = document.getElementById('devisPrintArea').cloneNode(true);
                element.style.display = 'block';
                
                const opt = {
                    margin: [10, 10, 10, 10],
                    filename: `Devis_${numeroDevis}.pdf`,
                    image: { type: 'jpeg', quality: 0.98 },
                    html2canvas: { scale: 2, useCORS: true },
                    jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
                };
                
                // Générer le PDF
                html2pdf().from(element).set(opt).save().then(() => {
                    resolve(false); // Ne pas fermer la boîte de dialogue
                }).catch(err => {
                    console.error('Erreur PDF:', err);
                    Swal.showValidationMessage(`Erreur: ${err.message || 'Impossible de générer le PDF'}`);
                    resolve(false);
                });
            });
        },
        preDeny: () => {
            // Envoyer un email et valider le devis
            envoyerEmailDevis(nomClient, emailClient, entrepriseClient, numeroDevis, totalTTC);
            return true; // Pour fermer la boîte de dialogue
        }
    });
});

function editQuantity(event, index, currentQuantity) {
    event.preventDefault();
    Swal.fire({
        title: 'Modifier la quantité',
        input: 'number',
        inputLabel: 'Nouvelle quantité',
        inputValue: currentQuantity,
        inputAttributes: {
            min: 1,
            step: 1
        },
        showCancelButton: true,
        confirmButtonText: 'Modifier',
        cancelButtonText: 'Annuler',
        inputValidator: (value) => {
            if (!value || value < 1) {
                return 'La quantité doit être au moins 1 !';
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            const newQuantity = parseInt(result.value);
            fetch('action/modifier_quantite_panier.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    'index': index,
                    'quantity': newQuantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Quantité modifiée !',
                        text: 'La quantité a été mise à jour.',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: data.message || 'Une erreur est survenue lors de la modification.'
                    });
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Une erreur est survenue lors de la modification.'
                });
            });
        }
    });
}

function envoyerEmailDevis(nomClient, emailClient, entrepriseClient, numeroDevis, montantTTC) {
    Swal.fire({
        title: 'Envoi en cours...',
        html: 'Nous envoyons votre demande de devis',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch('action/envoyer_email_devis.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: new URLSearchParams({
            'nomClient': nomClient,
            'emailClient': emailClient,
            'entrepriseClient': entrepriseClient,
            'numeroDevis': numeroDevis,
            'montantTTC': montantTTC
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Devis validé !',
                text: 'Votre devis a été envoyé avec succès à Waialys_Formation. Vous pouvez maintenant procéder au paiement.',
                confirmButtonText: 'Procéder au paiement'
            }).then((result) => {
                if (result.isConfirmed) {
                    afficherOptionsPaiement();
                }
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Erreur',
                text: data.message || 'Une erreur est survenue lors de l\'envoi du devis.'
            });
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        Swal.fire({
            icon: 'error',
            title: 'Erreur',
            text: 'Une erreur est survenue lors de l\'envoi du devis.'
        });
    });
}

function afficherOptionsPaiement() {
    Swal.fire({
        title: '<i class="fa fa-credit-card text-primary me-2"></i>Choisissez le mode de paiement',
        icon: 'question',
        showDenyButton: true,
        showCancelButton: true,
        confirmButtonText: '<i class="fa fa-truck"></i> Paiement à la livraison',
        denyButtonText: '<i class="fa fa-credit-card"></i> Paiement en ligne',
        cancelButtonText: 'Annuler',
        confirmButtonColor: '#f0ad4e',
        denyButtonColor: '#5bc0de',
        cancelButtonColor: '#6c757d',
        width: '800px'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "action/valider_panier.php?mode=livraison";
        } else if (result.isDenied) {
            fetch("action/valider_panier.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "mode=Paiement en ligne"
            })
            .then(response => response.text())
            .then(data => {
                const trimmed = data.trim();
                if (trimmed === "ok") {
                    window.location.href = "Paiement/konnect_checkout.php";
                } else if (trimmed === "montant_invalide") {
                    Swal.fire("Erreur", "Montant ou utilisateur invalide. Veuillez vous reconnecter.", "error");
                } else if (trimmed === "erreur_bdd") {
                    Swal.fire("Erreur", "Erreur de base de données. Réessayez plus tard.", "error");
                } else {
                    Swal.fire("Erreur", "Impossible de valider le panier.", "error");
                }
            })
            .catch(error => {
                console.error("Erreur:", error);
                Swal.fire("Erreur", "Une erreur s'est produite.", "error");
            });
        }
    });
}

function popUpDeleteCategorie(event, index) {
    event.preventDefault();
    const lien = `action/supprimer_produit_de_panier.php?id=${index}`;

    Swal.fire({
        title: 'Êtes-vous sûr ?',
        text: 'Vous allez supprimer ce produit du panier.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = lien;
        }
    });

    return false;
}

document.getElementById("validerPanierBtn")?.addEventListener("click", function(e) {
    e.preventDefault();
    afficherOptionsPaiement();
});

</script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('success') === '1') {
        Swal.fire({
            icon: 'success',
            title: 'Succès',
            html: 'Votre panier a été validé avec succès.<br><br>' +
                  '<strong style="color: #FFA500;">Paiement à la livraison</strong> <i class="fa fa-truck" style="color: #FFA500;"></i> !<br><br>' +
                  '<strong style="color: red;">Le frais de livraison ajusté selon la taille du produit</strong>',
            showCancelButton: true,
            confirmButtonText: 'OK',
            cancelButtonText: 'Voir la facture',
            reverseButtons: true
        }).then((result) => {
            window.history.replaceState({}, document.title, window.location.pathname);
            if (result.isDismissed) {
                // Redirection vers facture.php
                window.location.href = 'facture.php';
            }
        });
    }
});
</script>

<?php if (isset($_SESSION['message'])): ?>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        Swal.fire({
            icon: 'warning',
            title: 'Attention',
            text: <?= json_encode($_SESSION['message']) ?>,
            confirmButtonText: 'OK',
            confirmButtonColor: '#3085d6'
        });
    });
</script>
<?php unset($_SESSION['message']); ?>
<?php endif; ?>

</body>
</html>