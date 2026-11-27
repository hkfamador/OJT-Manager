// Close the mobile menu after a menu link is tapped.
const menu = document.getElementById('siteMenu');

menu?.querySelectorAll('a').forEach((link) => {
  link.addEventListener('click', () => window.bootstrap?.Offcanvas.getInstance(menu)?.hide());
});
