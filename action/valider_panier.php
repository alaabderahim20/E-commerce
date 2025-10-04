<?php
session_start(); // Démarre la session 

include "../inclu/functions.php"; // Inclut la fonction de connexion
$conn = connect(); 

// Fonction pour enregistrer les commandes et mettre à jour le stock
function enregistrerCommandeEtMajStock($conn) {
    // Récupère le dernier ID inséré 
    $panier_id = $conn->lastInsertId();

    // Récupération des commandes depuis la session
    $commandes = $_SESSION['panier'][3] ?? [];

    foreach ($commandes as $commande) {
        $quantite_commander = $commande[0] ?? 0;
        $total_commande = $commande[1] ?? 0;
        $nom_produit = $commande[3] ?? '';

        // Recherche l'ID du produit et le stock disponible
        $stmt_id = $conn->prepare("
            SELECT p.Id_p, s.Quantité 
            FROM produits p 
            JOIN stock s ON p.Id_p = s.Id_produit 
            WHERE p.Nom_p = :nom LIMIT 1
        ");
        $stmt_id->execute([':nom' => $nom_produit]);
        $produit = $stmt_id->fetch();

        if ($produit) {
            $id_produit = $produit['Id_p'];
            $stock_disponible = $produit['Quantité'];

            // Ajuste la quantité commandée si elle dépasse le stock disponible
            if ($quantite_commander > $stock_disponible) {
                $quantite_commander = $stock_disponible;
                $_SESSION['message'] = "Stock insuffisant pour $nom_produit. Quantité ajustée à $stock_disponible.";
            }

            if ($quantite_commander > 0) {
                
               
               

                // Met à jour le stock (décrémente la quantité)
                $stmt_stock = $conn->prepare("UPDATE stock SET Quantité = Quantité - :qte WHERE Id_produit = :id");
                $stmt_stock->execute([
                    ':qte' => $quantite_commander,
                    ':id' => $id_produit
                ]);
            } else {
                $_SESSION['message'] = "Le produit $nom_produit est en rupture de stock.";
            }
        } else {
            $_SESSION['message'] = "Produit $nom_produit introuvable.";
        }
    }
}

// -------------------- Traitement du paiement en ligne --------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mode']) && $_POST['mode'] === 'Paiement en ligne') {
    try {
        $total = $_SESSION['panier'][1] ?? 0;
        $IDclient = $_SESSION['Id_Cl'] ?? null;

        // Vérifie que le client est connecté et que le total est valide
        if (!$IDclient || $total <= 0) {
            echo "montant_invalide";
            exit;
        }

        // Vérifie la disponibilité du stock pour chaque produit
        $commandes = $_SESSION['panier'][3] ?? [];
        $stock_suffisant = true;
        foreach ($commandes as $commande) {
            $quantite_commander = $commande[0] ?? 0;
            $nom_produit = $commande[3] ?? '';

            $stmt_stock = $conn->prepare("
                SELECT s.Quantité 
                FROM produits p 
                JOIN stock s ON p.Id_p = s.Id_produit 
                WHERE p.Nom_p = :nom LIMIT 1
            ");
            $stmt_stock->execute([':nom' => $nom_produit]);
            $produit = $stmt_stock->fetch();

            if ($produit && $quantite_commander > $produit['Quantité']) {
                $stock_suffisant = false;
                exit; // Stock insuffisant, arrêt du script
            }
        }

        // Si stock suffisant, on enregistre la commande
        if ($stock_suffisant) {
            enregistrerCommandeEtMajStock($conn);
            echo "ok";
            exit;
        }
    } catch (PDOException $e) {
        header("Location: ../panier.php?payment_error=1");
        exit;
    }
}

// -------------------- Traitement du paiement à la livraison --------------------
if (isset($_GET['mode']) && $_GET['mode'] === 'livraison') {
    try {
        $total = $_SESSION['panier'][1] ?? 0;
        $IDclient = $_SESSION['Id_Cl'] ?? null;

        // Vérifie que le client est connecté et que le total est valide
        if (!$IDclient || $total <= 0) {
            header("Location: ../panier.php?payment_error=1");
            exit;
        }

        // Vérifie la disponibilité du stock pour chaque produit
        $commandes = $_SESSION['panier'][3] ?? [];
        $stock_suffisant = true;
        $messages_erreur = [];

        foreach ($commandes as $commande) {
            $quantite_commander = $commande[0] ?? 0;
            $nom_produit = $commande[3] ?? '';

            $stmt_stock = $conn->prepare("
                SELECT s.Quantité 
                FROM produits p 
                JOIN stock s ON p.Id_p = s.Id_produit 
                WHERE p.Nom_p = :nom LIMIT 1
            ");
            $stmt_stock->execute([':nom' => $nom_produit]);
            $produit = $stmt_stock->fetch();

            if ($produit && $quantite_commander > $produit['Quantité']) {
                $stock_suffisant = false;
                $messages_erreur[] = "Stock insuffisant pour \"$nom_produit\". Quantité disponible : {$produit['Quantité']}.";
            }
        }

        if (!$stock_suffisant) {
            $_SESSION['message'] = implode("<br>", $messages_erreur);
            header("Location: ../panier.php?stock_error=1");
            exit;
        }

        // Si stock suffisant, on enregistre la commande
        $conn->beginTransaction();
        try {
            // Mettre à jour le stock d'abord
            enregistrerCommandeEtMajStock($conn);

            // Enregistrer le panier
            $date_creation = date("Y-m-d");
            $requette_panier = "INSERT INTO panier (Id_Cl, Total_Pn, Date_création, mode_paiement, etat_Pn) 
                                VALUES (:id_client, :total, :date_creation, 'Paiement à la livraison', 'En cours')";
            $stmt = $conn->prepare($requette_panier);
            $stmt->execute([
                ':id_client' => $IDclient,
                ':total' => $total,
                ':date_creation' => $date_creation
            ]);

            $panier_id = $conn->lastInsertId();

            // Enregistrer les commandes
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

            // Valider la transaction
            $conn->commit();

            // Vider le panier
            unset($_SESSION['panier']);
            
            // Redirection vers la page de succès
            header("Location: ../panier.php?success=1");
            exit;
        } catch (Exception $e) {
            $conn->rollBack();
            header("Location: ../panier.php?payment_error=1");
            exit;
        }
    } catch (PDOException $e) {
        header("Location: ../panier.php?payment_error=1");
        exit;
    }
}

// Si aucun mode de paiement n'est détecté
header("Location: ../panier.php");
exit;
?>
