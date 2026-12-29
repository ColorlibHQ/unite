== Unite ==
Contributors: silkalns
Theme URI: http://colorlib.com/wp/unite/
Version: 2.1.4
Requires at least: 5.2
Tested up to: 7.2
Requires PHP: 7.4
License: GNU General Public License v2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

== Copyright notice ==

* Author: Aigars Silkalns
* Author URI: http://colorlib.com/wp/
* License: GNU General Public License v2 or later
* License URI: http://www.gnu.org/licenses/gpl-2.0.html
* Unite theme, Copyright 2014-2015 http://colorlib.com
* Unite WordPress theme is distributed under the terms of the GNU GPL
* Unite is based on Underscores http://underscores.me/, (C) 2012-2015 Automattic, Inc.


== Resources ==

* Bootstrap 3.4.1 by Twitter and the Bootstrap authors, MIT. Includes local JavaScript fixes and the bundled Glyphicons Halflings font by GLYPHICONS. https://getbootstrap.com/docs/3.4/
* normalize.css 3.0.3 by Nicolas Gallagher and Jonathan Neal, MIT (included in Bootstrap CSS). https://github.com/necolas/normalize.css
* Font Awesome Free 7.3.1 by Fonticons, Inc. CSS under MIT and fonts under SIL OFL 1.1. https://fontawesome.com/license/free
* TGM Plugin Activation 2.6.1 by Thomas Griffin and contributors, GPLv2 or later. https://github.com/TGMPA/TGM-Plugin-Activation
* WP Bootstrap Navwalker 2.0.4 by Edward McIntyre, GPLv2 or later. https://github.com/wp-bootstrap/wp-bootstrap-navwalker
* CPT Bootstrap Carousel is an optional plugin distributed separately. https://wordpress.org/plugins/cpt-bootstrap-carousel/


== Description ==

Unite is a clean, modern and fully responsive WordPress wedding theme built using Bootstrap 3 which makes it optimized for tablets and mobile. It is a highly customizable theme with unlimited color variations that can be tweaked via simple yet powerful Theme Options. Theme has a built-in Popular Posts Widget, Infinite Scroll (powered by Jetpack) and translation support. It's now available in German and French. Theme features fancy image slider, SEO friendly structure, logo support, social links and widgetized homepage.  This theme was built to be used for wedding related websites but can be tweaked to be used as any other image-centric blog such as travel. Unite theme now supports WooCommerce to create your own eStore.

For questions, comments or bug reports, visit Colorlib support forum (http://colorlib.com/wp/forums).


== Installation ==

You can install the theme through the WordPress installer under "Themes" > "Install themes" by searching for "Unite".

Alternatively you can download the file, unzip it and move the unzipped contents to the "wp-content/themes" folder of your WordPress installation. You will then be able to activate the theme.

Right after you activate Unite, you'll see message on top of your screen, asking you to install CPT Bootstrap Carousel (optional). Make sure you install and activate it if you want to setup image slider just like on theme demo.

If you dismiss this notice, you can install this plugin later via Appearance->Install plugins.


== Theme Features ==

* Bootstrap 3 integration
* Responsive design
* Unlimited color variations
* SEO friendly
* Theme Options
* Image centric approach
* Internationalized & localization
* Drop-down Menu
* Cross-browser compatibility
* Threaded Comments
* Gravatar ready


== Documentation ==

Theme documentation is available on http://colorlib.com/wp/support/unite


= Images bundled with the theme =
* screenshot.jpg - Screenshot of the theme by Colorlib
* Photo in screenshot.jpg from Pexels, image 36478, CC0. https://www.pexels.com/photo/pink-flowers-near-mountain-covered-by-snow-36478/

== Changelog ==

= 2.1.4 =
* Fix saving body font size, family and weight in the Customizer on PHP 8. Give the font and color controls clear labels.
* Keep existing typography and other theme settings when changing just one field. Choose Theme default to inherit the stylesheet. Unset fields now look the same in the preview and on the site.
* Align the readme with the existing GPLv2 or later theme header and refresh bundled resource credits.

= 2.1.3 =
* Restore keyboard focus for skip links and redirects for password protected posts. Show approved public comments and order popular posts numerically.
* Load the theme script in the footer and use the registered thumbnail size in the posts widget.
* Keep Bootstrap menus and tooltips working with jQuery 4. Loading remote modal content now requires an explicit JavaScript option.

= 2.1.2 =
* Fixed the heart on the section divider and the comment icon in the tabbed widget drawing as empty boxes. Both still named the Font Awesome 4 family, which the theme stopped shipping in 2.1.0

= 2.1.1 =
* The bundled Font Awesome subset was missing the rules that bind an icon class to a font face. Icons written as `fa-regular` lost `--fa-style: 400` and drew the solid variant instead of the outline, and `.fa-brands` would have fallen back to a face with no brand glyphs in it at all

= 2.1.0 =
Security and maintenance release.

* Security: the Customizer's colour sanitiser returned its input unchanged when validation failed, so arbitrary text could be stored through a colour setting and was then printed into the inline <style> block on every page. Invalid values are rejected, and every colour is re-validated as it is printed
* Security: the custom CSS option was run through html_entity_decode(), which turned an escaped "</style><script>" back into live markup. It is stripped of tags instead
* Security: the social widget never overrode update(), so its title was stored exactly as submitted and echoed unescaped. Both widgets now sanitise on save and escape on output
* The theme was running Bootstrap 4.0.0 JavaScript against Bootstrap 3.3.4 CSS and Bootstrap 3 markup, a mismatch introduced in 2.0.9. Both are now stock 3.4.1, which is also the release that fixed CVE-2019-8331. A third copy of the library, enqueued by nothing, and an unminified source that was 4.0.0-beta.2 are gone
* Removed 81 lines of unreachable code: get_unite_theme_options() was defined twice, and PHP only ever ran the first
* Replaced Font Awesome 4.2.0 with Font Awesome 7.3.1, subsetted to the glyphs the theme renders and shipped as woff2 only
* Dropped Internet Explorer support: html5shiv, Respond.js and the X-UA-Compatible meta tag
* The screenshot is 1200x900 at 284 KB rather than 880x660 at 624 KB

####2.0.8 - 14.01.2020 ####
* Update screenshot
* Fixed some escaping
* Fixed some prefixing
* Added subject tags
* Translation fixes


####2.0.5 - 13.12.2019 ####
* Updated TGMPA

####2.0.4 - 11.12.2019 ####

* Added wp_body_open
* Added License & Copyright
* Added unminified Scripts and styles

####2.0.3 - 20.08.2019 ####

* Improved accesibility with keyboard navigation

####2.0.2 - 18.03.2016 ####

* Added a new social icons
* Other small bug fixes.
* Updated translation files

####2.0.1 - 08.02.2016 ####

* Added missing header navigation

####2.0 - 17.11.2015 ####

* Removed redundant functions
* Removed Theme Options in favor to WordPress Theme Customizer
* Other code cleanup

####1.6.7 - 09.10.2015 ####

* Added Brazilian Portuguese translation thanks to Paulo Eishima

####1.6.6 - 10.07.2015 ####

* Replaced h1 tags with h2 on blog and archive pages for better SEO
* Improved Custom CSS forum output

####1.6.5 - 24.04.2015 ####

* Theme is now much more Child Theme friendly.
* Added numerous check for if function_exists.

####1.6.1 - 24.04.2015 ####

Fixed potential security vulnerability for TGM-Plugin-Activation

####1.6.0 - 04.04.2015 ####

* Updated Options Framework
* Improved translation support
* Other small code tweaks and improvements

####1.5.10 - 01.04.2015 ####

* Updated Bootstrap framework to 3.3.4
* Added extra class name "header-area" to provide more flexibility when customizing this theme.
* Fixed problem with invisible label for color variations in WooCommerce
* Other minor CSS fixed for WooCommerce

####1.5.9 - 11.02.2015 ####

* Improved favicon support and now loaded in frontend and backend.

####1.5.8 - 26.01.2015 ####

* Added support for tittle-tag
* Updated Bootstrap to 3.3.2
* Other minor code cleanups

####1.5.7 - 15.01.2015 ####

* Fixed error in main JavaScript file.

####1.5.6 - 20.11.2014 ####

* Styling improvements for WooCommerce
* Improved social icons on hover
* Updated readme file for Github.
* All updated made possible thanks to [@amiyasahu](https://github.com/amiyasahu)

####1.5.5 - 15.11.2014 ####

* Updated Bootstrap to v3.3.1

####1.5.4 - 07.11.2014 ####

* Tiny HTML improvements
* Fixed problems with Jetpack Infinite scroll after plugin update.

####1.5.3 - 02.11.2014 ####

* Updated Bootstrap to 3.3
* Fixed bug in TGM Plugin Activation

####1.5.2 - 25.10.2014 ####

* Updated Font Awesome icons to 4.2.0

####1.5.1 - 25.10.2014 ####

* Added missing translations

####1.5.0 - 03.08.2014 ####

* Updated Bootstrap to 3.2
* Improved default WordPress search box styling
* Fixed issues with responsive layout for iPad in portrait mode
* Updated JavaScript files to avoid conflicts with plugins
* Fixed problems with Jetpack Tiled gallery
* Improved full-width template

####1.4.6 - 20.06.2014 ####

* Added French translation thanks to Florent GARDENAT

####1.4.5 - 19.06.2014 ####

* Updated Font Awesome icons to 4.1
* Updated Options Framework to 1.8.0

####1.4 - 24.04.2014 ####

* Added WooCoomerce support
* Fixed bug with widgets when static page is used as front page.
* Other small improvements

####1.3.1 - 14.03.2014 ####

* Fixed left/right sidebar bug introduced in 1.3.

####1.3 - 05.03.2014 ####

* Added German translation
* Added logo upload (Custom Header)
* Added IE8 support (html5shiv.js and respond.js)

####1.2 - 15.02.2014 ####
* Added options to chose between full-content "the_content" and excerpt "the_excerpt" setup via Them Options.
* Added option to choose between Left and Right sidebar
* Added option to change image slider title color. Now part of "Element Background Color"
* Improved "Continue Reading" button
* Updated translation files
* Other small CSS tweaks
* Removed unused layout options and replaced with a simpler Bootstrap alternatives.

####1.1 - 31.01.2014 ####
* Options Framework  is now part of the theme and is no longer installed as plugin
* page-homepage.php is now frong-page.php with several tweaks
* Removed menu parameter from wp_nav_menu
* Improved post and page navigation
* Updated comment form styling
* Other small CSS tweaks
* Added filter for Post/Page titles when no title is used.
* Updated Bootstrap to 3.1
* Added minified JavaScript files for better performance. Unminified dev versions are still there.

####1.0.1 - 20.01.2014 ####
* Moved translation files to the right folder

####1.0 - 20.01.2014 ####
* Initial release
