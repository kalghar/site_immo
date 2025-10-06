// JavaScript pour la page d'ajout de photo
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const submitBtn = document.querySelector('button[type="submit"]');
    console.log('Form found:', form);
    console.log('Submit button found:', submitBtn);
    if (form && submitBtn) {
        submitBtn.addEventListener('click', function(e) {
            console.log('Submit button clicked');
            console.log('Form method:', form.method);
            console.log('Form action:', form.action);
            console.log('Form enctype:', form.enctype);
            if (!form.checkValidity()) {
                console.log('Form is not valid');
                e.preventDefault();
                e.stopPropagation();
            } else {
                console.log('Form is valid, submitting...');
            }
            form.classList.add('was-validated');
        });
    }
});
