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

namespace local_eportfolio\admin;

use local_eportfolio\local\appearance;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/adminlib.php');

/**
 * Colour picker that only accepts hex colours (or an empty value for the default).
 *
 * Shows a hint, if the colour is very light and highlights would be hard to see on a light background.
 *
 * @package     local_eportfolio
 * @copyright   2026 weQon UG <support@weqon.net>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_colour extends \admin_setting_configcolourpicker {

    /**
     * Only allow empty values and hex colours.
     *
     * @param string $data
     * @return bool|string true or error message
     */
    public function validate($data) {
        $data = trim((string) $data);
        if ($data === '' || appearance::normalise_hex($data) !== null) {
            return true;
        }
        return get_string('settings:appearance:invalidcolour', 'local_eportfolio');
    }

    /**
     * Store the normalised value.
     *
     * @param string $data
     * @return string empty on success, error message otherwise
     */
    public function write_setting($data) {
        $data = trim((string) $data);
        $validated = $this->validate($data);
        if ($validated !== true) {
            return $validated;
        }
        $value = ($data === '') ? '' : appearance::normalise_hex($data);
        return ($this->config_write($this->name, $value) ? '' : get_string('errorsetting', 'admin'));
    }

    /**
     * Add a contrast hint to the description, if the stored colour is very light.
     *
     * @param mixed $data
     * @param string $query
     * @return string
     */
    public function output_html($data, $query = '') {
        $hex = appearance::normalise_hex((string) $data);
        if ($hex !== null && appearance::contrast_ratio($hex, '#ffffff') < 3) {
            $this->description .= \html_writer::div(
                get_string('settings:appearance:lowcontrast', 'local_eportfolio'),
                'alert alert-warning mt-2 mb-0 py-2'
            );
        }
        return parent::output_html($data, $query);
    }
}
