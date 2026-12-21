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

/** Training fields: category idnumber => cover image in pix/covers. */
function theme_lati_field_cover(string $idnumber): string {
    global $OUTPUT;
    $map = ['finance', 'computing', 'cybersecurity', 'engineering', 'logistics', 'legal', 'pr-media', 'management', 'networking', 'postal', 'soft-skills', 'marketing'];
    $name = in_array($idnumber, $map, true) ? 'field-' . $idnumber : 'cover-default';
    return $OUTPUT->image_url('covers/' . $name, 'theme_lati')->out(false);
}

/** First image of a course's "Course image" (overview files), or its field cover. */
function theme_lati_course_image(core_course_list_element $course, string $catidnumber): string {
    foreach ($course->get_course_overviewfiles() as $file) {
        if ($file->is_valid_image()) {
            return moodle_url::make_pluginfile_url($file->get_contextid(), $file->get_component(), $file->get_filearea(), null, $file->get_filepath(), $file->get_filename())->out(false);
        }
    }
    return theme_lati_field_cover($catidnumber);
}

/** Data for the public home page (templates/landing.mustache). */
function theme_lati_landing_context(): array {
    global $DB, $OUTPUT, $CFG;
    require_once($CFG->dirroot . '/course/lib.php');
    $icons = ['finance' => 'fa-coins', 'computing' => 'fa-laptop-code', 'cybersecurity' => 'fa-shield-halved',
        'engineering' => 'fa-screwdriver-wrench', 'logistics' => 'fa-truck-fast', 'legal' => 'fa-scale-balanced',
        'pr-media' => 'fa-bullhorn', 'management' => 'fa-briefcase', 'networking' => 'fa-tower-broadcast',
        'postal' => 'fa-envelope-open-text', 'soft-skills' => 'fa-comments', 'marketing' => 'fa-chart-line'];
    $cats = [];
    foreach (core_course_category::top()->get_children() as $cat) {
        if (!$cat->visible || empty($cat->idnumber)) { continue; }
        $cats[] = ['name' => format_string($cat->name), 'count' => $cat->get_courses_count(['recursive' => true]),
            'url' => (new moodle_url('/course/index.php', ['categoryid' => $cat->id]))->out(false), 'image' => theme_lati_field_cover((string) $cat->idnumber), 'icon' => $icons[$cat->idnumber] ?? 'fa-graduation-cap'];
    }
    $courses = [];
    $catidn = $DB->get_records_menu('course_categories', null, '', 'id, idnumber');
    $catname = $DB->get_records_menu('course_categories', null, '', 'id, name');
    $rows = $DB->get_records_select('course', 'id <> ? AND visible = 1', [SITEID], 'timecreated DESC', '*', 0, 8);
    foreach ($rows as $c) {
        $el = new core_course_list_element($c);
        $summary = trim(strip_tags(format_text($c->summary, $c->summaryformat)));
        $hours = $DB->get_field_sql("SELECT d.value FROM {customfield_data} d JOIN {customfield_field} f ON f.id = d.fieldid WHERE f.shortname = 'hours' AND d.instanceid = ?", [$c->id]);
        $price = $DB->get_field_sql("SELECT MIN(cost) FROM {enrol} WHERE courseid = ? AND enrol = 'fee'", [$c->id]);
        $units = $DB->count_records_select('course_sections', 'course = ? AND section > 0', [$c->id]);
        $courses[] = ['name' => format_string($c->fullname), 'code' => s($c->shortname), 'units' => $units, 'category' => format_string($catname[$c->category] ?? ''),
            'summary' => core_text::substr($summary, 0, 120) . (core_text::strlen($summary) > 120 ? '…' : ''),
            'image' => theme_lati_course_image($el, (string) ($catidn[$c->category] ?? '')),
            'url' => (new moodle_url('/course/view.php', ['id' => $c->id]))->out(false),
            'hours' => $hours ? (float) $hours : null, 'price' => $price ? (float) $price : null];
    }
    $partners = [];
    foreach (['huawei', 'cisco', 'fortinet', 'dell', 'vmware', 'ec-council', 'pmi', 'icdl', 'tm-forum', 'netscout', 'cy4gate', 'aast', 'iso-9001', 'qacc', 'tag'] as $p) {
        $partners[] = ['image' => $OUTPUT->image_url('partners/' . $p, 'theme_lati')->out(false), 'name' => $p];
    }
    return [
        'hero' => $OUTPUT->image_url('hero/home-wide', 'theme_lati')->out(false),
        'heromobile' => $OUTPUT->image_url('hero/home-mobile', 'theme_lati')->out(false),
        'searchurl' => (new moodle_url('/course/search.php'))->out(false),
        'coursesurl' => (new moodle_url('/course/index.php'))->out(false),
        'signupurl' => (new moodle_url('/login/signup.php'))->out(false),
        'loginurl' => (new moodle_url('/login/index.php'))->out(false),
        'loggedin' => isloggedin() && !isguestuser(),
        'stats' => [
            ['icon' => 'fa-book-open', 'value' => count($courses) ? $DB->count_records_select('course', 'id <> ? AND visible = 1', [SITEID]) : 0, 'label' => get_string('statprograms', 'theme_lati')],
            ['icon' => 'fa-shapes', 'value' => count($cats), 'label' => get_string('statfields', 'theme_lati')],
            ['icon' => 'fa-award', 'value' => '+25', 'label' => get_string('statyears', 'theme_lati')],
            ['icon' => 'fa-handshake', 'value' => '15', 'label' => get_string('statpartners', 'theme_lati')],
        ],
        'categories' => $cats, 'hascategories' => !empty($cats),
        'courses' => $courses, 'hascourses' => !empty($courses),
        'partners' => $partners,
        'year' => date('Y'),
    ];
}
