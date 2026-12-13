=== My Options Test ===
Plugin URI:         https://myawesomeserver.com/myAwesomePlugin/
Author: 			[EarthAsylum Consulting](https://www.earthasylum.com)
Stable tag:         1.4.4
Last Updated:       13-Dec-2026
Requires at least:  5.9
Tested up to:       7.2
Requires PHP:       8.2
License: 			GPLv3 or later
License URI: 		https://www.gnu.org/licenses/gpl.html

My Options Test -  Provides examples of input types, parameters, and processing callbacks & filters.

== Description ==

*My Options Test* - used to define and test {eac}Doojigger option types.

Creates an administrator option/field for every html and custom input type. Includes callbacks and filters used to sanitize, validate, or otherwise process input.

Makes use of
```
	options_form_input_{fieldname}
	options_form_post_{fieldname}
	sanitize_option
	filter_option
	validate_option
```
filters and callbacks

== Installation ==

Installation of this plugin can be managed from the WordPress Dashboard » Plugins » Add New page by clicking the [Upload Plugin] button, then selecting the myAwesomePlugin.zip file from your computer.

== Other Notes ==

myOptionsTest is a derivative plugin of and requires installation and registration of [{eac}Doojigger](https://eacDoojigger.earthasylum.com/) v2.6+

Find this plugin, further documentation, and all {eac}Doojigger Extras at [this GitHub repository](https://github.com/EarthAsylum/docs.eacDoojigger)

== Changelog ==

= Version 1.4.4 – December 13, 2026 =

+	Compatible with WordPress 7.2.
+	Rework `__construct()` / `initialize()`.

= Version 1.4.3 – November 19, 2026 =

+	Addressed concerns generated from WordPress Plugin Checker.
+	Updated WordPress Requires at least to 5.9.
+	Updated Requires PHP to 8.2.
+	Compatible with WordPress 7.1.

= Version 1.4.2 – April 23, 2025 =

+   Compatible with WordPress 6.8 and {eac}Doojigger 3.1.
+   Changed namespace to `myAwesomNamespace`.

= Version 1.4.1 – November 16, 2024 =

+   Compatible with WordPress 6.7 and {eac}Doojigger 3.0.
+   Minor tweaks.
+   Added 'switch' field.

= Version 1.4.0 – April 26, 2024 =

+	Updated (again) with new {eac}Doojigger features.

= Version 1.3.0 – Oct 3, 2023 =

+	Updated with new {eac}Doojigger features.

= Version 1.2.0 – Apr 14, 2023 =

+	Added 'file' and 'help' field types.

= Version 1.1.0 – Nov 10, 2022 =

+	Updated for and enhanced with features of {eac}Doojigger v2.0

= Version 1.0.0 – Sep 17, 2022 =

+	Initial release.
