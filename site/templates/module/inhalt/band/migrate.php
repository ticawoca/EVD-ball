<?php

namespace ProcessWire;

/**
 * Baustein "Band" — Logo im Kreis, daneben Überschrift, Text und Link
 *
 * @var RockMigrations $rm
 */

$editor = require __DIR__ . '/../../_basis/editor.php';

$rm->createField('band_logo', 'FieldtypeImage', [
    'label'           => 'Logo',
    'icon'            => 'picture-o',
    'tags'            => 'Inhalt',
    'extensions'      => 'svg png jpg jpeg',
    'maxFiles'        => 1,
    'descriptionRows' => 1,
    'notes'           => 'Am besten SVG. Steht in einem hellen Kreis. Alt-Text bitte befüllen.',
]);

$rm->createField('band_text', textFeldtyp('FieldtypeTextarea'), array_merge(
    $editor['basis'],
    $editor['formate']['einfach'],
    ['label' => 'Text', 'icon' => 'align-left', 'tags' => 'Inhalt', 'rows' => 6, 'textformatters' => ['TextformatterHannaCode']]
));

$rm->createField('band_link', 'FieldtypeURL', [
    'label'       => 'Link zur Website',
    'icon'        => 'link',
    'tags'        => 'Inhalt',
    'columnWidth' => 50,
]);

$rm->createField('band_label', textFeldtyp('FieldtypeText'), [
    'label'          => 'Beschriftung des Links',
    'icon'           => 'pencil',
    'tags'           => 'Inhalt',
    'columnWidth'    => 50,
    'textformatters' => ['TextformatterEntities'],
    'notes'          => 'Leer: „Zur Website“',
]);

matrixTyp($rm, 'matrix', 'matrix_band', 4, [
    'label'  => 'Ball: Band',
    'head'   => '{matrix_label} [• {textarea_headline}]',
    'fields' => [
        'band_logo'         => [],
        'textarea_headline' => ['label' => 'Überschrift'],
        'band_text'         => [],
        'band_link'         => ['columnWidth' => 50],
        'band_label'        => ['columnWidth' => 50],
    ],
]);
