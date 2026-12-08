<?php

namespace ProcessWire;

/**
 * Admin-Theme (Core). Ersetzt AdminThemeDefault aus site-blank.
 */

$avatar = wire()->fields->get('icon_svg');

return [
    // Avatar oben rechts: das Bildfeld am Template user (site/migrate.php).
    // Erst im zweiten Lauf, wenn das Feld steht (null = noch nicht setzen)
    'userAvatar'                 => $avatar ? "$avatar->id:icon_svg" : null,
    // helles Logo auf dunklem Grund, dieselbe Datei wie im Footer
    'logoURL'                    => wire()->config->urls->templates . 'img/logo-negativ.svg',
    'themeName'                  => '',
    'defaultStyleName'           => 'dark',
    'defaultToggles'             => ['useInputFocus', 'noUserMenu'],
    'defaultMainColor'           => 'custom',
    'defaultMainColorCustom'     => '#8cd801',
    'defaultMainColorCustomDark' => '#eb1d61',
];
