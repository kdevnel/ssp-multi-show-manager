=== SSP Multi-Show Manager ===
Contributors: kdevnel
Tags: podcast, seriously-simple-podcasting, multi-show, subcategory
Requires at least: 5.8
Tested up to: 6.5
Requires Plugins: seriously-simple-podcasting
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds multi-show management, per-show feed details, and subcategory support to Seriously Simple Podcasting.

== Description ==

SSP Multi-Show Manager enhances the Seriously Simple Podcasting (SSP) plugin by adding:

* Per-show feed validation quick links in the admin area
* Subcategory selector for podcast episodes
* Ability to manage multiple shows dynamically
* Optional custom post type support for feeds

The plugin is fully WordPress.org compliant, modular, and ready for multi-show setups.

== Installation ==

1. Make sure **Seriously Simple Podcasting** is installed and active.
2. Upload the `ssp-multi-show-manager` folder to the `/wp-content/plugins/` directory.
3. Activate the plugin through the 'Plugins' menu in WordPress.
4. Navigate to **Multi-Show** in the admin menu to configure your shows.

== Frequently Asked Questions ==

= Do I need Seriously Simple Podcasting installed? =

Yes, this plugin requires SSP. On WordPress 6.5+ the dependency is automatically detected. On older versions, an admin notice will alert you.

= Can I use this with custom post types? =

Yes — the plugin can add SSP features to other post types if configured in the admin settings.

= How do I manage multiple shows? =

Use the **Multi-Show** admin page to configure shows, feeds, and episode subcategories dynamically.

== Screenshots ==

1. Multi-Show Settings page
2. Episode subcategory selector
3. Per-show validator quick links

== Changelog ==

= 1.0.0 =
* Initial release
* Adds per-show validator quick links
* Multi-show feed management
* Backwards-compatible SSP dependency checks

== Arbitrary section ==

For developers: the plugin uses namespaced, modular classes (`SSPMS\Core`, `SSPMS\Admin`, `SSPMS\Meta`) for easy expansion and version control.
