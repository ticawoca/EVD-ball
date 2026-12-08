<?php

namespace ProcessWire;

/**
 * Baustein "Ball" — die Inhalte der Ballseite
 *
 * Läuft wie alle Beispiele nur lokal und je einmal (_basis/beispiele.php):
 * Was danach im Backend geändert wird, bleibt. Auf den Server kommen die
 * Inhalte mit der Datenbank.
 *
 *   ergaenzen  die Startseite, solange ihre Matrix leer ist
 *   seiten     die Anmeldeseite mit dem Formular "anmeldung"
 */

$forms = wire('forms');
$formular_id = ($forms && $forms->isForm('anmeldung')) ? (int) $forms->get('anmeldung')->id : 0;

return [

    'ergaenzen' => [

    // Kontakt im Footer: das Dekanatsbüro
    'template=settings-address' => [
        'address' => ['company' => 'Dekanatsbüro Freising', 'street' => 'Martin-Luther-Str. 10', 'city' => '85354 Freising'],
        'contact' => ['phone' => '08161 88373-43', 'email' => 'dekanat.freising@elkb.de'],
    ],

    'id=1' => ['title' => 'Dekanatsball 2027', 'matrix' => [

        ['typ' => 'matrix_ballhero', 'felder' => [
            'ballhero_absender'   => 'Das Ev.-Luth. Dekanat Freising lädt ein',
            'ballhero_vortitel'   => 'Zum',
            'ballhero_titel'      => 'Dekanatsball',
            'ballhero_untertitel' => 'Ein Galaabend für uns alle.',
            'ballhero_danach'     => 'Danke für einen wunderbaren Abend!',
            'ballhero_datum'      => 'Samstag, 24. April 2027, ab 19 Uhr',
            'ballhero_ort'        => 'Gasthaus Stulberger in Fraunberg',
            'ballhero_label'      => 'Mehr zum Abend',
            'ballhero_anker'      => '#der-abend',
        ]],

        ['typ' => 'matrix_eckdaten', 'felder' => ['eckdaten' => [
            ['eckdaten_label' => 'Wann',     'eckdaten_wert' => '24. April 2027',      'eckdaten_zusatz' => 'Samstag, Beginn 19 Uhr'],
            ['eckdaten_label' => 'Wo',       'eckdaten_wert' => 'Gasthaus Stulberger', 'eckdaten_zusatz' => 'Fraunberg, Landkreis Erding'],
            ['eckdaten_label' => 'Musik',    'eckdaten_wert' => 'Cagey Strings',       'eckdaten_zusatz' => 'Live: Tanzmusik, Rock’n’Roll und Partyhits'],
            ['eckdaten_label' => 'Eintritt', 'eckdaten_wert' => '40 € pro Person',     'eckdaten_zusatz' => 'Speisen und Getränke à la carte'],
        ]]],

        ['typ' => 'matrix_tanzkarte', 'felder' => [
            'textarea_headline' => 'Ein Abend zum Tanzen, Feiern und Begegnen',
            'tanzkarte_text'    => '<p>Das Ev.-Luth. Dekanat Freising lädt herzlich zum Dekanatsball ein. Freuen Sie sich auf einen festlichen Galaabend mit Tanz, guten Gesprächen und musikalischer Unterhaltung in besonderem Ambiente.</p>'
                . '<p>Eingeladen sind alle – aus den Gemeinden des Dekanats, ihre Familien, Freundinnen und Freunde. Ob Sie seit Jahren tanzen oder lieber zuschauen: Wir freuen uns auf Sie.</p>'
                . '<p>Wir bitten um festliche Abendgarderobe.</p>',
            'tanzkarte_zitat'   => 'Du stellst meine Füße auf weiten Raum.',
            'tanzkarte_quelle'  => 'Psalm 31,9',
            'tanzkarte_titel'   => 'Tanzkarte',
            'tanzkarte_punkte'  => [
                ['tanzkarte_punkt' => 'Ankommen',           'tanzkarte_erklaerung' => 'Am Empfang nennen Sie Ihren Namen – er steht auf der Gästeliste.'],
                ['tanzkarte_punkt' => 'Live-Musik',         'tanzkarte_erklaerung' => 'Die Cagey Strings spielen zum Tanz auf.'],
                ['tanzkarte_punkt' => 'Tanzen',             'tanzkarte_erklaerung' => 'Vom Walzer bis zum Rock’n’Roll – die Tanzfläche gehört Ihnen.'],
                ['tanzkarte_punkt' => 'Essen und Trinken',  'tanzkarte_erklaerung' => 'Speisen und Getränke bestellen Sie à la carte.'],
                ['tanzkarte_punkt' => 'Miteinander feiern', 'tanzkarte_erklaerung' => 'Gute Gespräche, alte Bekannte, neue Gesichter.'],
            ],
        ]],

        ['typ' => 'matrix_band', 'felder' => [
            'band_logo'         => ['cagey-strings.svg' => 'Logo der Band Cagey Strings'],
            'textarea_headline' => 'Es spielen die Cagey Strings',
            'band_text'         => '<p>Für die musikalische Unterhaltung sorgt die bekannte Band Cagey Strings mit ihrem abwechslungsreichen Repertoire beliebter Tanz- und Partyklassiker – von Rock’n’Roll über Rock-Klassiker bis zu den Hits, bei denen niemand sitzen bleibt.</p>'
                . '<ul><li>Marinus Christof – Gitarre und Gesang</li><li>Oliver Frank – Keyboard und Gesang</li><li>Michael Peyerl – Bass, Saxofon und Gesang</li><li>Thomas Dessau – Schlagzeug und Gesang</li></ul>',
            'band_link'         => 'https://cageystrings.de/',
            'band_label'        => 'Mehr über die Band',
        ]],

        ['typ' => 'matrix_schritte', 'felder' => [
            'textarea_headline' => 'Eintritt und Anmeldung',
            'schritte' => [
                ['schritt_titel' => 'Anmelden',           'schritt_text' => 'Der Eintritt beträgt 40 € pro Person, zzgl. Speisen und Getränke à la carte. Da die Plätze begrenzt sind, empfehlen wir eine frühzeitige Anmeldung – für sich und bis zu sieben Begleitpersonen.'],
                ['schritt_titel' => 'Überweisen',         'schritt_text' => 'Bitte überweisen Sie den Teilnahmebeitrag innerhalb einer Woche nach Ihrer Anmeldung. Die Bankverbindung steht unten und in der E-Mail, die Sie nach der Anmeldung erhalten.'],
                ['schritt_titel' => 'Auf der Gästeliste', 'schritt_text' => 'Nach Eingang Ihrer Zahlung erhalten Sie in der darauffolgenden Woche eine Bestätigung per E-Mail. Eintrittskarten gibt es nicht: Ihr Name steht auf der Gästeliste, melden Sie sich am Abend einfach am Empfang.'],
            ],
        ]],

        ['typ' => 'matrix_anfahrt', 'felder' => [
            'textarea_headline' => 'Anfahrt',
            'anfahrt_adresse'   => "Gasthaus Stulberger\nErdinger Straße 6\n85447 Fraunberg",
            'anfahrt_maps'      => 'https://www.google.com/maps/search/?api=1&query=Gasthaus+Stulberger+Erdinger+Stra%C3%9Fe+6+85447+Fraunberg',
            'anfahrt_link'      => 'https://www.gasthaus-stulberger.de/anfahrt.html',
        ]],

        ['typ' => 'matrix_accordion', 'felder' => [
            'textarea_headline' => 'Häufige Fragen',
            'accordion' => [
                ['accordion_label' => 'Muss ich tanzen können?', 'accordion_body' => '<p>Nein. Die Cagey Strings spielen eine bunte Mischung, bei der alle mitkommen – und wer lieber zuhört, genießt den Abend am Tisch.</p>'],
                ['accordion_label' => 'Was ziehe ich an?', 'accordion_body' => '<p>Wir bitten um festliche Abendgarderobe. Am wichtigsten ist, dass Sie sich wohlfühlen.</p>'],
                ['accordion_label' => 'Bekomme ich eine Eintrittskarte?', 'accordion_body' => '<p>Nein. Nach Ihrer Zahlung steht Ihr Name auf der Gästeliste. Melden Sie sich am Abend einfach am Empfang.</p>'],
                ['accordion_label' => 'Bis wann muss ich bezahlen?', 'accordion_body' => '<p>Bitte überweisen Sie den Eintritt innerhalb einer Woche nach Ihrer Anmeldung. In der Woche nach Zahlungseingang erhalten Sie eine Bestätigung per E-Mail.</p>'],
                ['accordion_label' => 'Ist das Essen im Eintritt enthalten?', 'accordion_body' => '<p>Nein. Der Eintritt beträgt 40 € pro Person, Speisen und Getränke bestellen und bezahlen Sie vor Ort à la carte.</p>'],
                ['accordion_label' => 'Können wir an einem Tisch sitzen?', 'accordion_body' => '<p>Ja, gern. Tragen Sie bei der Anmeldung einen Tischwunsch ein. Wir versuchen, alle Wünsche zu erfüllen.</p>'],
                ['accordion_label' => 'Was ist, wenn ich doch nicht kommen kann?', 'accordion_body' => '<p>Bitte sagen Sie dem Dekanatsbüro so früh wie möglich Bescheid. Dann kann jemand von der Warteliste nachrücken.</p>'],
                ['accordion_label' => 'Gibt es Parkplätze?', 'accordion_body' => '<p>Hinweise zum Parken folgen.</p>'],
            ],
        ]],

        ['typ' => 'matrix_gallery', 'felder' => [
            'textarea_headline' => 'So war der Dekanatsball 2027',
        ]],

        ['typ' => 'matrix_ballschluss', 'felder' => [
            'ballschluss_text' => 'Wir freuen uns auf einen festlichen Abend mit Ihnen!',
            'ballschluss_name' => 'Bis zum Ball',
        ]],
    ]]],

    'seiten' => [[
        'template' => 'basic-page',
        'parent'   => '/',
        'name'     => 'anmeldung',
        'title'    => 'Anmeldung',
        'felder'   => [
            'summary' => 'Melden Sie sich und Ihre Begleitung zum Dekanatsball am 24. April 2027 im Gasthaus Stulberger in Fraunberg an.',
            'matrix'  => [
                ['typ' => 'matrix_two_columns', 'felder' => [
                    'textarea_headline'      => 'Anmeldung zum Dekanatsball',
                    'two_columns_aufteilung' => '2 : 1 — links breit',
                    'two_columns' => [
                        ['contentmatrix' => [['typ' => 'content_formular', 'felder' => ['formular_id' => $formular_id]]]],
                        ['contentmatrix' => [['typ' => 'content_body', 'felder' => ['body' =>
                            '<h3>Ihre Anmeldung</h3>'
                            . '<p>40 € pro Person, Speisen und Getränke à la carte vor Ort.</p>'
                            . '<ol><li>Sie erhalten sofort eine E-Mail mit der Bankverbindung.</li>'
                            . '<li>Bitte überweisen Sie innerhalb einer Woche.</li>'
                            . '<li>Nach Zahlungseingang bekommen Sie eine Bestätigung, Ihr Name steht auf der Gästeliste.</li></ol>'
                            . '<p>Fragen? Dekanatsbüro Freising, Telefon 08161 88373-43, dekanat.freising@elkb.de</p>',
                        ]]]],
                    ],
                ]],
            ],
        ],
    ]],

];
