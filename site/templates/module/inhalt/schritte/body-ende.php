<?php

namespace ProcessWire;

/**
 * Baustein "Schritte" — Ziffern zeichnen, sobald sie zu sehen sind
 *
 * Wie im INN-Projekt (js/script.js, animationSteuern): Bis der Block im
 * Bild ist, stehen die CSS-Animationen auf dem ersten Frame. Kommt er
 * ins Bild, laufen sie nach einer kurzen Pause von vorn — bei jedem
 * Hereinscrollen erneut. Ohne JavaScript oder mit „Bewegung reduzieren“
 * stehen die Ziffern einfach da.
 */
?>
<script>
{
  document.querySelectorAll('[data-zeichnen]').forEach((box) => {
    const animationen = () => box.getAnimations({ subtree: true });
    const anfang = () => animationen().forEach((a) => { a.pause(); a.currentTime = 0; });
    if (!animationen().length) return;
    anfang();
    let start;
    new IntersectionObserver(([eintrag]) => {
      clearTimeout(start);
      if (eintrag.isIntersecting) {
        start = setTimeout(() => animationen().forEach((a) => { a.currentTime = 0; a.play(); }), 300);
      } else {
        anfang();
      }
    }, { threshold: 0.3 }).observe(box);
  });
}
</script>
