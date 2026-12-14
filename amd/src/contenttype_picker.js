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
 * Instant search in the H5P content type selection.
 *
 * @module     local_eportfolio/contenttype_picker
 * @copyright  2026 weQon UG <support@weqon.net>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Initialise.
 *
 * @param {String} selector of the picker
 */
export const init = (selector) => {
    const root = document.querySelector(selector);
    const search = root ? root.querySelector('[data-region="epf-picker-search"]') : null;
    if (!search) {
        return;
    }
    const items = [...root.querySelectorAll('[data-region="epf-picker-item"]')];
    const empty = root.querySelector('[data-region="epf-picker-empty"]');

    // The search field is only useful with JavaScript.
    search.hidden = false;
    search.addEventListener('input', () => {
        const query = search.value.trim().toLowerCase();
        let shown = 0;
        items.forEach((item) => {
            item.hidden = query !== '' && !item.dataset.search.includes(query);
            shown += item.hidden ? 0 : 1;
        });
        empty.hidden = shown > 0;
    });
};
