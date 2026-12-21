<?php
defined('MOODLE_INTERNAL') || die();
if ($ADMIN->fulltree) {
    $setting = new admin_setting_scsscode('theme_lati/scss', get_string('rawscss', 'theme_lati'), get_string('rawscss_desc', 'theme_lati'), '', PARAM_RAW);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $settings->add($setting);
}
