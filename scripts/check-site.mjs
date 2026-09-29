// Smoke-check the rendered WordPress site. BASE defaults to the local compose override.
const base = process.env.BASE || 'http://localhost:8090';
const routes = [
  '/', '/about/', '/works/', '/works/aster/', '/works/namu/', '/works/forma/',
  '/insights/', '/insights/motion-matters/', '/insights/quiet-design/', '/insights/better-stories/',
  '/contact/',
  '/en/', '/en/about-us/', '/en/works/', '/en/works/aster-culture/',
  '/en/insights/', '/en/insights/how-motion-gives-direction/', '/en/contact-us/',
];
// Page-specific markers that a bare index.php fallback would not render.
const bodyMarkers = {
  '/about/': 'about-orbit',
  '/en/about-us/': 'about-orbit',
  '/contact/': 'contact-form',
  '/en/contact-us/': 'contact-form',
};
let checked = 0;
for (const route of routes) {
  const res = await fetch(base + route);
  const html = await res.text();
  if (!res.ok) throw new Error(`${route}: HTTP ${res.status}`);
  for (const marker of ['<main id="main">', '<title>', 'site-footer']) {
    if (!html.includes(marker)) throw new Error(`${route}: missing ${marker}`);
  }
  if (bodyMarkers[route] && !html.includes(bodyMarkers[route])) {
    throw new Error(`${route}: page body not rendered (fell back to index.php?)`);
  }
  if (!/<h1|<!--\s*<h1/.test(html) && !html.includes('page-title') && !html.includes('cinematic-title')) {
    throw new Error(`${route}: no heading rendered`);
  }
  checked++;
}
for (const asset of ['site.css', 'theme.js', 'morrow-logo.svg', 'hero-dream.jpg']) {
  const res = await fetch(`${base}/wp-content/themes/morrow/assets/${asset}`);
  if (!res.ok) throw new Error(`asset ${asset}: HTTP ${res.status}`);
}
const admin = await fetch(`${base}/wp-login.php`);
if (!admin.ok) throw new Error(`/wp-login.php: HTTP ${admin.status}`);
console.log(`Checked ${checked} pages (incl. /en/), theme assets, and wp-login at ${base}.`);
