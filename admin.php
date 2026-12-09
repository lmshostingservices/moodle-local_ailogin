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
 * AI Login Designer: the designer page (settings form, live preview and AI palette).
 *
 * @package    local_ailogin
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../config.php');
require_once($CFG->libdir . '/adminlib.php');

use local_ailogin\form\settings_form;
use local_ailogin\local\design;
use local_ailogin\local\platform;

require_login();
admin_externalpage_setup('local_ailogin_admin');
$context = context_system::instance();
require_capability('moodle/site:config', $context);

$pageurl = new moodle_url('/local/ailogin/admin.php');
$settings = design::settings();
$options = settings_form::file_options();

$form = new settings_form($pageurl);

if ($data = $form->get_data()) {
    set_config('enabled', empty($data->enabled) ? 0 : 1, 'local_ailogin');
    set_config('design_style', $data->design_style, 'local_ailogin');
    set_config('primary_color', design::clean_color($data->primary_color), 'local_ailogin');
    set_config('slogan', trim($data->slogan), 'local_ailogin');
    set_config('subtext', trim($data->subtext), 'local_ailogin');
    set_config('logowhite', empty($data->logowhite) ? 0 : 1, 'local_ailogin');

    foreach (['logo' => 'logo_url', 'favicon' => 'favicon_url'] as $area => $key) {
        file_save_draft_area_files($data->$area, $context->id, 'local_ailogin', $area, 0, $options);
        $url = '';
        foreach (get_file_storage()->get_area_files($context->id, 'local_ailogin', $area, 0, 'id DESC', false) as $file) {
            $url = moodle_url::make_pluginfile_url(
                $context->id,
                'local_ailogin',
                $area,
                0,
                $file->get_filepath(),
                $file->get_filename()
            )->out(false);
            break;
        }
        set_config($key, $url, 'local_ailogin');
    }
    redirect($pageurl, get_string('settings_saved', 'local_ailogin'), null, \core\output\notification::NOTIFY_SUCCESS);
}

$formdata = [
    'enabled' => (int) $settings['enabled'],
    'design_style' => $settings['style'],
    'primary_color' => $settings['color'],
    'slogan' => $settings['slogan'],
    'subtext' => $settings['subtext'],
    'logowhite' => (int) $settings['logowhite'],
];
foreach (['logo', 'favicon'] as $area) {
    $draft = file_get_submitted_draft_itemid($area);
    file_prepare_draft_area($draft, $context->id, 'local_ailogin', $area, 0, $options);
    $formdata[$area] = $draft;
}
$form->set_data($formdata);

$ownai = \local_ailogin\local\byok::enabled();
$lastgen = (int) get_config('local_ailogin', 'last_generated');
$hasai = trim($settings['generatedcss']) !== '';
$leftovers = strpos((string) get_config(null, 'additionalhtmlhead'), '<!-- ailogin:begin -->') !== false;

$PAGE->requires->js_call_amd('local_ailogin/admin', 'init', [[
    'previewurl' => (new moodle_url('/local/ailogin/preview.php'))->out(false),
    'ajaxurl' => (new moodle_url('/local/ailogin/ajax.php'))->out(false),
    'sesskey' => sesskey(),
    'ownai' => $ownai,
]]);
$PAGE->requires->strings_for_js(['generate_confirm', 'byok_confirm', 'generate_title', 'generate_btn', 'generating',
    'clear_confirm', 'clear_btn', 'error_generate'], 'local_ailogin');

echo $OUTPUT->header();
echo $OUTPUT->render_from_template('local_ailogin/admin', [
    'enabled' => $settings['enabled'],
    'loginurl' => (new moodle_url('/login/index.php'))->out(false),
    'form' => $form->render(),
    'ownai' => $ownai,
    'ready' => platform::ready(),
    'credits' => platform::CREDITS,
    'hasai' => $hasai,
    'lastgenerated' => $lastgen ? userdate($lastgen, get_string('strftimedatetimeshort', 'langconfig')) : '',
    'leftovers' => $leftovers,
    'aiconfigurl' => (new moodle_url('/admin/settings.php', ['section' => 'local_aiconfig']))->out(false),
]);
echo $OUTPUT->footer();
