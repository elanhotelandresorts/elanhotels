-- ÉLAN Jawai — Migration 007: Burgundy & White Brand Theme Tokens
UPDATE `site_settings` SET `setting_value` = '#641B32' WHERE `setting_key` = 'theme_color';
UPDATE `journal_posts`
SET `body_html` = REPLACE(REPLACE(`body_html`, '#0E2A3D', '#641B32'), '#3E4A53', '#4A4348')
WHERE `body_html` IS NOT NULL;
