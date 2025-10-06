// JavaScript pour la page de confirmation d'inscription
document.addEventListener('DOMContentLoaded', function() {
    // ===== INITIALISATION SPÉCIFIQUE À LA PAGE DE CONFIRMATION =====
    const resendBtn = document.querySelector('button[onclick*="resendVerificationEmail"]');
    const countdownElement = document.getElementById('countdown');
    let countdown = 30; // 30 secondes de délai
    
    // ===== GESTION DU COMPTE À REBOURS =====
    function updateCountdown() {
        if (countdownElement) {
            countdownElement.textContent = countdown;
        }
        
        if (countdown > 0) {
            countdown--;
            setTimeout(updateCountdown, 1000);
        } else {
            // Réactiver le bouton de renvoi
            if (resendBtn) {
                resendBtn.disabled = false;
                resendBtn.classList.remove('btn-secondary');
                resendBtn.classList.add('btn-warning');
                resendBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Renvoyer l\'email de vérification';
            }
            
            if (countdownElement) {
                countdownElement.parentElement.style.display = 'none';
            }
        }
    }
    
    // ===== DÉMARRER LE COMPTE À REBOURS =====
    if (resendBtn) {
        resendBtn.disabled = true;
        resendBtn.classList.remove('btn-warning');
        resendBtn.classList.add('btn-secondary');
        resendBtn.innerHTML = '<i class="fas fa-clock me-2"></i>Renvoyer l\'email de vérification';
        
        updateCountdown();
    }
    
    // ===== REDIRECTION AUTOMATIQUE =====
    setTimeout(function() {
        const redirectUrl = '/login';
        if (redirectUrl) {
            window.location.href = redirectUrl;
        }
    }, 10000); // 10 secondes
});

// ===== FONCTION GLOBALE POUR LE RENVOI D'EMAIL =====
function resendVerificationEmail(email) {
    if (!email) {
        alert('Erreur : Adresse email non trouvée');
        return;
    }
    
    // Simulation d'envoi d'email
    const btn = document.querySelector('button[onclick*="resendVerificationEmail"]');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Envoi en cours...';
        
        // Simulation d'un délai d'envoi
        setTimeout(function() {
            btn.innerHTML = '<i class="fas fa-check me-2"></i>Email renvoyé !';
            btn.classList.remove('btn-warning');
            btn.classList.add('btn-success');
            
            // Afficher un message de succès
            const successDiv = document.createElement('div');
            successDiv.className = 'alert alert-success mt-3';
            successDiv.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>
                <strong>Email renvoyé !</strong> Vérifiez votre boîte de réception (et vos spams).
            `;
            
            const container = document.querySelector('.container');
            if (container) {
                container.insertBefore(successDiv, container.firstChild);
            }
            
            // Réactiver le bouton après 5 secondes
            setTimeout(function() {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Renvoyer l\'email de vérification';
                btn.classList.remove('btn-success');
                btn.classList.add('btn-warning');
            }, 5000);
            
        }, 2000);
    }
}
