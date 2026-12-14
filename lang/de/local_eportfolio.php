<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Plugin strings are defined here.
 *
 * @package     local_eportfolio
 * @category    string
 * @copyright   2024 weQon UG <support@weqon.net>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'ePortfolio';
$string['navbar'] = 'ePortfolio';

$string['actions:header'] = 'Aktion ausführen';

// Set db/access - permissions.
$string['eportfolio:view_eport'] = 'ePortfolio anzeigen';

$string['error:noguestaccess'] = 'Sie sind als Gast angemeldet. Der Gastzugriff ist für dieses Plugin nicht erlaubt!';
$string['error:missingcapability'] =
        'Sie haben nicht die erforderlichen Berechtigungen, um auf das Plung "eportfolio" zuzugreifen!';

$string['error:missingconfig'] = 'Bitte kontaktieren Sie Ihre/n Moodle-Administrator/in.';
$string['error:missingconfig:description'] = 'Das ePortfolio wurde noch nicht vollständig konfiguriert. Bitte folgen Sie der Installationsanleitung des Plugins.';
$string['error:missingconfig:gradingteacher'] = 'Rolle für Bewertungen nicht konfiguriert.';
$string['error:missingconfig:studentroles'] = 'Rolle für Teilnehmer/innen nicht konfiguriert.';
$string['error:missingconfig:h5pcapability'] = 'Berechtigung für H5P nicht konfiguriert.';

// Overview.
$string['overview:header'] = 'ePortfolio - Übersicht';

$string['overview:shareoption:share'] = 'Zur Ansicht';
$string['overview:shareoption:grade'] = 'Zur Bewertung';
$string['overview:shareoption:template'] = 'Als Vorlage';
$string['overview:helpfaq:title'] = 'Hilfe & FAQ';

$string['navbar:tab:myeportfolios'] = 'Meine ePortfolios';
$string['navbar:tab:mysharedeportfolios'] = 'Von mir geteilte ePortfolios';
$string['navbar:tab:mysharedeportfoliosgrade'] = 'Von mir zur Bewertung geteilte ePortfolios';
$string['navbar:tab:sharedeportfolios'] = 'Mit mir geteilte ePortfolios';
$string['navbar:tab:sharedeportfoliosgrade'] = 'Mit mir zur Bewertung geteilte ePortfolios';
$string['navbar:tab:sharedtemplates'] = 'ePortfolio Vorlagen';

$string['overview:table:actions'] = 'Aktionen';
$string['overview:table:actions:share'] = 'ePortfolio teilen';
$string['overview:table:actions:edit'] = 'Datei bearbeiten';
$string['overview:table:actions:delete'] = 'Datei löschen';
$string['overview:table:actions:view'] = 'Datei anzeigen';
$string['overview:table:actions:viewgradeform'] = 'Zur Bewertung';
$string['overview:table:actions:undo'] = 'Teilung zurückziehen';
$string['overview:table:actions:undo:template'] = 'Teilung als Vorlage zurückziehen';
$string['overview:table:actions:template'] = 'Diese Vorlage verwenden';
$string['overview:table:actions:feedbackfile'] = 'Feedback Datei herunterladen';

$string['overview:table:viewfile'] = 'Datei anzeigen';
$string['overview:table:viewcourse'] = 'Kurs anzeigen';
$string['overview:table:viewgradeform'] = 'Zur Bewertung';
$string['overview:table:selection'] = 'Auswahl';
$string['overview:table:filename'] = 'Dateiname';
$string['overview:table:filetimecreated'] = 'Angelegt am';
$string['overview:table:filetimemodified'] = 'Aktualisiert am';
$string['overview:table:filesize'] = 'Größe';
$string['overview:table:coursefullname'] = 'Geteilt im Kurs';
$string['overview:table:instancename'] = 'Aktivität';
$string['overview:table:sharedby'] = 'Geteilt von';
$string['overview:table:participants'] = 'Geteilt mit';
$string['overview:table:sharestart'] = 'Geteilt am';
$string['overview:table:shareend'] = 'Geteilt bis';
$string['overview:table:grading'] = 'Bewertung';
$string['overview:table:graded'] = 'Bewertet?';
$string['overview:table:graded:pending'] = 'Ausstehend';
$string['overview:table:graded:done'] = 'Bewertet mit:';
$string['overview:table:istemplate'] = 'Dieses ePortfolio wurde für andere Nutzer:innen als Vorlage zur Verfügung gestellt.';
$string['overview:table:filedeleted'] = 'Sie haben das ePortfolio aus Ihrer persönlichen Übersicht gelöscht.
 Die zur Bewertung geteilte Datei muss endgültig im Kurs gelöscht werden.';

$string['overview:table:participants:fullcourse'] = 'Geteilt mit allen Teilnehmer/innen im Kurs';
$string['overview:table:participants:enrolled'] = 'Teilnehmer/innen verborgen';
$string['overview:table:participants:courserole'] = 'Kursrolle: ';
$string['overview:table:participants:coursegroup'] = 'Kursgruppe: ';
$string['overview:table:participants:anonymous'] = 'Name verborgen';

$string['overview:eportfolio:quickstart'] = 'Neues Portfolio erstellen';
$string['overview:eportfolio:fileselect'] = 'Dateiauswahl';
$string['overview:eportfolio:uploadnewfile'] = 'H5P-Datei hochladen';
$string['overview:eportfolio:createnewfile'] = 'Neue H5P-Datei anlegen';
$string['overview:eportfolio:downloadfiles'] = 'Ausgewählte ePortfolios herunterladen';

$string['overview:eportfolio:nofiles:my'] =
        'Sie haben noch keine Dateien in Ihrem ePortfolio angelegt oder hochgeladen.';
$string['overview:eportfolio:nofiles:myshared'] =
        'Sie haben noch keine Dateien aus Ihrem ePortfolio zur Ansicht geteilt.';
$string['overview:eportfolio:nofiles:mygrade'] =
        'Sie haben noch keine Dateien aus Ihrem ePortfolio zur Bewertung geteilt.';
$string['overview:eportfolio:nofiles:shared'] = 'Mit Ihnen wurden noch keine ePortfolios zur Ansicht geteilt.';
$string['overview:eportfolio:nofiles:grade'] = 'Mit Ihnen wurden noch keine ePortfolios zur Bewertung geteilt.';
$string['overview:eportfolio:nofiles:template'] = 'Mit Ihnen wurden noch keine Vorlagen geteilt.';

// Customfield.
$string['customfield:name'] = 'ePortfolio';
$string['customfield:description'] = 'Diesen Kurs für ePortfolios freischalten';

// View.
$string['view:header'] = 'Ansicht ePortfolio';
$string['view:eportfolio:button:backtoeportfolio'] = 'Zurück zur Übersicht';
$string['view:eportfolio:button:backtocourse'] = 'Zurück zum Kurs';
$string['view:eportfolio:button:edit'] = 'H5P-Datei bearbeiten';
$string['view:eportfolio:sharedby'] = 'Geteilt von';
$string['view:eportfolio:timecreated'] = 'Angelegt am';
$string['view:eportfolio:timemodified'] = 'Aktualisiert am';
$string['view:eportfolio:filenotfound'] = 'Die gesuchte Datei konnte nicht gefunden werden!';


// Sharing.
$string['sharing:header'] = 'ePortfolio teilen';
$string['sharing:form:step:nocourseselection'] = 'Aktuell ist noch kein Kurs zum Teilen Ihres ePortfolios verfügbar.';
$string['sharing:form:step:courseselection'] = 'Kurs auswählen';
$string['sharing:form:step:activityselection'] = 'Aktivität auswählen';
$string['sharing:form:step:shareoptionselection'] = 'Art der Teilung';
$string['sharing:form:select:hint'] = 'Bitte einen Kurs auswählen';
$string['sharing:form:step:userselection'] = 'Teilnehmer/innen auswählen';
$string['sharing:form:step:confirm'] = 'ePortfolio teilen';
$string['sharing:form:courseselection'] = 'Kurs zum Teilen auswählen';
$string['sharing:form:courseselection:desc'] = 'Bitte wählen Sie einen Kurs aus, in dem Sie Ihr ePortfolio teilen möchten. Sie können nur Kurse auswählen, die als ePortfolio-Kurs markiert sind und in denen Sie eingeschrieben sind.';
$string['sharing:form:shareoptionselection'] = 'Art der Teilung auswählen';
$string['sharing:form:sharedcourses'] = 'Aktuell ausgewählter Kurs';
$string['sharing:form:sharedcourses_help'] = 'Sie könne nur Kurse auswählen, in denen Sie eingeschrieben sind.';
$string['sharing:form:select:allcourses'] = 'Alle Kurse';
$string['sharing:form:select:singlecourse'] = 'Kurs auswählen';
$string['sharing:form:shareoption'] = 'Art der Teilung';
$string['sharing:form:select:share'] = 'Zur Ansicht';
$string['sharing:form:select:grade'] = 'Zur Bewertung';
$string['sharing:form:select:template'] = 'Als Vorlage';
$string['sharing:form:enddate:enable'] = 'Enddatum setzen';
$string['sharing:form:enddate:label'] = 'Datumsauswahl aktivieren';
$string['sharing:form:enddate:select'] = 'Verfügbar bis';
$string['sharing:form:sharedactivity'] = 'Aktivität auswählen';
$string['sharing:form:sharedactivity:desc'] =
        'Bitte wählen Sie die Aktivität aus, für die Sie Ihr ePortfolio zur Bewertung freigeben möchten.';
$string['sharing:form:sharedactivity:error'] = 'Bitte eine Aktivität auswählen';
$string['sharing:form:sharedactivity:select'] = 'Aktivität wählen';
$string['sharing:form:sharedusers'] = 'ePortfolio für den gesamten Kurs oder ausgewählte Nutzer:innen freigeben';
$string['sharing:form:select:pleaseselect'] = 'Bitte wählen';
$string['sharing:form:fullcourse'] = 'ePortfolio teilen mit';
$string['sharing:form:select:fullcourse'] = 'alle im Kurs';
$string['sharing:form:select:targetgroup'] = 'ausgewählte Nutzer:innen';
$string['sharing:form:roles'] = 'Verfügbare Rollen';
$string['sharing:form:roles_help'] = 'Nur Nutzer:innen mit dieser Rollenzuweisung können das ePortfolio ansehen.';
$string['sharing:form:enrolledusers'] = 'Verfügbare Teilnehmer:innen';
$string['sharing:form:enrolledusers_help'] = 'Nur explizit ausgewählte Nutzer:innen können das ePortfolio ansehen.';
$string['sharing:form:groups'] = 'Verfügbare Kursgruppen';
$string['sharing:form:groups_help'] =
        'Nur die zugewiesenen Nutzer:innen der ausgewählten Kursgruppen können das ePortfolio ansehen.';
$string['sharing:form:nousersselected'] = 'Wählen Sie mindestens eine Rolle, eine Person oder eine Gruppe aus oder teilen Sie das ePortfolio mit dem ganzen Kurs.';

$string['sharing:alreadyshared:info'] = 'Das ePortfolio wurde bereits in folgenden Kursen geteilt:';
$string['sharing:alreadyshared:course'] = 'Kurs';
$string['sharing:alreadyshared:shareoption'] = 'Art der Teilung';

$string['sharing:share:successful'] = 'Das ePortfolio wurde erfolgreich im ausgewählten Kurs geteilt!';
$string['sharing:share:inserterror'] = 'Beim Teilen des ePortfolios ist ein Fehler aufgetreten. Bitte versuchen Sie es erneut!';
$string['sharing:share:alreadyexists'] = 'Das ePortfolio wurde bereits unter den gleichen Bedingungen geteilt!';

// Forms general.
$string['form:field:required'] = 'Bitte dieses Feld ausfüllen!';
$string['form:cancelled'] = 'Die Aktion wurde abgebrochen!';

// Upload form.
$string['uploadform:header'] = 'H5P-Datei hochladen';
$string['uploadform:title'] = 'Titel/Bezeichnung';
$string['uploadform:description'] = 'Beschreibung';
$string['uploadform:file'] = 'Datei auswählen';
$string['uploadform:save'] = 'Datei hochladen';
$string['uploadform:template:header'] = 'Diese Datei als Vorlage zur Verfügung stellen';
$string['uploadform:template:check'] = 'Als Vorlage bereitstellen';
$string['uploadform:template:check_help'] =
        'Wenn Sie das Portfolio als Vorlage teilen, können andere Nutzer:innen dieses kopieren und verwenden.';
$string['uploadform:template:checklabel'] = 'Datei als Vorlage hochladen';
$string['uploadform:successful'] = 'Die Datei wurde erfolgreich hochgeladen';
$string['uploadform:error'] = 'Beim Hochladen der Datei ist ein Fehler aufgetreten! Bitte versuchen Sie es erneut!';
$string['uploadform:cancelled'] = 'Die Aktion wurde abgebrochen!';

// Create new H5P file.
$string['create:header'] = 'ePortfolio - Neue H5P-Datei anlegen';
$string['contenteditor'] = 'Inhaltseditor';
$string['create:success'] = 'Der H5P Inhalt wurde erfolgreich erstellt.';
$string['create:error'] = 'Es trat bei der Erstellung des Inhalts ein Fehler auf.';
$string['create:library'] = 'Auswahl Bibliothek';
$string['h5plibraries'] = 'H5P Bibliotheken';

// Edit H5P file.
$string['edit:header'] = 'ePortfolio - bearbeiten';
$string['edit:saveandreturn'] = 'Speichern und verlassen';
$string['edit:success'] = 'Der H5P Inhalt wurde erfolgreich aktualisiert.';
$string['edit:error'] = 'Beim Speichern der Änderungen trat ein Fehler auf!';
$string['edit:confirmcancel:title'] = 'Nicht gespeicherte Änderungen gehen verloren!';
$string['edit:confirmcancel:message'] = 'Sind Sie sicher, dass Sie das Formular verlassen möchten?';

// Delete files & Undo shared files.
$string['undo:header'] = 'Geteiltes ePortfolio zurückziehen';
$string['undo:confirm'] = 'Bestätigen';
$string['undo:checkconfirm'] = 'Möchten Sie die Teilung für das ausgewählte ePortfolio wirklich zurückziehen?';
$string['undo:success'] = 'Die Freigabe wurde zurückgezogen.';
$string['undo:error'] = 'Beim Zurückziehen der Teilung ist ein Fehler aufgetreten! Bitte versuchen Sie es erneut!';
$string['delete:header'] = 'ePortfolio löschen';
$string['delete:confirm'] = 'Bestätigen';
$string['delete:nocourses'] = 'In keinen Kursen geteilt.';
$string['delete:checkconfirm'] = 'Möchten Sie das ausgewählte ePortfolio wirklich löschen?';
$string['delete:success'] = 'Das ePortfolio wurde erfolgreich gelöscht!';
$string['delete:error'] = 'Beim Löschen des ePortfolios ist ein Fehler aufgetreten! Bitte versuchen Sie es erneut!';
$string['use:template:header'] = 'ePortfolio Vorlage verwenden';
$string['use:template:confirm'] = 'Bestätigen';
$string['use:template:checkconfirm'] = 'Möchten Sie die ausgewählte ePortfolio Vorlage verwenden?';
$string['use:template:success'] = 'Die Vorlage wurde erfolgreich zur weiteren Verwendung in Ihr ePortfolio kopiert!';
$string['use:template:error'] = 'Beim Kopieren der Vorlage ist ein Fehler aufgetreten! Bitte versuchen Sie es erneut!';

// Events.
$string['event:eportfolio:viewed:name'] = 'ePortfolio Ansicht';
$string['event:eportfolio:shared:name'] = 'ePortfolio Teilung';
$string['event:eportfolio:created:name'] = 'ePortfolio erstellt';
$string['event:eportfolio:edited:name'] = 'ePortfolio bearbeitet';
$string['event:eportfolio:deleted:name'] = 'ePortfolio gelöscht';
$string['event:eportfolio:viewed'] =
        'The user with the id \'{$a->userid}\' viewed the ePortfolio {$a->filename} (fileid: \'{$a->fileid}\')';
$string['event:eportfolio:shared:share'] =
        'The user with the id \'{$a->userid}\' shared the ePortfolio {$a->filename} (fileid: \'{$a->fileid}\')';
$string['event:eportfolio:shared:grade'] =
        'The user with the id \'{$a->userid}\' shared the ePortfolio {$a->filename} for grading (fileid: \'{$a->fileid}\')';
$string['event:eportfolio:shared:template'] =
        'The user with the id \'{$a->userid}\' shared the ePortfolio {$a->filename} as template (fileid: \'{$a->fileid}\')';
$string['event:eportfolio:undo'] =
        'The user with the id \'{$a->userid}\' withdrawn the sharing of the ePortfolio {$a->filename} (fileid: \'{$a->fileid}\')';
$string['event:eportfolio:created'] =
        'The user with the id \'{$a->userid}\' created a new ePortfolio {$a->filename} (fileid: \'{$a->fileid}\')';
$string['event:eportfolio:edited'] =
        'The user with the id \'{$a->userid}\' edited the ePortfolio {$a->filename} (fileid: \'{$a->fileid}\')';
$string['event:eportfolio:deleted'] =
        'The user with the id \'{$a->userid}\' deleted ePortfolio {$a->filename} (fileid: \'{$a->fileid}\')';

// Message provider.
$string['messageprovider:sharing'] = 'Mitteilung über ein geteiltes ePortfolio';
$string['message:emailmessage'] =
        '<p>Mit Ihnen wurde ein ePortfolio geteilt. Art der Teilung: {$a->shareoption}<br>Geteilt von: {$a->userfrom}<br>
ePortfolio: {$a->filename}<br>URL: <a href="{$a->viewurl}">{$a->viewurl}</a></p>';
$string['message:smallmessage'] =
        '<p>Mit Ihnen wurde ein ePortfolio geteilt. Art der Teilung: {$a->shareoption}<br>Geteilt von: {$a->userfrom}<br>
ePortfolio: {$a->filename}<br>URL: <a href="{$a->viewurl}">{$a->viewurl}</a></p>';
$string['message:subject'] = 'Mitteilung über ein geteiltes ePortfolio';
$string['message:contexturlname'] = 'Geteiltes ePortfolio anzeigen';

// Download ePortfolio.
$string['download:error'] = 'Es konnten keine Dateien gefunden werden!';

// Settings.
$string['settings:general'] = 'Einstellungen';
$string['settings:gradingteacher'] = 'Rolle für Bewertungen';
$string['settings:gradingteacher:desc'] = 'Bitte wählen Sie die Rolle/n aus, die in der Aktivität "ePortfolio"
zur Bewertung geteilte ePortfolios bewerten dürfen.';
$string['settings:studentroles'] = 'Rolle für Teilnehmer/innen';
$string['settings:studentroles:desc'] = 'Bitte wählen Sie die Rolle/n aus, in denen Ihre Teilnehmer/innen
im Kurs eingeschrieben sind.';
$string['settings:globalnavbar:enable'] = 'Eintrag Hauptnavigation';
$string['settings:globalnavbar:enable:desc'] = 'In der Hauptnavigation wird ein Eintrag für das ePortfolio angezeigt.';
$string['settings:helpandfaq'] = 'Hilfe & FAQ URL';
$string['settings:helpandfaq:desc'] = 'Sie können eine abweichende URL für die Hilfe & FAQ seite hinterlegen, um z. B.
auf Ihre eigene Hilfe-Seite zu verweisen.';
$string['settings:disableuserselection:disable'] = 'Auswahl Teilnehmer/innen deaktivieren';
$string['settings:disableuserselection:disable:desc'] =
        'Wenn deaktiviert, können bei der Teilung eines ePortfolios keine einzelnen Teilnehmer/innen ausgewählt werden.';
$string['settings:maxuploadfilezise'] = 'Maximale Dateigröße';
$string['settings:maxuploadfilezise:desc'] =
        'Diese Einstellung legt fest, welche maximale Dateigröße für das Hochladen von H5P-Dateien erlaubt ist.';

// Privacy provider.
$string['privacy:metadata:myeportfolios'] = 'Meine ePortfolios';
$string['privacy:metadata:mysharedeportfolios'] = 'Von mir geteilte ePortfolios';

$string['privacy:metadata:local_eportfolio'] = 'Vom ePortfolio freigegebene Daten';
$string['privacy:metadata:local_eportfolio:usermodified'] = 'Nutzer:innen ID, die die ePortfolio-Daten angelegt/freigegeben hat';
$string['privacy:metadata:local_eportfolio:title'] = 'Dateiname/Titel des ePortfolio';
$string['privacy:metadata:local_eportfolio:timecreated'] = 'Datum, an dem das ePortfolio angelegt wurde';
$string['privacy:metadata:local_eportfolio:timemodified'] = 'Datum, an dem das ePortfolio zuletzt bearbeitet wurde';

$string['privacy:metadata:local_eportfolio_share'] = 'Informationen zu geteilten ePortfolios';
$string['privacy:metadata:local_eportfolio_share:usermodified'] =
        'Nutzer:innen ID, die die ePortfolio-Daten angelegt/freigegeben hat';
$string['privacy:metadata:local_eportfolio_share:title'] = 'Dateiname/Titel des ePortfolio';
$string['privacy:metadata:local_eportfolio_share:shareoption'] = 'Art der Teilung';
$string['privacy:metadata:local_eportfolio_share:enddate'] = 'Optional - Enddatum, bis wann die Teilung aktiv ist';
$string['privacy:metadata:local_eportfolio_share:courseid'] = 'Kurs, in dem das ePortfolio geteilt wurde';
$string['privacy:metadata:local_eportfolio_share:timecreated'] = 'Datum, an dem das ePortfolio geteilt wurde';
$string['privacy:metadata:local_eportfolio_share:timemodified'] = 'Datum, an dem das geteilte ePortfolio zuletzt bearbeitet wurde';

// Appearance and redesigned pages (cards, sharing wizard, picker).
$string['na'] = 'Nicht angegeben';
$string['settings:appearance'] = 'Darstellung';
$string['settings:appearance:desc'] = 'Farben und Standardansicht der ePortfolio-Seiten, der Aktivität und des Blocks. Lassen Sie eine Farbe leer, um die Farben des Designs zu verwenden. Die Schriftfarbe auf farbigen Flächen wird automatisch gewählt und ist dadurch immer lesbar.';
$string['settings:appearance:accentcolor'] = 'Akzentfarbe';
$string['settings:appearance:accentcolor:desc'] = 'Hauptschaltflächen, aktiver Bereich, ausgewählte Einträge und Hervorhebungen. Standard: Primärfarbe des Designs.';
$string['settings:appearance:colorshare'] = 'Farbe „Zum Ansehen geteilt“';
$string['settings:appearance:colorshare:desc'] = 'Kennzeichnet Freigaben zum Ansehen. Standard: #008196.';
$string['settings:appearance:colorgrade'] = 'Farbe „Zur Bewertung geteilt“';
$string['settings:appearance:colorgrade:desc'] = 'Kennzeichnet Freigaben zur Bewertung. Standard: #6f42c1.';
$string['settings:appearance:colortemplate'] = 'Farbe „Vorlage“';
$string['settings:appearance:colortemplate:desc'] = 'Kennzeichnet Vorlagen. Standard: #b35c00.';
$string['settings:appearance:defaultview'] = 'Standardansicht';
$string['settings:appearance:defaultview:desc'] = 'Ansicht der Übersicht, bis Nutzer/innen sie umschalten. Jede Person kann zwischen Karten und Liste wechseln, die Wahl wird gespeichert.';
$string['settings:appearance:invalidcolour'] = 'Bitte geben Sie eine Farbe als Hex-Wert ein, z. B. #0f6cbf, oder lassen Sie das Feld leer.';
$string['settings:appearance:lowcontrast'] = 'Diese Farbe ist sehr hell. Hervorhebungen wie die Linie unter dem aktiven Bereich sind auf hellem Hintergrund schwer zu erkennen.';
$string['overview:pagetitle'] = '{$a} | ePortfolio';
$string['overview:greeting'] = 'Hallo {$a}!';
$string['overview:stats'] = 'Ihre Zahlen';
$string['overview:stat:eportfolios'] = 'ePortfolios';
$string['overview:stat:shares'] = 'Freigaben';
$string['overview:stat:opengrades'] = 'Zu bewerten';
$string['overview:create:new'] = 'Neu';
$string['overview:create:more'] = 'Weitere Möglichkeiten, ein ePortfolio zu erstellen';
$string['overview:create:fromtemplate'] = 'Aus einer Vorlage';
$string['overview:nav'] = 'ePortfolio-Bereiche';
$string['overview:section:my'] = 'Meine ePortfolios';
$string['overview:section:myshares'] = 'Meine Freigaben';
$string['overview:section:shared'] = 'Mit mir geteilt';
$string['overview:section:template'] = 'Vorlagen';
$string['overview:section:grade'] = 'Zu bewerten';
$string['overview:count:open'] = '{$a} offen';
$string['overview:search'] = 'Suchen';
$string['overview:search:placeholder'] = 'Nach Titel, Person oder Kurs suchen';
$string['overview:filter:type'] = 'Art der Freigabe';
$string['overview:filter:status'] = 'Status';
$string['overview:filter:all'] = 'Alle';
$string['overview:filter:open'] = 'Offen';
$string['overview:filter:graded'] = 'Bewertet';
$string['overview:filter:apply'] = 'Anwenden';
$string['overview:filter:reset'] = 'Filter zurücksetzen';
$string['overview:filter:course'] = 'Kurs: {$a}';
$string['overview:filter:removecourse'] = 'Alle Kurse anzeigen';
$string['overview:sort'] = 'Sortieren nach';
$string['overview:sort:modified'] = 'Zuletzt geändert';
$string['overview:sort:created'] = 'Erstellt';
$string['overview:sort:title'] = 'Titel (A–Z)';
$string['overview:sort:shared'] = 'Zuletzt geteilt';
$string['overview:view'] = 'Ansicht';
$string['overview:view:cards'] = 'Karten';
$string['overview:view:list'] = 'Liste';
$string['overview:results'] = '{$a->shown} von {$a->total} angezeigt';
$string['overview:noresults:title'] = 'Keine Treffer';
$string['overview:noresults'] = 'Versuchen Sie einen anderen Suchbegriff oder setzen Sie den Filter zurück.';
$string['overview:empty:my:title'] = 'Noch keine ePortfolios';
$string['overview:empty:my'] = 'Erstellen Sie Ihr erstes ePortfolio mit dem Editor, laden Sie eine H5P-Datei hoch oder starten Sie mit einer Vorlage.';
$string['overview:empty:myshares:title'] = 'Noch nichts geteilt';
$string['overview:empty:myshares'] = 'Teilen Sie ein ePortfolio in einem Kurs zum Ansehen, zur Bewertung oder als Vorlage. Ihre Freigaben stehen dann hier.';
$string['overview:empty:shared:title'] = 'Noch nichts mit Ihnen geteilt';
$string['overview:empty:shared'] = 'Hier erscheinen ePortfolios, die andere in Ihren Kursen mit Ihnen teilen.';
$string['overview:empty:template:title'] = 'Noch keine Vorlagen';
$string['overview:empty:template'] = 'Hier erscheinen Vorlagen aus Ihren Kursen. Sie können sie in Ihre ePortfolios kopieren.';
$string['overview:empty:grade:title'] = 'Nichts zu bewerten';
$string['overview:empty:grade'] = 'Hier erscheinen ePortfolios, die zur Bewertung mit Ihnen geteilt wurden.';
$string['overview:meta:course'] = 'Kurs';
$string['overview:coursedeleted'] = 'Kurs gelöscht';
$string['overview:filemissing'] = 'Datei fehlt';
$string['overview:untitled'] = 'ePortfolio ohne Titel';
$string['overview:noenddate'] = 'Ohne Enddatum';
$string['overview:type:share'] = 'Zum Ansehen';
$string['overview:type:grade'] = 'Zur Bewertung';
$string['overview:type:template'] = 'Vorlage';
$string['overview:chip:share'] = 'Geteilt ({$a})';
$string['overview:chip:grade'] = 'Eingereicht ({$a})';
$string['overview:chip:template'] = 'Vorlage ({$a})';
$string['overview:status:open'] = 'Offen';
$string['overview:status:graded'] = 'Bewertet · {$a}';
$string['overview:status:expired'] = 'Abgelaufen';
$string['overview:status:expiring'] = 'Endet am {$a}';
$string['overview:status:originaldeleted'] = 'Original gelöscht';
$string['overview:audience:more'] = '+{$a} weitere';
$string['overview:select'] = '{$a} auswählen';
$string['overview:actionsfor'] = 'Aktionen für {$a}';
$string['overview:action:open'] = 'Öffnen';
$string['overview:action:share'] = 'Teilen';
$string['overview:action:edit'] = 'Bearbeiten';
$string['overview:action:download'] = 'Herunterladen';
$string['overview:action:delete'] = 'Löschen';
$string['overview:action:unshare'] = 'Freigabe zurückziehen';
$string['overview:action:unsharetemplate'] = 'Vorlage aus {$a} zurückziehen';
$string['overview:action:usetemplate'] = 'Vorlage verwenden';
$string['overview:action:preview'] = 'Vorschau';
$string['overview:action:grade'] = 'Bewerten';
$string['overview:action:regrade'] = 'Bewertung ändern';
$string['overview:action:viewgrade'] = 'Bewertung ansehen';
$string['overview:preview:title'] = 'Vorschau: {$a}';
$string['overview:selection:none'] = 'Kein ePortfolio ausgewählt';
$string['overview:selection:count'] = '{$a} ausgewählt';
$string['overview:selection:all'] = 'Alle auswählen';
$string['overview:selection:clear'] = 'Auswahl aufheben';
$string['overview:download:all'] = 'Alle herunterladen ({$a})';
$string['overview:download:selected'] = 'Auswahl herunterladen ({$a})';
$string['delete:confirm:title'] = '„{$a}“ löschen?';
$string['delete:confirm:message'] = 'Das ePortfolio „{$a}“ wird endgültig gelöscht.';
$string['delete:confirm:shares'] = 'Es wird auch aus {$a} Freigabe(n) zum Ansehen oder als Vorlage entfernt. Freigaben zur Bewertung bleiben im Kurs erhalten.';
$string['delete:success:title'] = '„{$a}“ wurde gelöscht.';
$string['undo:confirm:title'] = 'Freigabe zurückziehen?';
$string['undo:confirm:message'] = 'Die Kopie von „{$a->title}“ wird aus dem Kurs {$a->course} entfernt. Teilnehmende können sie nicht mehr öffnen.';
$string['use:template:confirm:message'] = 'Eine Kopie der Vorlage „{$a}“ wird zu Ihren ePortfolios hinzugefügt und im Editor geöffnet.';
$string['view:pagetitle'] = '{$a} | ePortfolio';
$string['sharing:pagetitle'] = '{$a} teilen | ePortfolio';
$string['sharing:progress'] = 'Fortschritt';
$string['sharing:progress:done'] = 'erledigt';
$string['sharing:form:step:options'] = 'Freigabe festlegen';
$string['sharing:changecourse'] = 'Kurs ändern';
$string['sharing:form:select:searchcourse'] = 'Kurs suchen';
$string['sharing:form:select:nousers'] = 'Keine Teilnehmenden ausgewählt';
$string['sharing:form:select:searchusers'] = 'Teilnehmende suchen';
$string['sharing:form:graders'] = 'Lehrende, mit denen geteilt wird';
$string['sharing:form:graders_help'] = 'Nur die ausgewählten Lehrenden können das ePortfolio ansehen und bewerten.';
$string['sharing:form:enddate:past'] = 'Das Enddatum muss in der Zukunft liegen.';
$string['sharing:form:submit'] = 'ePortfolio teilen';
$string['sharing:type:share'] = 'Zum Ansehen';
$string['sharing:type:share:desc'] = 'Kursteilnehmende können das ePortfolio ansehen.';
$string['sharing:type:grade'] = 'Zur Bewertung';
$string['sharing:type:grade:desc'] = 'Lehrende bewerten das ePortfolio in der Aktivität.';
$string['sharing:type:template'] = 'Als Vorlage';
$string['sharing:type:template:desc'] = 'Teilnehmende können es kopieren und weiterverwenden.';
$string['sharing:summary'] = 'Zusammenfassung';
$string['sharing:summary:course'] = 'Kurs';
$string['sharing:summary:type'] = 'Art';
$string['sharing:summary:activity'] = 'Aktivität';
$string['sharing:summary:audience'] = 'Sichtbar für';
$string['sharing:summary:until'] = 'Verfügbar bis';
$string['sharing:summary:noenddate'] = 'Ohne Enddatum';
$string['sharing:summary:people'] = '{$a} Teilnehmende';
$string['sharing:summary:roles'] = '{$a} Rolle(n)';
$string['sharing:summary:groups'] = '{$a} Gruppe(n)';
$string['sharing:summary:nobody'] = 'Noch niemand ausgewählt';
$string['sharing:alreadyshared:none'] = 'Dieses ePortfolio wurde noch nicht geteilt.';
$string['create:picker:title'] = 'Inhaltstyp auswählen';
$string['create:picker:search'] = 'Inhaltstypen suchen';
$string['create:picker:recommended'] = 'Empfohlen';
