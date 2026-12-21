<?php
// This file is part of Moodle - http://moodle.org/
// Hook callbacks for theme_lati.
defined('MOODLE_INTERNAL') || die();

$callbacks = [
    [
        'hook' => \core\hook\output\before_standard_head_html_generation::class,
        'callback' => [\theme_lati\hook_callbacks::class, 'before_standard_head_html_generation'],
    ],
];
