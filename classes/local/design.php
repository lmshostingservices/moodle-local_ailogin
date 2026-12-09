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
 * Builds the branded login page: settings, colour palette, CSS and the brand panel.
 *
 * The login page is styled in two parts. The head of the page gets one style block (palette variables,
 * the layout for the chosen style and any AI palette). The top of the body gets the brand panel, drawn
 * from the local_ailogin/brand template. Nothing is written to core settings and nothing runs on pages
 * other than those using the login layout (login, sign up, forgotten password and similar).
 *
 * @package    local_ailogin
 * @copyright  2026 LMS Labs
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class design {
    /** The five design styles, in the order they are offered. */
    const STYLES = ['elegant', 'bold', 'vibrant', 'warm', 'dark'];

    /** Styles that put the brand in a panel beside the form; the others centre the form on a backdrop. */
    const SPLIT = ['elegant', 'bold', 'vibrant'];

    /** Default main colour. */
    const DEFAULT_COLOR = '#2563EB';

    /** @var array|null Settings used instead of the saved ones while the admin preview is drawn. */
    private static $preview = null;

    /**
     * Use these settings for the rest of this request (admin preview only).
     *
     * @param array $settings Settings as returned by settings(), with any keys changed.
     */
    public static function set_preview(array $settings): void {
        self::$preview = $settings;
    }

    /**
     * Whether this request draws the admin preview.
     *
     * @return bool
     */
    public static function is_preview(): bool {
        return self::$preview !== null;
    }

    /**
     * The saved settings, cleaned.
     *
     * @return array enabled, style, color, slogan, subtext, logourl, iconurl, logowhite, generatedcss.
     */
    public static function settings(): array {
        if (self::$preview !== null) {
            return self::$preview;
        }
        $cfg = (array) get_config('local_ailogin');
        $style = $cfg['design_style'] ?? 'elegant';
        return [
            'enabled' => !empty($cfg['enabled']),
            'style' => in_array($style, self::STYLES, true) ? $style : 'elegant',
            'color' => self::clean_color($cfg['primary_color'] ?? ''),
            'slogan' => trim((string) ($cfg['slogan'] ?? '')),
            'subtext' => trim((string) ($cfg['subtext'] ?? '')),
            'logourl' => (string) ($cfg['logo_url'] ?? ''),
            'iconurl' => (string) ($cfg['favicon_url'] ?? ''),
            'logowhite' => !isset($cfg['logowhite']) || !empty($cfg['logowhite']),
            'generatedcss' => (string) ($cfg['generated_css'] ?? ''),
        ];
    }

    /**
     * Returns a valid six-digit hex colour, or the default.
     *
     * @param string $color Colour typed by the administrator.
     * @return string Colour such as #2563EB.
     */
    public static function clean_color(string $color): string {
        $color = trim($color);
        if (preg_match('/^#([0-9a-fA-F]{3})$/', $color, $m)) {
            $h = $m[1];
            $color = '#' . $h[0] . $h[0] . $h[1] . $h[1] . $h[2] . $h[2];
        }
        return preg_match('/^#[0-9a-fA-F]{6}$/', $color) ? strtoupper($color) : self::DEFAULT_COLOR;
    }

    /**
     * Whether the branded design belongs on the page being drawn.
     *
     * @return bool
     */
    public static function applies(): bool {
        global $PAGE;
        if (during_initial_install() || empty($PAGE) || $PAGE->pagelayout !== 'login') {
            return false;
        }
        return self::is_preview() || !empty(get_config('local_ailogin', 'enabled'));
    }

    /**
     * HTML for the page head: one style block.
     *
     * @return string
     */
    public static function head_html(): string {
        if (!self::applies()) {
            return '';
        }
        $s = self::settings();
        $css = ':root{' . self::palette_css($s['color'], $s['style']) . "}\n" . self::layout_css($s['style']);
        $ai = self::clean_css($s['generatedcss']);
        if ($ai !== '') {
            $css .= "\n/* AI palette */\n" . $ai;
        }
        return '<style id="ailogin-css">' . "\n" . $css . "\n</style>\n";
    }

    /**
     * HTML for the top of the body: the brand panel.
     *
     * @return string
     */
    public static function brand_html(): string {
        global $OUTPUT;
        if (!self::applies()) {
            return '';
        }
        try {
            return $OUTPUT->render_from_template('local_ailogin/brand', self::brand_context());
        } catch (\Throwable $e) {
            debugging('AI Login Designer could not draw the brand panel: ' . $e->getMessage(), DEBUG_DEVELOPER);
            return '';
        }
    }

    /**
     * Data for the local_ailogin/brand template.
     *
     * @return array
     */
    public static function brand_context(): array {
        global $SITE, $OUTPUT;
        $s = self::settings();
        $sitename = format_string($SITE->fullname, true, ['context' => \context_system::instance(), 'escape' => false]);

        $logourl = $s['logourl'];
        if ($logourl === '') {
            try {
                $url = $OUTPUT->get_logo_url(null, 150) ?: $OUTPUT->get_compact_logo_url(null, 150);
                $logourl = $url ? $url->out(false) : '';
            } catch (\Throwable $e) {
                $logourl = '';
            }
        }

        $particles = [];
        if ($s['iconurl'] !== '') {
            $spots = [
                [8, 14, 72, 0.0, 13, 0.20], [72, 8, 104, 2.5, 17, 0.14], [22, 52, 60, 5.0, 15, 0.22],
                [58, 40, 92, 1.2, 19, 0.13], [82, 68, 68, 7.0, 12, 0.18], [36, 78, 84, 3.8, 16, 0.16],
                [48, 22, 52, 9.0, 14, 0.22], [12, 70, 96, 6.2, 18, 0.12],
            ];
            foreach ($spots as [$x, $y, $size, $delay, $dur, $op]) {
                $particles[] = ['style' => "left:{$x}%;top:{$y}%;width:{$size}px;height:{$size}px;--p-op:{$op};"
                    . "--p-dur:{$dur}s;animation-delay:-{$delay}s,-{$delay}s;"];
            }
        }

        $words = preg_split('/\s+/u', trim(preg_replace('/[^\p{L}\p{N}\s]/u', '', $sitename)));
        $initials = '';
        foreach (array_slice(array_filter($words), 0, 2) as $word) {
            $initials .= \core_text::strtoupper(\core_text::substr($word, 0, 1));
        }

        return [
            'style' => $s['style'],
            'sitename' => $sitename,
            'initials' => $initials ?: 'M',
            'logourl' => $logourl,
            'haslogo' => $logourl !== '',
            'logowhite' => $s['logowhite'],
            'headline' => $s['slogan'] !== '' ? $s['slogan'] : $sitename,
            'showname' => $s['slogan'] !== '' && $logourl === '',
            'subtext' => $s['subtext'],
            'iconurl' => $s['iconurl'],
            'particles' => $particles,
            'year' => date('Y'),
        ];
    }

    /**
     * Removes anything from stored AI CSS that could leave the style block.
     *
     * @param string $css CSS from the AI service.
     * @return string
     */
    public static function clean_css(string $css): string {
        $css = preg_replace('/<\s*\/?\s*(?:style|script)\b[^>]*>?/i', '', $css);
        $css = str_replace(['<', '>'], ['', '>'], $css);
        $css = preg_replace('/@import[^;]*;?/i', '', $css);
        $css = preg_replace('/expression\s*\(/i', '', $css);
        return trim($css);
    }

    /**
     * CSS custom properties for the chosen colour and style.
     *
     * @param string $hex Main colour, #RRGGBB.
     * @param string $style Design style.
     * @return string Declarations for :root.
     */
    public static function palette_css(string $hex, string $style): string {
        [$r, $g, $b] = self::rgb($hex);
        [$h, $sat, $l] = self::hsl($r, $g, $b);
        $dark = self::hex_hsl($h, $sat, max(0.12, $l - 0.14));
        $link = self::hex_hsl($h, $sat, min($l, 0.40));
        $accent = self::hex_hsl(fmod($h + 0.11, 1.0), min(1.0, $sat * 1.05), min(0.62, max(0.48, $l)));
        $onprimary = self::luminance($r, $g, $b) > 0.40 ? '#0F172A' : '#FFFFFF';
        $sm = min($sat, 0.45);

        switch ($style) {
            case 'bold':
                $gradient = 'linear-gradient(150deg,' . self::hex_hsl($h, $sat, 0.10) . ' 0%,'
                    . self::hex_hsl($h, $sat, 0.22) . ' 55%,' . self::hex_hsl($h, $sat, 0.34) . ' 100%)';
                $formbg = '#FFFFFF';
                break;
            case 'vibrant':
                $gradient = 'linear-gradient(135deg,' . self::hex_hsl($h, $sat, max(0.30, min(0.42, $l))) . ' 0%,'
                    . self::hex_hsl(fmod($h + 0.06, 1.0), $sat, 0.46) . ' 55%,' . $accent . ' 100%)';
                $formbg = '#F8FAFC';
                break;
            case 'warm':
                $gradient = 'linear-gradient(135deg,#FFF7ED 0%,#FDF2F8 100%)';
                $formbg = '#FBF7F2';
                break;
            case 'dark':
                $gradient = 'radial-gradient(120% 90% at 50% -10%,' . self::hex_hsl($h, $sm, 0.16) . ' 0%,'
                    . self::hex_hsl($h, $sm, 0.06) . ' 55%,#05070C 100%)';
                $formbg = '#05070C';
                break;
            default:
                $gradient = 'linear-gradient(165deg,' . self::hex_hsl($h, $sm, 0.07) . ' 0%,'
                    . self::hex_hsl($h, $sm, 0.12) . ' 60%,' . self::hex_hsl($h, $sm, 0.18) . ' 100%)';
                $formbg = '#FFFFFF';
        }

        return "--ailogin-primary:{$hex};--ailogin-primary-dark:{$dark};--ailogin-link:{$link};"
            . "--ailogin-accent:{$accent};--ailogin-on-primary:{$onprimary};"
            . "--ailogin-primary-alpha:rgba({$r},{$g},{$b},0.16);--ailogin-primary-glow:rgba({$r},{$g},{$b},0.32);"
            . "--ailogin-primary-soft:rgba({$r},{$g},{$b},0.08);"
            . "--ailogin-gradient:{$gradient};--ailogin-form-bg:{$formbg};--ailogin-card-bg:#FFFFFF;";
    }

    /**
     * The layout CSS for a style. Selectors are scoped to the login layout and use !important to win
     * over the theme, because this block is only ever printed on login-layout pages.
     *
     * @param string $style Design style.
     * @return string CSS.
     */
    public static function layout_css(string $style): string {
        $p = 'body.pagelayout-login';
        $css = self::common_css($p);
        $css .= in_array($style, self::SPLIT, true) ? self::split_css($p) : self::centred_css($p);
        $css .= self::style_css($p, $style);
        return $css;
    }

    /**
     * CSS shared by every style: theme clean-up, form controls, buttons and the brand panel parts.
     *
     * @param string $p Page selector.
     * @return string
     */
    private static function common_css(string $p): string {
        return <<<CSS
html:has(body.pagelayout-login),{$p}{background:var(--ailogin-form-bg)!important;color-scheme:light}
{$p}{min-height:100vh;color:#0F172A}
{$p} #page-wrapper{background:transparent!important;min-height:100vh;height:auto!important}
{$p} #page,{$p} #page-content,{$p} #region-main-box,{$p} #region-main,{$p} .login-wrapper,
{$p} .login-layout-right,{$p} .login-layout-right-content{background:transparent!important;
background-image:none!important;box-shadow:none!important;border:0!important}
{$p} .login-layout-left,{$p} #loginlogo,{$p} .login-logo{display:none!important}
{$p} .login-layout-right{flex:0 0 100%!important;max-width:100%!important;width:100%!important;
min-height:0!important;padding:0!important;display:block!important}
{$p} .login-layout-right-content{max-width:none!important;margin:0!important}
{$p} #page-content{margin:0!important;min-height:0!important;height:auto!important;width:100%;flex:0 0 auto!important}
{$p} #region-main-box,{$p} #region-main{padding:0!important;flex:0 0 100%;max-width:100%}
{$p} .login-wrapper{display:block!important;height:auto!important}
{$p} .login-container{width:100%;max-width:420px;margin:0 auto!important;color:#0F172A}
{$p}:not(#page-login-index) .login-container{max-width:720px}
{$p} .login-container h1,{$p} .login-container .h2{font-weight:700!important;letter-spacing:-0.025em;
color:#0F172A!important;font-size:1.75rem!important;line-height:1.2;margin-bottom:0.35rem}
{$p} .login-container h2.login-heading{font-size:1.05rem!important;font-weight:650;color:#0F172A}
{$p} .login-container .text-muted{color:#64748B!important}
{$p} .login-container .form-label,{$p} .login-container label{font-weight:600;color:#334155;font-size:0.875rem}
{$p} .login-container .form-control{min-height:46px;border-radius:10px!important;border:1px solid #DCE1E8!important;
background-color:#FFFFFF!important;color:#0F172A!important;box-shadow:0 1px 2px rgba(15,23,42,0.04)!important;
transition:border-color .15s ease,box-shadow .15s ease}
{$p} .login-container .form-control::placeholder{color:#94A3B8}
{$p} .login-container .form-control:focus{border-color:var(--ailogin-primary)!important;
box-shadow:0 0 0 4px var(--ailogin-primary-alpha)!important;outline:0}
{$p} .login-container .input-group>.form-control:not(:last-child){border-top-right-radius:0!important;
border-bottom-right-radius:0!important}
{$p} .login-container .input-group>.btn:last-child,{$p} .login-container .toggle-sensitive-btn{
border-radius:0 10px 10px 0!important;border:1px solid #DCE1E8!important;border-left:0!important;
background:#FFFFFF!important;color:#64748B!important}
{$p} .login-container a:not(.btn){color:var(--ailogin-link)!important;font-weight:500;text-decoration:none}
{$p} .login-container a:not(.btn):hover{text-decoration:underline}
{$p} #loginbtn{width:100%;min-height:48px;border-radius:10px!important;border:0!important;
background:var(--ailogin-primary)!important;color:var(--ailogin-on-primary)!important;font-weight:600;
letter-spacing:.01em;box-shadow:0 1px 2px rgba(15,23,42,0.10),0 10px 24px -10px var(--ailogin-primary-glow)!important;
transition:transform .15s ease,box-shadow .15s ease,background-color .15s ease}
{$p} #loginbtn:hover{background:var(--ailogin-primary-dark)!important;transform:translateY(-1px)}
{$p} #loginbtn:focus-visible{box-shadow:0 0 0 4px var(--ailogin-primary-alpha)!important}
{$p} #loginguestbtn,{$p} .login-identityprovider-btn{width:100%;min-height:46px;border-radius:10px!important;
background:#FFFFFF!important;border:1px solid #DCE1E8!important;color:#1E293B!important;font-weight:600}
{$p} #loginguestbtn:hover,{$p} .login-identityprovider-btn:hover{border-color:var(--ailogin-primary)!important;
background:var(--ailogin-primary-soft)!important}
{$p} .login-container .login-divider{border-top-color:#E2E8F0}
{$p} .login-container .btn-secondary,{$p} .login-container .login-cookiesnotice .btn{min-height:40px;border-radius:10px!important;
background:#FFFFFF!important;border:1px solid #DCE1E8!important;color:#1E293B!important;font-weight:600;box-shadow:none!important}
{$p} .login-container .login-cookiesnotice .btn,{$p} .login-container .btn-link{min-height:0;border:0!important;
background:transparent!important;color:#64748B!important;font-weight:500}
{$p} .login-container .login-separator{margin:1.5rem 0!important}
{$p} .login-container #guestlogin{margin-bottom:1rem!important}
{$p} .login-container .loginform>:last-child{margin-bottom:0!important}
{$p} :focus-visible{outline:3px solid var(--ailogin-primary);outline-offset:2px}
#ailogin-brand{position:relative;box-sizing:border-box;font-family:inherit;-webkit-font-smoothing:antialiased}
#ailogin-brand *{box-sizing:border-box}
#ailogin-brand .ailogin-brand__decor{position:absolute;inset:0;overflow:hidden;pointer-events:none;z-index:0}
#ailogin-brand .ailogin-brand__inner{position:relative;z-index:1;display:flex;flex-direction:column;height:100%}
#ailogin-brand .ailogin-brand__top{display:flex;align-items:center;gap:.75rem;min-height:44px}
#ailogin-brand .ailogin-logo{display:block;max-height:48px;max-width:220px;width:auto;height:auto;object-fit:contain}
#ailogin-brand.ailogin-brand--white .ailogin-logo{filter:brightness(0) invert(1)}
#ailogin-brand .ailogin-monogram{display:inline-flex;align-items:center;justify-content:center;width:44px;height:44px;
border-radius:12px;font-weight:700;font-size:1rem;letter-spacing:.02em;background:rgba(255,255,255,.12);
border:1px solid rgba(255,255,255,.22);color:#FFFFFF}
#ailogin-brand .ailogin-brand__name{font-weight:650;font-size:1.0625rem;letter-spacing:-.01em}
#ailogin-brand .ailogin-accent-rule{width:48px;height:4px;border-radius:4px;margin-bottom:1.5rem;
background:linear-gradient(90deg,var(--ailogin-primary),var(--ailogin-accent));box-shadow:0 0 22px var(--ailogin-primary-glow)}
#ailogin-brand .ailogin-slogan{margin:0;font-weight:750;line-height:1.06;letter-spacing:-.035em;text-wrap:balance}
#ailogin-brand .ailogin-subtext{margin:1.25rem 0 0;font-size:1.0625rem;line-height:1.6;max-width:40ch;text-wrap:pretty}
#ailogin-brand .ailogin-brand-footer{font-size:.8125rem;letter-spacing:.01em}
#ailogin-brand .ailogin-orb{position:absolute;border-radius:50%;filter:blur(8px)}
#ailogin-brand .ailogin-grid{position:absolute;inset:0}
.ailogin-particle{position:absolute;pointer-events:none;user-select:none;object-fit:contain;will-change:transform,opacity;
opacity:0;animation:ailogin-pfloat var(--p-dur,14s) cubic-bezier(.45,.05,.55,.95) infinite,
ailogin-pfade var(--p-dur,14s) ease-in-out infinite}
@keyframes ailogin-pfloat{0%,100%{transform:translate(0,0) rotate(0)}25%{transform:translate(12px,-22px) rotate(6deg)}
50%{transform:translate(-8px,-12px) rotate(-4deg)}75%{transform:translate(10px,-26px) rotate(5deg)}}
@keyframes ailogin-pfade{0%,100%{opacity:0}20%,70%{opacity:var(--p-op,.15)}45%{opacity:calc(var(--p-op,.15)*.4)}}
@keyframes ailogin-drift{0%{transform:translate(0,0) scale(1)}100%{transform:translate(40px,-30px) scale(1.12)}}
@media (prefers-reduced-motion:reduce){.ailogin-particle,#ailogin-brand .ailogin-orb{animation:none!important}
.ailogin-particle{opacity:var(--p-op,.15)}{$p} #loginbtn{transition:none}}

CSS;
    }

    /**
     * Layout for styles with a brand panel beside the form.
     *
     * @param string $p Page selector.
     * @return string
     */
    private static function split_css(string $p): string {
        return <<<CSS
{$p}{--ailogin-panel-w:44vw}
{$p} #ailogin-brand{position:fixed;top:0;bottom:0;left:0;width:var(--ailogin-panel-w);z-index:2;overflow:hidden;
background:var(--ailogin-gradient);color:#FFFFFF}
{$p} #ailogin-brand .ailogin-brand__inner{padding:clamp(2rem,4vw,3.75rem)}
{$p} #ailogin-brand .ailogin-brand-middle{margin:auto 0;padding:2rem 0}
{$p} #ailogin-brand .ailogin-slogan{color:#FFFFFF;font-size:clamp(2.25rem,3.4vw,3.6rem);max-width:15ch}
{$p} #ailogin-brand .ailogin-subtext{color:rgba(255,255,255,.72)}
{$p} #ailogin-brand .ailogin-brand-footer{color:rgba(255,255,255,.5)}
{$p} #page-wrapper{padding-left:var(--ailogin-panel-w)!important;box-sizing:border-box}
{$p} #page{min-height:100vh;display:flex!important;flex-direction:column;justify-content:center;
padding:3rem clamp(1.5rem,5vw,4rem)!important;margin:0!important;max-width:none!important}
{$p} .login-container{background:transparent!important;box-shadow:none!important;padding:0!important;border:0!important}
@media (max-width:991.98px){
{$p} #ailogin-brand{position:relative;width:auto;top:auto;bottom:auto}
{$p} #ailogin-brand .ailogin-brand__inner{padding:1.75rem 1.5rem 2rem}
{$p} #ailogin-brand .ailogin-brand-middle{padding:1.5rem 0 0;margin:0}
{$p} #ailogin-brand .ailogin-slogan{font-size:clamp(1.6rem,6vw,2.1rem);max-width:none}
{$p} #ailogin-brand .ailogin-subtext{font-size:.9375rem;margin-top:.6rem}
{$p} #ailogin-brand .ailogin-accent-rule{margin-bottom:1rem}
{$p} #ailogin-brand .ailogin-brand-footer{display:none}
{$p} #page-wrapper{padding-left:0!important}
{$p} #page{min-height:0;padding:2rem 1.25rem 3rem!important;justify-content:flex-start}
}

CSS;
    }

    /**
     * Layout for styles that centre the form under the brand on a full-page backdrop.
     *
     * @param string $p Page selector.
     * @return string
     */
    private static function centred_css(string $p): string {
        return <<<CSS
{$p} #page-wrapper{display:flex!important;flex-direction:column;align-items:center;justify-content:center;
padding:clamp(1.5rem,4vh,3rem) 1.25rem!important;box-sizing:border-box}
{$p} #ailogin-brand{width:100%;max-width:560px;margin:0 auto 1.5rem;text-align:center;background:none}
{$p} #ailogin-brand .ailogin-brand__decor{position:fixed}
{$p} #ailogin-brand .ailogin-brand__top{justify-content:center;margin-bottom:1.25rem}
{$p} #ailogin-brand .ailogin-accent-rule{display:none}
{$p} #ailogin-brand .ailogin-slogan{font-size:clamp(1.75rem,3vw,2.35rem)}
{$p} #ailogin-brand .ailogin-subtext{margin:.75rem auto 0;font-size:1rem}
{$p} #ailogin-brand .ailogin-brand-footer{display:none}
{$p} #page{position:relative;z-index:1;width:100%;max-width:460px;min-height:0!important;padding:0!important;
margin:0 auto!important;flex:0 0 auto}
{$p}:not(#page-login-index) #page{max-width:760px}
{$p} .login-container{max-width:none;background:var(--ailogin-card-bg)!important;border-radius:20px!important;
padding:2.25rem 2.25rem 1.75rem!important;border:1px solid rgba(15,23,42,.06)!important;
box-shadow:0 1px 2px rgba(15,23,42,.06),0 24px 56px -16px rgba(15,23,42,.22)!important}
{$p} footer#page-footer{position:relative;z-index:1}
@media (max-width:575.98px){
{$p} .login-container{padding:1.75rem 1.25rem!important;border-radius:16px!important}
{$p} #ailogin-brand{margin-bottom:1.25rem}
{$p} #ailogin-brand .ailogin-brand__top{margin-bottom:1rem}
}

CSS;
    }

    /**
     * The look of each style.
     *
     * @param string $p Page selector.
     * @param string $style Design style.
     * @return string
     */
    private static function style_css(string $p, string $style): string {
        switch ($style) {
            case 'bold':
                return <<<CSS
{$p}{--ailogin-panel-w:52vw}
{$p} #ailogin-brand .ailogin-grid{background-image:linear-gradient(rgba(255,255,255,.05) 1px,transparent 1px),
linear-gradient(90deg,rgba(255,255,255,.05) 1px,transparent 1px);background-size:56px 56px;
mask-image:linear-gradient(180deg,rgba(0,0,0,.9),transparent 85%);
-webkit-mask-image:linear-gradient(180deg,rgba(0,0,0,.9),transparent 85%)}
{$p} #ailogin-brand .ailogin-orb--a{width:620px;height:620px;right:-220px;bottom:-200px;
background:radial-gradient(circle,var(--ailogin-primary-glow) 0%,transparent 65%)}
{$p} #ailogin-brand .ailogin-orb--b{width:380px;height:380px;left:-140px;top:-120px;
background:radial-gradient(circle,rgba(255,255,255,.10) 0%,transparent 65%)}
{$p} #ailogin-brand .ailogin-slogan{font-weight:800;font-size:clamp(2.75rem,4.6vw,4.75rem);letter-spacing:-.045em;max-width:13ch}
{$p} #ailogin-brand .ailogin-accent-rule{width:72px;height:6px}
{$p} #ailogin-brand::after{content:"";position:absolute;top:0;right:0;bottom:0;width:1px;
background:linear-gradient(180deg,transparent,rgba(255,255,255,.25),transparent)}
@media (max-width:991.98px){{$p} #ailogin-brand .ailogin-slogan{font-size:clamp(1.9rem,7vw,2.4rem)}}

CSS;
            case 'vibrant':
                return <<<CSS
{$p}{--ailogin-panel-w:48vw}
{$p} #ailogin-brand .ailogin-orb{filter:blur(48px);opacity:.85;animation:ailogin-drift 18s ease-in-out infinite alternate}
{$p} #ailogin-brand .ailogin-orb--a{width:520px;height:520px;right:-140px;top:-160px;background:var(--ailogin-accent)}
{$p} #ailogin-brand .ailogin-orb--b{width:460px;height:460px;left:-160px;bottom:-140px;
background:var(--ailogin-primary);opacity:.7;animation-duration:24s}
{$p} #ailogin-brand .ailogin-grid{background-image:radial-gradient(rgba(255,255,255,.16) 1px,transparent 1px);
background-size:22px 22px;mask-image:radial-gradient(circle at 30% 60%,#000 0%,transparent 70%);
-webkit-mask-image:radial-gradient(circle at 30% 60%,#000 0%,transparent 70%)}
{$p} #ailogin-brand .ailogin-accent-rule{background:#FFFFFF;box-shadow:0 0 22px rgba(255,255,255,.6)}
{$p} #ailogin-brand .ailogin-subtext{color:rgba(255,255,255,.85)}
{$p} #ailogin-brand .ailogin-monogram{background:rgba(255,255,255,.2)}

CSS;
            case 'warm':
                return <<<CSS
html:has(body.pagelayout-login),{$p}{
background:radial-gradient(1100px 620px at 8% -8%,var(--ailogin-primary-alpha),transparent 60%),
radial-gradient(900px 560px at 105% 108%,rgba(251,146,60,.20),transparent 62%),
radial-gradient(700px 420px at 90% 0%,rgba(244,114,182,.10),transparent 60%),var(--ailogin-form-bg)!important}
{$p} #ailogin-brand{color:#1C1917}
{$p} #ailogin-brand .ailogin-slogan{color:#1C1917;font-weight:700;letter-spacing:-.03em}
{$p} #ailogin-brand .ailogin-subtext{color:#57534E}
{$p} #ailogin-brand .ailogin-monogram{background:var(--ailogin-primary);color:var(--ailogin-on-primary);border:0;
box-shadow:0 8px 20px -8px var(--ailogin-primary-glow)}
{$p} #ailogin-brand.ailogin-brand--white .ailogin-logo{filter:none}
{$p} .login-container{box-shadow:0 1px 2px rgba(120,53,15,.06),0 28px 60px -20px rgba(120,53,15,.25)!important;
border-color:rgba(120,53,15,.08)!important}

CSS;
            case 'dark':
                return <<<CSS
html:has(body.pagelayout-login),{$p}{background:var(--ailogin-gradient),var(--ailogin-form-bg)!important}
{$p} #ailogin-brand{color:#FFFFFF}
{$p} #ailogin-brand .ailogin-grid{background-image:linear-gradient(rgba(255,255,255,.045) 1px,transparent 1px),
linear-gradient(90deg,rgba(255,255,255,.045) 1px,transparent 1px);background-size:64px 64px;
mask-image:radial-gradient(ellipse 70% 60% at 50% 30%,#000 10%,transparent 75%);
-webkit-mask-image:radial-gradient(ellipse 70% 60% at 50% 30%,#000 10%,transparent 75%)}
{$p} #ailogin-brand .ailogin-orb--a{width:900px;height:460px;left:50%;top:-220px;margin-left:-450px;filter:blur(30px);
background:radial-gradient(ellipse,var(--ailogin-primary-glow) 0%,transparent 70%)}
{$p} #ailogin-brand .ailogin-orb--b{display:none}
{$p} #ailogin-brand .ailogin-slogan{color:#FFFFFF}
{$p} #ailogin-brand .ailogin-subtext{color:rgba(255,255,255,.66)}
{$p} .login-container{border:1px solid rgba(255,255,255,.08)!important;
box-shadow:0 0 0 1px rgba(255,255,255,.04),0 0 80px var(--ailogin-primary-alpha),0 40px 80px -20px rgba(0,0,0,.7)!important}
{$p} footer#page-footer,{$p} #page-footer a{color:rgba(255,255,255,.6)}

CSS;
            default:
                return <<<CSS
{$p}{--ailogin-panel-w:42vw}
{$p} #ailogin-brand .ailogin-grid{background-image:radial-gradient(rgba(255,255,255,.07) 1px,transparent 1px);
background-size:28px 28px;mask-image:linear-gradient(180deg,transparent,#000 40%,transparent);
-webkit-mask-image:linear-gradient(180deg,transparent,#000 40%,transparent)}
{$p} #ailogin-brand .ailogin-orb--a{width:640px;height:640px;right:-260px;bottom:-240px;
background:radial-gradient(circle,var(--ailogin-primary-glow) 0%,transparent 66%)}
{$p} #ailogin-brand .ailogin-orb--b{display:none}
{$p} #ailogin-brand .ailogin-slogan{font-weight:650;letter-spacing:-.03em}

CSS;
        }
    }

    /**
     * Splits #RRGGBB into channels.
     *
     * @param string $hex Colour.
     * @return int[] [r, g, b]
     */
    public static function rgb(string $hex): array {
        $hex = ltrim(self::clean_color($hex), '#');
        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    /**
     * RGB to HSL, all in 0..1.
     *
     * @param int $r Red.
     * @param int $g Green.
     * @param int $b Blue.
     * @return float[] [h, s, l]
     */
    public static function hsl(int $r, int $g, int $b): array {
        $r /= 255;
        $g /= 255;
        $b /= 255;
        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $l = ($max + $min) / 2;
        $d = $max - $min;
        if ($d < 0.00001) {
            return [0.0, 0.0, $l];
        }
        $s = $l > 0.5 ? $d / (2 - $max - $min) : $d / ($max + $min);
        if ($max == $r) {
            $h = ($g - $b) / $d + ($g < $b ? 6 : 0);
        } else if ($max == $g) {
            $h = ($b - $r) / $d + 2;
        } else {
            $h = ($r - $g) / $d + 4;
        }
        return [$h / 6, $s, $l];
    }

    /**
     * HSL (0..1) to #RRGGBB.
     *
     * @param float $h Hue.
     * @param float $s Saturation.
     * @param float $l Lightness.
     * @return string
     */
    public static function hex_hsl(float $h, float $s, float $l): string {
        $l = max(0.0, min(1.0, $l));
        $s = max(0.0, min(1.0, $s));
        if ($s < 0.00001) {
            $r = $g = $b = $l;
        } else {
            $q = $l < 0.5 ? $l * (1 + $s) : $l + $s - $l * $s;
            $p = 2 * $l - $q;
            $r = self::hue($p, $q, $h + 1 / 3);
            $g = self::hue($p, $q, $h);
            $b = self::hue($p, $q, $h - 1 / 3);
        }
        return sprintf('#%02X%02X%02X', (int) round($r * 255), (int) round($g * 255), (int) round($b * 255));
    }

    /**
     * One HSL channel.
     *
     * @param float $p Lower value.
     * @param float $q Upper value.
     * @param float $t Hue offset.
     * @return float
     */
    private static function hue(float $p, float $q, float $t): float {
        if ($t < 0) {
            $t += 1;
        }
        if ($t > 1) {
            $t -= 1;
        }
        if ($t < 1 / 6) {
            return $p + ($q - $p) * 6 * $t;
        }
        if ($t < 1 / 2) {
            return $q;
        }
        if ($t < 2 / 3) {
            return $p + ($q - $p) * (2 / 3 - $t) * 6;
        }
        return $p;
    }

    /**
     * Relative luminance (WCAG).
     *
     * @param int $r Red.
     * @param int $g Green.
     * @param int $b Blue.
     * @return float 0..1
     */
    public static function luminance(int $r, int $g, int $b): float {
        $f = function (int $c): float {
            $c /= 255;
            return $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        };
        return 0.2126 * $f($r) + 0.7152 * $f($g) + 0.0722 * $f($b);
    }

    /**
     * Removes the CSS and JS blocks that versions before 1.4.0 wrote into the core Additional HTML settings.
     */
    public static function strip_additional_html(): void {
        $strip = '/\n?<!-- ailogin:begin -->.*?<!-- ailogin:end -->\n?/s';
        foreach (['additionalhtmlhead', 'additionalhtmlfooter'] as $name) {
            $value = (string) get_config(null, $name);
            if (strpos($value, '<!-- ailogin:begin -->') !== false) {
                set_config($name, preg_replace($strip, '', $value));
            }
        }
    }
}
