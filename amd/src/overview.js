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
 * Overview of the ePortfolios: instant search, filter, sort, view switch, selection and actions without reload.
 *
 * Everything is rendered on the server and works without JavaScript (GET form, confirmation pages). This module
 * only enhances the page.
 *
 * @module     local_eportfolio/overview
 * @copyright  2026 weQon UG <support@weqon.net>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {getString} from 'core/str';
import Pending from 'core/pending';
import Notification from 'core/notification';
import {add as addToast} from 'core/toast';
import ModalSaveCancel from 'core/modal_save_cancel';
import ModalEvents from 'core/modal_events';
import * as Repository from 'local_eportfolio/repository';

const COMPONENT = 'local_eportfolio';

const SELECTORS = {
    item: '[data-region="epf-item"]',
    collection: '[data-region="epf-collection"]',
    content: '[data-region="epf-content"]',
    toolbar: '[data-region="epf-toolbar"]',
    search: '[data-region="epf-search"]',
    filter: '[data-region="epf-filter"]',
    sort: '[data-region="epf-sort"]',
    view: '[data-region="epf-view"]',
    resultinfo: '[data-region="epf-resultinfo"]',
    noresults: '[data-region="epf-noresults"]',
    sectionempty: '[data-region="epf-sectionempty"]',
    select: '[data-region="epf-select"]',
    bulkbar: '[data-region="epf-bulkbar"]',
    selectioncount: '[data-region="epf-selectioncount"]',
    downloadlabel: '[data-region="epf-downloadlabel"]',
    title: '[data-region="epf-title"]',
    action: '[data-epf-action]',
};

/** @var {Number} Time of the remove animation, see styles.css. */
const REMOVE_DURATION = 200;

/**
 * Debounce a function.
 *
 * @param {Function} fn
 * @param {Number} delay
 * @returns {Function}
 */
const debounce = (fn, delay) => {
    let timer = null;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
    };
};

/**
 * Does the user prefer reduced motion?
 *
 * @returns {Boolean}
 */
const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/**
 * Enhanced overview of one section.
 */
class Overview {

    /**
     * Constructor.
     *
     * @param {HTMLElement} root
     */
    constructor(root) {
        this.root = root;
        this.section = root.dataset.section;
        this.collection = root.querySelector(SELECTORS.collection);
        this.toolbar = root.querySelector(SELECTORS.toolbar);
        this.search = root.querySelector(SELECTORS.search);
        this.filter = root.querySelector(SELECTORS.filter);
        this.sort = root.querySelector(SELECTORS.sort);
        this.lastsort = this.sort ? this.sort.value : '';

        root.classList.add('epf-js');

        if (this.collection) {
            this.registerToolbar();
            this.registerSelection();
        }
        this.registerActions();
    }

    /**
     * All entries.
     *
     * @returns {HTMLElement[]}
     */
    get items() {
        return this.collection ? [...this.collection.querySelectorAll(SELECTORS.item)] : [];
    }

    /**
     * Search, filter, sort and view switch.
     */
    registerToolbar() {
        if (!this.toolbar) {
            return;
        }

        // The form is only submitted without JavaScript.
        this.toolbar.addEventListener('submit', (e) => {
            e.preventDefault();
            this.apply();
        });

        if (this.search) {
            this.search.addEventListener('input', debounce(() => this.apply(), 150));
        }

        this.toolbar.addEventListener('change', (e) => {
            if (e.target.name === 'view') {
                this.switchView(e.target.value);
            } else if (e.target !== this.search) {
                this.apply();
            }
        });
    }

    /**
     * Current value of the chip filter.
     *
     * @returns {{name: String, value: String}|null}
     */
    getFilter() {
        if (!this.filter) {
            return null;
        }
        const checked = this.filter.querySelector('input:checked');
        return {name: this.filter.dataset.filter, value: checked ? checked.value : ''};
    }

    /**
     * Show the entries that match search and filter, sort them and keep the URL in sync.
     *
     * @returns {Promise}
     */
    async apply() {
        const pending = new Pending('local_eportfolio/overview:apply');
        const query = this.search ? this.search.value.trim().toLowerCase() : '';
        const filter = this.getFilter();
        const courseinput = this.toolbar ? this.toolbar.querySelector('input[name="course"]') : null;
        const courseid = courseinput ? courseinput.value : '';
        const items = this.items;

        let shown = 0;
        items.forEach((item) => {
            const match = (!query || item.dataset.search.includes(query)) &&
                (!filter || !filter.value || item.dataset[filter.name] === filter.value) &&
                (!courseid || item.dataset.courseid === courseid);
            item.hidden = !match;
            if (match) {
                shown++;
            }
        });

        if (this.sort && this.sort.value !== this.lastsort) {
            this.lastsort = this.sort.value;
            this.sortItems(items, this.sort.value);
        }

        const noresults = this.root.querySelector(SELECTORS.noresults);
        if (noresults) {
            noresults.hidden = shown > 0 || items.length === 0;
        }

        this.updateUrl(query, filter);
        await this.updateResultInfo(shown, items.length);
        this.updateSelection();
        pending.resolve();
    }

    /**
     * Sort the entries in the DOM.
     *
     * @param {HTMLElement[]} items
     * @param {String} field title, modified, created or shared
     */
    sortItems(items, field) {
        const sorted = items.slice().sort((a, b) => {
            if (field === 'title') {
                return a.dataset.title.localeCompare(b.dataset.title);
            }
            return Number(b.dataset[field]) - Number(a.dataset[field]);
        });
        sorted.forEach((item) => this.collection.append(item));
    }

    /**
     * Keep search, filter and sort in the URL, so a reload or a shared link shows the same.
     *
     * @param {String} query
     * @param {Object|null} filter
     */
    updateUrl(query, filter) {
        const url = new URL(window.location.href);
        const set = (name, value) => (value ? url.searchParams.set(name, value) : url.searchParams.delete(name));
        set('q', query);
        if (filter) {
            set(filter.name, filter.value);
        }
        if (this.sort) {
            set('sort', this.sort.selectedIndex > 0 ? this.sort.value : '');
        }
        window.history.replaceState(window.history.state, '', url.toString());
    }

    /**
     * "x of y shown".
     *
     * @param {Number} shown
     * @param {Number} total
     * @returns {Promise}
     */
    async updateResultInfo(shown, total) {
        const info = this.root.querySelector(SELECTORS.resultinfo);
        if (info) {
            info.textContent = await getString('overview:results', COMPONENT, {shown, total});
        }
    }

    /**
     * Switch between cards and list and store the preference.
     *
     * @param {String} view cards or list
     */
    switchView(view) {
        this.collection.classList.toggle('epf-collection--cards', view === 'cards');
        this.collection.classList.toggle('epf-collection--list', view === 'list');

        const pending = new Pending('local_eportfolio/overview:view');
        Repository.setView(view)
            .catch(Notification.exception)
            .finally(() => pending.resolve());
    }

    /**
     * Selection of entries for the download.
     */
    registerSelection() {
        this.bulkbar = this.root.querySelector(SELECTORS.bulkbar);
        if (!this.bulkbar) {
            return;
        }

        this.collection.addEventListener('change', (e) => {
            if (e.target.matches(SELECTORS.select)) {
                this.updateSelection();
            }
        });

        this.root.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.getSelected().length && !e.target.closest('.dropdown-menu')) {
                this.setSelection(false);
            }
        });

        this.updateSelection();
    }

    /**
     * Selected checkboxes.
     *
     * @returns {HTMLInputElement[]}
     */
    getSelected() {
        return [...this.root.querySelectorAll(`${SELECTORS.select}:checked`)];
    }

    /**
     * Select all visible entries or clear the selection.
     *
     * @param {Boolean} selected
     */
    setSelection(selected) {
        this.items.forEach((item) => {
            const checkbox = item.querySelector(SELECTORS.select);
            if (checkbox && (!selected || !item.hidden)) {
                checkbox.checked = selected;
            }
        });
        this.updateSelection();
    }

    /**
     * Update counter, buttons and labels of the bulk bar.
     *
     * @returns {Promise}
     */
    async updateSelection() {
        if (!this.bulkbar) {
            return;
        }

        const selected = this.getSelected();
        const visible = this.items.filter((item) => !item.hidden && item.querySelector(SELECTORS.select));

        this.items.forEach((item) => {
            const checkbox = item.querySelector(SELECTORS.select);
            item.classList.toggle('is-selected', !!(checkbox && checkbox.checked));
        });

        this.bulkbar.classList.toggle('is-active', selected.length > 0);
        this.bulkbar.querySelector('[data-epf-action="selectnone"]').hidden = selected.length === 0;
        this.bulkbar.querySelector('[data-epf-action="selectall"]').hidden =
            visible.length === 0 || visible.every((item) => item.querySelector(SELECTORS.select).checked);

        const count = this.bulkbar.querySelector(SELECTORS.selectioncount);
        const label = this.bulkbar.querySelector(SELECTORS.downloadlabel);
        if (selected.length) {
            count.textContent = await getString('overview:selection:count', COMPONENT, selected.length);
            label.textContent = await getString('overview:download:selected', COMPONENT, selected.length);
        } else {
            count.textContent = await getString('overview:selection:none', COMPONENT);
            label.textContent = await getString('overview:download:all', COMPONENT, this.items.length);
        }
    }

    /**
     * Delete, withdraw, use a template, preview, reset the filter, select.
     */
    registerActions() {
        this.root.addEventListener('click', (e) => {
            const trigger = e.target.closest(SELECTORS.action);
            if (!trigger || !this.root.contains(trigger)) {
                return;
            }

            const handlers = {
                'delete': () => this.deleteEportfolio(trigger),
                'unshare': () => this.unshare(trigger),
                'usetemplate': () => this.useTemplate(trigger),
                'preview': () => this.preview(trigger),
                'reset': () => this.resetFilter(),
                'selectall': () => this.setSelection(true),
                'selectnone': () => this.setSelection(false),
            };
            const handler = handlers[trigger.dataset.epfAction];
            if (handler) {
                e.preventDefault();
                handler();
            }
        });
    }

    /**
     * Clear search and filter.
     */
    resetFilter() {
        if (this.search) {
            this.search.value = '';
        }
        if (this.filter) {
            const first = this.filter.querySelector('input');
            if (first) {
                first.checked = true;
            }
        }
        this.apply();
        if (this.search) {
            this.search.focus();
        }
    }

    /**
     * Ask and delete an ePortfolio without reload.
     *
     * @param {HTMLElement} trigger
     * @returns {Promise}
     */
    async deleteEportfolio(trigger) {
        const title = trigger.dataset.title;
        const sharecount = Number(trigger.dataset.sharecount || 0);
        const item = trigger.closest(SELECTORS.item);

        let message = await getString('delete:confirm:message', COMPONENT, title);
        if (sharecount) {
            message += ' ' + await getString('delete:confirm:shares', COMPONENT, sharecount);
        }

        try {
            await Notification.deleteCancelPromise(
                await getString('delete:confirm:title', COMPONENT, title),
                message,
                await getString('delete', 'core'),
            );
        } catch {
            return;
        }

        const pending = new Pending('local_eportfolio/overview:delete');
        try {
            const result = await Repository.deleteEportfolio(Number(trigger.dataset.id));
            await this.removeItem(item);
            this.changeCount('my', -1);
            if (result.removedshares) {
                this.changeCount('myshares', -result.removedshares);
            }
            addToast(await getString('delete:success:title', COMPONENT, title));
        } catch (error) {
            Notification.exception(error);
        }
        pending.resolve();
    }

    /**
     * Ask and withdraw a share without reload.
     *
     * @param {HTMLElement} trigger
     * @returns {Promise}
     */
    async unshare(trigger) {
        const title = trigger.dataset.title;
        const item = trigger.closest(SELECTORS.item);

        try {
            await Notification.deleteCancelPromise(
                await getString('undo:confirm:title', COMPONENT),
                await getString('undo:confirm:message', COMPONENT, {title, course: trigger.dataset.course}),
                await getString('overview:action:unshare', COMPONENT),
            );
        } catch {
            return;
        }

        const pending = new Pending('local_eportfolio/overview:unshare');
        try {
            await Repository.unshare(Number(trigger.dataset.id));
            this.changeCount('myshares', -1);

            if (this.section === 'my') {
                // The ePortfolio stays, only the template share is gone.
                const entry = trigger.closest('li');
                if (entry.previousElementSibling && entry.previousElementSibling.querySelector('.dropdown-divider') &&
                        entry.nextElementSibling && entry.nextElementSibling.querySelector('[data-epf-action]')) {
                    entry.previousElementSibling.remove();
                }
                entry.remove();
                this.changeChip(item, trigger.dataset.sharetype, -1);
            } else {
                await this.removeItem(item);
            }
            addToast(await getString('undo:success', COMPONENT));
        } catch (error) {
            Notification.exception(error);
        }
        pending.resolve();
    }

    /**
     * Ask and copy a template to my ePortfolios. This continues with a page request (editor).
     *
     * @param {HTMLElement} trigger
     * @returns {Promise}
     */
    async useTemplate(trigger) {
        try {
            await Notification.saveCancelPromise(
                await getString('use:template:header', COMPONENT),
                await getString('use:template:confirm:message', COMPONENT, trigger.dataset.title),
                await getString('overview:action:usetemplate', COMPONENT),
            );
        } catch {
            return;
        }
        this.goConfirmed(trigger.href);
    }

    /**
     * Open the confirmed action URL.
     *
     * @param {String} href
     */
    goConfirmed(href) {
        const url = new URL(href);
        url.searchParams.set('confirm', 1);
        window.location.href = url.toString();
    }

    /**
     * Preview of a template in a modal. The player is loaded only when the modal is opened.
     *
     * @param {HTMLElement} trigger
     * @returns {Promise}
     */
    async preview(trigger) {
        const item = trigger.closest(SELECTORS.item);
        const use = item ? item.querySelector('[data-epf-action="usetemplate"]') : null;
        const url = new URL(trigger.href);
        url.searchParams.set('embed', 1);

        const iframe = document.createElement('iframe');
        iframe.className = 'epf-preview__frame';
        iframe.src = url.toString();
        iframe.title = await getString('overview:preview:title', COMPONENT, trigger.dataset.title);
        iframe.setAttribute('loading', 'lazy');

        const body = document.createElement('div');
        body.className = 'epf-preview';
        body.append(iframe);

        const modal = await ModalSaveCancel.create({
            title: trigger.dataset.title,
            body: body,
            large: true,
            show: true,
            removeOnClose: true,
            buttons: {
                save: await getString('overview:action:usetemplate', COMPONENT),
                cancel: await getString('closebuttontitle', 'core'),
            },
        });

        if (!use) {
            modal.getRoot().find('[data-action="save"]').remove();
            return;
        }
        modal.getRoot().on(ModalEvents.save, () => this.goConfirmed(use.href));
    }

    /**
     * Animate and remove an entry, keep the focus in a sensible place.
     *
     * @param {HTMLElement} item
     * @returns {Promise}
     */
    async removeItem(item) {
        if (!item) {
            return;
        }

        const items = this.items.filter((entry) => !entry.hidden);
        const index = items.indexOf(item);
        const next = items[index + 1] || items[index - 1] || null;

        item.classList.add('is-removing');
        if (!reducedMotion()) {
            await new Promise((resolve) => setTimeout(resolve, REMOVE_DURATION));
        }
        item.remove();

        if (!this.items.length) {
            const content = this.root.querySelector(SELECTORS.content);
            const empty = this.root.querySelector(SELECTORS.sectionempty);
            if (content) {
                content.hidden = true;
            }
            if (empty) {
                empty.hidden = false;
                const action = empty.querySelector('a, button');
                (action || empty).focus();
            }
            return;
        }

        await this.apply();
        const focus = next ? next.querySelector(SELECTORS.title) : this.search;
        if (focus) {
            focus.focus();
        }
    }

    /**
     * Change the number in the section navigation.
     *
     * @param {String} section
     * @param {Number} delta
     */
    changeCount(section, delta) {
        this.root.querySelectorAll(`[data-epf-count="${section}"]`).forEach((badge) => {
            badge.textContent = Math.max(0, Number(badge.textContent) + delta);
        });
    }

    /**
     * Change the number of a share chip of an entry, remove it at 0.
     *
     * @param {HTMLElement} item
     * @param {String} type
     * @param {Number} delta
     * @returns {Promise}
     */
    async changeChip(item, type, delta) {
        const chip = item ? item.querySelector(`[data-epf-chip="${type}"]`) : null;
        if (!chip) {
            return;
        }
        const count = Number(chip.dataset.count) + delta;
        if (count <= 0) {
            chip.remove();
            return;
        }
        chip.dataset.count = count;
        chip.querySelector('.epf-chip__text').textContent = await getString('overview:chip:' + type, COMPONENT, count);
    }
}

/**
 * Enhance the overview.
 *
 * @param {String} selector of the overview root element
 */
export const init = (selector) => {
    const root = document.querySelector(selector);
    if (!root || root.dataset.epfInit) {
        return;
    }
    root.dataset.epfInit = '1';
    new Overview(root);
};
