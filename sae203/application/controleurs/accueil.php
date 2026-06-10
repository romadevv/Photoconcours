<?php
session_start();
require('../modeles/connect.php');
require('../modeles/photos.php');
$listePhotos = obtenirPhotos();
// var_dump ($listePhotos)
require('../vues/vueAccueil.php');
?>
