<?php

require_once('../modeles/connect.php');

function vote($photo_id, $user_id, $grade){
$dbh = connect();

    $sql = "DELETE FROM votes WHERE photo_id = ? AND user_id = ?"; // on supp déjà la ligne si elle existe"
    $sth = $dbh->prepare($sql);
    $sth->execute([$photo_id, $user_id]);


    $sql = "INSERT INTO votes (photo_id, user_id, grade) VALUES (?, ?, ?)"; // on insère la nouvelle ligne
    $sth = $dbh->prepare($sql);
    $sth->execute([$photo_id, $user_id, $grade]);

    $dbh = null;
}

function afficheVotes($photo_id, $user_id) {
    $dbh = connect();

    $sql = "SELECT grade FROM votes WHERE photo_id = ? AND user_id = ?";
    $sth = $dbh->prepare($sql);
    $sth->execute([$photo_id, $user_id]);
    $result = $sth->fetch(PDO::FETCH_ASSOC);

    if (!empty($result)) {
        return $result['grade']; // retourne la note 
    } else {
        return null; // si l'utilisateur n'a pas encore voté
    }
}

//ce que j'ai mis dans Mysql pour mettre à jour automatiquement la moyenne dans la BDD

/* -- Trigger 1 : se déclenche après chaque INSERT dans la table votes
(quand un utilisateur vote pour la première fois ou revoie)
 CREATE TRIGGER update_moyenne
AFTER INSERT ON votes        -- se déclenche après un INSERT
FOR EACH ROW                 -- pour chaque ligne insérée
UPDATE photos                -- on met à jour la table photos
       SET moyenne = (
        SELECT AVG(grade)        -- AVG calcule la moyenne de toutes les notes
        FROM votes 
        WHERE photo_id = NEW.photo_id  -- NEW = la ligne qui vient d'être insérée
)
WHERE id = NEW.photo_id;     -- on met à jour uniquement la photo concernée


-- Trigger 2 : se déclenche après chaque DELETE dans la table votes
-- (nécessaire car vote() fait d'abord un DELETE avant l'INSERT)
CREATE TRIGGER update_moyenne_delete
AFTER DELETE ON votes        -- se déclenche après un DELETE
FOR EACH ROW                 -- pour chaque ligne supprimée
UPDATE photos
SET moyenne = (
    SELECT AVG(grade)
    FROM votes 
    WHERE photo_id = OLD.photo_id  -- OLD = la ligne qui vient d'être supprimée
)
WHERE id = OLD.photo_id;

*/

?>
