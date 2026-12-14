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
 * lib.php for ePortfolio.
 *
 * @package     local_eportfolio
 * @copyright   2024 weQon UG <support@weqon.net>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

/**
 * User preferences of local_eportfolio that can be changed via core_user_set_user_preferences (AJAX).
 *
 * @return array[]
 */
function local_eportfolio_user_preferences() {
    return [
        'local_eportfolio_view' => [
            'type' => PARAM_ALPHA,
            'null' => NULL_NOT_ALLOWED,
            'default' => \local_eportfolio\local\appearance::VIEW_CARDS,
            'choices' => [
                \local_eportfolio\local\appearance::VIEW_CARDS,
                \local_eportfolio\local\appearance::VIEW_LIST,
            ],
            'permissioncallback' => [core_user::class, 'is_current_user'],
        ],
    ];
}
