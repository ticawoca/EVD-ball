<?php

namespace ProcessWire;

/**
 * Baustein "Ball" — Einstellungen im Backend
 *
 * Ein eigener Reiter „Ball“ auf der Einstellungsseite (Template
 * settings). Was hier steht, liest ready.php über ballEinstellung().
 *
 * @var RockMigrations $rm
 */

$rm->createField('ball_tab', 'FieldtypeFieldsetTabOpen', [
    'label' => 'Ball',
    'icon'  => 'star',
    'tags'  => 'Ball',
]);
$rm->setFieldData('ball_tab_END', ['tags' => 'Ball']);

$rm->createField('ball_modus', 'FieldtypeOptions', [
    'label'       => 'Zustand der Seite',
    'icon'        => 'toggle-on',
    'tags'        => 'Ball',
    'inputfieldClass' => 'InputfieldRadios',
    'required'    => 1,
    'defaultValue' => 1,
    'options'     => [
        1 => 'automatisch|Automatisch – nach freien Plätzen und Anmeldeschluss',
        2 => 'geschlossen|Anmeldung geschlossen',
        3 => 'danach|Nach dem Ball – Dankeschön und Fotos',
    ],
    'notes'       => '„Automatisch“: Anmeldung offen, ab dem Schwellenwert „Nur noch wenige Plätze“, wenn alle vergeben sind Warteliste, nach dem Anmeldeschluss geschlossen.',
]);

$rm->createField('ball_plaetze', 'FieldtypeInteger', [
    'label'       => 'Plätze insgesamt',
    'icon'        => 'users',
    'tags'        => 'Ball',
    'columnWidth' => 33,
    'min'         => 0,
    'notes'       => 'Leer oder 0: keine Begrenzung, es gibt keine Warteliste.',
]);

$rm->createField('ball_knapp', 'FieldtypeInteger', [
    'label'        => '„Nur noch wenige Plätze“ ab',
    'icon'         => 'exclamation',
    'tags'         => 'Ball',
    'columnWidth'  => 33,
    'min'          => 0,
    'defaultValue' => 20,
    'notes'        => 'Freie Plätze, ab denen der Hinweis erscheint.',
]);

$rm->createField('ball_schluss', 'FieldtypeDatetime', [
    'label'        => 'Anmeldeschluss',
    'icon'         => 'calendar',
    'tags'         => 'Ball',
    'columnWidth'  => 34,
    'dateInputFormat' => 'd.m.Y',
    'datepicker'   => 3,
    'notes'        => 'Bis einschließlich dieses Tages. Leer: kein Anmeldeschluss.',
]);

$rm->createField('ball_preis', 'FieldtypeInteger', [
    'label'        => 'Eintritt pro Person (€)',
    'icon'         => 'eur',
    'tags'         => 'Ball',
    'columnWidth'  => 33,
    'min'          => 0,
    'defaultValue' => 45,
    'notes'        => 'Gilt für Formular, E-Mails und GiroCode. In Texten mit dem Hanna-Code [[preis]] einsetzen, dann ändert er sich überall mit.',
]);

$rm->createField('ball_empfaenger', textFeldtyp('FieldtypeText'), [
    'label'        => 'Kontoinhaber',
    'icon'         => 'bank',
    'tags'         => 'Ball',
    'columnWidth'  => 50,
    'defaultValue' => 'Dekanat Freising',
]);

$rm->createField('ball_iban', textFeldtyp('FieldtypeText'), [
    'label'       => 'IBAN',
    'icon'        => 'credit-card',
    'tags'        => 'Ball',
    'columnWidth' => 50,
    'notes'       => 'Mit oder ohne Leerzeichen. Steht in der E-Mail an die Gäste und im GiroCode.',
]);

$rm->createField('ball_antwort', 'FieldtypeEmail', [
    'label'        => 'Antwort-Adresse der E-Mails',
    'icon'         => 'reply',
    'tags'         => 'Ball',
    'columnWidth'  => 50,
    'defaultValue' => 'dekanat.freising@elkb.de',
    'notes'        => 'Wohin Gäste antworten, wenn sie auf eine E-Mail des Balls antworten.',
]);

$rm->createField('ball_gaesteliste', textFeldtyp('FieldtypeTextarea'), [
    'label'        => 'Hinweis in den E-Mails: Gästeliste statt Eintrittskarten',
    'icon'         => 'list-ul',
    'tags'         => 'Ball',
    'columnWidth'  => 50,
    'rows'         => 3,
    'defaultValue' => 'Es werden keine Eintrittskarten versendet. Nach Zahlungseingang stehen Sie auf der Gästeliste – bitte melden Sie sich am Abend einfach am Empfang.',
    'notes'        => 'Steht in beiden E-Mails. Leer lassen, wenn es doch Karten gibt.',
]);

$rm->createField('ball_einlass', textFeldtyp('FieldtypeText'), [
    'label'       => 'Einlass',
    'icon'        => 'clock-o',
    'tags'        => 'Ball',
    'columnWidth' => 50,
    'placeholder' => '18.30 Uhr',
    'notes'       => 'Mit „Uhr“, z. B. 18.30 Uhr. In Texten mit dem Hanna-Code [[einlass]] einsetzen.',
]);

$rm->createField('ball_beginn', textFeldtyp('FieldtypeText'), [
    'label'       => 'Beginn',
    'icon'        => 'clock-o',
    'tags'        => 'Ball',
    'columnWidth' => 50,
    'placeholder' => '19.30 Uhr',
    'notes'       => 'Mit „Uhr“, z. B. 19.30 Uhr. In Texten mit dem Hanna-Code [[beginn]] einsetzen. Beide Zeiten stehen auch in den E-Mails.',
]);

$rm->addFieldsToTemplate([
    'ball_tab', 'ball_modus', 'ball_preis', 'ball_einlass', 'ball_beginn', 'ball_plaetze', 'ball_knapp', 'ball_schluss',
    'ball_empfaenger', 'ball_iban', 'ball_antwort', 'ball_gaesteliste', 'ball_tab_END',
], 'settings');


/* ---------------------------------------------------------------------
 * Hanna-Codes aus den Einstellungen (Reiter Ball)
 *
 *   [[preis]]    Eintritt pro Person, z. B. „45 €“
 *   [[einlass]]  Einlass, z. B. „18.30 Uhr“
 *   [[beginn]]   Beginn, z. B. „19.30 Uhr“
 *
 * Felder mit Hanna-Formatierer: Fließtext, FAQ, Eckdaten, Schritte,
 * Ballhero (Titel, Datum).
 * ------------------------------------------------------------------ */

hannaSetzen('preis', 'echo function_exists("ballEuro") ? ballEuro(ballPreis()) : "";');
hannaSetzen('einlass', 'echo function_exists("ballEinstellung") ? wire("sanitizer")->entities(trim((string) ballEinstellung("ball_einlass"))) : "";');
hannaSetzen('beginn', 'echo function_exists("ballEinstellung") ? wire("sanitizer")->entities(trim((string) ballEinstellung("ball_beginn"))) : "";');


/* ---------------------------------------------------------------------
 * Nur das Formular "anmeldung": die Kit-Formulare "contact" und
 * "testformular" entfernen. Ihre Vorlagen (formular/formulare/*.json) sind
 * gelöscht, sonst legte die Migration sie jedes Mal neu an.
 * ------------------------------------------------------------------ */

$ballForms = wire()->modules->isInstalled('FormBuilder') ? wire()->modules->get('FormBuilder') : null;
if ($ballForms) {
    foreach (['contact', 'testformular'] as $name) {
        if (!$ballForms->isForm($name)) continue;
        $form = $ballForms->load($name);
        if ($form && $form->id) {
            $ballForms->delete($form);
            $rm->log("Ball: Formular $name entfernt");
        }
    }
}


/* ---------------------------------------------------------------------
 * Feld „Kirchengemeinde“ aus dem Formular entfernen (Stand 15.12.2026).
 * Vorhandene Einträge behalten ihren Wert. Einmal (meta "ball-formular" 6).
 * ------------------------------------------------------------------ */

$startseite = wire()->pages->get(1);
if ($ballForms && $ballForms->isForm('anmeldung') && (int) $startseite->meta('ball-formular') < 6) {
    $form = $ballForms->load('anmeldung');
    $feld = $form->getFieldByName('gemeinde');
    if ($feld && $feld->parent) {
        $feld->parent->remove($feld);
        $form->listFields = array_values(array_diff((array) $form->listFields, ['gemeinde']));
        $form->save();
        $rm->log('Ball: Feld Kirchengemeinde aus dem Formular entfernt');
    }
    $startseite->meta('ball-formular', 6);
}


/* ---------------------------------------------------------------------
 * Startwerte auf der Einstellungsseite
 *
 * defaultValue greift bei Textfeldern nicht, und eine schon vorhandene
 * Seite bekommt ihn ohnehin nicht. Deshalb hier: Jedes leere Feld bekommt
 * seinen Startwert, aber nur ein einziges Mal (gemerkt in meta
 * "ball-startwerte"). Wer ein Feld danach bewusst leert, z. B. den
 * Gästelisten-Hinweis, behält es leer.
 * ------------------------------------------------------------------ */

$ballEinstellungen = wire()->pages->get('template=settings, include=all');
if ($ballEinstellungen->id && $ballEinstellungen->hasField('ball_preis')) {
    $start = [
        'ball_preis'       => 45,
        'ball_einlass'     => '18.30 Uhr',
        'ball_beginn'      => '19.30 Uhr',
        'ball_knapp'       => 20,
        'ball_empfaenger'  => 'Dekanat Freising',
        'ball_antwort'     => 'dekanat.freising@elkb.de',
        'ball_gaesteliste' => 'Es werden keine Eintrittskarten versendet. Nach Zahlungseingang stehen Sie auf der Gästeliste – bitte melden Sie sich am Abend einfach am Empfang.',
    ];
    $ballEinstellungen->of(false);
    $geaendert = [];
    $schonGesetzt = (array) $ballEinstellungen->meta('ball-startwerte');
    foreach ($start as $feld => $wert) {
        if (in_array($feld, $schonGesetzt, true)) continue;
        $alt = $ballEinstellungen->getUnformatted($feld);
        // Mehrsprachige Felder liefern ein Objekt (LanguagesPageFieldValue),
        // nie '' — deshalb über den Text prüfen, nicht über den Typ.
        $leer = is_int($wert) ? !(int) (string) $alt : trim((string) $alt) === '';
        if ($leer) {
            $ballEinstellungen->set($feld, $wert);
            $geaendert[] = $feld;
        }
        $schonGesetzt[] = $feld;
    }
    $modus = $ballEinstellungen->getUnformatted('ball_modus');
    if (!$modus || !$modus->count()) {
        $ballEinstellungen->set('ball_modus', 1);
        $geaendert[] = 'ball_modus';
    }
    if ($geaendert) {
        $ballEinstellungen->save();
        $rm->log('Ball: Startwerte gesetzt (' . implode(', ', $geaendert) . ')');
    }
    $ballEinstellungen->meta('ball-startwerte', array_values(array_unique($schonGesetzt)));
}
