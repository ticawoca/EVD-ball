<?php

/**
 * Hintergrundfläche eines Abschnitts
 *
 * Eingebunden von den render.php der Bausteine, die das geteilte Feld
 * "hintergrund" anbieten — heute two_columns und leistungen.
 *
 * Die Klasse geht an das <section>, das matrix.php um den Baustein legt,
 * nicht an das Markup des Bausteins. Nur so reicht die Fläche über die
 * volle Bildschirmbreite, während der Inhalt auf Textbreite bleibt. Das
 * funktioniert, weil matrix.php den Baustein zuerst laufen lässt und das
 * <section> erst danach schreibt.
 *
 * WELCHE Klasse gesetzt wird, entscheidet jeder Baustein für sich, in
 * seiner konfiguration.php unter 'hintergrund-klasse'. So kann derselbe
 * Haken bei den Leistungen eine andere Fläche ergeben als bei den
 * zweispaltigen Inhalten — oder eine eigene Klasse mit Hintergrundbild.
 *
 * Erwartet:
 *   $path                (das Matrix-Element)
 *   $hintergrund_klasse  (aus der konfiguration.php des Bausteins)
 */

$hintergrund_klasse = trim((string) ($hintergrund_klasse ?? ''));

if ($path->hintergrund && $hintergrund_klasse !== '') {
    // "attach": Eine Fläche rückt an ihre Nachbarn heran. Folgen zwei
    // Abschnitte mit dieser Klasse aufeinander, bleiben nur 10 px
    // dazwischen statt des vollen Abstands; am Anfang und am Ende des
    // Inhalts ebenso zum Header bzw. Footer (siehe .attach in
    // scss/basis/_abstaende.scss).
    $modul_section_klassen = trim($hintergrund_klasse . ' attach');
}

// Nicht über den nächsten Baustein weiterwirken lassen: matrix.php setzt
// zwar $modul_section_klassen je Durchlauf zurück, diese Variable hier
// aber nicht.
unset($hintergrund_klasse);
