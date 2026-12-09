<?php

namespace ProcessWire;

/**
 * Startinhalte und Beispiele
 *
 * Eingebunden ganz am Ende von site/migrate.php: Erst dann gibt es alle
 * Felder, Matrix-Typen und Templates, die hier befüllt werden.
 *
 * 1. Feste Seiten — überall: Die 404-Seite bekommt ihren Text, solange
 *    sie leer ist. Impressum und Datenschutz entstehen, wenn es sie nicht
 *    gibt, und bekommen ihren Starttext, solange sie leer sind.
 *
 * 2. Die Seite "Tests" (/tests/, unveröffentlicht) zeigt jeden Matrix-Typ
 *    mit seinen Varianten (mit/ohne Hintergrund, Aufteilungen …), um alle
 *    Stylings an einer Stelle zu prüfen. Nur lokal ($config->rmAufraeumen).
 *
 * 3. Beispiel-Einträge für die Listen (News, Termine, Stellen, Team,
 *    Logos) und Seiten für die Navigation — nur lokal, je einmal.
 *
 * 4. Leere Felder ergänzen: Willkommenstext der Startseite, CTA-Text der
 *    Rückfall-Daten, Headerbild der Testseite — nur lokal, je einmal.
 *
 * Die Inhalte bringt jeder Baustein selbst mit, in seiner beispiel.php.
 * Ordner gelöscht: kein Beispiel. Aufbau:
 *
 *   return [
 *       // Elemente auf der Testseite, je Variante eines
 *       'matrix' => [
 *           ['variante' => 'mit Hintergrund', 'felder' => [...]],
 *       ],
 *       // der Typ content_<ordner> in den zweispaltigen Inhalten
 *       'spalte' => [...felder...],
 *       // Seiten, angelegt nur einmal (gemerkt: Template und Name)
 *       'seiten' => [
 *           ['template' => 'news-overview', 'parent' => '/', 'name' => 'news',
 *            'title' => 'News', 'kinder' => [['template' => 'news-item', ...]]],
 *       ],
 *       // leere Felder vorhandener Seiten füllen, je Feld nur einmal
 *       'ergaenzen' => [
 *           'id=1' => ['matrix' => [['typ' => 'matrix_body', 'felder' => [...]]]],
 *       ],
 *   ];
 *
 * Werte in 'felder' je nach Feldtyp:
 *   Bild/Datei   Dateiname oder Liste, auch ['datei.jpg' => 'Beschreibung'].
 *                Gesucht erst in <baustein>/beispiel/, dann in
 *                _basis/beispiel-bilder/.
 *   Seite        Pfad, Selektor oder "@ziel" (siehe beispielZiel())
 *   Auswahl      Titel der Option
 *   Datum        alles, was strtotime() versteht ('+3 weeks 18:00')
 *   Combo        Array der Unterfelder
 *   Repeater     Liste von Zeilen (je ein felder-Array)
 *   Matrix       Liste von ['typ' => 'matrix_body', 'felder' => [...]];
 *                in contentmatrix genügt der Typname ('content_body'),
 *                dann gilt die 'spalte' jenes Bausteins
 * Felder, die es im Projekt nicht gibt, fallen weg.
 *
 * Die Überschrift eines Elements auf der Testseite ist Typ · Variante,
 * damit man weiß, was man sieht.
 *
 * @var RockMigrations $rm
 */

if (!function_exists('ProcessWire\beispielFuellen')) {

/**
 * Pfad einer Beispieldatei: erst im Baustein, dann im gemeinsamen Vorrat
 */
function beispielDatei(string $name, string $ordner): string
{
    foreach ([$ordner . 'beispiel/', __DIR__ . '/beispiel-bilder/'] as $pfad) {
        if (is_file($pfad . $name)) return $pfad . $name;
    }
    return '';
}

/**
 * Linkziel für Beispiele ('@ziel'): die erste veröffentlichte Unterseite
 * der Startseite mit eigener Ausgabe, ohne die 404-Seite
 *
 * Die Startseite selbst lassen die Seiten-Felder nicht zu (nur ihre
 * Kinder), die Testseite auch nicht (unveröffentlicht).
 */
function beispielZiel(): Page
{
    foreach (wire()->pages->get(1)->children('include=hidden') as $seite) {
        if ($seite->id === wire()->config->http404PageID) continue;
        if ($seite->template->filenameExists()) return $seite;
    }
    return new NullPage();
}

/**
 * Hängt Beispieldateien an ein Datei- oder Bildfeld
 */
function beispielDateien(Pagefiles $dateien, array $wert, string $ordner): void
{
    foreach ($wert as $schluessel => $inhalt) {
        [$datei, $beschreibung] = is_string($schluessel) ? [$schluessel, $inhalt] : [$inhalt, ''];
        $pfad = beispielDatei($datei, $ordner);
        if (!$pfad) continue;
        $dateien->add($pfad);
        if ($beschreibung !== '') $dateien->last()->description = $beschreibung;
    }
}

/**
 * Sorgt dafür, dass die Liste eines Repeaters ihre Elternseite kennt
 * (Admin > Repeaters > for-field-<id>)
 *
 * Fehlt sie, legt getNewItem() sie beim ersten Eintrag selbst an und
 * speichert dabei parent_id am Feld — an dem Feld, das die Liste hat.
 * Steckt der Repeater in einem Matrix-Typ, ist das eine Kopie mit Kontext
 * (Spaltenbreite), und die lässt sich nicht speichern: "Field … is not
 * saveable because it is in a specific context". Fiel erst bei frischer
 * Installation auf, im Kit gab es die Eltern schon.
 *
 * Deshalb: Elternseite am Feld ohne Kontext anlegen und parent_id und
 * template_id in die Kopie der Liste übernehmen, ohne sie zu speichern.
 */
function beispielRepeaterEltern(RepeaterPageArray $liste): void
{
    $kopie = $liste->getField();
    if (!$kopie || ($kopie->get('parent_id') && $kopie->get('template_id'))) return;
    $feld = wire()->fields->get($kopie->name); // ohne Kontext
    if (!$feld || !$feld->type instanceof FieldtypeRepeater) return;
    if (!$feld->get('parent_id')) $feld->type->getRepeaterParent($feld);
    $kopie->setQuietly('parent_id', $feld->get('parent_id'));
    $kopie->setQuietly('template_id', $feld->get('template_id'));
}

/**
 * Füllt eine Seite oder einen Repeater-Eintrag und speichert ihn
 *
 * $spalten: die 'spalte'-Beispiele aller Bausteine, nach Typname
 */
function beispielFuellen(Page $seite, array $felder, string $ordner, array $spalten = []): void
{
    $seite->of(false);
    // Repeater und Dateien brauchen eine gespeicherte Seite
    $spaeter = [];

    foreach ($felder as $name => $wert) {
        $feld = $seite->template->fieldgroup->getField($name);
        if (!$feld) continue;
        $typ = $feld->type;

        // Combo auch: seine Bild-Unterfelder brauchen den Ordner der Seite
        if ($typ instanceof FieldtypeRepeater || $typ instanceof FieldtypeFile || $typ instanceof FieldtypeCombo) {
            $spaeter[$name] = $wert;
            continue;
        }
        if ($typ instanceof FieldtypePage) {
            if ($wert === '@ziel') $wert = beispielZiel();
            elseif (is_string($wert)) $wert = wire()->pages->get($wert . (str_starts_with($wert, '/') ? '' : ', include=all'));
            if (!$wert instanceof Page || !$wert->id) continue;
        } elseif ($typ instanceof FieldtypeOptions && is_string($wert)) {
            $option = $typ->getOptions($feld)->get("title=$wert");
            if (!$option) continue;
            $wert = $option->id;
        } elseif ($typ instanceof FieldtypeDatetime && is_string($wert)) {
            $wert = strtotime($wert);
        }
        $seite->set($name, $wert);
    }
    $seite->save();

    foreach ($spaeter as $name => $wert) {
        $typ = wire()->fields->get($name)->type;
        $wert = (array) $wert;

        if ($typ instanceof FieldtypeFile) {
            beispielDateien($seite->getUnformatted($name), $wert, $ordner);
        } elseif ($typ instanceof FieldtypeCombo) {
            $combo = $seite->getUnformatted($name);
            foreach ($wert as $unterfeld => $inhalt) {
                $alt = $combo->get($unterfeld);
                if ($alt instanceof Pagefiles) beispielDateien($alt, (array) $inhalt, $ordner);
                else $combo->set($unterfeld, $inhalt);
            }
            $seite->trackChange($name);
        } elseif ($typ instanceof FieldtypeRepeaterMatrix) {
            $liste = $seite->getUnformatted($name);
            beispielRepeaterEltern($liste);
            $typen = wire()->fields->get($name)->type->getMatrixTypes(wire()->fields->get($name));
            foreach ($wert as $eintrag) {
                // Nur der Typname: die 'spalte' des Bausteins
                if (is_string($eintrag)) $eintrag = $spalten[$eintrag] ?? null;
                if (!$eintrag || !isset($typen[$eintrag['typ']])) continue;
                $element = $liste->getNewItem($eintrag['typ']);
                beispielFuellen($element, $eintrag['felder'] ?? [], $eintrag['ordner'] ?? $ordner, $spalten);
            }
        } else {
            $liste = $seite->getUnformatted($name);
            beispielRepeaterEltern($liste);
            foreach ($wert as $zeile) {
                $eintrag = $liste->getNewItem();
                beispielFuellen($eintrag, $zeile, $ordner, $spalten);
            }
        }
        $seite->save($name);
    }
}

/**
 * Legt eine Seite aus 'seiten' samt Kindern an
 *
 * Gibt es die Seite schon, wird sie benutzt — mit 'name' gesucht unter
 * 'parent', sonst nach dem Template (eine Übersicht, die der Baustein
 * selbst anlegt, etwa /team/). Kinder kommen nur dazu, wenn die Seite
 * noch keine mit diesem Template hat. Kinder dürfen selbst 'kinder' haben.
 */
function beispielSeite(RockMigrations $rm, array $spec, Page $eltern, string $ordner, bool $kind = false): void
{
    if (!wire()->templates->get($spec['template'])) return;

    // Kinder immer neu, sonst fände das zweite das erste
    if ($kind) $seite = new NullPage();
    elseif (!empty($spec['name'])) $seite = $eltern->child('name=' . wire()->sanitizer->pageName($spec['name']) . ', include=all');
    else $seite = wire()->pages->get("template={$spec['template']}, include=all");
    if (!$seite->id) {
        $seite = new Page();
        $seite->template = $spec['template'];
        $seite->parent   = $eltern;
        $seite->title    = $spec['title'];
        if (!empty($spec['name'])) $seite->name = $spec['name'];
        beispielFuellen($seite, $spec['felder'] ?? [], $ordner);
        $rm->log("Beispielseite angelegt: {$seite->path}");
    }

    $kinder = $spec['kinder'] ?? [];
    $vorlage = $kinder[0]['template'] ?? '';
    if (!$vorlage || !wire()->templates->get($vorlage)) return;
    if ($seite->numChildren("template=$vorlage, include=all")) return;
    foreach ($kinder as $kind) {
        beispielSeite($rm, $kind, $seite, $ordner, true);
    }
}

}


/* ---------------------------------------------------------------------
 * 1. Feste Seiten
 *
 * Texte kommen nur auf eine Seite ohne Elemente, eigene bleiben unberührt.
 * Ohne den Baustein body (Matrix-Typ matrix_body) gibt es keinen Text.
 * ------------------------------------------------------------------ */

$matrixFeld = wire()->fields->get('matrix');
$mitBody    = $matrixFeld && bausteinPfad('body')
    && isset($matrixFeld->type->getMatrixTypes($matrixFeld)['matrix_body']);

// Setzt den Starttext als ein Text-Element, wenn die Seite leer ist
$starttext = function (Page $seite, string $text) use ($rm, $mitBody): void {
    if (!$mitBody || !$seite->id || !$seite->hasField('matrix')) return;
    if ($seite->getUnformatted('matrix')->count()) return;
    beispielFuellen($seite, ['matrix' => [['typ' => 'matrix_body', 'felder' => ['body' => $text]]]], __DIR__ . '/');
    $rm->log("{$seite->title}: Starttext eingesetzt");
};

/*
 * Die 404-Seite: [[404-info]] listet die Seiten der ersten Ebene als
 * Wegweiser.
 */

hannaSetzen('404-info', <<<'PHP'
    // Wegweiser auf der 404-Seite: die sichtbaren Seiten der ersten Ebene
    $liste = $pages->get(1)->children();
    if (!$liste->count()) return;
    echo '<ul>';
    foreach ($liste as $seite) {
        echo "<li><a href='{$seite->url}'>{$seite->title}</a></li>";
    }
    echo '</ul>';
    PHP);

$starttext(wire()->pages->get(wire()->config->http404PageID),
    "<h1>404</h1>\n\n"
    . "<p>Oops! This Page Could Not Be Found.</p>\n\n"
    . "<p><strong>Hoppla, wir konnten die<br>\ngewünschte Seite leider nicht finden!</strong></p>\n\n"
    . "<p>Es sieht so aus, als wurde diese Seite verschoben oder gelöscht.<br>\nHier geht’s weiter …</p>\n\n"
    . "<p>[[404-info]]</p>"
);

/*
 * Impressum und Datenschutz: versteckt unter der Startseite. Gefunden über
 * den Namen (wie in _controller.php), umbenennen also nur dort mit.
 *
 * Mit dem Baustein it-recht kommt der Text über [[impressum]] bzw.
 * [[datenschutz]] von der IT-Recht Kanzlei. Das Impressum hat darunter
 * einen Entwurf für Projekte ohne Anbindung und die Angaben zu Design und
 * CMS.
 */
$itRecht = (bool) bausteinPfad('it-recht');
$feste   = [
    'impressum' => ['Impressum', ($itRecht ? "<p>[[impressum]]</p>\n\n" : '')
        . "<h2>Impressum</h2>\n\n"
        . "<p>[[address]]<br>\nDeutschland<br>\n<br>\nTel.: [[phone]]<br>\nE-Mail: [[email]]<br>\n<br>\n"
        . "Registergericht: Amtsgericht XXX<br>\nRegisternummer: Nummer<br>\n<br>\n"
        . "Umsatzsteuer-Identifikationsnummer: DEXXX</p>\n\n"
        . "<h2>Design &amp; Umsetzung</h2>\n\n"
        . "<p><strong>typneun Designagentur GmbH &amp; Co. KG</strong><br>\n"
        . "85354 Freising, Telefon 08161-98231-0<br>\n"
        . "<a href=\"https://typneun.de/\" rel=\"noreferrer noopener\" target=\"_blank\">Webdesign aus Freising: www.typneun.de</a></p>\n\n"
        . "<p><strong>Content Management System</strong><br>\n"
        . "<a href=\"https://processwire.com/\">ProcessWire</a> - by Ryan Cramer Design, LLC</p>"],
    'datenschutz' => ['Datenschutz', $itRecht
        ? "<p>[[datenschutz]]</p>"
        : "<h1>Datenschutzerklärung</h1>\n\n<p>Text folgt.</p>"],
];
foreach ($feste as $name => [$titel, $text]) {
    $seite = wire()->pages->get("parent=1, name=$name, include=all");
    if (!$seite->id && wire()->templates->get('basic-page')) {
        $seite = $rm->createPage(
            template: 'basic-page',
            parent: '/',
            name: $name,
            title: $titel,
            status: ['hidden'],
        );
    }
    $starttext($seite, $text);
}


/* ---------------------------------------------------------------------
 * 2. und 3. nur lokal
 *
 * Auf dem Live-Server soll keine Migration Inhalte anlegen. Die Weiche
 * ist dieselbe wie fürs Aufräumen: $config->rmAufraeumen.
 * ------------------------------------------------------------------ */

if (!darfAufraeumen()) return;

// Alle beispiel.php einsammeln
$beispiele = [];
$spalten   = [];
foreach (bausteinOrdner() as $name => $ordner) {
    if (!is_file($ordner . 'beispiel.php')) continue;
    $beispiel = (array) require $ordner . 'beispiel.php';
    $beispiele[$name] = ['ordner' => $ordner] + $beispiel;
    if (isset($beispiel['spalte'])) {
        $spalten["content_$name"] = ['typ' => "content_$name", 'felder' => $beispiel['spalte'], 'ordner' => $ordner];
    }
}


/* ---------------------------------------------------------------------
 * 3. Beispiel-Einträge für die Listen
 *
 * Jedes Template nur einmal: Was danach gelöscht wird, bleibt gelöscht.
 * Gemerkt an der Startseite (meta), nicht an den Seiten selbst.
 * ------------------------------------------------------------------ */

$startseite = wire()->pages->get(1);
$erledigt   = (array) $startseite->meta('beispiel-seiten');
foreach ($beispiele as $name => $beispiel) {
    foreach ($beispiel['seiten'] ?? [] as $spec) {
        $schluessel = $spec['template'] . (empty($spec['name']) ? '' : ':' . $spec['name']);
        if (in_array($schluessel, $erledigt)) continue;
        $eltern = wire()->pages->get($spec['parent'] ?? '/');
        if ($eltern->id) beispielSeite($rm, $spec, $eltern, $beispiel['ordner']);
        // Gleich merken: Bricht ein späterer Eintrag ab, entsteht dieser
        // beim nächsten Lauf nicht doppelt
        $erledigt[] = $schluessel;
        $startseite->meta('beispiel-seiten', $erledigt);
    }
}


/* ---------------------------------------------------------------------
 * 2. Die Testseite
 *
 * Ein Element je Matrix-Typ und Variante, in der Reihenfolge des
 * "Hinzufügen"-Menüs; ein Beispiel kann mit 'position' davon abweichen
 * (der Fließtext steht vorn, er zeigt die Grundtypografie).
 *
 * Später fehlende Elemente kommen ans Ende dazu. Was man auf der Seite
 * ändert oder löscht, bleibt so — gemerkt im meta der Seite. Seite
 * gelöscht: Sie entsteht beim nächsten Lauf neu.
 * ------------------------------------------------------------------ */

// Abschalten je Projekt in der lokalen config.php: $config->testseite = false;
// (sonst entsteht eine gelöschte Testseite beim nächsten Lauf neu)
if (wire()->config->testseite !== false) {
    $typen = $matrixFeld->type->getMatrixTypes($matrixFeld);
    $info  = $matrixFeld->type->getMatrixTypesInfo($matrixFeld);
    $elemente = [];
    foreach ($beispiele as $name => $beispiel) {
        $typ = "matrix_$name";
        if (!isset($typen[$typ])) continue;
        $position = (int) $matrixFeld->get($info[$typ]['prefix'] . 'sort');
        foreach ($beispiel['matrix'] ?? [] as $nr => $element) {
            $variante = (string) ($element['variante'] ?? '');
            $felder   = $element['felder'] ?? [];
            if (!array_key_exists('textarea_headline', $felder) && in_array('textarea_headline', $info[$typ]['fields'] ?? [])) {
                $felder['textarea_headline'] = $matrixFeld->getMatrixTypeLabel($typ) . ($variante !== '' ? " · $variante" : '');
            }
            $elemente["$typ|$variante"] = [
                'sort'   => [$element['position'] ?? $position, $nr],
                'typ'    => $typ,
                'felder' => $felder,
                'ordner' => $beispiel['ordner'],
            ];
        }
    }
    uasort($elemente, fn($a, $b) => $a['sort'] <=> $b['sort']);

    $testseite = wire()->pages->get('parent=1, name=tests, include=all');
    if (!$testseite->id) {
        $testseite = new Page();
        $testseite->template = 'basic-page';
        $testseite->parent   = 1;
        $testseite->name     = 'tests';
        $testseite->title    = 'Tests';
        $testseite->addStatus(Page::statusUnpublished);
        if ($testseite->template->hasField('sitemap_ignore')) $testseite->sitemap_ignore = 1;
        $testseite->save();
        $rm->log('Testseite angelegt: /tests/');
    }

    $vorhanden = (array) $testseite->meta('beispiele');
    $fehlen    = array_diff_key($elemente, array_flip($vorhanden));
    // Einzeln anlegen und merken: Bricht der Lauf ab, kommen beim nächsten
    // nur die fehlenden dazu, nicht alle noch einmal
    foreach ($fehlen as $schluessel => $element) {
        beispielFuellen($testseite, ['matrix' => [$element]], __DIR__ . '/', $spalten);
        $vorhanden[] = $schluessel;
        $testseite->meta('beispiele', $vorhanden);
    }
    if ($fehlen) $rm->log('Testseite: ' . count($fehlen) . ' Element(e) ergänzt');
}


/* ---------------------------------------------------------------------
 * 4. Leere Felder vorhandener Seiten ergänzen
 *
 * Nur ein Feld, das leer ist, und jedes nur einmal: Wer es danach
 * leert, bekommt es nicht zurück. Gemerkt an der Startseite (meta).
 * ------------------------------------------------------------------ */

$erledigt = (array) $startseite->meta('beispiel-felder');
foreach ($beispiele as $name => $beispiel) {
    foreach ($beispiel['ergaenzen'] ?? [] as $selektor => $felder) {
        $seite = wire()->pages->get("$selektor, include=all");
        if (!$seite->id) continue;
        $anzahl = count($erledigt);
        $leer = [];
        foreach ($felder as $feld => $wert) {
            $schluessel = "$selektor|$feld";
            if (in_array($schluessel, $erledigt) || !$seite->hasField($feld)) continue;
            $erledigt[] = $schluessel;
            $alt = $seite->getUnformatted($feld);
            // Combo: leer, wenn kein Unterfeld etwas trägt (ein Haken auf 0 zählt nicht)
            $istLeer = ($alt instanceof WireArray) ? !$alt->count()
                : (($alt instanceof ComboValue) ? !array_filter($alt->getArray(), fn($w) => !in_array((string) $w, ['', '0'], true)) : (string) $alt === '');
            if ($istLeer) $leer[$feld] = $wert;
        }
        if ($leer) {
            beispielFuellen($seite, $leer, $beispiel['ordner'], $spalten);
            $rm->log("Beispiel ergänzt: {$seite->path} (" . implode(', ', array_keys($leer)) . ')');
        }
        // Je Seite gleich merken, nicht erst am Ende
        if (count($erledigt) > $anzahl) $startseite->meta('beispiel-felder', $erledigt);
    }
}
