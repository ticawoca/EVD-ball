/**
 * Kopfzeile — die fixe Zeile ('fix' => true in konfiguration.php)
 *
 * Geladen über body-ende.php, nur bei 'fix'; gebaut nach min/kopfzeile.js.
 *
 * Ist der <header> ganz aus dem Bild, bekommt die logo-line .ist-fix und
 * heftet sich oben an (CSS in _fix.scss). Steht sie im Fluss, hält
 * padding-top am Header ihren Platz frei — sonst rutschte der Inhalt um
 * ihre Höhe nach oben, genau in dem Moment, in dem sie fix wird.
 */

(function () {
    const aussen = document.querySelector('.logo-line-outer.fixierbar');
    const header = aussen && aussen.closest('header');
    if (!header || !('IntersectionObserver' in window)) return;

    const setzen = fix => {
        if (fix === aussen.classList.contains('ist-fix')) return;
        if (fix) {
            // Bei 'ueber-bild' liegt die Zeile schon außerhalb des Flusses
            if (getComputedStyle(aussen).position !== 'absolute') {
                header.style.paddingTop = aussen.offsetHeight + 'px';
            }
            aussen.classList.add('ist-fix');
        } else {
            aussen.classList.remove('ist-fix');
            header.style.paddingTop = '';
        }
    };

    new IntersectionObserver(([eintrag]) => setzen(!eintrag.isIntersecting)).observe(header);

    // Höhe der fixen Zeile für scroll-padding (Sprungziele und Fokus nicht
    // darunter). Nachgemessen, weil das Logo per Übergang schrumpft.
    new ResizeObserver(() => {
        if (!aussen.classList.contains('ist-fix')) return;
        document.documentElement.style.setProperty('--kopfzeile-fix-hoehe', aussen.offsetHeight + 'px');
    }).observe(aussen);
})();
