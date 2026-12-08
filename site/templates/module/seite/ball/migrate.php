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
