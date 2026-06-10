<?php
require_once('connect.php');
 
// fonction qui vérifie que la combinaison pseudo/mot de passe existe
function connexionOk($pseudo, $pw)
{
    $dbh = connect();
 
    $sql = "SELECT id, alias, email, password FROM users WHERE email = :login OR alias = :login";
    $sth = $dbh->prepare($sql);
    $sth->execute([':login' => $pseudo]);
    $result = $sth->fetch(PDO::FETCH_ASSOC);

    if ($result && password_verify($pw, $result['password'])) { // password_verify() pour vérifier que le mot de passe entré correspond au mot de passe hashé stocké dans la base de données
        unset($result['password']); // on supprime le mot de passe du résultat pour des raisons de sécurité avant de le retourner
        return $result; // on retourne les informations de l'utilisateur (id, alias, email) si la connexion est réussie
    }
    return false;
}

// fonction qui permet de vérifier s'il y a déja un pseudo ou mail déja existant

function existeDeja($alias, $email){
       $dbh = connect();
    $sql = "SELECT id FROM users WHERE alias = ? OR email = ?"; // on sélectionne l'id depuis utilisateur "users" 
    // le ? c'est pour remplacer pas n'importe quel alias ou email
    $sth = $dbh->prepare($sql);
    $sth->execute([$alias, $email]);

    // fetch() renvoie quelque chose si l'utilisateur existe, sinon c'est "faux"
    $resultat = $sth->fetch();
    
    // On retourne "vrai" si l'utilisateur existe déjà
    return $resultat !== false;
}

// fonction pour vérifier que les mots de passe sont identiques

function MPDValide($pw1, $pw2) { // on veut vérifier que les deux mots de passe sont identiques lors de l'inscription
    return $pw1 === $pw2;
}

// fonction pour inscrire un nouveau utilisateur 

function inscrire($alias, $email, $password) { // on veut inscrire le pseudo, le mail et le mdp
   
    $dbh = connect();
    $hash = password_hash($password, PASSWORD_DEFAULT); // password_hash() pour hasher le mot de passe, PASSWORD_DEFAULT pour utiliser l'algorithme de hashage par défaut (actuellement bcrypt)
    $sql = "INSERT INTO users (alias, email, password) VALUES (?, ?, ?)"; // les ? c'est pour remplacer pas n'importe quel alias, email et password
    $sth = $dbh->prepare($sql);
    $sth->execute([$alias, $email, $hash]); // $hash pas $password vu que c'est le mot de passe hashé qui est stocké dans la base de données

}
?>
