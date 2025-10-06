// JavaScript pour la page d'inscription
document.addEventListener('DOMContentLoaded', function() {
    // ===== INITIALISATION SPÉCIFIQUE À LA PAGE D'INSCRIPTION =====
    const form = document.querySelector('form');
    const submitBtn = document.querySelector('button[type="submit"]');
    const emailField = document.querySelector('input[name="registration_form[email]"]');
    const passwordField = document.querySelector('input[name="registration_form[plainPassword][first]"]');
    const confirmPasswordField = document.querySelector('input[name="registration_form[plainPassword][second]"]');
    const agreeTermsField = document.querySelector('input[name="registration_form[agreeTerms]"]');
    
    // ===== VALIDATION EN TEMPS RÉEL =====
    function validateForm() {
        let isValid = true;
        
        // Validation email
        if (emailField) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailField.value)) {
                emailField.classList.add('is-invalid');
                isValid = false;
            } else {
                emailField.classList.remove('is-invalid');
                emailField.classList.add('is-valid');
            }
        }
        
        // Validation mot de passe
        if (passwordField) {
            const passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]/;
            if (passwordField.value.length < 8 || !passwordRegex.test(passwordField.value)) {
                passwordField.classList.add('is-invalid');
                isValid = false;
            } else {
                passwordField.classList.remove('is-invalid');
                passwordField.classList.add('is-valid');
            }
        }
        
        // Validation confirmation mot de passe
        if (confirmPasswordField && passwordField) {
            if (confirmPasswordField.value !== passwordField.value) {
                confirmPasswordField.classList.add('is-invalid');
                isValid = false;
            } else {
                confirmPasswordField.classList.remove('is-invalid');
                confirmPasswordField.classList.add('is-valid');
            }
        }
        
        // Validation CGU
        if (agreeTermsField && !agreeTermsField.checked) {
            agreeTermsField.classList.add('is-invalid');
            isValid = false;
        } else if (agreeTermsField) {
            agreeTermsField.classList.remove('is-invalid');
            agreeTermsField.classList.add('is-valid');
        }
        
        return isValid;
    }
    
    // ===== GESTION DU BOUTON DE SOUMISSION =====
    function updateSubmitButton() {
        if (submitBtn) {
            const isValid = validateForm();
            submitBtn.disabled = !isValid;
            
            if (isValid) {
                submitBtn.classList.remove('btn-secondary');
                submitBtn.classList.add('btn-primary');
            } else {
                submitBtn.classList.remove('btn-primary');
                submitBtn.classList.add('btn-secondary');
            }
        }
    }
    
    // ===== ÉVÉNEMENTS DE VALIDATION =====
    if (emailField) {
        emailField.addEventListener('input', updateSubmitButton);
        emailField.addEventListener('blur', updateSubmitButton);
    }
    
    if (passwordField) {
        passwordField.addEventListener('input', updateSubmitButton);
        passwordField.addEventListener('blur', updateSubmitButton);
    }
    
    if (confirmPasswordField) {
        confirmPasswordField.addEventListener('input', updateSubmitButton);
        confirmPasswordField.addEventListener('blur', updateSubmitButton);
    }
    
    if (agreeTermsField) {
        agreeTermsField.addEventListener('change', updateSubmitButton);
    }
    
    // ===== GESTION DE LA SOUMISSION DU FORMULAIRE =====
    if (form && submitBtn) {
        form.addEventListener('submit', function(e) {
            if (!validateForm()) {
                e.preventDefault();
                e.stopPropagation();
                
                // Afficher un message d'erreur global
                showGlobalError('Veuillez corriger les erreurs dans le formulaire avant de continuer.');
            } else {
                // Désactiver le bouton et afficher un indicateur de chargement
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Inscription en cours...';
            }
        });
    }
    
    // ===== FONCTION D'AFFICHAGE D'ERREUR GLOBALE =====
    function showGlobalError(message) {
        // Supprimer les anciens messages d'erreur
        const existingError = document.querySelector('.alert-danger.global-error');
        if (existingError) {
            existingError.remove();
        }
        
        // Créer le nouveau message d'erreur
        const errorDiv = document.createElement('div');
        errorDiv.className = 'alert alert-danger global-error';
        errorDiv.innerHTML = `
            <i class="fas fa-exclamation-triangle me-2"></i>
            ${message}
        `;
        
        // Insérer le message au début du formulaire
        if (form) {
            form.insertBefore(errorDiv, form.firstChild);
            
            // Faire défiler vers le message d'erreur
            errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
    
    // ===== INITIALISATION =====
    updateSubmitButton();
});
