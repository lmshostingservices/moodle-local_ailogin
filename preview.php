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
 * AI Login Designer: draws the real login page with unsaved settings, for the designer's live preview.
 *
 * Only site administrators can open it. The form on it does not log anyone in.
 *
 * @package    local_ailogin
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');

use local_ailogin\local\design;

require_login(null, false);
$context = context_system::instance();
require_capability('moodle/site:config', $context);

/**
 * Address of the first file in one of the current user's draft areas, or ''.
 *
 * @param int $itemid Draft item id.
 * @return string
 */
function local_ailogin_preview_draft_url(int $itemid): string {
    global $USER;
    if ($itemid <= 0) {
        return '';
    }
    $usercontext = context_user::instance($USER->id);
    foreach (get_file_storage()->get_area_files($usercontext->id, 'user', 'draft', $itemid, 'id DESC', false) as $file) {
        return moodle_url::make_draftfile_url($itemid, $file->get_filepath(), $file->get_filename())->out(false);
    }
    return '';
}

$saved = design::settings();
$style = optional_param('style', $saved['style'], PARAM_ALPHA);
$logo = optional_param('logo', -1, PARAM_INT);
$icon = optional_param('icon', -1, PARAM_INT);
$preview = [
    'enabled' => true,
    'style' => in_array($style, design::STYLES, true) ? $style : 'elegant',
    'color' => design::clean_color(optional_param('color', $saved['color'], PARAM_TEXT)),
    'slogan' => trim(optional_param('slogan', $saved['slogan'], PARAM_TEXT)),
    'subtext' => trim(optional_param('subtext', $saved['subtext'], PARAM_TEXT)),
    'logourl' => $logo >= 0 ? local_ailogin_preview_draft_url($logo) : $saved['logourl'],
    'iconurl' => $icon >= 0 ? local_ailogin_preview_draft_url($icon) : $saved['iconurl'],
    'logowhite' => (bool) optional_param('white', (int) $saved['logowhite'], PARAM_INT),
    // An AI palette was made for one colour and style; show it only while those are unchanged.
    'generatedcss' => '',
];
if ($preview['color'] === $saved['color'] && $preview['style'] === $saved['style']) {
    $preview['generatedcss'] = $saved['generatedcss'];
}
design::set_preview($preview);

$PAGE->set_context($context);
$PAGE->set_url(new moodle_url('/local/ailogin/preview.php'));
$PAGE->set_pagelayout('login');
$PAGE->set_pagetype('login-index');
$PAGE->set_title(get_string('preview_title', 'local_ailogin'));
$PAGE->add_body_class('ailogin-preview');

$sitename = format_string($SITE->fullname, true, ['context' => $context]);
echo $OUTPUT->header();
echo $OUTPUT->render_from_template('core/loginform', [
    'autofocusform' => false,
    'canloginasguest' => !empty($CFG->guestloginbutton),
    'canloginbyemail' => !empty($CFG->authloginviaemail),
    'cansignup' => !empty($CFG->registerauth),
    'showloginform' => true,
    'error' => '',
    'info' => '',
    'forgotpasswordurl' => '#',
    'hasidentityproviders' => false,
    'identityproviders' => [],
    'instructions' => '',
    'hasinstructions' => false,
    'hasauthinstructions' => false,
    'loginurl' => '#',
    'signupurl' => '#',
    'logourl' => false,
    'sitename' => $sitename,
    'logintoken' => '',
    'maintenance' => '',
    'languagemenu' => '',
    'togglepassword' => true,
    'smallscreensonly' => false,
    'hasoauth2client' => false,
]);
$PAGE->requires->js_amd_inline("document.querySelectorAll('form').forEach(function(f){"
    . "f.addEventListener('submit',function(e){e.preventDefault();});});"
    . "document.querySelectorAll('a[href=\"#\"]').forEach(function(a){"
    . "a.addEventListener('click',function(e){e.preventDefault();});});");
echo $OUTPUT->footer();
