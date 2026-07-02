<?php
/**
 * Navid Customizer settings added by Matcha Extra
 * 
 * @package Matcha_Extra
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Add extra customizer settings for Navid.
 */
function matcha_extra_navid_customize_register( $wp_customize ) {

    // ═══ ADVERTISEMENT BANNERS ═══════════════════════
    $wp_customize->add_section( 'navid_ads_section', array(
        'title'       => __( 'Advertisement Banners', 'navid' ),
        'priority'    => 38,
        'description' => __( 'Configure ad placements. Paste ad code (e.g., Google AdSense) or use an image banner with a link.', 'navid' ),
    ) );

    // --- Header Banner Ad ---
    $wp_customize->add_setting( 'navid_ad_header_enable', array( 'default' => false, 'sanitize_callback' => 'navid_sanitize_checkbox' ) );
    
    if ( class_exists( 'Navid_Toggle_Control' ) ) {
        $wp_customize->add_control( new Navid_Toggle_Control( $wp_customize, 'navid_ad_header_enable', array(
            'label'       => __( '── Header Banner Ad ──', 'navid' ),
            'description' => __( 'Displays a full-width banner below the header.', 'navid' ),
            'section'     => 'navid_ads_section',
        ) ) );
    }

    $wp_customize->add_setting( 'navid_ad_header_code', array( 'default' => '', 'sanitize_callback' => 'navid_sanitize_ad_code' ) );
    $wp_customize->add_control( 'navid_ad_header_code', array(
        'label'           => __( 'Ad Code (HTML/JS)', 'navid' ),
        'section'         => 'navid_ads_section',
        'type'            => 'textarea',
        'active_callback' => 'navid_is_ad_header_enabled',
    ) );

    $wp_customize->add_setting( 'navid_ad_header_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( 'navid_ad_header_image', array(
        'label'           => __( 'Or: Ad Image URL', 'navid' ),
        'description'     => __( 'Recommended size: 728×90px (Leaderboard).', 'navid' ),
        'section'         => 'navid_ads_section',
        'type'            => 'url',
        'active_callback' => 'navid_is_ad_header_enabled',
    ) );

    $wp_customize->add_setting( 'navid_ad_header_link', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( 'navid_ad_header_link', array(
        'label'           => __( 'Ad Link URL', 'navid' ),
        'section'         => 'navid_ads_section',
        'type'            => 'url',
        'active_callback' => 'navid_is_ad_header_enabled',
    ) );

    $wp_customize->add_setting( 'navid_ad_header_nofollow', array( 'default' => true, 'sanitize_callback' => 'navid_sanitize_checkbox' ) );
    if ( class_exists( 'Navid_Toggle_Control' ) ) {
        $wp_customize->add_control( new Navid_Toggle_Control( $wp_customize, 'navid_ad_header_nofollow', array(
            'label'           => __( 'Add nofollow to link', 'navid' ),
            'section'         => 'navid_ads_section',
            'active_callback' => 'navid_is_ad_header_enabled',
        ) ) );
    }

    // --- Before Post Content Ad ---
    $wp_customize->add_setting( 'navid_ad_before_enable', array( 'default' => false, 'sanitize_callback' => 'navid_sanitize_checkbox' ) );
    if ( class_exists( 'Navid_Toggle_Control' ) ) {
        $wp_customize->add_control( new Navid_Toggle_Control( $wp_customize, 'navid_ad_before_enable', array(
            'label'       => __( '── Before Post Content ──', 'navid' ),
            'description' => __( 'Displays an ad at the top of single posts.', 'navid' ),
            'section'     => 'navid_ads_section',
        ) ) );
    }

    $wp_customize->add_setting( 'navid_ad_before_code', array( 'default' => '', 'sanitize_callback' => 'navid_sanitize_ad_code' ) );
    $wp_customize->add_control( 'navid_ad_before_code', array(
        'label'           => __( 'Ad Code (HTML/JS)', 'navid' ),
        'section'         => 'navid_ads_section',
        'type'            => 'textarea',
        'active_callback' => 'navid_is_ad_before_enabled',
    ) );

    // --- After Post Content Ad ---
    $wp_customize->add_setting( 'navid_ad_after_enable', array( 'default' => false, 'sanitize_callback' => 'navid_sanitize_checkbox' ) );
    if ( class_exists( 'Navid_Toggle_Control' ) ) {
        $wp_customize->add_control( new Navid_Toggle_Control( $wp_customize, 'navid_ad_after_enable', array(
            'label'       => __( '── After Post Content ──', 'navid' ),
            'description' => __( 'Displays an ad below single post content.', 'navid' ),
            'section'     => 'navid_ads_section',
        ) ) );
    }

    $wp_customize->add_setting( 'navid_ad_after_code', array( 'default' => '', 'sanitize_callback' => 'navid_sanitize_ad_code' ) );
    $wp_customize->add_control( 'navid_ad_after_code', array(
        'label'           => __( 'Ad Code (HTML/JS)', 'navid' ),
        'section'         => 'navid_ads_section',
        'type'            => 'textarea',
        'active_callback' => 'navid_is_ad_after_enabled',
    ) );

}
add_action( 'customize_register', 'matcha_extra_navid_customize_register', 99 );
