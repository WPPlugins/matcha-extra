<?php
/**
 * NewSum Free Demo Importer
 *
 * Registers the free "NewSum Tech (Default Bento)" and "Classic Broadsheet (The Tribune)"
 * demos for One Click Demo Import (OCDI). When newsum-pro is active, it adds pro demos.
 *
 * @package Matcha_Extra
 * @since   1.0.9
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NewSum_Demo_Importer {

	/**
	 * Initialize hooks.
	 */
	public static function init() {
		// Register free demos at default priority (10).
		add_filter( 'pt-ocdi/import_files', array( __CLASS__, 'register_free_demos' ), 10 );

		// After-import setup (menu assignment, homepage, etc.).
		add_action( 'pt-ocdi/after_import', array( __CLASS__, 'after_import_setup' ) );

		// Disable OCDI default branding.
		add_filter( 'pt-ocdi/disable_pt_branding', '__return_true' );

		// Hide the default "Import Demo Data" menu under Appearance.
		add_filter( 'pt-ocdi/plugin_page_setup', array( __CLASS__, 'hide_ocdi_menu' ) );

		// Customize the OCDI intro text if accessed directly.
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
	 * Inject CSS to hide the blank space the empty menu_title leaves in the Appearance submenu.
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
	 * Auto-skip the "Before We Import" plugin recommendations step in OCDI.
	 */
	public static function auto_skip_before_import() {
		$screen = get_current_screen();
		if ( ! $screen || 'appearance_page_one-click-demo-import' !== $screen->id ) {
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
		return '<div class="ocdi__intro-text" style="padding: 20px; background: #fff; border-left: 4px solid #728c69; margin-bottom: 20px;">'
			. '<h2 style="margin-top: 0;">' . esc_html__( 'NewSum Demo Import', 'matcha-extra' ) . '</h2>'
			. '<p>' . esc_html__( 'This import is powered by the NewSum theme. For the best experience, use the Starter Sites tab in the NewSum Dashboard.', 'matcha-extra' ) . '</p>'
			. '<a href="' . esc_url( admin_url( 'themes.php?page=newsum-dashboard&tab=starter-sites' ) ) . '" class="button button-primary" style="background: #728c69; border-color: #617a59;">'
			. esc_html__( '← Go to NewSum Starter Sites', 'matcha-extra' ) . '</a>'
			. '</div>';
	}

	/**
	 * Register the free demos for OCDI.
	 * Index 0: NewSum Tech (Default Bento)
	 * Index 1: Classic Broadsheet (The Tribune)
	 *
	 * @param array $demos Demos already registered by earlier hooks.
	 * @return array
	 */
	public static function register_free_demos( $demos = array() ) {
		$base_dir = MATCHA_EXTRA_PLUGIN_DIR . 'inc/newsum/demos/';
		$base_url = MATCHA_EXTRA_PLUGIN_URL . 'inc/newsum/demos/';

		$demo_list = array(
			0 => array(
				'slug'        => 'newsum-default',
				'name'        => __( 'NewSum Tech (Default Bento)', 'matcha-extra' ),
				'categories'  => array( 'Technology', 'Magazine' ),
				'notice'      => __( 'Free Lite Edition: Imports the high-tech bento grid layout and demo posts. Advanced widgets and pro features unlock with NewSum Pro.', 'matcha-extra' ),
				'preview_url' => 'https://newsum.wpmatcha.com/',
			),
			1 => array(
				'slug'        => 'newsum-newspaper',
				'name'        => __( 'Classic Broadsheet (The Tribune)', 'matcha-extra' ),
				'categories'  => array( 'Broadsheet', 'News' ),
				'notice'      => __( 'Free Lite Edition: Imports the authoritative broadsheet newspaper layout and demo posts. Full ad management and pro widgets unlock with NewSum Pro.', 'matcha-extra' ),
				'preview_url' => 'https://newsum.wpmatcha.com/newspaper/',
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

			if ( file_exists( $content ) && filesize( $content ) > 1024 ) {
				$entry['local_import_file'] = $content;

				$widgets = $demo_dir . 'widgets.wie';
				if ( file_exists( $widgets ) && filesize( $widgets ) > 30 ) {
					$entry['local_import_widget_file'] = $widgets;
				}

				$customizer = $demo_dir . 'customizer.dat';
				if ( file_exists( $customizer ) && filesize( $customizer ) > 10 ) {
					$entry['local_import_customizer_file'] = $customizer;
				}
			}

			// Store at fixed index matching NewSum dashboard expectations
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
		// 1. Assign "Primary Menu" and "Drawer Menu"
		$primary_menu = get_term_by( 'name', 'Main Menu', 'nav_menu' );
		if ( ! $primary_menu ) {
			$primary_menu = get_term_by( 'name', 'Primary Menu', 'nav_menu' );
		}

		if ( $primary_menu ) {
			set_theme_mod( 'nav_menu_locations', array(
				'menu-1'      => $primary_menu->term_id,
				'drawer-menu' => $primary_menu->term_id,
			) );
		}

		// 2. Set Homepage and Blog page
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

		// 3. Set layout overrides based on selected demo
		if ( isset( $selected_import['import_file_name'] ) ) {
			if ( false !== strpos( $selected_import['import_file_name'], 'Broadsheet' ) ) {
				set_theme_mod( 'newsum_hero_layout', 'newspaper' );
			}
		}
	}
}
