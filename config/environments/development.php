<?php

/**
 * Configuration overrides for WP_ENV === 'development'
 */

use Roots\WPConfig\Config;

use function Env\env;

Config::define('SAVEQUERIES', true);
Config::define('WP_DEBUG', true);
// Meldingen naar web/app/debug.log in plaats van op de pagina: plugins als Yoast geven op PHP 8.5 deprecations die de layout verschuiven.
Config::define('WP_DEBUG_DISPLAY', false);
Config::define('WP_DEBUG_LOG', env('WP_DEBUG_LOG') ?? true);
Config::define('WP_DISABLE_FATAL_ERROR_HANDLER', true);
Config::define('SCRIPT_DEBUG', true);
Config::define('DISALLOW_INDEXING', true);

ini_set('display_errors', '0');

// Enable plugin and theme updates and installation from the admin
Config::define('DISALLOW_FILE_MODS', false);

// Local Live Link (*.localsite.io): de site op het adres van de tunnel tonen,
// anders verwijzen CSS, scripts en afbeeldingen naar limetree.local en laden ze niet.
$tunnel = $_SERVER['HTTP_X_ORIGINAL_HOST'] ?? '';
if (preg_match('/^[a-z0-9-]+\.localsite\.io$/', $tunnel)) {
    $home = 'https://' . $tunnel;
    $_SERVER['HTTP_HOST'] = $tunnel; // anders stuurt WordPress steeds door naar het tunneladres
    Config::define('WP_HOME', $home);
    Config::define('WP_SITEURL', $home . '/wp');
    Config::define('WP_CONTENT_URL', $home . Config::get('CONTENT_DIR'));
}
