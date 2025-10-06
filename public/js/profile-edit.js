// JavaScript pour la page d'édition du profil
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const passwordField = document.querySelector('input[name="profile_edit[plainPassword][first]"]');
    const confirmPasswordField = document.querySelector('input[name="profile_edit[plainPassword][second]"]');
    const deleteAccountBtn = document.querySelector('button[data-bs-target="#deleteAccountModal"]');
    const confirmPasswordInput = document.getElementById('confirmPassword');
    const confirmTextInput = document.getElementById('confirmText');
    const confirmCheckbox = document.getElementById('confirmCheckbox');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    
    // Fonction pour nettoyer le backdrop
    function cleanupModalBackdrop() {
        const backdrops = document.querySelectorAll('.modal-backdrop');
        backdrops.forEach(backdrop => backdrop.remove());
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    }
    
    // Validation des mots de passe
    function validatePassword() {
        const password = passwordField.value;
        const confirmPassword = confirmPasswordField.value;
        
        if (password && confirmPassword) {
            if (password !== confirmPassword) {
                confirmPasswordField.setCustomValidity('Les mots de passe ne correspondent pas');
            } else {
                confirmPasswordField.setCustomValidity('');
            }
        } else {
            confirmPasswordField.setCustomValidity('');
        }
    }
    
    if (passwordField && confirmPasswordField) {
        passwordField.addEventListener('input', validatePassword);
        confirmPasswordField.addEventListener('input', validatePassword);
    }
    
    // Gestion de la modal de suppression
    const modal = document.getElementById('deleteAccountModal');
    if (modal) {
        modal.addEventListener('show.bs.modal', function() {
            // Réinitialiser les champs de confirmation
            if (confirmPasswordInput) confirmPasswordInput.value = '';
            if (confirmTextInput) confirmTextInput.value = '';
            if (confirmCheckbox) confirmCheckbox.checked = false;
            if (confirmDeleteBtn) confirmDeleteBtn.disabled = true;
        });
        
        modal.addEventListener('hidden.bs.modal', function() {
            // Nettoyer le backdrop
            cleanupModalBackdrop();
        });
    }
    
    // Validation de la confirmation de suppression
    function validateDeleteConfirmation() {
        const passwordProvided = confirmPasswordInput && confirmPasswordInput.value.length > 0;
        const textMatch = confirmTextInput && confirmTextInput.value === 'SUPPRIMER';
        const checkboxChecked = confirmCheckbox && confirmCheckbox.checked;
        
        if (confirmDeleteBtn) {
            confirmDeleteBtn.disabled = !(passwordProvided && textMatch && checkboxChecked);
        }
    }
    
    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', validateDeleteConfirmation);
    }
    
    if (confirmTextInput) {
        confirmTextInput.addEventListener('input', validateDeleteConfirmation);
    }
    
    if (confirmCheckbox) {
        confirmCheckbox.addEventListener('change', validateDeleteConfirmation);
    }
    
    if (confirmDeleteBtn) {
        
        // Confirmation finale
        confirmDeleteBtn.addEventListener('click', function() {
            const passwordProvided = confirmPasswordInput && confirmPasswordInput.value.length > 0;
            const textMatch = confirmTextInput && confirmTextInput.value === 'SUPPRIMER';
            const checkboxChecked = confirmCheckbox && confirmCheckbox.checked;
            
            if (passwordProvided && textMatch && checkboxChecked) {
                // Créer un formulaire temporaire pour la suppression
                const deleteForm = document.createElement('form');
                deleteForm.method = 'POST';
                deleteForm.action = window.location.href;
                
                // Ajouter les champs nécessaires
                const deleteField = document.createElement('input');
                deleteField.type = 'hidden';
                deleteField.name = 'profile_edit[deleteAccount]';
                deleteField.value = '1';
                deleteForm.appendChild(deleteField);
                
                const passwordField = document.createElement('input');
                passwordField.type = 'hidden';
                passwordField.name = 'profile_edit[confirmPassword]';
                passwordField.value = confirmPasswordInput.value;
                deleteForm.appendChild(passwordField);
                
                // Ajouter le token CSRF
                const csrfToken = document.querySelector('input[name="profile_edit[_token]"]');
                if (csrfToken) {
                    const csrfField = document.createElement('input');
                    csrfField.type = 'hidden';
                    csrfField.name = 'profile_edit[_token]';
                    csrfField.value = csrfToken.value;
                    deleteForm.appendChild(csrfField);
                }
                
                document.body.appendChild(deleteForm);
                deleteForm.submit();
            }
        });

    }
});
