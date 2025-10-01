<?php

/**
 * Plugin Name: Gb One
 * Plugin URI: https://example.com/
 * Description: A Gutenberg starter plugin
 * Version: 1.0.0
 * Author: Hasan
 * Author URI: https://yourwebsite.com/
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: plugin-textdomain
 * Domain Path: /languages
 */

// Exit if accessed directly.

namespace Hasan\GbOne;


if (!defined('ABSPATH')) {
    exit;
}


if (!class_exists(GbOne::class) && is_readable(__DIR__ . '/vendor/autoload.php')) {

    require_once __DIR__ . 'vendor/autoload.php';
}


class_exists(GbOne::class) && GbOne::instance()->init();
