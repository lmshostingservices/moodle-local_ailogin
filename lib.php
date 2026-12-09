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
 * Library functions for local_ailogin.
 *
 * Moodle 4.4 and later style the login page through the hooks in db/hooks.php. The two legacy
 * callbacks below do the same job on Moodle 4.0 to 4.3 and return nothing on later versions.
 *
 * @package    local_ailogin
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Serves the uploaded logo and floating icon.
 *
 * The files are shown on the login page, before anyone has logged in, so no login is required. Only the
 * two public image areas in the system context are served.
 *
 * @param stdClass $course Not used.
 * @param stdClass $cm Not used.
 * @param context $context The context of the file.
 * @param string $filearea logo or favicon.
 * @param array $args Item id, path and file name.
 * @param bool $forcedownload Whether to force a download.
 * @param array $options Extra options.
 * @return bool False when the file is not found; otherwise the file is sent.
 */
function local_ailogin_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    if ($context->contextlevel != CONTEXT_SYSTEM || !in_array($filearea, ['logo', 'favicon'], true)) {
        return false;
    }
    $itemid = (int) array_shift($args);
    $filename = array_pop($args);
    $filepath = $args ? '/' . implode('/', $args) . '/' : '/';
    $file = get_file_storage()->get_file($context->id, 'local_ailogin', $filearea, $itemid, $filepath, $filename);
    if (!$file || $file->is_directory()) {
        return false;
    }
    send_stored_file($file, DAYSECS, 0, $forcedownload, $options);
}

/**
 * Moodle 4.0 to 4.3: adds the login page style block to the head.
 *
 * @return string HTML.
 */
function local_ailogin_before_standard_html_head(): string {
    global $CFG;
    if ($CFG->version >= 2024042200) {
        return '';
    }
    return \local_ailogin\local\design::head_html();
}

/**
 * Moodle 4.0 to 4.3: adds the brand panel to the top of the body.
 *
 * @return string HTML.
 */
function local_ailogin_before_standard_top_of_body_html(): string {
    global $CFG;
    if ($CFG->version >= 2024042200) {
        return '';
    }
    return \local_ailogin\local\design::brand_html();
}
