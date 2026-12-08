<?php

/**
 * Hilfsfunktionen für den Seitenaufbau — geladen von head.php
 *
 * Was auch außerhalb des Seitenaufbaus gebraucht wird (Hanna-Codes,
 * Backend, Migrationen), steht in module/_basis/funktionen.php: email(),
 * emailsSchuetzen(), phone().
 */

/* **************************************************************************************************************** */
/* **************************************************************************************************************** */
// Beispiel-Aufruf:
// $img = $news->image->first;
// $img_srcset = array(
//  300 => 0,
// 	360 => 160,
// 	450 => 200,
// );
// $img_sizes = array(
// 	'700px' => '100vw',
// 	'1100px' => '50vw',
// 	'all'   => '550px' 
// );
// $img_alt = $img->description; // optionaler Parameter, sonst wird $img->description verwendet
// $img_style = "object-position: center center"; // optionaler Parameter
// echo ImageResponsive($img,$img_srcset,$img_sizes,$img_alt,$img_style);

function ImageResponsive($img,$img_srcset,$img_sizes,$img_alt='',$img_style='',$img_class='',$args='') {
	
	// Ohne srcset-Stufen gab es frueher ein <img> mit leerem srcset und
	// unsinnigen Groessenangaben, weil $topwidth nie belegt wurde. Jetzt
	// wird gar nichts ausgegeben.
	if (empty($img_srcset)) return '';
	
	$img_srcset_text = '';
	$img_sizes_text = '';
	$img_alt_text = '';
	$img_style_text = '';
	$img_class_text = '';
	$count_sizes = count($img_sizes);
	$letzte_variante = null;
	$eintraege = [];
	foreach($img_srcset as $width => $height) {
		// Variante einmal holen und wiederverwenden. Vorher stand derselbe
		// size()-Aufruf viermal in diesen zwei Zeilen; jeder prueft die
		// Variantendatei auf der Platte.
		$variante = $img->size($width,$height);

		// Nur WebP. Vorher stand jede Stufe doppelt im srcset - als WebP und
		// als Original mit derselben Breitenangabe. Das ist laut Spezifikation
		// ungueltig; der Browser verwirft einen der beiden Eintraege.
		//
		// Nach tatsaechlicher Breite gesammelt: Ist das Original kleiner als
		// eine Stufe, vergroessert ProcessWire nicht, und mehrere Stufen
		// ergaeben dieselbe Breite - wieder doppelte Eintraege.
		//
		// URL statt url: haengt ?nc=Aenderungszeit an. Wird eine Variante
		// neu gerechnet (Fokuspunkt, Qualitaet), aendert sich die Adresse -
		// die .htaccess darf sie deshalb ein Jahr im Browser lassen.
		$eintraege[$variante->width] = $variante->webp->URL . ' ' . $variante->width . 'w';
		$letzte_variante = $variante;
	}
	$img_srcset_text = implode(', ', $eintraege);

	// Rueckfall-src: die mittlere Stufe statt der groessten. Browser mit
	// srcset brauchen ihn nicht; SEO-Audits und Crawler werten aber oft nur
	// src aus und bemaengeln sonst die Dateigroesse.
	ksort($eintraege);
	$mitte = array_values($eintraege)[intdiv(count($eintraege) - 1, 2)];
	$src   = substr($mitte, 0, strrpos($mitte, ' '));
	$i = 0;
	foreach($img_sizes as $maxwidth => $size) {
		$i++;
		if ($maxwidth == 'all') {
			$img_sizes_text .= $size;
		} else {
			$img_sizes_text .= '(max-width: ' . $maxwidth . ') ' . $size;
		}
		if ($i < $count_sizes) $img_sizes_text .= ', ';
	}
	if ($img_alt != '') {
		$img_alt_text = $img_alt;
	} else {
		$img_alt_text = $img->description;
	}
	if ($img_style != '') {
		$img_style_text = ' style="' . $img_style . '"';
	}
	if ($img_class != '') {
		$img_class_text = ' class="' . $img_class . '"';
	}
	// width/height von der groessten Stufe: Sie geben nur das
	// Seitenverhaeltnis vor. src ist die mittlere Stufe (oben), auch als
	// WebP - sonst bemaengelt PageSpeed Insights das Format.
	return '<img srcset="' . $img_srcset_text . '" sizes="' . $img_sizes_text . '" alt="' . $img_alt_text . '" width="' . $letzte_variante->width . '" height="' . $letzte_variante->height . '" src="' . $src . '"' . $img_style_text . $img_class_text . $args . '>';
}


/* **************************************************************************************************************** */
/* **************************************************************************************************************** */

/**
 * Ermittelt modified date und setzt diese als Versionsnummer an das File
 * @param $link
 * @return string
 */
function versionsverwaltung ($link) {

	// $config->paths->templates statt $_SERVER["DOCUMENT_ROOT"]: letzteres ist
	// auf der Kommandozeile leer. Beim Rendern per CLI — Sitemap-Erzeugung,
	// Cache-Vorwärmung — zeigte der Pfad deshalb ins Nichts.
	$file = wire('config')->paths->templates . $link;

	if (!file_exists($file)) {
		// Ohne diese Wache warf filemtime() eine PHP-Warnung. Bei debug = true
		// landete deren Text mitten im src-Attribut des <script>-Tags, womit
		// das Tag kaputt war. Jetzt: Datei ohne Versionsstempel ausliefern und
		// den Fehlgriff protokollieren, damit er nicht still verschwindet.
		wire('log')->error('versionsverwaltung(): Datei fehlt — ' . $link);
		return $link;
	}

	return $link . '?vers=' . filemtime($file);
}

/**
 * Gibt jede Datei pro Request höchstens einmal aus
 * @param $link
 * @return string
 */
 function script_once($link) {
	static $seen = array();
	if (isset($seen[$link])) return;     // schon ausgegeben -> nichts tun
	$seen[$link] = true;
	// defer: Der Browser zeichnet die Seite, statt auf die Scripts zu
	// warten. Reihenfolge und DOMContentLoaded bleiben erhalten — die
	// Scripts laufen in Ausgabereihenfolge, bevor das Ereignis kommt.
	echo '<script defer src="' . wire('config')->urls->templates
	   . versionsverwaltung($link) . '"></script>' . "\n";
}
