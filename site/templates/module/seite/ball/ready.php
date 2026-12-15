<?php

namespace ProcessWire;

/**
 * Baustein "Ball" — Hooks
 *
 * Eingebunden von site/ready.php über den Platz "ready". Ordner weg,
 * Hooks weg.
 *
 *  1. Anmeldeseite nach dem Ball: weiter zur Startseite
 *  2. Formular "anmeldung": Haken „Warteliste“ und „Bezahlt“ nur im Backend
 *  3. Formular geschlossen: Hinweis statt Formular; Warteliste: Hinweis darüber
 *  4. Neue Anmeldung: auf die Warteliste, wenn die Karten nicht mehr reichen
 *  5. E-Mails an die Gäste: nach der Anmeldung, beim Nachrücken, nach der Zahlung
 *  8. Externe Links öffnen in neuem Tab
 */

require_once __DIR__ . '/funktionen.php';
require_once __DIR__ . '/mail.php';

$ball_formular = ballKonfig('formular');


/* 1 ------------------------------------------------------------------ */

$wire->addHookBefore('Page::render', function (HookEvent $event) {
    $seite = $event->object;
    if ($seite->template == 'admin' || $seite->name !== ballKonfig('anmeldeseite')) return;
    if (ballZustand() === 'danach') $event->wire('session')->redirect($event->wire('pages')->get(1)->url, false);
});


/* 2 ------------------------------------------------------------------
 * Die beiden Haken stehen im Formular, damit sie im Backend bei jedem
 * Eintrag zu sehen und zu setzen sind. Im Frontend werden sie vor dem
 * Ausgeben UND vor dem Verarbeiten entfernt — so kann sie auch kein
 * manipulierter POST setzen.
 * ------------------------------------------------------------------ */

$ball_nurIntern = function (HookEvent $event) use ($ball_formular) {
    $p = $event->object;
    if ($p->formName !== $ball_formular || $p->isAdmin()) return;
    $form = $event->arguments(0);
    foreach (['warteliste', 'bezahlt', 'intern'] as $name) {
        $f = $form->getChildByName($name);
        if ($f && $f->parent) $f->parent->remove($f);
    }
};
$wire->addHookBefore('FormBuilderProcessor::renderReady', $ball_nurIntern);
$wire->addHookBefore('FormBuilderProcessor::processInputReady', $ball_nurIntern);


/* 3 ------------------------------------------------------------------ */

$wire->addHookAfter('FormBuilderProcessor::render', function (HookEvent $event) use ($ball_formular) {
    $p = $event->object;
    if ($p->formName !== $ball_formular || $p->isAdmin()) return;

    $zustand = ballZustand();
    if (!ballAnmeldungOffen()) {
        $event->return = '<div class="ball-meldung gross"><h2>Die Anmeldung ist geschlossen</h2>'
            . '<p>Für den Dekanatsball sind keine Anmeldungen mehr möglich. Bei Fragen erreichen Sie das Dekanatsbüro unter 08161 88373-43 oder dekanat.freising@elkb.de.</p></div>';
        return;
    }

    // Nach dem Absenden zeigt FormBuilder die Erfolgsmeldung — dann keinen Hinweis davor
    if (strpos($event->return, '<form') === false) return;

    $hinweis = '';
    if ($zustand === 'warteliste') {
        $hinweis = '<p class="ball-meldung"><strong>Alle Plätze sind vergeben.</strong> Tragen Sie sich in die Warteliste ein – wird ein Platz frei, melden wir uns per E-Mail. Bitte überweisen Sie noch nichts.</p>';
    } elseif ($zustand === 'knapp') {
        $hinweis = '<p class="ball-meldung"><strong>Nur noch wenige Plätze frei.</strong> Melden Sie sich am besten gleich an.</p>';
    }
    $event->return = $hinweis . $event->return;
});

// Knopf und Erfolgsmeldung passend zur Warteliste
$wire->addHookAfter('FormBuilderProcessor::renderReady', function (HookEvent $event) use ($ball_formular) {
    $p = $event->object;
    if ($p->formName !== $ball_formular || $p->isAdmin() || ballZustand() !== 'warteliste') return;
    foreach ($event->arguments(0)->getAll() as $f) {
        if ($f instanceof InputfieldSubmit) $f->attr('value', 'Auf die Warteliste setzen');
    }
});


/* 4 ------------------------------------------------------------------ */

$wire->addHookAfter('FormBuilderProcessor::addEntryReady', function (HookEvent $event) use ($ball_formular) {
    $p = $event->object;
    if ($p->formName !== $ball_formular || $p->isAdmin()) return;
    $daten = $event->return;

    $karten = max(1, min((int) ballKonfig('max-karten'), (int) ($daten['anzahl'] ?? 1)));
    $daten['anzahl'] = (string) $karten;

    // Namen von Begleitpersonen über der gewählten Zahl verwerfen
    for ($i = $karten + 1; $i <= (int) ballKonfig('max-karten'); $i++) unset($daten['person_' . $i]);

    $z = ballZahlen();
    // Nicht angehakt = leer, nicht 0: Die Checkbox im Backend zeigt eine
    // gespeicherte 0 als „angehakt“ an (0 != '' unter PHP 8)
    $daten['warteliste'] = ($z['plaetze'] && $z['vergeben'] + $karten > $z['plaetze']) ? 1 : '';
    $event->return = $daten;
});

$wire->addHookAfter('FormBuilderProcessor::addedEntry', function (HookEvent $event) use ($ball_formular) {
    $p = $event->object;
    $daten = $event->return;
    if ($p->formName !== $ball_formular || $p->isAdmin()) return;
    // Spam speichert FormBuilder mit Markierung — dem schreiben wir nicht
    if (((int) ($daten['entryFlags'] ?? 0)) & FormBuilderEntries::flagSpam) return;
    ballMail($daten, empty($daten['warteliste']) ? 'anmeldung' : 'warteliste');
});

// Erfolgsmeldung: Warteliste oder Anmeldung. FormBuilder kodiert eine
// geänderte Meldung als Text — deshalb hinterher als HTML einsetzen.
$wire->addHookAfter('FormBuilderProcessor::renderSuccessMessage', function (HookEvent $event) use ($ball_formular) {
    $p = $event->object;
    if ($p->formName !== $ball_formular) return;
    $eintrag = $p->getEntry() ?: [];
    // Ohne gespeicherten Eintrag (z. B. Spamfilter) keine Zusagen machen
    if (empty($eintrag['id'])) return;
    $warte   = !empty($eintrag['warteliste']);
    $karten  = ballKarten($eintrag);
    $wort    = $karten === 1 ? 'Karte' : 'Karten';
    $vorname = $event->wire('sanitizer')->entities((string) ($eintrag['vorname'] ?? ''));
    $anrede  = $vorname !== '' ? "$vorname, " : '';
    $html = $warte
        ? "<h2>{$anrede}Sie stehen auf der Warteliste.</h2><p>Wir haben $karten $wort für Sie vorgemerkt. Wird ein Platz frei, schreiben wir Ihnen – bitte überweisen Sie bis dahin noch nichts.</p>"
        : "<h2>{$anrede}Ihre Anmeldung ist eingegangen.</h2><p>Wir haben $karten $wort für Sie reserviert. Eine E-Mail mit Bankverbindung und allen Angaben ist unterwegs. Bitte überweisen Sie " . ballEuro($karten * ballPreis()) . ' innerhalb einer Woche.</p>';
    $event->return = '<div class="ball-erfolg">' . $html . '</div>';
});

// Vom Spamfilter verworfene Anmeldungen protokollieren (Log „ball“),
// damit eine echte Anmeldung nicht unbemerkt verloren geht
$wire->addHookAfter('FormBuilderProcessor::processInputSpammed', function (HookEvent $event) use ($ball_formular) {
    $p = $event->object;
    if ($p->formName !== $ball_formular) return;
    $in = $event->wire('input');
    $event->wire('log')->save('ball', 'Spamfilter (' . $event->arguments(1) . '): '
        . $in->post->text('vorname') . ' ' . $in->post->text('nachname') . ' <' . $in->post->email('email') . '>');
});

// Honigtopf-Feld: nicht per Tab erreichbar, nicht vom Browser ausgefüllt
$wire->addHookBefore('FormBuilderProcessor::renderReady', function (HookEvent $event) use ($ball_formular) {
    $p = $event->object;
    if ($p->formName !== $ball_formular) return;
    $f = $event->arguments(0)->getChildByName('website');
    if ($f) $f->attr(['tabindex' => '-1', 'autocomplete' => 'off']);
});


/* 5 ------------------------------------------------------------------
 * Im Backend (Setup > Formulare > anmeldung > Einträge > Bearbeiten):
 * Haken „Warteliste“ entfernt  -> Mail „nachgerueckt“ mit Bankdaten
 * Haken „Bezahlt“ gesetzt      -> Mail „bezahlt“
 * Verglichen wird mit dem gespeicherten Stand, deshalb vor dem Speichern.
 * ------------------------------------------------------------------ */

$wire->addHookAfter('FormBuilderProcessor::updateEntryReady', function (HookEvent $event) use ($ball_formular) {
    $p = $event->object;
    if ($p->formName !== $ball_formular) return;
    $neu = $event->return;
    $alt = $p->entries()->getById((int) ($neu['id'] ?? 0));
    if (!$alt) return;

    // Nach jeder Mail an den Gast eine Rückmeldung an „E-Mail an“ des
    // Formulars: verschickt oder nicht
    $an = (string) $p->emailTo;
    if ($an === '' && ($form = $event->wire('forms')->load($ball_formular))) $an = (string) $form->emailTo;

    if (!empty($alt['warteliste']) && empty($neu['warteliste'])) {
        ballAdminMail($neu, 'nachgerueckt', ballMail($neu, 'nachgerueckt'), $an);
    }
    if (empty($alt['bezahlt']) && !empty($neu['bezahlt']) && empty($neu['warteliste'])) {
        ballAdminMail($neu, 'bezahlt', ballMail($neu, 'bezahlt'), $an);
    }
});


/* 6 ------------------------------------------------------------------
 * Im Einverständnis-Häkchen das Wort „Datenschutzerklärung“ auf die
 * Datenschutzerklärung des Dekanats verlinken (neuer Tab, damit das
 * ausgefüllte Formular bleibt). Der Hook des Bausteins formular sucht
 * eine Seite im eigenen Projekt — die gibt es hier nicht.
 * ------------------------------------------------------------------ */

$wire->addHookAfter('InputfieldCheckbox::render', function (HookEvent $event) {
    if ($event->object->name !== 'datenschutz') return;
    if (strpos($event->return, 'vkdatenschutz') !== false) return;
    // Die Beschriftung kommt kodiert an: „ä“ als &auml; (htmlentities)
    $link = '<a href="https://www.dekanat-freising.de/vkdatenschutz" target="_blank" rel="noopener">Datenschutzerklärung</a>';
    $event->return = preg_replace('/Datenschutzerkl(?:ä|&auml;|&#228;)rung/u', $link, $event->return, 1);
});


/* 7 ------------------------------------------------------------------
 * Hinweis unter „Anzahl der Karten“ mit dem Preis aus den Einstellungen
 * ------------------------------------------------------------------ */

$wire->addHookBefore('FormBuilderProcessor::renderReady', function (HookEvent $event) use ($ball_formular) {
    $p = $event->object;
    if ($p->formName !== $ball_formular || $p->isAdmin()) return;
    $f = $event->arguments(0)->getChildByName('anzahl');
    if ($f) $f->notes = 'Bis zu ' . (int) ballKonfig('max-karten') . ' Karten pro Anmeldung, je ' . ballEuro(ballPreis()) . '. Für jede weitere Person erscheint ein Feld für ihren Namen.';
});


/* 8 ------------------------------------------------------------------
 * Externe Links in neuem Tab: jeder Link auf eine andere Domain, der noch
 * kein target hat, bekommt target="_blank" und rel="noopener" — auch
 * Links, die später im Editor eingetragen werden. Nur im Frontend.
 * ------------------------------------------------------------------ */

$wire->addHookAfter('Page::render', function (HookEvent $event) {
    $seite = $event->object;
    if ($seite->template == 'admin' || !is_string($event->return)) return;
    $host = strtolower((string) $event->wire('config')->httpHost);

    $event->return = preg_replace_callback('/<a\s[^>]*>/i', function ($m) use ($host) {
        $tag = $m[0];
        if (!preg_match('/\shref\s*=\s*["\']\s*(https?:)?\/\/([^\/"\'?#:]+)/i', $tag, $h)) return $tag;
        $ziel = strtolower($h[2]);
        if ($ziel === $host || preg_replace('/^www\./', '', $ziel) === preg_replace('/^www\./', '', $host)) return $tag;
        if (preg_match('/\starget\s*=/i', $tag)) return $tag;
        $rel = preg_match('/\srel\s*=/i', $tag) ? '' : ' rel="noopener"';
        return substr($tag, 0, -1) . ' target="_blank"' . $rel . '>';
    }, $event->return);
});
