<?php $bodyClass = 'page-connexion'; ?>
<?php require('header.php'); ?>

<?php if (!empty($_SESSION['erreur'])): ?>
    <p style="color:red;"><?= $_SESSION['erreur'] ?></p>
    <?php unset($_SESSION['erreur']); ?>
<?php endif; ?>

<div id="imagebackground">
  <img src="../media/images/fond.jpg" alt="Image de fond">
</div>
<form method="post" action="connexion.php">  <!-- ← pointe vers connexion.php maintenant -->
  <fieldset>
    <legend>Login</legend>
    <label>Email : <input type="text" name="email" placeholder="nom@gmail.com" required/></label>
    <span>
        <label>Mot de passe : </label>
      <div class="input-password-wrapper">
        <input type="password" id="mdp" name="password" required/>
        <button type="button" id="showPwd">
          <i class="fa-solid fa-eye"></i>
      </div>    
      </button>
    </span>
    <button type="submit">Se connecter</button>
  </fieldset>
</form>

<?php require('footer.php'); ?>
