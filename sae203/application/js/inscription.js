const mdp1 = document.getElementById('password'); //premier mot de passe
const mdp2 = document.getElementById('password2'); // seconde mot de passe
const bouton = document.getElementById('validationinscription'); //bouton pour envoyer le fomulaire

function verifierMDP() {
    if (password.value !== password2.value) { //regarde si la valeur des 2 passwords est différentes
        bouton.disabled = true; //desactive le bouton
    } else {
        bouton.disabled = false; //sinon active le bouton
    }
}
// par défaut le bouton est désactivé

password.addEventListener('input', verifierMDP); //actualise a chaque fois que le premier mot de passe est modifié 
password2.addEventListener('input', verifierMDP); //actualise a chaque fois que le second mot de passe est modifié