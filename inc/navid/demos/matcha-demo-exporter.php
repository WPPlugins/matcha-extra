<?php
/**
 * Plugin Name: Matcha Demo Exporter
 * Description: One-click export of demo content (XML + Widgets + Customizer) for OCDI import packs. Drop into mu-plugins on your demo site.
 * Version: 1.0.0
 * Author: WPMatcha
 *
 * Usage: Go to Tools → Export Demo Pack in WP admin.
 * After exporting, remove this file from mu-plugins.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Matcha_Demo_Exporter {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_menu' ) );
        add_action( 'admin_init', array( $this, 'handle_export' ) );
    }

    /**
     * Add the export page under Tools.
     */
    public function add_menu() {
        add_management_page(
            'Export Demo Pack',
            'Export Demo Pack',
            'export',
            'matcha-demo-export',
            array( $this, 'render_page' )
        );
    }

    /**
     * Render the export page.
     */
    public function render_page() {
        ?>
        <div class="wrap">
            <h1>Export Demo Pack</h1>
            <p>This will generate a ZIP file containing:</p>
            <ol>
                <li><strong>content.xml</strong> — Full WordPress export (posts, pages, menus, media, etc.)</li>
                <li><strong>widgets.wie</strong> — All widget configurations</li>
                <li><strong>customizer.dat</strong> — All Customizer theme_mod settings</li>
            </ol>
            <p>The exported ZIP is ready to drop into your OCDI demo directory.</p>

            <form method="post">
                <?php wp_nonce_field( 'matcha_demo_export', '_matcha_export_nonce' ); ?>
                <p>
                    <label for="demo_name"><strong>Demo Name (for filename):</strong></label><br>
                    <input type="text" name="demo_name" id="demo_name" value="navid-default" class="regular-text" placeholder="e.g. navid-default" />
                </p>
                <p class="submit">
                    <input type="submit" name="matcha_export_demo" class="button button-primary button-hero" value="📦 Export Demo Pack (.zip)" />
                </p>
            </form>

            <hr>
            <p><em>Tip: Run this on each demo variation (default, minimal, dark, lifestyle) by switching themes/customizer settings first, then exporting.</em></p>
        </div>
        <?php
    }

    /**
     * Handle the export request.
     */
    public function handle_export() {
        if ( ! isset( $_POST['matcha_export_demo'] ) ) {
            return;
        }

        check_admin_referer( 'matcha_demo_export', '_matcha_export_nonce' );

        if ( ! current_user_can( 'export' ) ) {
            wp_die( 'Permission denied.' );
        }

        $demo_name = isset( $_POST['demo_name'] ) ? sanitize_file_name( $_POST['demo_name'] ) : 'navid-default';
        $upload_dir = wp_upload_dir();
        $export_dir = trailingslashit( $upload_dir['basedir'] ) . 'demo-export-' . $demo_name;

        // Create temp directory.
        if ( ! file_exists( $export_dir ) ) {
            wp_mkdir_p( $export_dir );
        }

        // 1. Export content.xml (WordPress native export).
        $xml_file = $export_dir . '/content.xml';
        $this->export_content_xml( $xml_file );

        // 2. Export widgets.wie.
        $wie_file = $export_dir . '/widgets.wie';
        $this->export_widgets( $wie_file );

        // 3. Export customizer.dat.
        $dat_file = $export_dir . '/customizer.dat';
        $this->export_customizer( $dat_file );

        // 4. Create ZIP.
        $zip_path = $upload_dir['basedir'] . '/' . $demo_name . '-demo-pack.zip';
        $this->create_zip( $export_dir, $zip_path, $demo_name );

        // 5. Cleanup temp directory.
        $this->recursive_delete( $export_dir );

        // 6. Serve the ZIP for download.
        if ( file_exists( $zip_path ) ) {
            header( 'Content-Type: application/zip' );
            header( 'Content-Disposition: attachment; filename="' . $demo_name . '-demo-pack.zip"' );
            header( 'Content-Length: ' . filesize( $zip_path ) );
            header( 'Pragma: no-cache' );
            header( 'Expires: 0' );
            readfile( $zip_path );
            unlink( $zip_path );
            exit;
        }
    }

    /**
     * Export WordPress content as WXR XML.
     */
    private function export_content_xml( $file_path ) {
        // Load the WordPress export API.
        require_once ABSPATH . 'wp-admin/includes/export.php';

        // Capture output.
        ob_start();
        export_wp( array(
            'content' => 'all',
        ) );
        $xml = ob_get_clean();

        file_put_contents( $file_path, $xml );
    }

    /**
     * Export all widget instances in WIE format.
     */
    private function export_widgets( $file_path ) {
        global $wp_registered_sidebars;

        $sidebars_widgets = wp_get_sidebars_widgets();
        $data             = array();

        foreach ( $sidebars_widgets as $sidebar_id => $widgets ) {
            if ( 'wp_inactive_widgets' === $sidebar_id || empty( $widgets ) ) {
                continue;
            }

            // Skip if sidebar isn't registered.
            if ( ! isset( $wp_registered_sidebars[ $sidebar_id ] ) ) {
                continue;
            }

            $data[ $sidebar_id ] = array();

            foreach ( $widgets as $widget_instance_id ) {
                // Parse widget ID: "widget_name-instance_number".
                $id_base       = preg_replace( '/-[0-9]+$/', '', $widget_instance_id );
                $instance_num  = (int) str_replace( $id_base . '-', '', $widget_instance_id );
                $all_instances = get_option( 'widget_' . $id_base, array() );

                if ( isset( $all_instances[ $instance_num ] ) ) {
                    $data[ $sidebar_id ][] = array(
                        'id_base'  => $id_base,
                        'instance' => $all_instances[ $instance_num ],
                    );
                }
            }
        }

        // WIE format: JSON array of sidebar objects.
        file_put_contents( $file_path, wp_json_encode( $data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE ) );
    }

    /**
     * Export Customizer settings as serialized PHP array.
     */
    private function export_customizer( $file_path ) {
        $theme_slug = get_option( 'stylesheet' );
        $mods       = get_theme_mods();

        if ( empty( $mods ) ) {
            $mods = array();
        }

        // Remove transient/internal keys.
        unset( $mods[0] );

        $data = array(
            'template' => $theme_slug,
            'mods'     => $mods,
            'options'  => array(),
        );

        // Include some common options that Customizer Export/Import plugins typically save.
        $option_keys = array(
            'blogname',
            'blogdescription',
            'show_on_front',
            'page_on_front',
            'page_for_posts',
        );

        foreach ( $option_keys as $key ) {
            $data['options'][ $key ] = get_option( $key );
        }

        file_put_contents( $file_path, serialize( $data ) );
    }

    /**
     * Create a ZIP archive from a directory.
     */
    private function create_zip( $source_dir, $zip_path, $demo_name ) {
        if ( ! class_exists( 'ZipArchive' ) ) {
            // Fallback: just copy files without zipping.
            return;
        }

        $zip = new ZipArchive();
        if ( $zip->open( $zip_path, ZipArchive::CREATE | ZipArchive::OVERWRITE ) !== true ) {
            return;
        }

        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator( $source_dir, RecursiveDirectoryIterator::SKIP_DOTS ),
            RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ( $files as $file ) {
            if ( ! $file->isDir() ) {
                $relative_path = $demo_name . '/' . basename( $file );
                $zip->addFile( $file->getRealPath(), $relative_path );
            }
        }

        $zip->close();
    }

    /**
     * Recursively delete a directory.
     */
    private function recursive_delete( $dir ) {
        if ( ! is_dir( $dir ) ) {
            return;
        }

        $items = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator( $dir, RecursiveDirectoryIterator::SKIP_DOTS ),
            RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ( $items as $item ) {
            if ( $item->isDir() ) {
                rmdir( $item->getRealPath() );
            } else {
                unlink( $item->getRealPath() );
            }
        }

        rmdir( $dir );
    }
}

new Matcha_Demo_Exporter();
