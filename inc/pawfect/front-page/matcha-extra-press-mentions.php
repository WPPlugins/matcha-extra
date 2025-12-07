<?php
/**
 * Press Mentions Section
 *
 * @package Matcha_Extra
 * @since 1.0.0
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

$activate_theme_data = wp_get_theme();
$activate_theme = $activate_theme_data->name;

$pawfect_press_mentions_enabled = get_theme_mod('pawfect_press_mentions_enabled', true);
if ($pawfect_press_mentions_enabled == true) :
    // Load the original theme template part if it exists
    if (locate_template('template-parts/front-page/press-mentions.php')) {
        get_template_part('template-parts/front-page/press-mentions');
    }
endif;
?>
