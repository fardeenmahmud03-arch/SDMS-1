document.addEventListener('DOMContentLoaded', () => {
  // Subtle entrance reveal
  document.querySelectorAll('.stat-card, .card').forEach((el, idx) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(10px)';
    setTimeout(() => {
      el.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
      el.style.opacity = '1';
      el.style.transform = 'translateY(0)';
    }, Math.min(idx * 45, 350));
  });

  // Live table search filter if input[data-table-search] exists
  document.querySelectorAll('[data-table-search]').forEach(input => {
    const target = document.querySelector(input.dataset.tableSearch);
    if (!target) return;
    input.addEventListener('input', () => {
      const q = input.value.toLowerCase().trim();
      target.querySelectorAll('tbody tr').forEach(tr => {
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  });
});