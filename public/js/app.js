// public/js/app.js

// Afficher une alerte temporaire en haut du contenu
window.showAlert = function(type = 'info', message = '') {
  const container = document.createElement('div');
  container.className = `alert alert-${type}`;
  container.textContent = message;
  const content = document.querySelector('.content');
  content?.insertAdjacentElement('afterbegin', container);
  setTimeout(() => container.remove(), 4000);
};

// Confirmation sur liens/btns avec data-confirm
document.addEventListener('click', (e) => {
  const link = e.target.closest('[data-confirm]');
  if (link) {
    const msg = link.getAttribute('data-confirm') || 'Confirmer l’action ?';
    if (!confirm(msg)) e.preventDefault();
  }
});

// Validation minimale: empêcher soumission si champs requis vides
document.addEventListener('submit', (e) => {
  const form = e.target;
  const invalid = [...form.querySelectorAll('[required]')].filter(i => !i.value);
  if (invalid.length) {
    e.preventDefault();
    showAlert('error', 'Merci de remplir tous les champs obligatoires.');
  }
});