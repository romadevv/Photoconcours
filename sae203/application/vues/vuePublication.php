<?php $bodyClass = 'page-publication'; ?>
<?php require('header.php'); ?>
<div id="imagebackground">
  <img src="../media/images/fond.jpg" alt="Image de fond">
</div>
<form method="post" action="publication.php" enctype="multipart/form-data">  
  <fieldset>
    <legend>Publication</legend>
    <label>Titre : <input type="text" name="titre" placeholder="Un dimanche matin" required/></label><br>
    <label>Photo : <input type="file" name="photo" id="photo" required/></label> <br>
    <label>Description : <textarea name="description" id="description" rows="4" cols="50" placeholder="Dis moi en plus..."></textarea>
    <br>    
    <br>
    <button type="submit">Publier</button>
  </fieldset>
</form>
<?php require('footer.php') ?>