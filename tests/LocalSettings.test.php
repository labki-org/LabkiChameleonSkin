<?php
/**
 * LocalSettings configuration for LabkiChameleonSkin development testing.
 *
 * This file is mounted into the labki-platform container at:
 * /mw-config/LocalSettings.user.php
 *
 * The platform already loads Chameleon and Bootstrap via extensions.platform.php.
 * We configure Chameleon with our custom layout and styles.
 */

// Override server URL to use our port
$wgServer = 'http://localhost:8891';

// Use Chameleon as the default skin (already loaded by platform)
$wgDefaultSkin = 'chameleon';

// =============================================================================
// Chameleon Configuration
// =============================================================================

// Use our custom layout
$egChameleonLayoutFile = '/mw-user-skins/LabkiChameleonSkin/layouts/stickyhead_dark_mode.xml';

// Optional: External link styling
$egChameleonExternalLinkbeforeRecognized = false;

// =============================================================================
// Custom Styles
// =============================================================================

// Load custom CSS from our skin directory
$wgResourceModules['skin.labki-chameleon.custom'] = [
    'styles' => [ '/mw-user-skins/LabkiChameleonSkin/resources/dark_mode_sticky.css' ],
    'localBasePath' => '',
    'remoteBasePath' => '',
];

// Add our custom styles to every page
$wgHooks['BeforePageDisplay'][] = function ( OutputPage $out, Skin $skin ) {
    $out->addModuleStyles( [ 'skin.labki-chameleon.custom' ] );
};

// =============================================================================
// Development Settings
// =============================================================================

// Debug settings
$wgShowExceptionDetails = true;
$wgShowDBErrorBacktrace = true;

// Disable caching during development
$wgMainCacheType = CACHE_NONE;
$wgCachePages = false;

// Enable ResourceLoader debug mode for easier CSS/JS debugging
$wgResourceLoaderDebug = true;
