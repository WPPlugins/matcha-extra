=== Matcha Extra ===
Contributors: wpmatcha
Tags: companion, theme, custom post types, shortcodes, widgets
Requires at least: 5.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.1
License: GPL v2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Used for adding extra features to WP Matcha Themes.

== Description ==

Used for adding extra features to WP Matcha Themes.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/matcha-extra` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Make sure you have a compatible theme active (currently supports Pawfect theme).
4. Go to Appearance → Customize to configure your front page sections.
5. Start adding content using the new post types in your admin menu.

== Frequently Asked Questions ==

= Do I need a specific theme for this plugin to work? =

Currently, this plugin is designed to work with the Pawfect theme. It will show a notice if a compatible theme is not active.

= Can I customize the appearance of the sections? =

Yes, you can customize all sections through the WordPress Customizer under Appearance → Customize → Frontpage Sections.

= How do I add portfolio items? =

Go to Portfolio → Add New in your WordPress admin. Add your portfolio item with title, description, featured image, and assign categories.

= How do I add testimonials? =

Go to Testimonials → Add New in your WordPress admin. Add the testimonial content, customer name, position, company, and rating.

== Screenshots ==

1. Plugin admin page with overview and quick links
2. Custom post types in WordPress admin menu
3. Portfolio management interface
4. Testimonial management with rating system
5. Team member management with social links
6. Services management with icons and pricing
7. Customizer sections for front page configuration
8. Shortcodes reference page

== Changelog ==

= 1.1.1 =
* Fixed: Default Hero Slider HTML nesting (Slide 2 was trapped inside Slide 1) and replaced missing fallback image references with valid theme placeholder SVGs.
* Fixed: Duplicate `image_url` array keys in customizer defaults, translated `'api'` internal mode default in Instagram template, always-true Featured Collection check, and Safari date parsing in Promo Timer.
* Fixed: Added PHP 8+ guards for `PAWFECT_THEME_URL`, `pawfect_get_aos_attrs()`, `Helpers::get_instagram_media()`, and `json_decode()` across front-page templates.
* Improved: Moved wishlist table check off frontend `init` to `admin_init`, added `$wpdb->esc_like()` and `wp_unslash()` hardening, stripped leading CRLF and re-serialized `customizer.dat` over HTTPS, scrubbed HTTP URLs and demo emails across all demo XMLs, and updated Tested up to WordPress 7.2.

= 1.1.0 =
* Tweak: Added dynamic global button styling for Detailed Services CTAs and Pawfect v2.0+ compatibility updates.

= 1.0.9 =
* Feature: Added NewSum theme companion support and starter site demo packages for One Click Demo Import.

= 1.0.8 =
* Tweak: Updated front-page section templates and Pawfect v2.0 theme integration compatibility.

= 1.0.7 =
* Fix: Prevented OCDI demo mapping errors.

= 1.0.6 =
* Feature: Ad Banners and Advanced Theme Settings transferred from the Navid theme.
* Tweak: Theme integration updates and layout fixes.

= 1.0.4 =
* Version bumped and minor improvements.
* Tested with latest WordPress version.

= 1.0.1 =
* Plugin renamed from "Pawfect Companion" to "Matcha Extra" to resolve trademark issues
* Updated all text domains from 'pawfect-companion' to 'matcha-extra'
* Fixed licensing inconsistencies - standardized to GPL v2 or later
* Added ABSPATH security checks to all PHP files to prevent direct access
* Updated function names and class names to match new plugin name
* Improved plugin description and documentation

= 1.0.0 =
* Initial release


== Upgrade Notice ==

= 1.0.1 =
Important update: Plugin renamed to "Matcha Extra" to resolve trademark issues. All functionality remains the same.

= 1.0.0 =
Initial release of Matcha Extra plugin.

== Support ==

For support and documentation, please visit our website or contact our support team.

== Credits ==

Developed by WP Matcha to enhance WordPress themes with additional functionality.

== License ==

This plugin is licensed under the GPL v2 or later.

> This program is free software; you can redistribute it and/or modify
it under the terms of the GNU General Public License, version 2, as
published by the Free Software Foundation.

> This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

> You should have received a copy of the GNU General Public License
along with this program; if not, write to the Free Software
Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA 02110-1301 USA
