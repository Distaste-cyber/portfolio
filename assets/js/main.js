// 1. Theme toggle (remembered in localStorage)
(function () {
  const root = document.documentElement;
  const saved = localStorage.getItem('theme');
  if (saved) root.setAttribute('data-bs-theme', saved);
  const btn = document.getElementById('themeToggle');
  if (btn) btn.addEventListener('click', () => {
    const next = root.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-bs-theme', next);
    localStorage.setItem('theme', next);
  });
})();

// 2. Date-based experience calculation
(function () {
  const el = document.getElementById('expYears');
  if (!el || !el.dataset.start) return;
  const start = new Date(el.dataset.start);
  if (isNaN(start)) return;
  const now = new Date();
  let years = now.getFullYear() - start.getFullYear();
  if (now < new Date(now.getFullYear(), start.getMonth(), start.getDate())) years--;
  el.textContent = Math.max(years, 0);
})();

// 3. Project search + category filter
(function () {
  const grid = document.getElementById('projectGrid');
  if (!grid) return;
  const items = [...grid.querySelectorAll('.project-item')];
  const search = document.getElementById('search');
  const filters = document.getElementById('filters');
  const none = document.getElementById('noResults');
  let cat = 'all';
  function apply() {
    const q = search.value.trim().toLowerCase();
    let shown = 0;
    items.forEach(i => {
      const ok = (cat === 'all' || i.dataset.cat === cat) && i.dataset.text.includes(q);
      i.classList.toggle('d-none', !ok);
      if (ok) shown++;
    });
    none.classList.toggle('d-none', shown > 0);
  }
  search.addEventListener('input', apply);
  filters.addEventListener('click', ev => {
    const b = ev.target.closest('button[data-cat]');
    if (!b) return;
    cat = b.dataset.cat;
    filters.querySelectorAll('button').forEach(x => {
      x.classList.toggle('btn-primary', x === b);
      x.classList.toggle('btn-outline-primary', x !== b);
    });
    apply();
  });
})();

// 4. Contact form validation (client side; server re-validates)
(function () {
  const form = document.getElementById('contactForm');
  if (!form) return;
  form.addEventListener('submit', ev => {
    if (!form.checkValidity()) { ev.preventDefault(); ev.stopPropagation(); }
    form.classList.add('was-validated');
  });
})();
