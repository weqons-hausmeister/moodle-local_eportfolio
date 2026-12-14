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
 * Overview of the ePortfolios: header, section navigation, toolbar and collection (cards or list).
 *
 * @package local_eportfolio
 * @copyright   2024 weQon UG <support@weqon.net>
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_eportfolio\local\overview;

use local_eportfolio\local\appearance;

defined('MOODLE_INTERNAL') || die();

require_once(__DIR__ . '/../../locallib.php');

/**
 * Output class for the overview of local_eportfolio.
 *
 * All entries of a section are rendered on the server. Search, filter and sort work on the server (GET form,
 * entries that do not match get the hidden attribute) and, with JavaScript, instantly in the browser.
 */
class overview {

    /** @var string[] Sections of the overview. */
    const SECTIONS = ['my', 'myshares', 'shared', 'template', 'grade'];

    /** @var string[] Share types. */
    const TYPES = ['share', 'grade', 'template'];

    /** @var int Shares ending within this time are marked. */
    const EXPIRING = WEEKSECS;

    /** @var \moodle_url $url base url */
    private $url;

    /** @var string $section current section */
    private $section;

    /** @var string $type share type filter (myshares) */
    private $type = '';

    /** @var string $status status filter (grade) */
    private $status = '';

    /** @var string $query search text */
    private $query = '';

    /** @var string $sort sort field */
    private $sort = '';

    /** @var int $courseid course filter */
    private $courseid = 0;

    /** @var \stdClass $config plugin config */
    private $config;

    /** @var array Prefetched records, see prefetch(). */
    private $cache = [
        'users' => [],
        'courses' => [],
        'files' => [],
        'h5p' => [],
        'libraries' => [],
        'icons' => [],
        'myshares' => [],
        'grades' => [],
        'cms' => [],
        'roles' => [],
        'groups' => [],
        'teacher' => [],
        'opengrades' => false,
        'portfolio' => null,
    ];

    /**
     * Construct the base stuff.
     *
     * @param \moodle_url $url
     * @param string $section
     * @param string|null $tsort legacy sort parameter of the former table
     * @param int|null $tdir legacy sort direction of the former table
     */
    public function __construct($url, $section, $tsort = null, $tdir = null) {
        $this->config = get_config('local_eportfolio');

        // The former sections "myshared" and "mygrade" are now filters of "My shares".
        if ($section === 'myshared') {
            $section = 'myshares';
            $this->type = 'share';
        } else if ($section === 'mygrade') {
            $section = 'myshares';
            $this->type = 'grade';
        }
        $this->section = in_array($section, self::SECTIONS, true) ? $section : 'my';

        $type = optional_param('type', $this->type, PARAM_ALPHA);
        $this->type = ($this->section === 'myshares' && in_array($type, self::TYPES, true)) ? $type : '';

        $status = optional_param('status', '', PARAM_ALPHA);
        $this->status = ($this->section === 'grade' && in_array($status, ['open', 'graded'], true)) ? $status : '';

        $this->query = trim(optional_param('q', '', PARAM_TEXT));
        $this->courseid = optional_param('course', 0, PARAM_INT);

        $legacysort = ['filename' => 'title', 'filetimecreated' => 'created', 'filetimemodified' => 'modified',
                'sharestart' => 'shared'];
        $sort = optional_param('sort', $legacysort[$tsort] ?? '', PARAM_ALPHA);
        $this->sort = in_array($sort, $this->get_sort_fields(), true) ? $sort : $this->get_sort_fields()[0];

        // Without JavaScript the view is switched with the GET form.
        $view = optional_param('view', '', PARAM_ALPHA);
        if (in_array($view, [appearance::VIEW_CARDS, appearance::VIEW_LIST], true)) {
            set_user_preference('local_eportfolio_view', $view);
        }

        $this->url = new \moodle_url($url, ['section' => $this->section]);
    }

    /**
     * The current section.
     *
     * @return string
     */
    public function get_section(): string {
        return $this->section;
    }

    /**
     * Print the overview.
     *
     * @return void
     */
    public function display() {
        global $OUTPUT, $PAGE;

        $entries = $this->get_eportfolios();
        $this->prefetch($entries);

        $items = [];
        foreach ($entries as $ent) {
            $items[] = $this->get_item($ent);
        }
        $items = $this->sort_items($items);

        $visible = 0;
        foreach ($items as &$item) {
            $item['hidden'] = !$this->matches($item);
            if (!$item['hidden']) {
                $visible++;
            }
        }
        unset($item);

        $context = [
            'uniqid' => \html_writer::random_id('epf'),
            'section' => $this->section,
            'header' => $this->get_header(),
            'nav' => $this->get_nav(),
            'sectiontitle' => get_string('overview:section:' . $this->section, 'local_eportfolio'),
            'hasitems' => !empty($items),
            'items' => $items,
            'iscards' => appearance::get_view() === appearance::VIEW_CARDS,
            'toolbar' => $this->get_toolbar(),
            'resultinfo' => get_string('overview:results', 'local_eportfolio', ['shown' => $visible, 'total' => count($items)]),
            'noresults' => !empty($items) && $visible === 0,
            'noresultsstate' => [
                'iconkey' => 'a/search',
                'iconcomponent' => 'core',
                'h3' => true,
                'heading' => get_string('overview:noresults:title', 'local_eportfolio'),
                'text' => get_string('overview:noresults', 'local_eportfolio'),
                'resetfilter' => true,
            ],
            'sectionempty' => $this->get_section_empty_state(),
            'download' => ($this->section === 'my' && !empty($items)) ? [
                'action' => (new \moodle_url('/local/eportfolio/download.php'))->out(false),
                'sesskey' => sesskey(),
                'total' => count($items),
                'label' => get_string('overview:download:all', 'local_eportfolio', count($items)),
            ] : false,
        ];

        echo $OUTPUT->render_from_template('local_eportfolio/overview', $context);

        $PAGE->requires->js_call_amd('local_eportfolio/overview', 'init', ['#' . $context['uniqid']]);
    }

    /**
     * Get ePortfolios by section.
     *
     * For the shared sections only the shares the current user is allowed to see are returned.
     *
     * @return array
     */
    public function get_eportfolios() {
        global $DB, $USER;

        $params = ['usermodified' => (int) $USER->id];

        switch ($this->section) {
            case 'my':
                return $DB->get_records('local_eportfolio', ['usermodified' => $USER->id], 'timemodified DESC');
            case 'myshares':
                $where = 'usermodified = :usermodified';
                break;
            case 'shared':
                $where = 'shareoption = :shareoption AND usermodified <> :usermodified';
                $params['shareoption'] = 'share';
                break;
            case 'grade':
                $where = 'shareoption = :shareoption AND usermodified <> :usermodified';
                $params['shareoption'] = 'grade';
                break;
            case 'template':
                $where = 'shareoption = :shareoption AND usermodified <> :usermodified';
                $params['shareoption'] = 'template';
                break;
        }

        // ToDo: Might be a performance issue, if there are too many results.
        $eportfolios = $DB->get_records_select('local_eportfolio_share', $where, $params, 'timecreated DESC');

        if ($this->section === 'myshares') {
            return $eportfolios;
        }

        // Check, if user is enrolled in same course as the ePortfolio was shared.
        $returneports = [];
        $now = time();

        foreach ($eportfolios as $eport) {
            // Skip shares of courses that have been deleted in the meantime.
            $coursecontext = \context_course::instance($eport->courseid, IGNORE_MISSING);
            if (empty($coursecontext)) {
                continue;
            }

            if (is_siteadmin($USER->id)) {
                $returneports[] = $eport;
                continue;
            }

            $active = ($eport->enddate == 0 || $eport->enddate >= $now);
            if (!$active) {
                continue;
            }

            // Check for explicit user shares.
            $allowedusers = !empty($eport->enrolled) ? local_eportfolio_explode_ids($eport->enrolled) : [];
            if (in_array((int) $USER->id, $allowedusers, true)) {
                $returneports[] = $eport;
                continue;
            }

            // Check for course-wide share.
            if (!empty($eport->fullcourse) && $eport->fullcourse == 1 && is_enrolled($coursecontext, $USER)) {
                $returneports[] = $eport;
                continue;
            }

            if (!empty($eport->roles) && is_enrolled($coursecontext, $USER)) {
                foreach (local_eportfolio_explode_ids($eport->roles) as $roleid) {
                    if (\user_has_role_assignment($USER->id, $roleid, $coursecontext->id)) {
                        $returneports[] = $eport;
                        continue 2;
                    }
                }
            }

            // Check for group shares.
            foreach (local_eportfolio_explode_ids($eport->coursegroups) as $groupid) {
                if (groups_is_member($groupid, $USER->id)) {
                    $returneports[] = $eport;
                    continue 2;
                }
            }
        }

        return $returneports;
    }

    /**
     * Load the records needed for the entries with as few queries as possible.
     *
     * @param array $entries
     * @return void
     */
    private function prefetch(array $entries): void {
        global $DB, $USER;

        $userids = [];
        $courseids = [];
        $fileids = [];

        foreach ($entries as $ent) {
            if (!empty($ent->usermodified)) {
                $userids[(int) $ent->usermodified] = true;
            }
            if (!empty($ent->courseid)) {
                $courseids[(int) $ent->courseid] = true;
            }
            foreach (['fileid', 'fileidcontext'] as $field) {
                if (!empty($ent->$field)) {
                    $fileids[(int) $ent->$field] = true;
                }
            }
            if ($this->section === 'myshares') {
                foreach (local_eportfolio_explode_ids($ent->enrolled) as $uid) {
                    $userids[$uid] = true;
                }
            }
        }

        // My shares, to show where each of my ePortfolios is shared.
        if ($this->section === 'my') {
            $shares = $DB->get_records('local_eportfolio_share', ['usermodified' => $USER->id], 'timecreated ASC');
            foreach ($shares as $share) {
                $this->cache['myshares'][(int) $share->eportid][] = $share;
                $courseids[(int) $share->courseid] = true;
            }
        }

        if ($userids) {
            $this->cache['users'] = $DB->get_records_list('user', 'id', array_keys($userids));
        }
        if ($courseids) {
            $this->cache['courses'] = $DB->get_records_list('course', 'id', array_keys($courseids), '',
                    'id, fullname, shortname, visible');
        }
        if ($fileids) {
            $fs = get_file_storage();
            foreach ($DB->get_records_list('files', 'id', array_keys($fileids)) as $filerecord) {
                $this->cache['files'][(int) $filerecord->id] = $fs->get_file_instance($filerecord);
            }

            $hashes = [];
            foreach ($this->cache['files'] as $file) {
                $hashes[] = $file->get_pathnamehash();
            }
            if ($hashes) {
                foreach ($DB->get_records_list('h5p', 'pathnamehash', $hashes, '', 'id, pathnamehash, jsoncontent, mainlibraryid')
                        as $h5p) {
                    $this->cache['h5p'][$h5p->pathnamehash] = $h5p;
                }
                $libraryids = array_filter(array_unique(array_column($this->cache['h5p'], 'mainlibraryid')));
                if ($libraryids) {
                    $this->cache['libraries'] = $DB->get_records_list('h5p_libraries', 'id', $libraryids, '',
                            'id, machinename, title, majorversion, minorversion');
                }
            }
        }

        // Grades of the shares for grading.
        if (in_array($this->section, ['myshares', 'grade'], true) && $this->grade_table_exists()) {
            $contextids = [];
            foreach ($entries as $ent) {
                if (!empty($ent->shareoption) && $ent->shareoption === 'grade' && !empty($ent->fileidcontext)) {
                    $contextids[(int) $ent->fileidcontext] = true;
                }
            }
            if ($contextids) {
                foreach ($DB->get_records_list('eportfolio_grade', 'fileidcontext', array_keys($contextids)) as $grade) {
                    $this->cache['grades'][$grade->courseid . '-' . $grade->userid . '-' . $grade->fileidcontext . '-' .
                            $grade->cmid] = $grade;
                }
            }
        }
    }

    /**
     * Whether the table of mod_eportfolio exists.
     *
     * @return bool
     */
    private function grade_table_exists(): bool {
        global $DB;
        static $exists = null;
        if ($exists === null) {
            $exists = $DB->get_manager()->table_exists('eportfolio_grade');
        }
        return $exists;
    }

    /**
     * Template context of one entry (card or list row).
     *
     * @param \stdClass $ent record of local_eportfolio (section my) or local_eportfolio_share
     * @return array
     */
    private function get_item(\stdClass $ent): array {
        $title = $this->get_title($ent);
        $file = $this->get_entry_file($ent);
        $course = $this->get_course($ent->courseid ?? 0);
        $owner = $this->cache['users'][(int) $ent->usermodified] ?? null;
        $ownername = ($owner) ? fullname($owner) : '';

        $viewurl = new \moodle_url('/local/eportfolio/view.php', ['id' => $ent->id, 'section' => $this->section]);

        $item = [
            'id' => (int) $ent->id,
            'title' => $title,
            'viewurl' => $viewurl->out(false),
            'description' => '',
            'icon' => $this->get_icon($file),
            'meta' => [],
            'chips' => [],
            'badges' => [],
            'menu' => [],
            'primary' => false,
            'secondary' => false,
            'select' => false,
            'type' => $ent->shareoption ?? '',
            'status' => '',
            'courseid' => (int) ($ent->courseid ?? 0),
            'created' => (int) $ent->timecreated,
            'modified' => (int) $ent->timemodified,
            'shared' => (int) $ent->timecreated,
            'searchparts' => [$title],
        ];

        if ($this->section === 'my') {
            return $this->get_item_my($ent, $item, $file);
        }

        // All sections with shares.
        if ($course) {
            $item['meta'][] = [
                'label' => get_string('overview:meta:course', 'local_eportfolio'),
                'text' => $course->name,
                'url' => $course->url,
            ];
            $item['searchparts'][] = $course->name;
        } else {
            $item['meta'][] = [
                'label' => get_string('overview:meta:course', 'local_eportfolio'),
                'text' => get_string('overview:coursedeleted', 'local_eportfolio'),
            ];
        }

        if ($this->section !== 'myshares') {
            $ownertext = $ownername ?: get_string('na', 'local_eportfolio');
            if ($this->section === 'shared' && !empty($this->config->disableuserselection) &&
                    !$this->is_grading_teacher((int) $ent->courseid)) {
                $ownertext = get_string('overview:table:participants:anonymous', 'local_eportfolio');
            }
            $item['meta'][] = ['label' => get_string('overview:table:sharedby', 'local_eportfolio'), 'text' => $ownertext];
            $item['searchparts'][] = $ownertext;
        }

        $item['meta'][] = $this->date_meta(get_string('overview:table:sharestart', 'local_eportfolio'), $ent->timecreated);

        $this->add_enddate_details($ent, $item);

        switch ($this->section) {
            case 'myshares':
                return $this->get_item_myshares($ent, $item, $course);
            case 'shared':
                $item['primary'] = ['url' => $item['viewurl'], 'label' => get_string('overview:action:open', 'local_eportfolio'),
                        'outline' => true];
                return $item;
            case 'grade':
                return $this->get_item_grade($ent, $item, $course);
            case 'template':
                $useurl = new \moodle_url('/local/eportfolio/actions.php', ['id' => $ent->id, 'sesskey' => sesskey(),
                        'courseid' => $ent->courseid, 'action' => 'reuse', 'section' => 'template']);
                $item['primary'] = [
                    'url' => $useurl->out(false),
                    'label' => get_string('overview:action:usetemplate', 'local_eportfolio'),
                    'accent' => true,
                    'action' => 'usetemplate',
                ];
                $item['secondary'] = [
                    'url' => $item['viewurl'],
                    'label' => get_string('overview:action:preview', 'local_eportfolio'),
                    'action' => 'preview',
                ];
                return $item;
        }

        return $item;
    }

    /**
     * Details of one of my ePortfolios.
     *
     * @param \stdClass $ent
     * @param array $item
     * @param \stored_file|null $file
     * @return array
     */
    private function get_item_my(\stdClass $ent, array $item, $file): array {
        $title = $item['title'];

        $item['description'] = !empty($ent->description) ? shorten_text(format_string($ent->description), 180) : '';
        if ($item['description'] !== '') {
            $item['searchparts'][] = $item['description'];
        }
        $item['meta'][] = $this->date_meta(get_string('overview:table:filetimemodified', 'local_eportfolio'), $ent->timemodified);
        $item['meta'][] = [
            'label' => get_string('overview:table:filesize', 'local_eportfolio'),
            'text' => ($file) ? display_size($file->get_filesize()) : get_string('overview:filemissing', 'local_eportfolio'),
        ];

        // Where is this ePortfolio shared?
        $counts = array_fill_keys(self::TYPES, 0);
        $templateshares = [];
        foreach ($this->cache['myshares'][(int) $ent->id] ?? [] as $share) {
            if (isset($counts[$share->shareoption])) {
                $counts[$share->shareoption]++;
            }
            if ($share->shareoption === 'template' && (int) $share->fileid === (int) $ent->fileid) {
                $templateshares[] = $share;
            }
        }
        foreach ($counts as $type => $count) {
            if ($count) {
                $item['chips'][] = [
                    'type' => $type,
                    'count' => $count,
                    'text' => get_string('overview:chip:' . $type, 'local_eportfolio', $count),
                ];
            }
        }

        if (!empty($ent->fileid)) {
            $item['select'] = [
                'fileid' => (int) $ent->fileid,
                'label' => get_string('overview:select', 'local_eportfolio', $title),
            ];
        }

        $shareurl = new \moodle_url('/local/eportfolio/share.php', ['id' => $ent->id]);
        $item['primary'] = [
            'url' => $shareurl->out(false),
            'label' => get_string('overview:action:share', 'local_eportfolio'),
            'outline' => true,
            'icon' => 'i/share',
        ];

        $item['menu'][] = ['url' => $item['viewurl'], 'label' => get_string('overview:action:open', 'local_eportfolio'),
                'icon' => 'i/search'];
        $editurl = new \moodle_url('/local/eportfolio/edit.php', ['id' => $ent->id, 'section' => 'my']);
        $item['menu'][] = ['url' => $editurl->out(false), 'label' => get_string('overview:action:edit', 'local_eportfolio'),
                'icon' => 'i/edit'];
        if (!empty($ent->fileid)) {
            $downloadurl = new \moodle_url('/local/eportfolio/download.php', ['fileids[]' => $ent->fileid,
                    'sesskey' => sesskey()]);
            $item['menu'][] = ['url' => $downloadurl->out(false),
                    'label' => get_string('overview:action:download', 'local_eportfolio'), 'icon' => 't/download'];
        }

        foreach ($templateshares as $share) {
            $course = $this->get_course($share->courseid);
            $coursename = ($course) ? $course->name : get_string('overview:coursedeleted', 'local_eportfolio');
            $undourl = new \moodle_url('/local/eportfolio/actions.php', ['id' => $share->id, 'section' => 'my',
                    'sesskey' => sesskey(), 'action' => 'undo']);
            $item['menu'][] = [
                'url' => $undourl->out(false),
                'label' => get_string('overview:action:unsharetemplate', 'local_eportfolio', $coursename),
                'icon' => 'e/undo',
                'action' => 'unshare',
                'actionid' => (int) $share->id,
                'actiontype' => 'template',
                'actioncourse' => $coursename,
                'divider' => empty($item['hasdivider']),
            ];
            $item['hasdivider'] = true;
        }

        $deleteurl = new \moodle_url('/local/eportfolio/actions.php', ['id' => $ent->id, 'sesskey' => sesskey(),
                'action' => 'delete', 'section' => 'my']);
        $item['menu'][] = [
            'url' => $deleteurl->out(false),
            'label' => get_string('overview:action:delete', 'local_eportfolio'),
            'icon' => 'i/delete',
            'danger' => true,
            'action' => 'delete',
            'actionid' => (int) $ent->id,
            'sharecount' => $counts['share'] + $counts['template'],
            'divider' => true,
        ];

        return $item;
    }

    /**
     * Details of one of my shares.
     *
     * @param \stdClass $ent
     * @param array $item
     * @param \stdClass|null $course
     * @return array
     */
    private function get_item_myshares(\stdClass $ent, array $item, $course): array {
        $item['chips'][] = [
            'type' => $ent->shareoption,
            'text' => get_string('overview:type:' . $ent->shareoption, 'local_eportfolio'),
        ];

        if ($course) {
            $audience = $this->get_audience($ent);
            if ($audience !== '') {
                $item['meta'][] = ['label' => get_string('overview:table:participants', 'local_eportfolio'),
                        'text' => $audience];
            }
        }

        $item['primary'] = ['url' => $item['viewurl'], 'label' => get_string('overview:action:open', 'local_eportfolio'),
                'outline' => true];

        if ($ent->shareoption === 'grade') {
            $this->add_grade_details($ent, $item, $course, false);
            if (empty($ent->fileid)) {
                $item['badges'][] = ['variant' => 'secondary', 'icon' => 'i/info',
                        'text' => get_string('overview:status:originaldeleted', 'local_eportfolio')];
            }
        } else {
            $undourl = new \moodle_url('/local/eportfolio/actions.php', ['id' => $ent->id, 'section' => 'myshares',
                    'sesskey' => sesskey(), 'action' => 'undo']);
            $item['menu'][] = ['url' => $item['viewurl'], 'label' => get_string('overview:action:open', 'local_eportfolio'),
                    'icon' => 'i/search'];
            $item['menu'][] = [
                'url' => $undourl->out(false),
                'label' => get_string('overview:action:unshare', 'local_eportfolio'),
                'icon' => 'e/undo',
                'danger' => true,
                'action' => 'unshare',
                'actionid' => (int) $ent->id,
                'actiontype' => $ent->shareoption,
                'actioncourse' => ($course) ? $course->name : get_string('overview:coursedeleted', 'local_eportfolio'),
                'divider' => true,
            ];
        }

        return $item;
    }

    /**
     * Details of an ePortfolio shared with me for grading.
     *
     * @param \stdClass $ent
     * @param array $item
     * @param \stdClass|null $course
     * @return array
     */
    private function get_item_grade(\stdClass $ent, array $item, $course): array {
        $item['primary'] = ['url' => $item['viewurl'], 'label' => get_string('overview:action:open', 'local_eportfolio'),
                'outline' => true];
        $this->add_grade_details($ent, $item, $course, true);
        return $item;
    }

    /**
     * Add activity, grade and feedback of a share for grading.
     *
     * @param \stdClass $ent
     * @param array $item
     * @param \stdClass|null $course
     * @param bool $grader the current user grades (section grade)
     * @return void
     */
    private function add_grade_details(\stdClass $ent, array &$item, $course, bool $grader): void {
        $grading = $this->get_grading_details($ent, !empty($course));

        if ($grading->instancename !== '') {
            $item['meta'][] = [
                'label' => get_string('overview:table:instancename', 'local_eportfolio'),
                'text' => $grading->instancename,
                'url' => $grading->instanceurl,
            ];
        }

        if ($grading->grade) {
            $item['status'] = 'graded';
            $item['badges'][] = [
                'variant' => 'success',
                'icon' => 'i/checked',
                'text' => get_string('overview:status:graded', 'local_eportfolio', s($grading->grade->grade) . ' %'),
            ];

            // Check, if a feedback file was uploaded. The file might be missing.
            if (!$grader && !empty($grading->grade->feedbackfileid)) {
                $feedbackfile = get_file_storage()->get_file_by_id($grading->grade->feedbackfileid);
                if ($feedbackfile) {
                    $feedbackfileurl = \moodle_url::make_pluginfile_url($feedbackfile->get_contextid(),
                            $feedbackfile->get_component(), $feedbackfile->get_filearea(), $feedbackfile->get_itemid(),
                            $feedbackfile->get_filepath(), $feedbackfile->get_filename(), false);
                    $item['meta'][] = [
                        'label' => get_string('overview:table:actions:feedbackfile', 'local_eportfolio'),
                        'text' => $feedbackfile->get_filename(),
                        'url' => $feedbackfileurl->out(false),
                    ];
                }
            }
        } else if (!empty($grading->cmid)) {
            $item['status'] = 'open';
            $item['badges'][] = [
                'variant' => 'warning',
                'icon' => 'i/duration',
                'text' => get_string('overview:status:open', 'local_eportfolio'),
            ];
        }

        if (!empty($grading->cmid)) {
            // Grade URL is only available, if the course module is available and visible.
            $gradeurl = new \moodle_url('/mod/eportfolio/grade.php', ['id' => $grading->cmid, 'eportid' => $ent->id]);
            if ($grader) {
                $item['primary'] = [
                    'url' => $gradeurl->out(false),
                    'label' => get_string($grading->grade ? 'overview:action:regrade' : 'overview:action:grade',
                            'local_eportfolio'),
                    'accent' => !$grading->grade,
                    'outline' => (bool) $grading->grade,
                ];
                $item['secondary'] = ['url' => $item['viewurl'],
                        'label' => get_string('overview:action:open', 'local_eportfolio')];
            } else {
                $item['menu'][] = ['url' => $gradeurl->out(false),
                        'label' => get_string('overview:action:viewgrade', 'local_eportfolio'), 'icon' => 'i/grades'];
            }
        }
    }

    /**
     * Shared until / expiring / expired.
     *
     * @param \stdClass $ent
     * @param array $item
     * @return void
     */
    private function add_enddate_details(\stdClass $ent, array &$item): void {
        if ($ent->shareoption === 'grade') {
            return;
        }

        if (empty($ent->enddate)) {
            $item['meta'][] = ['label' => get_string('overview:table:shareend', 'local_eportfolio'),
                    'text' => get_string('overview:noenddate', 'local_eportfolio')];
            return;
        }

        $item['meta'][] = $this->date_meta(get_string('overview:table:shareend', 'local_eportfolio'), $ent->enddate);
        $now = time();

        if ($ent->enddate < $now) {
            $item['status'] = 'expired';
            $item['badges'][] = ['variant' => 'secondary', 'icon' => 'i/hide',
                    'text' => get_string('overview:status:expired', 'local_eportfolio')];
        } else if ($ent->enddate - $now < self::EXPIRING) {
            $item['status'] = 'expiring';
            $item['badges'][] = ['variant' => 'warning', 'icon' => 'i/duration',
                    'text' => get_string('overview:status:expiring', 'local_eportfolio',
                            userdate($ent->enddate, get_string('strftimedatefullshort', 'core_langconfig')))];
        }
    }

    /**
     * Summary of whom the share is visible to.
     *
     * @param \stdClass $ent
     * @return string plain text
     */
    private function get_audience(\stdClass $ent): string {
        if (!empty($ent->fullcourse)) {
            return get_string('overview:table:participants:fullcourse', 'local_eportfolio');
        }

        $coursecontext = \context_course::instance($ent->courseid, IGNORE_MISSING);
        if (!$coursecontext) {
            return '';
        }

        $parts = [];

        $userids = local_eportfolio_explode_ids($ent->enrolled);
        if ($userids) {
            if (!empty($this->config->disableuserselection) && !$this->is_grading_teacher((int) $ent->courseid)) {
                $parts[] = get_string('overview:table:participants:enrolled', 'local_eportfolio');
            } else {
                $names = [];
                foreach ($userids as $uid) {
                    if (isset($this->cache['users'][$uid])) {
                        $names[] = fullname($this->cache['users'][$uid]);
                    }
                }
                $more = count($names) - 3;
                $names = array_slice($names, 0, 3);
                if ($more > 0) {
                    $names[] = get_string('overview:audience:more', 'local_eportfolio', $more);
                }
                if ($names) {
                    $parts[] = implode(', ', $names);
                }
            }
        }

        $roleids = local_eportfolio_explode_ids($ent->roles);
        if ($roleids) {
            if (!isset($this->cache['roles'][(int) $ent->courseid])) {
                $this->cache['roles'][(int) $ent->courseid] = role_get_names($coursecontext, ROLENAME_ALIAS, true);
            }
            $rolenames = array_intersect_key($this->cache['roles'][(int) $ent->courseid], array_flip($roleids));
            if ($rolenames) {
                $parts[] = get_string('overview:table:participants:courserole', 'local_eportfolio') . implode(', ', $rolenames);
            }
        }

        $groupids = local_eportfolio_explode_ids($ent->coursegroups);
        if ($groupids) {
            if (!isset($this->cache['groups'][(int) $ent->courseid])) {
                $this->cache['groups'][(int) $ent->courseid] = groups_get_all_groups($ent->courseid);
            }
            $groupnames = [];
            foreach ($groupids as $gid) {
                if (isset($this->cache['groups'][(int) $ent->courseid][$gid])) {
                    $groupnames[] = format_string($this->cache['groups'][(int) $ent->courseid][$gid]->name, true,
                            ['context' => $coursecontext]);
                }
            }
            if ($groupnames) {
                $parts[] = get_string('overview:table:participants:coursegroup', 'local_eportfolio') . implode(', ', $groupnames);
            }
        }

        return implode(' · ', $parts);
    }

    /**
     * Is the current user grading teacher in the course? Cached per course.
     *
     * @param int $courseid
     * @return bool
     */
    private function is_grading_teacher(int $courseid): bool {
        if (!isset($this->cache['teacher'][$courseid])) {
            $coursecontext = \context_course::instance($courseid, IGNORE_MISSING);
            $this->cache['teacher'][$courseid] = $coursecontext &&
                    local_eportfolio_is_grading_teacher($this->config, $coursecontext);
        }
        return $this->cache['teacher'][$courseid];
    }

    /**
     * Title of an entry: entered title, H5P title or filename. Plain text, still to be escaped.
     *
     * @param \stdClass $ent
     * @return string
     */
    private function get_title(\stdClass $ent): string {
        if (!empty($ent->title)) {
            return (string) $ent->title;
        }

        $file = $this->get_entry_file($ent);
        if (!$file) {
            return get_string('overview:untitled', 'local_eportfolio');
        }

        $h5p = $this->cache['h5p'][$file->get_pathnamehash()] ?? null;
        $title = ($h5p) ? self::title_from_json($h5p->jsoncontent) : '';
        return ($title !== '') ? $title : $file->get_filename();
    }

    /**
     * The file shown for an entry: the personal file, or the copy in the course.
     *
     * @param \stdClass $ent
     * @return \stored_file|null
     */
    private function get_entry_file(\stdClass $ent) {
        if ($this->section === 'my') {
            return $this->cache['files'][(int) $ent->fileid] ?? null;
        }
        if (!empty($ent->fileidcontext) && isset($this->cache['files'][(int) $ent->fileidcontext])) {
            return $this->cache['files'][(int) $ent->fileidcontext];
        }
        return $this->cache['files'][(int) ($ent->fileid ?? 0)] ?? null;
    }

    /**
     * Icon of the H5P content type.
     *
     * @param \stored_file|null $file
     * @return array|false
     */
    private function get_icon($file) {
        if (!$file) {
            return false;
        }
        $h5p = $this->cache['h5p'][$file->get_pathnamehash()] ?? null;
        $library = ($h5p) ? ($this->cache['libraries'][(int) $h5p->mainlibraryid] ?? null) : null;
        if (!$library) {
            return false;
        }

        if (!array_key_exists((int) $library->id, $this->cache['icons'])) {
            \core_h5p\local\library\autoloader::register();
            $storage = new \core_h5p\file_storage();
            $this->cache['icons'][(int) $library->id] = $storage->get_icon_url((int) $library->id, $library->machinename,
                    (int) $library->majorversion, (int) $library->minorversion);
        }

        $url = $this->cache['icons'][(int) $library->id];
        return ($url) ? ['url' => $url, 'alt' => ''] : false;
    }

    /**
     * Course name and link, or null if the course was deleted.
     *
     * @param int $courseid
     * @return \stdClass|null
     */
    private function get_course($courseid) {
        $course = $this->cache['courses'][(int) $courseid] ?? null;
        $coursecontext = ($course) ? \context_course::instance($course->id, IGNORE_MISSING) : null;
        if (!$course || !$coursecontext) {
            return null;
        }
        return (object) [
            'id' => (int) $course->id,
            'name' => format_string($course->fullname, true, ['context' => $coursecontext]),
            'url' => (new \moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
        ];
    }

    /**
     * Meta entry with a date.
     *
     * @param string $label
     * @param int $timestamp
     * @return array
     */
    private function date_meta(string $label, $timestamp): array {
        return [
            'label' => $label,
            'text' => userdate((int) $timestamp, get_string('strftimedatefullshort', 'core_langconfig')),
            'datetime' => date('c', (int) $timestamp),
        ];
    }

    /**
     * Sort the entries by the selected field.
     *
     * @param array $items
     * @return array
     */
    private function sort_items(array $items): array {
        $sort = $this->sort;
        usort($items, function($a, $b) use ($sort) {
            if ($sort === 'title') {
                return \core_text::strtolower($a['title']) <=> \core_text::strtolower($b['title']);
            }
            return $b[$sort] <=> $a[$sort];
        });

        foreach ($items as &$item) {
            $item['search'] = \core_text::strtolower(implode(' ', $item['searchparts']));
            $item['sorttitle'] = \core_text::strtolower($item['title']);
            unset($item['searchparts'], $item['hasdivider']);
            // Mustache looks up missing keys in the parent context, so the optional keys are always set.
            if ($item['primary']) {
                $item['primary'] += ['icon' => false, 'accent' => false, 'outline' => false, 'action' => false];
            }
            if ($item['secondary']) {
                $item['secondary'] += ['action' => false];
            }
            foreach ($item['menu'] as &$entry) {
                $entry += ['icon' => false, 'action' => false, 'danger' => false, 'divider' => false, 'actionid' => 0,
                        'sharecount' => 0, 'actioncourse' => '', 'actiontype' => ''];
            }
            unset($entry);
            foreach ($item['chips'] as &$chip) {
                $chip += ['count' => 0];
            }
            unset($chip);
            foreach ($item['meta'] as &$meta) {
                $meta += ['url' => false, 'datetime' => false];
            }
            unset($meta);
            $item['hasbadges'] = !empty($item['badges']);
            $item['hasmenu'] = !empty($item['menu']);
            $item['menulabel'] = get_string('overview:actionsfor', 'local_eportfolio', $item['title']);
        }
        return $items;
    }

    /**
     * Does the entry match search and filters?
     *
     * @param array $item
     * @return bool
     */
    private function matches(array $item): bool {
        if ($this->query !== '' && strpos($item['search'], \core_text::strtolower($this->query)) === false) {
            return false;
        }
        if ($this->type !== '' && $item['type'] !== $this->type) {
            return false;
        }
        if ($this->status !== '' && $item['status'] !== $this->status) {
            return false;
        }
        if ($this->courseid && $this->section !== 'my' && $item['courseid'] !== $this->courseid) {
            return false;
        }
        return true;
    }

    /**
     * Sort fields of the section, the first one is the default.
     *
     * @return string[]
     */
    private function get_sort_fields(): array {
        if ($this->section === 'my') {
            return ['modified', 'title', 'created'];
        }
        return ['shared', 'title'];
    }

    /**
     * Header with greeting, numbers and the actions to create an ePortfolio.
     *
     * @return array
     */
    private function get_header(): array {
        global $DB, $USER;

        $header = [
            'greeting' => get_string('overview:greeting', 'local_eportfolio', $USER->firstname),
            'stats' => [
                [
                    'value' => $DB->count_records('local_eportfolio', ['usermodified' => $USER->id]),
                    'label' => get_string('overview:stat:eportfolios', 'local_eportfolio'),
                ],
                [
                    'value' => $DB->count_records('local_eportfolio_share', ['usermodified' => $USER->id]),
                    'label' => get_string('overview:stat:shares', 'local_eportfolio'),
                ],
            ],
            'createurl' => (new \moodle_url('/local/eportfolio/create.php'))->out(false),
            'uploadurl' => (new \moodle_url('/local/eportfolio/upload.php'))->out(false),
            'templateurl' => (new \moodle_url('/local/eportfolio/index.php', ['section' => 'template']))->out(false),
            'helpurl' => !empty($this->config->helpandfaq) ? $this->config->helpandfaq :
                    'https://github.com/weqon/moodle-local_eportfolio/wiki',
        ];

        // Quickstart with the content type H5P.Portfolio, if it is installed and enabled.
        $portfolio = $this->get_h5p_portfolio();
        if ($portfolio->enabled) {
            $header['quickstarturl'] = (new \moodle_url('/local/eportfolio/create.php',
                    ['library' => $portfolio->urlparam]))->out(false);
        }

        $opengrades = $this->count_open_grades();
        if ($opengrades !== null) {
            $header['stats'][] = [
                'value' => $opengrades,
                'label' => get_string('overview:stat:opengrades', 'local_eportfolio'),
                'attention' => $opengrades > 0,
            ];
        }

        return $header;
    }

    /**
     * Section navigation.
     *
     * @return array
     */
    private function get_nav(): array {
        global $DB, $USER;

        $counts = [
            'my' => $DB->count_records('local_eportfolio', ['usermodified' => $USER->id]),
            'myshares' => $DB->count_records('local_eportfolio_share', ['usermodified' => $USER->id]),
        ];

        $nav = [];
        foreach (self::SECTIONS as $section) {
            $entry = [
                'key' => $section,
                'label' => get_string('overview:section:' . $section, 'local_eportfolio'),
                'url' => (new \moodle_url('/local/eportfolio/index.php', ['section' => $section]))->out(false),
                'current' => $section === $this->section,
            ];
            if (isset($counts[$section])) {
                $entry['count'] = $counts[$section];
            }
            if ($section === 'grade') {
                $open = $this->count_open_grades();
                if ($open === null) {
                    continue;
                }
                $entry['end'] = true;
                if ($open > 0) {
                    $entry['count'] = $open;
                    $entry['countlabel'] = get_string('overview:count:open', 'local_eportfolio', $open);
                    $entry['attention'] = true;
                }
            }
            $nav[] = $entry;
        }

        return $nav;
    }

    /**
     * Number of open gradings for the current user, null if the user does not grade at all.
     *
     * The section "For grading" is shown to users with a grading role in a course with shares for grading.
     *
     * @return int|null
     */
    private function count_open_grades(): ?int {
        global $DB, $USER;

        if ($this->cache['opengrades'] !== false) {
            return $this->cache['opengrades'];
        }

        $this->cache['opengrades'] = null;
        $result = null;
        $courseids = $DB->get_fieldset_sql("SELECT DISTINCT courseid FROM {local_eportfolio_share}
                                             WHERE shareoption = :grade AND usermodified <> :userid",
                ['grade' => 'grade', 'userid' => $USER->id]);

        $teachercourses = [];
        foreach ($courseids as $courseid) {
            if (is_siteadmin() || $this->is_grading_teacher((int) $courseid)) {
                $teachercourses[] = (int) $courseid;
            }
        }

        if (empty($teachercourses)) {
            return null;
        }

        if (!$this->grade_table_exists()) {
            $this->cache['opengrades'] = 0;
            return 0;
        }

        [$insql, $params] = $DB->get_in_or_equal($teachercourses, SQL_PARAMS_NAMED);
        $params['grade'] = 'grade';
        $params['userid'] = $USER->id;
        $result = (int) $DB->count_records_sql("SELECT COUNT(s.id)
                                                  FROM {local_eportfolio_share} s
                                             LEFT JOIN {eportfolio_grade} g ON g.cmid = s.cmid
                                                       AND g.fileidcontext = s.fileidcontext
                                                       AND g.userid = s.usermodified
                                                 WHERE s.shareoption = :grade AND s.usermodified <> :userid
                                                       AND g.id IS NULL AND s.courseid $insql", $params);
        $this->cache['opengrades'] = $result;
        return $result;
    }

    /**
     * Search, filter, sort and view switch.
     *
     * @return array
     */
    private function get_toolbar(): array {
        global $DB;

        $toolbar = [
            'action' => (new \moodle_url('/local/eportfolio/index.php'))->out(false),
            'section' => $this->section,
            'query' => $this->query,
            'courseid' => $this->courseid,
            'sortoptions' => [],
            'filters' => [],
        ];

        foreach ($this->get_sort_fields() as $field) {
            $toolbar['sortoptions'][] = [
                'value' => $field,
                'label' => get_string('overview:sort:' . $field, 'local_eportfolio'),
                'selected' => $field === $this->sort,
            ];
        }

        if ($this->section === 'myshares') {
            $toolbar['filtername'] = 'type';
            $toolbar['filterlegend'] = get_string('overview:filter:type', 'local_eportfolio');
            foreach (array_merge([''], self::TYPES) as $type) {
                $toolbar['filters'][] = [
                    'value' => $type,
                    'label' => get_string(($type === '') ? 'overview:filter:all' : 'overview:type:' . $type, 'local_eportfolio'),
                    'checked' => $type === $this->type,
                ];
            }
        } else if ($this->section === 'grade') {
            $toolbar['filtername'] = 'status';
            $toolbar['filterlegend'] = get_string('overview:filter:status', 'local_eportfolio');
            foreach (['', 'open', 'graded'] as $status) {
                $toolbar['filters'][] = [
                    'value' => $status,
                    'label' => get_string(($status === '') ? 'overview:filter:all' : 'overview:filter:' . $status,
                            'local_eportfolio'),
                    'checked' => $status === $this->status,
                ];
            }
        }
        $toolbar['hasfilters'] = !empty($toolbar['filters']);

        $iscards = appearance::get_view() === appearance::VIEW_CARDS;
        $toolbar['views'] = [
            ['value' => appearance::VIEW_CARDS, 'label' => get_string('overview:view:cards', 'local_eportfolio'),
                    'icon' => 'i/report', 'checked' => $iscards],
            ['value' => appearance::VIEW_LIST, 'label' => get_string('overview:view:list', 'local_eportfolio'),
                    'icon' => 'i/navigationitem', 'checked' => !$iscards],
        ];

        if ($this->courseid) {
            $course = $DB->get_record('course', ['id' => $this->courseid], 'id, fullname');
            $coursecontext = \context_course::instance($this->courseid, IGNORE_MISSING);
            if ($course && $coursecontext) {
                $toolbar['coursefilter'] = [
                    'label' => get_string('overview:filter:course', 'local_eportfolio',
                            format_string($course->fullname, true, ['context' => $coursecontext])),
                    'removeurl' => (new \moodle_url('/local/eportfolio/index.php', ['section' => $this->section]))->out(false),
                ];
            }
        }

        return $toolbar;
    }

    /**
     * Empty state of the section (no entries at all).
     *
     * @return array
     */
    private function get_section_empty_state(): array {
        $state = [
            'iconkey' => 'i/folder',
            'iconcomponent' => 'core',
            'h3' => true,
            'heading' => get_string('overview:empty:' . $this->section . ':title', 'local_eportfolio'),
            'text' => get_string('overview:empty:' . $this->section, 'local_eportfolio'),
            'actions' => [],
        ];

        if ($this->section === 'my') {
            $portfolio = $this->get_h5p_portfolio();
            if ($portfolio->enabled) {
                $state['actions'][] = [
                    'url' => (new \moodle_url('/local/eportfolio/create.php', ['library' => $portfolio->urlparam]))->out(false),
                    'label' => get_string('overview:eportfolio:quickstart', 'local_eportfolio'),
                    'primary' => true,
                ];
            }
            $state['actions'][] = [
                'url' => (new \moodle_url('/local/eportfolio/upload.php'))->out(false),
                'label' => get_string('overview:eportfolio:uploadnewfile', 'local_eportfolio'),
                'primary' => !$portfolio->enabled,
            ];
            $state['actions'][] = [
                'url' => (new \moodle_url('/local/eportfolio/index.php', ['section' => 'template']))->out(false),
                'label' => get_string('overview:create:fromtemplate', 'local_eportfolio'),
            ];
            $state['actions'] = array_slice($state['actions'], 0, 2);
        } else if ($this->section === 'myshares') {
            $state['iconkey'] = 'i/share';
            $state['actions'][] = [
                'url' => (new \moodle_url('/local/eportfolio/index.php', ['section' => 'my']))->out(false),
                'label' => get_string('overview:section:my', 'local_eportfolio'),
                'primary' => true,
            ];
        } else if ($this->section === 'grade') {
            $state['iconkey'] = 'i/grades';
        } else if ($this->section === 'shared') {
            $state['iconkey'] = 'i/users';
        }
        $state['hasactions'] = !empty($state['actions']);

        return $state;
    }

    /**
     * Get the activity details of an ePortfolio shared for grading.
     *
     * Nothing in here may fail, if the course, the activity or the grade is missing.
     *
     * @param \stdClass $ent entry from local_eportfolio_share
     * @param bool $courseexists
     * @return \stdClass cmid (0 if not available), instancename, instanceurl and grade (record or false)
     */
    private function get_grading_details($ent, $courseexists) {
        $details = (object) ['cmid' => 0, 'instancename' => '', 'instanceurl' => '', 'grade' => false];

        if (!$courseexists || empty($ent->cmid)) {
            return $details;
        }

        // The activities of the course, only those the user can access. False, if the plugin is not available.
        $courseid = (int) $ent->courseid;
        if (!isset($this->cache['cms'][$courseid])) {
            $this->cache['cms'][$courseid] = [];
            $coursemodules = local_eportfolio_get_eportfolio_cm($courseid);
            if (!empty($coursemodules)) {
                $modinfo = get_fast_modinfo($courseid);
                foreach ($coursemodules as $cmod) {
                    $cm = $modinfo->get_cm($cmod->id);
                    $this->cache['cms'][$courseid][(int) $cmod->id] = (object) [
                        'name' => $cm->get_formatted_name(),
                        'url' => (new \moodle_url('/mod/eportfolio/view.php', ['id' => $cmod->id]))->out(false),
                    ];
                }
            }
        }

        $cm = $this->cache['cms'][$courseid][(int) $ent->cmid] ?? null;
        if (!$cm) {
            return $details;
        }

        $details->cmid = (int) $ent->cmid;
        $details->instancename = $cm->name;
        $details->instanceurl = $cm->url;
        $details->grade = $this->cache['grades'][$ent->courseid . '-' . $ent->usermodified . '-' . $ent->fileidcontext . '-' .
                $details->cmid] ?? false;

        return $details;
    }

    /**
     * Get H5P title.
     *
     * The title is taken from the content of the H5P file, so it is untrusted. It is returned as plain text
     * without any tags and still has to be escaped for the output.
     *
     * @param string $pathnamehash
     * @return string empty, if there is no title
     */
    public function get_h5p_title($pathnamehash) {
        global $DB;

        $h5pfile = $DB->get_record('h5p', ['pathnamehash' => $pathnamehash]);

        if (!$h5pfile || empty($h5pfile->jsoncontent)) {
            return '';
        }

        return self::title_from_json($h5pfile->jsoncontent);
    }

    /**
     * Title from the JSON content of an H5P record, plain text.
     *
     * @param string|null $json
     * @return string
     */
    private static function title_from_json($json): string {
        if (empty($json)) {
            return '';
        }

        $jsondecode = json_decode($json);

        if (!is_object($jsondecode)) {
            return '';
        }

        $title = '';

        if (isset($jsondecode->metadata) && is_object($jsondecode->metadata)) {
            if (isset($jsondecode->metadata->title)) {
                $title = $jsondecode->metadata->title;
            }
        } else if (isset($jsondecode->title)) {
            $title = $jsondecode->title;
        }

        if (!is_string($title)) {
            return '';
        }

        return trim(clean_param($title, PARAM_TEXT));
    }

    /**
     * Get H5P Portfolio details for quickstart button.
     *
     * @return object
     */
    public function get_h5p_portfolio() {
        if ($this->cache['portfolio'] !== null) {
            return $this->cache['portfolio'];
        }

        // Store Portfolio details.
        $type = new \stdClass();
        $type->enabled = false;

        $h5pfactory = new \core_h5p\factory();
        $framework = $h5pfactory->get_framework();
        $portfoliodetails = $framework->get_latest_library_version('H5P.Portfolio');

        if (!empty($portfoliodetails) && !empty($portfoliodetails->enabled)) {
            // Only enabled content-types will be displayed.
            $library = [
                    'name' => $portfoliodetails->machinename,
                    'majorVersion' => $portfoliodetails->majorversion,
                    'minorVersion' => $portfoliodetails->minorversion,
            ];
            $key = \Moodle\H5PCore::libraryToString($library);
            $type->urlparam = $key;
            $type->enabled = true;
        }

        $this->cache['portfolio'] = $type;
        return $type;
    }
}
