// JavaScript pour la page d'affichage d'annonce
function confirmDelete() {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce bien immobilier ? Cette action est irréversible.')) {
        // Rediriger vers la route de suppression
        window.location.href = window.location.href + '/delete';
    }
}
