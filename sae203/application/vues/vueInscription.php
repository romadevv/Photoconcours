<?php $bodyClass = 'page-inscription'; ?>
<?php require('header.php'); ?>
    <div id="imagebackground">
        <img src="../media/images/fond.jpg" alt="Image de fond">
    </div>
    <form method = "post" action="inscription.php">
    <fieldset>
        <legend>Inscription</legend>
        <label for="alias" >Veuillez indiquer votre pseudo</label>
        <input type="text" name="alias" id="alias" placeholder="Pseudo" required>
        <br>
        <label for="email">Veuillez indiquer votre Email</label>
        <input type="text" name="email" placeholder="nom@gmail.com" required>
        <br>
            <label for="password"> Indiquer votre mot de passe</label>
        <div class="input-password-wrapper">            
            <input type="password" name="password" id="password" minlength="3" required>
            <button type="button" id="showPwd1">
            <i class="fa-solid fa-eye"></i>
        </div>
        </button>   
        <br>
            <label for="password2"> Confirmer votre mot de passe</label>
        <div class="input-password-wrapper">              
            <input type="password" name="password2" id="password2" minlength="3" required>
            <button type="button" id="showPwd2">
            <i class="fa-solid fa-eye"></i>
        </div>
        </button>
    </fieldset>

    <button type="submit" id="validationinscription" disabled>S'inscrire</button>

<p style="color:red"><?= $erreur ?></p>  
<?php require('footer.php'); ?>

