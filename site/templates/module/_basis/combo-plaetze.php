<?php

namespace ProcessWire;

/**
 * Gibt neuen Combo-Unterfeldern einen frischen Platz, bevor
 * RockMigrations sie anlegt.
 *
 * Combo speichert jedes Unterfeld unter einem nummerierten Platz (i1, i2,
 * …). Ein gelöschtes Unterfeld behält seinen Platz, nur mit dem Typ
 * "DELETE". So kann es mit seinen Inhalten zurückkommen, wenn es wieder
 * in die Konfiguration aufgenommen wird.
 *
 * RockMigrations (setComboFields) legt ein neues Unterfeld aber auf den
 * ersten Platz, der frei ODER gelöscht ist, und zählt von dort weiter,
 * ohne belegte Plätze zu überspringen. Beim Wechsel der CTA-Variante hieß
 * das, nachgemessen:
 *   - "bilder" landete auf dem gelöschten Platz von text_links, das ihn
 *     im selben Lauf zurückholte, und fehlte danach ganz
 *   - im nächsten Lauf nahm "bilder" den Platz von "ausblenden" ein; das
 *     gelöschte Unterfeld war damit samt Inhalt endgültig weg
 *
 * Deshalb hier vorab: Jedes Unterfeld, das es unter seinem Namen noch auf
 * keinem Platz gibt, bekommt den nächsten Platz HINTER allen vorhandenen.
 * RockMigrations findet es dann unter seinem Namen und vergibt nichts
 * mehr selbst. Gelöschte Plätze werden nie für einen anderen Namen
 * wiederverwendet.
 *
 * Nur im Speicher gesetzt, nicht gespeichert: createField() arbeitet mit
 * demselben Feld-Objekt und speichert es mit allen Einstellungen.
 *
 * Benutzung in einer migrate.php, direkt VOR createField():
 *
 *   $comboPlaetze = require __DIR__ . '/../../_basis/combo-plaetze.php';
 *   $comboPlaetze('cta', array_keys($unterfelder));
 */

return function (string $feldname, array $namen): void {

    $f = wire()->fields->get($feldname);
    // Neues Feld: noch keine Plätze, RockMigrations zählt ab 1
    if (!$f) return;

    $vergeben = [];
    $hoechster = 0;
    foreach ($f->getArray() as $k => $v) {
        if (!preg_match('/^i(\d+)_name$/', $k, $m)) continue;
        $vergeben[$v] = (int) $m[1];
        $hoechster = max($hoechster, (int) $m[1]);
    }

    foreach ($namen as $name) {
        if (isset($vergeben[$name])) continue;
        $vergeben[$name] = ++$hoechster;
        $f->set("i{$hoechster}_name", $name);
    }
};
