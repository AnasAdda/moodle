<?php
defined('MOODLE_INTERNAL') || die();
require_once(__DIR__ . '/lib.php');

$THEME->name = 'lati';
$THEME->parents = ['boost'];
$THEME->sheets = [];
$THEME->editor_sheets = [];
$THEME->editor_scss = ['editor'];
$THEME->usefallback = true;
$THEME->scss = function($theme) { return theme_lati_get_main_scss_content($theme); };
$THEME->prescsscallback = 'theme_lati_get_pre_scss';
$THEME->extrascsscallback = 'theme_lati_get_extra_scss';
$THEME->enable_dock = false;
$THEME->rendererfactory = 'theme_overridden_renderer_factory';
$THEME->requiredblocks = '';
$THEME->addblockposition = BLOCK_ADDBLOCK_POSITION_FLATNAV;
$THEME->iconsystem = \core\output\icon_system::FONTAWESOME;
$THEME->haseditswitch = true;
$THEME->usescourseindex = true;
$THEME->activityheaderconfig = ['notitle' => true];

// Boost's layouts, with our own public home page.
$THEME->layouts = (function() {
    $THEME = new stdClass();
    require(__DIR__ . '/../boost/config.php');
    $layouts = $THEME->layouts;
    $layouts['frontpage'] = ['file' => 'frontpage.php', 'regions' => ['side-pre'], 'defaultregion' => 'side-pre', 'options' => ['nonavbar' => true]];
    return $layouts;
})();
