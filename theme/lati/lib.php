<?php
defined('MOODLE_INTERNAL') || die();

/** Boost's preset (Bootstrap + Moodle styles) with LATI variables before and LATI styles after. */
function theme_lati_get_main_scss_content($theme) {
    global $CFG;
    $pre = file_get_contents(__DIR__ . '/scss/pre.scss');
    $boost = file_get_contents($CFG->dirroot . '/theme/boost/scss/preset/default.scss');
    $post = file_get_contents(__DIR__ . '/scss/post.scss');
    return $pre . "\n" . $boost . "\n" . $post;
}

function theme_lati_get_pre_scss($theme) {
    return '';
}

/** Admin "Raw SCSS" from Appearance > Themes > LATI, so small tweaks need no code change. */
function theme_lati_get_extra_scss($theme) {
    return !empty($theme->settings->scss) ? $theme->settings->scss : '';
}

/** Serve theme files (none stored yet; logos come from core logo settings). */
function theme_lati_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = []) {
    send_file_not_found();
}
