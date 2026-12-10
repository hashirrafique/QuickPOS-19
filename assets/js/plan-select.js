// Pricing buttons: preselect the plan in the contact form and scroll there
// without reloading. Without JavaScript the ?plan= link does the same job via PHP.
(() => {
  const select = document.getElementById('plan');
  const contact = document.getElementById('contact');
  if (!select || !contact) return;

  document.querySelectorAll('a[data-plan]').forEach((link) => {
    link.addEventListener('click', (event) => {
      const plan = link.dataset.plan;
      if (![...select.options].some((option) => option.value === plan)) return;

      event.preventDefault();
      select.value = plan;
      contact.scrollIntoView({ behavior: 'smooth', block: 'start' });
      history.replaceState(null, '', '#contact');
      document.getElementById('name')?.focus({ preventScroll: true });
    });
  });
})();
