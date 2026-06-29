document.addEventListener('DOMContentLoaded', () => {
  const sysInfo = document.getElementById('ratcyber-footer-stats');
  if (sysInfo) {
    const mem = Math.floor(Math.random() * 40 + 30);
    const load = (Math.random() * 1.5).toFixed(2);
    sysInfo.textContent = `System v1.0.0 | Memory: ${mem}MB | Load: ${load}`;
  }
});
