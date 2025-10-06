// ===== SCRIPT PRINCIPAL DE L'APPLICATION =====

// ===== FONCTIONS UTILITAIRES =====

/**
 * Validation en temps réel des champs de formulaire
 * @param {HTMLElement} field - Le champ à valider
 */
function validateField(field) {
    const value = field.value.trim();
    const isValid = field.checkValidity();
    
    // Suppression des classes de validation précédentes
    field.classList.remove('is-valid', 'is-invalid');
    
    // Ajout de la classe appropriée
    if (value === '') {
        // Champ vide - pas de validation
        return;
    } else if (isValid) {
        field.classList.add('is-valid');
    } else {
        field.classList.add('is-invalid');
    }
}

/**
 * Gestion des messages d'alerte avec auto-fermeture
 * @param {number} delay - Délai en millisecondes avant fermeture (défaut: 5000)
 */
function setupAlertAutoClose(delay = 5000) {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        if (alert.classList.contains('alert-dismissible')) {
            setTimeout(function() {
                if (alert.classList.contains('alert-dismissible')) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, delay);
        }
    });
}

/**
 * Validation en temps réel des formulaires
 * @param {HTMLFormElement} form - Le formulaire à valider
 */
function setupFormValidation(form) {
    if (!form) return;
    
    // Validation lors de la saisie
    form.addEventListener('input', function(event) {
        const field = event.target;
        if (field.classList.contains('form-control')) {
            validateField(field);
        }
    });
    
    // Validation lors de la soumission
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
            
            // Ajout de la classe de validation Bootstrap
            form.classList.add('was-validated');
            
            // Focus sur le premier champ invalide
            const firstInvalid = form.querySelector(':invalid');
            if (firstInvalid) {
                firstInvalid.focus();
            }
        }
    });
}

/**
 * Amélioration de l'accessibilité - focus automatique
 * @param {string} selector - Sélecteur CSS pour le champ à focaliser
 */
function setupAutoFocus(selector) {
    const field = document.querySelector(selector);
    if (field) {
        field.focus();
        
        // Amélioration pour les lecteurs d'écran
        field.setAttribute('aria-describedby', 'field-description');
    }
}

/**
 * Gestion des animations de chargement
 * @param {HTMLElement} element - L'élément à animer
 * @param {string} animationClass - La classe CSS d'animation
 */
function animateElement(element, animationClass = 'fade-in') {
    if (element) {
        element.classList.add(animationClass);
        
        // Suppression de la classe après l'animation
        element.addEventListener('animationend', function() {
            element.classList.remove(animationClass);
        });
    }
}

/**
 * Gestion des tooltips Bootstrap
 */
function setupTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

/**
 * Gestion des popovers Bootstrap
 */
function setupPopovers() {
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
}

/**
 * Gestion des modales Bootstrap
 */
function setupModals() {
    const modalTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="modal"]'));
    modalTriggerList.map(function (modalTriggerEl) {
        return new bootstrap.Modal(modalTriggerEl);
    });
}

/**
 * Gestion des onglets Bootstrap
 */
function setupTabs() {
    const tabTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tab"]'));
    tabTriggerList.map(function (tabTriggerEl) {
        return new bootstrap.Tab(tabTriggerEl);
    });
}

/**
 * Gestion des accordéons Bootstrap
 */
function setupAccordions() {
    const accordionTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="collapse"]'));
    accordionTriggerList.map(function (accordionTriggerEl) {
        return new bootstrap.Collapse(accordionTriggerEl);
    });
}

/**
 * Gestion des notifications toast
 * @param {string} message - Message à afficher
 * @param {string} type - Type de notification (success, danger, warning, info)
 * @param {number} delay - Délai avant fermeture automatique
 */
function showToast(message, type = 'info', delay = 5000) {
    // Création du toast
    const toastContainer = document.getElementById('toast-container') || createToastContainer();
    
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.setAttribute('role', 'alert');
    toast.setAttribute('aria-live', 'assertive');
    toast.setAttribute('aria-atomic', 'true');
    
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Fermer"></button>
        </div>
    `;
    
    toastContainer.appendChild(toast);
    
    // Initialisation et affichage du toast
    const bsToast = new bootstrap.Toast(toast, { delay: delay });
    bsToast.show();
    
    // Suppression du toast après fermeture
    toast.addEventListener('hidden.bs.toast', function() {
        toast.remove();
    });
}

/**
 * Création du conteneur de toasts s'il n'existe pas
 * @returns {HTMLElement} Le conteneur de toasts
 */
function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toast-container';
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '1055';
    
    document.body.appendChild(container);
    return container;
}

/**
 * Gestion des formulaires avec soumission AJAX
 * @param {HTMLFormElement} form - Le formulaire à gérer
 * @param {Function} onSuccess - Callback en cas de succès
 * @param {Function} onError - Callback en cas d'erreur
 */
function setupAjaxForm(form, onSuccess, onError) {
    if (!form) return;
    
    form.addEventListener('submit', function(event) {
        event.preventDefault();
        
        const formData = new FormData(form);
        const submitButton = form.querySelector('button[type="submit"]');
        
        // Désactivation du bouton de soumission
        if (submitButton) {
            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Envoi...';
        }
        
        // Envoi AJAX
        fetch(form.action, {
            method: form.method,
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (onSuccess) onSuccess(data);
        })
        .catch(error => {
            if (onError) onError(error);
            showToast('Une erreur est survenue', 'danger');
        })
        .finally(() => {
            // Réactivation du bouton de soumission
            if (submitButton) {
                submitButton.disabled = false;
                submitButton.innerHTML = 'Envoyer';
            }
        });
    });
}

/**
 * Gestion des confirmations de suppression
 * @param {string} message - Message de confirmation
 * @returns {Promise<boolean>} Résultat de la confirmation
 */
function confirmDelete(message = 'Êtes-vous sûr de vouloir supprimer cet élément ?') {
    return new Promise((resolve) => {
        if (confirm(message)) {
            resolve(true);
        } else {
            resolve(false);
        }
    });
}

/**
 * Gestion des redirections avec délai
 * @param {string} url - URL de redirection
 * @param {number} delay - Délai en millisecondes
 */
function redirectWithDelay(url, delay = 3000) {
    setTimeout(() => {
        window.location.href = url;
    }, delay);
}

/**
 * Gestion des compteurs de redirection
 * @param {HTMLElement} element - L'élément contenant le compteur
 * @param {number} seconds - Nombre de secondes avant redirection
 * @param {string} url - URL de redirection
 */
function setupRedirectCounter(element, seconds, url) {
    if (!element) return;
    
    let countdown = seconds;
    
    const interval = setInterval(() => {
        element.textContent = countdown;
        countdown--;
        
        if (countdown < 0) {
            clearInterval(interval);
            window.location.href = url;
        }
    }, 1000);
}

// ===== INITIALISATION AU CHARGEMENT DE LA PAGE =====

document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Application Symfony initialisée');
    
    // ===== INITIALISATION DES COMPOSANTS BOOTSTRAP =====
    setupTooltips();
    setupPopovers();
    setupModals();
    setupTabs();
    setupAccordions();
    
    // ===== GESTION DES FORMULAIRES =====
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        setupFormValidation(form);
    });
    
    // ===== GESTION DES MESSAGES D'ALERTE =====
    setupAlertAutoClose();
    
    // ===== FOCUS AUTOMATIQUE =====
    // Focus sur le premier champ de formulaire ou le champ avec autofocus
    const firstInput = document.querySelector('input[autofocus], input:first-of-type');
    if (firstInput) {
        setupAutoFocus('input[autofocus], input:first-of-type');
    }
    
    // ===== ANIMATIONS =====
    const animatedElements = document.querySelectorAll('.card, .alert');
    animatedElements.forEach(element => {
        animateElement(element);
    });
    
    // ===== GESTION DES ERREURS GLOBALES =====
    window.addEventListener('error', function(event) {
        console.error('Erreur JavaScript:', event.error);
        showToast('Une erreur JavaScript est survenue', 'danger');
    });
    
    // ===== GESTION DES FORMULAIRES SPÉCIFIQUES =====
    
    // Formulaire de connexion
    const loginForm = document.querySelector('form[action*="login"]');
    if (loginForm) {
        setupAjaxForm(loginForm, 
            (data) => {
                if (data.success) {
                    showToast('Connexion réussie !', 'success');
                    redirectWithDelay(data.redirect || '/home', 1000);
                } else {
                    showToast(data.message || 'Erreur de connexion', 'danger');
                }
            },
            (error) => {
                showToast('Erreur de connexion', 'danger');
            }
        );
    }
    
    // Formulaire d'inscription
    const registerForm = document.querySelector('form[action*="register"]');
    if (registerForm) {
        setupAjaxForm(registerForm,
            (data) => {
                if (data.success) {
                    showToast('Inscription réussie !', 'success');
                    redirectWithDelay(data.redirect || '/login', 2000);
                } else {
                    showToast(data.message || 'Erreur d\'inscription', 'danger');
                }
            },
            (error) => {
                showToast('Erreur d\'inscription', 'danger');
            }
        );
    }
    
    console.log('✅ Tous les composants ont été initialisés');
});

// ===== EXPORT DES FONCTIONS POUR UTILISATION EXTERNE =====
window.AppUtils = {
    validateField,
    setupAlertAutoClose,
    setupFormValidation,
    setupAutoFocus,
    animateElement,
    showToast,
    setupAjaxForm,
    confirmDelete,
    redirectWithDelay,
    setupRedirectCounter
};

// ===== COMMENTAIRES SUR CE SCRIPT =====
/*
    Ce script principal inclut :
    
    1. FONCTIONS UTILITAIRES :
       - Validation des formulaires
       - Gestion des alertes
       - Animations
       - Accessibilité
    
    2. COMPOSANTS BOOTSTRAP :
       - Tooltips, Popovers, Modales
       - Onglets, Accordéons
       - Toasts de notification
    
    3. GESTION DES FORMULAIRES :
       - Validation en temps réel
       - Soumission AJAX
       - Gestion des erreurs
    
    4. INITIALISATION :
       - Chargement automatique des composants
       - Configuration des événements
       - Gestion des erreurs globales
    
    5. ARCHITECTURE :
       - Code modulaire et réutilisable
       - Gestion des erreurs robuste
       - Support de l'accessibilité
       - Compatibilité avec Bootstrap 5
*/
