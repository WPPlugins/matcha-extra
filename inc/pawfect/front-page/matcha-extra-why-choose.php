<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

$activate_theme_data = wp_get_theme();
$activate_theme = $activate_theme_data->name;

$pawfect_why_choose_disabled = get_theme_mod('pawfect_why_choose_disabled', false);
if ($pawfect_why_choose_disabled == false) :
    // Load the original theme template part if it exists
    if (locate_template('template-parts/front-page/why-choose.php')) {
        get_template_part('template-parts/front-page/why-choose');
    }
endif;
?>
