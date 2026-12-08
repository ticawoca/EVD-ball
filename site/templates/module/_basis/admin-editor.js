/**
 * TinyMCE im Backend — eingebunden über site/ready.php, nur im Admin
 *
 * Die Einstellungen selbst stehen am Feld (module/_basis/editor.php) und
 * am Modul (site/migrate.php). Hier steht nur, was vom Browser abhängt:
 *
 *   - Obergrenze der Höhe: Die Fläche wächst mit dem Inhalt (Plugin
 *     autoresize), höchstens bis 85 % der Fensterhöhe — darüber scrollt
 *     sie. Mit festen Pixeln ginge das nicht.
 *   - Wörterbuch der Rechtschreibprüfung: lang an der Editorfläche, aus
 *     $config->standardsprache (site/init.php, über site/ready.php).
 *     Ohne lang prüft der Browser gegen die Sprache des Backends.
 *
 * Läuft vor InputfieldTinyMCE.js (das lädt das Feld erst beim Rendern);
 * deshalb erst nach dem Laden der Seite. Editoren in Repeatern kommen per
 * AJAX später dazu — die Rückrufe gelten für alle.
 */
(function () {
  function einrichten() {
    var mce = window.InputfieldTinyMCE;
    if (!mce || mce.typEingerichtet) return;
    mce.typEingerichtet = true;

    mce.onConfig(function (settings) {
      settings.max_height = Math.round(window.innerHeight * 0.85);
    });

    mce.onReady(function (editor) {
      var typ = (window.ProcessWire && ProcessWire.config.typEditor) || {};
      var sprache = typ.sprache || 'de';
      var body = editor.getBody();
      if (body) body.setAttribute('lang', sprache);
      var doc = editor.getDoc();
      if (doc && doc.documentElement) doc.documentElement.setAttribute('lang', sprache);
    });
  }

  // jQuery-ready vor dem von InputfieldTinyMCE.js: Diese Datei steht
  // früher in der Liste, ihr Rückruf läuft also zuerst — und dann gibt
  // es InputfieldTinyMCE schon.
  if (window.jQuery) jQuery(einrichten);
  else document.addEventListener('DOMContentLoaded', einrichten);
})();
