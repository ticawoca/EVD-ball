<?php namespace ProcessWire;

/**
 * Sprunglink "Zum Inhalt springen"
 *
 * Muss das erste Element im body sein: Er ist nur mit der Tastatur zu
 * erreichen und soll dann als Erstes kommen, noch vor Logo und Navigation.
 * Wer mit der Tastatur navigiert, tabbt sich sonst auf jeder Seite durch
 * Logo, komplette Hauptnavigation und Sprachumschalter, bevor der Inhalt
 * anfaengt - jedes Mal aufs Neue. WCAG 2.4.1 "Bypass Blocks".
 *
 * Sichtbar wird er ausschliesslich bei Fokus, siehe .sprunglink im SCSS.
 * Das Ziel ist <main id="inhalt"> in template.php; das tabindex="-1" dort
 * sorgt dafuer, dass der Fokus wirklich mitspringt und der naechste
 * Tabulator im Inhalt landet statt wieder in der Navigation.
 *
 * WARUM EINE EIGENE DATEI FUER EINE ZEILE
 *
 * Der Text soll uebersetzbar sein, und dafuer muss zweierlei zugleich
 * stimmen: Im Quelltext muss schlicht __( stehen, sonst findet ProcessWires
 * Uebersetzungs-Parser den String nicht ("That file has no translatable
 * phrases"). Und zur Laufzeit muss __() aufloesbar sein.
 *
 * In header.php geht beides nicht zusammen: Dort schreibt der FileCompiler
 * __() nicht auf \ProcessWire\__() um. Eine Namensraum-Angabe oben in
 * header.php waere der Ausweg, laesst den Compiler die Datei dann aber
 * ueberspringen - und damit bleiben auch ihre include-Aufrufe unangetastet,
 * worauf navigation.php mit genau demselben Fehler stehenbleibt (in LOG
 * getestet).
 *
 * Diese Datei hat den Namensraum und bindet selbst nichts ein. Damit loest
 * __() sich direkt auf, und der Parser findet den String.
 */

?>
<a class="sprunglink" href="#inhalt"><?php echo __('Zum Inhalt springen'); // uebersetzbarer String ?></a>
