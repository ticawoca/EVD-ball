<?php

namespace ProcessWire;

/**
 * Baustein "Ball" — Anmeldung, Plätze, Zustand der Seite
 *
 * Was sich je Ball ändert (Plätze, Anmeldeschluss, IBAN, „Nach dem Ball“),
 * steht im Backend unter Einstellungen > Ball. Hier steht nur, was zum
 * Aufbau gehört.
 */

return [

    // Name des FormBuilder-Formulars (formulare/anmeldung.json im Baustein formular)
    'formular' => 'anmeldung',

    // Seitenname der Anmeldeseite — Ziel des Buttons in der Kopfzeile
    'anmeldeseite' => 'anmeldung',

    // Eintritt pro Person in Euro — nur der Rückfall, gilt wird das Feld
    // unter Einstellungen > Ball. Höchstens Karten pro Anmeldung: muss zur
    // Auswahl "anzahl" im Formular passen.
    'preis'      => 45,
    'max-karten' => 8,

    // Verwendungszweck: davor der Name des Balls, danach die Namen der Gäste
    'zweck' => 'Dekanatsball 2027',

    // Absender der E-Mails an die Gäste. Muss über das SMTP-Konto
    // verschickt werden dürfen (WireMailSmtp), sonst landet sie im Spam.
    'absender' => 'noreply@freising-evangelisch.de',

    // Datum und Ort für die E-Mails. Einlass und Beginn stehen in den
    // Einstellungen (Reiter Ball) und kommen automatisch dazu.
    'termin' => 'Samstag, 24. April 2027',
    'ort'    => 'Gasthaus Stulberger, Erdinger Straße 6, 85447 Fraunberg',

    /**
     * Welche Matrix-Typen in welchem Zustand verschwinden.
     *
     *   'zu'     Anmeldung geschlossen (von Hand oder Anmeldeschluss vorbei)
     *   'danach' Schalter „Nach dem Ball“ im Backend
     *   'nur-danach' erscheinen ausschließlich nach dem Ball
     */
    'ausblenden' => [
        'zu'     => ['matrix_schritte'],
        'danach' => ['matrix_eckdaten', 'matrix_tanzkarte', 'matrix_band', 'matrix_schritte', 'matrix_anfahrt', 'matrix_accordion', 'matrix_two_columns'],
    ],
    'nur-danach' => ['matrix_gallery'],

];
