<?php
// This file is part of Moodle - http://moodle.org/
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
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Overview page for eportfolio
 *
 * @package local_eportfolio
 * @copyright   2024 weQon UG <support@weqon.net>
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/lib.php');
require_once(__DIR__ . '/locallib.php');

// First check, if user is logged in before accessing this page.
require_login();

if (isguestuser()) {
    redirect(new moodle_url($CFG->wwwroot),
            get_string('error:noguestaccess', 'local_eportfolio'),
            null, \core\output\notification::NOTIFY_ERROR);
}

if (!has_capability('local/eportfolio:view_eport', context_system::instance())) {
    redirect(new moodle_url($CFG->wwwroot),
            get_string('error:missingcapability', 'local_eportfolio'),
            null, \core\output\notification::NOTIFY_ERROR);
}

$id = required_param('id', PARAM_INT);
$courseid = optional_param('course', 0, PARAM_INT);
$cmid = optional_param('cmid', 0, PARAM_INT);
$tocourse = optional_param('tocourse', 0, PARAM_INT);
$embed = optional_param('embed', 0, PARAM_BOOL);

/**
 * The ePortfolio cannot be shown: back with an error, or in the embedded preview an error in place.
 *
 * The preview runs in an iframe. A redirect would show the overview in the iframe and keep the message in the
 * session, so it would appear again on the next page.
 *
 * @param moodle_url $backurl
 * @param bool $embed
 */
function local_eportfolio_view_notfound(moodle_url $backurl, bool $embed) {
    global $OUTPUT, $PAGE;

    if ($embed) {
        $PAGE->set_pagelayout('embedded');
        echo $OUTPUT->header();
        echo $OUTPUT->notification(get_string('view:eportfolio:filenotfound', 'local_eportfolio'),
                \core\output\notification::NOTIFY_ERROR, false);
        echo $OUTPUT->footer();
        die();
    }

    redirect($backurl, get_string('view:eportfolio:filenotfound', 'local_eportfolio'), null,
            \core\output\notification::NOTIFY_ERROR);
}

// In case a file is not accessed via course.
if (empty($tocourse)) {
    $section = optional_param('section', 'my', PARAM_ALPHA);
} else {
    // Links from the course (block, notifications) always point to a shared ePortfolio.
    $section = 'shared';
}

$pluginconfig = get_config('local_eportfolio');

$url = new moodle_url('/local/eportfolio/view.php', ['id' => $id, 'section' => $section]);

// Get the right context. The IDs are provided by the user, so they might not exist.
if ($cmid) {
    $context = context_module::instance($cmid, IGNORE_MISSING);
} else if ($courseid) {
    $context = context_course::instance($courseid, IGNORE_MISSING);
} else {
    $context = context_system::instance();
}

// Set page layout.
$PAGE->set_url($url);
$PAGE->set_context(context_user::instance($USER->id));
$PAGE->set_title(get_string('view:header', 'local_eportfolio'));
$PAGE->set_heading(get_string('view:header', 'local_eportfolio'));
$PAGE->set_pagelayout('base');

// Let's build the backurl.
// Moved here, so we can use it for the error message in case of invalid file access.
if ($tocourse) {
    $backurl = new moodle_url('/course/view.php', ['id' => $courseid]);
    $backurlstring = get_string('view:eportfolio:button:backtocourse', 'local_eportfolio');
} else {
    $backurl = new moodle_url('/local/eportfolio/index.php', ['section' => $section]);
    $backurlstring = get_string('view:eportfolio:button:backtoeportfolio', 'local_eportfolio');
}

if (empty($context)) {
    // Unknown course or course module.
    local_eportfolio_view_notfound(new moodle_url('/local/eportfolio/index.php'), $embed);
}

// Get the ePortfolio entry and file storage.
$fs = get_file_storage();
$file = false;

// Set objectid for triggering the event.
$objectid = 0;

if ($section === 'my') {
    $eport = $DB->get_record('local_eportfolio', ['id' => $id, 'usermodified' => $USER->id]);

    if (!empty($eport)) {
        $editid = $eport->id;
        $objectid = $eport->fileid;

        // Get the file for user context.
        $file = $fs->get_file_by_id($eport->fileid);

        // We need a better solution for this.
        // Move this to edit.php and also update local_eportfolio_shared, in case file was uploaded as template.
        $h5pbypathnamehash = false;
        if ($file) {
            $h5pbypathnamehash = $DB->get_record('h5p', ['pathnamehash' => $file->get_pathnamehash()]);
        }

        if (!empty($h5pbypathnamehash)) {
            $updatedata = $eport;
            $updatedata->h5pid = $h5pbypathnamehash->id;

            $DB->update_record('local_eportfolio', $updatedata);
        }
    } else {
        // No file found or user is not allowed to access the file.
        local_eportfolio_view_notfound($backurl, $embed);
    }

} else {
    // File view was accessed from course or course module.
    $eport = $DB->get_record('local_eportfolio_share', ['id' => $id]);

    if (!empty($eport)) {
        // Check, if user can access ePortfolio.
        $cannaccess = local_eportfolio_user_can_view_share($eport, $USER->id);

        if ($cannaccess) {
            $editid = $eport->eportid;
            $objectid = $eport->fileidcontext;

            // Get the file for shared context.
            $file = $fs->get_file_by_id($eport->fileidcontext);
        } else {
            // No file found or user is not allowed to access the file.
            local_eportfolio_view_notfound($backurl, $embed);
        }
    } else {
        // No file found or user is not allowed to access the file.
        local_eportfolio_view_notfound($backurl, $embed);
    }
}

if (empty($file)) {
    // The entry exists, but the file is missing.
    local_eportfolio_view_notfound($backurl, $embed);
}

// In case additional file types will be allowed we have to replace this.
// Convert display options to a valid object.
$factory = new \core_h5p\factory();
$core = $factory->get_core();
$config = core_h5p\helper::decode_display_options($core, $context->id);

$fileurl = moodle_url::make_pluginfile_url($file->get_contextid(), $file->get_component(),
        $file->get_filearea(), $file->get_itemid(), $file->get_filepath(),
        $file->get_filename(), false);

// Get the times for created and modified based on h5p file.
$pathnamehash = $file->get_pathnamehash();
$h5pfile = $DB->get_record('h5p', ['pathnamehash' => $pathnamehash]);

$user = $DB->get_record('user', ['id' => $eport->usermodified]);
$userfullname = ($user) ? fullname($user) : '';

if (!empty($pluginconfig->disableuserselection) && $USER->id != $eport->usermodified) {
    $isgradingteacher = false;
    $coursecontext = context_course::instance($eport->courseid);

    // Check if current user is grading teacher.
    $isgradingteacher = local_eportfolio_is_grading_teacher($pluginconfig, $coursecontext);

    if ($eport->shareoption !== 'template' && !$isgradingteacher) {
        $userfullname = get_string('overview:table:participants:anonymous', 'local_eportfolio');
    }
}

// Let's check if user "owns" the ePortfolio and can edit it and also, if user isn't in course context.
if ($USER->id == $file->get_userid() && !$tocourse && $file->get_component() != 'mod_eportfolio') {
    $editurl = new moodle_url('/local/eportfolio/edit.php', ['id' => $editid, 'section' => $section]);
} else {
    $editurl = '';
}

// Prepare data for template files.
$filename = '';
if (!empty($eport->title)) {
    $filename = $eport->title;
} else {
    $h5ptitle = '';
    if (!empty($h5pfile->jsoncontent)) {
        $json = json_decode($h5pfile->jsoncontent);
        if (is_object($json) && isset($json->metadata) && is_object($json->metadata) && isset($json->metadata->title) &&
                is_string($json->metadata->title)) {
            $h5ptitle = trim(clean_param($json->metadata->title, PARAM_TEXT));
        }
    }
    $filename = ($h5ptitle !== '') ? $h5ptitle : $file->get_filename();
}

$h5pplayer = \core_h5p\player::display($fileurl, $config, false, 'local_eportfolio', false);

\local_eportfolio\event\eportfolio_viewed::create([
        'objectid' => $objectid,
        'other' => [
                'description' => get_string('event:eportfolio:viewed', 'local_eportfolio',
                        ['userid' => $USER->id, 'filename' => $filename, 'fileid' => $objectid]),
        ],
])->trigger();

// Embedded view for the template preview: only the player, same access checks as above.
if ($embed) {
    $PAGE->set_pagelayout('embedded');
    echo $OUTPUT->header();
    echo html_writer::div($h5pplayer, 'epf-player');
    echo $OUTPUT->footer();
    die();
}

$PAGE->set_title(get_string('view:pagetitle', 'local_eportfolio', format_string($filename)));
$PAGE->set_heading(format_string($filename));

$dateformat = get_string('strftimedatefullshort', 'core_langconfig');

$eportfolio = new stdClass();
$eportfolio->description = (!empty($eport->description)) ? $eport->description : '';
$eportfolio->backurl = $backurl->out(false);
$eportfolio->backurlstring = $backurlstring;
$eportfolio->editurl = (!empty($editurl)) ? $editurl->out(false) : '';
$eportfolio->userfullname = $userfullname;
$eportfolio->userpicture = ($user && $userfullname === fullname($user)) ?
        $OUTPUT->user_picture($user, ['size' => 35, 'link' => false, 'alttext' => false]) : '';
$eportfolio->timecreated = userdate($eport->timecreated, $dateformat);
$eportfolio->timecreatediso = date('c', $eport->timecreated);
$eportfolio->timemodified = userdate($eport->timemodified, $dateformat);
$eportfolio->timemodifiediso = date('c', $eport->timemodified);
$eportfolio->h5pplayer = $h5pplayer;

if ($section === 'my') {
    $eportfolio->shareurl = (new moodle_url('/local/eportfolio/share.php', ['id' => $eport->id]))->out(false);
    $eportfolio->downloadurl = (new moodle_url('/local/eportfolio/download.php',
            ['fileids[]' => $eport->fileid, 'sesskey' => sesskey()]))->out(false);
} else if (!empty($eport->shareoption)) {
    $eportfolio->chip = [
        'type' => $eport->shareoption,
        'text' => get_string('overview:type:' . $eport->shareoption, 'local_eportfolio'),
    ];
}

echo $OUTPUT->header();

echo $OUTPUT->render_from_template('local_eportfolio/view_h5p_player', $eportfolio);

echo $OUTPUT->footer();
