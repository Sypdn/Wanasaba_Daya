(() => {
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reducedMotion || !('IntersectionObserver' in window)) return;

  const selectors = [
    'main > section',
    '.population-item',
    '.jalan-item',
    '.kabar-item',
    '.prinsip-item',
    '.kontak-list > div',
    '.sekolah li',
    '.perangkat li',
    '.feedback-aside',
    '.feedback-form',
    '.page-heading',
    '.admin-wrap > .panel',
    '.cards .card',
  ];
  const candidates = [...document.querySelectorAll(selectors.join(','))];
  const elements = candidates.filter(element =>
    !candidates.some(other => other !== element && element.contains(other))
  );
  if (!elements.length) return;

  const groupIndexes = new WeakMap();
  for (const element of elements) {
    const group = element.parentElement;
    const index = groupIndexes.get(group) ?? 0;
    groupIndexes.set(group, index + 1);
    element.classList.add('motion-item');
    element.style.setProperty('--motion-delay', `${Math.min(index, 5) * 45}ms`);
  }

  const observer = new IntersectionObserver(entries => {
    for (const entry of entries) {
      if (!entry.isIntersecting) continue;
      entry.target.classList.add('motion-visible');
      observer.unobserve(entry.target);
    }
  }, { rootMargin: '0px 0px -36px 0px', threshold: 0 });

  document.documentElement.classList.add('motion-ready');
  elements.forEach(element => observer.observe(element));
})();
