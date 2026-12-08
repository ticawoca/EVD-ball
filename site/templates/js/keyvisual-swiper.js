/**
 * keyvisual-slider.js
 * ---------------------------------------------------------------------------
 * Keyvisual: automatisches Überblenden (Fade), ohne Pfeile/Dots, ohne Touch.
 *
 * Barrierefreiheit:
 *   - Kein Autoplay bei "Bewegung reduzieren" im Betriebssystem.
 *   - Fokus im Slider (Tastatur): Autoplay ruht, sonst wechselt die Slide
 *     unter dem fokussierten Element weg. Beim Verlassen läuft es weiter.
 *   - Außerhalb des Fensters ruht es ebenfalls — sonst wäre beim
 *     Zurückscrollen schon irgendein Bild dran.
 *   - Nicht sichtbare Slides sind inert — Tab landet nie auf einem Link
 *     einer ausgeblendeten Slide.
 *
 * Offen: Ohne Pfeile oder Punkte gibt es keine Möglichkeit, das Autoplay
 * anzuhalten (WCAG 2.2.2). Wer eine Steuerung einbaut, sollte beim
 * Benutzen autoplay.stop() aufrufen und autoplaySteuern() danach nichts
 * mehr starten lassen — wie module/inhalt/slider/slider.js in INN.
 *
 * Benötigt: swiper-bundle(.min).js – VOR diesem Script einbinden.
 * Mehrfach: ja – beliebig viele .keyvisual-swiper pro Seite.
 * Tut nichts, wenn keine .keyvisual-swiper vorhanden ist.
 */
/* global Swiper */ // kommt aus swiper-bundle.js

document.addEventListener('DOMContentLoaded', function () {
  var ruhig = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.querySelectorAll('.keyvisual-swiper').forEach(function (el) {

    // Nur die sichtbare Slide bleibt per Tastatur und Vorleseprogramm erreichbar
    function sichtbareSlide(swiper) {
      swiper.slides.forEach(function (slide, i) {
        slide.inert = (i !== swiper.activeIndex);
      });
    }

    var swiper = new Swiper(el, {
      effect: 'fade',
      fadeEffect: { crossFade: true },
      loop: true,
      speed: 1200,
      autoplay: {
        enabled: !ruhig,
        delay: 4000,
        disableOnInteraction: false,
        pauseOnMouseEnter: false,
      },
      allowTouchMove: false,   // = swipe:false + draggable:false
      a11y: false,             // = accessibility:false

      on: {
        init: sichtbareSlide,
        slideChange: sichtbareSlide,
      },
    });

    // Autoplay läuft nur, wenn der Slider zu sehen ist und kein Fokus
    // darin steht.
    //
    // stop() und start() statt pause() und resume(): pause() setzt nur
    // aus und liefe nach dem nächsten Wechsel wieder an.
    var imBild = false, fokus = false;
    function autoplaySteuern() {
      if (ruhig) return;
      var soll = imBild && !fokus;
      if (soll && !swiper.autoplay.running) swiper.autoplay.start();
      if (!soll && swiper.autoplay.running) swiper.autoplay.stop();
    }

    el.addEventListener('focusin', function () {
      fokus = true;
      autoplaySteuern();
    });
    el.addEventListener('focusout', function (e) {
      if (el.contains(e.relatedTarget)) return;
      fokus = false;
      autoplaySteuern();
    });

    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (eintraege) {
        imBild = eintraege[0].isIntersecting;
        autoplaySteuern();
      }, { threshold: 0.5 }).observe(el);
    } else {
      imBild = true;
    }
    autoplaySteuern();

    if (!ruhig && el.closest('#keyvisual.kenburns')) kenburnsCanvas(el, swiper);
  });
});


/**
 * Ken Burns im Canvas statt per CSS (aus INN)
 *
 * Firefox zeigt einen per CSS skalierten Bildausschnitt nur in ganzen
 * Pixelschritten: Beim langsamen Zoom stand in INN gemessen jeder dritte
 * (Retina) bis jeder zweite Frame still, auf Bildschirmen ohne Retina
 * sichtbar als Ruckeln. drawImage() rechnet dagegen mit Kommazahlen und
 * glättet die Teilpixel — der Zoom gleitet in jedem Frame (gemessen: 0 %
 * stehende Frames).
 *
 * Das <img> bleibt im Markup (Alt-Text, Suchmaschinen, ohne JavaScript),
 * ist mit der Klasse .kenburns-canvas aber unsichtbar; der Canvas liegt
 * darüber. Ohne JavaScript oder bei "Bewegung reduzieren" bleibt alles
 * beim CSS (_kenburns.scss). Dauer, Start- und Endgröße kommen von dort
 * (--kenburns-dauer, --kenburns-start, --kenburns-ende) — ob hinein oder
 * heraus gezoomt wird, entscheidet allein das CSS.
 *
 * Nur im Slider: Ein einzelnes Bild lädt dieses Skript nicht
 * (body-ende.php) und zoomt weiter per CSS.
 */
function kenburnsCanvas(el, swiper) {
  var kv = el.closest('#keyvisual');
  var stil = getComputedStyle(kv);
  var dauer = parseFloat(stil.getPropertyValue('--kenburns-dauer')) * 1000;
  var anfang = parseFloat(stil.getPropertyValue('--kenburns-start')) || 1;
  var ende = parseFloat(stil.getPropertyValue('--kenburns-ende')) || 1;
  if (!dauer || anfang === ende) return;

  var lagen = [];
  swiper.slides.forEach(function (slide) {
    var img = slide.querySelector('img');
    var kasten = slide.querySelector('.slide-img');
    if (!img || !kasten) return;
    var canvas = document.createElement('canvas');
    canvas.className = 'kenburns-leinwand';
    canvas.setAttribute('aria-hidden', 'true');
    kasten.appendChild(canvas);
    var lage = { slide: slide, img: img, kasten: kasten, canvas: canvas,
                 ctx: canvas.getContext('2d', { alpha: false }), start: null };
    lagen.push(lage);
    // Nachgeladene oder per srcset gewechselte Bildgröße neu zeichnen
    img.addEventListener('load', function () { zeichnen(lage, performance.now()); });
  });
  if (!lagen.length || !lagen[0].ctx) return;

  // Übernahme: Die erste Slide zoomt schon per CSS — dort weitermachen,
  // sonst springt das Bild beim Umschalten
  var aktiv = lagen.filter(function (l) { return l.slide === swiper.slides[swiper.activeIndex]; })[0];
  if (aktiv) {
    var css = aktiv.img.getAnimations ? aktiv.img.getAnimations()[0] : null;
    aktiv.start = performance.now() - (css && css.currentTime ? css.currentTime : 0);
    aktiv.aktiv = true;
  }
  kv.classList.add('kenburns-canvas');

  // Wann eine Slide neu beginnt, sieht bild() an der Klasse selbst —
  // nicht am Ereignis slideChange: Im Loop sortiert Swiper die Slides um,
  // und beim Ereignis zeigt activeIndex noch auf die falsche. Ab der
  // zweiten Runde hüpfte das neue Bild deshalb einen Frame lang in der
  // Größe vom letzten Mal.

  // Canvas in Gerätepixeln, damit nichts unscharf hochgerechnet wird
  function groesse(lage) {
    var dpr = window.devicePixelRatio || 1;
    var w = Math.round(lage.kasten.clientWidth * dpr);
    var h = Math.round(lage.kasten.clientHeight * dpr);
    if (lage.canvas.width !== w || lage.canvas.height !== h) {
      lage.canvas.width = w;
      lage.canvas.height = h;
    }
  }

  // object-fit: cover mit object-position des Bildes nachbauen, dann um
  // die Mitte skalieren wie transform-origin: 50% 50%
  function zeichnen(lage, jetzt) {
    var img = lage.img;
    if (!img.complete || !img.naturalWidth) return;
    groesse(lage);
    var W = lage.canvas.width, H = lage.canvas.height;
    if (!W || !H) return;
    var p = lage.start === null ? 0 : Math.min(1, Math.max(0, (jetzt - lage.start) / dauer));
    var s = anfang + (ende - anfang) * p;
    var deck = Math.max(W / img.naturalWidth, H / img.naturalHeight);
    var bw = img.naturalWidth * deck, bh = img.naturalHeight * deck;
    var pos = getComputedStyle(img).objectPosition.split(' ');
    var px = /%$/.test(pos[0]) ? parseFloat(pos[0]) / 100 : 0.5;
    var py = /%$/.test(pos[1] || '') ? parseFloat(pos[1]) / 100 : 0.5;
    var bx = (W - bw) * px, by = (H - bh) * py;
    var ctx = lage.ctx;
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = 'high';
    ctx.drawImage(img, W / 2 + (bx - W / 2) * s, H / 2 + (by - H / 2) * s, bw * s, bh * s);
  }

  // Nur zeichnen, solange der Slider im Bild ist
  var sichtbar = true, schleife = null;
  function bild(jetzt) {
    lagen.forEach(function (l) {
      var istAktiv = l.slide.classList.contains('swiper-slide-active');
      // gerade aktiv geworden: Zoom von vorn. Die alte zoomt beim
      // Ausblenden weiter (ihr start bleibt).
      if (istAktiv && !l.aktiv) l.start = jetzt;
      l.aktiv = istAktiv;
      // aktive und ausblendende Slide; die übrigen sind unsichtbar
      if (istAktiv || l.slide.classList.contains('swiper-slide-prev')) zeichnen(l, jetzt);
    });
    schleife = sichtbar ? requestAnimationFrame(bild) : null;
  }
  // alle einmal zeichnen, damit beim ersten Einblenden kein leerer Canvas steht
  lagen.forEach(function (l) { zeichnen(l, performance.now()); });
  schleife = requestAnimationFrame(bild);

  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (eintraege) {
      sichtbar = eintraege[0].isIntersecting;
      if (sichtbar && !schleife) schleife = requestAnimationFrame(bild);
    }).observe(el);
  }
}
