<?php
/**
 * Pawfect Theme Integration
 *
 * @package Matcha_Extra
 * @since 1.0.0
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

// Different Themes.
$activate_theme_data = wp_get_theme(); // getting current theme data.
$activate_theme = $activate_theme_data->name;

// Customizer Sections.
require MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/customizer/matcha-extra-customizer.php';
require MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/customizer/matcha-extra-customizer-options.php';
require MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/customizer/matcha-extra-customizer-default.php';

// Wishlist Shortcode - Moved from theme to plugin (WordPress best practice)
require MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/wishlist-shortcode.php';

// Wishlist Database Functions - Database operations moved from theme to plugin
// per WordPress.org theme review requirements
require MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/wishlist-functions.php';

// Pawfect Demo Importer
require MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/class-pawfect-demo-importer.php';
Pawfect_Demo_Importer::init();

// Frontpage Sections.
if (!function_exists('matcha_extra_frontpage_sections')) :
    function matcha_extra_frontpage_sections() {
        if ( ( function_exists( 'pawfect_is_studio_active' ) && pawfect_is_studio_active() ) || ( 'studio-care' === get_theme_mod( 'pawfect_frontpage_layout', 'default' ) && apply_filters( 'pawfect_is_pro_active', false ) ) ) {
            return;
        }
        // Different Themes.
        $activate_theme_data = wp_get_theme(); // getting current theme data.
        $activate_theme = $activate_theme_data->name;

        // Get enabled sections in order from the Layout Manager (if theme provides it)
        if (class_exists('Helpers') && method_exists('Helpers', 'get_enabled_frontpage_sections')) {
            $enabled_sections = Helpers::get_enabled_frontpage_sections();
        } else {
            // Fallback default order if theme helper doesn't exist
            $enabled_sections = [
                'hero_slider', 'press_mentions', 'feature_highlight', 'why_choose',
                'portfolio', 'featured_collection', 'testimonial', 'mission',
                'pet_shop', 'promo_timer', 'crafted', 'blog', 'promo_banner',
                'instagram', 'detailed_services', 'woocommerce'
            ];
        }

        // Define sections with their template paths inside the plugin
        $sections_map = [
            'hero_slider' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-hero-slider.php',
            'press_mentions' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-press-mentions.php',
            'feature_highlight' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-feature-highlight.php',
            'why_choose' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-why-choose.php',
            'portfolio' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-portfolio.php',
            'featured_collection' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-featured-collection.php',
            'testimonial' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-testimonial.php',
            'mission' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-mission.php',
            'pet_shop' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-pet-shop.php',
            'promo_timer' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-promo-timer.php',
            'crafted' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-crafted.php',
            'blog' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-blog.php',
            'promo_banner' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-promo-banner.php',
            'instagram' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-instagram.php',
            'detailed_services' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-detailed-services.php',
            'woocommerce' => MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/front-page/matcha-extra-woocommerce.php',
        ];

        // Sections that have full-bleed hero slider or custom secondary backgrounds
        $no_bg_sections = array('hero_slider', 'press_mentions');
        $bg_counter = 0;

        // Loop through enabled sections and require them
        foreach ( $enabled_sections as $section_id ) {
            // First check if the theme has its own template part
            $theme_template = '';
            if ( class_exists( 'Helpers' ) && method_exists( 'Helpers', 'get_frontpage_sections_map' ) ) {
                $theme_map = Helpers::get_frontpage_sections_map();
                if ( isset( $theme_map[ $section_id ]['template'] ) ) {
                    $theme_template = locate_template( $theme_map[ $section_id ]['template'] . '.php' );
                }
            }

            $template_to_load = ( ! empty( $theme_template ) && file_exists( $theme_template ) )
                ? $theme_template
                : ( $sections_map[ $section_id ] ?? '' );

            if ( empty( $template_to_load ) || ! file_exists( $template_to_load ) ) {
                continue;
            }

            $is_no_bg = in_array( $section_id, $no_bg_sections );

            // Compute background class for current visible index
            if ( ! $is_no_bg ) {
                $bg_class = ( $bg_counter % 2 == 0 ) ? 'pawfect-section-bg-even' : 'pawfect-section-bg-odd';
                set_query_var( 'pawfect_section_bg', $bg_class );
            } else {
                set_query_var( 'pawfect_section_bg', '' ); // Reset for sections without alternating bg
            }

            // Buffer section execution to check if it actually outputs content
            ob_start();
            require $template_to_load;
            $output = ob_get_clean();

            if ( empty( trim( $output ) ) ) {
                continue; // Skip counter increment if section produced no output!
            }

            if ( ! $is_no_bg ) {
                $bg_counter++;
            }

            echo $output;
        }
    }
    // Hook into the theme's custom hook
    add_action('pawfect_frontpage_sections', 'matcha_extra_frontpage_sections');
    
    // Also keep the old hook for backwards compatibility with older theme versions
    add_action('matcha_extra_frontpage', 'matcha_extra_frontpage_sections');
endif;

// Hook into Pawfect theme's front-page loading system
if (!function_exists('matcha_extra_integrate_sections')) {
    function matcha_extra_integrate_sections() {
        // Enqueue companion styles and scripts
        add_action('wp_enqueue_scripts', 'matcha_extra_enqueue_assets');

        // Add companion-specific functionality without overriding theme templates
        // The plugin adds customizer options and enhances existing functionality
    }
    add_action('init', 'matcha_extra_integrate_sections');
}

// Enqueue companion assets
if (!function_exists('matcha_extra_enqueue_assets')) {
    function matcha_extra_enqueue_assets() {
        // Enqueue on front-page and singular posts/pages
        if (is_front_page() || is_singular()) {
            // Note: Swiper CSS/JS should be handled by the theme
            // The theme should enqueue Swiper if it's needed for the slider functionality

            // Enqueue companion styles after theme base style so theme rules win the cascade.
            wp_enqueue_style( 'matcha-extra-style', MATCHA_EXTRA_PLUGIN_URL . 'inc/pawfect/css/companion-style.css', array( 'pawfect-style' ), MATCHA_EXTRA_VERSION );
        }
    }
}

// Add admin notice for successful activation
if (!function_exists('matcha_extra_admin_notice')) {
    function matcha_extra_admin_notice() {
        if (get_transient('matcha_extra_activated_notice')) {
            ?>
            <div class="notice notice-success is-dismissible">
                <p>
                    <strong><?php esc_html_e('✨ Matcha Extra Activated!', 'matcha-extra'); ?></strong><br>
                    <?php esc_html_e('Enhanced front-page sections are now available in the Customizer. Go to', 'matcha-extra'); ?>
                    <a href="<?php echo esc_url(admin_url('customize.php')); ?>"><?php esc_html_e('Appearance → Customize', 'matcha-extra'); ?></a>
                    <?php esc_html_e('to access the new "Frontpage Sections" panel.', 'matcha-extra'); ?>
                </p>
            </div>
            <?php
            delete_transient('matcha_extra_activated_notice');
        }
    }
    add_action('admin_notices', 'matcha_extra_admin_notice');
}

