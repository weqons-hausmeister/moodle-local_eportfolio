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

namespace local_eportfolio\local\hooks\output;

use local_eportfolio\local\appearance as appearance_settings;

/**
 * Adds the configured ePortfolio colours to the page head.
 *
 * @package     local_eportfolio
 * @copyright   2026 weQon UG <support@weqon.net>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class appearance {
    /**
     * Write the colour custom properties, if at least one colour is configured.
     *
     * @param \core\hook\output\before_standard_head_html_generation $hook
     */
    public static function callback(\core\hook\output\before_standard_head_html_generation $hook): void {
        if (during_initial_install()) {
            return;
        }

        $css = appearance_settings::get_css();
        if ($css !== '') {
            // The CSS only contains validated hex values and fixed property names.
            $hook->add_html('<style id="local-eportfolio-appearance">' . $css . '</style>');
        }
    }
}
