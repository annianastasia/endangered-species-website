/* Filters the species cards by conservation status. */
document.querySelectorAll('[data-species-filter]').forEach((filter) => {
  const section = filter.closest('section');
  const items = [...section.querySelectorAll('[data-status]')];
  const status = section.querySelector('.filter-status');
  const buttons = [...filter.querySelectorAll('button')];

  filter.addEventListener('click', (event) => {
    const button = event.target.closest('button');
    if (!button) {
      return;
    }

    const value = button.dataset.filter;
    buttons.forEach((b) => b.setAttribute('aria-pressed', String(b === button)));
    items.forEach((item) => {
      item.hidden = value !== 'all' && item.dataset.status !== value;
    });

    const count = items.filter((item) => !item.hidden).length;
    status.textContent = count
      ? `${count} species shown`
      : `No species with the status “${button.textContent.trim()}” in our gallery right now.`;
  });
});
