// On sélectionne tous les blocs d'étoiles de la page (un bloc par photo)
document.querySelectorAll('.etoiles').forEach(function(bloc) {

    // Pour chaque bloc, on sélectionne chaque étoile individuelle
    bloc.querySelectorAll('.etoile').forEach(function(etoile) {

        // On attend qu'un utilisateur clique sur une étoile
        etoile.addEventListener('click', function() {

            // On récupère l'id de la photo depuis data-photo="..."
            var photoId = bloc.dataset.photo;

            // On récupère la valeur de l'étoile cliquée depuis data-valeur="..."
            var valeur = etoile.dataset.valeur;

            // On envoie le vote à gestionVotes.php sans recharger la page
            fetch('gestionVotes.php', {
                method: 'POST', // on envoie des données
                headers: { 'Content-Type': 'application/json' }, // on précise que c'est du JSON
                body: JSON.stringify({ idphoto: photoId, vote: valeur }) // on convertit en JSON
            })

            .then(function(reponse) {  //Les .then() servent à dire "quand PHP a répondu, alors fais ça".
// Sans .then() vous ne pouvez pas récupérer la moyenne renvoyée par PHP, donc la moyenne ne se mettra pas à jour sans recharger la page.
                return reponse.json(); // on convertit la réponse en objet JS
            })
            .then(function(data) { 
                // on trouve le paragraphe de la moyenne et on le met à jour
                document.getElementById('moyenne-' + photoId).textContent = 'Note moyenne : ' + data.moyenne + '/5';
            });

            // On met à jour visuellement les étoiles immédiatement
            bloc.querySelectorAll('.etoile').forEach(function(e) {
                if (e.dataset.valeur <= valeur) {
                    e.classList.add('active');    // étoile cliquée = couleur or
                } else {
                    e.classList.remove('active'); // étoile non cliquée = couleur gris
                }
            });
        });
    });
});