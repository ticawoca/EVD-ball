<?php

/**
 * Baustein "Ball" — Helfer für Templates, Bausteine und Hooks
 *
 * Bewusst ohne Namespace (wie _basis/bausteine.php): Aus Dateien mit
 * "namespace ProcessWire" findet PHP eine globale Funktion trotzdem,
 * umgekehrt nicht. Eingebunden von ready.php.
 */

use ProcessWire\Page;
use function ProcessWire\wire;

if (!function_exists('ballZustand')) {

function ballKonfig(string $schluessel = '')
{
    static $konfig = null;
    if ($konfig === null) $konfig = bausteinKonfiguration('ball');
    return $schluessel === '' ? $konfig : ($konfig[$schluessel] ?? null);
}

/** Ein Feld aus dem Reiter "Ball" der Einstellungsseite */
function ballEinstellung(string $feld)
{
    static $seite = null;
    if ($seite === null) $seite = wire('pages')->get('template=settings, include=all');
    return $seite->id ? $seite->getUnformatted($feld) : null;
}

/** Wert des Options-Felds "Zustand der Seite": automatisch, geschlossen, danach */
function ballModus(): string
{
    $wert = ballEinstellung('ball_modus');
    if ($wert && is_object($wert) && $wert->count()) return (string) $wert->first()->value;
    return 'automatisch';
}

/**
 * Alle gültigen Anmeldungen: ohne Spam und ohne halb ausgefüllte.
 * Jede als Array, wie FormBuilder sie speichert.
 */
function ballEintraege(): array
{
    $forms = wire('forms');
    $name  = ballKonfig('formular');
    if (!$forms || !$forms->isForm($name)) return [];
    $alle  = $forms->get($name)->entries()->find('id>0, limit=100000');
    $flags = \ProcessWire\FormBuilderEntries::flagSpam | \ProcessWire\FormBuilderEntries::flagPartial;
    return array_values(array_filter($alle, fn($e) => !(((int) ($e['entryFlags'] ?? 0)) & $flags)));
}

/** Karten einer Anmeldung: Auswahl "anzahl", mindestens 1 */
function ballKarten(array $eintrag): int
{
    return max(1, (int) ($eintrag['anzahl'] ?? 1));
}

/**
 * Zahlen für Anzeige und Warteliste
 *
 *   plaetze     aus den Einstellungen, 0 = unbegrenzt
 *   vergeben    Karten ohne Warteliste
 *   warteliste  Karten auf der Warteliste
 *   frei        plaetze - vergeben (null bei unbegrenzt)
 */
function ballZahlen(): array
{
    static $zahlen = null;
    if ($zahlen !== null) return $zahlen;
    $plaetze = (int) ballEinstellung('ball_plaetze');
    $vergeben = $warteliste = 0;
    foreach (ballEintraege() as $e) {
        if (!empty($e['warteliste'])) $warteliste += ballKarten($e);
        else $vergeben += ballKarten($e);
    }
    return $zahlen = [
        'plaetze'    => $plaetze,
        'vergeben'   => $vergeben,
        'warteliste' => $warteliste,
        'frei'       => $plaetze ? max(0, $plaetze - $vergeben) : null,
    ];
}

/** Nach dem Anmeldeschluss? Der Tag selbst zählt noch. */
function ballSchlussVorbei(): bool
{
    $schluss = (int) ballEinstellung('ball_schluss');
    return $schluss && time() > strtotime('tomorrow', $schluss);
}

/**
 * Der Zustand der Seite — eines von
 *   offen, knapp, warteliste, geschlossen, danach
 */
function ballZustand(): string
{
    $modus = ballModus();
    if ($modus === 'danach') return 'danach';
    if ($modus === 'geschlossen' || ballSchlussVorbei()) return 'geschlossen';
    $z = ballZahlen();
    if ($z['frei'] === null) return 'offen';
    if ($z['frei'] <= 0) return 'warteliste';
    if ($z['frei'] <= (int) (ballEinstellung('ball_knapp') ?? 20)) return 'knapp';
    return 'offen';
}

/** Darf sich gerade jemand anmelden (auch auf die Warteliste)? */
function ballAnmeldungOffen(): bool
{
    return in_array(ballZustand(), ['offen', 'knapp', 'warteliste'], true);
}

/** Die Anmeldeseite oder eine NullPage */
function ballAnmeldeseite(): Page
{
    return wire('pages')->get('name=' . ballKonfig('anmeldeseite') . ', include=hidden');
}

/** Soll ein Matrix-Element dieses Typs im aktuellen Zustand erscheinen? */
function ballMatrixSichtbar(string $typ): bool
{
    $zustand = ballZustand();
    $aus = ballKonfig('ausblenden') ?: [];
    if ($zustand === 'danach') {
        if (in_array($typ, $aus['danach'] ?? [], true)) return false;
    } else {
        if (in_array($typ, ballKonfig('nur-danach') ?: [], true)) return false;
    }
    if ($zustand === 'geschlossen' && in_array($typ, $aus['zu'] ?? [], true)) return false;
    return true;
}

/** Eintritt pro Person in Euro — Einstellungen > Ball, sonst konfiguration.php */
function ballPreis(): int
{
    $preis = (int) ballEinstellung('ball_preis');
    return $preis > 0 ? $preis : (int) ballKonfig('preis');
}

function ballEuro(int $betrag): string
{
    return number_format($betrag, 0, ',', '.') . ' €';
}

/** „Einlass 18.30 Uhr, Beginn 19.30 Uhr“ aus den Einstellungen; Leeres fällt weg */
function ballZeiten(): string
{
    $teile = [];
    $einlass = trim((string) ballEinstellung('ball_einlass'));
    $beginn  = trim((string) ballEinstellung('ball_beginn'));
    if ($einlass !== '') $teile[] = "Einlass $einlass";
    if ($beginn !== '')  $teile[] = "Beginn $beginn";
    return implode(', ', $teile);
}

/** Alle Gäste einer Anmeldung: Anmeldende Person, dann die Begleitung */
function ballGaeste(array $eintrag): array
{
    $namen = [trim(($eintrag['vorname'] ?? '') . ' ' . ($eintrag['nachname'] ?? ''))];
    for ($i = 2; $i <= ballKarten($eintrag); $i++) {
        $name = trim((string) ($eintrag['person_' . $i] ?? ''));
        if ($name !== '') $namen[] = $name;
    }
    return $namen;
}

function ballZweck(array $eintrag): string
{
    // SEPA erlaubt 140 Zeichen im Verwendungszweck
    return mb_substr(ballKonfig('zweck') . ', ' . implode(', ', ballGaeste($eintrag)), 0, 140);
}

/**
 * Inhalt des GiroCodes (EPC-QR, Version 002, UTF-8, SEPA Credit Transfer)
 * — leer, solange keine IBAN eingetragen ist.
 */
function ballGiroCodeDaten(array $eintrag): string
{
    $iban = strtoupper(preg_replace('/\s+/', '', (string) ballEinstellung('ball_iban')));
    if ($iban === '') return '';
    $betrag = ballKarten($eintrag) * ballPreis();
    return implode("\n", [
        'BCD', '002', '1', 'SCT', '',
        mb_substr((string) ballEinstellung('ball_empfaenger'), 0, 70),
        $iban,
        'EUR' . number_format($betrag, 2, '.', ''),
        '', '',
        ballZweck($eintrag),
    ]);
}

/** IBAN in Vierergruppen zum Lesen */
function ballIbanLesbar(): string
{
    $iban = strtoupper(preg_replace('/\s+/', '', (string) ballEinstellung('ball_iban')));
    return trim(chunk_split($iban, 4, ' '));
}

} // Ende der Wache
