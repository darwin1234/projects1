<?php
/**
 * Plugin Name: Darwin Podcast Hero Widget
 * Description: Custom Elementor widget for the podcast hero section.
 * Version: 1.1
 * Author: Darwin
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function darwin_register_elementor_widget( $widgets_manager ) {

    require_once plugin_dir_path(__FILE__) . 'widget-podcast-hero.php';

    $widgets_manager->register( new \Darwin_Podcast_Hero_Widget() );
}
add_action( 'elementor/widgets/register', 'darwin_register_elementor_widget' );

function darwin_add_elementor_category( $elements_manager ) {
    $elements_manager->add_category(
        'darwin-category',
        [
            'title' => 'Darwin Widgets',
            'icon'  => 'fa fa-plug'
        ]
    );
}
add_action( 'elementor/elements/categories_registered', 'darwin_add_elementor_category' );
