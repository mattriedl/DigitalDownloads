<?php

namespace App\Support;

/**
 * The site designs an admin can choose in Site settings > Branding.
 *
 * Each theme is a set of CSS tokens ([data-theme] in resources/css/app.css) plus, where the
 * layout differs, its own download-page view (resources/views/items/countdown/{key}.blade.php).
 * Admins can try a theme before switching with ?preview_theme=key.
 */
class Themes
{
    public const DEFAULT = 'midnight';

    public const ALL = [
        'midnight' => [
            'name' => 'Midnight',
            'description' => 'Navy and green. Works in dark, light or the visitor’s own mode, with your brand color.',
            'dark' => null, // follows the Color mode setting
            'swatches' => ['#0e1520', '#162030', '#22c55e'],
        ],
        'studio' => [
            'name' => 'Studio',
            'description' => 'Light and crisp: porcelain background, white cards, cobalt accent. Three-column download page with ads on both sides of the timer.',
            'dark' => false,
            'swatches' => ['#f2f4f7', '#ffffff', '#2a55c7'],
        ],
        'graphite' => [
            'name' => 'Graphite',
            'description' => 'Warm charcoal with an amber accent. Download page with a step-by-step meter, two large ads under the button and a sticky side ad.',
            'dark' => true,
            'swatches' => ['#1c1e22', '#24272c', '#d6a24a'],
        ],
        'sage' => [
            'name' => 'Sage',
            'description' => 'Light sage and forest green with serif headings. Download page laid out like a ticket, a membership band, then a row of three ads.',
            'dark' => false,
            'swatches' => ['#edf1ec', '#fbfcfa', '#2e6a4f'],
        ],
        'aubergine' => [
            'name' => 'Aubergine',
            'description' => 'Deep plum with a soft lavender accent. Split download page: the timer and plans stay put on the left while a column of ads scrolls on the right.',
            'dark' => true,
            'swatches' => ['#1b1620', '#241d2b', '#b9a2ea'],
        ],
    ];

    /** The theme for this request: an admin's preview, else the site setting. */
    public static function current(): string
    {
        $preview = request()?->query('preview_theme');
        if (is_string($preview) && isset(self::ALL[$preview]) && auth()->user()?->isStaff()) {
            return $preview;
        }

        $theme = (string) setting('site_theme', self::DEFAULT);

        return isset(self::ALL[$theme]) ? $theme : self::DEFAULT;
    }

    /** true / false for fixed-mode themes; for Midnight, the admin's Color mode (dark, light, auto). */
    public static function mode(string $theme): string
    {
        $dark = self::ALL[$theme]['dark'];
        if ($dark === null) {
            return (string) setting('theme', 'dark');
        }

        return $dark ? 'dark' : 'light';
    }

    /** Admin form options: [key => name]. */
    public static function options(): array
    {
        return array_map(fn ($t) => $t['name'], self::ALL);
    }

    public static function descriptions(): array
    {
        return array_map(fn ($t) => $t['description'], self::ALL);
    }
}
