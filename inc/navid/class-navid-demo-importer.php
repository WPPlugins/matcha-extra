<?php
/**
 * Navid Free Demo Importer
 *
 * Registers the free "Navid Default" demo for One Click Demo Import (OCDI).
 * When matcha-pro is active, it overrides this at priority 20 with the full demo set.
 *
 * @package Matcha_Extra
 * @since   1.1.0
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Navid_Demo_Importer {

    /**
     * Initialize hooks.
     */
    public static function init() {
        // Register free demo at default priority (10).
        // When matcha-pro is active, it overrides at priority 20 with the full demo set.
        add_filter( 'pt-ocdi/import_files', array( __CLASS__, 'register_free_demos' ), 10 );

        // After-import setup (menu assignment, homepage, etc.).
        add_action( 'pt-ocdi/after_import', array( __CLASS__, 'after_import_setup' ) );

        // Disable OCDI branding.
        add_filter( 'pt-ocdi/disable_pt_branding', '__return_true' );

        // Hide the default "Import Demo Data" menu under Appearance.
        // We use our own Starter Sites UI in the Navid Dashboard instead.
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
     * The import functionality still works via direct URL from our dashboard.
     *
     * @param array $page_setup The default page setup args.
     * @return array Modified page setup.
     */
    public static function hide_ocdi_menu( $page_setup ) {
        // Keep parent_slug as 'themes.php' so WordPress properly registers and
        // grants access to the OCDI page. Setting a non-existent parent causes
        // the "not allowed" error. We hide it from the menu by removing the title.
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
     * When OCDI loads the step=import page, this JS immediately clicks
     * "Continue &amp; Import" so users never see the plugin suggestions screen.
     */
    public static function auto_skip_before_import() {
        // Only run on the OCDI page at the step=import step.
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
            // Auto-click OCDI's "Continue & Import" button to skip the plugin
            // recommendations screen. The class name is confirmed from OCDI's template.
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
        return '<div class="ocdi__intro-text" style="padding: 20px; background: #fff; border-left: 4px solid #728c69; margin-bottom: 20px;">'
            . '<h2 style="margin-top: 0;">' . esc_html__( 'Navid Demo Import', 'matcha-extra' ) . '</h2>'
            . '<p>' . esc_html__( 'This import is powered by the Navid theme. For the best experience, use the Starter Sites tab in the Navid Dashboard.', 'matcha-extra' ) . '</p>'
            . '<a href="' . esc_url( admin_url( 'themes.php?page=navid-dashboard&tab=starter-sites' ) ) . '" class="button button-primary" style="background: #728c69; border-color: #617a59;">'
            . esc_html__( '← Go to Navid Starter Sites', 'matcha-extra' ) . '</a>'
            . '</div>';
    }

    /**
     * Register the free demos for OCDI.
     * Standard (Default) and Classic Newspaper (Tribune) are free.
     * Pro demos (Magazine, News, Bento) are registered by matcha-pro at priority 20.
     *
     * @param array $demos Demos already registered by earlier hooks.
     * @return array
     */
    public static function register_free_demos( $demos = array() ) {
        $base_dir = MATCHA_EXTRA_PLUGIN_DIR . 'inc/navid/demos/';
        $base_url = MATCHA_EXTRA_PLUGIN_URL . 'inc/navid/demos/';

        // IMPORTANT: demos must be registered at fixed array indices (0, 1, …)
        // so that OCDI's ?import=N URLs always resolve correctly.
        // Skipping a slot creates an array gap → "Undefined array key N" PHP warning.
        // Demos without valid content.xml are registered as placeholders; OCDI
        // shows "No import files specified" without crashing.

        $demo_list = array(
            0 => array(
                'slug'        => 'navid-default',
                'name'        => __( 'Standard (Default)', 'matcha-extra' ),
                'categories'  => array( 'Magazine' ),
                'notice'      => __( 'After you import this demo, please wait a few moments while the images are downloaded. We recommend running this on a fresh WordPress install.', 'matcha-extra' ),
                'preview_url' => 'https://navid.wpmatcha.com/',
            ),
            1 => array(
                'slug'        => 'navid-newspaper',
                'name'        => __( 'Classic Newspaper (Tribune)', 'matcha-extra' ),
                'categories'  => array( 'Magazine', 'Editorial' ),
                'notice'      => __( 'This imports the Classic Newspaper (Tribune) editorial layout.', 'matcha-extra' ),
                'preview_url' => 'https://navid.wpmatcha.com/newspaper/',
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
            // Without a local_import_file OCDI shows "No import files specified"
            // but does NOT throw a PHP warning — the demo slot is still reserved.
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

            // Assign at the fixed index — never use $demos[] as that would shift
            // indices if earlier demos were skipped.
            $demos[ $index ] = $entry;
        }

        return $demos;
    }



    /**
     * Run setup tasks after demo import completes.
     *
     * @param array $selected_import The selected import data.
     */
    public static function after_import_setup( $selected_import ) {
        // If matcha-pro handled this, bail to avoid double-processing.
        // 1. Assign Primary Menu.
        $primary_menu = get_term_by( 'name', 'Main Menu', 'nav_menu' );
        if ( ! $primary_menu ) {
            $primary_menu = get_term_by( 'name', 'Primary Menu', 'nav_menu' );
        }

        if ( $primary_menu ) {
            set_theme_mod( 'nav_menu_locations', array(
                'primary' => $primary_menu->term_id,
            ) );
        }

        // 2. Set Homepage and Blog page.
        $front_page = get_page_by_title( 'Home' );
        $blog_page  = get_page_by_title( 'Blog' );

        if ( $front_page && $blog_page ) {
            update_option( 'show_on_front', 'page' );
            update_option( 'page_on_front', $front_page->ID );
            update_option( 'page_for_posts', $blog_page->ID );
        } elseif ( $front_page ) {
            update_option( 'show_on_front', 'page' );
            update_option( 'page_on_front', $front_page->ID );
        }

        // 3. Apply layout overrides based on which demo was selected.
        $import_name = isset( $selected_import['import_file_name'] ) ? $selected_import['import_file_name'] : '';

        if ( 'Classic Newspaper (Tribune)' === $import_name ) {
            set_theme_mod( 'navid_hero_layout', 'newspaper' );
            set_theme_mod( 'navid_feed_layout', 'newspaper' );
            set_theme_mod( 'navid_archive_sidebar', 'right' );
        }
    }
}
