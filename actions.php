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
 * Used for all actions related to ePortfolio file.
 *
 * @package     local_eportfolio
 * @copyright   2024 weQon UG <support@weqon.net>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require('../../config.php');
require_once('locallib.php');

use local_eportfolio\local\eportfolio_manager;

$id = required_param('id', PARAM_INT);  // Entry ID.
$action = required_param('action', PARAM_ALPHA);
$sesskey = required_param('sesskey', PARAM_ALPHANUM);
$section = optional_param('section', 'my', PARAM_ALPHA);
$courseid = optional_param('courseid', 0, PARAM_INT);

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

require_sesskey();

$confirm = optional_param('confirm', 0, PARAM_BOOL);

// Only known sections are used for the way back.
if (!in_array($section, ['my', 'myshares', 'myshared', 'mygrade', 'shared', 'grade', 'template'], true)) {
    $section = 'my';
}

$urlparams = [
        'id' => $id,
        'sesskey' => $sesskey,
        'action' => $action,
        'section' => $section,
];

if ($courseid) {
    $urlparams['courseid'] = $courseid;
}

$url = new moodle_url('/local/eportfolio/actions.php', $urlparams);

// Set page layout.
$PAGE->set_url($url);
$PAGE->set_context(context_user::instance($USER->id));
$PAGE->set_title(get_string('actions:header', 'local_eportfolio'));
$PAGE->set_heading(get_string('actions:header', 'local_eportfolio'));
$PAGE->set_pagelayout('base');

$redirecturl = new moodle_url('/local/eportfolio/index.php', ['section' => $section]);


/**
 * Show a confirmation page. The action is only performed with confirm=1 (POST with sesskey).
 *
 * The overview asks in a dialog when JavaScript is available. This page is the fallback without JavaScript,
 * so that no link performs an action without asking first.
 *
 * @param moodle_url $url
 * @param moodle_url $cancelurl
 * @param string $heading
 * @param string $message
 * @param string $buttonlabel
 * @param bool $danger
 */
function local_eportfolio_actions_confirm(moodle_url $url, moodle_url $cancelurl, string $heading, string $message,
        string $buttonlabel, bool $danger) {
    global $OUTPUT, $PAGE;

    $PAGE->set_title($heading);
    $continueurl = new moodle_url($url, ['confirm' => 1]);
    $continue = new single_button($continueurl, $buttonlabel, 'post',
            $danger ? single_button::BUTTON_DANGER : single_button::BUTTON_PRIMARY);
    $cancel = new single_button($cancelurl, get_string('cancel'), 'get');

    echo $OUTPUT->header();
    echo $OUTPUT->confirm($message, $continue, $cancel, ['confirmtitle' => $heading]);
    echo $OUTPUT->footer();
    die();
}

/**
 * Title of an ePortfolio entry for the confirmation, plain text.
 *
 * @param stdClass $entry record of local_eportfolio or local_eportfolio_share
 * @param string $fileidfield field with the file id
 * @return string
 */
function local_eportfolio_actions_title(stdClass $entry, string $fileidfield): string {
    if (!empty($entry->title)) {
        return format_string($entry->title);
    }
    $file = (!empty($entry->$fileidfield)) ? get_file_storage()->get_file_by_id($entry->$fileidfield) : false;
    return ($file) ? s($file->get_filename()) : get_string('na', 'local_eportfolio');
}

if ($action === 'undo') {

    // Check, if user can access the share before any further processing.
    try {
        $eport = eportfolio_manager::get_own_share($id, $USER->id);
    } catch (moodle_exception $e) {
        redirect(new moodle_url('/local/eportfolio/index.php'),
                get_string('view:eportfolio:filenotfound', 'local_eportfolio'), null, \core\output\notification::NOTIFY_ERROR);
    }

    if (!$confirm) {
        $course = get_string('na', 'local_eportfolio');
        $courserecord = $DB->get_record('course', ['id' => $eport->courseid], 'id, fullname, shortname');
        if ($courserecord) {
            $course = format_string($courserecord->fullname, true, ['context' => context_course::instance($courserecord->id)]);
        }
        local_eportfolio_actions_confirm($url, $redirecturl, get_string('undo:confirm:title', 'local_eportfolio'),
                get_string('undo:confirm:message', 'local_eportfolio',
                        ['title' => local_eportfolio_actions_title($eport, 'fileidcontext'), 'course' => $course]),
                get_string('overview:action:unshare', 'local_eportfolio'), true);
    }

    try {
        eportfolio_manager::unshare($id, $USER->id);
    } catch (moodle_exception $e) {
        redirect($redirecturl, get_string('undo:error', 'local_eportfolio'),
                null, \core\output\notification::NOTIFY_ERROR);
    }

    redirect($redirecturl, get_string('undo:success', 'local_eportfolio'),
            null, \core\output\notification::NOTIFY_SUCCESS);
}

if ($action === 'delete') {

    // Check, if user can access the ePortfolio before any further processing.
    try {
        $eport = eportfolio_manager::get_own_eportfolio($id, $USER->id);
    } catch (moodle_exception $e) {
        redirect(new moodle_url('/local/eportfolio/index.php'),
                get_string('view:eportfolio:filenotfound', 'local_eportfolio'), null, \core\output\notification::NOTIFY_ERROR);
    }

    if (!$confirm) {
        $title = local_eportfolio_actions_title($eport, 'fileid');
        $message = get_string('delete:confirm:message', 'local_eportfolio', $title);
        $sharecount = eportfolio_manager::count_removable_shares($eport->id);
        if ($sharecount) {
            $message .= ' ' . get_string('delete:confirm:shares', 'local_eportfolio', $sharecount);
        }
        local_eportfolio_actions_confirm($url, $redirecturl, get_string('delete:confirm:title', 'local_eportfolio', $title),
                $message, get_string('delete'), true);
    }

    try {
        eportfolio_manager::delete($id, $USER->id);
    } catch (moodle_exception $e) {
        redirect($redirecturl, get_string('delete:error', 'local_eportfolio'),
                null, \core\output\notification::NOTIFY_ERROR);
    }

    redirect($redirecturl, get_string('delete:success', 'local_eportfolio'),
            null, \core\output\notification::NOTIFY_SUCCESS);
}

if ($action == 'reuse' && !$confirm) {
    $eport = $DB->get_record('local_eportfolio_share', ['id' => $id, 'shareoption' => 'template']);

    if (empty($eport) || !local_eportfolio_user_can_view_share($eport, $USER->id)) {
        redirect(new moodle_url('/local/eportfolio/index.php'),
                get_string('view:eportfolio:filenotfound', 'local_eportfolio'), null, \core\output\notification::NOTIFY_ERROR);
    }

    local_eportfolio_actions_confirm($url, $redirecturl, get_string('use:template:header', 'local_eportfolio'),
            get_string('use:template:confirm:message', 'local_eportfolio', local_eportfolio_actions_title($eport, 'fileidcontext')),
            get_string('overview:action:usetemplate', 'local_eportfolio'), false);
}

if ($action == 'reuse') {

    if ($courseid) {

        // First, get the record.
        $eport = $DB->get_record('local_eportfolio_share', ['id' => $id, 'shareoption' => 'template']);

        if (empty($eport)) {
            // No file found or user is not allowed to access the file.
            redirect(new moodle_url('/local/eportfolio/index.php'),
                    get_string('view:eportfolio:filenotfound', 'local_eportfolio'), null, \core\output\notification::NOTIFY_ERROR);
        }

        // If eport record exists, check if user can access the course it was shared with.
        $cannaccess = local_eportfolio_user_can_view_share($eport, $USER->id);

        if (!$cannaccess) {
            // No file found or user is not allowed to access the file.
            redirect(new moodle_url('/local/eportfolio/index.php'),
                    get_string('view:eportfolio:filenotfound', 'local_eportfolio'), null, \core\output\notification::NOTIFY_ERROR);
        }

        $context = context_system::instance();

        // Get the file we want to create a copy of.
        $fs = get_file_storage();
        $file = (!empty($eport->fileid)) ? $fs->get_file_by_id($eport->fileid) : false;

        if (empty($file)) {
            // The template file is missing.
            redirect(new moodle_url('/local/eportfolio/index.php'),
                    get_string('view:eportfolio:filenotfound', 'local_eportfolio'), null, \core\output\notification::NOTIFY_ERROR);
        }

        // Create a new itemid to avoid conflicts.
        $itemid = file_get_unused_draft_itemid();

        $newfile = new stdClass();
        $newfile->contextid = $context->id; // System context.
        $newfile->userid = $USER->id;
        $newfile->itemid = $itemid;

        $filecopy = $fs->create_file_from_storedfile($newfile, $file);

        // After the new file was created let's build the fileurl for the H5P Editor.
        $fileurl = moodle_url::make_pluginfile_url($filecopy->get_contextid(), $filecopy->get_component(),
                $filecopy->get_filearea(), $filecopy->get_itemid(), $filecopy->get_filepath(),
                $filecopy->get_filename(), false);

        // Also we have to add a new entry in the h5p table.
        // First get h5p file by "old" pathnamehash.
        $pathnamehash = $file->get_pathnamehash();

        $newh5pfile = $DB->get_record('h5p', ['pathnamehash' => $pathnamehash]);

        // Without an H5P record the copy is treated like an uploaded file:
        // H5P creates the record when the file is opened for the first time.
        $newh5pfileid = 0;

        if ($newh5pfile) {
            // Override contenthash & pathnamehash to new file.
            $newh5pfile->pathnamehash = $filecopy->get_pathnamehash();
            $newh5pfile->contenthash = $filecopy->get_contenthash();

            // We need this for the next step.
            $oldh5pfileid = $newh5pfile->id;

            unset($newh5pfile->id);

            $newh5pfileid = $DB->insert_record('h5p', $newh5pfile);

            // We need to create a copy of the H5P content as well in case the file contains additional content like images.
            $h5pcontentfiles =
                    $DB->get_records('files', ['itemid' => $oldh5pfileid, 'component' => 'core_h5p', 'filearea' => 'content']);

            foreach ($h5pcontentfiles as $h5pcontent) {
                if ($h5pcontent->filename != '.') {
                    // Get the file we want to create a copy of.
                    $contentfile = $fs->get_file_by_id($h5pcontent->id);

                    if (empty($contentfile)) {
                        continue;
                    }

                    $contentitemid = $newh5pfileid;

                    $newcontentfile = new stdClass();
                    $newcontentfile->contextid = '1';
                    $newcontentfile->userid = $USER->id;
                    $newcontentfile->itemid = $contentitemid;
                    $newcontentfile->component = 'core_h5p';
                    $newcontentfile->filearea = 'content';

                    $filecontentcopy = $fs->create_file_from_storedfile($newcontentfile, $contentfile);

                }
            }
        }

        if ($filecopy) {

            $insertfile = new stdClass();

            $insertfile->title = $eport->title;
            $insertfile->fileid = $filecopy->get_id();
            $insertfile->h5pid = $newh5pfileid;
            $insertfile->usermodified = $USER->id;
            $insertfile->timecreated = time();
            $insertfile->timemodified = time();

            if ($neweport = $DB->insert_record('local_eportfolio', $insertfile)) {

                // H5P core edit will redirect the user to this URL after editing the content.
                $returnurl = new moodle_url('/local/eportfolio/index.php');
                $editurl = new moodle_url('/local/eportfolio/edit.php', ['id' => $neweport, 'section' => 'my']);

                redirect($editurl, get_string('use:template:success', 'local_eportfolio'),
                        null, \core\output\notification::NOTIFY_SUCCESS);
            } else {
                redirect(new moodle_url('/local/eportfolio/index.php'),
                        get_string('use:template:error', 'local_eportfolio'),
                        null, \core\output\notification::NOTIFY_ERROR);
            }
        } else {
            redirect(new moodle_url('/local/eportfolio/index.php'),
                    get_string('use:template:error', 'local_eportfolio'),
                    null, \core\output\notification::NOTIFY_ERROR);
        }
    } else {
        // No course ID provided.
        redirect(new moodle_url('/local/eportfolio/index.php'),
                get_string('use:template:error', 'local_eportfolio'),
                null, \core\output\notification::NOTIFY_ERROR);
    }

}

