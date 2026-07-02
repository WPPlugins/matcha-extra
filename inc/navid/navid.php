<?php
/**
 * Navid Theme — Matcha Extra Module
 *
 * Registers companion widgets and free demo importer for the Navid theme.
 *
 * @package Matcha_Extra
 * @since   1.1.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Load widget files.
require MATCHA_EXTRA_PLUGIN_DIR . 'inc/navid/widgets/class-navid-author-profile-widget.php';
require MATCHA_EXTRA_PLUGIN_DIR . 'inc/navid/widgets/class-navid-trending-now-widget.php';

// Load free demo importer.
require MATCHA_EXTRA_PLUGIN_DIR . 'inc/navid/class-navid-demo-importer.php';
Navid_Demo_Importer::init();

// Load extra Customizer settings (Ad Banners, etc.)
require MATCHA_EXTRA_PLUGIN_DIR . 'inc/navid/class-navid-customizer.php';

/**
 * Register Navid companion widgets.
 */
function matcha_extra_navid_widgets_init() {
    register_widget( 'Navid_Author_Profile_Widget' );
    register_widget( 'Navid_Trending_Now_Widget' );
}
add_action( 'widgets_init', 'matcha_extra_navid_widgets_init' );

