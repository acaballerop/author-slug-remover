=== Author Slug Remover ===
Contributors: acaballerop
Tags: author, rewrite, author archive, permalink, seo
Requires at least: 6.2
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Remove the default `/author/` base from WordPress author archive URLs.

== Description ==

Author Slug Remover rewrites WordPress author archive URLs from `/author/john-doe/` to `/john-doe/`.

This is the initial plugin base. The next iteration will focus on production hardening, collision handling, admin guidance, and plugin review compliance.

== Installation ==

1. Upload the `author-slug-remover` folder to the `/wp-content/plugins/` directory, or install the plugin through the WordPress admin.
2. Activate the plugin through the `Plugins` screen in WordPress.
3. Visit `Settings > Permalinks` if you need to manually refresh rewrite rules after activation.

== Frequently Asked Questions ==

= Does this affect every author archive? =

Yes. The plugin is intended to remove the `/author/` base globally for author archive URLs.

== Screenshots ==

1. Clean author archive URL without the default `/author/` base.

== Upgrade Notice ==

= 0.1.0 =

Initial scaffold release.

== Changelog ==

= 0.1.0 =

* Initial plugin scaffold.
* Added rewrite, link filtering, and legacy redirect base logic.
