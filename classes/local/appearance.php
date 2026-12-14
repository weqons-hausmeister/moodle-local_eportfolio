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

namespace local_eportfolio\local;

/**
 * Appearance settings of the ePortfolio plugins: configurable colours as CSS custom properties.
 *
 * The colours are only used as fills, dots and subtle backgrounds, never as text colour on the page. On filled
 * areas the text colour is chosen automatically (black or white, whichever has the higher contrast), so every
 * colour an admin can pick keeps a contrast of at least 4.5:1 (WCAG 2.x AA).
 *
 * The luminance and contrast formulas are the ones defined in WCAG 2.x (W3C).
 *
 * @package     local_eportfolio
 * @copyright   2026 weQon UG <support@weqon.net>
 * @license     https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class appearance {

    /** @var array Setting name => CSS custom property for the colours. */
    const COLOURS = [
        'accentcolor' => '--epf-accent',
        'colorshare' => '--epf-type-share',
        'colorgrade' => '--epf-type-grade',
        'colortemplate' => '--epf-type-template',
    ];

    /** @var string Default view of the overview. */
    const VIEW_CARDS = 'cards';

    /** @var string Compact list view of the overview. */
    const VIEW_LIST = 'list';

    /**
     * Normalise a hex colour to the long lower case form (#rrggbb).
     *
     * @param string|null $value
     * @return string|null null, if the value is not a valid hex colour
     */
    public static function normalise_hex(?string $value): ?string {
        $value = trim((string) $value);
        if (!preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', $value)) {
            return null;
        }
        $hex = strtolower(substr($value, 1));
        if (strlen($hex) === 3) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        return '#' . $hex;
    }

    /**
     * Relative luminance of a colour as defined in WCAG 2.x.
     *
     * @param string $hex valid hex colour
     * @return float 0 (black) to 1 (white)
     */
    public static function relative_luminance(string $hex): float {
        $hex = substr(self::normalise_hex($hex) ?? '#000000', 1);
        $channels = [];
        foreach ([0, 2, 4] as $offset) {
            $c = hexdec(substr($hex, $offset, 2)) / 255;
            $channels[] = ($c <= 0.04045) ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        }
        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }

    /**
     * Contrast ratio of two colours as defined in WCAG 2.x.
     *
     * @param string $hexa
     * @param string $hexb
     * @return float 1 to 21
     */
    public static function contrast_ratio(string $hexa, string $hexb): float {
        $la = self::relative_luminance($hexa);
        $lb = self::relative_luminance($hexb);
        return (max($la, $lb) + 0.05) / (min($la, $lb) + 0.05);
    }

    /**
     * Text colour for a filled area: black or white, whichever has the higher contrast.
     *
     * @param string $hex background colour
     * @return string '#000000' or '#ffffff'
     */
    public static function contrast_foreground(string $hex): string {
        return (self::contrast_ratio($hex, '#000000') >= self::contrast_ratio($hex, '#ffffff')) ? '#000000' : '#ffffff';
    }

    /**
     * CSS with the configured colours, or an empty string, if no colour is configured.
     *
     * Only valid hex values are written. The selector :root:root wins over the defaults in styles.css,
     * independent of the order of the style sheets.
     *
     * @param \stdClass|null $config plugin config, loaded if null
     * @return string
     */
    public static function get_css(?\stdClass $config = null): string {
        $config = $config ?? get_config('local_eportfolio');

        $declarations = [];
        foreach (self::COLOURS as $setting => $property) {
            $hex = self::normalise_hex($config->$setting ?? '');
            if ($hex === null) {
                continue;
            }
            $declarations[] = $property . ':' . $hex;
            $declarations[] = $property . '-fg:' . self::contrast_foreground($hex);
        }

        if (empty($declarations)) {
            return '';
        }

        return ':root:root{' . implode(';', $declarations) . '}';
    }

    /**
     * The view of the overview (cards or list) for the current user.
     *
     * @return string
     */
    public static function get_view(): string {
        $default = get_config('local_eportfolio', 'defaultview');
        if ($default !== self::VIEW_LIST) {
            $default = self::VIEW_CARDS;
        }
        $view = get_user_preferences('local_eportfolio_view', $default);
        return ($view === self::VIEW_LIST) ? self::VIEW_LIST : self::VIEW_CARDS;
    }
}
