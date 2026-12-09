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
 * Upgrade steps for local_ailogin.
 *
 * @package    local_ailogin
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Runs the upgrade steps for local_ailogin.
 *
 * @param int $oldversion The version being upgraded from.
 * @return bool Always true.
 */
function xmldb_local_ailogin_upgrade($oldversion) {
    if ($oldversion < 2026071000) {
        upgrade_plugin_savepoint(true, 2026071000, 'local', 'ailogin');
    }

    if ($oldversion < 2026120901) {
        // 1.4.0 styles the login page through hooks only. Remove the copies older versions wrote into the
        // core Additional HTML settings, which were printed on every page of the site.
        \local_ailogin\local\design::strip_additional_html();
        unset_config('css_version', 'local_ailogin');
        upgrade_plugin_savepoint(true, 2026120901, 'local', 'ailogin');
    }

    return true;
}
