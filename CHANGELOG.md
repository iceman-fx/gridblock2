Gridblock²
==========

Changelog
---------
<b>Version 1.0.9</b>
- Zeitsteuerung: Module, Elemente, Abschnitte und Spalten lassen sich im Builder mit "Sichtbar von" und "Sichtbar bis" versehen (Menü am Block). Ein Uhr-Symbol zeigt den Zustand (läuft, geplant, abgelaufen). Ein Cronjob ist nicht nötig; in den Einstellungen abschaltbar.
- Slice-Übersicht: Die Abdunklung eines Offline-Elements liegt nicht mehr über dem Button "Im Vollbild editieren".
- Builder: Vektorkarten werden nach dem Verschieben per Drag&Drop wieder aufgebaut.
- Hero: Bei der Bildausrichtung ist "Mitte" vorausgewählt.

<b>Version 1.0.8</b>
- Zentrale Button-Stile: Neue Einstellung "Button-Stile" (JSON) und Extension Point <code>GRIDBLOCK2_BUTTONS</code>. Hero, CTA, Karten und Formular können diese Stile verwenden; Eckenrundung und Schatten der Buttons lassen sich "Wie Stil" übernehmen oder abweichend setzen.
- Hero: Horizontaler Abstand des Textes ("Geteilt") und Ausrichtung des Bildes je Gerät; Abstand in den Stufen Sehr klein bis Sehr groß. Früher gespeicherte Werte wirken weiter.
- Hero: Bei "Geteilt" wirkt die Ausrichtung des Bildes wieder (das Bild ragte über seine Spalte hinaus); der Videoplayer bleibt in der Höhe der Bildfläche und hat bei "Geteilt" keine runden Ecken mehr.
- Formular: Vorlagen "Kontaktformular" und "Bewerbungsformular", Breite je Feld (halbe Zeile), Button-Stil für den Absendebutton.
- Karten: Button mit zentralem Stil, eigenem Text und Position neben oder unter dem Text.
- Builder: Die Vorschau für Tablet und Smartphone berücksichtigt <code>@media</code>-Regeln und Höhen in <code>vh</code> der Elemente besser; Geräte-Auswahlfelder funktionieren auch nach "Abbrechen" wieder.
- Hinweis für bestehende Installationen: Die Änderungen an den Custom-Elementen (Hero, CTA, Karten, Formular) wirken nur bei Neuinstallationen. Der Ordner <code>redaxo/data/addons/gridblock2/elements/</code> wird bei einem Update nicht überschrieben; dort die Dateien bei Bedarf aus <code>data/elements/</code> des Addons übernehmen.

<b>Version 1.0.7</b>
- Builder deutlich schneller: Einstellungsformulare werden erst beim Öffnen in die Seite eingesetzt, Vorschauen erst geladen, wenn sie in den sichtbaren Bereich kommen, Geräte-Felder und Farbwähler in geschlossenen Formularen starten erst beim Öffnen.
- Builder: Nach "Block übernehmen" bleibt die Ansicht an der bisherigen Scrollposition (normal und im Vollbild).
- Builder: CKEditor-Auswahlfelder bleiben nach dem Schließen eines Editors nutzbar; die Element-Toolbar passt auch in schmale Spalten; die Vorschau berücksichtigt Geräte-Felder und volle Breite.
- Multidevice-Feld: Das Feld bleibt sichtbar (z-index nie unter 1).
- Hero: Abdunklung mit Typ und Stärke, Rasterbreite bei "Vollflächig", Textblockbreite bei "Geteilt" ohne Randabstand; der Randabstand nimmt bei "Geteilt" unter 1600 px schneller ab; das Bild ist mobil auch in Safari (iPhone) sichtbar.
- Zitat "Streifen": schmale Scrollleiste in neutralem Grau.
- Hinweis für eigene Skripte: Felder der Einstellungsformulare stehen bis zum ersten Öffnen in einem <code>&lt;template data-gb-parked&gt;</code> und sind beim Laden der Seite nicht per DOM-Abfrage erreichbar; Inline-Skripte darin laufen erst beim ersten Öffnen.
- Hinweis für bestehende Installationen: Die Änderungen an den Custom-Elementen (Hero, Zitat) wirken nur bei Neuinstallationen. Der Ordner <code>redaxo/data/addons/gridblock2/elements/</code> wird bei einem Update nicht überschrieben; dort die Dateien bei Bedarf aus <code>data/elements/</code> des Addons übernehmen.

<b>Version 1.0.6</b>
- Projektfarben-Auswahl zentral: Neue Funktionen <code>Gridblock2Palette::field()</code> (Farbfeld mit Palette), <code>select()</code> (Auswahl für Button-Farben), <code>resolve()</code> und <code>assets()</code>. Hero, CTA, Karten und die Contentsettings nutzen sie statt eigener Kopien, eigene Module können das Feld ebenfalls ausgeben (siehe Hilfe, "Palettenfeld in eigenen Modulen").
- Das JavaScript und CSS der Palette-Auswahl ist ausgelagert (<code>gb-palette.js</code>, <code>gb-palette.css</code>). Es wird nur noch geladen, wenn ein Palettenfeld ausgegeben wird; der Builder lädt es bei Bedarf nach und bindet den Palette-Code nicht mehr im Builder-JS mit ein.
- Builder: Beim Klick auf "Übernehmen" (Bearbeiten und Einstellungen) werden die Felder mit der Prüfung des Browsers geprüft. Bei einem ungültigen Wert bleibt das Fenster offen und die Meldung erscheint am Feld, Reiter, Abschnitte und Repeater-Zeilen klappen dafür auf. Bisher ließ sich der Block anschließend ohne sichtbare Meldung nicht speichern. Ungültige Zahlen-, E-Mail- und URL-Werte in ausgeblendeten Feldern werden geleert.
- Sektion: Der Inhalt liegt in einer eigenen Ebene (<code>div.gb-el-section-content</code>), damit ein Hintergrund-Element der Sektion nicht über dem Inhalt liegt. Eigene CSS-Selektoren mit <code>.gb-el-section-box &gt; …</code> bitte prüfen.
- Custom-Elemente: Hero, Karten und CTA zeigen ohne die neuen Palette-Funktionen einfache Farbwähler, statt mit einem PHP-Fehler abzubrechen; Bildercollage: der begrenzte Z-Index steht auch im Feld; <code>custom/README.md</code> beschreibt Farbfelder mit Projektfarben und die Feldprüfung
- Hinweis für bestehende Installationen: Die Änderungen an Sektion und Custom-Elementen wirken nur bei Neuinstallationen. Der Ordner <code>redaxo/data/addons/gridblock2/elements/</code> wird bei einem Update nicht überschrieben; dort die Dateien bei Bedarf aus <code>data/elements/</code> des Addons übernehmen.

<b>Version 1.0.5</b>
- Multi-Link: Die Felder für E-Mail, Telefon und URL sind jetzt normale Textfelder (mit passender Tastatur auf Mobilgeräten) statt <code>type="email|tel|url"</code>. Ein ungültiger Wert in einem ausgeblendeten Feld (z. B. nach dem Wechsel des Linktyps) blockierte sonst das Speichern des Blocks im Vollbild.
- Die generierten CSS-Dateien (<code>gb-elements.generated.css</code>, <code>gb-native-grid.generated.css</code>) werden minimiert geschrieben (Kommentare und überflüssige Leerzeichen entfallen); die <code>style.css</code> der Elemente bleibt unverändert

<b>Version 1.0.4</b>
- Vorschau: Variablen mit verschachtelten Klammern (z. B. <code>clamp(24px, 4vw, calc(var(--x) * 2.2))</code>) gingen verloren, wenn ein anderes Addon sie über <code>GRIDBLOCK2_PREVIEW_CSS</code> in einem Block für <code>html</code>/<code>body</code> lieferte (Folge: Überschriften fielen in der Vorschau auf die Browsergröße zurück). Die Deklarationen werden jetzt klammer- und anführungszeichenbewusst getrennt.

<b>Version 1.0.3</b>
- Repeater (HTML-Repeater-Werkzeug): Wird der Repeater in einer MBlock-Zeile eingesetzt, werden gespeicherte Zeilen jetzt beim Laden aus dem gespeicherten JSON aufgebaut. Bisher zeigte er nur eine leere Zeile, und beim Speichern gingen die Daten verloren.
- Repeater: Das Hinzufügen über die Leerzeile eines verschachtelten Repeaters wirkt nur noch im eigenen Repeater; neue Option <code>minRows</code> (Mindestzeilenzahl, Entfernen gesperrt)
- Die mitgelieferten FM-Helper-Werkzeuge (Datumswähler, MultiDevice-Input/-Select, Multi-Link, Repeater, Farbwähler) sind mit dem Addon _fm_helper abgeglichen; die .min-Dateien tragen einen Kopf mit Version und Quelle

<b>Version 1.0.2</b>
- Builder: Deutlich schnelleres Laden des Builders bei Seiten mit vielen Blöcken. Auf einer Seite mit rund 40 Blöcken blockierte der Browser bis zu 100 Sekunden, weil beim Laden alle Auswahlfelder (rund 490), Slider und Farbwähler der versteckten Einstellungs-Formulare initialisiert wurden (je Auswahlfeld ein Neuberechnen der gesamten Seite). Jetzt werden sie erst beim Öffnen des jeweiligen Fensters aufgebaut (Ladezeit der Seite dort von über 100 auf etwa 4 Sekunden), beim Aufbau wird die Block-Liste kurz eingefroren, damit das Öffnen schnell bleibt
- Builder: Slider mit Einheit werden nicht mehr per Inline-Skript beim Laden, sondern über das Attribut <code>data-gb-slider-unit</code> beim Öffnen initialisiert
- Builder: Die Farbvorschau der Paletten-Auswahl (Hero, Karten, CTA) wird beim Öffnen zuverlässig aufgebaut

<b>Version 1.0.1</b>
- Bugfixing: Farbwähler: Bei leerem Feld zeigt die Farbvorschau jetzt "keine Farbe" an
- Paket: Beim Hochladen in den Installer werden die Ordner <code>.git</code> und <code>docs</code> ausgeschlossen (<code>installer_ignore</code>)

<b>Version 1.0.0</b>
- Synchronizer: Der Abgleich läuft im Backend nur noch, wenn er aktiviert ist, höchstens alle 10 Sekunden und nie parallel (nicht blockierende Sperre über eine Stempeldatei im Daten-Ordner). Außerdem startet GB² bei Frontend- und Medien-Requests keine Session mehr: bisher wurde bei jedem Request mit Backend-Cookie die Session gestartet und gesperrt, auch bei ausgeschaltetem Synchronizer, wodurch sich parallele Requests (z. B. viele Vorschaubilder im Backend) gegenseitig blockieren konnten
- Builder: Der Vollbildmodus bleibt nach "Block übernehmen" zuverlässig erhalten. Bisher galt nur ein Merker im Browser, der nach 15 Sekunden verfiel (bei langsamer Antwort des Servers blieb der Vollbildmodus danach aus); jetzt wird der Marker <code>gbfs</code> beim Absenden zusätzlich an die Adresse des Formulars gehängt (der Merker im Browser gilt 60 Sekunden)
- Neu: Favoriten. Elemente, Sektionen, Spalten oder alle Elemente eines Bausteins samt Inhalten speichern (Kebab-Menü des Blocks oder Stern-Button neben "Vollbild starten") und über den neuen Reiter "Favoriten" im Fenster "Element hinzufügen" jederzeit wieder einfügen; Suchen, Umbenennen und Löschen direkt im Reiter, der Reiter erscheint erst, wenn es Favoriten gibt
- Favoriten: eigene Tabelle <code>rex_gridblock2_presets</code> (wird bei Installation/Update und bei Bedarf automatisch angelegt), neues Recht "Favoriten speichern und löschen" (<code>gridblock2[favorites]</code>), Einstellung "Modus" (projektweit, benutzerbasiert oder beim Speichern wählbar) und bei MultiSite Zuordnung je Domain sowie optional domainübergreifend; Administratoren verwalten alle Favoriten unter "Favoriten" im Addon (Suche, Filter, Sortierung, Sammelaktionen)
- Favoriten: Beim Einfügen werden Elemente, die der Benutzer oder die Domain nicht nutzen darf, übersprungen und in einer Meldung genannt; Meldungen erscheinen als kleiner Hinweis unten mittig, Fehler sind lesbar statt nur "500"
- Favoriten: gehärtet gegen fremde Zugriffe (Rechte und Sichtbarkeit serverseitig bei jeder Aktion, CSRF-Schutz, Schreibaktionen nur per POST, geprüfte Daten und Größen, Obergrenze je Benutzer, Benutzer ohne Admin-Recht speichern nur für ihre Domain)
- Favoriten: Die Reiter im Fenster "Element hinzufügen" sind per Tastatur bedienbar (Pfeil links/rechts, Pos1/Ende, Pfeil runter/hoch in die Liste) und mit ARIA-Tabs ausgezeichnet
- Builder: Die Einstellungen (z. B. Spalten-Einstellungen) öffnen immer mit aktivem ersten Reiter; bei Spalten, die nachträglich durch eine geänderte Spaltenverteilung entstanden, war bisher kein Reiter aktiv und der Inhalt erst nach einem Klick auf einen Reiter sichtbar
- Builder: Der Button für die Spalten-Einstellungen bleibt unsichtbar, solange das Bearbeiten-Fenster eines Elements in dieser Spalte offen ist (gesperrt, aber beim Überfahren sichtbar)
- Builder: Ein per Drag &amp; Drop in eine Sektion oder Spalte verschobenes Element fügt über sein "+" jetzt in dieselbe Liste ein (vorher landete das neue Element in der alten Liste, also außerhalb der Sektion)
- Builder: Bei aktivem "Hinzufügen zwischen den Elementen" erscheint der Button auch nach dem letzten Element jeder Liste (auch innerhalb von Sektion und Spalten), der Button "Element hinzufügen" unten links entfällt dann
- Builder: Deutlich schnelleres Öffnen der Bearbeiten-Fenster und Einstellungen (Sidebar). Auf einer Seite mit rund 200 Auswahlfeldern dauerte das Öffnen der Sektions-/Spalten-Einstellungen etwa 3 Sekunden, jetzt unter 0,1 Sekunden: Die Contentsettings-Initialisierung (Auswahlfelder, Slider, Farbwähler, Tooltips) arbeitet nur noch im geöffneten Bereich statt auf der ganzen Seite, bereits initialisierte Formulare und Auswahlfelder werden beim Öffnen nicht erneut aufgebaut (das erzwang pro Auswahlfeld ein Neuberechnen der Seitenhöhe), die Auswahlfeld-Breite kommt per CSS, das künstliche Resize-Ereignis nach dem Öffnen entfällt (nur noch bei Karten-Widgets), die Farbwähler werden erst nach dem Einblenden des Fensters angehängt, und das Formular erhält seinen Fokus sofort statt erst nach der Animation
- Builder: Sidebar ohne Andocken (Backdrop und Einblenden) startet schneller; bei Sidebar-Bearbeitung mit Live-Vorschau bleibt der Hintergrund des Elements transparent, damit z. B. weißer Text auf einer Sektion mit Hintergrundfarbe lesbar bleibt
- Alt-Text der Bilder (Hero, Karten, Bildercollage): Es gilt der Haken "med_decorative" (leerer Alt-Text), sonst das Medienfeld "med_alt", sonst der Titel des Mediums. Fehlen die Felder, bleibt es beim Titel. Der Einrichtungs-Assistent kann die beiden Felder im Medienpool anlegen (Addon metainfo, Vorauswahl aktiv) und auf Wunsch den Titel einmalig in leere "med_alt"-Felder kopieren; die Hilfe enthält die drei Zeilen zum Kopieren in eigene Module
- Neues Custom-Element "Bildercollage": Bilder frei auf einer Fläche anordnen (Ziehen oder Pfeiltasten), je Bild Format, Eckenrundung, Schatten, Z-Index und Parallax, Lightbox, Maus-Over-Effekte; Eckenrundung abgerundet/Pille/rund mit eigenem CSS; statische Live-Vorschau im Builder
- Builder: Neben "Block übernehmen" in der Vollbild-Leiste sitzt ein Button mit Speichern-Symbol ("Block speichern und schließen"), der den Slice speichert und den Editiermodus verlässt, ohne das Vollbild vorher zu beenden
- Karten: Liste und Einträge sind gegen Theme-Regeln für <code>ul</code>/<code>li</code> abgesichert (z. B. <code>.content ul { margin-left: 20px }</code>), die die Karten nach rechts versetzten
- Hero: Neue Dachzeile (kleine Zeile über der Überschrift, einklappbarer Bereich), Haken "fett" je für Text, Dachzeile und Pluspunkte, eigene Farben für Text, Dachzeile und Pluspunkte (Pluspunkte ohne eigene Farbe wie bisher in der Textfarbe), frei einstellbare maximale Breite des Textblocks (Zahl in px oder %) und alle Button-Angaben (Buttons, Hover-Effekt, Eckenrundung) in einer Klappbox. Die Pluspunkt-Position "Über der Überschrift" ist nicht mehr wählbar (ersetzt durch die Dachzeile), bereits gespeicherte Heros mit dieser Position bleiben unverändert. Bestehende Heros sehen unverändert aus
- Hero: Alle Abdunklungs-Verläufe beginnen jetzt bei voller Deckkraft (100 %) statt bei 70 bis 85 %, damit der Start besser abgedeckt ist; neue Abdunklungen "Verlauf von links" und "Verlauf von rechts"
- Vorschau-CSS aus anderen Addons (<code>GRIDBLOCK2_PREVIEW_CSS</code>): <code>html:root</code> sowie Regeln auf <code>html</code> und <code>body</code> wirken jetzt auch in der Shadow-DOM-Vorschau (bisher entstand aus <code>html:root</code> ein ungültiger Selektor und der ganze Block entfiel), <code>@font-face</code>-Regeln werden in die Seite übernommen, und der Extension-Point wird je Anfrage nur einmal ausgeführt. Aus den <code>html</code>-/<code>body</code>-Regeln werden dabei <code>background</code>, <code>padding</code>, <code>margin</code>, <code>scroll-padding</code>, <code>overflow</code>, <code>height</code>, <code>min-height</code> und <code>max-height</code> entfernt, damit der Vorschau-Container keinen weißen Seitenhintergrund bekommt (anpassbar über den neuen Extension-Point <code>GRIDBLOCK2_PREVIEW_CSS_HOST_IGNORE</code>); Regeln für <code>.gb2-preview-body</code> werden jetzt auch aus dem CSS des Extension-Points übernommen, sodass ein Addon den Seitenhintergrund des Builder-Bereichs selbst mitliefern kann
- Builder: Die Linie des "Hinzufügen zwischen den Elementen"-Buttons ist nur noch 60 % breit
- Builder: Der Button "Vollbild" heißt jetzt "Vollbild starten"
- Neues Custom-Element "Karten": fünf Darstellungen (Klassisch, Offen, Bildkachel, Bildkachel mit Button, Kompakt), Kartenbreite statt fester Spaltenzahl, Ausrichtung, Bildformat und -größe, Projektfarben, Schatten und Rundung wählbar
- Hero: Pluspunkte auch zwischen Text und Buttons sowie untereinander darstellbar; Bilder der Infokarten füllen ihre Hülle sauber, Hover-Textfarbe der umrandeten Buttons (auch im Call-to-Action) passt zur gewählten Palettenfarbe
- Formular: Feldtyp "Datum" mit wählbarer Datumsart (Datum, Kalenderwoche, Monat)
- Repeater: neue Option <code>minRows</code> (Mindestzahl der Zeilen)
- Öffentliche API für Templates und Module: <code>rex_gridblock2::getPaletteColors()</code>, <code>getPaletteColor($key)</code>, <code>getNativeGridCssUrl()</code>, <code>getElementsCssUrl()</code>; neues Hilfe-Thema "API"
- Projektfarben in Contentsettings: neue Option <code>"palette": "colors"</code> liefert immer die Farbe statt der Klasse (für Rahmen- und Trennerfarbe)
- Werte für den nativen Spalten-Abstand jetzt als JSON-Objekt (<code>{"md": {"label": "Mittel", "value": "24px"}}</code>) mit Prüfung beim Speichern; das bisherige Zeilenformat wird weiterhin gelesen
- Einstellungen vorgeben: Für vorgefertigte Installationspakete liest das Addon bei der Erstinstallation optional <code>install/settings.json</code> (Vorlage: <code>install/settings.json.example</code>); der Einrichtungsassistent gilt dann als erledigt
- Builder: neue Einstellung "Hinzufügen-Button zwischen den Elementen" (bei aktiven Layouthilfen), mit Trennlinie und Button zwischen den Elementen, auch auf Touch-Geräten bedienbar
- Builder: Vollbild bleibt nach einem harten Neuladen der Seite erhalten (Marker als URL-Parameter <code>gbfs</code>, der Anker der Seite bleibt erhalten)
- Builder: Vollbild sperrt den Seiten-Scroll nach dem Speichern nicht mehr dauerhaft, doppelte Palettenfelder beim Duplizieren von Repeater-Zeilen behoben, Kebab-Menü öffnet bei wenig Platz nach oben, Selbsttest der Palettenfelder im REDAXO-Debug-Modus
- Spaltenvorlagen: Die Löschsperre und die Anzeige "in Verwendung" erkennen jetzt auch Vorlagen, die im neuen Builder verwendet werden (bisher nur das alte Gridblock-1-Format); die Reihenfolge wird beim Speichern ohne Lücken neu nummeriert, beim Löschen werden auch die Contentsettings-Ordner der Vorlage entfernt
- Einstellungen: Die beiden Schalter "Hinzufügen in Sektion/Spalten" und "Hinzufügen zwischen Elementen" haben jetzt eine Beschriftung links; "Vollbild-Button in der Slice-Übersicht" und "Vollbild nach Übernehmen" werden auch ohne gespeicherten Wert als aktiv angezeigt (ein Speichern schaltete sie bisher unbemerkt aus)
- Datepicker: Felder mit <code>data-datepicker</code> in den Bearbeitungsfenstern des Builders starten ohne eigenen Aufruf und bekommen automatisch ein Kalender-Symbol (bei <code>data-mode="time"</code> eine Uhr), analog zum Farbwähler
- Hero: neue Einstellung "Eckenrundung der Buttons" (Pille, Abgerundet, Eckig) wie beim CTA-Element; die Pluspunkte im Textstil (nur durch Punkte getrennt) sind gegen Listen-Abstände der Projekt-CSS abgesichert
- Multilink-Feld: neuer Linktyp "Sprunganker" (z. B. <code>#kontakt</code>, ohne Raute eingeben möglich); CTA, Hero und Karten geben ihn als Link auf der gleichen Seite aus (nie im neuen Fenster)
- Hero: neue Darstellung "Geteilt, Bild bis zum Rand" (Text mit Innenabstand, Bild oder Video bündig am Rand und über die volle Höhe, Verhältnis 70:30 bis 30:70, optional schräge Bildkante mit Akzentstreifen in der Hervorhebungsfarbe; das Bildformat gilt für die Bildspalte, den Hintergrund liefert die Sektion). Der Tab "Bild &amp; Video" hat jetzt die einklappbaren Gruppen "Video" und "Sonstiges", der Tab "Text &amp; Buttons" die Gruppe "Farben &amp; Position"
- Sektion: neues Contentsettings-Feld "ID (Sprunganker)" (<code>sectionId</code>); die ID wird am äußeren Element der Sektion ausgegeben, bereinigt auf Buchstaben, Ziffern, <code>-</code> und <code>_</code> (muss mit einem Buchstaben beginnen), damit Sprunganker wie <code>#kontakt</code> ihr Ziel finden

<b>Version 1.0.0-beta1</b>
- Komplett neue Backend-Oberfläche (Builder): eine flache Karten-Liste ersetzt die bisherigen Tabs, mit Live-Vorschau (iframe oder Shadow-DOM), Drag & Drop, Toolbar-Menü, Kopieren/Einfügen, Online/Offline, Vollbild, Sidebar- oder Modal-Bearbeitung und Touch-Bedienung für Tablets
- Neue Kernelemente "Sektion" und "Spalten" für frei kombinierbare, beliebig tief verschachtelbare Layouts, mit eigener Hintergrund-/Abstands-/Rand-Konfiguration je Element und je Spalte
- Spaltenvorlagen legen nur noch die Aufteilung (Breiten, CSS-Klasse) fest; mitgeliefertes natives Grid-CSS und konfigurierbare Spaltenabstände
- Custom-Elemente: Hero-Banner, Call-to-Action, Zitat, Formular (benötigt YForm) und Vector Map (benötigt das Addon vector_maps); Karten-Gruppe und Abstand als Beispiele im Demobereich. Eigene Elemente über Ordner mit <code>element.yml</code> (auch aus anderen Addons)
- Projektfarben-Palette für Farbfelder (Einstellung oder Extension-Point <code>GRIDBLOCK2_PALETTE</code>), Vorschau-CSS aus anderen Addons (<code>GRIDBLOCK2_PREVIEW_CSS</code>)
- Contentsettings mit eigenen Ebenen für Sektion, Spalten-Zeile und Spalte sowie Blockeinstellungen für jeden Block
- Multi-Site (YRewrite): eigene Vorschau-Werte und eigene Element-Auswahl je Domain
- Rechte: Gridblock-Elemente je Rolle freigeben (<code>permission: true</code> in der <code>element.yml</code>); Rolle, Template-Zuordnung und Domain-Auswahl werden auch beim Speichern serverseitig geprüft
- Plugin "contentsettings" & "synchronizer" sind keine separaten Plugins mehr, sondern nativer Bestandteil des Addons; Import/Export von Spaltenvorlagen weiterhin möglich
- Events für Tools im Bearbeiten-Formular (<code>gb2:beforeEdit</code> u. a.)
- Diverse Sicherheits- und Stabilitätsfixes (u. a. CSRF-Schutz der Verwaltungsaktionen, gehärteter ZIP-Import, XSS-Härtung der Contentsettings-Ausgabe, Einrichtungsassistent und PHP-Code von Spaltenvorlagen nur für Administratoren)
- Neue Onlinehilfe mit Suche und modernisierte Einstellungsseiten
- Gridblock 1.x Strukturen weiterhin direkt nutzbar - Umstellung auf GB2-Strukturen passiert transparent beim nächsten Speichern
- Migrationsassistent für den Umstieg von Gridblock 1.x (Spaltenvorlagen, Contentsettings, Modulcode)
- Benötigt REDAXO 5.20 oder neuer
