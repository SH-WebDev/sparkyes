# Spark Yes — WordPress Theme

## Contributors

- Roy Dela Torre ([@delatoreroy-pdm](https://github.com/delatoreroy-pdm))
- roy-dela-torre

---

## Description

Spark Yes is a modern, developer-focused WordPress theme built for flexibility and customization. It follows best practices, stays lean, and works well with popular plugins. Optimized for speed and SEO, it's a solid base for blogs, business sites, and portfolios.

**Features:**
- 🎨 **Tailwind CSS** - Modern utility-first CSS framework
- 🔧 **Advanced Custom Fields** ready
- 📱 **Responsive Design** - Mobile-first approach  
- 🚀 **Performance Optimized** - Fast loading times
- 🛠️ **Developer Friendly** - Clean, well-documented code
- ⚡ **SFTP Deployment** - Fast, automated deployment workflow

---

## Installation

1. Upload the `spark-yes` folder to `/wp-content/themes/`.
2. In WordPress: **Appearance → Themes**
3. Activate **Spark Yes**

---

## Development Setup

### Prerequisites
- Node.js installed
- VS Code with SFTP extension

### 1. Install Dependencies
```bash
npm install
```

### 2. Start Development
```bash
# Watch Tailwind CSS changes
npm run watch

# Or build once
npm run build
```

### 3. Deployment
See `DEPLOYMENT.md` for complete SFTP deployment guide.

**Quick Deploy:**
1. `Ctrl+Shift+P` → `SFTP: Upload Project`
2. Wait for upload completion

---

## File Structure

```
spark-yes/
├── assets/               # Images, fonts, static assets
├── functions/           # Modular PHP functions
├── inc/                # CSS and JavaScript files
│   ├── css/            # Compiled CSS files
│   └── js/             # JavaScript files
├── src/                # Source files
│   ├── input.css       # Tailwind source
│   └── output.css      # Compiled CSS
├── template/           # Reusable template parts
├── .vscode/            # VS Code configuration
├── functions.php       # Main theme functions
├── style.css          # Theme stylesheet (required)
└── DEPLOYMENT.md      # Deployment instructions
```

---

## Recommended Plugins

- **Advanced Custom Fields (ACF)** - Custom fields management
- **Advanced Contact Form 7** - Enhanced contact forms
- **CFDB7** - Contact Form 7 Database Addon
- **Contact Form 7 Redirection** - Form redirect handling
- **Custom Post Type UI** - Custom post types
- **Yoast SEO** - SEO optimization
- **Redirection** - URL redirect management
- **Better Search Replace** - Database search/replace

---

## Development Guidelines

### CSS Development
- Use Tailwind utility classes where possible
- Custom CSS goes in `src/input.css`
- Always run `npm run build` before deployment

### PHP Development
- Follow WordPress coding standards
- Use proper escaping functions (`esc_html`, `esc_url`, etc.)
- Add new functions to appropriate files in `/functions/`

### Template Development
- Use `get_template_part()` for reusable components
- Store reusable templates in `/template/` directory
- Follow WordPress template hierarchy

---

## Optimization Tips

- **Headings:** One `<h1>` per page; use semantic `<h2>`…`<h6>` for structure
- **Images:** Compress before upload, prefer WebP, keep under ~500KB, add descriptive alt text
- **Performance:** Use caching + CDN; keep plugins minimal
- **CSS:** Purge unused Tailwind classes in production
- **JavaScript:** Minimize and combine scripts where possible

---

## Template File Guidance

**Custom post type templates:**
- `single-{slug}.php` — single entry template
- `archive-{slug}.php` — archive template
- `page-{slug}.php` — custom page template

**Template parts:**
```php
// Load template part
get_template_part('template/cards', null, $data);

// Load image template
get_template_part('template/image', null, [
    'src' => $image_url,
    'alt' => $alt_text,
    'class' => $css_class
]);
```

**Inline SVG helper:**
```php
$svg_path = get_stylesheet_directory_uri() . '/assets/svg/';
echo file_get_contents($svg_path . 'icon.svg');
```

---

## Tailwind CSS

**Build Commands:**
```bash
# Development (watch mode)
npm run watch

# Production build
npm run build

# Manual build
npx tailwindcss -i ./src/input.css -o ./src/output.css --watch
```

**Custom Classes:**
Add custom styles to `src/input.css`:
```css
@import "tailwindcss";

.custom-button {
    @apply py-3 px-6 bg-blue-500 text-white rounded hover:bg-blue-600;
}
```

---

## Deployment

This theme uses **SFTP deployment** for fast, reliable updates.

### Quick Reference:
- **Deploy all changes:** `Ctrl+Shift+P` → `SFTP: Upload Project`
- **Deploy single file:** Right-click file → `Upload`
- **Auto-upload:** Enable in `.vscode/sftp.json` (staging only!)

### Complete Guide:
See `DEPLOYMENT.md` for detailed deployment instructions.

⚠️ **Important:** Never use auto-upload (`"uploadOnSave": true`) on production sites!

---

## Troubleshooting

### CSS Not Updating
1. Run `npm run build`
2. Clear browser cache
3. Check if `src/output.css` was updated

### SFTP Connection Issues
1. Verify SSH key path in `.vscode/sftp.json`
2. Test SSH connection manually
3. Check server accessibility on port 1988

### Theme Not Working
1. Check PHP error logs
2. Verify all required plugins are active
3. Ensure file permissions are correct (644 for files, 755 for directories)

---

## Version History

### 1.1.0
- Added SFTP deployment workflow
- Integrated Tailwind CSS build process
- Updated file structure and documentation
- Removed legacy Git deployment methods

### 1.0.0
- Initial release

---

## License

GPL v2 or later.

---

## Support

For support and questions:
1. Check `DEPLOYMENT.md` for deployment issues
2. Review this README for development guidelines
3. Contact the development team

---