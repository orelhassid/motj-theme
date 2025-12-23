# MOTJ Theme

A modern WordPress theme built with ACF blocks support, Tailwind CSS 3, and Laravel Mix for asset compilation.

## Features

- **Modern Development Workflow**: Laravel Mix with Tailwind CSS 3
- **ACF Block Support**: Custom blocks with JSON field group support
- **Responsive Design**: Mobile-first approach with Tailwind CSS
- **Modular Architecture**: Understrap-inspired file organization
- **Performance Optimized**: Lazy loading, optimized assets
- **Accessibility Ready**: WCAG compliant markup
- **SEO Friendly**: Semantic HTML structure
- **Alpine.js Integration**: Lightweight JavaScript framework

## Requirements

- WordPress 5.0+
- PHP 7.4+
- Node.js 14+
- NPM or Yarn
- Advanced Custom Fields (ACF) plugin

## Installation

1. **Download and Install Theme**
   ```bash
   cd wp-content/themes/
   # Upload theme files to motj folder
   ```

2. **Install Dependencies**
   ```bash
   cd motj
   npm install
   ```

3. **Build Assets**
   ```bash
   # Development build
   npm run dev

   # Production build
   npm run prod

   # Watch for changes
   npm run watch
   ```

4. **Activate Theme**
   - Go to WordPress Admin → Appearance → Themes
   - Activate "MOTJ Theme"

5. **Install Required Plugins**
   - Install and activate Advanced Custom Fields (ACF) plugin
   - The theme will show an admin notice if ACF is not installed

## Development

### Asset Compilation

The theme uses Laravel Mix for asset compilation:

- **CSS**: `assets/css/app.scss` → `assets/dist/css/app.css`
- **JavaScript**: `assets/js/app.js` → `assets/dist/js/app.js`

### Available Scripts

```bash
npm run dev          # Development build
npm run production   # Production build (minified)
npm run watch        # Watch for changes
npm run hot          # Hot module replacement
```

### File Structure

```
motj/
├── assets/
│   ├── css/
│   │   └── app.scss
│   ├── js/
│   │   └── app.js
│   └── dist/          # Compiled assets
├── inc/
│   ├── acf/
│   │   ├── acf-setup.php
│   │   ├── acf-blocks.php
│   │   └── acf-json.php
│   ├── setup.php
│   ├── enqueue.php
│   ├── template-tags.php
│   └── ...
├── template-parts/
│   ├── blocks/
│   │   ├── hero.php
│   │   ├── content-block.php
│   │   ├── cards.php
│   │   ├── cta.php
│   │   └── testimonials.php
│   ├── content.php
│   └── content-none.php
├── acf-json/          # ACF field groups
├── functions.php
├── style.css
├── index.php
├── header.php
├── footer.php
└── sidebar.php
```

## ACF Blocks

The theme includes several pre-built ACF blocks:

### Available Blocks

1. **Hero Section** - Full-width hero with background image
2. **Content Block** - Flexible content with text and image
3. **Cards** - Grid layout for features or services
4. **Call to Action** - Prominent CTA section
5. **Testimonials** - Customer testimonials display

### Creating Custom Blocks

1. Register the block in `inc/acf/acf-blocks.php`
2. Create the template in `template-parts/blocks/`
3. Add ACF fields through WordPress admin
4. Field groups are automatically saved to `acf-json/`

### Block Template Example

```php
<?php
// Block template: template-parts/blocks/my-block.php
$id = motj_theme_get_block_id( $block );
$classes = motj_theme_get_block_classes( $block );
$title = get_field('title');
?>

<section id="<?php echo esc_attr($id); ?>" class="<?php echo esc_attr($classes); ?>">
    <div class="container mx-auto px-4">
        <?php if ($title): ?>
            <h2 class="text-3xl font-bold"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>
    </div>
</section>
```

## Customization

### Colors

Customize the color palette in `tailwind.config.js`:

```javascript
theme: {
  extend: {
    colors: {
      primary: {
        // Your brand colors
      }
    }
  }
}
```

### Typography

Add custom fonts in `tailwind.config.js`:

```javascript
theme: {
  extend: {
    fontFamily: {
      sans: ['Your Font', 'sans-serif']
    }
  }
}
```

### Custom Styles

Add custom styles in `assets/css/app.scss`:

```scss
@layer components {
  .my-custom-component {
    @apply bg-primary-500 text-white p-4 rounded;
  }
}
```

## Theme Options

The theme includes ACF options pages for:

- **Theme Options** - General theme settings
- **Header Settings** - Header configuration
- **Footer Settings** - Footer configuration  
- **Social Media** - Social media links

Access via WordPress Admin → Theme Options

## Menus

The theme supports two menu locations:

1. **Primary Menu** - Main navigation
2. **Footer Menu** - Footer links

Configure via WordPress Admin → Appearance → Menus

## Widget Areas

Available widget areas:

- **Sidebar** - Main sidebar
- **Footer 1-4** - Four footer widget columns

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This theme is licensed under the GPL v2 or later.

## Support

For support and documentation, please visit [your-support-url].

## Changelog

### Version 1.0.0
- Initial release
- ACF blocks support
- Tailwind CSS 3 integration
- Laravel Mix build process
- Responsive design
- Accessibility features
