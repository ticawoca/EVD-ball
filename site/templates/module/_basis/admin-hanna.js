/**
 * Hanna-Code-Dialog im Editor (TinyMCE) — Daten aus hanna-dialog.php
 *
 * Über InputfieldTinyMCE.onConfig/onSetup: gilt für jeden Editor, auch
 * für per AJAX nachgeladene in Repeatern und Matrix. Nur Felder mit
 * data-typ-hanna (Feld setzt Hanna-Codes um) bekommen den Knopf.
 *
 * Hervorheben übernimmt TinyMCE selbst (noneditable_regexp): Ein Code
 * wird im Editor zu einem nicht editierbaren <span>, beim Speichern
 * steht wieder der reine Text im Feld.
 */
(function () {
  var hanna = window.ProcessWire && ProcessWire.config.typHanna;
  if (!hanna) return;

  var klasse = 'typ-hanna';

  function maskieren(text) {
    return text.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  }

  // [[name a="1" b='2']] → {name, attrs}; null, wenn kein bekannter Code
  function zerlegen(text) {
    var innen = text.slice(hanna.auf.length, text.length - hanna.zu.length).trim();
    var m = /^([-\w]+)(.*)$/s.exec(innen);
    if (!m || !hanna.codes[m[1]]) return null;
    var attrs = {};
    var re = /([-\w]+)\s*=\s*(?:"([^"]*)"|'([^']*)'|([^\s"']+))/g, a;
    while ((a = re.exec(m[2]))) attrs[a[1]] = a[2] ?? a[3] ?? a[4] ?? '';
    return { name: m[1], attrs: attrs };
  }

  // Leere Attribute weg (dann gilt die Vorgabe des Codes)
  function zusammensetzen(name, werte) {
    var text = hanna.auf + name;
    Object.keys(werte).forEach(function (k) {
      var w = String(werte[k] ?? '').trim();
      if (w === '') return;
      var q = w.indexOf('"') > -1 ? "'" : '"';
      text += ' ' + k + '=' + q + w + q;
    });
    return text + hanna.zu;
  }

  function einfuegen(editor, text, alt) {
    editor.undoManager.transact(function () {
      if (alt) editor.selection.select(alt);
      // nur & < > maskieren: Anführungszeichen bleiben Zeichen im Text
      editor.insertContent(text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'));
    });
    editor.focus();
  }

  // Dialog mit einem Feld je Attribut; alt = vorhandener Code (Ändern)
  function dialog(editor, name, werte, alt) {
    var vorgabe = hanna.codes[name] || {};
    var felder = Object.keys(vorgabe);
    // Attribute, die im Text stehen, der Code aber nicht kennt, behalten
    Object.keys(werte).forEach(function (k) { if (felder.indexOf(k) < 0) felder.push(k); });
    if (!felder.length) {
      if (!alt) einfuegen(editor, zusammensetzen(name, {}));
      return;
    }
    var anfang = {};
    felder.forEach(function (k) { anfang[k] = String(werte[k] ?? vorgabe[k] ?? ''); });
    editor.windowManager.open({
      title: 'Hanna-Code „' + name + '“',
      body: {
        type: 'panel',
        items: felder.map(function (k) {
          // Nicht nur der Name: den übersetzte TinyMCE ("class" → "Klasse")
          return { type: 'input', name: k, label: 'Attribut „' + k + '“' + (vorgabe[k] ? ' (Vorgabe: ' + vorgabe[k] + ')' : '') };
        }),
      },
      initialData: anfang,
      buttons: [
        { type: 'cancel', text: 'Abbrechen' },
        { type: 'submit', text: alt ? 'Ändern' : 'Einfügen', primary: true },
      ],
      onSubmit: function (api) {
        var daten = api.getData();
        // Vorgabewerte nicht ausschreiben — ändert sich die Vorgabe, gilt die neue
        Object.keys(daten).forEach(function (k) { if (daten[k] === String(vorgabe[k] ?? '')) daten[k] = ''; });
        api.close();
        einfuegen(editor, zusammensetzen(name, daten), alt);
      },
    });
  }

  function hatHanna($inputfield) {
    return $inputfield && $inputfield.closest('[data-typ-hanna]').length > 0;
  }

  function einrichten() {
    var mce = window.InputfieldTinyMCE;
    if (!mce || mce.typHannaEingerichtet) return;
    mce.typHannaEingerichtet = true;

    mce.onConfig(function (settings, $editor, $inputfield) {
      if (!hatHanna($inputfield)) return;
      settings.typHanna = true;
      var muster = new RegExp(maskieren(hanna.auf) + '[\\s\\S]*?' + maskieren(hanna.zu), 'g');
      settings.noneditable_regexp = [].concat(settings.noneditable_regexp || [], muster);
      settings.noneditable_class = klasse;
      if (settings.toolbar !== false) {
        settings.toolbar = (settings.toolbar || '').replace(/\s*$/, '') + ' | typhanna';
      }
      settings.content_style = (settings.content_style || '') +
        ' .' + klasse + '{background:#d3eaf2;border-radius:3px;padding:0 2px}' +
        // Zeiger nur, wo ein Klick den Dialog öffnet — auch ausgewählt, sonst
        // gilt dort TinyMCEs cursor:not-allowed für nicht editierbare Elemente
        ' body .' + klasse + '[data-typ-dialog],' +
        ' body .' + klasse + '[data-typ-dialog][data-mce-selected]{cursor:pointer}';
    });

    mce.onSetup(function (editor) {
      // eigene Option: ohne Anmeldung gibt TinyMCE sie nicht heraus
      editor.options.register('typHanna', { processor: 'boolean', default: false });
      if (!editor.options.get('typHanna')) return;

      editor.ui.registry.addMenuButton('typhanna', {
        text: 'Hanna-Code',
        tooltip: 'Hanna-Code einfügen',
        fetch: function (rueckruf) {
          rueckruf(Object.keys(hanna.codes).map(function (name) {
            // Mit Klammern: Den bloßen Namen übersetzte TinyMCE ("address" → "Adresse")
            return { type: 'menuitem', text: hanna.auf + name + hanna.zu, onAction: function () { dialog(editor, name, {}); } };
          }));
        },
      });

      // Codes mit Attributen markieren (für den Zeiger). Die Markierung geht
      // beim Speichern mit dem <span> verloren, es bleibt der reine Text.
      editor.on('SetContent', function () {
        editor.dom.select('.' + klasse, editor.getBody()).forEach(function (span) {
          var code = zerlegen(span.getAttribute('data-mce-content') || span.textContent);
          var mitDialog = code && (Object.keys(hanna.codes[code.name]).length || Object.keys(code.attrs).length);
          if (mitDialog) span.setAttribute('data-typ-dialog', '');
        });
      });

      // Klick auf einen Code: Dialog mit seinen Werten, z. B. nur das Label ändern
      editor.on('click', function (e) {
        var span = editor.dom.getParent(e.target, '.' + klasse);
        if (!span) return;
        var code = zerlegen(span.getAttribute('data-mce-content') || span.textContent);
        if (code) dialog(editor, code.name, code.attrs, span);
      });
    });
  }

  if (window.jQuery) jQuery(einrichten);
  else document.addEventListener('DOMContentLoaded', einrichten);
})();
