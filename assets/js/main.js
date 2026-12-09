// Close the responsive navigation after selecting a destination.
document.querySelectorAll('#mainNav a').forEach((link) => {
  link.addEventListener('click', () => {
    const nav = document.querySelector('#mainNav');
    if (window.innerWidth < 992 && nav && nav.classList.contains('show')) {
      bootstrap.Collapse.getOrCreateInstance(nav).hide();
    }
  });
});

// Keep the service carousel's five small indicators in sync with its active slide.
const servicesCarousel = document.getElementById('servicesCarousel');
if (servicesCarousel) {
  const dots = servicesCarousel.querySelectorAll('.service-dots span');
  servicesCarousel.addEventListener('slid.bs.carousel', (event) => {
    dots.forEach((dot, index) => {
      dot.textContent = index === event.to ? '●' : '○';
      dot.setAttribute('aria-current', index === event.to ? 'true' : 'false');
    });
  });
}
