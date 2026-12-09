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

namespace local_ailogin;

use local_ailogin\local\design;

/**
 * Tests for the login page design builder.
 *
 * @package    local_ailogin
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \local_ailogin\local\design
 */
#[\PHPUnit\Framework\Attributes\CoversClass(design::class)]
final class design_test extends \advanced_testcase {
    /**
     * Colours are cleaned to six-digit hex.
     */
    public function test_clean_color(): void {
        $this->assertSame('#AABBCC', design::clean_color('#abc'));
        $this->assertSame('#0F766E', design::clean_color(' #0f766e '));
        $this->assertSame(design::DEFAULT_COLOR, design::clean_color('red'));
        $this->assertSame(design::DEFAULT_COLOR, design::clean_color('#12345'));
    }

    /**
     * Stored AI CSS cannot close the style block or pull in other files.
     */
    public function test_clean_css(): void {
        $css = design::clean_css(':root{--a:1}</style><script>alert(1)</script>@import url(x.css);');
        $this->assertStringNotContainsString('</style', $css);
        $this->assertStringNotContainsString('<script', $css);
        $this->assertStringNotContainsString('@import', $css);
        $this->assertStringContainsString(':root{--a:1}', $css);
    }

    /**
     * Every style gets the palette variables, and light colours get dark button text.
     */
    public function test_palette(): void {
        foreach (design::STYLES as $style) {
            $vars = design::palette_css('#2563EB', $style);
            foreach (['--ailogin-primary:', '--ailogin-gradient:', '--ailogin-form-bg:', '--ailogin-on-primary:#FFFFFF'] as $v) {
                $this->assertStringContainsString($v, $vars, $style);
            }
            $this->assertNotSame('', design::layout_css($style));
        }
        $this->assertStringContainsString('--ailogin-on-primary:#0F172A', design::palette_css('#FDE047', 'elegant'));
    }

    /**
     * Nothing is added outside the login layout or while the design is off.
     */
    public function test_applies_only_on_login_layout(): void {
        global $PAGE;
        $this->resetAfterTest();
        set_config('enabled', 1, 'local_ailogin');
        $PAGE->set_pagelayout('standard');
        $this->assertSame('', design::head_html());

        $PAGE = new \moodle_page();
        $PAGE->set_pagelayout('login');
        $this->assertStringContainsString('id="ailogin-css"', design::head_html());

        set_config('enabled', 0, 'local_ailogin');
        $this->assertSame('', design::head_html());
    }

    /**
     * The brand panel shows the slogan, and the site name when there is none.
     */
    public function test_brand_context(): void {
        $this->resetAfterTest();
        set_config('slogan', 'Learn <b>more</b>', 'local_ailogin');
        $ctx = design::brand_context();
        $this->assertSame('Learn <b>more</b>', $ctx['headline']);
        set_config('slogan', '', 'local_ailogin');
        $ctx = design::brand_context();
        $this->assertNotSame('', $ctx['headline']);
        $this->assertFalse($ctx['showname']);
    }

    /**
     * Blocks left in Additional HTML by older versions are removed and other HTML is kept.
     */
    public function test_strip_additional_html(): void {
        $this->resetAfterTest();
        set_config('additionalhtmlhead', "<meta name=\"x\">\n<!-- ailogin:begin -->\n<style></style>\n<!-- ailogin:end -->\n");
        design::strip_additional_html();
        $this->assertSame('<meta name="x">', trim(get_config(null, 'additionalhtmlhead')));
    }
}
