=== COACHPRO AI – Teacher's Social Branding System ===
Contributors: coachproai
Tags: education, social media, branding, teachers, bilingual
Requires at least: 6.4
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 1.0.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Interactive bilingual (English + Urdu) social-branding guidance for teachers with customizable platform checklists, question flows, and actionable improvement prompts.

== Description ==

COACHPRO AI – Teacher's Social Branding System helps educators evaluate and improve their social media branding using structured, platform-based question journeys.

Key capabilities:

* Bilingual interface and content support (English + Urdu).
* Platform-specific question sets (Facebook, YouTube, Instagram, TikTok by default).
* Compare-style improvement cards with actionable steps and tips.
* Admin controls for platform management, question editing, and settings.
* Import/export tools for checklist data (CSV and JSON).
* Shortcode for frontend rendering: `[coachpro_ai_teacher_social_branding]`.

This plugin stores its own settings and question data in WordPress options and does not require external accounts.

== Credits ==

Urdu font: Noto Nastaliq Urdu, Copyright 2022 The Noto Project Authors, SIL Open Font License 1.1 (public/fonts/OFL-NotoNastaliqUrdu.txt).

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`.
2. Activate the plugin from the **Plugins** menu in WordPress.
3. Open **Social Branding** in wp-admin to configure platforms/questions.
4. Add shortcode `[coachpro_ai_teacher_social_branding]` to any page/post.

== Frequently Asked Questions ==

= Does this plugin support Urdu content? =
Yes. Both admin-managed content and frontend interface labels support Urdu alongside English.

= Will my data be removed when I deactivate the plugin? =
No. Deactivation keeps your saved platforms/settings.

= Can I remove plugin data on uninstall? =
Yes. Add `define( 'CPAI_TSB_REMOVE_DATA_ON_UNINSTALL', true );` in `wp-config.php` before uninstalling.

== Changelog ==

= 1.0.2 =
* Added: 10 bilingual (English + Urdu) starter questions with step-by-step guidance for each of YouTube, Instagram and TikTok, matching the existing Facebook set. No images are included; comparison images can be added from the Media Library.
* Added: Urdu platform names (فیس بک، یوٹیوب، انسٹاگرام، ٹک ٹاک) for the Urdu tab labels.
* Changed: Data Import > Install Demo Data now installs this full starter set for YouTube, Instagram and TikTok (Replace or Append).
* On update, the new questions are added only to platforms that still have no questions, and Urdu names only where none is set. Anything already entered in the admin is kept.

= 1.0.1 =
* Fixed: the Urdu/English toggle now starts in the language chosen in Settings, and the highlighted button matches the content.
* Fixed: Urdu now renders in a bundled Noto Nastaliq Urdu font with right-to-left layout, roomier line height and no letter-spacing on Urdu headings.
* Fixed: progress counter, empty-state, loading, Next/Finish and Yes/No labels now switch language; the counter no longer reverses in Urdu.
* Fixed: check-mark and comparison icons show even when the theme does not load Font Awesome.
* Fixed: blank placeholder questions are no longer shown to visitors.
* Fixed: the button on the last platform now finishes the checklist instead of doing nothing.
* Fixed: two shortcodes on one page no longer change each other's language labels.
* Improved: plugin CSS/JS load only on pages that show the shortcode, and admin assets only on the plugin's own screens.
* The "Show branding" setting now hides the title block when turned off.

= 1.0.0 =
* Initial stable release.
* Added WordPress.org-ready metadata/readme.
* Improved hardening for direct file access.
* Removed frontend third-party CDN requests to align with wordpress.org review expectations.
* Added uninstall routine with opt-in data cleanup.
