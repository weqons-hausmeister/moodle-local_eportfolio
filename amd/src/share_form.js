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
 * Share wizard: live summary of what will be shared with whom.
 *
 * The summary is a plain list (no live region), so it does not interrupt screen reader users while they fill in the
 * form. Without JavaScript it stays hidden and the form works as usual.
 *
 * @module     local_eportfolio/share_form
 * @copyright  2026 weQon UG <support@weqon.net>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import $ from 'jquery';
import {getStrings} from 'core/str';
import Pending from 'core/pending';

const COMPONENT = 'local_eportfolio';

/**
 * Text of the label of a checked radio button or checkbox, without the description.
 *
 * @param {HTMLInputElement} input
 * @returns {String}
 */
const labelText = (input) => {
    const label = input.closest('label') || document.querySelector(`label[for="${input.id}"]`);
    if (!label) {
        return input.value;
    }
    const title = label.querySelector('.epf-choicecard__title');
    return (title ? title.textContent : label.textContent).trim();
};

/**
 * Number of selected entries of an autocomplete (the original select keeps the values).
 *
 * @param {HTMLFormElement} form
 * @param {String} name
 * @returns {Number}
 */
const countSelected = (form, name) => {
    const select = form.querySelector(`select[name="${name}[]"]`);
    return select ? [...select.options].filter((option) => option.selected && option.value !== '').length : 0;
};

/**
 * Number of checked checkboxes of a group.
 *
 * @param {HTMLFormElement} form
 * @param {String} name
 * @returns {Number}
 */
const countChecked = (form, name) =>
    form.querySelectorAll(`input[type="checkbox"][name^="${name}["]:checked`).length;

/**
 * Initialise.
 *
 * @param {Object} config
 * @param {String} config.course name of the course
 */
export const init = async(config) => {
    const summary = document.querySelector('[data-region="epf-sharesummary"]');
    const list = summary ? summary.querySelector('[data-region="epf-summarylist"]') : null;
    const form = document.querySelector('form.mform input[name="shareoption"]')?.form;
    if (!summary || !list || !form) {
        return;
    }

    const pending = new Pending('local_eportfolio/share_form:init');
    const keys = [
        'sharing:summary:course', 'sharing:summary:type', 'sharing:summary:activity', 'sharing:summary:audience',
        'sharing:summary:until', 'sharing:summary:noenddate', 'overview:table:participants:fullcourse',
        'sharing:summary:people', 'sharing:summary:roles', 'sharing:summary:groups', 'sharing:summary:nobody',
    ];
    const values = await getStrings(keys.map((key) => ({key, component: COMPONENT})));
    const str = Object.fromEntries(keys.map((key, index) => [key, values[index]]));

    /**
     * Build the summary from the current values.
     */
    const render = () => {
        const type = form.querySelector('input[name="shareoption"]:checked');
        const isgrade = type && type.value === 'grade';
        const rows = [[str['sharing:summary:course'], config.course]];

        if (type) {
            rows.push([str['sharing:summary:type'], labelText(type)]);
        }

        if (isgrade) {
            const cm = form.querySelector('input[name="cmid"]:checked');
            const hiddencm = form.querySelector('input[type="hidden"][name="cmid"]');
            const cmid = cm ? cm.value : (hiddencm ? hiddencm.value : '');
            if (config.cms && config.cms[cmid]) {
                rows.push([str['sharing:summary:activity'], config.cms[cmid]]);
            }
        }

        const audience = form.querySelector('input[name="audience"]:checked');
        let audiencetext;
        if (!isgrade && audience && audience.value === 'full') {
            audiencetext = str['overview:table:participants:fullcourse'];
        } else {
            const parts = [];
            const people = isgrade ? countSelected(form, 'graders') : countSelected(form, 'users');
            const roles = isgrade ? countChecked(form, 'graderroles') : countChecked(form, 'roles');
            const groups = isgrade ? 0 : countChecked(form, 'groups');
            if (people) {
                parts.push(str['sharing:summary:people'].replace('{$a}', people));
            }
            if (roles) {
                parts.push(str['sharing:summary:roles'].replace('{$a}', roles));
            }
            if (groups) {
                parts.push(str['sharing:summary:groups'].replace('{$a}', groups));
            }
            audiencetext = parts.length ? parts.join(', ') : str['sharing:summary:nobody'];
        }
        rows.push([str['sharing:summary:audience'], audiencetext]);

        if (!isgrade) {
            const enabled = form.querySelector('input[type="checkbox"][name="shareendenabled"]');
            let until = str['sharing:summary:noenddate'];
            if (enabled && enabled.checked) {
                const part = (name) => form.querySelector(`select[name="shareend[${name}]"]`)?.value;
                const date = new Date(part('year'), part('month') - 1, part('day'), part('hour'), part('minute'));
                until = date.toLocaleString(document.documentElement.lang || undefined,
                    {dateStyle: 'medium', timeStyle: 'short'});
            }
            rows.push([str['sharing:summary:until'], until]);
        }

        list.replaceChildren(...rows.flatMap(([term, description]) => {
            const dt = document.createElement('dt');
            dt.className = 'small text-body-secondary fw-normal';
            dt.textContent = term;
            const dd = document.createElement('dd');
            dd.className = 'mb-2';
            dd.textContent = description;
            return [dt, dd];
        }));
    };

    // The autocomplete triggers its change event with jQuery, which native listeners do not receive.
    $(form).on('change', (e) => {
        // Grading is always shared with selected people, so the audience fields for grading stay visible.
        if (e.target.name === 'shareoption' && e.target.value === 'grade') {
            const selected = form.querySelector('input[name="audience"][value="selected"]');
            if (selected && !selected.checked) {
                selected.checked = true;
                selected.dispatchEvent(new Event('change', {bubbles: true}));
            }
        }
        render();
    });

    render();
    summary.hidden = false;
    pending.resolve();
};
