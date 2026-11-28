// «نسخ» buttons: shown only when the browser can copy; the number stays selectable without them.
if (navigator.clipboard) {
  document.querySelectorAll('[data-copy]').forEach((button) => {
    const target = document.querySelector(button.dataset.copy);
    if (!target) return;
    button.hidden = false;
    button.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(target.textContent.trim());
        button.textContent = 'اتنسخ ✓';
        button.dataset.done = '';
        setTimeout(() => { button.textContent = 'نسخ'; delete button.dataset.done; }, 2000);
      } catch (_) { /* leave the number for manual copying */ }
    });
  });
}
