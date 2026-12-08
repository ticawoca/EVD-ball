/**
 * Knopf "nach oben" — erscheint, sobald weit genug gescrollt ist
 *
 * Geladen über body-ende.php, gebaut nach min/scroll-to-top.js. Ab
 * welcher Scrollhöhe, steht in data-ab am Knopf ('ab' in
 * konfiguration.php).
 */

(function () {
    const knopf = document.querySelector('.back-to-top');
    if (!knopf) return;

    const ab = parseInt(knopf.dataset.ab, 10) || 600;

    const umschalten = () => {
        knopf.classList.toggle('is-visible', window.scrollY > ab);
    };
    umschalten();
    window.addEventListener('scroll', umschalten, { passive: true });

    knopf.addEventListener('click', () => {
        // Wer "Bewegung reduzieren" eingestellt hat, springt ohne Animation
        const ruhig = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({ top: 0, behavior: ruhig ? 'auto' : 'smooth' });
    });
})();
