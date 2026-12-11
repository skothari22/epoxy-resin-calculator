=== Epoxy Resin Calculator by Srushti Resin Art ===
Contributors: srushtiresinart
Donate link: https://srushtiresinart.com/
Tags: resin, epoxy, calculator, resin art, craft
Requires at least: 5.8
Tested up to: 6.9
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Shows your visitors how many grams of resin and hardener a pour needs. Round, rectangle and oval shapes, 2:1 and 3:1 ratios.

== Description ==

A free epoxy resin calculator for resin artists, craft shops and resin supply stores, made by [Srushti Resin Art](https://srushtiresinart.com/).

Visitors pick a shape, enter the size in inches and the pour thickness in mm, choose a 2:1 or 3:1 resin and click Calculate. The calculator shows the total mix, resin and hardener in grams, with a small extra margin for spillage.

**Features**

* Round, rectangle and oval shapes
* Sizes in inches, thickness in mm
* 2:1 and 3:1 ratios by weight
* Results in grams, rounded up
* Tiered spillage margin (10% under 50 g down to 5% at 500 g and above)
* Settings for density, margins and default ratio
* Mobile friendly, no jQuery, loads only where used
* No tracking and no external requests

Add it anywhere with the shortcode `[epoxy_resin_calculator]`.

Need resin, moulds or pigments? Visit [Srushti Resin Art](https://srushtiresinart.com/) for 600+ [resin art supplies](https://srushtiresinart.com/shop/) delivered across India.

Source code: the plugin is open source under the GPL.

== Installation ==

1. Go to Plugins > Add New > Upload Plugin and upload the zip, or copy the folder to `wp-content/plugins/`.
2. Activate the plugin.
3. Add `[epoxy_resin_calculator]` to a page.
4. Optional: adjust Settings > Resin Calculator.

== Frequently Asked Questions ==

= How is the amount calculated? =

Area (from the shape) × thickness gives the volume. Volume × density (1.1 g/cm³ by default) gives the weight. A margin is added, then the total is split by your ratio.

= Can I hide the "Powered by" link? =

Yes, under Settings > Resin Calculator. We'd appreciate it if you keep it on.

= Can I change the title? =

Yes: `[epoxy_resin_calculator title="How much resin do I need?"]`. Use `title=""` to hide it.

== Screenshots ==

1. The calculator showing resin and hardener for a rectangle tray.

== Changelog ==

= 1.0.0 =
* First release.
