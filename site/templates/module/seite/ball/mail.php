<?php

/**
 * Baustein "Ball" — die E-Mails an die Gäste
 *
 *   anmeldung   sofort nach der Anmeldung, mit Bankverbindung
 *   nachgerueckt  wenn im Backend der Haken „Warteliste“ entfernt wird
 *   warteliste  sofort, wenn alle Plätze vergeben waren — ohne Bankdaten
 *   bezahlt     wenn im Backend der Haken „Bezahlt“ gesetzt wird
 *
 * Die Mail an das Organisationsteam verschickt FormBuilder selbst
 * (Formular "anmeldung" > Aktionen). Dessen Autoresponder ist aus.
 *
 * ballAdminMail(): kurze Rückmeldung an dieselben Empfänger (Formular >
 * Aktionen > E-Mail an), ob eine Mail an den Gast rausgegangen ist —
 * nach „nachgerueckt“ und „bezahlt“.
 */

use function ProcessWire\wire;
use function ProcessWire\wireMail;

if (!function_exists('ballMail')) {

function ballMail(array $eintrag, string $art): bool
{
    $email = trim((string) ($eintrag['email'] ?? ''));
    if (!wire('sanitizer')->email($email)) return false;

    $s       = wire('sanitizer');
    $e       = fn($t) => $s->entities((string) $t);
    $karten  = ballKarten($eintrag);
    $betrag  = ballEuro($karten * ballPreis());
    $gaeste  = implode(', ', array_map($e, ballGaeste($eintrag)));
    $anrede  = 'Liebe Gäste,';
    if (!empty($eintrag['vorname'])) $anrede = 'Hallo ' . $e($eintrag['vorname'] . ' ' . ($eintrag['nachname'] ?? '')) . ',';
    $hinweis = trim((string) ballEinstellung('ball_gaesteliste'));
    $zeiten  = ballZeiten();
    $termin  = $e(ballKonfig('termin')) . ($zeiten !== '' ? '<br>' . $e($zeiten) : '') . '<br>' . $e(ballKonfig('ort'));
    $gruss   = '<p>Wir freuen uns auf einen festlichen Abend mit Ihnen!<br>Ihr Ball-Team vom Dekanat Freising</p>';

    $tabelle = function (array $zeilen) use ($e) {
        $html = '<table cellpadding="6" cellspacing="0" style="border-collapse:collapse;margin:8px 0 16px">';
        foreach ($zeilen as $k => $v) {
            if ($v === '' || $v === null) continue;
            $html .= '<tr><td style="color:#4a3a5e;vertical-align:top;padding-right:16px">' . $e($k) . '</td><td style="vertical-align:top">' . $v . '</td></tr>';
        }
        return $html . '</table>';
    };

    $zahlung = function () use ($tabelle, $eintrag, $e, $betrag) {
        $iban = ballIbanLesbar();
        return '<p><strong>Bitte überweisen Sie ' . $betrag . ' innerhalb einer Woche:</strong></p>'
            . $tabelle([
                'Kontoinhaber'     => $e(ballEinstellung('ball_empfaenger')),
                'IBAN'             => $iban !== '' ? $e($iban) : 'folgt',
                'Betrag'           => $betrag,
                'Verwendungszweck' => $e(ballZweck($eintrag)),
            ])
            . '<p>Nach Eingang Ihrer Zahlung erhalten Sie in der darauffolgenden Woche eine Bestätigung per E-Mail.</p>';
    };

    $angaben = $tabelle([
        'Gäste'     => $gaeste,
        'Karten'    => $karten . ' × ' . ballEuro(ballPreis()) . ' = <strong>' . $betrag . '</strong>',
        'Bemerkung' => nl2br($e($eintrag['bemerkung'] ?? '')),
    ]);

    switch ($art) {
        case 'anmeldung':
            $betreff = 'Ihre Anmeldung zum Dekanatsball';
            $inhalt  = "<p>$anrede</p><p>vielen Dank für Ihre Anmeldung zum Dekanatsball! Wir haben $karten " . ($karten === 1 ? 'Karte' : 'Karten') . ' für Sie reserviert.</p>'
                . $angaben . $zahlung()
                . ($hinweis !== '' ? '<p>' . $e($hinweis) . '</p>' : '')
                . "<p>$termin</p>" . $gruss;
            break;

        case 'nachgerueckt':
            $betreff = 'Ein Platz ist frei – Ihre Anmeldung zum Dekanatsball';
            $inhalt  = "<p>$anrede</p><p>gute Nachricht: Für Sie sind Plätze frei geworden. Ihre Anmeldung ist jetzt verbindlich.</p>"
                . $angaben . $zahlung()
                . ($hinweis !== '' ? '<p>' . $e($hinweis) . '</p>' : '')
                . "<p>$termin</p>" . $gruss;
            break;

        case 'warteliste':
            $betreff = 'Sie stehen auf der Warteliste für den Dekanatsball';
            $inhalt  = "<p>$anrede</p><p>vielen Dank für Ihr Interesse am Dekanatsball! Leider sind im Moment alle Plätze vergeben. Wir haben Sie mit $karten " . ($karten === 1 ? 'Karte' : 'Karten') . ' auf die Warteliste gesetzt.</p>'
                . $angaben
                . '<p>Wird ein Platz frei, melden wir uns bei Ihnen mit den Zahlungsdaten. <strong>Bitte überweisen Sie bis dahin noch nichts.</strong></p>'
                . '<p>Herzliche Grüße<br>Ihr Ball-Team vom Dekanat Freising</p>';
            break;

        case 'bezahlt':
            $betreff = 'Zahlung erhalten – Sie stehen auf der Gästeliste';
            $inhalt  = "<p>$anrede</p><p>Ihre Zahlung über $betrag ist bei uns eingegangen – herzlichen Dank! Diese Gäste stehen jetzt auf der Gästeliste:</p>"
                . "<p><strong>$gaeste</strong></p>"
                . ($hinweis !== '' ? '<p>' . $e($hinweis) . '</p>' : '')
                . "<p>$termin<br>Wir bitten um festliche Abendgarderobe.</p>"
                . '<p>Bis zum Ball!<br>Ihr Ball-Team vom Dekanat Freising</p>';
            break;

        default:
            return false;
    }

    // Fußzeile in jeder Mail: Link zur Website mit allen Details
    $website = wire('pages')->get(1)->httpUrl;
    $adresse = rtrim(preg_replace('#^https?://#', '', $website), '/');
    $fuss    = '<p style="margin:24px 0 0;padding-top:16px;border-top:1px solid #EDE7F4;font-size:14px;color:#6E5A86">'
        . 'Alle Details zum Abend – Ablauf, Anfahrt und häufige Fragen – finden Sie auf '
        . '<a href="' . $e($website) . '" style="color:#5C2483">' . $e($adresse) . '</a>.</p>';

    $html = '<!DOCTYPE html><html lang="de"><body style="margin:0;padding:24px;background:#EDE7F4">'
        . '<div style="max-width:620px;margin:0 auto;background:#fff;border-radius:12px;padding:28px;font:16px/1.55 -apple-system,\'Segoe UI\',Helvetica,Arial,sans-serif;color:#24123A">'
        . '<p style="font-size:28px;color:#5C2483;margin:0 0 16px;font-family:\'Brush Script MT\',cursive">Dekanatsball</p>'
        . $inhalt . $fuss . '</div></body></html>';

    $mail = wireMail();
    $mail->to($email)
        ->from((string) ballKonfig('absender'))
        ->fromName('Dekanatsball')
        ->subject($betreff)
        ->bodyHTML($html)
        ->body(trim(html_entity_decode(strip_tags(str_replace(['<br>', '</p>', '</tr>'], ["\n", "\n\n", "\n"], $inhalt)), ENT_QUOTES, 'UTF-8'))
            . "\n\nAlle Details zum Abend – Ablauf, Anfahrt und häufige Fragen: $website");
    $antwort = (string) ballEinstellung('ball_antwort');
    if ($antwort !== '') $mail->header('Reply-To', $antwort);

    $ok = (bool) $mail->send();
    wire('log')->save('ball', ($ok ? 'Mail ' : 'Mail FEHLGESCHLAGEN ') . "$art an $email (Eintrag " . ($eintrag['id'] ?? '?') . ')');
    return $ok;
}

/**
 * Rückmeldung ans Team: Mail an den Gast verschickt oder nicht
 *
 * $empfaenger: Inhalt von „E-Mail an“ aus dem Formular; mehrere Adressen
 * (Zeilen, Kommas) sind erlaubt. Alle gültigen Adressen darin bekommen die
 * Rückmeldung, auch solche hinter einer Bedingung.
 */
function ballAdminMail(array $eintrag, string $art, bool $verschickt, string $empfaenger): bool
{
    $s = wire('sanitizer');
    $an = [];
    foreach (preg_split('/[\s,;]+/', $empfaenger) ?: [] as $teil) {
        $adresse = $s->email($teil);
        if ($adresse) $an[] = $adresse;
    }
    $an = array_unique($an);
    if (!$an) return false;

    $name    = trim(($eintrag['vorname'] ?? '') . ' ' . ($eintrag['nachname'] ?? ''));
    $email   = (string) ($eintrag['email'] ?? '');
    $karten  = ballKarten($eintrag);
    $was     = ['bezahlt' => 'Zahlungsbestätigung', 'nachgerueckt' => 'Platz-frei-Mail mit Zahlungsdaten'][$art] ?? $art;

    $betreff = $verschickt
        ? "$was an $name verschickt"
        : "Nicht verschickt: $was an $name";
    $text = ($verschickt
            ? "Die $was ist an $name ($email) rausgegangen."
            : "Die $was an $name ($email) konnte NICHT verschickt werden. Bitte die Person direkt benachrichtigen; Grund im Backend unter Setup > Logs > ball bzw. wiremailsmtp_errors.")
        . "\n\n"
        . "Eintrag: " . ($eintrag['id'] ?? '?') . "\n"
        . "Karten: $karten (" . ballEuro($karten * ballPreis()) . ")\n"
        . "Gäste: " . implode(', ', ballGaeste($eintrag)) . "\n"
        . "Zeitpunkt: " . date('d.m.Y, H:i') . " Uhr\n";

    $ok = true;
    foreach ($an as $adresse) {
        $mail = wireMail();
        $mail->to($adresse)
            ->from((string) ballKonfig('absender'))
            ->fromName('Dekanatsball')
            ->subject($betreff)
            ->body($text);
        $ok = (bool) $mail->send() && $ok;
    }
    wire('log')->save('ball', ($ok ? 'Rückmeldung ' : 'Rückmeldung FEHLGESCHLAGEN ') . "$art an " . implode(', ', $an) . ' (Eintrag ' . ($eintrag['id'] ?? '?') . ')');
    return $ok;
}

} // Ende der Wache
