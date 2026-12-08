<?php

namespace ProcessWire;

/**
 * Wo das Akkordeon zur Auswahl steht
 *
 * Der Baustein kann in beiden Matrix-Feldern vorkommen. Über die ganze
 * Seitenbreite ("matrix") gibt er zweispaltig aus, innerhalb einer Spalte
 * ("contentmatrix") einspaltig — den Unterschied macht render.php über
 * $modul_kontext.
 *
 * Ein Projekt, das Akkordeons nur in Spalten braucht, streicht 'matrix'
 * und bekommt den Typ dort gar nicht erst angeboten.
 *
 * ACHTUNG: Einen Eintrag später zu streichen entfernt den Matrix-Typ
 * nicht von selbst — Migrationen legen an, sie räumen nicht auf. Der
 * Typ bliebe also im Backend stehen. Das ist Absicht: Ihn zu entfernen
 * würde die damit angelegten Inhalte mitnehmen.
 */

return [

    'felder' => ['matrix', 'contentmatrix'],

    /**
     * Eigener Pfeil, eine SVG-Datei aus img/ (nach rechts zeigend).
     * null: $pfeil aus scss/einstellungen/_design.scss.
     */
    'pfeil' => null,

];
