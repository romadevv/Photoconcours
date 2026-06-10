<?php
session_start();
require('../modeles/utilisateurs.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // L'utilisateur a soumis le formulaire
    $email = $_POST['email'];
    $password = $_POST['password'];

    $user = connexionOk($email, $password);
    if ($user != false) {
        // Identifiants corrects → on ouvre la session et on redirige
        $_SESSION['user'] = $user;
        header('Location: accueil.php');
        exit();
    } else {
        // Identifiants incorrects → on stocke l'erreur et on réaffiche le formulaire
        $_SESSION['erreur'] = "Email ou mot de passe incorrect.";
        header('Location: connexion.php');
        exit();
    }
} else {
    // L'utilisateur a cliqué sur le lien → GET → on affiche juste le formulaire
    require('../vues/vueConnexion.php');
}
