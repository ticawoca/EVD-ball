// Ausführen, wenn Website geladen wurde
document.addEventListener('DOMContentLoaded', () => {
   
   //Safari-Bug beheben: Checkboxen, Links etc. in Tab-Reihenfolge aufnehmen
   document.querySelectorAll('a[href], button, input, select, textarea')
     .forEach(el => {
         if (!el.hasAttribute('tabindex')) {
             el.setAttribute('tabindex', '0');
         }
     });
   
   /**
    * Nach einem fehlgeschlagenen Versand zum Formular springen
    *
    * Das Attribut setzt module/inhalt/formular/render.php, wenn der Hook in
    * ready.php einen Fehler gemeldet hat. Ohne den Sprung landet man
    * wieder am Seitenanfang und sieht die Fehlermeldung nicht.
    */
   const jumpZiel = document.querySelector('[data-jump-to]');
   if (jumpZiel) {
      jumpZiel.scrollIntoView({ behavior: 'smooth', block: 'start' });

      // Fokus auf das erste fehlerhafte Feld, damit auch ohne Blick auf
      // den Bildschirm klar ist, wo es hakt.
      const fehler = jumpZiel.querySelector('.InputfieldStateError input, .InputfieldStateError textarea, .InputfieldStateError select');
      if (fehler) fehler.focus({ preventScroll: true });
   }

   /**
    * Fehlermarkierung eines Formularfelds zurücknehmen, sobald es bearbeitet wird
    *
    * FormBuilder setzt InputfieldStateError beim Prüfen auf dem Server. Ob
    * der Inhalt danach geändert wurde, sieht CSS nicht — ein ausgefülltes
    * Feld mit falscher Antwort (z. B. die Spamschutz-Frage) bliebe sonst rot.
    */
   document.querySelectorAll('.FormBuilder .InputfieldStateError').forEach(feld => {
      const zuruecknehmen = () => {
         feld.classList.remove('InputfieldStateError');
         feld.querySelector('.input-error')?.remove();
      };
      feld.addEventListener('input', zuruecknehmen, { once: true });
      feld.addEventListener('change', zuruecknehmen, { once: true });
   });

   /*****************************************************************************/
   
   /* Akkordeon: beim Öffnen alle anderen schließen (nur eins offen) */
   const accButtons = document.querySelectorAll('button.acc-label');
   
   accButtons.forEach(button => {
      button.addEventListener('click', () => {
         const panel  = document.getElementById(button.getAttribute('aria-controls'));
         const isOpen = button.getAttribute('aria-expanded') === 'true';
   
         /* Nur die Eintraege der eigenen Gruppe schliessen. Ohne den
            Bezug auf .accordion-gruppe machten zwei Akkordeons auf einer
            Seite sich gegenseitig zu. */
         const gruppe = button.closest('.accordion-gruppe') || document;

         gruppe.querySelectorAll('button.acc-label').forEach(b => {
            b.setAttribute('aria-expanded', 'false');
            b.classList.remove('is-open');
         });
         gruppe.querySelectorAll('.accordion-content').forEach(c => {
            c.classList.remove('is-open');
         });
   
         if (!isOpen && panel) {
            button.setAttribute('aria-expanded', 'true');
            button.classList.add('is-open');
            panel.classList.add('is-open');
         }
      });
   });
   
   /*****************************************************************************/
   /**
    * Entschlüsselt alle Elemente mit .js-email, die per PHP zuvor
    * verschlüsselte ASCII-Codes erhalten haben.
    *
    * Funktionsweise:
    * - data-code enthält eine kommagetrennte Liste modifizierter ASCII-Werte
    * - data-key definiert den Subtraktionswert zur Rückrechnung
    * - das Array wird zurückgedreht und wieder in eine Zeichenkette umgewandelt
    *
    * Ergebnis:
    * Das <a>-Element bekommt ein korrektes "mailto:"-Href.
    * Optional kann auch der Linktext auf die entschlüsselte E-Mail gesetzt werden.
    */
   /* E-Mail-Adressen entschlüsseln (per PHP verschlüsselte ASCII-Codes) */
   document.querySelectorAll('.js-email').forEach(el => {
      const key  = parseInt(el.dataset.key, 10);
      const code = el.dataset.code || '';
      if (!code) return;
   
      // Codes umkehren, je Wert den Key abziehen, zurück in Zeichen wandeln
      const email = code
         .split(',')
         .reverse()
         .map(n => parseInt(n, 10))
         .filter(n => !isNaN(n))
         .map(n => String.fromCharCode(n - key))
         .join('');
   
      el.setAttribute('href', 'mailto:' + email);
   
      // Optional: Linktext = entschlüsselte E-Mail
      if (el.dataset.setLabel === '1') {
         el.textContent = email;
      }
   });

   /*****************************************************************************/
   /* Fokus-Stile nur bei Tastatur-Navigation (.user-is-tabbing) */
   function handleFirstTab(e) {
       if (e.key === 'Tab') {
           document.body.classList.add('user-is-tabbing');
           window.removeEventListener('keydown', handleFirstTab);
           window.addEventListener('mousedown', handleMouseDownOnce);
       }
   }
   function handleMouseDownOnce() {
       document.body.classList.remove('user-is-tabbing');
       window.removeEventListener('mousedown', handleMouseDownOnce);
       window.addEventListener('keydown', handleFirstTab);
   }
   window.addEventListener('keydown', handleFirstTab);
   
   /*****************************************************************************/
   // Animation eines SVG an die Sichtbarkeit binden. Bis es zu sehen
   // ist, steht es auf dem ersten Frame; jedes Mal, wenn es ins Bild
   // kommt, läuft die Animation von vorn — etwas später, damit man den
   // Anfang auch sieht: data-verzoegerung in ms, sonst 400.
   const animationSteuern = (box, svg) => {
      const animationen = () => svg.getAnimations({ subtree: true });
      const anfang = () => animationen().forEach(a => { a.pause(); a.currentTime = 0; });
      anfang();

      // Wer vor dem Start wieder wegscrollt, sieht weiter den ersten Frame
      let start;
      new IntersectionObserver(([eintrag]) => {
         clearTimeout(start);
         if (eintrag.isIntersecting) {
            start = setTimeout(() => {
               animationen().forEach(a => { a.currentTime = 0; a.play(); });
            }, Number(box.dataset.verzoegerung ?? 400));
         } else {
            anfang();
         }
      }, { threshold: 0.3 }).observe(box);
   };

   // Eingebettete SVGs (data-animation): stehen schon im HTML, damit Farbe
   // und Hover-Animation vom Seiten-CSS kommen.
   document.querySelectorAll('[data-animation]').forEach(box => {
      const svg = box.querySelector('svg');
      if (svg) animationSteuern(box, svg);
   });

   // Animierte SVGs aus Dateien (data-svg, etwa die Animierte Grafik)
   // direkt in die Seite holen — als <img> ließe es sich nicht anhalten.
   // Es liegt in einem Shadow DOM, damit seine Klassen und Keyframes nicht
   // ins Seiten-CSS geraten.
   document.querySelectorAll('[data-svg]').forEach(async box => {
      const antwort = await fetch(box.dataset.svg);
      if (!antwort.ok) return;
      const schatten = box.attachShadow({ mode: 'open' });
      // pointer-events: none — eigene Hover-Animationen im SVG bleiben
      // aus, das Überfahren regelt das Seiten-CSS
      schatten.innerHTML = '<style>svg{display:block;width:100%;height:auto;pointer-events:none}</style>' + await antwort.text();
      const svg = schatten.querySelector('svg');
      if (!svg) return;
      svg.setAttribute('aria-hidden', 'true');

      // Hover-Animationen im SVG laufen, wenn der Link darum herum
      // überfahren oder per Tastatur erreicht wird — :host(.hover) im SVG
      const link = box.closest('a');
      if (link) {
         const an = () => box.classList.add('hover');
         const aus = () => box.classList.remove('hover');
         link.addEventListener('mouseenter', an);
         link.addEventListener('mouseleave', aus);
         link.addEventListener('focus', an);
         link.addEventListener('blur', aus);
      }

      animationSteuern(box, svg);
   });

   /*****************************************************************************/
   // Alle Elemente auswählen, die beim Scrollen animiert werden sollen
   // Die Klasse ".animation-element" dient als Trigger-Basis
   /*
   const elements = document.querySelectorAll('.animation-element');
   
   // IntersectionObserver überwacht, ob ein Element in den sichtbaren Bereich
   // (Viewport) eintritt oder ihn verlässt
   const observer = new IntersectionObserver((entries) => {
   
      // entries enthält alle Elemente, deren Sichtbarkeitsstatus sich geändert hat
      entries.forEach(entry => {
   
      // Die Klasse "in-view" wird gesetzt, sobald das Element sichtbar ist
      // und entfernt, sobald es den sichtbaren Bereich wieder verlässt.
      // entry.isIntersecting ist true, wenn das Element den Viewport
      // gemäß threshold-Regel überschneidet.
      entry.target.classList.toggle('in-view', entry.isIntersecting);
      });
   }, {
      // threshold definiert, wie viel Prozent des Elements sichtbar sein müssen,
      // bevor isIntersecting = true wird.
      // 0.1 bedeutet: 10 % des Elements müssen im Viewport sein.
      threshold: 0.1
   });
   
   // Jedes gefundene Element wird dem Observer zur Überwachung übergeben
   elements.forEach(el => observer.observe(el));
   */
   
   /*****************************************************************************/
   //* Teaser: ganzer Kasten klickbar – außer bei Klick auf einen echten Link */
   /*
   document.querySelectorAll('.veranstaltung-teasers .veranstaltung-teaser').forEach(teaser => {
      teaser.addEventListener('click', event => {
         if (event.target.closest('a')) return; // echter Link macht seine Sache selbst
         const url = teaser.querySelector('a.pfeil-verlinkung')?.getAttribute('href');
         if (url) window.location.href = url;
      });
   });
   */
   
});