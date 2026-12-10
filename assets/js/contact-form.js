// After a failed submit, move focus to the error summary so screen readers
// announce it and keyboard users can jump straight to the first problem.
(() => {
  const alert = document.getElementById('form-alert');
  if (alert) alert.focus({ preventScroll: true });
})();
