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
 * External functions of local_eportfolio.
 *
 * @package     local_eportfolio
 * @copyright   2026 weQon UG <support@weqon.net>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'local_eportfolio_delete_eportfolio' => [
        'classname' => \local_eportfolio\external\delete_eportfolio::class,
        'description' => 'Delete one of my ePortfolios.',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'local/eportfolio:view_eport',
        'loginrequired' => true,
    ],
    'local_eportfolio_unshare' => [
        'classname' => \local_eportfolio\external\unshare::class,
        'description' => 'Withdraw one of my shares.',
        'type' => 'write',
        'ajax' => true,
        'capabilities' => 'local/eportfolio:view_eport',
        'loginrequired' => true,
    ],
];
