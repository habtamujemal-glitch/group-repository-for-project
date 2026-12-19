document.addEventListener('DOMContentLoaded', () => {
  // Small progressive enhancement: prevent accidental double-submit on forms.
  document.querySelectorAll('form').forEach((form) => {
    form.addEventListener('submit', () => {
      const button = form.querySelector('button[type="submit"]');
      if (button) {
        button.dataset.originalText = button.textContent;
        button.disabled = true;
        button.textContent = 'Please wait...';
      }
    });
  });
});
