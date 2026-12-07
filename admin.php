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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * AI Login Designer — admin settings page.
 *
 * Lets administrators:
 *  1. Enable / disable the custom login page.
 *  2. Set brand colour, slogan, subtext, logo URL, and style preference.
 *  3. Generate a bespoke AI design (costs 25 credits via platform API).
 *  4. Preview the login page in a new tab.
 *
 * @package   local_ailogin
 * @copyright 2026 AI Grader
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_login();
require_once($CFG->libdir . '/adminlib.php');

admin_externalpage_setup('local_ailogin_admin');

$context = context_system::instance();
require_capability('moodle/site:config', $context);

$PAGE->requires->css('/local/ailogin/styles.css');

// Current settings.
$enabled      = (bool)get_config('local_ailogin', 'enabled');
$primarycolor = get_config('local_ailogin', 'primary_color') ?: '#2563EB';
$slogan       = get_config('local_ailogin', 'slogan') ?: '';
$subtext      = get_config('local_ailogin', 'subtext') ?: '';
$logourl      = get_config('local_ailogin', 'logo_url') ?: '';
$faviconurl   = get_config('local_ailogin', 'favicon_url') ?: '';
$style        = get_config('local_ailogin', 'design_style') ?: 'elegant';
$lastgen      = get_config('local_ailogin', 'last_generated');
$hascss       = !empty(get_config('local_ailogin', 'generated_css'));
$ownai        = \local_ailogin\local\byok::enabled();

$lastgentext  = $lastgen ? userdate((int)$lastgen, get_string('strftimedatetimeshort', 'langconfig')) : '';

$sesskey = sesskey();
$ajaxurl = new moodle_url('/local/ailogin/ajax.php');
$loginurl = new moodle_url('/login/index.php');

// Self-diagnostics (no SSH needed).
$diagcodeversion   = 2026071000014;
$diagdbversion     = (int)get_config('local_ailogin', 'version');
$diagupgraderan    = ($diagdbversion >= $diagcodeversion);
$diagmoodlever     = (int)$CFG->version;
$diaghookssupport  = ($diagmoodlever >= 2024042200); // 4.4.0+
$diagcorrectpath   = is_dir($CFG->dirroot . '/local/ailogin')
                       && !is_dir($CFG->dirroot . '/local/local_ailogin');
$diagwrongpath     = is_dir($CFG->dirroot . '/local/local_ailogin');

// Hook registration is guaranteed when: (a) upgrade ran AND (b) Moodle >= 4.4.
// On 4.3 and below, legacy callbacks are used instead — hooks don't exist.
$diaghooksok       = $diagupgraderan && $diaghookssupport;

// Check 5: Is our sentinel actually present in core additionalhtmlhead?
// This is the definitive "is injection working" test — no SSH, no page dump needed.
$diagheadconfig   = (string)get_config(null, 'additionalhtmlhead');
$diagsentinelok   = (strpos($diagheadconfig, '<!-- ailogin:begin -->') !== false);

// Count problems so we can collapse the panel if everything is green.
$diagproblems = (!$diagupgraderan ? 1 : 0)
               + (!$diagcorrectpath ? 1 : 0)
               + ($diagwrongpath ? 1 : 0)
               + (!$enabled ? 1 : 0)
               + ($enabled && $diagupgraderan && !$diagsentinelok ? 1 : 0);

$upgradeurl = new moodle_url('/admin/index.php');

$styles = [
    'elegant'  => 'Obsidian Minimal (Linear / Notion style)',
    'bold'     => 'Corporate Dark (Stripe / Atlassian style)',
    'warm'     => 'Executive Warm (Webflow / Framer style)',
    'dark'     => 'Silicon Valley Dark (Vercel / Figma style)',
    'vibrant'  => 'Modern Professional (Loom / HubSpot style)',
];
$styleoptions = [];
foreach ($styles as $val => $label) {
    $styleoptions[] = ['value' => $val, 'label' => $label, 'selected' => ($style === $val)];
}

$confirmtext = $ownai ? get_string('byok_confirm', 'local_ailogin')
    : 'Generate a new AI design? This will cost 25 AI credits and replace the current design.';

$templatecontext = [
    'enabled' => $enabled,
    'hasproblems' => $diagproblems > 0,
    'problems' => $diagproblems,
    'pluralproblems' => $diagproblems > 1,
    'wrongpath' => $diagwrongpath,
    'correctpath' => $diagcorrectpath,
    'dirroot' => $CFG->dirroot,
    'upgraderan' => $diagupgraderan,
    'dbversion' => $diagdbversion,
    'dbversionlabel' => $diagdbversion ?: '(none)',
    'codeversion' => $diagcodeversion,
    'upgradeurl' => $upgradeurl->out(false),
    'hookssupport' => $diaghookssupport,
    'hooksok' => $diaghooksok,
    'moodlever' => $diagmoodlever,
    'moodleverlegacy' => sprintf('%.1f', $diagmoodlever / 100),
    'moodlevershort' => round($diagmoodlever / 10000000, 1),
    'checksentinel' => $enabled && $diagupgraderan,
    'sentinelok' => $diagsentinelok,
    'lastgentext' => $lastgentext,
    'hascss' => $hascss,
    'ownai' => $ownai,
    'sesskey' => $sesskey,
    'primarycolor' => $primarycolor,
    'slogan' => $slogan,
    'subtext' => $subtext,
    'logourl' => $logourl,
    'faviconurl' => $faviconurl,
    'styles' => $styleoptions,
    'loginurl' => $loginurl->out(false),
    'ajaxurljson' => json_encode($ajaxurl->out(false)),
    'sesskeyjson' => json_encode($sesskey),
    'confirmjson' => json_encode($confirmtext),
];

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_ailogin/admin', $templatecontext);
echo $OUTPUT->footer();
