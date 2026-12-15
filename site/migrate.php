<?php

namespace ProcessWire;

/**
 * Sammelt die Migrationen aller vorhandenen Module ein.
 *
 * Jedes Modul unter site/templates/module/inhalt|seite/<name>/ bringt seine Felder und
 * seinen Matrix-Typ in einer eigenen migrate.php mit. Ein Modul entfernen
 * heißt: den Ordner löschen. Hier ist dafür nichts zu ändern.
 *
 * @var RockMigrations $rm
 */

$rm = $this->wire->modules->get('RockMigrations');

/**
 * Die Helfer, geschützt gegen doppeltes Deklarieren
 *
 * ProcessWire bindet diese Datei innerhalb EINES Requests unter Umständen
 * zweimal ein — beim Aktualisieren eines Moduls etwa lässt RockMigrations
 * die Migrationen ein zweites Mal laufen. Ohne die Wache bricht der
 * zweite Durchlauf ab:
 *
 *   Cannot redeclare function matrixTyp()
 *   (previously declared in site/migrate.php:28)
 *
 * Nur die Funktionsköpfe brauchen den Schutz. Was weiter unten steht —
 * das Einsammeln der Module und das Aufräumen — soll beim zweiten Mal
 * ausdrücklich wieder laufen und ist dafür idempotent.
 */
if (!function_exists('ProcessWire\matrixTyp')) {

/**
 * Legt einen Matrix-Typ an und setzt seine Position.
 *
 * Ohne den zweiten Teil bekäme jeder Typ die Position 0: RockMigrations
 * vergibt die Sortierung nur innerhalb des Pakets, das ihm übergeben wird,
 * und jedes Modul übergibt genau einen Typ. Im Backend stünden die Typen
 * dann in zufälliger Reihenfolge.
 *
 * $position bestimmt die Reihenfolge im "Typ hinzufügen"-Menü. Lücken
 * lassen (10, 20, 30 ...), dann lässt sich später etwas dazwischenschieben.
 *
 * Kopfzeile ('head'): Was in eckigen Klammern steht, zeigt ProcessWire
 * grau als Zusatzangabe. Über 128 Zeichen kürzt es die Zeile und schließt
 * dabei nur das ERSTE Klammerpaar wieder — ein zweites bliebe als "{"
 * offen stehen. Lange Felder (Text, Zusammenfassung) also ins erste Paar,
 * ein zweites nur für einen kurzen festen Hinweis wie "Einträge: …".
 */
function matrixTyp(RockMigrations $rm, string $feld, string $name, int $position, array $daten): void
{
    // Jeder Typ der Seiten-Matrix bekommt den Haken "Gehört zum Abschnitt
    // darüber" (module/_basis/migrate.php) — ganz oben, er betrifft den
    // ganzen Abschnitt. Hat der Typ eine Breite (body_breite), direkt
    // danach und beide halb breit nebeneinander.
    if ($feld === 'matrix' && wire()->fields->get('anschluss')) {
        $neu = [];
        foreach ($daten['fields'] ?? [] as $schluessel => $wert) {
            // Listen-Form ['body', 'image'] in Name => Einstellungen umsetzen
            if (is_int($schluessel)) [$schluessel, $wert] = [$wert, []];
            if ($schluessel !== 'anschluss') $neu[$schluessel] = $wert;
        }
        $anschluss = ['anschluss' => ['columnWidth' => 100]];
        if (isset($neu['body_breite'])) {
            $anschluss['anschluss']['columnWidth'] = 50;
            $pos = array_search('body_breite', array_keys($neu), true) + 1;
        } else {
            $pos = 0;
        }
        $daten['fields'] = array_slice($neu, 0, $pos, true) + $anschluss + array_slice($neu, $pos, null, true);
    }

    $rm->setMatrixItems($feld, [$name => $daten]);

    $f = $rm->getField($feld);
    $info = $f->getMatrixTypesInfo();
    if (!isset($info[$name])) return;

    $f->set($info[$name]['prefix'] . 'sort', $position);
    matrixVorschau($f, $name);
    $f->save();
}

/**
 * Vorschaubild eines Matrix-Typs im "Hinzufügen"-Menü
 *
 * Liegt im Modulordner eine vorschau.svg, kommt sie in die Einstellung
 * imageDefs des Feldes ("typ:/pfad/zum/bild.svg"). Der Ordner ist der
 * Typname ohne Präfix wie beim Aufräumen unten: matrix_gallery und
 * content_gallery bekommen beide module/inhalt/gallery/vorschau.svg.
 * Sieht ein Baustein je Feld anders aus, gilt zuerst
 * vorschau-<feldname>.svg (Akkordeon: zweispaltig in "matrix",
 * einspaltig in "contentmatrix").
 * Ohne Datei fällt der Eintrag weg; im Menü steht dann nur der Name.
 *
 * Gespeichert wird mit dem Feld in matrixTyp().
 */
function matrixVorschau(Field $f, string $name): void
{
    $eintraege = [];
    foreach (preg_split('/\R/', (string) $f->get('imageDefs')) as $zeile) {
        [$typ, $bild] = array_pad(explode(':', $zeile, 2), 2, '');
        if (trim($typ) !== '' && trim($bild) !== '') $eintraege[trim($typ)] = trim($bild);
    }

    $ordner = bausteinPfad(preg_replace('/^[a-z]+_/', '', $name));
    $datei  = '';
    if ($ordner) {
        $datei = is_file($ordner . "vorschau-{$f->name}.svg")
            ? $ordner . "vorschau-{$f->name}.svg"
            : $ordner . 'vorschau.svg';
    }
    $wurzel = wire()->config->paths->root;

    if ($datei && is_file($datei) && strpos($datei, $wurzel) === 0) {
        // Pfad ab der Website-Wurzel, so erwartet ihn RepeaterMatrix
        $eintraege[$name] = '/' . substr($datei, strlen($wurzel));
    } else {
        unset($eintraege[$name]);
    }

    $zeilen = [];
    foreach ($eintraege as $typ => $bild) $zeilen[] = "$typ:$bild";
    $f->set('imageDefs', implode("\n", $zeilen));
}

/**
 * Feldtyp für Textfelder, passend zur Sprachunterstützung.
 *
 * Mit installierten Sprachen FieldtypeTextareaLanguage, sonst
 * FieldtypeTextarea. So läuft dieselbe Migration in beiden Fällen.
 */
function textFeldtyp(string $basis): string
{
    // Nicht wire()->languages: Das gibt es schon mit LanguageSupport allein
    // (deutsches Backend), mehrsprachige Felder brauchen LanguageSupportFields
    return wire()->modules->isInstalled('LanguageSupportFields') ? $basis . 'Language' : $basis;
}

/**
 * Darf diese Umgebung entfernen, was der Code nicht mehr beschreibt?
 *
 * Nur, wenn die lokale config.php es ausdrücklich erlaubt:
 *
 *     $config->rmAufraeumen = true;
 *
 * Fehlt die Zeile, wird nichts entfernt. Auf dem Server ist Inhalt
 * gewachsen, den kein Modulordner beschreibt, und ein Aufräumen würde
 * ihn mitnehmen. Früher war es umgekehrt — an, solange niemand es auf
 * dem Server abschaltete. Eine vergessene Zeile hätte dort Inhalte
 * gelöscht; jetzt bewirkt sie nur, dass lokal nicht aufgeräumt wird.
 */
function darfAufraeumen(): bool
{
    return wire()->config->rmAufraeumen === true;
}

/**
 * Entfernt Matrix-Typen, zu denen es keinen Modulordner mehr gibt —
 * samt der Elemente, die sie benutzt haben.
 *
 * Ohne das stimmt "Ordner löschen = Baustein weg" nur für den Code. Der
 * Typ bliebe am Feld stehen und würde im Backend weiter angeboten; ein
 * Redakteur könnte ihn füllen, und im Frontend erschiene nichts, weil
 * matrix.php keine render.php findet.
 *
 * Zwei Durchgänge, und der zweite ist der wichtigere:
 *
 *   1. Typen ohne Modulordner. Deren Elemente werden gelöscht, dann der
 *      Typ selbst.
 *
 *   2. Elemente, deren Typnummer am Feld gar nicht mehr vergeben ist.
 *      RepeaterMatrix merkt sich den Typ je Element als Zahl; welche
 *      Zahl was bedeutet, steht am Feld unter matrixN_name. Verschwindet
 *      ein Typ, bleiben seine Elemente als Waisen mit einer Zahl liegen,
 *      die nichts mehr bedeutet — RockMigrations' removeMatrixItem()
 *      räumt nur die Feld-Einstellungen weg, nicht die Elemente. Der
 *      nächste neu angelegte Typ bekommt die frei gewordene Zahl und
 *      erbt die Waisen als scheinbar eigene Inhalte.
 *
 * Beide Durchgänge laufen nur, wenn darfAufraeumen() zustimmt.
 */
function aufraeumenMatrix(RockMigrations $rm, string $feldName, string $praefix): void
{
    if (!darfAufraeumen()) return;

    $feld = $rm->getField($feldName, false);
    if (!$feld) return;

    $template = $feld->type->getMatrixTemplate($feld);
    if (!$template) return;

    // Zahl -> Typname, und welche Typen keinen Ordner mehr haben.
    $vergeben  = [];
    $verwaiste = [];
    foreach ($feld->type->getMatrixTypesInfo($feld) as $typ => $info) {
        $nummer = (int) filter_var($info['prefix'], FILTER_SANITIZE_NUMBER_INT);
        $vergeben[$nummer] = $typ;

        if (!bausteinPfad(substr($typ, strlen($praefix)))) {
            $verwaiste[$nummer] = $typ;
        }
    }

    // Elemente einsammeln: die der verwaisten Typen und die, deren Zahl
    // am Feld überhaupt nicht mehr steht.
    $weg = [];
    foreach (wire()->pages->find("template={$template}, include=all") as $element) {
        $nummer = (int) $element->get('repeater_matrix_type');
        if (isset($verwaiste[$nummer]) || !isset($vergeben[$nummer])) {
            $weg[] = $element;
        }
    }

    foreach ($weg as $element) {
        // Erst aus der Seite nehmen, die es benutzt — sonst bliebe die
        // gelöschte ID in deren Feldwert stehen. Waisen hängen in keiner
        // Seite, dort entfällt der Schritt.
        $besitzer = $element->getForPage();
        if ($besitzer && $besitzer->id && $besitzer->hasField($feldName)) {
            $besitzer->of(false);
            $besitzer->$feldName->remove($element);
            $besitzer->save($feldName);
        }
        wire()->pages->delete($element, true);
    }

    foreach ($verwaiste as $typ) {
        $rm->removeMatrixItem($feld, $typ);
    }

    if ($weg || $verwaiste) {
        $rm->log(sprintf(
            'Aufgeraeumt in %s: %d Element(e) geloescht, Typ(en) entfernt: %s',
            $feldName,
            count($weg),
            $verwaiste ? implode(', ', $verwaiste) : '—'
        ));
    }
}

/**
 * Alle Modul-Dateien, Modulname => [Dateien]
 *
 *   module/_basis/module-einstellungen/<Modul>.php   allgemein
 *   module/<inhalt|seite>/<baustein>/modul-<Modul>.php gehört zum Baustein
 *
 * Gibt es beide, gelten beide; bei gleichem Schlüssel der Baustein.
 */
function modulDateien(): array
{
    $liste = [];
    foreach (glob(wire()->config->paths->templates . 'module/_basis/module-einstellungen/*.php') as $datei) {
        $liste[basename($datei, '.php')][] = $datei;
    }
    foreach (bausteinOrdner() as $pfad) {
        foreach (glob($pfad . 'modul-*.php') as $datei) {
            $liste[substr(basename($datei, '.php'), 6)][] = $datei;
        }
    }
    return $liste;
}

/**
 * Installiert ein Modul und setzt die Werte aus seinen Dateien
 *
 * Die Dateien geben nur die eigenen Werte zurück; was fehlt, bleibt bei
 * der Vorgabe des Moduls. null heißt "noch nicht bestimmbar" (etwa ein
 * Feld, das erst später im selben Lauf entsteht) und wird übergangen.
 *
 * Direkt über getConfig/saveConfig statt $rm->setModuleConfig(): Das
 * lädt das Modul, und manche (ProcessPageEditLink) darf nur laden, wer
 * Seiten bearbeiten darf — von der Kommandozeile bräche es ab.
 * Gespeichert wird nur, was sich ändert; das Log nennt die Schlüssel.
 *
 * @return bool false, wenn das Modul nicht installiert werden konnte
 */
function modulEinrichten(RockMigrations $rm, string $name, array $dateien, bool $installieren = true): bool
{
    $module = wire()->modules;
    if (!$module->isInstalled($name)) {
        if (!$installieren) return false;
        $rm->installModule($name);
        if (!$module->isInstalled($name)) return false;
    }

    $werte = [];
    foreach ($dateien as $datei) {
        $werte = array_replace($werte, (array) require $datei);
    }
    $werte = array_filter($werte, fn($wert) => $wert !== null);
    if (!$werte) return true;

    $alt = $module->getConfig($name) ?: [];
    $geaendert = [];
    foreach ($werte as $schluessel => $wert) {
        // lose verglichen: "1" und 1 sind dasselbe
        if (!array_key_exists($schluessel, $alt) || $alt[$schluessel] != $wert) $geaendert[] = $schluessel;
    }
    if (!$geaendert) return true;

    $module->saveConfig($name, array_replace($alt, $werte));
    $rm->log("Modul $name: " . implode(', ', $geaendert));
    return true;
}

/**
 * Legt einen Hanna-Code (PHP) an oder aktualisiert ihn
 *
 * Der Code läuft im Namespace ProcessWire, wie alle anderen Dateien —
 * so findet er email(), phone() usw. aus _basis/funktionen.php direkt.
 * TextformatterHannaCode setzt den Namespace nur, wenn der Code NICHT mit
 * "<?php" beginnt (getPHP()); das öffnende Tag fällt deshalb hier weg.
 *
 * Die Attribute gehören nicht in den Code: save() setzt den
 * /*hc_attr*-Block selbst davor. Im Code wäre das erzeugte PHP kaputt.
 *
 * Verbrauchend: Steht der Code allein in einem Absatz, "<p>[[x]]</p>",
 * fällt das <p> mit weg — für Codes, die selbst Absätze ausgeben.
 *
 * $html: Der Code ist fertiges HTML (etwa <wbr>), kein PHP.
 */
function hannaSetzen(string $name, string $code, array $attribute = [], bool $verbrauchend = false, bool $html = false): void
{
    if (!wire()->modules->isInstalled('TextformatterHannaCode')) return;
    $hannas = wire()->modules->get('TextformatterHannaCode')->hannaCodes();

    // Die Kommentarzeile muss davor: getPHP() prüft mit strpos(), und ein
    // "namespace" an Position 0 übersieht es
    if ($html) {
        $code = trim($code);
    } else {
        $code = preg_replace('/^<\?php\s*/', '', trim($code));
        $code = "// Angelegt per Migration, hannaSetzen() in site/migrate.php\nnamespace ProcessWire;\n\n" . $code;
    }

    $h = $hannas->get($name);
    if (!$h || !$h->id) $h = $hannas->getNew(['name' => $name]);
    $h->name = $name;
    $h->setType($html ? HannaCode::typeHTML : HannaCode::typePHP);
    $h->isNotConsuming(!$verbrauchend);
    $h->attrs($attribute);
    $h->code = $code;
    $hannas->save($h);
}

/**
 * Löscht einen Hanna-Code — nur mit $config->rmAufraeumen
 *
 * Steht der Code noch in einem Text, erschiene er nach dem Löschen dort
 * wörtlich ("[[fax]]"). Gelöscht wird trotzdem; die Seiten nennt ein
 * Hinweis im Backend und das Migrations-Log, damit man sie bereinigt.
 * Gesucht wird in allen Textfeldern mit Hanna-Code, auch in Repeatern
 * und Matrix (genannt wird dann die Seite, zu der sie gehören).
 */
function hannaEntfernen(RockMigrations $rm, string $name): void
{
    if (!darfAufraeumen() || !wire()->modules->isInstalled('TextformatterHannaCode')) return;
    $hannas = wire()->modules->get('TextformatterHannaCode')->hannaCodes();
    $h = $hannas->get($name);
    if (!$h || !$h->id) return;

    $konfig = wire()->modules->getConfig('TextformatterHannaCode');
    $auf = ($konfig['openTag'] ?? '') ?: '[[';
    $zu  = ($konfig['closeTag'] ?? '') ?: ']]';
    // [[fax]] und [[fax label="…"]], nicht [[faxnummer]]
    $muster = '/' . preg_quote($auf . $name, '/') . '(?=\s|' . preg_quote($zu, '/') . ')/';

    $fundstellen = [];
    foreach (wire()->fields as $feld) {
        if (!$feld->type instanceof FieldtypeText) continue;
        if (!in_array('TextformatterHannaCode', (array) $feld->get('textformatters'))) continue;
        // Grob über den Namen (selectorValue() nimmt die Klammern heraus),
        // genau dann über das Muster — in jeder Sprache
        $selektor = "{$feld->name}%=" . wire()->sanitizer->selectorValue($name) . ', include=all';
        foreach (wire()->pages->findMany($selektor) as $seite) {
            $wert  = $seite->getUnformatted($feld->name);
            $texte = $wert instanceof LanguagesPageFieldValue ? $wert->getArray() : [(string) $wert];
            if (!preg_grep($muster, $texte)) continue;
            if ($seite instanceof RepeaterPage) $seite = $seite->getForPageRoot();
            if ($seite->id && !$seite->isTrash()) $fundstellen[$seite->id] = $seite->path;
        }
    }

    $hannas->delete($h);
    $rm->log("Hanna-Code $name geloescht");
    if ($fundstellen) {
        $hinweis = "Hanna-Code $auf$name$zu gelöscht, steht aber noch im Text von: " . implode(', ', $fundstellen);
        $rm->log($hinweis);
        wire()->warning($hinweis);
    }
}

} // Ende der Wache gegen doppeltes Deklarieren


// Steht schon über site/init.php bereit; hier nur zur Sicherheit, falls
// die Datei einmal ohne sie läuft.
require_once $this->wire->config->paths->templates . 'module/_basis/bausteine.php';

/**
 * Template-Namen: englisch, klein, mit Bindestrich (November 2026)
 *
 *   <thema>-overview / <thema>-item   Bereiche mit Übersicht und Einträgen
 *   settings-*                         Datenseiten ohne eigene Ausgabe
 *   <thema>-folder / <thema>-item      Sammelordner ohne Ausgabe
 *
 * home und basic-page sind die Templates aus site-blank — die Startseite
 * und die 404-Seite behalten sie einfach.
 *
 * Ältere Projekte bekommen hier die neuen Namen. Seiten, Felder und Rechte
 * hängen an der Template-ID und bleiben, wie sie sind. Eigener Code eines
 * Projekts, der alte Namen abfragt, muss von Hand nachziehen.
 *
 * Vor allem anderen: Alles danach kennt nur noch die neuen Namen.
 */
$templateNamen = [
    'start'              => 'home',
    'subpage'            => 'basic-page',
    'news_uebersicht'    => 'news-overview',
    'news'               => 'news-item',
    'termine_uebersicht' => 'event-overview',
    'termin'             => 'event-item',
    'karriere'           => 'job-overview',
    'job'                => 'job-item',
    'suche'              => 'search',
    'settings_address'   => 'settings-address',
    'default_data'       => 'settings-fallback',
    'it_recht_daten'     => 'settings-it-recht',
    'team'               => 'team-folder',
    'team_member'        => 'team-item',
    'logos'              => 'logo-folder',
    'logo'               => 'logo-item',
];
foreach ($templateNamen as $alt => $neu) {
    $template = wire()->templates->get($alt);
    if (!$template || wire()->templates->get($neu)) continue;
    $template->name = $neu;
    $template->save();
    // Die Feldgruppe heißt wie das Template
    $gruppe = $template->fieldgroup;
    if ($gruppe && $gruppe->name === $alt) {
        $gruppe->name = $neu;
        $gruppe->save();
    }
    $rm->log("Template umbenannt: $alt -> $neu");
}

/**
 * Module: installieren und einstellen — je Modul eine Datei
 *
 * Was ein site-blank nicht mitbringt, installiert die Migration; welche
 * Werte ein Modul bekommt, steht in seiner Datei (siehe modulDateien()).
 * Wer eine Modul-Einstellung sucht, sucht nach dem Modulnamen.
 *
 * Vor den Bausteinen: Deren Felder brauchen die Feldtypen, und TinyMCE
 * verwirft Feld-Einstellungen, die das Modul nicht erlaubt. Ein Modul,
 * das ein anderes voraussetzt, klappt evtl. erst im zweiten Durchgang.
 * Nach den Bausteinen läuft es noch einmal (unten) — für Werte, die sich
 * auf Felder beziehen, die erst dort entstehen.
 *
 * Einzige Ausnahme: RockMigrations selbst muss installiert sein, bevor
 * irgendetwas hiervon läuft.
 */
$modulListe = modulDateien();
$offen = [];
foreach ($modulListe as $name => $modulDatei) {
    if (!modulEinrichten($rm, $name, $modulDatei)) $offen[$name] = $modulDatei;
}
foreach ($offen as $name => $modulDatei) {
    if (!modulEinrichten($rm, $name, $modulDatei)) $rm->log("Modul $name: nicht installierbar (Dateien in site/modules?)");
}

// HannaCodeDialogTiny (Alpha, 0.1.2) aus: Es sucht die Editor-
// Einstellungen unter dem Feldnamen statt unter dem Konfigurationsnamen.
// In Repeatern und Matrix heißt das Feld body_repeater1163, das Script
// bricht ab, und ein aufgeklapptes Element lädt nicht fertig. Ersetzt
// durch module/_basis/hanna-dialog.php und admin-hanna.js.
$rm->uninstallModule('HannaCodeDialogTiny');

// Admin-Theme ist AdminThemeUikit (module-einstellungen). AdminThemeReno
// benutzt niemand; Benutzer, die es gewählt hatten, landen nach dem
// Deinstallieren beim Standard-Theme.
$rm->uninstallModule('AdminThemeReno');

// ProcessDiagnostics (seit Jahren ohne Pflege) ersetzt Tracy: Panels
// "Diagnostics" (Rechte, Datenbank) und "PHP Info". Erst die Unter-
// module, dann das Hauptmodul samt Seite unter Setup.
foreach (['DiagnoseDatabase', 'DiagnoseExample', 'DiagnoseFiles', 'DiagnoseImagehandling',
    'DiagnoseModules', 'DiagnosePhp', 'DiagnoseWebserver', 'ProcessDiagnostics'] as $modul) {
    $rm->uninstallModule($modul);
}

// CKEditor (Core, keine Sicherheitsupdates mehr): kein Feld benutzt ihn,
// seit die Editor-Felder TinyMCE sind. Die Dateien in wire/ bleiben.
$rm->uninstallModule('InputfieldCKEditor');

// AdminOnSteroids (seit Jahren ohne Pflege) raus. Was wir davon
// brauchten, steht in module/_basis/admin-werkzeuge.php und
// admin-tastatur.js. Die Dateien in site/modules von Hand löschen.
$rm->uninstallModule('AdminOnSteroids');

// aos_column_break legt AOS bei der Installation an (Spalten im
// Seiteneditor), deshalb steht es in jedem Projekt. Benutzt wird es nicht.
$spaltenFeld = wire()->fields->get('aos_column_break');
if (darfAufraeumen() && $spaltenFeld && !$spaltenFeld->getFieldgroups()->count()) {
    $rm->deleteField('aos_column_break', true);
}

// CronjobDatabaseBackup (kaum gepflegt, sicherte nur eine feste Liste von
// Tabellen) ersetzt der Baustein datensicherung (bringt LazyCron mit).
if (bausteinPfad('datensicherung')) {
    $rm->uninstallModule('CronjobDatabaseBackup');
}

// _basis zuerst: es legt die geteilten Felder und die leeren Matrix-Felder
// an, auf die sich alle Bausteine beziehen.
$dateien = [$this->wire->config->paths->templates . 'module/_basis/migrate.php'];
foreach (bausteinOrdner() as $pfad) {
    if (is_file($pfad . 'migrate.php')) $dateien[] = $pfad . 'migrate.php';
}

// Die Moduldateien werden NICHT hier zur Beobachtung angemeldet, sondern
// in site/init.php. Hier wäre es zu spät: Die Anmeldung liefe erst,
// während diese Datei ausgeführt wird — und ausgeführt wird sie nur,
// wenn RockMigrations vorher eine Änderung bemerkt hat. Ein Zirkel, der
// dazu führte, dass eine bearbeitete Modul-migrate.php gar nichts
// auslöste. Die Begründung im Langen steht in site/init.php.
foreach ($dateien as $datei) {
    include $datei;
}

/**
 * Zum Schluss aufräumen — erst jetzt steht fest, welche Typen der Code
 * beschreibt. Liefe es vorher, hielte es jeden Typ für verwaist.
 *
 * Der Ordnername ist der Typname ohne Präfix, genau wie in matrix.php
 * und contentmatrix.php: matrix_gallery und content_gallery zeigen beide
 * auf module/inhalt/gallery/.
 */
aufraeumenMatrix($rm, 'matrix', 'matrix_');
aufraeumenMatrix($rm, 'contentmatrix', 'content_');

/**
 * Ohne den Baustein "buttons" gibt es kein Aussehen für Link-Klassen —
 * dann sollen sie im Link-Dialog auch nicht mehr zur Wahl stehen. Mit dem
 * Baustein trägt dessen modul-ProcessPageEditLink.php sie ein.
 */
if (darfAufraeumen() && !bausteinPfad('buttons')) {
    // Direkt gespeichert, Begründung bei modulEinrichten()
    $linkKonfig = wire()->modules->getConfig('ProcessPageEditLink');
    $linkKonfig['classOptions'] = '';
    wire()->modules->saveConfig('ProcessPageEditLink', $linkKonfig);
}

/**
 * Ohne den Baustein "it-recht" (Ordner gelöscht) dessen Reste entfernen:
 * Hanna-Codes, Template samt Seite und Texten, die drei Felder.
 */
if (darfAufraeumen() && !bausteinPfad('it-recht')) {
    foreach (['impressum', 'datenschutz', 'agb'] as $name) {
        hannaEntfernen($rm, $name);
    }
    // löscht auch die Seite mit diesem Template
    $rm->deleteTemplate('settings-it-recht', true);
    foreach (['it_impressum', 'it_datenschutz', 'it_agb'] as $feld) {
        if (wire()->fields->get($feld)) $rm->deleteField($feld, true);
    }
}

/**
 * Ohne den Baustein "suche" Template und Ergebnisseite entfernen. Das
 * Modul SearchEngine und sein Feld search_index bleiben; wer sie nicht
 * mehr braucht, deinstalliert das Modul von Hand.
 */
if (darfAufraeumen() && !bausteinPfad('suche') && wire()->templates->get('search')) {
    // löscht auch die Seite mit diesem Template
    $rm->deleteTemplate('search', true);
}

/**
 * Ohne den Baustein "sitemap" sein Häkchen entfernen
 */
if (darfAufraeumen() && !bausteinPfad('sitemap') && wire()->fields->get('sitemap_ignore')) {
    $rm->deleteField('sitemap_ignore', true);
}

/**
 * "owner" am Template user: Klartext-Name für AdminThemeReno, das hier
 * niemand benutzt. Bis November 2026 nur in der Datenbank, jetzt weg.
 * Nicht verwechseln mit address.owner, dem Inhaber im Footer.
 */
if (darfAufraeumen() && wire()->fields->get('owner')) {
    $rm->deleteField('owner', true);
}

/**
 * Avatar der Backend-Benutzer (Template "user")
 *
 * Stand bis November 2026 nur in der Datenbank. NICHT umbenennen: Die
 * Zuordnung steht in der Konfiguration von AdminThemeUikit (userAvatar =
 * <id>:icon_svg), nicht im Code.
 */
$rm->createField('icon_svg', 'FieldtypeImage', [
    'label'           => 'Icon SVG',
    'icon'            => 'smile-o',
    'tags'            => 'Benutzer',
    'inputfieldClass' => 'InputfieldImage',
    'extensions'      => 'svg',
    'clientQuality'   => 90,
    'descriptionRows' => 1,
    'focusMode'       => 'off',
    'gridMode'        => 'left',
]);
$rm->addFieldToTemplate('icon_svg', 'user');
$rm->setFieldData('icon_svg', ['label' => 'Avatar'], 'user');

/**
 * Modul-Einstellungen ein zweites Mal: Werte, die sich auf erst jetzt
 * angelegte Felder beziehen (Avatar icon_svg in AdminThemeUikit.php).
 * Installiert wird hier nichts mehr.
 */
foreach (modulDateien() as $name => $modulDatei) {
    modulEinrichten($rm, $name, $modulDatei, false);
}

/**
 * Reste von CKEditor von den Editor-Feldern nehmen
 *
 * Bis November 2026 waren die Felder CKEditor-Felder. ProcessWire
 * schreibt jeden Schlüssel ans Feld, den eine Migration mitgibt, und
 * beim Umstellen auf TinyMCE bleiben die alten stehen. Sie sähen im Feld
 * nach Konfiguration aus, TinyMCE liest sie aber nie — "formatTags" etwa
 * ließe glauben, dort stünden die erlaubten Ebenen. Das tut jetzt
 * settingsJSON (siehe module/_basis/editor.php).
 *
 * Auch in Combo-Unterfeldern (cta): Dort stehen die Schlüssel mit dem
 * Präfix des Unterfelds (i3_formatTags) am Combo-Feld.
 *
 * Das Entfernen ändert nichts am Verhalten des Editors — es nimmt nur
 * weg, was ohnehin niemand gelesen hat.
 */
if (darfAufraeumen()) {
    $tote = [
        'formatTags', 'extraAllowedContent', 'contentsCss', 'contentsInlineCss',
        'stylesSet', 'extraPlugins', 'removePlugins', 'customOptions',
        'useACF', 'usePurifier',
    ];

    foreach (wire()->fields as $feld) {
        // Präfixe, unter denen ein TinyMCE-Editor seine Einstellungen hat
        $praefixe = [];
        if ((string) $feld->inputfieldClass === 'InputfieldTinyMCE') $praefixe[] = '';
        if ($feld->type instanceof FieldtypeCombo) {
            foreach ($feld->getArray() as $schluessel => $wert) {
                if (preg_match('/^(i\d+_)type$/', $schluessel, $treffer) && str_starts_with((string) $wert, 'TinyMCE')) {
                    $praefixe[] = $treffer[1];
                }
            }
        }

        $geaendert = false;
        foreach ($praefixe as $praefix) {
            // Im Combo zählt "type"; ein altes inputfieldClass (InputfieldCKEditor) ist dort tot
            foreach ($praefix ? [...$tote, 'inputfieldClass'] : $tote as $schluessel) {
                if ($feld->get($praefix . $schluessel) === null) continue;
                $feld->remove($praefix . $schluessel);
                $geaendert = true;
            }
        }

        if ($geaendert) {
            $feld->save();
            $rm->log("CKEditor-Reste entfernt an Feld: {$feld->name}");
        }
    }
}

/**
 * Repeatern die Liste ihrer Felder mitgeben.
 *
 * Ein per Migration angelegter Repeater hat seine Felder am Template,
 * aber nicht in der Einstellung "repeaterFields". Aus ihr lädt der
 * Repeater beim normalen Seitenaufruf die Scripte und Editor-
 * Konfigurationen seiner Felder vor (InputfieldRepeater::
 * preloadInputfieldAssets). Fehlt sie, kommt davon bei einem per AJAX
 * nachgeladenen Eintrag nichts an:
 *
 *   - ein Editor erscheint mit allen Knöpfen statt mit seiner Toolbar
 *   - die Seitenbaum-Auswahl wird zum Textfeld mit "0"
 *
 * Das zweite hatte früher dazu geführt, das AJAX-Nachladen abzuschalten
 * (repeaterLoading 2) — mit dem Preis, dass ein neuer Eintrag erst nach
 * dem Speichern der Seite bearbeitbar war.
 *
 * Gesetzt wird nur, wo die Einstellung fehlt. Matrix-Felder verwalten
 * ihre Felder je Typ und bleiben außen vor.
 *
 * Hinweis: In der Anfrage, in der diese Migration läuft, zeigt ein
 * Editor im Repeater noch alle Knöpfe. Nach dem Neuladen stimmt es.
 */
foreach (wire()->fields as $feld) {
    if (!($feld->type instanceof FieldtypeRepeater)) continue;
    if ($feld->type instanceof FieldtypeRepeaterMatrix) continue;
    if (!empty($feld->get('repeaterFields'))) continue;

    $repeaterTemplate = wire()->templates->get((int) $feld->get('template_id'));
    if (!$repeaterTemplate) continue;

    $ids = [];
    foreach ($repeaterTemplate->fieldgroup as $f) $ids[] = (int) $f->id;
    if (!$ids) continue;

    $feld->set('repeaterFields', $ids);
    $feld->save();
    $rm->log("repeaterFields gesetzt an Feld: {$feld->name}");
}

/**
 * Jedes Template verwaltet seine Zugriffsrechte selbst
 *
 * Ohne "Berechtigung verwalten" (useRoles) erbt ein Template die Rechte
 * vom nächsten Elternelement, das sie hat — einem Redakteur lässt sich
 * dann nicht gezielt dieses eine Template geben oder nehmen.
 *
 * Eingeschaltet wird nur, wo es noch aus ist. Die bisher geerbten Rechte
 * werden übernommen, damit sich beim Umstellen nichts ändert. Wer welches
 * Template bearbeiten darf, regelt für die Rolle redakteur der Block
 * danach (module/_basis/rechte.php); andere Rollen bleiben Sache des
 * Backends.
 *
 * Systemtemplates und die internen Templates der Repeater bleiben außen vor.
 */
$gast = wire()->roles->getGuestRole();
foreach (wire()->templates as $template) {
    if ($template->useRoles) continue;
    if ($template->flags & Template::flagSystem) continue;
    if (str_starts_with($template->name, 'repeater_')) continue;

    // Rechte, die die Seiten bisher geerbt haben; ohne Seite nur Lesen für alle
    $seite = wire()->pages->get("template={$template->name}, include=all");
    $vorbild = $seite->id ? $seite->getAccessTemplate() : null;

    $template->useRoles = 1;
    if ($vorbild && $vorbild->id !== $template->id) {
        // als ID-Liste: sonst teilten sich beide Templates dieselbe PageArray
        $template->setRoles($vorbild->roles->explode('id'), 'view');
        $template->setRoles($vorbild->editRoles, 'edit');
        $template->setRoles($vorbild->createRoles, 'create');
        $template->setRoles($vorbild->addRoles, 'add');
        $template->rolesPermissions = $vorbild->rolesPermissions;
    }
    // Die Website bleibt öffentlich
    if (!$template->roles->has($gast)) $template->addRole($gast, 'view');

    $template->save();
    $rm->log("Berechtigung verwalten eingeschaltet: {$template->name}" . ($vorbild ? " (Rechte von {$vorbild->name})" : ''));
}

/**
 * Die Rolle redakteur, ihre Berechtigungen und Rechte je Template
 */
require $this->wire->config->paths->templates . 'module/_basis/rechte.php';


/**
 * Felder entfernter Bausteine löschen
 *
 * Fehlt ein Modulordner, nimmt aufraeumenMatrix() oben nur den Matrix-
 * Typ weg — seine Felder blieben in der Datenbank stehen. Wer einen
 * Baustein entfernt, trägt dessen Felder hier ein; sie werden dann
 * gelöscht. Deshalb steht der Block am Ende: erst ohne den Typ, der sie
 * benutzt hat.
 *
 * Nur wo aufgeräumt werden darf (lokal, nicht live) und nur, wenn das Feld
 * keinen Inhalt trägt — sonst bleibt es stehen, und das Log sagt Bescheid.
 * Gezielt aus den Feldgruppen genommen, die es haben: $rm->deleteField()
 * würde jede Feldgruppe des Projekts neu speichern.
 *
 * Reihenfolge: zuerst ein Repeater (er nimmt sein Template mit), dann die
 * Felder, die nur in diesem Template standen.
 */
/**
 * Templates entfernter Bausteine löschen
 *
 * Wie bei den Feldern: Einen Modulordner zu löschen nimmt dessen Templates
 * nicht mit. Wer einen Baustein mit eigenen Templates entfernt, trägt sie
 * hier ein. Sie werden nur gelöscht, wenn keine Seite mehr dieses Template
 * benutzt — sonst bleiben sie stehen, und das Log sagt Bescheid.
 *
 * Steht VOR den Feldern: Felder, die nur in einem dieser Templates
 * hingen, lassen sich erst danach löschen — also auch in
 * $entfernteFelder unten eintragen.
 */
if (darfAufraeumen()) {
    $entfernteTemplates = [
        // Beispiel: 'news-item', 'news-overview',
    ];

    foreach ($entfernteTemplates as $name) {
        $template = wire()->templates->get($name);
        if (!$template) continue;

        $seiten = (int) wire()->pages->count("template={$name}, include=all");
        if ($seiten > 0) {
            $rm->log("Template $name behalten: $seiten Seite(n) benutzen es.");
            continue;
        }

        $feldgruppe = $template->fieldgroup;
        wire()->templates->delete($template);
        if ($feldgruppe && !$feldgruppe->getTemplates()->count()) {
            wire()->fieldgroups->delete($feldgruppe);
        }
        $rm->log("Template $name entfernt (Baustein entfernt).");
    }
}

if (darfAufraeumen()) {
    $entfernteFelder = [
        // Beispiel: 'leistungen', 'leistungen_label', 'leistungen_body',
    ];

    foreach ($entfernteFelder as $name) {
        $feld = wire()->fields->get($name);
        if (!$feld) continue;

        // Inhalt? Beim Repeater zählt die Anzahl der Einträge, sonst
        // jeder nicht leere Wert.
        $spalte = ($feld->type instanceof FieldtypeRepeater) ? 'count' : 'data';
        $inhalt = 0;
        try {
            $inhalt = (int) wire()->database
                ->query("SELECT COUNT(*) FROM `field_{$name}` WHERE `{$spalte}` <> '' AND `{$spalte}` <> '0'")
                ->fetchColumn();
        } catch (\Exception $e) {
            // keine Tabelle: nichts zu verlieren
        }

        if ($inhalt > 0) {
            $rm->log("Feld $name behalten: $inhalt Einträge mit Inhalt.");
            continue;
        }

        foreach (wire()->fieldgroups as $gruppe) {
            if (!$gruppe->hasField($feld)) continue;
            $gruppe->remove($feld);
            $gruppe->save();
        }
        wire()->fields->delete($feld);
        $rm->log("Feld $name entfernt (Baustein entfernt).");
    }
}

/**
 * Startinhalte und Beispiele: Text der 404-Seite, die Testseite /tests/
 * und Beispiel-Einträge für die Listen. Ganz am Ende, wenn alle Felder
 * und Typen stehen. Siehe dort.
 */
require $this->wire->config->paths->templates . 'module/_basis/beispiele.php';

/**
 * Ausgabeformatierung wiederherstellen
 *
 * Migrationen schalten Seiten zum Bearbeiten auf of(false). Läuft die
 * Migration in einem Aufruf der Website (erster Aufruf nach dem Hochladen
 * geänderter Dateien), rendert dieselbe Anfrage danach mit diesen Seiten
 * weiter: Bildfelder liefern dann Pageimages statt Pageimage, Texte kommen
 * unformatiert — Fehler wie "Pageimages::size does not exist". Deshalb im
 * Frontend den Seiten-Cache leeren und die bekannten Seiten zurückstellen.
 */
$istAdmin = strpos((string) wire()->config->requestPath(), (string) wire()->config->urls->admin) === 0;
if (!$istAdmin) {
    wire()->pages->uncacheAll();
    foreach ([wire()->page, wire()->pages->get(1), wire()->pages->get('template=settings, include=all')] as $p) {
        if ($p && $p->id) $p->of(true);
    }
}
