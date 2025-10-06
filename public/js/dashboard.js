// JavaScript pour le tableau de bord
function confirmDelete(listingId, listingTitle) {
    if (confirm(`Êtes-vous sûr de vouloir supprimer l'annonce "${listingTitle}" ?\n\nCette action est irréversible.`)) {
        // Rediriger vers la route de suppression
        window.location.href = `/listing/${listingId}/delete`;
    }
}
