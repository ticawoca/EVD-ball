/**
 * Speichern mit Strg+S (Mac: Cmd+S) im Backend
 *
 * Ersatz für die Hotkeys von AdminOnSteroids. Klickt den Speichern-Knopf
 * des Formulars — Seiten, Felder, Templates, Module, Benutzer. Bei einer
 * unveröffentlichten Seite heißt das: speichern, nicht veröffentlichen.
 * Ohne passenden Knopf bleibt die Tastenkombination beim Browser.
 *
 * Auch im Editor (TinyMCE): Der liegt in einem eigenen iframe, dessen
 * Tasten das Dokument nie erreichen — deshalb dort extra angemeldet.
 */
(function () {
   // Reihenfolge = Vorrang
   var knoepfe = [
      'button[type=submit][name="submit_save"]',
      'button[type=submit][name^="submit_save"]',
      'button[type=submit][name="submit"]',
      'input[type=submit][name^="submit_save"]',
      'input[type=submit][name="submit"]',
   ];

   function speichernKnopf() {
      for (var i = 0; i < knoepfe.length; i++) {
         var k = document.querySelector('#pw-content-body ' + knoepfe[i] + ', #content ' + knoepfe[i]);
         if (k && !k.disabled) return k;
      }
      return null;
   }

   function taste(e) {
      if (!(e.ctrlKey || e.metaKey) || e.altKey || e.shiftKey) return;
      if ((e.key || '').toLowerCase() !== 's') return;
      var k = speichernKnopf();
      if (!k) return;
      e.preventDefault();
      // TinyMCE schreibt seinen Inhalt beim Absenden selbst zurück
      k.click();
   }

   document.addEventListener('keydown', taste);

   function anEditor(editor) {
      editor.on('keydown', taste);
   }

   document.addEventListener('DOMContentLoaded', function () {
      if (!window.tinymce) return;
      tinymce.get().forEach(anEditor);
      // Editoren in nachgeladenen Repeater-/Matrix-Elementen
      tinymce.on('AddEditor', function (e) { anEditor(e.editor); });
   });
})();
