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
 * AI Login Designer page: live preview, colour picker, style cards and the AI palette buttons.
 *
 * @module     local_ailogin/admin
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import * as Notification from 'core/notification';
import {getString} from 'core/str';

const DEVICES = {
    desktop: {width: 1440, height: 900},
    mobile: {width: 390, height: 780},
};

let config = {};
let device = 'desktop';
let timer = null;
let lastUrl = '';

const form = () => document.getElementById('ailogin-form');
const field = (name) => form().querySelector('[name="' + name + '"]');

/**
 * Reads the current, unsaved values from the form.
 *
 * @returns {Object}
 */
const values = () => {
    const style = form().querySelector('input[name="design_style"]:checked');
    const white = form().querySelector('input[type="checkbox"][name="logowhite"]');
    return {
        style: style ? style.value : 'elegant',
        color: (field('primary_color').value || '').trim(),
        slogan: field('slogan').value,
        subtext: field('subtext').value,
        logo: field('logo') ? field('logo').value : -1,
        icon: field('favicon') ? field('favicon').value : -1,
        white: white && white.checked ? 1 : 0,
    };
};

/**
 * Sizes the preview so the page is drawn at its real width and scaled to fit.
 */
const fit = () => {
    const frame = document.querySelector('.ailogin-frame');
    const viewport = document.querySelector('.ailogin-frame__viewport');
    const iframe = document.getElementById('ailogin-preview');
    if (!frame || !viewport || !iframe) {
        return;
    }
    const size = DEVICES[device];
    frame.dataset.device = device;
    const available = frame.clientWidth - (device === 'mobile' ? 0 : 0);
    const target = device === 'mobile' ? Math.min(available, 300) : available;
    const scale = target / size.width;
    iframe.style.width = size.width + 'px';
    iframe.style.height = size.height + 'px';
    iframe.style.transform = 'scale(' + scale + ')';
    viewport.style.width = Math.round(size.width * scale) + 'px';
    viewport.style.height = Math.round(size.height * scale) + 'px';
};

/**
 * Reloads the preview with the form's current values.
 *
 * @param {boolean} force Reload even if nothing changed.
 */
const refresh = (force = false) => {
    const v = values();
    const params = new URLSearchParams({
        style: v.style, color: v.color, slogan: v.slogan, subtext: v.subtext,
        logo: v.logo, icon: v.icon, white: v.white, t: force ? Date.now() : 0,
    });
    const url = config.previewurl + '?' + params.toString();
    if (url === lastUrl && !force) {
        return;
    }
    lastUrl = url;
    const viewport = document.querySelector('.ailogin-frame__viewport');
    viewport.classList.add('is-loading');
    document.getElementById('ailogin-preview').src = url;
    document.querySelectorAll('.ailogin-thumb').forEach((thumb) => {
        if (/^#[0-9a-f]{3}([0-9a-f]{3})?$/i.test(v.color)) {
            thumb.style.setProperty('--ailogin-thumb', v.color);
        }
    });
};

const later = (force = false) => {
    clearTimeout(timer);
    timer = setTimeout(() => refresh(force), 350);
};

/**
 * Adds a native colour picker beside the colour text box and keeps the two in step.
 */
const colourPicker = () => {
    const text = field('primary_color');
    if (!text || text.dataset.ailoginPicker) {
        return;
    }
    text.dataset.ailoginPicker = '1';
    const picker = document.createElement('input');
    picker.type = 'color';
    picker.className = 'ailogin-colourpicker';
    picker.setAttribute('aria-label', text.closest('.fitem')?.querySelector('label')?.textContent?.trim() || 'Colour');
    const sync = () => {
        if (/^#[0-9a-f]{6}$/i.test(text.value.trim())) {
            picker.value = text.value.trim();
        }
    };
    sync();
    text.insertAdjacentElement('beforebegin', picker);
    picker.addEventListener('input', () => {
        text.value = picker.value.toUpperCase();
        later();
    });
    text.addEventListener('input', sync);
};

/**
 * Posts an action to ajax.php.
 *
 * @param {Object} data Fields to send.
 * @returns {Promise<Object>}
 */
const post = async(data) => {
    const body = new FormData();
    Object.entries({...data, sesskey: config.sesskey}).forEach(([k, v]) => body.append(k, v));
    const response = await fetch(config.ajaxurl, {method: 'POST', body, credentials: 'same-origin'});
    return response.json();
};

const confirmAction = async(question, label) => {
    const title = await getString('generate_title', 'local_ailogin');
    if (typeof Notification.saveCancelPromise === 'function') {
        try {
            await Notification.saveCancelPromise(title, question, label);
            return true;
        } catch (e) {
            return false;
        }
    }
    const no = await getString('cancel', 'core');
    return new Promise((resolve) => {
        Notification.confirm(title, question, label, no, () => resolve(true), () => resolve(false));
    });
};

const status = (text, error = false) => {
    const el = document.getElementById('ailogin-ai-status');
    el.textContent = text;
    el.classList.toggle('text-danger', error);
};

const generate = async() => {
    const button = document.getElementById('ailogin-generate');
    const question = await getString(config.ownai ? 'byok_confirm' : 'generate_confirm', 'local_ailogin');
    const label = await getString('generate_btn', 'local_ailogin');
    if (!(await confirmAction(question, label))) {
        return;
    }
    const v = values();
    button.disabled = true;
    button.textContent = await getString('generating', 'local_ailogin');
    status('');
    try {
        const res = await post({action: 'generate', color: v.color, style: v.style, slogan: v.slogan});
        if (res.ok) {
            status(res.message);
            document.getElementById('ailogin-clear').hidden = false;
            refresh(true);
        } else {
            status(res.error || await getString('error_generate', 'local_ailogin'), true);
        }
    } catch (e) {
        status(await getString('error_generate', 'local_ailogin'), true);
    }
    button.disabled = false;
    button.textContent = label;
};

const clear = async() => {
    const question = await getString('clear_confirm', 'local_ailogin');
    const label = await getString('clear_btn', 'local_ailogin');
    if (!(await confirmAction(question, label))) {
        return;
    }
    const res = await post({action: 'clear'});
    status(res.ok ? res.message : res.error, !res.ok);
    if (res.ok) {
        document.getElementById('ailogin-clear').hidden = true;
        refresh(true);
    }
};

/**
 * Starts the page.
 *
 * @param {Object} options previewurl, ajaxurl, sesskey, ownai.
 */
export const init = (options) => {
    config = options;
    if (!form()) {
        return;
    }
    colourPicker();

    form().addEventListener('input', () => later());
    form().addEventListener('change', () => later());

    // File managers change their draft area without changing a field, so watch their file lists.
    const observer = new MutationObserver(() => later(true));
    form().querySelectorAll('.filemanager').forEach((fm) => observer.observe(fm, {childList: true, subtree: true}));

    document.querySelectorAll('.ailogin-devices__btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            device = btn.dataset.device;
            document.querySelectorAll('.ailogin-devices__btn').forEach((b) => {
                b.classList.toggle('is-active', b === btn);
                b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
            });
            fit();
        });
    });

    const iframe = document.getElementById('ailogin-preview');
    iframe.addEventListener('load', () => {
        document.querySelector('.ailogin-frame__viewport').classList.remove('is-loading');
    });

    document.getElementById('ailogin-generate')?.addEventListener('click', generate);
    document.getElementById('ailogin-clear')?.addEventListener('click', clear);

    window.addEventListener('resize', fit);
    fit();
    refresh(true);
};
