<?php
session_start();
include "../inclu/functions.php"; // Connexion à la base
$conn = connect();

// Si le panier existe et que l'utilisateur est connecté
if (isset($_SESSION['panier'], $_SESSION['Id_Cl'])) {
    try {
        $total = $_SESSION['panier'][1] ?? 0;
        $IDclient = $_SESSION['Id_Cl'];
        $commandes = $_SESSION['panier'][3] ?? [];
        $date_creation = date("Y-m-d");

        // Insérer le panier
        $requette_panier = "INSERT INTO panier (Id_Cl, Total_Pn, Date_création, mode_paiement, etat_Pn) 
                            VALUES (:id_client, :total, :date_creation, 'Paiement en ligne', 'En cours')";
        $stmt = $conn->prepare($requette_panier);
        $stmt->execute([
            ':id_client' => $IDclient,
            ':total' => $total,
            ':date_creation' => $date_creation
        ]);

        $panier_id = $conn->lastInsertId();

        // Insérer les commandes liées
        foreach ($commandes as $commande) {
            $quantite_commander = $commande[0] ?? 0;
            $nom_produit = $commande[3] ?? '';
            $total_commande = $commande[1] ?? 0;

            $requette_commande = "INSERT INTO commande (quantité_CM, total_CM, panier, Nom_produit) 
                                  VALUES (:quantite, :total, :panier_id, :nom_produit)";
            $stmt = $conn->prepare($requette_commande);
            $stmt->execute([
                ':quantite' => $quantite_commander,
                ':total' => $total_commande,
                ':panier_id' => $panier_id,
                ':nom_produit' => $nom_produit
            ]);
        }

        // Vider le panier après enregistrement
        unset($_SESSION['panier']);
    } catch (PDOException $e) {
        // Gérer les erreurs (optionnel : logger l’erreur)
    }
}

// Récupération ID paiement (optionnel)
$paymentId = $_GET['paymentId'] ?? null;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement Réussi</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert2/11.16.1/sweetalert2.min.js"></script>
</head>
<body>
    <audio id="successSound" src="../sounds/paiement.mp3" preload="auto"></audio>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const sound = document.getElementById('successSound');

            sound.play().catch(e => {
                document.body.onclick = () => sound.play();
            });

            Swal.fire({
                title: "Paiement réussi 🎉",
                icon: "success",
                html: `<p>Merci pour votre commande. Nous avons en cours de traiter leur facture et de l'envoyer par email</p>`,
                confirmButtonText: "Retour à l'accueil",
                confirmButtonColor: '#3085d6',
                allowOutsideClick: false,
                didOpen: () => sound.play().catch(() => {}),
                willClose: () => {
                    setTimeout(() => {
                        window.location.href = "../index.php";
                    }, 2000);
                }
            });
        });
    </script>
</body>
</html>
