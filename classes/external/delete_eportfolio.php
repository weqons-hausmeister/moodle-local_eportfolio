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

namespace local_eportfolio\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_single_structure;
use core_external\external_value;
use local_eportfolio\local\eportfolio_manager;

/**
 * Delete one of my ePortfolios (same rules as actions.php?action=delete).
 *
 * @package     local_eportfolio
 * @copyright   2026 weQon UG <support@weqon.net>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class delete_eportfolio extends external_api {

    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'id' => new external_value(PARAM_INT, 'Id of the ePortfolio'),
        ]);
    }

    /**
     * Delete the ePortfolio of the current user.
     *
     * @param int $id
     * @return array
     */
    public static function execute(int $id): array {
        global $USER;

        ['id' => $id] = self::validate_parameters(self::execute_parameters(), ['id' => $id]);

        self::validate_context(\context_user::instance($USER->id));

        if (isguestuser()) {
            throw new \moodle_exception('error:noguestaccess', 'local_eportfolio');
        }
        require_capability('local/eportfolio:view_eport', \context_system::instance());

        $removedshares = eportfolio_manager::delete($id, (int) $USER->id);

        return ['success' => true, 'removedshares' => $removedshares];
    }

    /**
     * Return structure.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'success' => new external_value(PARAM_BOOL, 'The ePortfolio was deleted'),
            'removedshares' => new external_value(PARAM_INT, 'Number of removed shares'),
        ]);
    }
}
