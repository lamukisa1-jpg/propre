// Validation du formulaire
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            // Validation personnalisée si nécessaire
            console.log('Formulaire soumis');
        });
    });
});

// Confirmation avant suppression
function confirmDelete() {
    return confirm('Êtes-vous sûr de vouloir supprimer cet élément?');
}