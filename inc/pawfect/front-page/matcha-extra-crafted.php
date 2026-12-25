<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
//if (!get_theme_mod('pawfect_crafted_disabled')) return;

$enabled = get_theme_mod('pawfect_crafted_enabled', true);
if (!$enabled) return;


$title       = get_theme_mod('pawfect_crafted_title', __( 'Crafted with Care', 'pawfect' ));
$subtitle    = get_theme_mod('pawfect_crafted_subtitle', __( 'Quality & Care', 'pawfect' ));
$desc        = get_theme_mod('pawfect_crafted_desc', __( 'We create products that make tails wag and whiskers wiggle...', 'pawfect' ));
$btn_text    = get_theme_mod('pawfect_crafted_button_text', __( 'Learn More', 'pawfect' ));
$btn_link    = get_theme_mod('pawfect_crafted_button_link', '#');
$btn_target  = get_theme_mod('pawfect_crafted_button_target', '_self');

// Get images with fallback for empty database values
$image_1     = get_theme_mod('pawfect_crafted_image_1', '');
$image_2     = get_theme_mod('pawfect_crafted_image_2', '');

// Use default images if database values are empty
if (empty($image_1)) {
    $image_1 = ( defined( 'PAWFECT_THEME_URL' ) ? PAWFECT_THEME_URL : get_template_directory_uri() ) . '/assets/images/placeholder-square.svg';
}
if (empty($image_2)) {
    $image_2 = ( defined( 'PAWFECT_THEME_URL' ) ? PAWFECT_THEME_URL : get_template_directory_uri() ) . '/assets/images/placeholder-square.svg';
}

$container   = get_theme_mod('pawfect_crafted_container', 'pawfect-container-narrow');
?>

<?php
$bg_class = get_query_var('pawfect_section_bg', 'pawfect-section-bg-even');
?>
<!-- Enhanced Crafted with Care Section -->
<?php 
$color_scheme = get_theme_mod('pawfect_theme_crafted_color_scheme', 'pf-color-scheme-1'); /* pawfect_theme_color_scheme_injected */ 
?>
<section class="<?php echo esc_attr($color_scheme); ?> pf-crafted <?php echo esc_attr($bg_class); ?>">

    <!-- Background Decorations -->
    <div class="pf-crafted__bg-decor">
        <div class="pf-crafted__blob pf-crafted__blob--1"></div>
        <div class="pf-crafted__blob pf-crafted__blob--2"></div>
    </div>

    <div class="<?php echo esc_attr($container); ?> pf-crafted__container pawfect-mx-auto pawfect-px-4 lg:pawfect-px-0">
        <div class="pf-crafted__grid">

            <!-- Enhanced Image Gallery -->
            <?php if ($image_1 && $image_2): ?>
                <div class="pf-crafted__image-col" data-aos="fade-right" data-aos-duration="800" data-aos-delay="100">

                    <!-- Background Glow Effect -->
                    <div class="pf-crafted__image-glow"></div>

                    <!-- Main Image -->
                    <div class="pf-crafted__image-main">
                        <img src="<?php echo esc_url($image_1); ?>"
                             alt="<?php esc_attr_e( 'Crafted with Care', 'pawfect' ); ?>">
                    </div>

                    <!-- Secondary Image -->
                    <div class="pf-crafted__image-secondary">
                        <img src="<?php echo esc_url($image_2); ?>"
                             alt="<?php esc_attr_e( 'Quality Craftsmanship', 'pawfect' ); ?>">
                    </div>

                </div>
            <?php endif; ?>

            <!-- Enhanced Content -->
            <div class="pf-crafted__content-col pawfect-crafted-heading">
                <!-- Consistent Section Badge -->
                <?php if ( ! empty( $subtitle ) && trim( $subtitle ) !== '' ) : ?>
                <div class="pf-crafted__badge">
                    <div class="pf-crafted__badge-line"></div>
                    <span class="pf-crafted__badge-text"><?php echo esc_html( trim(str_replace(['—', '-'], '', $subtitle)) ); ?></span>
                    <div class="pf-crafted__badge-line"></div>
                </div>
                <?php endif; ?>

                <!-- Title -->
                <h2 class="pf-crafted__title">
                    <?php echo esc_html($title); ?>
                </h2>

                <!-- Description -->
                <?php if (!empty($desc)) : ?>
                    <p class="pf-crafted__desc" <?php echo function_exists( 'pawfect_get_aos_attrs' ) ? pawfect_get_aos_attrs('fade-left', 600, 100) : ''; ?>>
                        <?php echo esc_html($desc); ?>
                    </p>
                <?php endif; ?>

                <!-- Button -->
                <?php if ($btn_text && $btn_link): ?>
                    <a href="<?php echo esc_url($btn_link); ?>" target="<?php echo esc_attr($btn_target); ?>"
                       class="pawfect-btn pf-btn pf-btn--primary"
                       <?php echo function_exists( 'pawfect_get_aos_attrs' ) ? pawfect_get_aos_attrs('fade-left', 600, 200) : ''; ?>>
                        <span><?php echo esc_html($btn_text); ?></span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
