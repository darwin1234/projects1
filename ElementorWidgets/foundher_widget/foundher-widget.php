<?php
/**
 * Plugin Name: FoundHer Invitation Widget
 * Description: Custom Elementor widget for the FoundHer podcast invitation.
 * Version: 1.0
 * Author: Darwin
 */
if ( ! defined( 'ABSPATH' ) ) exit;
function foundher_register_widget( $widgets_manager ) {
    require_once( __DIR__ . '/widgets/class-foundher-invite-widget.php' );
    $widgets_manager->register( new \FoundHer_Invite_Widget() );
}
add_action( 'elementor/widgets/register', 'foundher_register_widget' );
function foundher_register_category( $elements_manager ) {
    $elements_manager->add_category(
        'foundher-category',
        [
            'title' => __( 'FoundHer Widgets', 'foundher' ),
            'icon'  => 'fa fa-podcast',
        ]
    );
}
add_action( 'elementor/elements/categories_registered', 'foundher_register_category' );
