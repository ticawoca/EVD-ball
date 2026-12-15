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
            $element->tanzkarte_text = '<p>Das Evang.-Luth. Dekanat Freising lädt herzlich zum Dekanatsball ein. Freuen Sie sich auf einen festlichen Galaabend mit Tanz, guten Gesprächen und musikalischer Unterhaltung in besonderem Ambiente.</p>'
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


/* ---------------------------------------------------------------------
 * Preis als Hanna-Code [[preis]] und in die Texte (Stand 09.12.2026)
 *
 * Der Eintritt steht im Feld Einstellungen > Ball. In den Texten der
 * Seiten steht statt „40 €“ der Code [[preis]], einmal ersetzt (meta
 * "ball-texte" 3). Den Formatierer bringen Eckdaten und Schritte selbst mit
 * (deren migrate.php), hier nur als Rückfall.
 * ------------------------------------------------------------------ */

hannaSetzen('preis', 'echo function_exists("ballEuro") ? ballEuro(ballPreis()) : "";');
hannaSetzen('einlass', 'echo function_exists("ballEinstellung") ? wire("sanitizer")->entities(trim((string) ballEinstellung("ball_einlass"))) : "";');
hannaSetzen('beginn', 'echo function_exists("ballEinstellung") ? wire("sanitizer")->entities(trim((string) ballEinstellung("ball_beginn"))) : "";');
foreach (['eckdaten_wert', 'eckdaten_zusatz', 'schritt_text'] as $feldName) {
    $feld = wire()->fields->get($feldName);
    if ($feld && !in_array('TextformatterHannaCode', (array) $feld->textformatters, true)) {
        $feld->textformatters = array_merge((array) $feld->textformatters, ['TextformatterHannaCode']);
        $feld->save();
    }
}

if (!function_exists('ProcessWire\\ballPreisErsetzen')) {
    /** Ersetzt in allen Textfeldern einer Seite samt Repeatern „40 €“ durch [[preis]] */
    function ballPreisErsetzen(Page $seite): int
    {
        $anzahl = 0;
        $seite->of(false);
        foreach ($seite->template->fieldgroup as $feld) {
            $wert = $seite->getUnformatted($feld->name);
            if ($wert instanceof PageArray) {
                foreach ($wert as $kind) $anzahl += ballPreisErsetzen($kind);
            } elseif ($wert instanceof LanguagesPageFieldValue) {
                // Mehrsprachige Felder: jede Sprache für sich
                $muster = '/40(\\s|&nbsp;|\\x{00A0})?(€|Euro)/u';
                $treffer = false;
                foreach (wire()->languages as $sprache) {
                    $text = (string) $wert->getLanguageValue($sprache);
                    if (!preg_match($muster, $text)) continue;
                    $wert->setLanguageValue($sprache, preg_replace($muster, '[[preis]]', $text));
                    $treffer = true;
                }
                if ($treffer) { $seite->trackChange($feld->name); $anzahl++; }
            } elseif (is_string($wert) && preg_match('/40(\\s|&nbsp;|\\x{00A0})?(€|Euro)/u', $wert)) {
                $seite->set($feld->name, preg_replace('/40(\\s|&nbsp;|\\x{00A0})?(€|Euro)/u', '[[preis]]', $wert));
                $anzahl++;
            }
        }
        if ($anzahl) $seite->save();
        return $anzahl;
    }
}

if (darfAufraeumen() && (int) $startseite->meta('ball-texte') < 3) {
    $anzahl = ballPreisErsetzen($startseite);
    $anmeldung = wire()->pages->get('name=anmeldung, include=all');
    if ($anmeldung->id) $anzahl += ballPreisErsetzen($anmeldung);
    $startseite->meta('ball-texte', 3);
    $rm->log("Ball: Preis in $anzahl Text(en) durch [[preis]] ersetzt");
}

// Zweiter Lauf: Der erste übersah mehrsprachige Felder (09.12.2026).
// Dazu der Titel im Ballhero mit Trennhilfe: Dekanats[[shy]]ball
if (darfAufraeumen() && (int) $startseite->meta('ball-texte') < 5) {
    $anzahl = ballPreisErsetzen($startseite);
    $anmeldung = wire()->pages->get('name=anmeldung, include=all');
    if ($anmeldung->id) $anzahl += ballPreisErsetzen($anmeldung);
    $rm->log("Ball: Preis in $anzahl weiteren Text(en) durch [[preis]] ersetzt");

    foreach ($startseite->getUnformatted('matrix') ?: [] as $element) {
        if (!$element->hasField('ballhero_titel')) continue;
        $element->of(false);
        $titel = $element->getUnformatted('ballhero_titel');
        $neu = false;
        if ($titel instanceof LanguagesPageFieldValue) {
            foreach (wire()->languages as $sprache) {
                if (trim((string) $titel->getLanguageValue($sprache)) !== 'Dekanatsball') continue;
                $titel->setLanguageValue($sprache, 'Dekanats[[shy]]ball');
                $neu = true;
            }
            if ($neu) $element->trackChange('ballhero_titel');
        } elseif (trim((string) $titel) === 'Dekanatsball') {
            $element->set('ballhero_titel', 'Dekanats[[shy]]ball');
            $neu = true;
        }
        if ($neu) { $element->save(); $rm->log('Ball: Titel mit [[shy]] gesetzt'); }
    }
    $startseite->meta('ball-texte', 5);
}


/* ---------------------------------------------------------------------
 * Ohne Tischwunsch (Stand 09.12.2026): Es gibt keine Sitzordnung
 *
 * Feld "tischwunsch" und der Abschnitt „Wünsche“ fallen weg, die
 * Bemerkung rückt vor das Einverständnis. Die Frage nach dem gemeinsamen
 * Tisch verschwindet aus den häufigen Fragen. Einmal (meta "ball-formular" 4).
 * ------------------------------------------------------------------ */

if ($forms && $forms->isForm('anmeldung') && (int) $startseite->meta('ball-formular') < 4) {
    $form = $forms->load('anmeldung');
    $wuensche = $form->getFieldByName('wuensche');
    if ($wuensche && ($t = $form->getFieldByName('tischwunsch'))) $wuensche->remove($t);
    // add() hängt ans Ende und löst vom alten Elternteil: so entsteht die Reihenfolge
    foreach (['bemerkung', 'website', 'datenschutz', 'intern'] as $name) {
        $f = $form->getFieldByName($name);
        if ($f) $form->add($f);
    }
    if ($wuensche) $form->remove($wuensche);
    $form->save();
    $startseite->meta('ball-formular', 4);
    $rm->log('Ball: Tischwunsch aus dem Formular entfernt');
}

/* ---------------------------------------------------------------------
 * Einlass und Beginn aus den Einstellungen (Stand 15.12.2026)
 *
 * „ab 19 Uhr“ im Ballhero und „Beginn 19 Uhr“ in den Eckdaten werden zu
 * „Einlass [[einlass]], Beginn [[beginn]]“. Einmal (meta "ball-texte" 6),
 * auch online, nur diese beiden Wendungen.
 * ------------------------------------------------------------------ */

if (!function_exists('ProcessWire\\ballTextErsetzen')) {
    /** Ersetzt per Muster in allen Textfeldern einer Seite samt Repeatern und Sprachen */
    function ballTextErsetzen(Page $seite, string $muster, string $ersatz): int
    {
        $anzahl = 0;
        $seite->of(false);
        foreach ($seite->template->fieldgroup as $feld) {
            $wert = $seite->getUnformatted($feld->name);
            if ($wert instanceof PageArray) {
                foreach ($wert as $kind) $anzahl += ballTextErsetzen($kind, $muster, $ersatz);
            } elseif ($wert instanceof LanguagesPageFieldValue) {
                $treffer = false;
                foreach (wire()->languages as $sprache) {
                    $text = (string) $wert->getLanguageValue($sprache);
                    if (!preg_match($muster, $text)) continue;
                    $wert->setLanguageValue($sprache, preg_replace($muster, $ersatz, $text));
                    $treffer = true;
                }
                if ($treffer) { $seite->trackChange($feld->name); $anzahl++; }
            } elseif (is_string($wert) && preg_match($muster, $wert)) {
                $seite->set($feld->name, preg_replace($muster, $ersatz, $wert));
                $anzahl++;
            }
        }
        if ($anzahl) $seite->save();
        return $anzahl;
    }
}

if ($startseite->id && (int) $startseite->meta('ball-texte') < 6) {
    $anzahl = ballTextErsetzen($startseite, '/,?\\s*ab 19(\\.00)? Uhr/u', ', Einlass [[einlass]], Beginn [[beginn]]');
    $anzahl += ballTextErsetzen($startseite, '/Beginn 19(\\.00)? Uhr/u', 'Einlass [[einlass]], Beginn [[beginn]]');
    $startseite->meta('ball-texte', 6);
    $rm->log("Ball: Einlass/Beginn in $anzahl Text(en) als Hanna-Code eingesetzt");
}


// Eckdaten „Wann“: Wochentag zum Datum in die obere Zeile. Einmal (meta "ball-texte" 7)
if ($startseite->id && $startseite->hasField('matrix') && (int) $startseite->meta('ball-texte') < 7) {
    $anzahl = 0;
    foreach ($startseite->getUnformatted('matrix') ?: [] as $element) {
        if (!$element->hasField('eckdaten')) continue;
        foreach ($element->getUnformatted('eckdaten') ?: [] as $zeile) {
            if (!preg_match('/^Samstag,\\s*/u', (string) $zeile->getUnformatted('eckdaten_zusatz'))) continue;
            $anzahl += ballTextErsetzen($zeile, '/^Samstag,\\s*(Einlass)/u', '$1');
            $anzahl += ballTextErsetzen($zeile, '/^(\\d{1,2}\\. April 2027)$/u', 'Samstag, $1');
        }
    }
    $startseite->meta('ball-texte', 7);
    $rm->log("Ball: Wochentag in den Eckdaten nach oben ($anzahl)");
}


/* ---------------------------------------------------------------------
 * Gespeicherte 0 bei „Warteliste“ leeren: Das Backend zeigte sie als
 * angehakt. Einmal (meta "ball-eintraege" 1).
 * ------------------------------------------------------------------ */

if ($forms && $forms->isForm('anmeldung') && (int) $startseite->meta('ball-eintraege') < 1) {
    $eintraege = $forms->get('anmeldung')->entries();
    $anzahl = 0;
    foreach ($eintraege->find('id>0, limit=100000') as $e) {
        if (!array_key_exists('warteliste', $e) || (string) $e['warteliste'] !== '0') continue;
        $e['warteliste'] = '';
        $eintraege->save($e);
        $anzahl++;
    }
    $startseite->meta('ball-eintraege', 1);
    $rm->log("Ball: Warteliste in $anzahl Eintrag/Einträgen geleert");
}

/* ---------------------------------------------------------------------
 * Absender der Benachrichtigung ans Dekanat fest eintragen
 *
 * Ohne Absender nimmt WireMailSmtp „processwire@<Host>“ — lokal (Host
 * ohne Punkt) ist das ungültig und bricht das Absenden mit einem
 * Serverfehler ab. Antworten gehen weiter an den Gast (Feld email).
 * Einmal (meta "ball-formular" 5).
 * ------------------------------------------------------------------ */

if ($forms && $forms->isForm('anmeldung') && (int) $startseite->meta('ball-formular') < 5) {
    $form = $forms->load('anmeldung');
    $absender = function_exists('ProcessWire\\ballKonfig') ? (string) ballKonfig('absender') : '';
    if (!$form->emailFrom2) $form->emailFrom2 = $absender ?: 'noreply@freising-evangelisch.de';
    if (!$form->emailFromName) $form->emailFromName = 'Dekanatsball Freising';
    $form->save();
    $startseite->meta('ball-formular', 5);
    $rm->log('Ball: Absender der Formular-Benachrichtigung gesetzt');
}

if (darfAufraeumen() && (int) $startseite->meta('ball-texte') < 4) {
    foreach ($startseite->matrix as $element) {
        if ($element->type !== 'matrix_accordion') continue;
        foreach ($element->accordion as $eintrag) {
            if (stripos((string) $eintrag->getUnformatted('accordion_label'), 'Tisch') === false) continue;
            $element->accordion->remove($eintrag);
            $element->of(false);
            $element->save('accordion');
            wire()->pages->delete($eintrag);
            $rm->log('Ball: Frage zum Tisch aus den FAQ entfernt');
            break;
        }
    }
    $startseite->meta('ball-texte', 4);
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
