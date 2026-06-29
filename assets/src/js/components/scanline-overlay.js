export default function initScanlines() {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const overlay = document.createElement('div');
  overlay.className = 'ratcyber-scanlines';
  overlay.setAttribute('aria-hidden', 'true');
  document.body.appendChild(overlay);
}
