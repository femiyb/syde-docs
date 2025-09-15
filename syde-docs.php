<?php
/**
 * Plugin Name: Syde Docs
 * Description: Minimal docs plugin for Syde. CPT + Sections taxonomy + Block Editor variation for listing docs.
 * Version: 0.1.0
 * Author: You
 * License: GPL-2.0+
 * Text Domain: syde-docs
 */

if (!defined('ABSPATH')) exit;

// Constants
define('SYDE_DOCS_VER', '0.1.0');
define('SYDE_DOCS_DIR', plugin_dir_path(__FILE__));
define('SYDE_DOCS_URL', plugin_dir_url(__FILE__));

// Includes
require_once SYDE_DOCS_DIR . 'includes/post-types.php';
require_once SYDE_DOCS_DIR . 'includes/meta.php';
require_once SYDE_DOCS_DIR . 'includes/assets.php';

// Activation: flush rewrites so /docs works immediately
register_activation_hook(__FILE__, function() {
	Syde_Docs_Post_Types::register();
	flush_rewrite_rules();
});

register_deactivation_hook(__FILE__, function() {
	flush_rewrite_rules();
});