<?php

/**
 * Baustein "Akkordeon" — Ausgabe
 *
 * Ersetzt modul_akkordeon.php und modul_akkordeon2.php. Die beiden waren
 * bis auf den äußeren Rahmen zeichengleich; das eigentliche Element steht
 * jetzt einmal in element.php.
 *
 * Erwartet:
 *   $path           das Matrix-Element
 *   $modul_kontext  'seite'  = ganze Breite, zweispaltig
 *                   'spalte' = innerhalb einer Spalte, einspaltig
 *                   gesetzt von matrix.php bzw. contentmatrix.php
 */

/**
 * Laufende Nummer aller Akkordeons der Seite, für eindeutige IDs. Global,
 * weil diese Datei je Matrix-Element neu eingebunden wird; beim ersten
 * Akkordeon gibt es den Zähler noch nicht.
 */
global $acc_counter;
$acc_counter = ($acc_counter ?? 0) + 1;

$zweispaltig = (($modul_kontext ?? 'seite') === 'seite');


/* ---------------------------------------------------------------------
 * Überschriften — nur wo der Matrix-Typ die Felder hat
 * ------------------------------------------------------------------ */

if ($zweispaltig) {
    include __DIR__ . '/../../_basis/ueberschriften.php';
}


/* ---------------------------------------------------------------------
 * Ausgabe
 * ------------------------------------------------------------------ */

$anzahl = $path->accordion->count();

// Bei zwei Spalten die erste um eins länger, wenn die Zahl ungerade ist
$erste_spalte = $zweispaltig ? (int) ceil($anzahl / 2) : $anzahl;

// accordion-gruppe ist der Anker fuer das Skript: Es schliesst beim
// Oeffnen nur die Eintraege DIESER Gruppe. Vorher schloss es alle der
// Seite — zwei Akkordeons nebeneinander machten sich gegenseitig zu.
// margin: Abstand zur Überschrift des Bausteins (basis/_textfluss.scss) —
// nur ganzseitig, in einer Spalte steht keine darüber
$rahmen_klasse = ($zweispaltig ? 'two-columns margin' : 'accordion-outer') . ' accordion-gruppe';
$count = 0;
?>

<div class="<?=$rahmen_klasse?>">
    <?php foreach ($path->accordion as $index => $acc) {
        $button_id = "acc-btn-" . $acc_counter . "-" . $index;
        $panel_id = "acc-panel-" . $acc_counter . "-" . $index;

        if ($zweispaltig && ($count == 0 || $count == $erste_spalte)) { ?>
            <div class="column">
        <?php }
        $count++;

        include __DIR__ . '/element.php';

        if ($zweispaltig && ($count == $erste_spalte || $count == $anzahl)) { ?>
            </div>
        <?php }
    } ?>
</div>
