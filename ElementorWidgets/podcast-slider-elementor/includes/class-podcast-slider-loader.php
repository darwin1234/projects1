<?php

if (!defined('ABSPATH')) exit;

class Podcast_Slider_Loader {

    public function init() {

        // Load front-end JS/CSS when Elementor is rendering
        add_action('elementor/frontend/after_enqueue_scripts', [$this, 'load_assets']);

        // Register widget
        add_action('elementor/widgets/register', [$this, 'register_widget']);
    }

    public function register_widget($widgets_manager) {
        require_once PSE_PLUGIN_DIR . 'includes/class-podcast-slider-widget.php';
        $widgets_manager->register(new \Podcast_Slider_Widget());
    }

    public function load_assets() {

        // jQuery (ensure loaded)
        wp_enqueue_script('jquery');

        // Slick CSS
        wp_enqueue_style(
            'slick-css',
            PSE_PLUGIN_URL . 'assets/slick/slick.css',
            [],
            '1.8.1'
        );

        wp_enqueue_style(
            'slick-theme-css',
            PSE_PLUGIN_URL . 'assets/slick/slick-theme.css',
            [],
            '1.8.1'
        );

        // Plugin CSS
        wp_enqueue_style(
            'pse-style',
            PSE_PLUGIN_URL . 'assets/css/style.css',
            [],
            time() // cache-bust
        );

        // Slick JS (DEPENDENCY: jquery)
        wp_enqueue_script(
            'slick-js',
            PSE_PLUGIN_URL . 'assets/slick/slick.min.js',
            ['jquery'],
            '1.8.1',
            true
        );

        // Plugin JS (DEPENDENCY: slick-js)
        wp_enqueue_script(
            'pse-slider-js',
            PSE_PLUGIN_URL . 'assets/js/slider.js',
            ['jquery', 'slick-js'],
            time(),
            true
        );
    }
}
