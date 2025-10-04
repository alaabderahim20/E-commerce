<?php
include "inclu/functions.php";

header('Content-Type: application/json');

if (isset($_POST['email'])) {
    $email = trim($_POST['email']);
    
    // On vérifie dans les deux tables (client et participant)
    $existsClient = emailExistsclient($email);
    $existsParticipant = emailExistsparticipant($email);
    
    $exists = $existsClient || $existsParticipant;
    
    echo json_encode(['exists' => $exists]);
    exit;
}

// Si email non défini, on renvoie false
echo json_encode(['exists' => false]);
