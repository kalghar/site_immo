// JavaScript pour la page de liste par catégorie
function confirmDelete(propertyId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce bien immobilier ? Cette action est irréversible.')) {
        // Créer un formulaire pour la suppression
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/listing/${propertyId}/delete`;
        
        // Ajouter le token CSRF
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (csrfToken) {
            const csrfField = document.createElement('input');
            csrfField.type = 'hidden';
            csrfField.name = '_token';
            csrfField.value = csrfToken.getAttribute('content');
            form.appendChild(csrfField);
        }
        
        document.body.appendChild(form);
        form.submit();
    }
}
