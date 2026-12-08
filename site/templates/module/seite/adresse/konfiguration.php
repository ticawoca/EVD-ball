<?php

namespace ProcessWire;

/**
 * Welche Adress-Daten dieses Projekt braucht
 *
 * Die einzige Datei dieses Moduls, die von Projekt zu Projekt anders
 * aussieht. Was zur Auswahl steht, zeigt katalog.php.
 *
 * Was hier nicht steht, existiert im Backend nicht — bei socialmedia ist
 * das der Punkt: Der Katalog kennt sieben Netzwerke, die wenigsten Kunden
 * brauchen mehr als zwei. Sieben leere Felder im Backend sind sieben
 * Gelegenheiten, sich zu fragen, ob man da etwas eintragen müsste.
 *
 * Die Reihenfolge hier ist auch die Reihenfolge im Backend und im Footer.
 *
 * ACHTUNG: Am Projektanfang festlegen. Ein später entferntes Unterfeld
 * verschwindet zwar aus dem Backend, seine Inhalte bleiben aber in der
 * Datenbank stehen, bis man sie ausdrücklich löscht.
 */

return [

    'adresse' => ['company', 'street', 'city'],

    'kontakt' => ['phone', 'email'],

    // Nur eintragen, was der Kunde wirklich hat
    'socialmedia' => [],

    // false = kein Öffnungszeiten-Feld und keine Ausgabe im Footer
    'oeffnungszeiten' => false,

];
