<?php
/**
 * NewSum Theme — Matcha Extra Module
 *
 * Registers free demo importer and companion features for the NewSum theme.
 *
 * @package Matcha_Extra
 * @since   1.0.9
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load free demo importer.
require_once MATCHA_EXTRA_PLUGIN_DIR . 'inc/newsum/class-newsum-demo-importer.php';
NewSum_Demo_Importer::init();
