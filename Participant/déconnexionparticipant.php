<?php

session_start();
session_unset(); // supprimer les variables de session
session_destroy(); //Détruit la session (supprimer)

header('location:connexionparticipant.php');



?>