<?php

namespace ProcessWire;

/**
 * Baustein "Fließtext" — Beispiel für die Testseite (_basis/beispiele.php)
 *
 * Steht vorn auf der Testseite: Er zeigt die Grundtypografie.
 */

$text = "<p>Zwei flinke Boxer jagen die quirlige Eva und ihren Mops durch Sylt. Franz jagt im komplett verwahrlosten Taxi quer durch Bayern. Zwölf Boxkämpfer jagen Viktor quer über den großen Sylter Deich. <strong>Vogel Quax zwickt Johnys Pferd Bim.</strong> Sylvia wagt quick den Jux bei Pforzheim, <a href=\"/\">ein Link im Text</a>.</p>";

return [
    "matrix" => [
        [
            "position" => 1,
            "felder"   => ["body" =>
                "<h1>Überschrift h1</h1>\n<h2>Überschrift h2</h2>\n<h3>Überschrift h3</h3>\n$text\n"
                . "<ul><li>Nicht nummerierte Liste</li><li>Zwei flinke Boxer</li><li>Jagen die quirlige Eva</li></ul>\n"
                . "<ol><li>Nummerierte Liste</li><li>Zwei flinke Boxer</li><li>Jagen die quirlige Eva</li></ol>\n"
                . "<p><a class=\"button\" href=\"/\">Button-Link</a></p>\n$text",
            ],
        ],
        [
            "variante" => "mit Anschluss",
            "position" => 1,
            "felder"   => ["anschluss" => 1, "body" => "<h2>Fließtext · mit Anschluss</h2>\n<p>Gehört zum Abschnitt darüber: halber Abstand nach oben.</p>\n$text"],
        ],
    ],
    // Kein Willkommenstext: Die Startseite füllt module/seite/ball/beispiel.php
    "spalte" => ["body" => "<h3>Fließtext in der Spalte</h3>\n$text\n<ul><li>Zwei flinke Boxer</li><li>Jagen die quirlige Eva</li></ul>"],
];
