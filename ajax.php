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
 * AI Login Designer: generate or remove the AI palette (called from the admin page).
 *
 * @package    local_ailogin
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

define('AJAX_SCRIPT', true);

require_once(__DIR__ . '/../../config.php');

use local_ailogin\local\design;
use local_ailogin\local\platform;

require_login(null, false);
require_sesskey();
require_capability('moodle/site:config', context_system::instance());

$action = required_param('action', PARAM_ALPHA);
\core\session\manager::write_close();

$result = ['ok' => false, 'error' => ''];
switch ($action) {
    case 'generate':
        $color = design::clean_color(required_param('color', PARAM_TEXT));
        $style = required_param('style', PARAM_ALPHA);
        $style = in_array($style, design::STYLES, true) ? $style : 'elegant';
        $slogan = trim(optional_param('slogan', '', PARAM_TEXT));
        $sitename = format_string($SITE->fullname, true, ['context' => context_system::instance(), 'escape' => false]);

        $answer = platform::design($color, $style, $slogan, $sitename);
        $css = design::clean_css((string) ($answer['css'] ?? ''));
        if (!empty($answer['ok']) && $css !== '') {
            // The palette is made for this colour, style and slogan, so keep them with it.
            set_config('primary_color', $color, 'local_ailogin');
            set_config('design_style', $style, 'local_ailogin');
            set_config('slogan', $slogan, 'local_ailogin');
            set_config('generated_css', $css, 'local_ailogin');
            set_config('last_generated', time(), 'local_ailogin');
            $result = [
                'ok' => true,
                'message' => get_string('success_generate', 'local_ailogin'),
                'credits' => isset($answer['creditsRemaining']) ? (int) $answer['creditsRemaining'] : null,
                'generated' => userdate(time(), get_string('strftimedatetimeshort', 'langconfig')),
            ];
        } else {
            $result['error'] = (string) ($answer['error'] ?? get_string('error_generate', 'local_ailogin'));
        }
        break;

    case 'clear':
        unset_config('generated_css', 'local_ailogin');
        unset_config('last_generated', 'local_ailogin');
        $result = ['ok' => true, 'message' => get_string('ai_cleared', 'local_ailogin')];
        break;

    default:
        $result['error'] = 'Unknown action.';
}

echo json_encode($result);
