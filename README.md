# LabkiChameleonSkin

A customization package for the [Chameleon](https://github.com/ProfessionalWiki/chameleon) MediaWiki skin, providing Labki-specific layouts and styling.

## Overview

This is **not** a standalone MediaWiki skin. Instead, it's a configuration package that customizes the Chameleon skin with:

- Custom XML layout (`layouts/default.xml`)
- Custom CSS styles (`resources/custom.css`)
- Development environment using labki-platform

## Requirements

- [labki-platform](https://github.com/labki-org/labki-platform) Docker image (includes Chameleon + Bootstrap)

## Development Setup

### Quick Start

1. **Start the development environment**:
   ```bash
   docker compose up -d
   ```

2. **Access the wiki**:
   Open [http://localhost:8891](http://localhost:8891)

3. **Login**:
   - Username: `Admin`
   - Password: `dockerpass`

### Development Workflow

Changes to these files are reflected immediately (just refresh the page):

- `layouts/default.xml` - Page layout structure
- `resources/custom.css` - Custom styles

### Reset the Environment

```bash
docker compose down -v
docker compose up -d
```

## Project Structure

```
LabkiChameleonSkin/
├── layouts/
│   └── default.xml           # Chameleon XML layout
├── resources/
│   ├── custom.css            # Custom CSS (loaded via LocalSettings)
│   └── skin.less             # LESS variables (for future use)
├── tests/
│   └── LocalSettings.test.php   # Development configuration
├── docker-compose.yml        # Development environment
├── .gitignore
└── README.md

# Future/Optional (not currently used):
├── skin.json                 # MediaWiki skin manifest
├── src/
│   └── SkinLabkiChameleon.php   # Skin class (for child skin approach)
└── i18n/
    └── en.json               # Translations
```

## Customization

### Layout (`layouts/default.xml`)

The layout file controls the page structure using Chameleon's XML component system. Available components include:

- `NavbarHorizontal` - Top navigation bar
- `Logo` - Site logo
- `Menu` - Navigation menus
- `SearchBar` - Search functionality
- `PersonalTools` - User menu
- `NavMenu` - Sidebar navigation
- `MainContent` - Page content
- `FooterInfo`, `FooterPlaces`, `FooterIcons` - Footer sections

See the [Chameleon components documentation](https://github.com/ProfessionalWiki/chameleon/blob/master/docs/components.md) for all options.

### Styles (`resources/custom.css`)

Add custom CSS to override or extend Chameleon's Bootstrap styling. The CSS is loaded via a ResourceLoader module defined in `LocalSettings.test.php`.

### Chameleon Variables

You can customize Chameleon/Bootstrap via SCSS variables in `LocalSettings.php`:

```php
$egChameleonThemeFile = '/path/to/custom-variables.scss';
```

## Production Deployment

To use this customization in a production Labki instance:

1. Clone this repo into your `mw-user-skins/` directory
2. Add to your `LocalSettings.user.php`:

```php
// Use Chameleon with Labki customizations
$wgDefaultSkin = 'chameleon';
$egChameleonLayoutFile = '/mw-user-skins/LabkiChameleonSkin/layouts/default.xml';

// Load custom styles
$wgResourceModules['skin.labki-chameleon.custom'] = [
    'styles' => [ '/mw-user-skins/LabkiChameleonSkin/resources/custom.css' ],
    'localBasePath' => '',
    'remoteBasePath' => '',
];
$wgHooks['BeforePageDisplay'][] = function ( OutputPage $out, Skin $skin ) {
    $out->addModuleStyles( [ 'skin.labki-chameleon.custom' ] );
};
```

## Future: Child Skin Approach

The `skin.json` and `src/` directory contain scaffolding for creating a proper MediaWiki child skin that extends Chameleon. This approach would allow:

- Registering as a separate skin in MediaWiki
- PHP-level customizations
- Tighter integration with MediaWiki's skin system

This is not currently used but preserved for future development if needed.

## License

GPL-3.0-or-later
