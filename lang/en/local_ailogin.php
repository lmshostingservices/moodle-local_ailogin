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
 * English strings for local_ailogin.
 *
 * @package    local_ailogin
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['ai_active'] = 'AI palette in use, made {$a}.';
$string['ai_cleared'] = 'AI palette removed. The style\'s own colours are back.';
$string['byok_badge'] = 'Your own AI · no credits';
$string['byok_confirm'] = 'Generate an AI palette for this colour, style and slogan? Your own AI writes it (no LMS Labs credits are used). It replaces the current palette and saves the colour, style and slogan.';
$string['byok_failed'] = 'Your AI provider could not design the login page: {$a}';
$string['byok_notavailable'] = 'Bring your own AI is on, but this site\'s AI is not ready. Check Site administration > Plugins > AI Grader Central Config > Bring your own AI.';
$string['clear_btn'] = 'Remove AI palette';
$string['clear_confirm'] = 'Remove the AI palette and go back to the style\'s own colours?';
$string['credits_badge'] = '{$a} credits';
$string['design_style'] = 'Layout';
$string['device_desktop'] = 'Desktop';
$string['device_mobile'] = 'Mobile';
$string['enabled'] = 'Branded login page';
$string['enabled_help'] = 'When on, the login page (and the other pages that use the login layout, such as sign up and forgotten password) show your brand. When off, Moodle\'s standard login page is shown. Your settings are kept either way.';
$string['enabled_label'] = 'Show the branded login page';
$string['error_badcredentials'] = 'LMS Labs did not accept the Site ID and API key. Check them in AI Grader Central Config.';
$string['error_badresponse'] = 'The LMS Labs AI service sent an answer that could not be read (HTTP {$a}). Please try again.';
$string['error_colour'] = 'Enter a colour as a hex code, for example #2563EB.';
$string['error_generate'] = 'The palette could not be generated. Please try again.';
$string['error_network'] = 'Moodle could not reach the LMS Labs AI service at {$a}. Check that this server can make outgoing web requests (Site administration > Server > HTTP for proxy settings).';
$string['error_noconfig'] = 'To generate AI palettes, enter your LMS Labs Site ID and API key in AI Grader Central Config, or turn on Bring your own AI there.';
$string['error_nocredits'] = 'Not enough LMS Labs credits. Top up at lms-labs.com and try again.';
$string['generate_btn'] = 'Generate AI palette';
$string['generate_confirm'] = 'Generate an AI palette for this colour, style and slogan? This uses 25 LMS Labs credits, replaces the current palette and saves the colour, style and slogan.';
$string['generate_info'] = 'The layouts above already look finished. If you want a bespoke colour treatment, AI can write one for your colour, layout and slogan. You can remove it at any time.';
$string['generate_title'] = 'AI palette';
$string['generating'] = 'Generating…';
$string['heading_brand'] = 'Brand';
$string['heading_generate'] = 'AI palette';
$string['heading_preview'] = 'Live preview';
$string['heading_status'] = 'Status';
$string['heading_style'] = 'Look';
$string['hero_sub'] = 'Pick a layout and colour, add your logo and slogan, and see the real login page update as you go. Nothing changes for users until you save.';
$string['hero_title'] = 'Design your login page';
$string['icon'] = 'Floating icon';
$string['icon_help'] = 'Optional. A small icon (your favicon works well) that floats gently in the background of the brand area. PNG, SVG or WebP with a transparent background looks best.';
$string['leftovers'] = 'An older version of this plugin left styling in Site administration > Appearance > Additional HTML. It is removed when the upgrade to 1.4.0 runs. If you still see this message, run the upgrade from Site administration > Notifications.';
$string['logo'] = 'Logo';
$string['logo_help'] = 'Optional. Shown in the brand area. If you leave it empty, the site logo from Appearance > Logos is used, or your initials if there is none.';
$string['logowhite'] = 'Show the logo in white on dark backgrounds';
$string['open_aiconfig'] = 'Open AI Grader Central Config';
$string['open_login'] = 'Open login page';
$string['pluginname'] = 'AI Login Designer';
$string['preview_device'] = 'Preview size';
$string['preview_hint'] = 'This is your real login page with the settings in the form, before saving. Logging in is switched off here.';
$string['preview_title'] = 'Login page preview';
$string['primary_color'] = 'Brand colour';
$string['primary_color_help'] = 'Your main brand colour as a hex code, for example #2563EB. It colours the login button, links, focus rings and the brand area. Light colours get dark button text automatically.';
$string['privacy:metadata:lmslabs'] = 'When an administrator presses Generate AI palette, the plugin sends the site name, slogan, brand colour and chosen layout to the LMS Labs AI service. With a Bring your own AI licence the same details go to the site\'s own AI instead. No information about users is sent, and the plugin stores no personal data.';
$string['privacy:metadata:lmslabs:primarycolor'] = 'The brand colour chosen for the login page.';
$string['privacy:metadata:lmslabs:sitename'] = 'The full name of the site.';
$string['privacy:metadata:lmslabs:slogan'] = 'The slogan entered for the login page.';
$string['privacy:metadata:lmslabs:style'] = 'The layout chosen.';
$string['settings_saved'] = 'Login page saved.';
$string['slogan'] = 'Headline';
$string['slogan_help'] = 'The large line in the brand area, for example "Learn without limits." Keep it short. If you leave it empty, the site name is shown.';
$string['slogan_placeholder'] = 'Learn without limits.';
$string['status_off'] = 'Off: users see the standard login';
$string['status_on'] = 'Live on your login page';
$string['style_bold'] = 'Bold';
$string['style_bold_desc'] = 'Large deep-colour panel with a big headline.';
$string['style_dark'] = 'Midnight';
$string['style_dark_desc'] = 'Dark backdrop with a soft glow and a white card.';
$string['style_elegant'] = 'Elegant';
$string['style_elegant_desc'] = 'Calm dark side panel and a clean white form.';
$string['style_vibrant'] = 'Vibrant';
$string['style_vibrant_desc'] = 'Bright colour panel with moving light.';
$string['style_warm'] = 'Warm';
$string['style_warm_desc'] = 'Soft warm backdrop with a centred card.';
$string['subtext'] = 'Supporting text';
$string['subtext_placeholder'] = 'Sign in to reach your courses and certificates.';
$string['success_generate'] = 'AI palette applied.';
