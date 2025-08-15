# SSP Multi-Show Manager

[![CI](https://github.com/kdevnel/ssp-multi-show-manager/actions/workflows/ci.yml/badge.svg?branch=main)](https://github.com/kdevnel/ssp-multi-show-manager/actions/workflows/ci.yml)
[![PHP](https://img.shields.io/badge/PHP-8.0%2B-blue.svg)](https://www.php.net/)
[![License: GPL v2+](https://img.shields.io/badge/License-GPL%20v2%2B-blue.svg)](https://www.gnu.org/licenses/gpl-2.0.html)

Multi-show management and subcategory support for [Seriously Simple Podcasting](https://wordpress.org/plugins/seriously-simple-podcasting/).

## Features

- **Per-show feed validation** quick links in the admin area
- **Subcategory selector** for podcast episodes
- **Multiple show management** with dynamic feed settings
- **WordPress 5.8+ compatibility** with support through WP 6.5
- **Fully namespaced**, modular codebase for extension

## Requirements

- PHP 8.0 or higher
- WordPress 5.8 or higher
- [Seriously Simple Podcasting](https://wordpress.org/plugins/seriously-simple-podcasting/) plugin

## Installation

### For Users

1. Make sure **Seriously Simple Podcasting** is installed and active
2. Upload the `ssp-multi-show-manager` folder to the `/wp-content/plugins/` directory
3. Activate the plugin through the 'Plugins' menu in WordPress
4. Navigate to **Multi-Show** in the admin menu to configure your shows

### For Developers

```bash
# Clone the repository
git clone https://github.com/kdevnel/ssp-multi-show-manager.git
cd ssp-multi-show-manager

# Install dependencies
composer install
```

## Development

This plugin follows WordPress coding standards and modern PHP practices.

### Code Structure

- `admin/` - Admin-specific functionality
- `includes/` - Core plugin functionality
- `templates/` - Template files for front-end display
- `templates/partials/` - Reusable template parts

### Namespaces

- `SSPMS\` - Core functionality
- `SSPMS\Admin\` - Admin interfaces
- `SSPMS\Meta\` - Metadata handling

### Quality Assurance

Run these commands to ensure code quality:

```bash
# Check coding standards
composer cs

# Run static analysis
composer phpstan
```

### Continuous Integration

This project uses GitHub Actions for CI/CD:

- PHP syntax checking
- Coding standards verification
- Static analysis with PHPStan
- Automated build process for distribution

## License

This project is licensed under the GPL v2 or later - see the [LICENSE](https://www.gnu.org/licenses/gpl-2.0.html) file for details.

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## Credits

- Developed by [Kyle Nel](https://devnel.com)
- Built for [Seriously Simple Podcasting](https://wordpress.org/plugins/seriously-simple-podcasting/)
