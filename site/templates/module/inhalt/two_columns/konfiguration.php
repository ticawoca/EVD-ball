<?php

namespace ProcessWire;

/**
 * Wie die zweispaltigen Inhalte aussehen
 */

return [

    /**
     * Welche Fläche der Haken "Mit Hintergrundfläche" ergibt.
     *
     * Die Klasse kommt an das <section>, das den Baustein umgibt — über
     * die volle Bildschirmbreite, während der Inhalt auf Textbreite
     * bleibt.
     *
     * Angeboten werden die Flächen aus $flaechen in
     * scss/einstellungen/_design.scss: 'bg-1', 'bg-2' und was das Projekt sonst
     * anlegt. Genauso gut geht eine selbst geschriebene Klasse, etwa
     * eine mit Hintergrundbild — sie muss nur im SCSS existieren.
     *
     * Jeder Baustein entscheidet das für sich: Die Leistungen dürfen
     * eine andere Fläche bekommen als die Spalten.
     *
     * Leer lassen heißt: Der Haken bleibt wirkungslos. Wer die Option
     * gar nicht will, nimmt besser 'hintergrund' aus der Feldliste in
     * migrate.php — dann taucht sie im Backend erst nicht auf.
     */
    'hintergrund-klasse' => 'bg-1',

    /**
     * Welche Aufteilungen der Spalten angeboten werden.
     *
     *   '1-1'  gleich breit
     *   '2-1'  links breit (⅔ : ⅓)
     *   '1-2'  rechts breit (⅓ : ⅔)
     *
     * Was hier steht, erscheint im Backend als Auswahl — in dieser
     * Reihenfolge, die erste ist voreingestellt. Steht nur eine Aufteilung
     * da, gibt es gar keine Auswahl, und es gilt immer diese eine.
     *
     * Die schmale Spalte bekommt die Klasse "schmal", für eigenes Styling
     * im Projekt (z. B. Listen mit Trennlinien).
     *
     * ACHTUNG: Wird eine Aufteilung später gestrichen, fallen Zweispalter,
     * die sie benutzt haben, auf die erste angebotene zurück. Die übrigen
     * behalten ihre Wahl — die Kennungen bleiben fest.
     */
    'aufteilungen' => ['1-1', '2-1', '1-2'],

];
