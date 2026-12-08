<?php

namespace ProcessWire;

/**
 * Was es an Adress-, Kontakt- und Social-Media-Angaben überhaupt gibt
 *
 * Der Katalog ändert sich nicht von Projekt zu Projekt. Was ein Projekt
 * davon benutzt, steht in konfiguration.php.
 *
 * Ein neues Netzwerk ergänzen: hier eine Zeile, das passende SVG nach
 * icons/ in diesem Ordner, und in konfiguration.php aufnehmen. Die Ausgabe im Footer läuft
 * als Schleife und braucht keine Änderung.
 */

return [

    'adresse' => [
        'owner'   => ['type' => 'Text', 'label' => 'Geschäftsführer'],
        'company' => ['type' => 'Text', 'label' => 'Firmenname'],
        'street'  => ['type' => 'Text', 'label' => 'Straße + Hausnummer'],
        'city'    => ['type' => 'Text', 'label' => 'Postleitzahl + Stadt'],
    ],

    'kontakt' => [
        'phone' => ['type' => 'Text',  'label' => 'Telefonnummer'],
        'fax'   => ['type' => 'Text',  'label' => 'Faxnummer'],
        'email' => ['type' => 'Email', 'label' => 'E-Mail-Adresse'],
    ],

    // 'titel' ist der alt-Text des Icons,
    // 'icon' ist der Dateiname in icons/ dieses Ordners. Alle liegen bereit;
    // ausgegeben werden nur die Netzwerke aus konfiguration.php, für die im
    // Backend eine Adresse eingetragen ist.
    'socialmedia' => [
        'facebook'  => ['feld' => 'facebook_url',  'titel' => 'Facebook',  'icon' => 'icon-facebook.svg'],
        'instagram' => ['feld' => 'instagram_url', 'titel' => 'Instagram', 'icon' => 'icon-instagram.svg'],
        'xing'      => ['feld' => 'xing_url',      'titel' => 'XING',      'icon' => 'icon-xing.svg'],
        'twitter'   => ['feld' => 'twitter_url',   'titel' => 'Twitter',   'icon' => 'icon-twitter.svg'],
        'linkedin'  => ['feld' => 'linkedin_url',  'titel' => 'LinkedIn',  'icon' => 'icon-linkedin.svg'],
        'youtube'   => ['feld' => 'youtube_url',   'titel' => 'YouTube',   'icon' => 'icon-youtube.svg'],
        'tiktok'    => ['feld' => 'tiktok_url',    'titel' => 'TikTok',    'icon' => 'icon-tiktok.svg'],
    ],

];
