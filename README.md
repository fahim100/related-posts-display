# Related Posts Display

A simple and lightweight plugin to display recent posts with customizable options.

## Features

- **Widget Support**: Add recent posts to any widget area
- **Shortcode Support**: Display posts anywhere using `[related_post]`
- **Customizable Options**: Number of posts, category filter, date display, thumbnail display
- **Multiple Ordering**: Order by date, title, random, or comment count
- **Responsive Design**: Works on all devices
- **Translation Ready**: Includes text domain for translations

## Installation

1. Upload the plugin files to `/wp-content/plugins/related-post/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to Appearance > Widgets to add the widget
4. Or use the shortcode `[related_post]` in your content

## Usage

### Widget

1. Go to **Appearance > Widgets**
2. Find **Related Posts Display** widget
3. Drag it to your desired widget area
4. Configure the settings
5. Save

### Shortcode

Basic usage:
```
[related_post]
```

With parameters:
```
[related_post number="10" category="3" show_date="true" show_thumb="true" orderby="date" order="DESC"]
```

### Shortcode Parameters

- `number` - Number of posts to display (default: 5)
- `category` - Category ID to filter posts (default: empty)
- `show_date` - Show post date: true/false (default: true)
- `show_thumb` - Show thumbnail: true/false (default: true)
- `orderby` - Order by: date, title, rand, comment_count (default: date)
- `order` - Sort order: ASC or DESC (default: DESC)

## Development

### File Structure

```
related-post/
├── related-post.php          # Main plugin file
├── readme.txt                # WordPress.org readme
├── README.md                 # This file
├── includes/
│   └── class-related-post-widget.php
├── assets/
│   └── css/
│       └── style.css
└── languages/                # Translation files
```

### Requirements

- WordPress 5.0 or higher
- PHP 7.2 or higher

## License

GPL v2 or later

## Credits

Developed for WordPress.org plugin repository submission.

