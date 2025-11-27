<?php
/**
 * Plugin Name: Podcast Slider Elementor Widget
 * Description: Elementor widget for a Podcast Celebrity Slider.
 * Version: 1.0
 * Author: Darwin
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define('PSE_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('PSE_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once PSE_PLUGIN_DIR . 'includes/class-podcast-slider-loader.php';

function pse_init_plugin() {
    $loader = new Podcast_Slider_Loader();
    $loader->init();
}
add_action('plugins_loaded', 'pse_init_plugin');
