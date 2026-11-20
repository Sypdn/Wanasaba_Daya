(() => {
  const sidebar = document.querySelector('.sidebar');
  const brand = document.querySelector('.sidebar-brand');
  const navigation = document.querySelector('.sidebar-nav');

  if (!sidebar || !brand || !navigation) return;

  navigation.id = 'admin-menu';

  const button = document.createElement('button');
  button.className = 'admin-menu-toggle';
  button.type = 'button';
  button.setAttribute('aria-label', 'Buka menu');
  button.setAttribute('aria-expanded', 'false');
  button.setAttribute('aria-controls', navigation.id);
  button.innerHTML = '<span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span>';
  brand.append(button);
  sidebar.classList.add('menu-ready');

  const setMenuOpen = isOpen => {
    sidebar.classList.toggle('menu-open', isOpen);
    button.setAttribute('aria-expanded', String(isOpen));
    button.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
  };

  button.addEventListener('click', () => {
    setMenuOpen(button.getAttribute('aria-expanded') !== 'true');
  });

  navigation.addEventListener('click', event => {
    if (event.target.closest('a')) setMenuOpen(false);
  });

  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') setMenuOpen(false);
  });
})();