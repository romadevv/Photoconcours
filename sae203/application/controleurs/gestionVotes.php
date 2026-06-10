<?php

session_start();
require('../modeles/connect.php');
require('../modeles/votes.php'); //importe le fichiers votes.php

if (!isset($_SESSION['user'])) { //on veut vérifier que la personne est bien connecté
    exit();
}

// file_get_contents lit le JSON brut envoyé par fetch() dans votes.js
// json_decode le transforme en tableau PHP, comme $_POST avant
$data = json_decode(file_get_contents('php://input'), true);

$photo_id = $data['idphoto']; //récupère l’id de la photo envoyé par le formulaire
$grade    = $data['vote']; // récupère la note
$user_id  = $_SESSION['user']['id']; //récupère l'utilisateur car il est connecté

vote($photo_id, $user_id, $grade);


// Le trigger a déjà mis à jour photos.moyenne, on la récupère juste
$dbh = connect();
$sth = $dbh->prepare("SELECT moyenne FROM photos WHERE id = ?");
$sth->execute([$photo_id]);
$result = $sth->fetch(PDO::FETCH_ASSOC);

echo json_encode(['moyenne' => $result['moyenne']]);

?>