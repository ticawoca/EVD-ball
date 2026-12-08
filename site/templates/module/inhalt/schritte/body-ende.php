<?php

namespace ProcessWire;

/**
 * Baustein "Schritte" — Ziffern zeichnen, sobald sie zu sehen sind
 *
 * Wie im ALN-Projekt (js/script.js, svgStarten): Jede Ziffer wird einzeln
 * beobachtet und steht auf dem ersten Frame, bis sie selbst zu 30 % im
 * Bild ist. Innerhalb von data-nacheinander="ms" startet sie frühestens
 * diesen Abstand nach der vorigen, die gerade im Bild ist — so laufen sie
 * nacheinander, auch wenn alle zugleich auftauchen. Ziffern einer Reihe
 * werden zusammen eingeplant, damit die linke vor der rechten beginnt.
 * Ganz aus dem Bild: zurück auf Anfang, beim nächsten Erscheinen von vorn.
 *
 * Ohne JavaScript oder mit „Bewegung reduzieren“ stehen sie fertig da.
 */
?>
<script>
{
  const boxen = [...document.querySelectorAll('[data-zeichnen]')];
  const termine = new Map(); // Box => { zeit, timer }, solange sie im Bild ist
  const animationen = (box) => box.getAnimations({ subtree: true });
  const anfang = (box) => animationen(box).forEach((a) => { a.pause(); a.currentTime = 0; });

  const starten = (box) => {
    if (termine.has(box)) return;
    const rahmen = box.closest('[data-nacheinander]');
    const gruppe = rahmen ? boxen.filter((b) => rahmen.contains(b)) : [box];
    const abstand = Number(rahmen?.dataset.nacheinander ?? 0);
    const lage = box.getBoundingClientRect();
    const reihe = gruppe.filter((b) => !termine.has(b)
      && Math.abs(b.getBoundingClientRect().top - lage.top) <= lage.height * 0.3);

    reihe.forEach((b) => {
      const jetzt = performance.now();
      const belegt = gruppe.filter((g) => termine.has(g)).map((g) => termine.get(g).zeit + abstand);
      const termin = { zeit: Math.max(jetzt + 300, ...belegt) };
      termin.timer = setTimeout(() => {
        animationen(b).forEach((a) => { a.currentTime = 0; a.play(); });
      }, termin.zeit - jetzt);
      termine.set(b, termin);
    });
  };

  if (boxen.length && animationen(boxen[0]).length) {
    boxen.forEach(anfang);
    const beobachter = new IntersectionObserver((eintraege) => {
      eintraege.filter((e) => !e.isIntersecting).forEach(({ target }) => {
        clearTimeout(termine.get(target)?.timer);
        termine.delete(target);
        anfang(target);
      });
      eintraege.filter((e) => e.isIntersecting && e.intersectionRatio >= 0.3).forEach((e) => starten(e.target));
    }, { threshold: [0, 0.3] });
    boxen.forEach((box) => beobachter.observe(box));
  }
}
</script>
