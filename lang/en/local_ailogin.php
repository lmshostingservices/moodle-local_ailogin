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
 * local_ailogin file.
 *
 * @package    local_ailogin
 * @copyright  2026 LMS-Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['ailogin_settings']     = 'AI Login Designer Settings';
$string['byok_badge'] = 'Your own AI · no credits';
$string['byok_confirm'] = 'Generate a new AI design? It will be written by your own AI (no LMS Labs credits are used) and replace the current design.';
$string['byok_failed'] = 'Your AI provider could not design the login page: {$a}';
$string['byok_notavailable'] = 'Bring your own AI is on, but this site\'s AI is not ready. Check Site administration > Plugins > AI Grader Central Config > Bring your own AI.';
$string['design_style']         = 'Design Style';
$string['design_style_desc']    = 'The AI will tailor the colour palette and decorative elements to match this style.';
$string['enabled']              = 'Enable AI Login';
$string['enabled_desc']         = 'When enabled, replaces the standard Moodle login page with a world-class branded layout.';
$string['error_generate']       = 'Generation failed. Please try again.';
$string['error_noconfig']       = 'LMS Labs credentials are not configured. Install AI Grader Central Config and enter your LMS Labs Site ID and API key there.';
$string['error_nocredits']      = 'Insufficient AI credits. Please top up your balance.';
$string['generate_btn']         = 'Generate with AI (25 credits)';
$string['generate_info']        = 'AI will analyse your colour and style preference then generate a bespoke design. This costs 25 AI credits.';
$string['generating']           = 'Generating…';
$string['heading_design']       = 'Design Settings';
$string['heading_generate']     = 'Generate with AI';
$string['heading_preview']      = 'Preview';
$string['heading_status']       = 'Status';
$string['last_generated']       = 'Last generated:';
$string['logo_url']             = 'Logo URL Override';
$string['logo_url_desc']        = 'Leave blank to use the Moodle site logo automatically. Enter a full URL to override.';
$string['manage']               = 'Manage AI Login';
$string['never_generated']      = 'Not yet generated — default colours are active.';
$string['plugindesc']            = 'Transform your Moodle login page into a world-class branded experience using AI.';
$string['pluginname']            = 'AI Login Designer';
$string['preview_btn']          = 'Preview Login Page';
$string['primary_color']        = 'Primary Colour';
$string['primary_color_desc']   = 'The main brand colour used for the left panel and button. Enter a hex code (e.g. #2563EB).';
$string['privacy:metadata:lmslabs'] = 'When an administrator presses Generate Design, the plugin sends the site name, slogan, main colour and chosen style to the LMS Labs AI service to write the login page design. With a Bring your own AI licence the same details go to the site\'s own AI instead. No information about users is sent, and the plugin stores no personal data.';
$string['privacy:metadata:lmslabs:primarycolor'] = 'The main colour chosen for the login page.';
$string['privacy:metadata:lmslabs:sitename'] = 'The full name of the site.';
$string['privacy:metadata:lmslabs:slogan'] = 'The slogan entered for the login page.';
$string['privacy:metadata:lmslabs:style'] = 'The design style chosen.';
$string['save_settings']        = 'Save Settings';
$string['settings_saved']       = 'Settings saved.';
$string['slogan']               = 'Brand Slogan';
$string['slogan_desc']          = 'The headline text shown on the left brand panel (e.g. "More teaching, less writing.").';
$string['style_bold']           = 'Bold & Modern';
$string['style_dark']           = 'Dark & Professional';
$string['style_elegant']        = 'Elegant & Minimal';
$string['style_vibrant']        = 'Vibrant & Energetic';
$string['style_warm']           = 'Warm & Friendly';
$string['subtext']              = 'Supporting Text';
$string['subtext_desc']         = 'Optional smaller text below the slogan.';
$string['success_generate']     = 'New design generated and applied!';
