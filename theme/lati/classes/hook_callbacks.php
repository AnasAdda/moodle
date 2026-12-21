<?php
// This file is part of Moodle - http://moodle.org/

namespace theme_lati;

/**
 * Hook callbacks for theme_lati.
 *
 * @package    theme_lati
 * @copyright  2026 Libyan Academy for Telecommunications & Informatics
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * Apply the saved light/dark choice (cookie: Moodle clears localStorage when its JS revision changes) before the page paints (no flash). Defaults to light.
     *
     * @param \core\hook\output\before_standard_head_html_generation $hook
     */
    public static function before_standard_head_html_generation(
        \core\hook\output\before_standard_head_html_generation $hook
    ): void {
        $hook->add_html('<script>(function(){var m=document.cookie.match(/(?:^|; )lati_theme=(dark|light)/);var t=m?m[1]:null;'
            . 'if(t!=="dark"){t="light";}'
            . 'document.documentElement.setAttribute("data-theme",t);})();</script>'
            . '<meta name="color-scheme" content="light dark">');
    }
}
