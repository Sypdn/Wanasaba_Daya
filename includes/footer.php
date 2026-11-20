<footer class="kaki">
  <div class="wrap footer-grid">
    <div class="footer-brand">
      <img src="logo.png" alt="Logo Desa Wanasaba Daya" loading="lazy">
      <div class="footer-brand-copy">
        <strong>Pemerintah Desa Wanasaba Daya</strong>
        <p>Desa Wanasaba Daya, Kecamatan Wanasaba, Kabupaten Lombok Timur<br>Provinsi Nusa Tenggara Barat, 83650<br>Kode Wilayah: 52.03.14.2013</p>
      </div>
    </div>
    <div class="footer-column"><h2>Alamat Kantor</h2><p>Jln. Jurusan Wanasaba-Karang Baru Km. 05, Kecamatan Wanasaba, Kabupaten Lombok Timur, Nusa Tenggara Barat</p></div>
    <div class="footer-column"><h2>Hubungi Kami</h2><p>08xxxxxxxxxx<br><a href="mailto:emaildesa@digitaldesa.id">emaildesa@digitaldesa.id</a></p></div>
  </div>
  <div class="footer-credit">© 2026 Powered by klp29 kkn wanasaba daya fakultas teknik universitas hamzanwadi</div>
</footer>
<script src="js/motion.js?v=2" defer></script>
<script>
const menuButton = document.querySelector('.menu-toggle');
const siteHeader = document.querySelector('.topbar-in');
const siteNavigation = document.querySelector('#menu-utama');

if (menuButton && siteHeader && siteNavigation) {
  const closeMenu = () => {
    menuButton.setAttribute('aria-expanded', 'false');
    menuButton.setAttribute('aria-label', 'Buka menu');
    siteHeader.classList.remove('menu-open');
  };

  menuButton.addEventListener('click', () => {
    const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
    menuButton.setAttribute('aria-expanded', String(!isOpen));
    menuButton.setAttribute('aria-label', isOpen ? 'Buka menu' : 'Tutup menu');
    siteHeader.classList.toggle('menu-open', !isOpen);
  });

  siteNavigation.addEventListener('click', event => {
    if (event.target.closest('a')) closeMenu();
  });

  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeMenu();
  });
}
</script>
</body>
</html>
