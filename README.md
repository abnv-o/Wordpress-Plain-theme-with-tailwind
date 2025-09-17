# Plain WordPress Theme

A clean, minimal WordPress theme built with Tailwind CSS.

## Features

- Clean, modern design
- Fully responsive
- Tailwind CSS for styling
- Mobile-first approach
- SEO friendly
- Fast loading
- Customizable

## Installation

1. Upload the theme folder to `/wp-content/themes/`
2. Activate the theme through the 'Appearance' menu in WordPress
3. Customize through the WordPress Customizer

## Development

### Prerequisites

- Node.js
- npm

### Setup

1. Install dependencies:
```bash
npm install
```

2. Build CSS for development:
```bash
npm run build-css
```

3. Build CSS for production:
```bash
npm run build-css-prod
```

## Theme Structure

```
plain-wordpress-theme/
├── style.css          # Main stylesheet with Tailwind
├── functions.php      # Theme functions
├── index.php          # Main template
├── header.php         # Header template
├── footer.php         # Footer template
├── page.php           # Page template
├── single.php         # Single post template
├── front-page.php     # Front page template
├── 404.php            # 404 error template
├── search.php         # Search results template
├── sidebar.php        # Sidebar template
├── comments.php       # Comments template
├── searchform.php     # Search form template
├── js/
│   └── main.js        # Main JavaScript file
├── tailwind.config.js # Tailwind configuration
└── package.json       # Node.js dependencies
```

## Customization

The theme uses Tailwind CSS classes for styling. You can customize the design by:

1. Modifying the PHP templates
2. Adding custom CSS classes
3. Extending the Tailwind configuration
4. Using the WordPress Customizer

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## License

MIT License

## Support

For support, please open an issue on GitHub.
