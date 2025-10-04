<?php

function connect(){

//Connexion vers base de données

$servername="localhost";
$DBuser="root";
$DBpassword="";
$DBname="waialysformation";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$DBname", $DBuser, $DBpassword);
    // set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Connected successfully";
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}

return $conn;

}

function getAllProduits(){

   $conn = connect();

    //Création de la réquette 

    $requette = "SELECT * FROM produits";

    //éxecution de la réquette 

    $resulat = $conn->query($requette);

    //résultat de la requette 

    $produits = $resulat->fetchAll();

    return $produits;

}


function searchProduits($mot){

    $conn = connect();


    //Création de la réquette 

    $requette = "SELECT * FROM produits WHERE Nom_p LIKE '%$mot%'";

    //éxecution de la réquette 

    $resulat = $conn->query($requette);

    //résultat de la réquette 

    $produits = $resulat->fetchAll();

    return $produits;


}


  
function getProduitById($id){

    $conn = connect();


    //Création de la réquette 

    $requette = "SELECT * FROM produits WHERE Id_p=$id";

    //éxecution de la réquette 

    $resulat = $conn->query($requette);

    //résultat de la réquette 

    $produit = $resulat->fetch();
    
    return $produit;

}


function AddClient($data) {
    // Vérifier si toutes les données nécessaires sont présentes
    if (!isset($data['mot_passe']) || !isset($data['nom']) || !isset($data['prenom']) || !isset($data['email']) || !isset($data['tel']) || !isset($data['entreprise'])) {
        return false; // Si une des clés est manquante, retour false
    }

   
    $conn = connect();

    // Sécurisation du mot de passe
    $mothash = md5($data['mot_passe']); 

    // Création de la requête
    $requette = "INSERT INTO client (Nom_Cl, Prénom_Cl, email_Cl, mot_passe_Cl, tel_Cl, entreprise_Cl) 
                 VALUES (
                    '" . $data["nom"] . "',
                    '" . $data["prenom"] . "',
                    '" . $data["email"] . "',
                    '" . $mothash . "',
                    '" . $data["tel"] . "',
                     '" . $data["entreprise"] . "'

                 )";

    // Exécution de la requête
    $resulat = $conn->query($requette);

    // Vérifier si la requête a réussi
    return $resulat ? true : false;
}




function AddParticipant($data) {
    $conn = connect();
    $mothash = md5($data['mot_passe']); // Pour plus de sécurité, utilise password_hash()

    // Création de la requête
    $requette = "INSERT INTO participant (Nom_Part, Prénom_Part, email_Part, mot_passe_Part, tel_Part) 
                 VALUES (
                    '" . $data["nom"] . "',
                    '" . $data["prenom"] . "',
                    '" . $data["email"] . "',
                    '" . $mothash . "',
                    '" . $data["tel"] . "'
                 )";

    // Exécution
    $resulat = $conn->query($requette);

    return $resulat ? true : false;
}


function AddAdmin($data) {
    $conn = connect();
    $mothash = md5($data['Mot_pass_Ad']); // Pour plus de sécurité, utilise password_hash()

    // Création de la requête
    $requette = "INSERT INTO administrateur (Nom_Ad, Email_Ad, Mot_pass_Ad, Tel_Ad) 
                 VALUES (
                    '" . $data["nom"] . "',
                    '" . $data["email"] . "',
                    '" . $mothash . "',
                    '" . $data["tel"] . "'
                 )";

    // Exécution
    $resulat = $conn->query($requette);

    return $resulat ? true : false;
}




function ConnectUser($data) {
    $conn = connect();
    $email = $data['email_Cl'];
    $password = md5($data['mot_passe_Cl']);

    // Vérifier si l'email existe
    $checkEmail = $conn->prepare("SELECT * FROM client WHERE email_Cl = ?");
    $checkEmail->execute([$email]);
    $user = $checkEmail->fetch();

    // Si aucun utilisateur n’est trouvé
    if (!$user) {
        return "email_not_found";
    }

    // Vérifier si le mot de passe est correct
    if ($user['mot_passe_Cl'] != $password) {
        return "wrong_password";
    }

    return $user; // Connexion réussie
}


function Connectparticipant($data) {
    $conn = connect();
    $email = $data['email_Part'];
    $password = md5($data['mot_passe_Part']);

    // Vérifier si l'email existe
    $checkEmail = $conn->prepare("SELECT * FROM participant WHERE email_Part = ?");
    $checkEmail->execute([$email]);
    $user = $checkEmail->fetch();

    // Si aucun utilisateur n’est trouvé
    if (!$user) {
        return "email_not_found";
    }

    // Vérifier si le mot de passe est correct
    if ($user['mot_passe_Part'] != $password) {
        return "wrong_password";
    }

    return $user; // Connexion réussie
}

function emailExistsclient($email) {
    // Vérifie dans la table client
    $sql = "SELECT COUNT(*) FROM client WHERE Email_Cl = ?";
    $stmt = connect()->prepare($sql);
    $stmt->execute([$email]);
    $countClients = $stmt->fetchColumn();
    
    return ($countClients > 0);
}


function emailExistsparticipant($email) {
    // Vérifie dans la table étudiant
    $sql = "SELECT COUNT(*) FROM participant WHERE email_Part = ?";
    $stmt = connect()->prepare($sql);
    $stmt->execute([$email]);
    $countParticipants = $stmt->fetchColumn();
    
    return ($countParticipants > 0);
}



function ConnectAdmin($data){
    //Connexion à la base de données
    $conn = connect();


    // Récupération des données
    $emailAd = $data['Email_Ad'];
    $passwordAd = md5($data['Mot_pass_Ad']);

    // Création de la requête
    $requette = "SELECT * FROM administrateur WHERE Email_Ad='$emailAd' AND Mot_pass_Ad='$passwordAd'";

    // Exécution de la requête
    $resulat = $conn->query($requette);

    // Résultat de la requête
    $admin = $resulat->fetch();

    return $admin;
}


function getAlladmins(){

    $conn = connect();
 
     //Création de la réquette 
 
     $requette = "SELECT * FROM administrateur";
 
     //éxecution de la réquette 
 
     $resulat = $conn->query($requette);
 
     //résultat de la requette 
 
     $admins = $resulat->fetchAll();
 
     return $admins;
 
 }

  function searchAdmins($mot){
 
    $conn = connect();


    //Création de la réquette 

    $requette = "SELECT * FROM administrateur WHERE Nom_Ad LIKE '%$mot%'";

    //éxecution de la réquette 

    $resulat = $conn->query($requette);

    //résultat de la réquette 

    $admins = $resulat->fetchAll();

    return $admins;


}




function ConnectFormateur($data){
    //Connexion à la base de données
    $conn = connect();


    // Récupération des données
    $emailFr = $data['email_Fr'];
    $passwordFr = md5($data['Mot_pass_Fr']);

    // Création de la requête
    $requette = "SELECT * FROM formateur WHERE email_Fr='$emailFr' AND Mot_pass_Fr='$passwordFr'";

    // Exécution de la requête
    $resulat = $conn->query($requette);

    // Résultat de la requête
    $formateur = $resulat->fetch();

    return $formateur;
}


function getAllFormateur(){

    $conn = connect();
 
     //Création de la réquette 
 
     $requette = "SELECT * FROM formateur";
 
     //éxecution de la réquette 
 
     $resulat = $conn->query($requette);
 
     //résultat de la requette 
 
     $formateurs = $resulat->fetchAll();
 
     return $formateurs;
 
 }

  function searchFormateur($mot){
 
    $conn = connect();


    //Création de la réquette 

    $requette = "SELECT * FROM formateur WHERE Nom_Fr LIKE '%$mot%'";

    //éxecution de la réquette 

    $resulat = $conn->query($requette);

    //résultat de la réquette 

    $formateur = $resulat->fetchAll();

    return $formateur;


}


function EditFormateur ($data){

    
     // Connexion à la base de données

     $conn = connect();

     // Création de la réquette

    $requette = " UPDATE formateur SET Nom_Fr='".$data['Nom_Fr']."' , Prénom_Fr='".$data['Prénom_Fr']."', email_Fr='".$data['email_Fr']."' , Tel_Fr='".$data['Tel_Fr']."'  WHERE Id_Fr='".$data['Id_Fr']."' ";

     
     $resultat = $conn->query($requette);

     return true;

}

function EditMotPasseFormateur($data) {
    $conn = connect();

    // Vérifier les champs
    if (empty($data['Mot_pass_Fr']) || empty($data['nouveau_mdp']) || empty($data['confirmer_mdp']) || empty($data['Id_Fr'])) {
        $_SESSION['alert_script'] = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Champs manquants',
                text: 'Veuillez remplir tous les champs.',
                confirmButtonText: 'OK'
            });
        </script>";
        return false;
    }

    // Vérifier que les nouveaux mots de passe correspondent
    if ($data['nouveau_mdp'] !== $data['confirmer_mdp']) {
        $_SESSION['alert_script'] = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Erreur de confirmation',
                text: 'Les nouveaux mots de passe ne correspondent pas.',
                confirmButtonText: 'OK'
            });
        </script>";
        return false;
    }

    // Récupérer le mot de passe actuel
    $stmt = $conn->prepare("SELECT Mot_pass_Fr FROM formateur WHERE Id_Fr = ?");
    $stmt->execute([$data['Id_Fr']]);
    $formateur = $stmt->fetch();

    if (!$formateur || md5($data['Mot_pass_Fr']) !== $formateur['Mot_pass_Fr']) {
        $_SESSION['alert_script'] = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Mot de passe incorrect',
                text: 'L\'ancien mot de passe est incorrect.',
                confirmButtonText: 'OK'
            });
        </script>";
        return false;
    }

    // Mise à jour du mot de passe
    $nouveau_mdp = md5($data['nouveau_mdp']);
    $update = $conn->prepare("UPDATE formateur SET Mot_pass_Fr = ? WHERE Id_Fr = ?");

    if ($update->execute([$nouveau_mdp, $data['Id_Fr']])) {
        $_SESSION['alert_script'] = "<script>
            Swal.fire({
                icon: 'success',
                title: 'Mot de passe modifié',
                text: 'Mot de passe modifié avec succès.',
                confirmButtonText: 'OK'
            });
        </script>";
        return true;
    }

    $_SESSION['alert_script'] = "<script>
        Swal.fire({
            icon: 'error',
            title: 'Erreur',
            text: 'Erreur lors de la mise à jour du mot de passe.',
            confirmButtonText: 'OK'
        });
    </script>";
    return false;
}



function getAllcategories(){

    $conn = connect();
 
     //Création de la réquette 
 
     $requette = "SELECT * FROM catégoriepr";
 
     //éxecution de la réquette 
 
     $resulat = $conn->query($requette);
 
     //résultat de la requette 
 
     $categories = $resulat->fetchAll();
 
     return $categories;
 
 }


  
function searchCatégorie($statut){
    $conn = connect();

    // Préparer la requête pour rechercher uniquement par statut
    $requette = "SELECT * FROM catégoriepr
                 WHERE statut LIKE :statut";

    $stmt = $conn->prepare($requette);
    $statutParam = "%$statut%";
    $stmt->bindParam(':statut', $statutParam, PDO::PARAM_STR);

    // Exécuter la requête
    $stmt->execute();

    // Récupérer les résultats
    $catégories = $stmt->fetchAll();

    return $catégories;
}
 

  
function searchCatégorieformations($statut){
    $conn = connect();

    // Préparer la requête pour rechercher uniquement par statut
    $requette = "SELECT * FROM catégorief 
                 WHERE statut LIKE :statut";

    $stmt = $conn->prepare($requette);
    $statutParam = "%$statut%";
    $stmt->bindParam(':statut', $statutParam, PDO::PARAM_STR);

    // Exécuter la requête
    $stmt->execute();

    // Récupérer les résultats
    $catégories = $stmt->fetchAll();

    return $catégories;
}



 


 function getAllUsers(){


    // Connexion à la base de données

    $conn = connect();
 
    //Création de la réquette 

    $requette = "SELECT * FROM client";

    //éxecution de la réquette 

    $resulat = $conn->query($requette);

    //résultat de la requette 

    $clients = $resulat->fetchAll();

    return $clients;


 }


 function searchClient($mot){
 
    $conn = connect();


    //Création de la réquette 

    $requette = "SELECT * FROM client WHERE entreprise_Cl LIKE '%$mot%'";

    //éxecution de la réquette 

    $resulat = $conn->query($requette);

    //résultat de la réquette 

    $clients = $resulat->fetchAll();

    return $clients;


}





 function nombreclient() {


    // Connexion à la base de données

    $conn = connect();

    // Création de la requête

    $requette = $conn->query("SELECT COUNT(*) as total FROM client");

    // Récupérer le résultat

    $data = $requette->fetch();

    // Retourner le nombre

    return $data['total'];
}




 function searchParticipant($mot){
 
    $conn = connect();


    //Création de la réquette 

    $requette = "SELECT * FROM participant WHERE Nom_Part LIKE '%$mot%'";

    //éxecution de la réquette 

    $resulat = $conn->query($requette);

    //résultat de la réquette 

    $participants = $resulat->fetchAll();

    return $participants;


}


function getAllParticipants(){


    // Connexion à la base de données

    $conn = connect();
 
    //Création de la réquette 

    $requette = "SELECT * FROM participant";

    //éxecution de la réquette 

    $resulat = $conn->query($requette);

    //résultat de la requette 

     $participants = $resulat->fetchAll();

    return  $participants;


 }



function nombreParticipants() {


    // Connexion à la base de données

    $conn = connect();

    // Création de la requête

    $requette = $conn->query("SELECT COUNT(*) as total FROM participant");

    // Récupérer le résultat

    $data = $requette->fetch();

    // Retourner le nombre

    return $data['total'];
}



function getNombreParticipantsParFormation() {
    // Connexion à la base de données
    $conn = connect();

    // Requête SQL pour compter les inscriptions par formation
    $requete = "
        SELECT F.Titre_F, COUNT(PF.Nom_Part) AS total
        FROM formation F
        LEFT JOIN participant_formation PF ON F.Titre_F = PF.Titre_F
        GROUP BY F.Id_F, F.Titre_F
    ";

    // Exécution de la requête
    $resultat = $conn->query($requete);

    // Récupération des résultats sous forme de tableau associatif
    $inscriptions = [];
    while ($row = $resultat->fetch(PDO::FETCH_ASSOC)) {
        $inscriptions[$row['Titre_F']] = (int)$row['total'];
    }

    return $inscriptions;
}




function nombreCategorie() {
    // Connexion à la base de données
    $conn = connect();

    // Préparation de la requête SQL
    $requette = $conn->query("SELECT COUNT(*) as total FROM catégoriepr ");
   

    // Récupérer le résultat
    $data = $requette->fetch();

    // Retourner le nombre
    return $data['total'];
}



function getStocks(){


     // Connexion à la base de données

     $conn = connect();

     // Création de la requête

     $requette = "SELECT Id_produit, Nom_p, Id_S, Quantité FROM stock , produits WHERE produits.Id_p = stock.Id_produit";

     //éxecution de la réquette 
 
     $resulat = $conn->query($requette);
 
     //résultat de la requette 
 
     $stocks = $resulat->fetchAll();
 
     return $stocks;


}



function getAllpaniers() {

    
     // Connexion à la base de données

     $conn = connect();

     // Création de la requête 

     $requette = "SELECT c.Nom_Cl , c.Prénom_Cl , c.tel_Cl , p.Total_Pn , p.etat_Pn , p.Date_création, p.Id_Pn, p.mode_paiement FROM panier p , client c WHERE p.Id_Cl = c.Id_Cl";

     //éxecution de la réquette 
 
     $resulat = $conn->query($requette);
 
     //résultat de la requette 
 
     $paniers = $resulat->fetchAll();
 
     return $paniers;

}


function getAllcommandes(){

    
     // Connexion à la base de données

     $conn = connect();

     // Création de la requête 

     $requette = "SELECT c.Nom_produit, c.quantité_CM, c.total_CM, c.panier FROM commande c ";

     //éxecution de la réquette 
 
     $resulat = $conn->query($requette);
 
     //résultat de la requette 
 
     $commandes = $resulat->fetchAll();
 
     return $commandes;

}




// Fonction pour filtrer les paniers par état
function getPaniersByEtat($paniers, $etat) {

    if ($etat === "Tous") {

        return $paniers;
    }

    $paniersEtat = array();

    foreach ($paniers as $panier) {

        if ($panier['etat_Pn'] == $etat) {

            array_push($paniersEtat, $panier);
        }

    }

    return $paniersEtat;
}


function getModesPaiement() {
    // Connexion à la base de données
    $conn = connect();

    // Requête SQL pour compter les modes de paiement
    $requete = "SELECT mode_paiement, COUNT(*) as total FROM panier GROUP BY mode_paiement";

    // Exécution de la requête
    $resultat = $conn->query($requete);

    // Récupération des résultats sous forme de tableau associatif
    $modes = [];
    while ($row = $resultat->fetch(PDO::FETCH_ASSOC)) {
        $modes[$row['mode_paiement']] = (int)$row['total'];
    }

    return $modes;
}


function getNombrePaniersParDate() {
    // Connexion à la base de données
    $conn = connect();

    // Requête pour compter les paniers groupés par date (format YYYY-MM-DD)
    $requete = "
        SELECT DATE(Date_création) AS date, COUNT(*) AS total
        FROM panier
        GROUP BY DATE(Date_création)
        ORDER BY DATE(Date_création)
    ";

    // Exécution
    $resultat = $conn->query($requete);

    // Résultat sous forme de tableau associatif
    $donnees = $resultat->fetchAll(PDO::FETCH_ASSOC);

    return $donnees; // Exemple : [['date' => '2025-05-01', 'total' => 5], ...]
}



function EditAdmin ($data){

    
     // Connexion à la base de données

     $conn = connect();

     // Création de la réquette

    $requette = " UPDATE administrateur SET Nom_Ad='".$data['Nom_Ad']."' , Email_Ad='".$data['Email_Ad']."' , Tel_Ad='".$data['Tel_Ad']."'  WHERE Id_Ad='".$data['Id_Ad']."' ";

     
     $resultat = $conn->query($requette);

     return true;

}

function EditMotPasse($data) {
    $conn = connect();

    // Vérifier les champs
    if (empty($data['Mot_pass_Ad']) || empty($data['nouveau_mdp']) || empty($data['confirmer_mdp']) || empty($data['Id_Ad'])) {
        $_SESSION['alert_script'] = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Champs manquants',
                text: 'Veuillez remplir tous les champs.',
                confirmButtonText: 'OK'
            });
        </script>";
        return false;
    }

    // Vérifier que les nouveaux mots de passe correspondent
    if ($data['nouveau_mdp'] !== $data['confirmer_mdp']) {
        $_SESSION['alert_script'] = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Erreur de confirmation',
                text: 'Les nouveaux mots de passe ne correspondent pas.',
                confirmButtonText: 'OK'
            });
        </script>";
        return false;
    }

    // Récupérer le mot de passe actuel
    $stmt = $conn->prepare("SELECT Mot_pass_Ad FROM administrateur WHERE Id_Ad = ?");
    $stmt->execute([$data['Id_Ad']]);
    $admin = $stmt->fetch();

    if (!$admin || md5($data['Mot_pass_Ad']) !== $admin['Mot_pass_Ad']) {
        $_SESSION['alert_script'] = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Mot de passe incorrect',
                text: 'L\'ancien mot de passe est incorrect.',
                confirmButtonText: 'OK'
            });
        </script>";
        return false;
    }

    // Mise à jour du mot de passe
    $nouveau_mdp = md5($data['nouveau_mdp']);
    $update = $conn->prepare("UPDATE administrateur SET Mot_pass_Ad = ? WHERE Id_Ad = ?");

    if ($update->execute([$nouveau_mdp, $data['Id_Ad']])) {
        $_SESSION['alert_script'] = "<script>
            Swal.fire({
                icon: 'success',
                title: 'Mot de passe modifié',
                text: 'Mot de passe modifié avec succès.',
                confirmButtonText: 'OK'
            });
        </script>";
        return true;
    }

    $_SESSION['alert_script'] = "<script>
        Swal.fire({
            icon: 'error',
            title: 'Erreur',
            text: 'Erreur lors de la mise à jour du mot de passe.',
            confirmButtonText: 'OK'
        });
    </script>";
    return false;
}



function nombreproduit() {


    // Connexion à la base de données

    $conn = connect();

    // Création de la requête

    $requette = $conn->query("SELECT COUNT(*) as total FROM produits");

    // Récupérer le résultat

    $data = $requette->fetch();

    // Retourner le nombre

    return $data['total'];
}


function nombrePaniers(){

    
    // Connexion à la base de données

    $conn = connect();

    // Création de la requête

    $requette = $conn->query("SELECT COUNT(*) as total FROM panier");

    // Récupérer le résultat

    $data = $requette->fetch();

    // Retourner le nombre

    return $data['total'];

}


function TotalPaniersLivré(){

    
    // Connexion à la base de données

    $conn = connect();

    // Création de la requête

    $requette = $conn->query("SELECT SUM(Total_Pn) as total FROM panier WHERE etat_Pn = 'Livré'");

    // Récupérer le résultat

    $data = $requette->fetch();

    // Retourner le nombre

    return $data['total'];

}


function NombrePaniersEnCours(){

    
    // Connexion à la base de données

    $conn = connect();

    // Création de la requête

    $requette = $conn->query("SELECT COUNT(*) as total FROM panier WHERE etat_Pn = 'En Cours'");

    // Récupérer le résultat

    $data = $requette->fetch();

    // Retourner le nombre

    return $data['total'];

}

function NombrePaniersEnLivraison(){

    
    // Connexion à la base de données

    $conn = connect();

    // Création de la requête

    $requette = $conn->query("SELECT COUNT(*) as total FROM panier WHERE etat_Pn = 'En Livraison'");

    // Récupérer le résultat

    $data = $requette->fetch();

    // Retourner le nombre

    return $data['total'];

}


function NombrePaniersLivré(){

    
    // Connexion à la base de données

    $conn = connect();

    // Création de la requête

    $requette = $conn->query("SELECT COUNT(Total_Pn) as total FROM panier WHERE etat_Pn = 'Livré'");

    // Récupérer le résultat

    $data = $requette->fetch();

    // Retourner le nombre

    return $data['total'];

}



function EditClient ($data){

    
    // Connexion à la base de données

    $conn = connect();

    // Création de la réquette

   $requette = " UPDATE client SET Nom_Cl='".$data['Nom_Cl']."' , email_Cl='".$data['email_Cl']."' , tel_Cl='".$data['tel_Cl']."' , Prénom_Cl='".$data['Prénom_Cl']."' WHERE Id_Cl='".$data['Id_Cl']."' ";

    
    $resultat = $conn->query($requette);

    return true;

}

function EditMotPasseClient($data) {
    $conn = connect();

    // Vérifier les champs
    if (empty($data['mot_passe_Cl']) || empty($data['nouveau_mdp_Cl']) || empty($data['confirmer_mdp_Cl']) || empty($data['Id_Cl'])) {
        $_SESSION['alert_script'] = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Champs manquants',
                text: 'Veuillez remplir tous les champs.',
                confirmButtonText: 'OK'
            });
        </script>";
        return false;
    }

    // Vérifier que les nouveaux mots de passe correspondent
    if ($data['nouveau_mdp_Cl'] !== $data['confirmer_mdp_Cl']) {
        $_SESSION['alert_script'] = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Erreur de confirmation',
                text: 'Les nouveaux mots de passe ne correspondent pas.',
                confirmButtonText: 'OK'
            });
        </script>";
        return false;
    }

    // Récupérer le mot de passe actuel
    $stmt = $conn->prepare("SELECT mot_passe_Cl FROM client WHERE Id_Cl = ?");
    $stmt->execute([$data['Id_Cl']]);
    $admin = $stmt->fetch();

    if (!$admin || md5($data['mot_passe_Cl']) !== $admin['mot_passe_Cl']) {
        $_SESSION['alert_script'] = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Mot de passe incorrect',
                text: 'L\'ancien mot de passe est incorrect.',
                confirmButtonText: 'OK'
            });
        </script>";
        return false;
    }

    // Mise à jour du mot de passe
    $nouveau_mdp = md5($data['nouveau_mdp_Cl']);
    $update = $conn->prepare("UPDATE client SET mot_passe_Cl = ? WHERE Id_Cl = ?");

    if ($update->execute([$nouveau_mdp, $data['Id_Cl']])) {
        $_SESSION['alert_script'] = "<script>
            Swal.fire({
                icon: 'success',
                title: 'Mot de passe modifié',
                text: 'Mot de passe modifié avec succès.',
                confirmButtonText: 'OK'
            });
        </script>";
        return true;
    }

    $_SESSION['alert_script'] = "<script>
        Swal.fire({
            icon: 'error',
            title: 'Erreur',
            text: 'Erreur lors de la mise à jour du mot de passe.',
            confirmButtonText: 'OK'
        });
    </script>";
    return false;
}


function getAllFormations(){

    $conn = connect();
 
     //Création de la réquette 
 
     $requette = "SELECT * FROM formation";
 
     //éxecution de la réquette 
 
     $resulat = $conn->query($requette);
 
     //résultat de la requette 
 
     $formations = $resulat->fetchAll();
 
     return $formations;
 
 }
 
 
 function searchFormations($mot){
 
     $conn = connect();
 
 
     //Création de la réquette 
 
     $requette = "SELECT * FROM formation WHERE Titre_F LIKE '%$mot%'";
 
     //éxecution de la réquette 
 
     $resulat = $conn->query($requette);
 
     //résultat de la réquette 
 
     $formations = $resulat->fetchAll();
 
     return $formations;
 
 
 }
 


 function getAllcategoriesFormations(){

    $conn = connect();
 
     //Création de la réquette 
 
     $requette = "SELECT * FROM catégorief ";
 
     //éxecution de la réquette 
 
     $resulat = $conn->query($requette);
 
     //résultat de la requette 
 
     $categoriesFormations = $resulat->fetchAll();
 
     return $categoriesFormations;
 
 }



 function getFormation($id) {
    $conn = connect();
    $requette = "SELECT * FROM formation WHERE Id_F = ?";
    $stmt = $conn->prepare($requette);
    $stmt->execute([$id]);
    $formation = $stmt->fetch();
    return $formation;
}



function inscrireParticipantFormation($participantId, $formationId) {
    $conn = connect();
    $sql  = "INSERT INTO participant_formation (id_participant, id_formation, date_inscription)
             VALUES (:Id_Part, :idF, NOW())";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([
        ':Id_Part' => $participantId,
        ':idF' => $formationId
    ]);
}


function getNombreFormationsParticipantParNom($nom_participant) {
    $conn = connect();
    $requete = "SELECT COUNT(*) FROM participant_formation WHERE Nom_Part = ?";
    $stmt = $conn->prepare($requete);
    $stmt->execute([$nom_participant]);
    return $stmt->fetchColumn();
}


function getFormationsEtMode($nomParticipant) {
   
    $conn = connect();

    // Requête SQL pour récupérer les formations et leur mode d'inscription
    $sql = "
        SELECT F.Titre_F, PF.mode
        FROM formation F
        JOIN participant_formation PF ON PF.Titre_F = F.Titre_F
        WHERE PF.Nom_Part = :nomParticipant";
        
    $stmt = $conn->prepare($sql);
    $stmt->execute(['nomParticipant' => $nomParticipant]);
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function getFormationsByCategory($categoryId) {
     $conn = connect();
    $query = $conn->prepare("SELECT * FROM formation WHERE Id_CatégorieF = ?");
    $query->execute([$categoryId]);
    return $query->fetchAll(PDO::FETCH_ASSOC);
}


function getParticipantsParMoisEtMode() {
    $conn = connect();

    $sql = "
        SELECT 
            MONTH(PF.date_inscription) AS mois,
            PF.mode,
            COUNT(*) AS total
        FROM participant_formation PF
        GROUP BY mois, mode
        ORDER BY mois ASC;
    ";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Organiser les données : [mois][mode] => total
    $moisNoms = [
        1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
        5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
        9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
    ];

    $data = [];

    foreach ($moisNoms as $num => $nom) {
        $data[$nom] = ['En ligne' => 0, 'Présentiel' => 0];
    }

    foreach ($resultats as $row) {
        $moisNom = $moisNoms[(int)$row['mois']];
        $mode = ucfirst(strtolower($row['mode'])); // Ex: 'en ligne' → 'En ligne'
        $data[$moisNom][$mode] = (int)$row['total'];
    }

    return $data;
}



?>