<?php
require('../modeles/connect.php');
require('../modeles/utilisateurs.php');
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = $_POST['email'];
    $pw = $_POST['password'];
 
    $result = connexionOk($pseudo, $pw);
 
    if ($result) {
        echo "Connexion réussie !";
    } else {
        echo "Pseudo ou mot de passe incorrect.";
    }
}
 
require('../vues/vueConnexion.php');
?>
