
<!DOCTYPE html>
<html lang="fr">


<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/global.css">
    <script src="../js/zoom.js" defer></script>
    <script src="../js/inscription.js" defer></script>
    <script src="../js/vueMdp.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Site de concours photo</title>
</head>

<body class="<?= $bodyClass ?? '' ?>">
    <header>
        <div>
            <h1>PHOTOCONCOURS</h1>
<?php
    if (isset($_SESSION['user'])) {

        $user = $_SESSION['user'];
?>

        <p>
            <a href ='accueil.php'>
                Accueil
            </a>

            Connecté en tant que <?= $user['alias'] ?>

            <a href ='deconnexion.php'>
                Se déconnecter
            </a>

            <a href ='publication.php'  class="btn-post">
                Poster une photo
            </a>
        </p>
<?php
    } else {
?>
        <a href ='accueil.php'>
            Accueil
        </a>

        <a href='connexion.php'>
            Se connecter
        </a>
     
        <a href='inscription.php'>
            S'inscrire
        </a>
<?php
    }
?>

      </div>
    </header>
    <main>
