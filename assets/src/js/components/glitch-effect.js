export default function initGlitch() {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  document.querySelectorAll('[data-ratcyber-glitch]').forEach(el => {
    el.classList.add('ratcyber-glitch');
  });
}
