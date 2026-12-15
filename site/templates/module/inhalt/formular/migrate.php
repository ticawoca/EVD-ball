<?php

namespace ProcessWire;

/**
 * Baustein "Kontaktformular"
 *
 * Der Inhalt steht in FormBuilder, nicht in der Matrix. Das einzige Feld
 * hier ist die Auswahl, welches Formular ausgegeben wird.
 *
 * @var RockMigrations $rm
 */


/* ---------------------------------------------------------------------
 * Auswahl des Formulars
 *
 * Gespeichert wird die Formular-ID aus FormBuilder, eine einfache Zahl.
 * Die Auswahlliste baut ready.php (dieser Ordner) beim Öffnen des Editors
 * live aus FormBuilder: Ein im Backend neu angelegtes Formular steht
 * sofort zur Wahl, ohne Migrationslauf. Die ID bleibt gültig, wenn ein
 * Formular umbenannt wird.
 *
 * Ersetzt das frühere Options-Feld formular_name. Dessen Optionen wurden
 * nur bei einem Migrationslauf aus FormBuilder nachgezogen — auf dem
 * Server fehlte ein neu angelegtes Formular also lange in der Auswahl.
 * ------------------------------------------------------------------ */

$rm->createField('formular_id', 'FieldtypeInteger', [
    'label'       => 'Formular',
    'description' => 'Aus den in FormBuilder angelegten Formularen',
    'icon'        => 'envelope',
    'tags'        => 'Inhalt',
]);


/* ---------------------------------------------------------------------
 * Die Formulare (im Ball-Projekt nur noch "anmeldung")
 *
 * testformular hat jeden Feldtyp einmal, fürs Styling auf der Testseite;
 * es speichert nur, schickt keine Mails. Im Projekt löschen oder lassen.
 *
 * Jedes steht in formulare/<name>.json und kommt nur in FormBuilder, wenn
 * es dort noch kein Formular dieses Namens gibt: Was danach im Backend
 * geändert wird (Empfänger, Felder), bleibt. Der Empfänger ist bewusst
 * leer — je Projekt unter Setup > Formulare > contact > Aktionen eintragen.
 *
 * Neu exportieren: $forms->exportJSON('contact'), ohne Kundendaten.
 * ------------------------------------------------------------------ */

if (wire()->modules->isInstalled('FormBuilder')) {
    $forms = wire()->modules->get('FormBuilder');
    foreach (glob(__DIR__ . '/formulare/*.json') ?: [] as $pfad) {
        $name = basename($pfad, '.json');
        if (in_array($name, $forms->getFormNames(), true)) continue;
        $forms->addNew($name);
        $forms->importJSON($name, file_get_contents($pfad));
        $rm->log("Formular angelegt: $name");
    }
}


/* ---------------------------------------------------------------------
 * Matrix-Typ
 * ------------------------------------------------------------------ */

matrixTyp($rm, 'contentmatrix', 'content_formular', 60, [
    'label'  => 'Kontaktformular',
    'head'   => '{matrix_label} [• {matrix_summary}]',
    'fields' => ['formular_id' => []],
]);

