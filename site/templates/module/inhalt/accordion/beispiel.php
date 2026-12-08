<?php

namespace ProcessWire;

/**
 * Baustein "Akkordeon" — Beispiel für die Testseite (_basis/beispiele.php)
 */

$eintraege = [
    ["accordion_label" => "Wie lange dauert eine Wartung?", "accordion_body" => "<p>Zwei flinke Boxer jagen die quirlige Eva und ihren Mops durch Sylt. Franz jagt im komplett verwahrlosten Taxi quer durch Bayern.</p>"],
    ["accordion_label" => "Kommen Sie auch am Wochenende?", "accordion_body" => "<p>Zwölf Boxkämpfer jagen Viktor quer über den großen Sylter Deich.</p><ul><li>Samstag nach Vereinbarung</li><li>Sonntag nur im Notfall</li></ul>"],
    ["accordion_label" => "Was kostet die Anfahrt?", "accordion_body" => "<p>Vogel Quax zwickt Johnys Pferd Bim. Sylvia wagt quick den Jux bei Pforzheim.</p>"],
];

return [
    "matrix" => [["felder" => ["textarea_subline" => "Subline zum Akkordeon", "accordion" => $eintraege]]],
    "spalte" => ["accordion" => $eintraege],
];
