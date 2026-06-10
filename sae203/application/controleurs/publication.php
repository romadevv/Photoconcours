<?php
session_start();
require('../modeles/connect.php');
require('../modeles/photos.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') { //indique qu'on à deja envoyé le formulaire
    $titre = $_POST['titre']; 
    $description = $_POST['description'];
    $auteur_id = $_SESSION['user']['id'];
    $nomTemporaire = $_FILES['photo']['tmp_name'];

importPhoto($auteur_id, $description, date("Y-m-d H:i:s"), $titre, $nomTemporaire); //fonction qui va importer la photo dans la base de données et dans le dossier uploads
    header('Location: accueil.php');
    exit();
} else {
    require('../vues/vuePublication.php'); //vue du formulaire de publication
}
?>

