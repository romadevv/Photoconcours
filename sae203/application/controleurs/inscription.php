<?php

session_start();

require('../modeles/utilisateurs.php'); // on a besoin d'utilisateur.php car c'est lui qui contient les fonctions

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') { //verifie si le formulaire à déjà été envoyé 

  // on veut récupérer ses données suivantes depuis le formulaire
    $alias = $_POST['alias'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $password2 = $_POST['password2'];

  if (existeDeja($alias, $email)) { // existeDeja sera une fonction dans utilisateur.php qui regarde si l'alias ou le mail existe déjà en base
    $erreur = "Le mail et/ou le pseudonyme indiqués sont déjà pris"; // il faudra modifier vueInscription.php pour afficher le message contenu dans $erreur quand il n'est pas vide (par exemple en rouge tout en haut du formulaire)
  }
  if (!MPDValide($password, $password2)) { // MPDValide sera une fonction dans utilisateur.php qui vérifie que les deux mots de passe sont identiques
        $erreur = "Les mots de passe ne sont pas identiques";
  } else {
    inscrire($alias, $email, $password); // inscrire sera une fonction dans utilisateur.php qui réalise l'inscription (s'inspirer du code SQL de votre fichier actuel)
    header('location: accueil.php'); // on veut qu'après on s'est inscrit ça nous retourne sur l'accueil
    exit();
  }
}

require('../vues/vueInscription.php');


?>