// JavaScript pour la page de contact
document.addEventListener('DOMContentLoaded', function() {
    // Récupère tous les formulaires avec la classe 'needs-validation'
    const forms = document.querySelectorAll('.needs-validation');
    
    // Boucle sur chaque formulaire pour empêcher la soumission
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
});
