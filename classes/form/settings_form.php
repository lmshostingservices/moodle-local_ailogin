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

namespace local_ailogin\form;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/formslib.php');

use local_ailogin\local\design;

/**
 * The AI Login Designer settings form.
 *
 * @package    local_ailogin
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class settings_form extends \moodleform {
    /**
     * Options for the logo and icon file managers.
     *
     * @return array
     */
    public static function file_options(): array {
        return [
            'subdirs' => 0,
            'maxfiles' => 1,
            'maxbytes' => 2 * 1024 * 1024,
            'accepted_types' => ['.png', '.jpg', '.svg', '.webp'],
        ];
    }

    /**
     * Builds the form.
     */
    protected function definition() {
        global $OUTPUT;
        $mform = $this->_form;
        $mform->updateAttributes(['id' => 'ailogin-form']);

        $mform->addElement('header', 'h_status', get_string('heading_status', 'local_ailogin'));
        $mform->setExpanded('h_status');
        $mform->addElement(
            'advcheckbox',
            'enabled',
            get_string('enabled', 'local_ailogin'),
            get_string('enabled_label', 'local_ailogin')
        );
        $mform->addHelpButton('enabled', 'enabled', 'local_ailogin');

        $mform->addElement('header', 'h_style', get_string('heading_style', 'local_ailogin'));
        $mform->setExpanded('h_style');
        $cards = [];
        foreach (design::STYLES as $style) {
            $label = $OUTPUT->render_from_template('local_ailogin/style_card', [
                'style' => $style,
                'name' => get_string('style_' . $style, 'local_ailogin'),
                'desc' => get_string('style_' . $style . '_desc', 'local_ailogin'),
                'split' => in_array($style, design::SPLIT, true),
            ]);
            $cards[] = $mform->createElement(
                'radio',
                'design_style',
                '',
                $label,
                $style,
                ['class' => 'ailogin-stylecard__opt']
            );
        }
        $mform->addGroup(
            $cards,
            'stylegroup',
            get_string('design_style', 'local_ailogin'),
            '',
            false,
            ['class' => 'ailogin-stylecards']
        );
        $mform->setDefault('design_style', 'elegant');

        $mform->addElement(
            'text',
            'primary_color',
            get_string('primary_color', 'local_ailogin'),
            ['maxlength' => 7, 'size' => 9, 'class' => 'ailogin-colour', 'placeholder' => design::DEFAULT_COLOR]
        );
        $mform->setType('primary_color', PARAM_TEXT);
        $mform->addHelpButton('primary_color', 'primary_color', 'local_ailogin');

        $mform->addElement('header', 'h_brand', get_string('heading_brand', 'local_ailogin'));
        $mform->setExpanded('h_brand');
        $mform->addElement(
            'text',
            'slogan',
            get_string('slogan', 'local_ailogin'),
            ['maxlength' => 120, 'size' => 50, 'placeholder' => get_string('slogan_placeholder', 'local_ailogin')]
        );
        $mform->setType('slogan', PARAM_TEXT);
        $mform->addHelpButton('slogan', 'slogan', 'local_ailogin');

        $mform->addElement(
            'text',
            'subtext',
            get_string('subtext', 'local_ailogin'),
            ['maxlength' => 200, 'size' => 50, 'placeholder' => get_string('subtext_placeholder', 'local_ailogin')]
        );
        $mform->setType('subtext', PARAM_TEXT);

        $mform->addElement('filemanager', 'logo', get_string('logo', 'local_ailogin'), null, self::file_options());
        $mform->addHelpButton('logo', 'logo', 'local_ailogin');
        $mform->addElement('advcheckbox', 'logowhite', '', get_string('logowhite', 'local_ailogin'));
        $mform->setDefault('logowhite', 1);

        $mform->addElement('filemanager', 'favicon', get_string('icon', 'local_ailogin'), null, self::file_options());
        $mform->addHelpButton('favicon', 'icon', 'local_ailogin');

        $this->add_action_buttons(false, get_string('savechanges'));
    }

    /**
     * Checks the colour.
     *
     * @param array $data Submitted data.
     * @param array $files Submitted files.
     * @return array Errors.
     */
    public function validation($data, $files) {
        $errors = parent::validation($data, $files);
        if (!preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', trim($data['primary_color'] ?? ''))) {
            $errors['primary_color'] = get_string('error_colour', 'local_ailogin');
        }
        if (!in_array($data['design_style'] ?? '', design::STYLES, true)) {
            $errors['stylegroup'] = get_string('required');
        }
        return $errors;
    }
}
