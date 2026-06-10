<?php require('header.php'); ?>
<script src="../js/votes.js" defer></script>
<body>

    <div id="overlay">
    <img src="" id="imageGrande">
    <span id="croix"> x </span>
    </div>
    
    <p class="presentation">
        PhotoConcours est un site indépendant créé par des étudiants avec pour seul objectif de vous mettre en avant : vous, les utilisateurs.<br>   
        Sur ce site, vous avez la possibilité de poster vos photos afin de vous faire connaître ou de voter pour les plus beaux clichés grâce à un système unique d'étoiles. Chaque semaine, les votes se réinitialisent et les photos ayant obtenu le plus d'étoiles sont affichées sur l'accueil du site.<br>
        Alors, à vos marques. Prêts ? Photographiez !
    </p>

    <section>

    <?php require_once('../modeles/votes.php'); ?>

    <?php
        foreach ($listePhotos as $photo) {
    ?>
        <article>
            <h2><?= $photo['title'] ?></h2>
            <img src="../../<?= $photo['file_path'] ?>" alt="<?= $photo['title'] ?>">
            <p><?= $photo['description'] ?></p>
            <p>Posté le : <?= $photo['upload_date'] ?></p>
            <br>
            <br>
    <?php
    

     if (isset($_SESSION['user'])) {

        $user = $_SESSION['user'];

        $voteExiste = afficheVotes($photo['id'], $_SESSION['user']['id']);
        ?>

    <div class="etoiles" data-photo="<?= $photo['id'] ?>">
        <span class="etoile <?= ($voteExiste >= 1) ? 'active' : '' ?>" data-valeur="1">★</span>
        <span class="etoile <?= ($voteExiste >= 2) ? 'active' : '' ?>" data-valeur="2">★</span>
        <span class="etoile <?= ($voteExiste >= 3) ? 'active' : '' ?>" data-valeur="3">★</span>
        <span class="etoile <?= ($voteExiste >= 4) ? 'active' : '' ?>" data-valeur="4">★</span>
        <span class="etoile <?= ($voteExiste >= 5) ? 'active' : '' ?>" data-valeur="5">★</span>
    </div>


        <p id="moyenne-<?= $photo['id'] ?>">Note moyenne : <?= $photo['moyenne'] ?>/5</p>

    <?php
        }
    ?>
        </article>
    <?php
     } 
    ?>

    </section>    

<?php require('footer.php') ?>