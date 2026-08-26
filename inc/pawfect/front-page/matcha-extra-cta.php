<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

$activate_theme_data = wp_get_theme(); // getting current theme data.
$activate_theme = $activate_theme_data->name;

$pawfect_cta_enabled = get_theme_mod('pawfect_cta_enabled', true);
if ($pawfect_cta_enabled == true) :

    $pawfect_cta_title = get_theme_mod('pawfect_cta_title', __('Ready to Give Your Pet the Best?', 'matcha-extra'));
    $pawfect_cta_desc = get_theme_mod('pawfect_cta_desc', __('Join thousands of happy pet parents who trust us with their furry family members.', 'matcha-extra'));
    $pawfect_cta_button_text = get_theme_mod('pawfect_cta_button_text', __('Shop Now', 'matcha-extra'));
    $pawfect_cta_button_url = get_theme_mod('pawfect_cta_button_url', '#');

    ?>
    <!-- CTA Section -->
    <?php 
$bg_class = get_query_var('pawfect_section_bg', 'pawfect-section-bg-even');
$color_scheme = get_theme_mod('pawfect_theme_cta_section_color_scheme', 'pf-color-scheme-1'); /* pawfect_theme_color_scheme_injected */ 
?>
<section class="<?php echo esc_attr($color_scheme); ?> <?php echo esc_attr($bg_class); ?> pf-cta">
        <!-- Background Pattern -->
        <div class="pf-cta__bg">
            <svg style="width:100%; height:100%;" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="paw-pattern" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse">
                        <g fill="currentColor">
                            <circle cx="5" cy="5" r="1"/>
                            <circle cx="15" cy="5" r="1"/>
                            <circle cx="10" cy="10" r="1.5"/>
                            <ellipse cx="10" cy="15" rx="2" ry="1.5"/>
                        </g>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#paw-pattern)"/>
            </svg>
        </div>

        <div class="pf-cta__container pawfect-container">
            <div class="pf-cta__content-wrap">
                <?php if ($pawfect_cta_title) : ?>
                    <h2 class="pf-cta__title">
                        <?php echo wp_kses_post($pawfect_cta_title); ?>
                    </h2>
                <?php endif; ?>

                <?php if ($pawfect_cta_desc) : ?>
                    <p class="pf-cta__desc">
                        <?php echo wp_kses_post($pawfect_cta_desc); ?>
                    </p>
                <?php endif; ?>

                <?php if ($pawfect_cta_button_text) : ?>
                    <div class="pf-cta__actions">
                        <a href="<?php echo esc_url($pawfect_cta_button_url); ?>" 
                           class="pawfect-btn pawfect-btn-primary">
                            <?php echo esc_html($pawfect_cta_button_text); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php
endif;
?>
<!-- /CTA Section -->
<div class="pawfect-clearfix"></div>


