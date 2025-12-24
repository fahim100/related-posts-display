=== Related Posts Display ===
Contributors: fahimahmmed100
Tags: posts, recent posts, widget, shortcode, sidebar
Requires at least: 5.0
Tested up to: 6.9
Requires PHP: 7.2
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Display recent posts with customizable options. Works as a widget and shortcode.

== Description ==

Related Posts Display is a simple and lightweight plugin that allows you to display recent posts on your website. The plugin provides both widget and shortcode functionality, making it easy to showcase your latest content anywhere on your site.

= Features =

* Display recent posts as a widget in your sidebar or widget areas
* Use shortcode to display posts anywhere in your content
* Customizable number of posts to display
* Filter posts by category
* Show or hide post thumbnails
* Show or hide post dates
* Multiple ordering options (date, title, random, comments)
* Ascending or descending order
* Responsive design
* Lightweight and fast
* Translation ready

= Widget Features =

The Related Post widget can be added to any widget area (sidebar, footer, etc.) and includes the following options:

* Custom widget title
* Number of posts to display
* Category filter (optional)
* Order by (date, title, random, comments)
* Sort order (ascending/descending)
* Show/hide post thumbnails
* Show/hide post dates

= Shortcode Usage =

Use the `[related_post]` shortcode anywhere in your posts, pages, or widgets:

`[related_post number="5" category="" show_date="true" show_thumb="true" orderby="date" order="DESC"]`

= Shortcode Parameters =

* `number` - Number of posts to display (default: 5)
* `category` - Category ID to filter posts (default: empty, shows all)
* `show_date` - Show post date (default: true)
* `show_thumb` - Show post thumbnail (default: true)
* `orderby` - Order posts by: date, title, rand, comment_count (default: date)
* `order` - Sort order: ASC or DESC (default: DESC)

= Examples =

Display 10 recent posts:
`[related_post number="10"]`

Display 5 posts from category ID 3:
`[related_post number="5" category="3"]`

Display posts without thumbnails:
`[related_post show_thumb="false"]`

Display posts ordered by title:
`[related_post orderby="title" order="ASC"]`

== Installation ==

= Automatic Installation =

1. Log in to your WordPress admin panel
2. Navigate to Plugins > Add New
3. Search for "Related Posts Display"
4. Click "Install Now"
5. Click "Activate"

= Manual Installation =

1. Download the plugin zip file
2. Log in to your WordPress admin panel
3. Navigate to Plugins > Add New
4. Click "Upload Plugin"
5. Choose the zip file and click "Install Now"
6. Click "Activate"

= After Installation =

1. Go to Appearance > Widgets
2. Find "Related Posts Display" widget
3. Drag it to your desired widget area
4. Configure the widget settings
5. Save the widget

Or use the shortcode `[related_post]` in your posts, pages, or widgets.

== Frequently Asked Questions ==

= How do I add the widget? =

Go to Appearance > Widgets, find "Related Posts Display" widget, and drag it to your desired widget area.

= How do I use the shortcode? =

Simply add `[related_post]` to any post, page, or widget. You can customize it with parameters like `[related_post number="10"]`.

= Can I filter posts by category? =

Yes! In the widget settings, select a category from the dropdown. For shortcode, use `category="3"` (replace 3 with your category ID).

= How do I hide post thumbnails? =

In the widget settings, uncheck "Display post thumbnail?". For shortcode, use `show_thumb="false"`.

= How do I hide post dates? =

In the widget settings, uncheck "Display post date?". For shortcode, use `show_date="false"`.

= Can I change the order of posts? =

Yes! You can order by date, title, random, or comment count. You can also choose ascending or descending order.

== Screenshots ==

1. Related Posts Display widget in the sidebar
2. Widget settings panel
3. Posts displayed with thumbnails and dates
4. Shortcode example in a page

== Changelog ==

= 1.0.0 =
* Initial release
* Widget functionality
* Shortcode functionality
* Customizable options (number, category, date, thumbnail)
* Multiple ordering options
* Responsive design
* Translation ready

== Upgrade Notice ==

= 1.0.0 =
Initial release of Related Posts Display plugin.

