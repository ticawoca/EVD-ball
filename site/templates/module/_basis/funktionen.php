<?php

namespace ProcessWire;

/**
 * Funktionen, die überall gebraucht werden — nicht nur beim Seitenaufbau
 *
 * Geladen von site/init.php, also im Frontend, im Backend, in Migrationen
 * und auf der Kommandozeile. Bis November 2026 standen sie in
 * _functions.php, die nur head.php lädt. Hanna-Codes rufen sie aber
 * überall dort auf, wo ein Feld formatiert wird: beim Indexieren der
 * Suche (Speichern im Backend), in Lister-Spalten, in Migrationen. Dort
 * brach das Speichern dann mit einem Fehler ab.
 *
 * Wer sie benutzt:
 *
 *   email()            Hanna-Code [[email]] (adresse/migrate.php),
 *                      Kopfzeile, Footer-Adresse, Team
 *   emailsSchuetzen()  Hanna-Codes [[impressum]], [[datenschutz]]
 *                      (it-recht/migrate.php)
 *   phone()            Hanna-Code [[phone]], Footer-Adresse, Team
 *
 * Im Namespace ProcessWire wie alle anderen Dateien. Die Hanna-Codes
 * legen die Migrationen mit "namespace ProcessWire;" an (hannaCode() in
 * bausteine.php). Ein von Hand angelegter Hanna-Code ohne diese Zeile
 * findet die Funktionen nicht — dann \ProcessWire\email() schreiben.
 */

/**
 * Erzeugt einen verschleierten E-Mail-Link, der erst per JavaScript im Browser
 * wieder korrekt zusammengesetzt wird. Dadurch wird das einfache Auslesen
 * durch E-Mail-Harvester verhindert.
 *
 * Parameter:
 * $email         – die tatsächliche E-Mail-Adresse
 * $class         – zusätzliche Klassen für das <a>-Element
 * $label         – sichtbarer Linktext (optional)
 * $labelIsEmail  – wenn true: Linktext = E-Mail (falls kein Label angegeben)
 *
 * Hinweis:
 * Die Verschleierung erfolgt durch Umwandlung jedes Zeichens in einen
 * ASCII-Wert, Addition eines Keys und anschließendes Reverse des Arrays.
 * Das entschlüsselt nur das jQuery-Skript vollständig.
 */
function email($email = "", $class = "", $label = "", $labelIsEmail = false) {
		 if (!$email) return "";
 
		 // Key für Verschlüsselung – frei änderbar
		 $key = 7;
 
		 // Email in ASCII-Werte umwandeln und verschlüsseln
		 $chars = str_split($email);
		 $encoded = [];
 
		 foreach ($chars as $ch) {
				 $encoded[] = ord($ch) + $key;
		 }
 
		 // Reihenfolge umdrehen
		 $encoded = array_reverse($encoded);
 
		 $code_string = implode(',', $encoded);
 
		 // js-email bleibt Pflicht, Rest ist frei
		 $classes = trim("js-email " . $class);
 
		 // Prüfen, ob das Label die E-Mail wäre
		 $labelShouldBeEmail = ($labelIsEmail === true || $label === $email);
 
		 // Fallback für Label
		 if (!$label || $labelShouldBeEmail) {
				 // Kein Klartext der Mail im HTML!
				 // Platzhalter, der später per jQuery ersetzt wird.
				 $label = "E-Mail schreiben";
		 }
 
		 return '<a href="/" class="' . htmlspecialchars($classes) . '" data-code="' . htmlspecialchars($code_string) . '" data-key="' . $key . '" data-set-label="'.($labelShouldBeEmail ? '1' : '0').'">'
				 . htmlspecialchars($label) .
				 '</a>';
 }

/* **************************************************************************************************************** */
/* **************************************************************************************************************** */

/**
 * Verschleiert alle E-Mail-Adressen in fertigem HTML (z. B. Texte der IT-Recht-Kanzlei)
 * mit email():
 *  - vorhandene mailto-Links werden ersetzt (eigener Linktext bleibt erhalten)
 *  - Adressen im Fließtext werden zu Links
 *
 * Benutzung: <?php echo emailsSchuetzen($page->it_impressum); ?>
 */
function emailsSchuetzen($html) {
	if (!$html) return "";

	$mailRegex = '[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}';

	// 1. mailto-Links ersetzen
	$html = preg_replace_callback('#<a\s[^>]*href=(["\'])\s*mailto:([^"\'?]+)[^"\']*\1[^>]*>(.*?)</a>#is', function($m) {
		$address = trim(rawurldecode(html_entity_decode($m[2], ENT_QUOTES, 'UTF-8')));
		$label = trim(html_entity_decode(strip_tags($m[3]), ENT_QUOTES, 'UTF-8'));
		return email($address, "", $label, $label === "" || $label === $address);
	}, $html);

	// 2. Adressen im Text ersetzen – nur außerhalb von Tags und anderen Links
	$parts = preg_split('#(<[^>]*>)#', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
	$inLink = false;
	foreach ($parts as $i => $part) {
		if ($part === '') continue;
		if ($part[0] === '<') {
			if (preg_match('#^<a[\s>]#i', $part)) $inLink = true;
			elseif (preg_match('#^</a\s*>#i', $part)) $inLink = false;
			continue;
		}
		if ($inLink) continue;
		// Entities (z. B. &#64;) vorher auflösen, damit auch kodierte Adressen gefunden werden
		$decoded = html_entity_decode($part, ENT_QUOTES, 'UTF-8');
		if (!preg_match('#' . $mailRegex . '#', $decoded)) continue;
		$pieces = preg_split('#(' . $mailRegex . ')#', $decoded, -1, PREG_SPLIT_DELIM_CAPTURE);
		foreach ($pieces as $j => $piece) {
			$pieces[$j] = ($j % 2) ? email($piece, "", "", true) : htmlspecialchars($piece, ENT_NOQUOTES, 'UTF-8');
		}
		$parts[$i] = implode('', $pieces);
	}

	return implode('', $parts);
}

/* **************************************************************************************************************** */
/* **************************************************************************************************************** */

/**
 * Telefonnummern-Generator
 *
 * Benutzung: <?php echo phone(Telefonnummer, Klasse, Eigener Text – Text ganz deaktivieren: "0"); ?>
 * Beispiel: <?php echo phone("0851 123456", "class"); ?>
 * Anmerkungen: Die Klasse/n und der ausgegebe Text sind optional.
 */
function phone($phone, $class = "", $label = "") {
	// Alles bis auf Zahlen herausfiltern
	$href = preg_replace('/[^\d+]+/', '', $phone);

	// Label (0 = kein Inhalt, "" = default, ansonsten eigener Wert)
	if ($label === "0") {
		$label = "";
	} elseif ($label == "") {
		$label = $phone;
	}

	// aria-label ohne HTML: Ein Label wie "<strong>Service:</strong> 0816…"
	// stand sonst samt Tags im Attribut. Ohne Label die Nummer selbst.
	$aria = htmlspecialchars(trim(strip_tags($label !== "" ? $label : $phone)), ENT_QUOTES);

	// Klassen setzen & Ausgabe der Telefonnummer
	if ($class == "") {
		return "<a href='tel:{$href}' title='Telefon' aria-label='Telefonnummer {$aria} anrufen'>{$label}</a>";
	} else {
		return "<a href='tel:{$href}' class='{$class}' title='Telefon' aria-label='Telefonnummer {$aria} anrufen'>{$label}</a>";
	}
}
