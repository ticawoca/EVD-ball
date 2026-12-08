<?php

namespace ProcessWire;

/**
 * Baustein "Sitemap" — liefert /sitemap.xml
 *
 * Ein URL-Hook, keine Seite im Baum. Eingebunden von site/ready.php über
 * den Platz "ready".
 *
 * Gebaut wird als Gast, egal wer aufruft: Sonst stünden nach dem Aufruf
 * eines eingeloggten Redakteurs geschützte Seiten im Cache. Der Cache
 * verfällt, sobald irgendeine Seite oder ein Template gespeichert wird
 * (WireCache::expireSave), neu gebaut wird beim nächsten Aufruf.
 *
 * Mehrsprachig: Jede Sprachfassung ist ein eigener Eintrag <url>, und
 * jeder listet alle Fassungen als hreflang-Link, sich selbst
 * eingeschlossen — dieselben Regeln wie in head.php. Eine Fassung fehlt,
 * wenn die Seite in der Sprache nicht aktiv ist oder dieselbe Adresse
 * hätte wie die Standardsprache.
 */

$wire->addHook('/sitemap.xml', function ($event) {
    $cache = wire()->cache;
    $xml = $cache->get('baustein-sitemap', WireCache::expireSave, function () {
        $users = wire()->users;
        $wer   = $users->getCurrentUser();
        $users->setCurrentUser($users->getGuestUser());
        try {
            return sitemapBauen();
        } finally {
            $users->setCurrentUser($wer);
        }
    });
    header('Content-Type: application/xml; charset=utf-8');
    return $xml;
});

/**
 * Die ganze Sitemap als XML
 */
function sitemapBauen(): string
{
    $konfig    = bausteinKonfiguration('sitemap');
    $ohne      = $konfig['ohne-templates'] ?? [];
    $languages = wire()->languages;
    $sprachen  = ($languages && $languages->count() > 1) ? $languages : null;
    $standard  = wire()->config->standardsprache ?? 'de';
    $eintraege = [];

    // Rekursiv. Versteckte Seiten fehlen selbst, ihre Kinder werden aber
    // geprüft (z. B. Einträge unter einer versteckten Übersicht).
    // Unveröffentlichte fehlen samt allem darunter.
    $config = wire()->config;
    $sammeln = function (Page $seite) use (&$sammeln, &$eintraege, $ohne, $sprachen, $standard, $config) {
        // Admin (mit allen Repeater-Seiten) und Papierkorb gar nicht erst durchlaufen
        if ($seite->id == $config->adminRootPageID || $seite->id == $config->trashPageID) return;

        $drin = !$seite->isHidden()
            // auch false, wenn das Template keine Template-Datei hat
            && $seite->viewable()
            && !in_array($seite->template->name, $ohne, true)
            && !$seite->get('sitemap_ignore');

        if ($drin) {
            $fassungen = [];  // hreflang => Adresse
            if ($sprachen) {
                $standardUrl = $seite->localHttpUrl($sprachen->getDefault());
                foreach ($sprachen as $sprache) {
                    if (!$seite->viewable($sprache)) continue;
                    $url = $seite->localHttpUrl($sprache);
                    if (!$sprache->isDefault() && $url === $standardUrl) continue;
                    $fassungen[$sprache->isDefault() ? $standard : $sprache->name] = $url;
                }
            } else {
                $fassungen[$standard] = $seite->httpUrl;
            }

            $links = '';
            if (count($fassungen) > 1) {
                foreach ($fassungen as $kuerzel => $url) {
                    $links .= "\n  <xhtml:link rel=\"alternate\" hreflang=\"$kuerzel\" href=\"" . htmlspecialchars($url) . "\"/>";
                }
                if (isset($fassungen[$standard])) {
                    $links .= "\n  <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"" . htmlspecialchars($fassungen[$standard]) . "\"/>";
                }
            }

            $geaendert = date('c', $seite->modified);
            foreach ($fassungen as $url) {
                $eintraege[] = " <url>\n  <loc>" . htmlspecialchars($url) . "</loc>\n  <lastmod>$geaendert</lastmod>$links\n </url>";
            }
        }

        foreach ($seite->children('include=hidden') as $kind) $sammeln($kind);
    };
    $sammeln(wire()->pages->get('/'));

    return "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
        . "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\" xmlns:xhtml=\"http://www.w3.org/1999/xhtml\">\n"
        . implode("\n", $eintraege)
        . "\n</urlset>\n";
}
