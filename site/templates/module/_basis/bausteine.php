<?php

/**
 * Wo die Bausteine liegen — an einer Stelle statt in jeder Datei
 *
 *   module/inhalt/<name>/   Matrix-Typen, erkennbar an der render.php.
 *                           Der Ordnername ist der Typname ohne Präfix.
 *   module/seite/<name>/    feste Plätze und Seitenteile (Navigation,
 *                           Headerbild, CTA ...)
 *   module/_basis/          Helfer, die die Bausteine selbst einbinden
 *
 * Eingebunden von site/init.php, also vor allem anderen: Templates,
 * Bausteine und site/migrate.php können die Funktionen benutzen.
 *
 * Bewusst ohne Namespace. Aus Dateien mit "namespace ProcessWire" findet
 * PHP eine globale Funktion trotzdem; umgekehrt nicht.
 */

if (!function_exists('bausteinOrdner')) {

/**
 * Alle Bausteine: Name => Ordner mit abschließendem Schrägstrich.
 *
 * Alphabetisch über beide Gruppen. Ordner mit Unterstrich
 * am Anfang zählen nicht als Baustein.
 */
function bausteinOrdner(): array
{
    $basis  = __DIR__ . '/../';
    $ordner = [];
    foreach (['inhalt', 'seite'] as $gruppe) {
        $liste = glob($basis . $gruppe . '/*', GLOB_ONLYDIR) ?: [];
        sort($liste);
        foreach ($liste as $pfad) {
            $name = basename($pfad);
            if ($name[0] === '_') continue;
            $ordner[$name] = realpath($pfad) . '/';
        }
    }
    // Über beide Gruppen nach Namen — wie vorher glob('module/*'). An
    // einem Platz wie "nach-header" steht der Breadcrumb so weiter vor
    // den News.
    ksort($ordner);
    return $ordner;
}

/**
 * Ordner eines Bausteins oder null, wenn es ihn im Projekt nicht gibt.
 */
function bausteinPfad(string $name): ?string
{
    return bausteinOrdner()[$name] ?? null;
}

/**
 * Die Dateien aller Bausteine, die einen Platz belegen — etwa
 * "nach-header" oder "im-footer". Ordner weg, Platz leer.
 *
 * Reihenfolge alphabetisch; die Namen in $zuerst kommen davor, wenn es
 * sie gibt.
 */
function bausteinPlatz(string $platz, array $zuerst = []): array
{
    $ordner  = bausteinOrdner();
    $ordner  = array_merge(array_intersect_key($ordner, array_flip($zuerst)), $ordner);
    $dateien = [];
    foreach ($ordner as $pfad) {
        if (is_file($pfad . $platz . '.php')) $dateien[] = $pfad . $platz . '.php';
    }
    return $dateien;
}

/**
 * Die Werte aus module/<gruppe>/<name>/konfiguration.php, leer, wenn es
 * Baustein oder Datei nicht gibt.
 */
function bausteinKonfiguration(string $name): array
{
    $pfad = bausteinPfad($name);
    if (!$pfad || !is_file($pfad . 'konfiguration.php')) return [];
    // require als eigene Anweisung: in einem Ausdruck zerlegt der
    // FileCompiler von ProcessWire es falsch
    $werte = require $pfad . 'konfiguration.php';
    return is_array($werte) ? $werte : [];
}

/**
 * PHP-Wert -> Sass-Wert
 */
function bausteinScssWert($wert): string
{
    if (is_bool($wert)) return $wert ? 'true' : 'false';
    if ($wert === null) return 'null';
    if (is_int($wert) || is_float($wert)) return (string) $wert;
    if (is_array($wert)) {
        if (!$wert) return '()';
        $teile = [];
        if (array_keys($wert) === range(0, count($wert) - 1)) {
            foreach ($wert as $w) $teile[] = bausteinScssWert($w);
        } else {
            foreach ($wert as $k => $w) $teile[] = bausteinScssWert((string) $k) . ': ' . bausteinScssWert($w);
        }
        // Abschließendes Komma: Auch ein Eintrag allein bleibt eine Liste
        return '(' . implode(', ', $teile) . ',)';
    }
    return '"' . addcslashes((string) $wert, '"\\') . '"';
}

/**
 * Schreibt die beiden SCSS-Dateien, die sich aus den Modulordnern ergeben
 *
 *   scss/erzeugt/_bausteine.scss      eine @use-Zeile je Baustein mit
 *                                     _<name>.scss
 *   scss/erzeugt/_konfiguration.scss  die Werte jeder konfiguration.php
 *                                     als Sass-Map: $navigation ...
 *
 * Sass kann keine Ordner per Platzhalter einbinden und keine PHP-Datei
 * lesen. Ohne diese Dateien hieß ein Baustein entfernen: Ordner löschen
 * UND die Zeile in master.scss streichen; eine Variante umstellen hieß:
 * Wert ändern UND eine @use-Zeile ein- oder auskommentieren.
 *
 * Geschrieben wird nur, wenn sich der Inhalt ändert — sonst kompilierte
 * CodeKit bei jedem Seitenaufruf neu.
 */
function bausteineScssSchreiben(): void
{
    $ordner = bausteinOrdner();
    // Eigener Ordner: Was hier liegt, schreibt nur diese Funktion.
    $scss   = __DIR__ . '/../../scss/erzeugt/';
    if (!is_dir($scss)) mkdir($scss, 0755, true);
    $kopf   = "// ERZEUGT von module/_basis/bausteine.php beim Seitenaufruf mit\n"
            . "// \$config->bausteineScss = true (lokale config.php). Nicht von Hand ändern.\n\n";

    /**
     * Reihenfolge: alphabetisch. Die Bausteine
     * sind so geschrieben, dass sie nicht voneinander abhängen. Muss doch
     * einmal einer vor allen anderen stehen, gehört sein Name hierher.
     */
    // buttons: Grundstil für .button, auf den andere Bausteine aufbauen
    $frueh = ['buttons'];

    $namen = array_keys($ordner);
    $namen = array_merge(array_intersect($frueh, $namen), array_diff($namen, $frueh));

    $bausteine = $kopf;
    foreach ($namen as $name) {
        if (!is_file($ordner[$name] . '_' . $name . '.scss')) continue;
        $relativ = substr($ordner[$name], strlen(realpath(__DIR__ . '/..') . '/'));
        $bausteine .= '@use "../../module/' . $relativ . $name . '";' . "\n";
    }

    $konfiguration = $kopf . '// Alle Bausteine, die es im Projekt gibt' . "\n"
                   . '$bausteine: ' . bausteinScssWert($namen) . ";\n";
    foreach ($namen as $name) {
        if (!is_file($ordner[$name] . 'konfiguration.php')) continue;
        $konfiguration .= "\n// " . substr($ordner[$name], strlen(realpath(__DIR__ . '/..') . '/')) . "konfiguration.php\n"
                        . '$' . $name . ': ' . bausteinScssWert(bausteinKonfiguration($name)) . ";\n";
    }

    foreach (['_bausteine.scss' => $bausteine, '_konfiguration.scss' => $konfiguration] as $datei => $inhalt) {
        $ziel = $scss . $datei;
        if (is_file($ziel) && file_get_contents($ziel) === $inhalt) continue;
        file_put_contents($ziel, $inhalt);
    }
}

/* ---------------------------------------------------------------------
 * Zustimmung (Cookie-Banner)
 *
 * Bausteine, die Fremdinhalte laden (YouTube, Karte, Matomo), können das
 * mit 'zustimmung' => true in ihrer konfiguration.php von einer
 * Einwilligung abhängig machen. Wie das Markup dafür aussieht, weiß nur
 * der Zustimmungs-Manager: ein Baustein module/seite/zustimmung-<name>
 * (heute zustimmung-prive). Er liefert drei Dateien:
 *
 *   platzhalter.php  HTML statt des iframes; bekommt $zustimmung_baustein
 *                    und $zustimmung_id, gibt das HTML per return zurück
 *   skript.php       Attribute für ein <script>, das erst nach Zustimmung
 *                    laufen soll; bekommt $zustimmung_baustein
 *   body-ende.php    lädt das Werkzeug selbst
 *
 * Ohne Manager greift die Option nicht: Die Inhalte werden direkt
 * eingebettet, eine Zeile im Protokoll "bausteine" sagt warum. Ein Video,
 * das für immer Platzhalter bliebe, wäre schlimmer.
 * ------------------------------------------------------------------ */

/**
 * Ordner des Zustimmungs-Managers oder null
 */
function zustimmungsManager(): ?string
{
    foreach (bausteinOrdner() as $name => $pfad) {
        if (strpos($name, 'zustimmung-') === 0) return $pfad;
    }
    return null;
}

/**
 * Soll dieser Baustein erst nach Zustimmung laden — und geht das?
 */
function zustimmungAktiv(string $baustein): bool
{
    if (empty(bausteinKonfiguration($baustein)['zustimmung'])) return false;
    if (zustimmungsManager()) return true;

    static $gemeldet = [];
    if (empty($gemeldet[$baustein])) {
        $gemeldet[$baustein] = true;
        \ProcessWire\wire()->log->save('bausteine', "$baustein: 'zustimmung' ist an, aber es gibt keinen Baustein zustimmung-* — direkt eingebettet");
    }
    return false;
}

/**
 * HTML des Platzhalters statt des iframes, '' wenn direkt eingebettet wird
 */
function zustimmungPlatzhalter(string $baustein, string $id): string
{
    if (!zustimmungAktiv($baustein)) return '';
    $zustimmung_baustein = $baustein;
    $zustimmung_id       = $id;
    // include als eigene Zuweisung: in einem Ausdruck zerlegt der
    // FileCompiler von ProcessWire es falsch
    $html = include zustimmungsManager() . 'platzhalter.php';
    return is_string($html) ? $html : '';
}

/**
 * Attribute für ein <script>, das erst nach Zustimmung laufen soll,
 * '' wenn es sofort laufen darf
 */
function zustimmungSkript(string $baustein): string
{
    if (!zustimmungAktiv($baustein)) return '';
    $zustimmung_baustein = $baustein;
    $attribute = include zustimmungsManager() . 'skript.php';
    return is_string($attribute) ? $attribute : '';
}

} // Ende der Wache gegen doppeltes Deklarieren
