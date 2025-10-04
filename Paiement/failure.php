<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement Échoué</title>
    <link rel="stylesheet" href="../assets/css/style.css"> <!-- Remplace par ton propre fichier CSS si besoin -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8d7da;
            color: #721c24;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .failure-box {
            background-color: #f5c6cb;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
            text-align: center;
        }
        .failure-box h1 {
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background-color: #721c24;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: #5a1b1b;
        }
    </style>
</head>
<body>
    <div class="failure-box">
        <h1>❌ Paiement Échoué</h1>
        <p>Une erreur s'est produite lors du traitement de votre paiement.</p>
        <p>Veuillez réessayer ou contacter notre support si le problème persiste.</p>
        <a href="../index.php" class="btn">Retour à l'accueil</a>
    </div>
</body>
</html>
