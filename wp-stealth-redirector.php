<?php
/**
 * Plugin Name: WP Stealth Redirector
 * Description: Professional link encryption with customizable bridge page.
 * Version: 1.2
 * Author: CasperdotID
 */

if (!defined('ABSPATH')) exit;

define('WPSR_PATH', plugin_dir_path(__FILE__));

require_once WPSR_PATH . 'includes/class-core.php';
require_once WPSR_PATH . 'includes/class-settings.php';
require_once WPSR_PATH . 'includes/class-template.php';

// Inisialisasi semua class
new WPSR_Core();
new WPSR_Settings();
new WPSR_Template();