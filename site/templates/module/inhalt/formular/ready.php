<?php

namespace ProcessWire;

/**
 * Baustein "Formular" — Hooks für FormBuilder
 *
 * Wird von site/ready.php über den Platz "ready" eingebunden: Hooks
 * gehören nicht in Template-Dateien, weil FormBuilder ein Formular unter
 * Umständen ohne Seiten-Rendering verarbeitet. Ordner weg, Hooks weg.
 */


/**
 * Verlinkt im Einverständnis-Häkchen ein Wort auf die Datenschutzseite —
 * Feldname und Wort stehen in konfiguration.php.
 *
 * Gesucht wird die Seite über ihren Namen, nicht über die ID: die ID ist
 * in jedem Projekt eine andere, und eine nicht gefundene Seite liefert
 * stillschweigend eine NullPage. Wird sie nicht gefunden, bleibt der Text
 * unverlinkt.
 *
 * Vorher suchte der Hook ein Feld "privacy_policy" mit dem Wort
 * "Datenschutzerklaerung" — im Kit heißt das Feld "datenschutz", der Link
 * entstand also nie. Und target=‘_blank‘ stand mit typografischen
 * Anführungszeichen da: kein gültiges Attribut, der Link hätte im selben
 * Fenster geöffnet und das ausgefüllte Formular wäre weg gewesen.
 */
$formular_konfig = bausteinKonfiguration('formular');


/**
 * Auswahl des Formulars im Editor
 *
 * formular_id ist ein Integer-Feld. Im Editor wird daraus ein Select mit
 * allen Formularen, die es in FormBuilder gerade gibt — gelesen bei jedem
 * Öffnen, deshalb ohne Migrationslauf aktuell. Gespeichert wird weiter
 * die Zahl.
 *
 * Name, Beschriftung und Layout kommen vom ursprünglichen Inputfield:
 * In der Matrix hängt RepeaterMatrix dem Namen später ein Suffix an, und
 * Spaltenbreite oder Bedingungen aus dem Backend sollen erhalten bleiben.
 *
 * Nur im Admin registriert, das Frontend braucht den Hook nicht.
 */
if (wire('page') && wire('page')->template == 'admin') {
    $wire->addHookAfter('Field(name=formular_id)::getInputfield', function ($event) {
        $forms = $event->wire('forms');
        if (!$forms) return;

        $alt = $event->return;
        $f   = $event->wire('modules')->get('InputfieldSelect');
        $f->attr('name', $alt->attr('name'));
        foreach (['label', 'description', 'notes', 'icon', 'columnWidth', 'collapsed', 'required', 'requiredIf', 'showIf'] as $key) {
            $f->set($key, $alt->get($key));
        }
        foreach ($forms->getFormNames() as $id => $name) {
            $f->addOption((int) $id, $name);
        }
        $f->attr('value', (int) $alt->attr('value'));
        $event->return = $f;
    });
}

$wire->addHookAfter('InputfieldCheckbox::render', function ($event) use ($formular_konfig) {
    $field = $event->object;
    $wort  = $formular_konfig['datenschutz-wort'] ?? '';
    if ($wort === '' || $field->name !== ($formular_konfig['datenschutz-feld'] ?? 'datenschutz')) return;

    $datenschutz = wire('pages')->get('name=datenschutz, include=all');
    if (!$datenschutz->id) return; // Seite nicht gefunden: Text unverlinkt lassen

    $link = '<a href="' . $datenschutz->url . '" target="_blank" rel="noopener">' . $wort . '</a>';
    $pos  = strpos($event->return, $wort);
    if ($pos === false) return;
    $event->return = substr_replace($event->return, $link, $pos, strlen($wort));
});


/**
 * Nach einem fehlgeschlagenen Versand zum Formular springen
 *
 * Ohne das landet man nach dem Absenden wieder am Seitenanfang und sieht
 * die Fehlermeldung nicht — bei einem Formular weit unten auf der Seite
 * wirkt es, als sei nichts passiert.
 *
 * Gespeichert wird der Formularname: Auf einer Seite können mehrere
 * Formulare stehen, und springen soll nur das mit dem Fehler. Ausgelesen
 * wird er in render.php. Die Session ist nötig, weil der Hook früher
 * feuert als die Stelle, die das Ergebnis braucht.
 */
$wire->addHookBefore('FormBuilderProcessor::formSubmitError', function ($event) {
    $form = $event->arguments(0);
    wire('session')->set('jumpToForm', $form->name);
});
