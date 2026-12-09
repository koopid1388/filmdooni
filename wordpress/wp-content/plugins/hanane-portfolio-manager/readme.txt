=== Hanane Portfolio Manager ===
Contributors: hanane
Requires at least: 6.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Portfolio post types, editable site settings, inquiry orders, REST feed and SEO for the Hanane Creative Studio theme.

== Description ==

Hanane Portfolio Manager adds everything the Hanane Creative Studio theme needs:

* **Projects** (`hpm_project`) with summary, client, year, details, gallery, 3D wall,
  frame style, display order and a "show in the 3D studio" switch.
* **Videos** (`hpm_video`) with YouTube / Vimeo / uploaded-file sources, poster image,
  summary and display order.
* **Categories** (`hpm_category`) shared by projects and videos.
* **Settings screens** (استودیو حنانه): brand and images, every section text, services
  repeater, social links repeater, order form and contact details, SEO, 3D quality.
* **Inquiry orders**: a validated public form with honeypot, optional reference file
  upload, e-mail notification, an admin inbox with statuses and internal notes, and
  CSV export.
* **REST feed** (`hanane/v1/studio`, `hanane/v1/project/{id}`) for the 3D studio and
  the project window.
* **SEO**: description, canonical, Open Graph, Twitter cards and JSON-LD, automatically
  disabled when Yoast, Rank Math, SEOPress or AIOSEO is active.
* **One-click setup**: home page, primary menu, categories and permalinks.

== Installation ==

1. Upload the `hanane-portfolio-manager` folder to `/wp-content/plugins/`.
2. Activate the plugin through the "Plugins" screen.
3. Go to "استودیو حنانه" and complete the settings.
4. Run "استودیو حنانه → راه‌اندازی اولیه" once.

The plugin works on its own (post types, settings, orders, SEO) and is required for the
full experience of the Hanane Creative Studio theme.

== Frequently Asked Questions ==

= Does the form send e-mail? =
Yes, when "ارسال ایمیل اعلان سفارش" is enabled. Delivery depends on the host's mail
configuration; an SMTP plugin is recommended on production hosts.

= Is the uploaded reference file public? =
Uploads go to the normal WordPress uploads folder, so the file URL is public. Use a
private-files plugin if the references are confidential.

== Changelog ==

= 1.0.0 =
* First release.
