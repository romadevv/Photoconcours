<?php
require_once ('connect.php');
function obtenirPhotos() {
// Connexion à la base de données
$dbh = connect(); // avant la fonction, il faut avoir fait un require pour pouvoir utiliser la fonction connect

// Requête SQL pour obtenir les photos, triées par date
$sql = "SELECT * FROM photos ORDER BY upload_date";

// Préparation et exécution de la requête
$sth = $dbh->prepare($sql);
$sth->execute();

// Récupération des résultats sous forme de tableau associatif
$results = $sth->fetchAll(PDO::FETCH_ASSOC);

// Retourner les résultats
// var_dump ($results);
return $results;
}
?>

<?php
function importPhoto($auteur_id, $description, $date, $titre, $nomTemporaire) {
    $dbh = connect();
    //on supprime les espaces dans le titre
    $titre_compact = str_replace(' ', '_', $titre);
    //idem pour le nom de l'auteur
    $auteur_compact = str_replace(' ','_',$auteur_id);
    // on stocke la photo en l'enregistrant sous le nom auteur+titre
    // seuls les fichiers jpeg sont acceptés
    $chemin = 'public/media/images/' . $auteur_id . '_' . $titre_compact . '.jpg';
    move_uploaded_file($nomTemporaire, $_SERVER['DOCUMENT_ROOT'] . '/sae203/' . $chemin);
    // on stocke à présent les données de l'image dans la BDD

    $date = date("Y-m-d H:i:s"); //recupere la date de l'upload

    $sql = "INSERT INTO photos (title, description, file_path, upload_date, author_id) VALUES (?, ?, ?, ?, ?)"; //on utilise des ? pour éviter les injections SQL
    $sth = $dbh->prepare($sql);
    $sth->execute([$titre, $description, $chemin, $date, $auteur_id]);
}
?>