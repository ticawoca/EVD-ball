<?php

namespace ProcessWire;

/**
 * Entfernt Unterfelder eines Combo-Feldes, die nicht mehr gebraucht
 * werden, und bringt die verbliebenen in die übergebene Reihenfolge.
 *
 * Nötig, weil RockMigrations rein additiv arbeitet: Ein aus der
 * Konfiguration gestrichenes Unterfeld bliebe sonst im Backend stehen —
 * und würde durch die Neusortierung sogar nach vorn rutschen. Ohne
 * diesen Schritt hielte "nur was gebraucht wird" nicht, was es
 * verspricht.
 *
 * Combo löscht ein Unterfeld nicht sofort, sondern merkt es sich mit dem
 * Typ "DELETE" vor. Deshalb wird hier auch nichts weggeschrieben,
 * sondern markiert.
 *
 * ACHTUNG: Das entspricht dem Löschen eines Unterfelds im Backend.
 * Bereits eingetragene Inhalte sind danach nicht mehr erreichbar. Combo
 * entfernt die Spalte des Unterfelds, behält den Inhalt aber in seiner
 * Sicherungsspalte "data". Kommt das Unterfeld zurück in die
 * Konfiguration, legt Combo die Spalte leer neu an — der erste Schritt
 * unten füllt sie aus "data" wieder auf. Damit das Unterfeld dabei
 * seinen alten Platz bekommt und keinen fremden, gehört
 * _basis/combo-plaetze.php vor createField().
 *
 * Grenze, nachgemessen: Wird die Seite gespeichert, solange das
 * Unterfeld entfernt ist, schreibt Combo "data" neu — ohne das entfernte
 * Unterfeld. Dann ist der Inhalt endgültig weg.
 *
 * Läuft nur, wenn darfAufraeumen() zustimmt: lokal ja, auf dem Server
 * nicht (siehe site/config-example.php).
 *
 * Benutzung in einer migrate.php:
 *
 *   $comboAufraeumen = require __DIR__ . '/../../_basis/combo-aufraeumen.php';
 *   $comboAufraeumen('address', ['company', 'street', 'city']);
 *
 * Geteilt zwischen dem Adress-Modul und dem CTA — beide stellen
 * dieselbe Frage an dasselbe Feldtyp-Verhalten.
 */

return function (string $feldname, array $behalten): void {

    $f = wire()->fields->get($feldname);
    if (!$f) return;

    /* Zurückgeholte Unterfelder wieder befüllen
     *
     * Gelesen wird aus den Einzelspalten (i1, i2, …), "data" ist nur die
     * Sicherung. Ist eine Spalte eines aktiven Unterfelds leer, "data"
     * hat für sie aber einen Inhalt, dann war sie gelöscht und ist neu
     * angelegt: Inhalt zurückschreiben. Beim normalen Speichern schreibt
     * Combo beide gleich, ein absichtlich geleertes Feld ist also auch in
     * "data" leer und bleibt es.
     *
     * Vor der Prüfung von darfAufraeumen(): Zurückholen nimmt nichts weg.
     */
    $aktiv = [];
    foreach ($f->getArray() as $k => $v) {
        if (preg_match('/^i(\d+)_type$/', $k, $m) && strtoupper((string) $v) !== 'DELETE') $aktiv[$m[1]] = true;
    }
    $db      = wire()->database;
    $tabelle = $f->getTable();
    $spalten = $db->query("SHOW COLUMNS FROM `$tabelle`")->fetchAll(\PDO::FETCH_COLUMN);
    foreach ($db->query("SELECT * FROM `$tabelle`")->fetchAll(\PDO::FETCH_ASSOC) as $zeile) {
        $sicherung = json_decode((string) $zeile['data'], true);
        if (!is_array($sicherung)) continue;
        $setzen = [];
        foreach ($sicherung as $spalte => $wert) {
            // auch Sprachspalten wie i3__1012
            if (!preg_match('/^i(\d+)/', $spalte, $m) || empty($aktiv[$m[1]])) continue;
            if (!in_array($spalte, $spalten, true)) continue;
            if ($zeile[$spalte] !== null && $zeile[$spalte] !== '') continue;
            if ($wert === null || $wert === '' || $wert === []) continue;
            $setzen[$spalte] = is_array($wert) ? json_encode($wert) : $wert;
        }
        if (!$setzen) continue;
        $sql = "UPDATE `$tabelle` SET " . implode(', ', array_map(fn($s) => "`$s` = ?", array_keys($setzen))) . " WHERE pages_id = ?";
        $db->prepare($sql)->execute([...array_values($setzen), $zeile['pages_id']]);
        wire()->log->save('combo-aufraeumen', "$feldname: Seite {$zeile['pages_id']}, zurückgeholt: " . implode(', ', array_keys($setzen)));
    }

    if (!darfAufraeumen()) return;

    $reihenfolge = [];
    $geaendert   = false;

    foreach ($f->getArray() as $k => $v) {
        if (!preg_match('/^i(\d+)_name$/', $k, $m)) continue;
        $slot = $m[1];
        if ($f->get("i{$slot}_type") === 'DELETE') continue;

        if (in_array($v, $behalten, true)) {
            $reihenfolge[array_search($v, $behalten, true)] = $slot;
        } else {
            $f->set("i{$slot}_type", 'DELETE');
            $geaendert = true;
        }
    }

    ksort($reihenfolge);
    $neu = implode(',', $reihenfolge);
    if ($neu !== (string) $f->get('order')) {
        $f->set('order', $neu);
        $geaendert = true;
    }

    if ($geaendert) $f->save();
};
