<?php

namespace ProcessWire;

/**
 * Baustein "Zweispaltig" — Beispiel für die Testseite (_basis/beispiele.php)
 *
 * Alle Aufteilungen, mit und ohne Hintergrund, und darin jeder Typ der
 * Spalten-Inhalte. Die Typnamen genügen: Den Inhalt bringt die "spalte"
 * des jeweiligen Bausteins mit; fehlt der Baustein, fällt er weg.
 */

return [
    "matrix" => [
        ["variante" => "1 : 1", "felder" => [
            "two_columns_aufteilung" => "1 : 1",
            "textarea_subline" => "Fließtext und Bild",
            "two_columns" => [["contentmatrix" => ["content_body"]], ["contentmatrix" => ["content_image"]]],
        ]],
        ["variante" => "1 : 1 · mit Hintergrund", "felder" => [
            "hintergrund" => 1,
            "two_columns_aufteilung" => "1 : 1",
            "textarea_subline" => "Akkordeon und Zitat",
            "two_columns" => [["contentmatrix" => ["content_accordion"]], ["contentmatrix" => ["content_zitat"]]],
        ]],
        ["variante" => "2 : 1", "felder" => [
            "two_columns_aufteilung" => "2 : 1 — links breit",
            "textarea_subline" => "YouTube und Kachelstapel",
            "two_columns" => [["contentmatrix" => ["content_youtube"]], ["contentmatrix" => ["content_kachelstapel"]]],
        ]],
        ["variante" => "1 : 2", "felder" => [
            "two_columns_aufteilung" => "1 : 2 — rechts breit",
            "textarea_subline" => "Formular, Video und Karte",
            "two_columns" => [["contentmatrix" => ["content_body", "content_formular"]], ["contentmatrix" => ["content_video", "content_googlemap"]]],
        ]],
        ["variante" => "1 : 1 · Formular", "felder" => [
            "two_columns_aufteilung" => "1 : 1",
            "textarea_subline" => "Formular mit allen Feldtypen und Fließtext",
            "two_columns" => [["contentmatrix" => ["content_formular"]], ["contentmatrix" => ["content_body"]]],
        ]],
    ],
];
