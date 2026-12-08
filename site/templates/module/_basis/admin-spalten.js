/**
 * Zweispaltige Inhalte (Feld "two_columns") im Backend
 *
 * admin.css stellt die beiden Spalten auf breiten Bildschirmen
 * nebeneinander. ProcessWire erlaubt beim Umsortieren aber nur senkrechtes
 * Ziehen (axis: 'y') — nebeneinander ließen sie sich so nicht tauschen.
 * Kurz vor dem Ziehen die Sperre aufheben: jQuery UI liest sie erst,
 * wenn sich die Maus bewegt. Dazu "floating": jQuery UI 1.10 erkennt eine
 * Flex-Reihe nicht als waagrecht und vergliche sonst nur senkrecht.
 */
(function () {
   var breit = window.matchMedia('(min-width: 1400px)');

   document.addEventListener('mousedown', function (e) {
      if (!window.jQuery) return;
      var griff = e.target.closest('.InputfieldRepeaterItem > .InputfieldHeader');
      if (!griff) return;
      var liste = griff.closest('.InputfieldRepeater[data-name="two_columns"] > .InputfieldContent > .Inputfields');
      if (!liste) return;
      var $liste = jQuery(liste);
      if (!$liste.hasClass('ui-sortable')) return;
      $liste.sortable('option', 'axis', breit.matches ? false : 'y');
      var sortierer = $liste.data('ui-sortable') || $liste.data('sortable');
      if (sortierer) sortierer.floating = breit.matches;
   }, true);
})();
