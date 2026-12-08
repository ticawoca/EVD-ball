/**
 * Navigation — Burger-Knopf, Untermenüs, Touch und Tastatur
 *
 * Wird über module/seite/navigation/body-ende.php geladen, sobald es die
 * Navigation gibt.
 *
 * Waagerechte Navigation (Desktop): Mit der Maus öffnet das Überfahren
 * (CSS), ein Klick setzt keinen Zustand — sonst blieben zwei Menüs
 * offen, das angeklickte und das gerade überfahrene. Den Zustand
 * .is-open setzen nur Touch und Tastatur.
 *
 * Burger: Ein Tipp oder Klick klappt auf, jede Ebene für sich.
 *
 * Schalter sind Elemente mit role="button" und aria-controls (nav.php);
 * dieses Skript hält aria-expanded aktuell.
 */

document.addEventListener('DOMContentLoaded', () => {

   // Womit zuletzt gezeigt wurde: 'mouse', 'touch' oder 'pen'
   let zeigerart = 'mouse';
   document.addEventListener('pointerdown', event => {
      zeigerart = event.pointerType;
   }, true);

   // Tastatur löst ein click mit detail 0 aus
   const perMaus = event => event.detail !== 0 && zeigerart === 'mouse';

   const panelVon = schalter => document.getElementById(schalter.getAttribute('aria-controls'));

   const setzen = (schalter, offen) => {
      schalter.setAttribute('aria-expanded', String(offen));
      schalter.classList.toggle('open', offen);
      panelVon(schalter)?.classList.toggle('is-open', offen);
   };


   /* ----------------------------------------------------------------
    * Burger-Knopf
    * ------------------------------------------------------------- */

   const knopf = document.querySelector('.nav-toggle');
   const burger = document.getElementById('mobile-nav');

   if (knopf && burger) {
      knopf.setAttribute('aria-controls', 'mobile-nav');
      knopf.setAttribute('aria-expanded', 'false');

      // Das Menü beginnt an der Oberkante der Kopfzeile, seine Punkte erst
      // unter dem Knopf. Wie tief der steht, hängt an der Logo-Höhe.
      const knopfUnten = () => {
         const abstand = knopf.getBoundingClientRect().bottom - burger.getBoundingClientRect().top;
         burger.style.setProperty('--knopf-unten', Math.round(abstand) + 'px');
      };
      window.addEventListener('resize', () => {
         if (burger.classList.contains('is-open')) knopfUnten();
      });

      const burgerSetzen = offen => {
         if (offen) knopfUnten();
         knopf.setAttribute('aria-expanded', String(offen));
         knopf.classList.toggle('is-open', offen);
         burger.classList.toggle('is-open', offen);
      };

      knopf.addEventListener('click', event => {
         burgerSetzen(knopf.getAttribute('aria-expanded') !== 'true');
         event.stopPropagation();
      });

      // Ein Link im Menü schließt es
      burger.addEventListener('click', event => {
         if (event.target.closest('a')) burgerSetzen(false);
      });

      // Klick daneben und Escape schließen
      document.addEventListener('click', event => {
         if (!burger.contains(event.target) && !knopf.contains(event.target)) burgerSetzen(false);
      });
      document.addEventListener('keydown', event => {
         if (event.key === 'Escape') burgerSetzen(false);
      });
   }


   /* ----------------------------------------------------------------
    * Schalter im Burger — jede Ebene klappt für sich auf
    * ------------------------------------------------------------- */

   document.querySelectorAll('nav.mobile [role="button"][aria-controls]').forEach(schalter => {
      const umschalten = () => setzen(schalter, schalter.getAttribute('aria-expanded') !== 'true');

      schalter.addEventListener('click', event => {
         umschalten();
         event.stopPropagation();
      });
      schalter.addEventListener('keydown', event => {
         if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            umschalten();
         }
      });
   });


   /* ----------------------------------------------------------------
    * Waagerechte Navigation
    * ------------------------------------------------------------- */

   const desktopSchalter = [...document.querySelectorAll('nav.desktop .nav-1 > .nav-1-label[role="button"]')];
   const desktopLinks = [...document.querySelectorAll('nav.desktop .nav-1 > a.nav-1-label')]
      .filter(link => link.parentElement.querySelector(':scope > .nav-2-container'));

   const desktopSchliessen = ausser => {
      desktopSchalter.forEach(s => { if (s !== ausser) setzen(s, false); });
      desktopLinks.forEach(l => {
         if (l === ausser) return;
         l.parentElement.querySelector(':scope > .nav-2-container').classList.remove('is-open');
      });
   };

   // 'nur-sortierung': Überseiten sind Schalter
   desktopSchalter.forEach(schalter => {
      schalter.addEventListener('click', event => {
         event.stopPropagation();
         if (perMaus(event)) return; // Maus: das Überfahren öffnet
         const offen = schalter.getAttribute('aria-expanded') !== 'true';
         desktopSchliessen(schalter);
         setzen(schalter, offen);
      });
      schalter.addEventListener('keydown', event => {
         if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            const offen = schalter.getAttribute('aria-expanded') !== 'true';
            desktopSchliessen(schalter);
            setzen(schalter, offen);
         }
      });
   });

   // 'klickbar': Überseiten sind Links. Auf Touch-Geräten öffnet der
   // erste Tipp das Untermenü, der zweite folgt dem Link. Maus und
   // Tastatur folgen sofort (Überfahren bzw. Fokus öffnen per CSS).
   desktopLinks.forEach(link => {
      const panel = link.parentElement.querySelector(':scope > .nav-2-container');
      link.addEventListener('click', event => {
         if (event.detail === 0 || zeigerart === 'mouse') return;
         if (panel.classList.contains('is-open')) return;
         event.preventDefault();
         event.stopPropagation();
         desktopSchliessen(link);
         panel.classList.add('is-open');
      });
   });

   if (desktopSchalter.length || desktopLinks.length) {
      // Klick oder Tipp daneben schließt
      document.addEventListener('click', () => desktopSchliessen(null));

      // Verlässt der Fokus ein Untermenü, schließt es
      document.addEventListener('focusin', event => {
         desktopSchalter.forEach(schalter => {
            const drin = schalter.parentElement.contains(event.target);
            if (!drin && schalter.getAttribute('aria-expanded') === 'true') setzen(schalter, false);
         });
      });

      // Escape schließt auch ein per Hover oder Fokus offenes Untermenü:
      // .zu unterdrückt das CSS-Öffnen, inert nimmt es aus der Tab-Folge,
      // bis Maus oder Fokus den Punkt verlassen. Der Fokus springt auf den
      // Hauptpunkt zurück.
      const zu = (punkt, an) => {
         punkt.classList.toggle('zu', an);
         punkt.querySelector(':scope > .nav-2-container').inert = an;
      };
      document.addEventListener('keydown', event => {
         if (event.key !== 'Escape') return;
         const punkt = document.activeElement?.closest('nav.desktop .nav-1')
            || document.querySelector('nav.desktop .nav-1:hover');
         desktopSchliessen(null);
         if (!punkt || !punkt.querySelector(':scope > .nav-2-container')) return;
         if (punkt.contains(document.activeElement)) punkt.querySelector('.nav-1-label').focus();
         zu(punkt, true);
      });
      document.querySelectorAll('nav.desktop .nav-1').forEach(punkt => {
         if (!punkt.querySelector(':scope > .nav-2-container')) return;
         punkt.addEventListener('mouseleave', () => zu(punkt, false));
         punkt.addEventListener('focusout', event => {
            if (!punkt.contains(event.relatedTarget)) zu(punkt, false);
         });
      });
   }

});
