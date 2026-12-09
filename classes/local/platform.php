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

namespace local_ailogin\local;

/**
 * Talks to the LMS Labs AI service that writes login page palettes.
 *
 * @package    local_ailogin
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class platform {
    /** LMS Labs service address, used unless AI Grader Central Config names another. */
    const DEFAULT_URL = 'https://lms-labs.com';

    /** Credits one design costs. */
    const CREDITS = 25;

    /**
     * The Site ID and API key from AI Grader Central Config, or this plugin's own settings.
     *
     * @return string[] [siteid, apikey]
     */
    public static function credentials(): array {
        $siteid = (string) get_config('local_aiconfig', 'siteid');
        $apikey = (string) get_config('local_aiconfig', 'apikey');
        if ($siteid === '' || $apikey === '') {
            $siteid = (string) get_config('local_ailogin', 'siteid');
            $apikey = (string) get_config('local_ailogin', 'apikey');
        }
        return [trim($siteid), trim($apikey)];
    }

    /**
     * Whether a design can be generated: credentials are set or the site uses its own AI.
     *
     * @return bool
     */
    public static function ready(): bool {
        [$siteid, $apikey] = self::credentials();
        return byok::enabled() || ($siteid !== '' && $apikey !== '');
    }

    /**
     * The service address without a trailing slash.
     *
     * @return string
     */
    public static function url(): string {
        $url = trim((string) get_config('local_aiconfig', 'platform_url'));
        // Versions before 1.4.0 pointed at aigrader.com.au, which no longer answers.
        if ($url === '' || stripos($url, 'aigrader.com.au') !== false) {
            $url = self::DEFAULT_URL;
        }
        return rtrim($url, '/');
    }

    /**
     * Asks for a palette for the given brand.
     *
     * @param string $color Main colour.
     * @param string $style Design style.
     * @param string $slogan Slogan.
     * @param string $sitename Site name.
     * @return array ['ok' => bool, 'css' => string, 'error' => string, 'creditsRemaining' => ?int]
     */
    public static function design(string $color, string $style, string $slogan, string $sitename): array {
        global $CFG;
        [$siteid, $apikey] = self::credentials();
        $request = [
            'siteId' => $siteid,
            'apiKey' => $apikey,
            'primaryColor' => $color,
            'style' => $style,
            'slogan' => \core_text::substr($slogan, 0, 150),
            'siteName' => \core_text::substr($sitename, 0, 100),
        ];
        if (byok::enabled()) {
            return byok::design($request);
        }
        if ($siteid === '' || $apikey === '') {
            return ['ok' => false, 'error' => get_string('error_noconfig', 'local_ailogin')];
        }

        require_once($CFG->libdir . '/filelib.php');
        $json = json_encode($request);
        $curl = new \curl();
        $curl->setHeader(['Content-Type: application/json', 'Accept: application/json']);
        $raw = $curl->post(self::url() . '/api/ai/login-design', $json, ['CURLOPT_TIMEOUT' => 90]);
        $info = $curl->get_info();
        $code = (int) ($info['http_code'] ?? 0);
        if ($curl->get_errno() || $code === 0) {
            return ['ok' => false, 'error' => get_string('error_network', 'local_ailogin', self::url())];
        }
        $data = json_decode((string) $raw, true);
        if (!is_array($data)) {
            return ['ok' => false, 'error' => get_string('error_badresponse', 'local_ailogin', $code)];
        }
        if (($data['error'] ?? '') === 'INSUFFICIENT_CREDITS') {
            $data['error'] = get_string('error_nocredits', 'local_ailogin');
        } else if ($code === 401) {
            $data['error'] = get_string('error_badcredentials', 'local_ailogin');
        }
        return $data;
    }
}
