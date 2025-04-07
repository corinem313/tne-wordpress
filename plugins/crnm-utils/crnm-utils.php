<?php
/**
 * Plugin Name: CRNM Utils
 * Plugin URI: https://example.com/crnm-utils
 * Description: A collection of useful utilities for WordPress backend, including user roles display.
 * Version: 1.0.0
 * Author: Corinem LLC
 * Author URI: https://corinem.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: crnm-utils
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

// Define plugin constants
define('CRNM_UTILS_VERSION', '1.0.0');
define('CRNM_UTILS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('CRNM_UTILS_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include required files
require_once CRNM_UTILS_PLUGIN_DIR . 'includes/class-crnm-utils.php';

// Initialize the plugin
function crnm_utils_init() {
    $plugin = new CRNM_Utils();
    $plugin->run();
}
crnm_utils_init(); 