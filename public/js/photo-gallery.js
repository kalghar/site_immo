// JavaScript pour la galerie de photos
document.addEventListener('DOMContentLoaded', function() {
    // Gestion des miniatures et de l'affichage principal
    const thumbnails = document.querySelectorAll('.photo-thumbnail');
    const mainPhoto = document.querySelector('.main-photo img');
    const photoInfo = document.querySelector('.photo-info');
    
    if (thumbnails.length > 0 && mainPhoto) {
        // Fonction pour mettre à jour l'affichage principal
        function updateMainPhoto(thumbnail) {
            // Retirer la classe active de toutes les miniatures
            thumbnails.forEach(thumb => thumb.classList.remove('active'));
            
            // Ajouter la classe active à la miniature cliquée
            thumbnail.classList.add('active');
            
            // Mettre à jour l'image principale
            const newSrc = thumbnail.querySelector('img').src;
            mainPhoto.src = newSrc;
            
            // Mettre à jour les informations de la photo
            if (photoInfo) {
                const caption = thumbnail.dataset.caption || '';
                const alt = thumbnail.dataset.alt || '';
                
                photoInfo.innerHTML = `
                    <h6>Informations de la photo</h6>
                    ${caption ? `<p><strong>Légende :</strong> ${caption}</p>` : ''}
                    ${alt ? `<p><strong>Description :</strong> ${alt}</p>` : ''}
                `;
            }
        }
        
        // Ajouter les événements de clic aux miniatures
        thumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', function() {
                updateMainPhoto(this);
            });
        });
        
        // Activer la première miniature par défaut
        if (thumbnails.length > 0) {
            updateMainPhoto(thumbnails[0]);
        }
    }
});
