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
 * Sharing page for eportfolio
 *
 * @package local_eportfolio
 * @copyright   2024 weQon UG <support@weqon.net>
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once('../../config.php');
require_once('locallib.php');
require_once('classes/forms/share_course_form.php');
require_once('classes/forms/share_options_form.php');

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
$changecourse = optional_param('changecourse', 0, PARAM_BOOL);

$overviewurl = new moodle_url('/local/eportfolio/index.php');

// Check, if user can access the ePortfolio before any further processing.
$eport = $DB->get_record('local_eportfolio', ['id' => $id, 'usermodified' => $USER->id]);

if (empty($eport)) {
    // No file found or user is not allowed to access the file.
    redirect($overviewurl, get_string('view:eportfolio:filenotfound', 'local_eportfolio'), null,
            \core\output\notification::NOTIFY_ERROR);
}

$config = get_config('local_eportfolio');

// Courses marked as ePortfolio course, in which the user is enrolled as student or grading teacher.
$roleids = array_merge(explode(',', (string) $config->studentroles), explode(',', (string) $config->gradingteacher));
$courses = [];
foreach (array_unique(local_eportfolio_get_eportfolio_courses($roleids)) as $cid) {
    $coursecontext = context_course::instance($cid, IGNORE_MISSING);
    $course = ($coursecontext) ? $DB->get_record('course', ['id' => $cid], 'id, fullname') : false;
    if ($course) {
        $courses[(int) $course->id] = format_string($course->fullname, true, ['context' => $coursecontext,
                'escape' => false]);
    }
}
core_collator::asort($courses);

if (empty($courses)) {
    redirect($overviewurl, get_string('sharing:form:step:nocourseselection', 'local_eportfolio'),
            null, \core\output\notification::NOTIFY_ERROR);
}

// Only offered courses. With only one course, step 1 is skipped.
if (!isset($courses[$courseid])) {
    $courseid = 0;
}
if (!$courseid && !$changecourse && count($courses) === 1) {
    $courseid = (int) array_key_first($courses);
}
if ($changecourse) {
    $courseid = 0;
}

$urlparams = ['id' => $id];
if ($courseid) {
    $urlparams['course'] = $courseid;
}
$url = new moodle_url('/local/eportfolio/share.php', $urlparams);

$title = (!empty($eport->title)) ? $eport->title : get_string('overview:untitled', 'local_eportfolio');

$PAGE->set_url($url);
$PAGE->set_context(context_user::instance($USER->id));
$PAGE->set_title(get_string('sharing:pagetitle', 'local_eportfolio', format_string($title)));
$PAGE->set_heading(get_string('sharing:header', 'local_eportfolio'));
$PAGE->set_pagelayout('base');

$data = new stdClass();
$data->title = $title;
$data->backurl = $overviewurl->out(false);

if (!$courseid) {
    // Step 1: select the course.
    $mform = new share_course_form($url, ['id' => $id, 'courses' => $courses]);

    if ($mform->is_cancelled()) {
        redirect($overviewurl, get_string('uploadform:cancelled', 'local_eportfolio'), null,
                \core\output\notification::NOTIFY_WARNING);
    } else if ($formdata = $mform->get_data()) {
        redirect(new moodle_url('/local/eportfolio/share.php', ['id' => $id, 'course' => (int) $formdata->course]));
    }

    $data->step1 = true;
} else {
    // Step 2: type, activity, audience and end date.
    $coursecontext = context_course::instance($courseid);
    $isgradingteacher = local_eportfolio_is_grading_teacher($config, $coursecontext);

    $cms = [];
    $coursemodules = local_eportfolio_get_eportfolio_cm($courseid);
    if (!empty($coursemodules)) {
        $modinfo = get_fast_modinfo($courseid);
        foreach ($coursemodules as $cmod) {
            if (!empty($cmod->canaccess)) {
                $cms[(int) $cmod->id] = $modinfo->get_cm($cmod->id)->name;
            }
        }
    }

    $users = [];
    $graders = [];
    if (empty($config->disableuserselection)) {
        $users = local_eportfolio_get_course_user_to_share($courseid) ?? [];
        foreach ($users as $uid => $name) {
            if (local_eportfolio_is_grading_teacher($config, $coursecontext, $uid)) {
                $graders[$uid] = $name;
            }
        }
        core_collator::asort($users);
        core_collator::asort($graders);
    }

    $existing = [];
    foreach ($DB->get_records('local_eportfolio_share', ['usermodified' => $USER->id, 'courseid' => $courseid,
            'fileid' => $eport->fileid]) as $share) {
        $existing[$share->shareoption] = true;
    }

    $customdata = [
        'id' => $id,
        'course' => $courseid,
        'shareoptions' => ['share' => true, 'grade' => !empty($cms), 'template' => $isgradingteacher],
        'cms' => $cms,
        'roles' => local_eportfolio_get_course_roles_to_share($courseid, 'share'),
        'graderroles' => local_eportfolio_get_course_roles_to_share($courseid, 'grade'),
        'users' => $users,
        'graders' => $graders,
        'groups' => local_eportfolio_get_course_groups_to_share($courseid),
        'existing' => $existing,
        'backurl' => (count($courses) > 1) ? new moodle_url('/local/eportfolio/share.php',
                ['id' => $id, 'changecourse' => 1]) : null,
    ];

    $mform = new share_options_form($url, $customdata);

    if ($mform->is_cancelled()) {
        redirect($overviewurl, get_string('uploadform:cancelled', 'local_eportfolio'), null,
                \core\output\notification::NOTIFY_WARNING);
    } else if ($formdata = $mform->get_data()) {
        $share = $mform->get_share_data($formdata);

        $data = new stdClass();

        $data->eportid = $eport->id;
        $data->title = $eport->title;
        $data->courseid = $courseid;
        $data->cmid = $share->cmid;
        $data->fileid = $eport->fileid;
        $data->shareoption = $share->shareoption;
        $data->enddate = $share->enddate;
        $data->timecreated = time();
        $data->timemodified = time();
        $data->usermodified = $USER->id;
        $data->h5pid = '0'; // Default value.
        $data->fullcourse = $share->fullcourse;
        $data->roles = $share->roles;
        $data->enrolled = $share->enrolled;
        $data->coursegroups = $share->coursegroups;

        // Get the file we want to create a copy of and for sending a message to the users this ePortfolio was shared with.
        $fs = get_file_storage();
        $file = $fs->get_file_by_id($data->fileid);

        if (empty($file)) {
            redirect($overviewurl, get_string('view:eportfolio:filenotfound', 'local_eportfolio'), null,
                    \core\output\notification::NOTIFY_ERROR);
        }

        $h5pfile = $DB->get_record('h5p', ['pathnamehash' => $file->get_pathnamehash()]);

        if (!empty($h5pfile)) {
            $data->h5pid = $h5pfile->id;
        }
        $filename = $file->get_filename();

        // Create a copy of the file in the course.
        $newfile = new stdClass();
        $newfile->itemid = file_get_unused_draft_itemid();

        // If ePortfolio is shared for grading, create a copy for the mod_eportfolio component.
        // Files for grading are tied to the course module and can't be deleted by the user.
        if ($data->shareoption === 'grade') {
            $modcontext = context_module::instance($data->cmid);

            $newfile->component = 'mod_eportfolio';
            $newfile->contextid = $modcontext->id;
        } else {
            $newfile->contextid = $coursecontext->id;
        }

        $filecopy = $fs->create_file_from_storedfile($newfile, $file);

        $data->fileidcontext = $filecopy->get_id();

        if ($insertid = $DB->insert_record('local_eportfolio_share', $data)) {

            if (!empty($data->title)) {
                $filename = $data->title;
            }

            // Let's send a message to the users shared with.
            $participants = local_eportfolio_get_shared_participants_message($data->courseid, $data->fullcourse,
                    $data->enrolled, $data->roles, $data->coursegroups);

            foreach ($participants as $key => $value) {
                $task = new \local_eportfolio\task\send_messages();

                $taskdata = new stdClass();

                $taskdata->courseid = $data->courseid;
                $taskdata->cmid = $data->cmid;
                $taskdata->userfrom = $data->usermodified;
                $taskdata->userto = $key;
                $taskdata->shareoption = $data->shareoption;
                $taskdata->filename = $filename;
                $taskdata->fileid = $data->fileidcontext;
                $taskdata->eportid = $data->eportid;
                $taskdata->eportshareid = $insertid;

                $task->set_custom_data($taskdata);

                \core\task\manager::queue_adhoc_task($task);
            }

            // Trigger event for sharing ePortfolio.
            \local_eportfolio\event\eportfolio_shared::create([
                    'objectid' => $eport->fileid,
                    'other' => [
                            'description' => get_string('event:eportfolio:shared:' . $data->shareoption, 'local_eportfolio',
                                    ['userid' => $USER->id, 'filename' => $filename, 'fileid' => $eport->fileid]),
                    ],
            ])->trigger();

            redirect(new moodle_url('/local/eportfolio/index.php', ['section' => 'myshares']),
                    get_string('sharing:share:successful', 'local_eportfolio'),
                    null, \core\output\notification::NOTIFY_SUCCESS);
        }

        redirect($overviewurl, get_string('sharing:share:inserterror', 'local_eportfolio'),
                null, \core\output\notification::NOTIFY_ERROR);
    }

    $data = (object) ['title' => $title, 'backurl' => $overviewurl->out(false)];
    $data->step2 = true;
    $data->coursename = $courses[$courseid];
    $data->changecourseurl = $customdata['backurl'] ? $customdata['backurl']->out(false) : '';

    $PAGE->requires->js_call_amd('local_eportfolio/share_form', 'init', [[
        'course' => $courses[$courseid],
        'cms' => $cms,
    ]]);
}

$data->form = $mform->render();

$data->steps = [
    ['number' => 1, 'label' => get_string('sharing:form:step:courseselection', 'local_eportfolio'),
            'current' => !$courseid, 'done' => (bool) $courseid],
    ['number' => 2, 'label' => get_string('sharing:form:step:options', 'local_eportfolio'), 'current' => (bool) $courseid,
            'done' => false],
];

// Where is this ePortfolio already shared?
$data->shares = [];
foreach ($DB->get_records('local_eportfolio_share', ['eportid' => $eport->id, 'usermodified' => $USER->id], 'timecreated DESC')
        as $share) {
    $coursecontext = context_course::instance($share->courseid, IGNORE_MISSING);
    $course = ($coursecontext) ? $DB->get_record('course', ['id' => $share->courseid], 'id, fullname') : false;
    $entry = [
        'course' => ($course) ? format_string($course->fullname, true, ['context' => $coursecontext, 'escape' => false]) :
                get_string('overview:coursedeleted', 'local_eportfolio'),
        'type' => $share->shareoption,
        'typelabel' => get_string('overview:type:' . $share->shareoption, 'local_eportfolio'),
        'unshareurl' => '',
    ];
    if ($share->shareoption !== 'grade') {
        $entry['unshareurl'] = (new moodle_url('/local/eportfolio/actions.php', ['id' => $share->id, 'action' => 'undo',
                'section' => 'myshares', 'sesskey' => sesskey()]))->out(false);
    }
    $data->shares[] = $entry;
}
$data->hasshares = !empty($data->shares);

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_eportfolio/share', $data);
echo $OUTPUT->footer();
