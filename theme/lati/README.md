# theme_lati — LATI Knowledge Hub

Moodle 4.5 LTS theme for the Libyan Academy for Telecommunications & Informatics (child of Boost).

- Brand red `#9A2020`, Tajawal font (`fonts/`), Arabic first (RTL).
- Logos (`pix/logo.svg`, `pix/favicon.svg`) are set in *Site administration > Appearance > Logos*.
- Extra styles without code: *Appearance > Themes > LATI Knowledge Hub > Raw SCSS*.

## Hosting (Libyan Spider shared cPanel)
Needs PHP 8.1–8.3 (extensions: intl, sodium, zip, gd, soap, mbstring, curl, openssl, mysqli), `max_input_vars = 5000`,
and MariaDB 10.6.7+ or MySQL 8.0+. The `moodledata` folder must be outside `public_html`. Cron: `php admin/cli/cron.php` every minute.
