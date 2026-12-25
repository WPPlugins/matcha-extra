<?php
/**
 * Pawfect Free Demo Importer
 *
 * Registers the free "Pawfect Default" demo for One Click Demo Import (OCDI).
 *
 * @package Matcha_Extra
 * @since   1.2.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Pawfect_Demo_Importer {

    /**
     * Initialize hooks.
     */
    public static function init() {
        // Register free demo at default priority (10) for both modern and legacy hooks.
        add_filter( 'pt-ocdi/import_files', array( __CLASS__, 'register_free_demos' ), 10 );
        add_filter( 'ocdi/import_files', array( __CLASS__, 'register_free_demos' ), 10 );

        // After-import setup (menu assignment, homepage, etc.).
        add_action( 'pt-ocdi/after_import', array( __CLASS__, 'after_import_setup' ) );
        add_action( 'ocdi/after_import', array( __CLASS__, 'after_import_setup' ) );

        // Reset managed sidebars before importing widgets so re-imports never stack duplicates.
        add_action( 'pt-ocdi/before_widgets_import', array( __CLASS__, 'reset_sidebars_before_import' ) );
        add_action( 'ocdi/before_widgets_import', array( __CLASS__, 'reset_sidebars_before_import' ) );

        // Disable OCDI branding.
        add_filter( 'pt-ocdi/disable_pt_branding', '__return_true' );

        // Hide the default "Import Demo Data" menu under Appearance.
        add_filter( 'pt-ocdi/plugin_page_setup', array( __CLASS__, 'hide_ocdi_menu' ) );

        // Customize the OCDI intro text when accessed directly.
        add_filter( 'pt-ocdi/plugin_intro_text', array( __CLASS__, 'custom_intro_text' ) );

        // Auto-skip the "Before We Import" plugin recommendations step.
        add_action( 'admin_footer', array( __CLASS__, 'auto_skip_before_import' ) );

        // Hide the blank gap the empty menu_title leaves in the Appearance submenu.
        add_action( 'admin_head', array( __CLASS__, 'hide_ocdi_menu_gap_css' ) );
    }

    /**
     * Hide OCDI's default admin menu item.
     *
     * @param array $page_setup The default page setup args.
     * @return array Modified page setup.
     */
    public static function hide_ocdi_menu( $page_setup ) {
        $page_setup['menu_title'] = '';
        return $page_setup;
    }

    /**
     * Inject CSS to hide the blank space the empty menu_title leaves in the
     * Appearance submenu. Targets by href so the <li> is fully invisible.
     */
    public static function hide_ocdi_menu_gap_css() {
        ?>
        <style>
            #adminmenu a[href$="page=one-click-demo-import"],
            #adminmenu li:has(> a[href$="page=one-click-demo-import"]) {
                display: none !important;
            }
        </style>
        <?php
    }

    /**
     * Auto-skip the "Before We Import" plugin recommendations step.
     */
    public static function auto_skip_before_import() {
        $screen = get_current_screen();
        if ( ! $screen ) {
            return;
        }
        $ocdi_screen = 'appearance_page_one-click-demo-import';
        if ( $ocdi_screen !== $screen->id ) {
            return;
        }
        if ( empty( $_GET['step'] ) || 'import' !== sanitize_key( $_GET['step'] ) ) {
            return;
        }
        ?>
        <script>
        (function() {
            function skipStep() {
                var btn = document.querySelector('.js-ocdi-install-plugins-before-import');
                if ( btn ) {
                    btn.click();
                }
            }
            if ( document.readyState === 'loading' ) {
                document.addEventListener('DOMContentLoaded', skipStep);
            } else {
                skipStep();
            }
        })();
        </script>
        <?php
    }

    /**
     * Custom intro text if someone lands on the OCDI page directly.
     *
     * @param string $text Default intro text.
     * @return string
     */
    public static function custom_intro_text( $text ) {
        return '<div class="ocdi__intro-text" style="padding: 20px; background: #fff; border-left: 4px solid #F4A259; margin-bottom: 20px;">'
            . '<h2 style="margin-top: 0;">' . esc_html__( 'Pawfect Demo Import', 'matcha-extra' ) . '</h2>'
            . '<p>' . esc_html__( 'This import is powered by the Pawfect theme. For the best experience, use the Starter Sites tab in your Dashboard.', 'matcha-extra' ) . '</p>'
            . '<a href="' . esc_url( admin_url( 'themes.php?page=pawfect-dashboard&tab=starter-sites' ) ) . '" class="button button-primary" style="background: #F4A259; border-color: #e38d42;">'
            . esc_html__( '← Go to Pawfect Starter Sites', 'matcha-extra' ) . '</a>'
            . '</div>';
    }

    /**
     * Register the free demos for OCDI.
     *
     * @param array $demos Demos already registered by earlier hooks.
     * @return array
     */
    public static function register_free_demos( $demos = array() ) {
        $base_dir = MATCHA_EXTRA_PLUGIN_DIR . 'inc/pawfect/demos/';
        $base_url = MATCHA_EXTRA_PLUGIN_URL . 'inc/pawfect/demos/';

        $is_pro = apply_filters( 'pawfect_is_pro_active', false );
        $default_demo_name = $is_pro ? __( 'Pawfect Default (Full)', 'matcha-extra' ) : __( 'Pawfect Default (Light)', 'matcha-extra' );

        $demo_list = array(
            0 => array(
                'slug'        => 'pawfect-default',
                'name'        => $default_demo_name,
                'categories'  => array( 'Pet Shop', 'eCommerce' ),
                'notice'      => __( 'After you import this demo, please wait a few moments while the images are downloaded. We recommend running this on a fresh WordPress install.', 'matcha-extra' ),
                'preview_url' => 'https://pawfect.wpmatcha.com/',
            ),
        );

        foreach ( $demo_list as $index => $info ) {
            $demo_dir = $base_dir . $info['slug'] . '/';
            $demo_url = $base_url . $info['slug'] . '/';
            $content  = $demo_dir . 'content.xml';

            $entry = array(
                'import_file_name'         => $info['name'],
                'categories'               => $info['categories'],
                'import_preview_image_url' => $demo_url . 'preview.jpg',
                'import_notice'            => $info['notice'],
                'preview_url'              => $info['preview_url'],
            );

            // Only attach content file if it is a real export (> 1 KB).
            if ( file_exists( $content ) && filesize( $content ) > 1024 ) {
                $entry['local_import_file'] = $content;

                $widgets = $demo_dir . 'widgets.wie';
                if ( file_exists( $widgets ) && filesize( $widgets ) > 50 ) {
                    $entry['local_import_widget_file'] = $widgets;
                }

                $customizer = $demo_dir . 'customizer.dat';
                if ( file_exists( $customizer ) && filesize( $customizer ) > 10 ) {
                    $entry['local_import_customizer_file'] = $customizer;
                }
            }

            $demos[ $index ] = $entry;
        }

        return $demos;
    }

    /**
     * Clear Pawfect demo sidebars before OCDI imports widgets.wie so
     * existing default widgets (or prior imports) are never duplicated.
     *
     * @param array $selected_import Selected OCDI import config.
     */
    public static function reset_sidebars_before_import( $selected_import ) {
        $import_name = is_array( $selected_import ) && isset( $selected_import['import_file_name'] ) ? $selected_import['import_file_name'] : '';
        if ( ! empty( $import_name ) && false === stripos( $import_name, 'Pawfect Default' ) ) {
            return;
        }

        $sidebars = get_option( 'sidebars_widgets', array() );
        if ( ! is_array( $sidebars ) ) {
            return;
        }

        $managed_sidebars = array(
            'sidebar-1',
            'shop-sidebar',
            'footer-feature-1',
            'footer-feature-2',
            'footer-feature-3',
            'footer-feature-4',
            'footer-widget-1',
            'footer-widget-2',
            'footer-widget-3',
            'footer-widget-4',
            'footer-links-1',
            'footer-links-2',
            'footer-links-3',
            'footer-links-4',
        );

        $changed = false;
        foreach ( $managed_sidebars as $sidebar_id ) {
            if ( ! empty( $sidebars[ $sidebar_id ] ) ) {
                $sidebars[ $sidebar_id ] = array();
                $changed = true;
            }
        }

        if ( $changed ) {
            update_option( 'sidebars_widgets', $sidebars );
        }
    }

    /**
     * Run setup tasks after demo import completes.
     *
     * @param array $selected_import The selected import data.
     */
    public static function after_import_setup( $selected_import ) {
        $import_name = is_array( $selected_import ) && isset( $selected_import['import_file_name'] ) ? $selected_import['import_file_name'] : '';
        // Do not overwrite Pro demo imports with Free demo content/CDN URLs.
        if ( ! empty( $import_name ) && false === stripos( $import_name, 'Pawfect Default' ) ) {
            return;
        }

        // 1. Assign Primary Menu.
        $primary_menu = get_term_by( 'name', 'Menu 1', 'nav_menu' );
        if ( ! $primary_menu ) {
            $primary_menu = get_term_by( 'name', 'Menu1', 'nav_menu' );
        }
        if ( ! $primary_menu ) {
            $primary_menu = get_term_by( 'name', 'Main Menu', 'nav_menu' );
        }
        if ( ! $primary_menu ) {
            $primary_menu = get_term_by( 'name', 'Primary Menu', 'nav_menu' );
        }
        if ( ! $primary_menu ) {
            $all_menus = wp_get_nav_menus();
            if ( ! empty( $all_menus ) && is_array( $all_menus ) ) {
                $primary_menu = $all_menus[0];
            }
        }

        if ( $primary_menu ) {
            set_theme_mod( 'nav_menu_locations', array(
                'primary' => $primary_menu->term_id,
            ) );
        }

        // 2. Set Homepage and Blog page (avoid deprecated get_page_by_title()).
        $front_page = self::get_page_by_title_compat( 'Home' );
        $blog_page  = self::get_page_by_title_compat( 'Blog' );

        if ( $front_page && $blog_page ) {
            update_option( 'show_on_front', 'page' );
            update_option( 'page_on_front', $front_page->ID );
            update_option( 'page_for_posts', $blog_page->ID );
        } elseif ( $front_page ) {
            update_option( 'show_on_front', 'page' );
            update_option( 'page_on_front', $front_page->ID );
        }
        
        // 3. Inject high-res remote demo imagery from live CDN/server
        $demo_img_base = 'https://pawfect.wpmatcha.com/wp-content/themes/pawfect/assets/images';
        
        $slider_json = '[{"title":"Welcome to Pawfect","subtitle":"Everything Your Pet Needs","text":"Discover premium pet products and services designed to keep your furry friends happy and healthy.","button_text":"Shop Now","link":"#","image_url":"' . esc_url( $demo_img_base . '/hero-up.webp' ) . '","open_new_tab":"no"},{"title":"Premium Pet Care","subtitle":"Quality You Can Trust","text":"From nutritious food to comfortable accessories, we provide everything your pet deserves.","button_text":"Learn More","link":"#","image_url":"' . esc_url( $demo_img_base . '/hero.webp' ) . '","open_new_tab":"no"}]';
        set_theme_mod( 'pawfect_main_slider_content', $slider_json );
        
        $brands_json = '[{"image_url":"' . esc_url( $demo_img_base . '/brands/brand1.webp' ) . '","title":"TechCrunch","link":"#","open_new_tab":"yes","id":"customizer_repeater_press_001"},{"image_url":"' . esc_url( $demo_img_base . '/brands/brand2.webp' ) . '","title":"The Verge","link":"#","open_new_tab":"yes","id":"customizer_repeater_press_002"},{"image_url":"' . esc_url( $demo_img_base . '/brands/brand3.webp' ) . '","title":"Wired","link":"#","open_new_tab":"yes","id":"customizer_repeater_press_003"}]';
        set_theme_mod( 'pawfect_press_mentions_content', $brands_json );
        
        $testi_json = '[{"title":"Sarah Johnson","subtitle":"Dog Mom","text":"Pawfect has completely transformed how I shop for my golden retriever. The quality of their products is unmatched!","image_url":"' . esc_url( $demo_img_base . '/testimonial/client-1.webp' ) . '","designation":"Verified Buyer","id":"customizer_repeater_testimonial_001"},{"title":"Michael Chen","subtitle":"Cat Owner","text":"Amazing customer service and premium products. My cats are pampered with their new accessories. Worth every penny!","image_url":"' . esc_url( $demo_img_base . '/testimonial/client-2.webp' ) . '","designation":"Happy Customer","id":"customizer_repeater_testimonial_002"}]';
        set_theme_mod( 'pawfect_testimonial_content', $testi_json );
        
        $port_json = '[{"image_url":"' . esc_url( $demo_img_base . '/category/dog-collar.webp' ) . '","title":"Premium Leather Collar","subtitle":"Accessories","link":"#","open_new_tab":"no","id":"customizer_repeater_portfolio_001"},{"image_url":"' . esc_url( $demo_img_base . '/category/dog-bad.webp' ) . '","title":"Orthopedic Dog Bed","subtitle":"Comfort","link":"#","open_new_tab":"no","id":"customizer_repeater_portfolio_002"},{"image_url":"' . esc_url( $demo_img_base . '/category/dog-toy.webp' ) . '","title":"Interactive Toy Set","subtitle":"Playtime","link":"#","open_new_tab":"no","id":"customizer_repeater_portfolio_003"}]';
        set_theme_mod( 'pawfect_portfolio_content', $port_json );
        
        $why_json = '[{"title":"Premium Quality","subtitle":"Guaranteed","text":"We source only the best materials for your pets.","image_url":"' . esc_url( $demo_img_base . '/hero-up.webp' ) . '","icon_value":"fa-star","id":"customizer_repeater_why_001"},{"title":"Fast Shipping","subtitle":"Worldwide","text":"Get your products delivered quickly and safely.","image_url":"' . esc_url( $demo_img_base . '/hero-up.webp' ) . '","icon_value":"fa-truck","id":"customizer_repeater_why_002"},{"title":"Trusted by Thousands","subtitle":"Happy Pets","text":"Thousands of happy pet parents trust our products.","image_url":"' . esc_url( $demo_img_base . '/hero-up.webp' ) . '","icon_value":"fa-shield","id":"customizer_repeater_why_003"}]';
        // Note: Theme reads pawfect_service_content for Why Choose section.
        set_theme_mod( 'pawfect_service_content', $why_json );

        // Section Static Images
        set_theme_mod( 'pawfect_crafted_image_1', esc_url( $demo_img_base . '/pet-love.webp' ) );
        set_theme_mod( 'pawfect_crafted_image_2', esc_url( $demo_img_base . '/pet-love2.webp' ) );
        set_theme_mod( 'pawfect_mission_background_image', esc_url( $demo_img_base . '/shop-now3.webp' ) );
        set_theme_mod( 'pawfect_promo_timer_bg_image', esc_url( $demo_img_base . '/count-sale.webp' ) );
        set_theme_mod( 'pawfect_promo_banner_image', esc_url( $demo_img_base . '/shop-now3.webp' ) );
        
        // Ensure WooCommerce shop pages are correctly set if WooCommerce is active
        if ( class_exists( 'WooCommerce' ) ) {
            $shop_page = self::get_page_by_title_compat( 'Shop' );
            if ( $shop_page ) {
                update_option( 'woocommerce_shop_page_id', $shop_page->ID );
            }
            $cart_page = self::get_page_by_title_compat( 'Cart' );
            if ( $cart_page ) {
                update_option( 'woocommerce_cart_page_id', $cart_page->ID );
            }
            $checkout_page = self::get_page_by_title_compat( 'Checkout' );
            if ( $checkout_page ) {
                update_option( 'woocommerce_checkout_page_id', $checkout_page->ID );
            }
            $myaccount_page = self::get_page_by_title_compat( 'My account' );
            if ( $myaccount_page ) {
                update_option( 'woocommerce_myaccount_page_id', $myaccount_page->ID );
            }
        }
        
        // Clear caches so dynamic CSS and theme mods regenerate with the newly imported settings.
        delete_transient( 'pawfect_customizer_cache' );
        wp_cache_delete( 'pawfect_dynamic_css', 'pawfect' );
        wp_cache_delete( 'theme_mods_' . get_option( 'stylesheet' ), 'options' );
    }

    /**
     * Replacement for deprecated get_page_by_title() (WP 6.2+).
     *
     * @param string $title Page title.
     * @return WP_Post|null
     */
    private static function get_page_by_title_compat( $title ) {
        $query = new WP_Query(
            array(
                'post_type'              => 'page',
                'title'                  => $title,
                'post_status'            => 'publish',
                'posts_per_page'         => 1,
                'no_found_rows'          => true,
                'ignore_sticky_posts'    => true,
                'update_post_term_cache' => false,
                'update_post_meta_cache' => false,
            )
        );

        return ! empty( $query->posts[0] ) ? $query->posts[0] : null;
    }
}
