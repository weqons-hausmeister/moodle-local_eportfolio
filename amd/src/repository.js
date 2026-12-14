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
 * Web service calls of local_eportfolio.
 *
 * @module     local_eportfolio/repository
 * @copyright  2026 weQon UG <support@weqon.net>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {call as fetchMany} from 'core/ajax';
import {setUserPreference} from 'core_user/repository';

/**
 * Delete one of my ePortfolios.
 *
 * @param {Number} id id of the ePortfolio (local_eportfolio)
 * @returns {Promise<{success: Boolean, removedshares: Number}>}
 */
export const deleteEportfolio = (id) => fetchMany([{
    methodname: 'local_eportfolio_delete_eportfolio',
    args: {id},
}])[0];

/**
 * Withdraw one of my shares.
 *
 * @param {Number} shareid id of the share (local_eportfolio_share)
 * @returns {Promise<{success: Boolean}>}
 */
export const unshare = (shareid) => fetchMany([{
    methodname: 'local_eportfolio_unshare',
    args: {shareid},
}])[0];

/**
 * Store the view of the overview (cards or list).
 *
 * @param {String} view
 * @returns {Promise}
 */
export const setView = (view) => setUserPreference('local_eportfolio_view', view);
