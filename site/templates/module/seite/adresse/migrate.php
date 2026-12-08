<?php

namespace ProcessWire;

/**
 * Baustein "Adress-Daten"
 *
 * Kein Matrix-Typ und kein fester Platz im Seitenaufbau, sondern ein
 * Datenbehälter: eine versteckte Seite, deren Inhalt im Footer und in
 * den Metadaten landet.
 *
 * Welche Angaben es gibt, entscheidet konfiguration.php.
 *
 * @var RockMigrations $rm
 */

$katalog       = require __DIR__ . '/katalog.php';
$konfiguration = require __DIR__ . '/konfiguration.php';

/**
 * Darf diese Migration etwas entfernen?
 *
 * Anlegen und Aktualisieren ist immer erlaubt. Entfernen — ein
 * Combo-Unterfeld, die Öffnungszeiten, ein Hanna-Code — löscht die
 * eingetragenen Inhalte gleich mit und steht deshalb hinter einem
 * Schalter.
 *
 * Die Entscheidung fällt zentral in site/migrate.php: nur mit
 * $config->rmAufraeumen = true; in der lokalen config.php.
 */
$darfAufraeumen = darfAufraeumen();


/**
 * Baut die Unterfelder eines Combos aus dem Katalog zusammen — in der
 * Reihenfolge, in der sie in konfiguration.php stehen.
 */
$unterfelder = function (array $auswahl, array $angebot): array {
    $felder = [];
    foreach ($auswahl as $name) {
        if (!isset($angebot[$name])) {
            throw new WireException("Adress-Modul: '$name' steht nicht im katalog.php");
        }
        $felder[$name] = array_merge($angebot[$name], ['columnWidth' => 100]);
    }
    return $felder;
};

// Das Aufraeumen der Combo-Unterfelder steht in _basis: Das CTA-Modul
// stellt dieselbe Frage an dasselbe Feldtyp-Verhalten.
$aufraeumen = require __DIR__ . '/../../_basis/combo-aufraeumen.php';

// Neue Unterfelder auf frische Plätze, sonst überschreibt RockMigrations
// gelöschte (siehe _basis/combo-plaetze.php). Je Feld vor createField().
$plaetze = require __DIR__ . '/../../_basis/combo-plaetze.php';
$plaetze('address', $konfiguration['adresse']);
$plaetze('contact', $konfiguration['kontakt']);


/* ---------------------------------------------------------------------
 * Die drei Combo-Felder
 * ------------------------------------------------------------------ */

$rm->createField('address', 'FieldtypeCombo', [
    'tags'        => 'Einstellungen',
    'label'       => 'Adresse',
    'icon'        => 'home',
    'comboFields' => $unterfelder($konfiguration['adresse'], $katalog['adresse']),
]);

$rm->createField('contact', 'FieldtypeCombo', [
    'tags'        => 'Einstellungen',
    'label'       => 'Kontakt',
    'icon'        => 'phone',
    'comboFields' => $unterfelder($konfiguration['kontakt'], $katalog['kontakt']),
]);

// Social Media: im Katalog steht je Netzwerk der Feldname, der Typ ist
// immer URL.
$social = [];
foreach ($konfiguration['socialmedia'] as $name) {
    if (!isset($katalog['socialmedia'][$name])) {
        throw new WireException("Adress-Modul: Netzwerk '$name' steht nicht im katalog.php");
    }
    $n = $katalog['socialmedia'][$name];
    $social[$n['feld']] = [
        'type'        => 'URL',
        'label'       => $n['titel'] . '-URL',
        'columnWidth' => 100,
    ];
}

// Ohne Netzwerke in konfiguration.php gar kein Feld — ein leeres Combo
// stünde sonst als leerer Kasten im Backend
if ($social) {
    $plaetze('socialmedia', array_keys($social));
    $rm->createField('socialmedia', 'FieldtypeCombo', [
        'tags'        => 'Einstellungen',
        'label'       => 'Social Media',
        'icon'        => 'share-alt',
        'comboFields' => $social,
    ]);
    $aufraeumen('socialmedia', array_keys($social));
}

$aufraeumen('address', $konfiguration['adresse']);
$aufraeumen('contact', $konfiguration['kontakt']);


/* ---------------------------------------------------------------------
 * Öffnungszeiten — nur wenn das Projekt sie braucht
 * ------------------------------------------------------------------ */

$felder = $social ? ['title', 'address', 'contact', 'socialmedia'] : ['title', 'address', 'contact'];

if ($konfiguration['oeffnungszeiten']) {
    $rm->createField('tage', 'FieldtypeText', ['label' => 'Tage', 'tags' => 'Einstellungen']);
    $rm->createField('zeiten', 'FieldtypeText', ['label' => 'Zeiten', 'tags' => 'Einstellungen']);

    $rm->createField('oeffnungszeiten', 'FieldtypeRepeater', [
        'tags'          => 'Einstellungen',
        'label'           => 'Öffnungszeiten',
        'icon'            => 'calendar',
        'repeaterTitle'   => '#n: {tage} {zeiten}',
        'fields'          => ['tage', 'zeiten'],
    ]);

    // vor die Combos, wie bisher
    array_splice($felder, 1, 0, 'oeffnungszeiten');

} elseif ($darfAufraeumen && wire()->fields->get('oeffnungszeiten')) {
    // Abgewählt: vom Template nehmen, damit es im Backend verschwindet.
    // Das Feld selbst bleibt bestehen — es zu löschen würde die
    // eingetragenen Zeiten mitnehmen, und das ist eine Entscheidung, die
    // niemand nebenbei per Konfigurationszeile treffen sollte.
    $rm->removeFieldFromTemplate('oeffnungszeiten', 'settings-address');
}


/* ---------------------------------------------------------------------
 * Behälter und Seite
 * ------------------------------------------------------------------ */

/**
 * Adresse, Kontakt und Social Media im Backend nebeneinander, je ein
 * Drittel — ohne Social Media je die Hälfte. Das ist nur die Spaltenbreite im Template (Kontext) — an den
 * Feldern und den Inhalten ändert sich nichts. Die übrigen Felder
 * (Titel, Öffnungszeiten, ...) bleiben voll breit.
 */
$nebeneinander = ['address', 'contact', 'socialmedia'];
$felder = array_combine($felder, array_map(
    fn($name) => in_array($name, $nebeneinander) ? ['columnWidth' => $social ? 33 : 50] : [],
    $felder
));

$rm->createTemplate('settings-address', [
    'label'      => 'Adress-Daten',
    'tags'       => 'System',
    'noParents'  => 1,
    'noChildren' => 1,
    'fields'     => $felder,
]);

if (!wire()->pages->get("template=settings-address, include=all")->id) {
    $rm->createPage(
        template: 'settings-address',
        parent: '/',
        name: 'adress-daten',
        title: 'Adress-Daten',
        status: ['hidden'],
    );
}


/* ---------------------------------------------------------------------
 * Hanna-Codes
 *
 * Fünf Codes setzen Adressangaben in Fließtexte. Sie gehören zu diesem
 * Modul: Ohne das Modul gibt es die Daten nicht. [[fax]] gibt es nur mit
 * dem Feld — ein Code, der ins Leere greift, ist schlimmer als keiner.
 * [[email]] und [[phone]] dagegen immer: Sie nehmen auch eine eigene
 * Adresse bzw. Nummer (address="…", number="…"). Ohne die und ohne
 * Eintrag in den Adress-Daten geben sie nichts aus.
 *
 * Entfernt wird über hannaEntfernen() in site/migrate.php: Steht der
 * Code noch in einem Text, nennt ein Hinweis die Seiten.
 *
 * Alle holten die Seite bisher über die feste ID 1186. Jetzt über das
 * Template, wie überall sonst im Kit.
 * ------------------------------------------------------------------ */

if (wire()->modules->isInstalled('TextformatterHannaCode')) {

    /**
     * Setzt den Code, wenn das Unterfeld konfiguriert ist — sonst weg.
     * Alle nicht verbrauchend: Steht einer allein in "<p>[[phone]]</p>",
     * bleibt das <p> (hannaSetzen() in site/migrate.php).
     */
    $hannaJeFeld = function (string $name, string $unterfeld, string $gruppe, string $code, array $attribute = [])
        use ($konfiguration, $rm) {
        if (in_array($unterfeld, $konfiguration[$gruppe], true)) hannaSetzen($name, $code, $attribute);
        else hannaEntfernen($rm, $name);
    };


    // [[address]] — Firmenname, Straße, Ort
    hannaSetzen('address', <<<'CODE'
<?php
$adresse = $pages->get("template=settings-address, include=all");
if ($adresse->id) {
    if ($adresse->address->company) echo "<strong>" . $adresse->address->company . "</strong><br>";
    if ($adresse->address->street)  echo $adresse->address->street . "<br>";
    if ($adresse->address->city)    echo $adresse->address->city;
}
?>
CODE);


    // [[oeffnungszeiten]]
    if ($konfiguration['oeffnungszeiten']) {
        hannaSetzen('oeffnungszeiten', <<<'CODE'
<?php
$adresse = $pages->get("template=settings-address, include=all");
if ($adresse->id && $adresse->oeffnungszeiten && $adresse->oeffnungszeiten->count()) { ?>
<div class="oeffnungszeiten" aria-label="Öffnungszeiten">
<?php foreach ($adresse->oeffnungszeiten as $offen) {
    echo "<div>" . $offen->tage . "</div>";
    echo "<div>" . $offen->zeiten . "</div>";
} ?>
</div>
<?php } ?>
CODE);
    } else {
        hannaEntfernen($rm, 'oeffnungszeiten');
    }


    /**
     * [[email]] — verlinkte, gegen Sammelroboter geschützte Adresse
     *
     * Die Attribute sind jetzt mit hc_attr deklariert. Vorher prüfte der
     * Code $address und $label, ohne sie zu deklarieren — in PHP 8 gibt
     * das eine Warnung wegen undefinierter Variablen, sobald der Code
     * ohne Attribute benutzt wird.
     *
     * email() steht in _basis/funktionen.php und ist immer geladen.
     */
    hannaSetzen('email', <<<'CODE'
<?php
$adresse = $pages->get("template=settings-address, include=all");
$set_address = $address ?: ($adresse->id ? $adresse->contact->email : '');
if (!$set_address) return;

$set_label = $label ?: $set_address;

// email() verschleiert die Adresse gegen Sammelroboter
echo email($set_address, $class, $set_label);
?>
CODE, ['address' => '', 'label' => '', 'class' => '']);


    /**
     * [[phone]] — verlinkte Telefonnummer
     *
     * Über phone() aus _basis/funktionen.php wie [[email]] über email():
     * ein Link mit aria-label, an einer Stelle gebaut.
     */
    hannaSetzen('phone', <<<'CODE'
<?php
$adresse = $pages->get("template=settings-address, include=all");
$telnumber = $number ?: ($adresse->id ? $adresse->contact->phone : '');
if (!$telnumber) return;

echo phone($telnumber);
?>
CODE, ['number' => '']);


    // [[fax]] — reine Ausgabe der Faxnummer
    $hannaJeFeld('fax', 'fax', 'kontakt', <<<'CODE'
<?php
$adresse = $pages->get("template=settings-address, include=all");
if ($adresse->id) echo $adresse->contact->fax;
?>
CODE);
}
