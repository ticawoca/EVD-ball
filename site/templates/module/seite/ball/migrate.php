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
    'label'        => 'Hinweis zur Gästeliste',
    'icon'         => 'list-ul',
    'tags'         => 'Ball',
    'columnWidth'  => 50,
    'rows'         => 3,
    'defaultValue' => 'Es werden keine Eintrittskarten versendet. Nach Zahlungseingang stehen Sie auf der Gästeliste – bitte melden Sie sich am Abend einfach am Empfang.',
    'notes'        => 'Steht in beiden E-Mails. Leer lassen, wenn es doch Karten gibt.',
]);

$rm->addFieldsToTemplate([
    'ball_tab', 'ball_modus', 'ball_plaetze', 'ball_knapp', 'ball_schluss',
    'ball_empfaenger', 'ball_iban', 'ball_antwort', 'ball_gaesteliste', 'ball_tab_END',
], 'settings');


/* ---------------------------------------------------------------------
 * Texte nach der Vorlage vom 08.12.2026
 *
 * Einmal und nur lokal (wie die Beispiele): danach gelten die Texte im
 * Backend. Gemerkt an der Startseite (meta "ball-texte").
 * ------------------------------------------------------------------ */

$startseite = wire()->pages->get(1);
if (darfAufraeumen() && $startseite->id && (int) $startseite->meta('ball-texte') < 2 && $startseite->hasField('matrix')) {
    $schritte = [
        ['Anmelden', 'Der Eintritt beträgt 40 € pro Person, zzgl. Speisen und Getränke à la carte. Da die Plätze begrenzt sind, empfehlen wir eine frühzeitige Anmeldung – für sich und bis zu sieben Begleitpersonen.'],
        ['Überweisen', 'Bitte überweisen Sie den Teilnahmebeitrag innerhalb einer Woche nach Ihrer Anmeldung. Die Bankverbindung steht unten und in der E-Mail, die Sie nach der Anmeldung erhalten.'],
        ['Auf der Gästeliste', 'Nach Eingang Ihrer Zahlung erhalten Sie in der darauffolgenden Woche eine Bestätigung per E-Mail. Eintrittskarten gibt es nicht: Ihr Name steht auf der Gästeliste, melden Sie sich am Abend einfach am Empfang.'],
    ];
    $startseite->of(false);
    foreach ($startseite->matrix as $element) {
        $element->of(false);
        if ($element->type === 'matrix_schritte') {
            $element->textarea_headline = 'Eintritt und Anmeldung';
            $i = 0;
            foreach ($element->schritte as $zeile) {
                if (!isset($schritte[$i])) break;
                $zeile->of(false);
                $zeile->schritt_titel = $schritte[$i][0];
                $zeile->schritt_text  = $schritte[$i][1];
                $zeile->save();
                $i++;
            }
        } elseif ($element->type === 'matrix_band') {
            $element->band_text = '<p>Für die musikalische Unterhaltung sorgt die bekannte Band Cagey Strings mit ihrem abwechslungsreichen Repertoire beliebter Tanz- und Partyklassiker – von Rock’n’Roll über Rock-Klassiker bis zu den Hits, bei denen niemand sitzen bleibt.</p>'
                . '<ul><li>Marinus Christof – Gitarre und Gesang</li><li>Oliver Frank – Keyboard und Gesang</li><li>Michael Peyerl – Bass, Saxofon und Gesang</li><li>Thomas Dessau – Schlagzeug und Gesang</li></ul>';
            $element->band_label = 'Mehr über die Band';
        } elseif ($element->type === 'matrix_tanzkarte') {
            $element->tanzkarte_text = '<p>Das Ev.-Luth. Dekanat Freising lädt herzlich zum Dekanatsball ein. Freuen Sie sich auf einen festlichen Galaabend mit Tanz, guten Gesprächen und musikalischer Unterhaltung in besonderem Ambiente.</p>'
                . '<p>Eingeladen sind alle – aus den Gemeinden des Dekanats, ihre Familien, Freundinnen und Freunde. Ob Sie seit Jahren tanzen oder lieber zuschauen: Wir freuen uns auf Sie.</p>'
                . '<p>Wir bitten um festliche Abendgarderobe.</p>';
        } else {
            continue;
        }
        $element->save();
    }
    $startseite->meta('ball-texte', 2);
    $rm->log('Ball: Texte nach der Vorlage vom 08.12.2026 eingespielt');
}


/* ---------------------------------------------------------------------
 * Formular "anmeldung" nachziehen (Stand 08.12.2026)
 *
 * Die JSON-Datei gilt nur für ein neu angelegtes Formular. Ein schon
 * vorhandenes bekommt die Änderungen hier, einmal (meta "ball-formular"):
 * Platzhalter für die schwebenden Beschriftungen, ohne „(freiwillig)“,
 * E-Mail und Telefon nebeneinander, Hinweis zum Tischwunsch, Link zur
 * Datenschutzerklärung im Text statt darunter.
 * ------------------------------------------------------------------ */

$forms = wire('forms');
$startseite = wire()->pages->get(1);
if ($forms && $forms->isForm('anmeldung') && $startseite->id && (int) $startseite->meta('ball-formular') < 2) {
    $form = $forms->load('anmeldung');
    $setzen = function (string $name, array $werte) use ($form) {
        $f = $form->getFieldByName($name);
        if ($f) foreach ($werte as $k => $v) $f->set($k, $v);
    };
    $setzen('vorname',  ['placeholder' => 'Vorname']);
    $setzen('nachname', ['placeholder' => 'Nachname']);
    $setzen('email',    ['placeholder' => 'E-Mail-Adresse', 'columnWidth' => 50]);
    $setzen('telefon',  ['label' => 'Telefon', 'placeholder' => 'Telefon', 'columnWidth' => 50]);
    $setzen('gemeinde', ['label' => 'Kirchengemeinde', 'columnWidth' => 100]);
    for ($i = 2; $i <= 8; $i++) $setzen("person_$i", ['placeholder' => "Vor- und Nachname der $i. Person"]);
    $setzen('tischwunsch', ['label' => 'Tischwunsch', 'placeholder' => 'Tischwunsch', 'notes' => 'Tischwünsche berücksichtigen wir, soweit es die Plätze erlauben.']);
    $setzen('bemerkung',   ['label' => 'Bemerkung', 'placeholder' => 'Bemerkung']);
    $setzen('datenschutz', [
        'label' => 'Ich bin einverstanden, dass meine Angaben und die meiner Begleitpersonen zur Organisation des Balls gespeichert werden. Mehr dazu in der Datenschutzerklärung.',
        'notes' => '',
    ]);
    $form->save();
    $startseite->meta('ball-formular', 2);
    $rm->log('Ball: Formular anmeldung nachgezogen');
}


/* ---------------------------------------------------------------------
 * Namen der Begleitpersonen als Pflichtfelder (Stand 08.12.2026, abends)
 *
 * requiredIf ("anzahl>=n") wertet ProcessWire nur aus, wenn das Feld
 * zugleich als Pflichtfeld markiert ist (InputfieldWrapper). Ohne das
 * HTML-Attribut required: Ausgeblendete Felder dürfen leer bleiben.
 * ------------------------------------------------------------------ */

if ($forms && $forms->isForm('anmeldung') && $startseite->id && (int) $startseite->meta('ball-formular') < 3) {
    $form = $forms->load('anmeldung');
    for ($i = 2; $i <= 8; $i++) {
        $f = $form->getFieldByName("person_$i");
        if (!$f) continue;
        $f->set('required', 1);
        $f->set('requiredIf', "anzahl>=$i");
        $f->set('requiredAttr', 0);
    }
    $form->save();
    $startseite->meta('ball-formular', 3);
    $rm->log('Ball: Namen der Begleitpersonen als Pflichtfelder');
}
