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
 * Share wizard, step 1: select the course.
 *
 * @package     local_eportfolio
 * @copyright   2026 weQon UG <support@weqon.net>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/formslib.php');

/**
 * Share wizard, step 1: select the course.
 */
class share_course_form extends moodleform {

    /**
     * Build the form.
     *
     * Custom data: id (ePortfolio), courses (id => formatted name).
     *
     * @return void
     */
    public function definition() {
        $mform = $this->_form;
        $courses = $this->_customdata['courses'];

        $mform->addElement('hidden', 'id', $this->_customdata['id']);
        $mform->setType('id', PARAM_INT);

        $mform->addElement('autocomplete', 'course', get_string('sharing:form:sharedcourses', 'local_eportfolio'),
                ['' => ''] + $courses, [
                        'multiple' => false,
                        'noselectionstring' => get_string('sharing:form:select:singlecourse', 'local_eportfolio'),
                        'placeholder' => get_string('sharing:form:select:searchcourse', 'local_eportfolio'),
                ]);
        $mform->setType('course', PARAM_INT);
        $mform->addHelpButton('course', 'sharing:form:sharedcourses', 'local_eportfolio');
        $mform->addRule('course', get_string('sharing:form:select:hint', 'local_eportfolio'), 'required', null, 'client');

        $this->add_action_buttons(true, get_string('next'));
    }

    /**
     * Only the offered courses can be selected.
     *
     * @param array $data
     * @param array $files
     * @return array
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        if (empty($data['course']) || !isset($this->_customdata['courses'][(int) $data['course']])) {
            $errors['course'] = get_string('sharing:form:select:hint', 'local_eportfolio');
        }
        return $errors;
    }
}
