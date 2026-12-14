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
 * Share wizard, step 2: type of sharing, activity, audience and end date on one page.
 *
 * @package     local_eportfolio
 * @copyright   2026 weQon UG <support@weqon.net>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Share wizard, step 2.
 *
 * All options are computed by share.php and passed as custom data. The submitted values are checked against them
 * in validation(), get_share_data() only returns values that were offered.
 */
class share_options_form extends moodleform {

    /**
     * Build the form.
     *
     * Custom data: id, course, shareoptions (type => bool), cms (cmid => name), roles, graderroles, users, graders,
     * groups (id => name each), existing (type => true for existing shares of this file in this course).
     *
     * @return void
     */
    public function definition() {
        $mform = $this->_form;
        $c = $this->_customdata;

        $mform->addElement('hidden', 'id', $c['id']);
        $mform->setType('id', PARAM_INT);
        $mform->addElement('hidden', 'course', $c['course']);
        $mform->setType('course', PARAM_INT);

        // Type of sharing as choice cards.
        $mform->addElement('header', 'typeheader', get_string('sharing:form:step:shareoptionselection', 'local_eportfolio'));
        $mform->setExpanded('typeheader');

        $types = [];
        $first = null;
        foreach (['share', 'grade', 'template'] as $type) {
            if (empty($c['shareoptions'][$type])) {
                continue;
            }
            $first = $first ?? $type;
            $label = \html_writer::span(get_string('sharing:type:' . $type, 'local_eportfolio'), 'epf-choicecard__title') .
                    \html_writer::span(get_string('sharing:type:' . $type . ':desc', 'local_eportfolio'),
                            'epf-choicecard__desc');
            $types[] = $mform->createElement('radio', 'shareoption', '', $label, $type);
        }
        $mform->addGroup($types, 'shareoptiongroup', get_string('sharing:form:shareoption', 'local_eportfolio'), '', false,
                ['class' => 'epf-choicecards']);
        $mform->setDefault('shareoption', $first);
        $mform->setType('shareoption', PARAM_ALPHA);

        // Activity, only for grading.
        if (!empty($c['shareoptions']['grade'])) {
            if (count($c['cms']) > 1) {
                $activities = [];
                foreach ($c['cms'] as $cmid => $name) {
                    $activities[] = $mform->createElement('radio', 'cmid', '', s($name), $cmid);
                }
                $mform->addGroup($activities, 'cmidgroup', get_string('sharing:form:sharedactivity', 'local_eportfolio'),
                        \html_writer::empty_tag('br'), false);
                $mform->setDefault('cmid', array_key_first($c['cms']));
                $mform->hideIf('cmidgroup', 'shareoption', 'neq', 'grade');
            } else {
                $mform->addElement('hidden', 'cmid', (int) array_key_first($c['cms']));
            }
            $mform->setType('cmid', PARAM_INT);
        }

        // Audience.
        $mform->addElement('header', 'audienceheader', get_string('sharing:form:step:userselection', 'local_eportfolio'));
        $mform->setExpanded('audienceheader');

        $audience = [
            $mform->createElement('radio', 'audience', '', get_string('sharing:form:select:fullcourse', 'local_eportfolio'),
                    'full'),
            $mform->createElement('radio', 'audience', '', get_string('sharing:form:select:targetgroup', 'local_eportfolio'),
                    'selected'),
        ];
        $mform->addGroup($audience, 'audiencegroup', get_string('sharing:form:fullcourse', 'local_eportfolio'),
                \html_writer::empty_tag('br'), false);
        $mform->setDefault('audience', 'full');
        $mform->setType('audience', PARAM_ALPHA);
        $mform->hideIf('audiencegroup', 'shareoption', 'eq', 'grade');

        // Audience for viewing and templates.
        $this->add_checkbox_group('roles', $c['roles'], 'sharing:form:roles', 1);
        $this->hide_unless_selected('roles', 1);

        if (!empty($c['users'])) {
            $mform->addElement('autocomplete', 'users', get_string('sharing:form:enrolledusers', 'local_eportfolio'),
                    $c['users'], ['multiple' => true, 'noselectionstring' => get_string('sharing:form:select:nousers',
                            'local_eportfolio'), 'placeholder' => get_string('sharing:form:select:searchusers', 'local_eportfolio')]);
            $mform->addHelpButton('users', 'sharing:form:enrolledusers', 'local_eportfolio');
            $mform->setType('users', PARAM_INT);
            $this->hide_unless_selected('users');
        }

        $this->add_checkbox_group('groups', $c['groups'], 'sharing:form:groups', 3);
        $this->hide_unless_selected('groups', 3);

        // Audience for grading: only grading teachers.
        if (!empty($c['shareoptions']['grade'])) {
            $this->add_checkbox_group('graderroles', $c['graderroles'], 'sharing:form:roles', 2);
            $mform->hideIf('graderroles', 'shareoption', 'neq', 'grade');
            $mform->hideIf('checkbox_controller2', 'shareoption', 'neq', 'grade');

            if (!empty($c['graders'])) {
                $mform->addElement('autocomplete', 'graders', get_string('sharing:form:graders', 'local_eportfolio'),
                        $c['graders'], ['multiple' => true, 'noselectionstring' => get_string('sharing:form:select:nousers',
                                'local_eportfolio'), 'placeholder' => get_string('sharing:form:select:searchusers',
                                'local_eportfolio')]);
                $mform->addHelpButton('graders', 'sharing:form:graders', 'local_eportfolio');
                $mform->setType('graders', PARAM_INT);
                $mform->hideIf('graders', 'shareoption', 'neq', 'grade');
            }
        }

        // End date, not for grading.
        $mform->addElement('advcheckbox', 'shareendenabled', get_string('sharing:form:enddate:enable', 'local_eportfolio'),
                get_string('sharing:form:enddate:label', 'local_eportfolio'), ['group' => 9], [0, 1]);
        $currentyear = (int) date('Y');
        $mform->addElement('date_time_selector', 'shareend', get_string('sharing:form:enddate:select', 'local_eportfolio'),
                ['startyear' => $currentyear, 'stopyear' => $currentyear + 3, 'step' => 5, 'optional' => false]);
        $mform->setDefault('shareend', time() + 4 * WEEKSECS);
        $mform->disabledIf('shareend', 'shareendenabled', 'eq', '0');
        $mform->hideIf('shareend', 'shareoption', 'eq', 'grade');
        $mform->hideIf('shareendenabled', 'shareoption', 'eq', 'grade');

        // Buttons: share, back to the course selection, cancel.
        $buttons = [$mform->createElement('submit', 'submitbutton', get_string('sharing:form:submit', 'local_eportfolio'))];
        if (!empty($c['backurl'])) {
            $buttons[] = $mform->createElement('html', \html_writer::link($c['backurl'], get_string('back'),
                    ['class' => 'btn btn-secondary ms-1']));
        }
        $buttons[] = $mform->createElement('cancel');
        $mform->addGroup($buttons, 'buttonar', '', [' '], false);
        $mform->closeHeaderBefore('buttonar');
    }

    /**
     * Add a group of checkboxes with a select all/none link.
     *
     * @param string $name
     * @param array $options id => name
     * @param string $labelkey string for label and help
     * @param int $groupid checkbox group
     * @return void
     */
    private function add_checkbox_group(string $name, array $options, string $labelkey, int $groupid): void {
        if (empty($options)) {
            return;
        }
        $mform = $this->_form;
        $checkboxes = [];
        foreach ($options as $key => $value) {
            $checkboxes[] = $mform->createElement('advcheckbox', $key, '', s($value), ['group' => $groupid], [0, $key]);
        }
        $mform->addGroup($checkboxes, $name, get_string($labelkey, 'local_eportfolio'), \html_writer::empty_tag('br'));
        $mform->addHelpButton($name, $labelkey, 'local_eportfolio');
        $this->add_checkbox_controller($groupid);
    }

    /**
     * Hide an audience element for grading and for the complete course.
     *
     * @param string $name
     * @param int|null $groupid checkbox group of the element, to hide its select all/none link as well
     * @return void
     */
    private function hide_unless_selected(string $name, ?int $groupid = null): void {
        $mform = $this->_form;
        $names = [$name];
        if ($groupid !== null) {
            $names[] = 'checkbox_controller' . $groupid;
        }
        foreach ($names as $element) {
            if (!$mform->elementExists($element)) {
                continue;
            }
            $mform->hideIf($element, 'shareoption', 'eq', 'grade');
            $mform->hideIf($element, 'audience', 'eq', 'full');
        }
    }

    /**
     * Check the submitted values against the offered options.
     *
     * @param array $data
     * @param array $files
     * @return array
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        $c = $this->_customdata;

        $type = $data['shareoption'] ?? '';
        if (empty($c['shareoptions'][$type])) {
            $errors['shareoptiongroup'] = get_string('required');
            return $errors;
        }

        if (!empty($c['existing'][$type])) {
            $errors['shareoptiongroup'] = get_string('sharing:share:alreadyexists', 'local_eportfolio');
        }

        if ($type === 'grade' && !isset($c['cms'][(int) ($data['cmid'] ?? 0)])) {
            $errors[(count($c['cms']) > 1) ? 'cmidgroup' : 'shareoptiongroup'] =
                    get_string('sharing:form:sharedactivity:error', 'local_eportfolio');
        }

        $share = $this->get_share_data((object) $data);
        if ($type === 'grade' || ($data['audience'] ?? '') === 'selected') {
            if ($share->roles === '' && $share->enrolled === '' && $share->coursegroups === '') {
                $field = ($type === 'grade') ? (isset($c['graders']) && $c['graders'] ? 'graders' : 'graderroles') :
                        'audiencegroup';
                $errors[$field] = get_string('sharing:form:nousersselected', 'local_eportfolio');
            }
        }

        if ($type !== 'grade' && !empty($data['shareendenabled']) && (int) $data['shareend'] <= time()) {
            $errors['shareend'] = get_string('sharing:form:enddate:past', 'local_eportfolio');
        }

        return $errors;
    }

    /**
     * The share as stored in local_eportfolio_share: only offered values, lists as "1, 2, 3".
     *
     * @param \stdClass $data submitted data
     * @return \stdClass shareoption, cmid, fullcourse, roles, enrolled, coursegroups, enddate
     */
    public function get_share_data(\stdClass $data): \stdClass {
        $c = $this->_customdata;
        $type = $data->shareoption ?? '';
        $isgrade = ($type === 'grade');

        $share = (object) [
            'shareoption' => $type,
            'cmid' => $isgrade ? (int) ($data->cmid ?? 0) : 0,
            'fullcourse' => (!$isgrade && ($data->audience ?? '') === 'full') ? 1 : 0,
            'roles' => '',
            'enrolled' => '',
            'coursegroups' => '',
            'enddate' => (!$isgrade && !empty($data->shareendenabled)) ? (int) $data->shareend : 0,
        ];

        if ($share->fullcourse) {
            return $share;
        }

        $checked = function($values, array $allowed): array {
            $ids = [];
            foreach ((array) $values as $key => $value) {
                if (!empty($value) && isset($allowed[(int) $key])) {
                    $ids[] = (int) $key;
                }
            }
            return $ids;
        };
        $selected = function($values, array $allowed): array {
            $ids = [];
            foreach ((array) $values as $value) {
                if (isset($allowed[(int) $value])) {
                    $ids[] = (int) $value;
                }
            }
            return array_values(array_unique($ids));
        };

        if ($isgrade) {
            $roles = $checked($data->graderroles ?? [], $c['graderroles']);
            $users = $selected($data->graders ?? [], $c['graders'] ?? []);
            $groups = [];
        } else {
            $roles = $checked($data->roles ?? [], $c['roles']);
            $users = $selected($data->users ?? [], $c['users'] ?? []);
            $groups = $checked($data->groups ?? [], $c['groups']);
        }

        $share->roles = implode(', ', $roles);
        $share->enrolled = implode(', ', $users);
        $share->coursegroups = implode(', ', $groups);

        return $share;
    }
}
