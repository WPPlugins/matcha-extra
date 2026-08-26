<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$enabled = get_theme_mod('pawfect_promo_banner_enabled', true);
if (!$enabled) return;

$title = get_theme_mod('pawfect_promo_banner_title', __( 'SAVE UP TO 50%', 'pawfect' ));
$subtitle = get_theme_mod('pawfect_promo_banner_subtitle', __( 'Limited Offer', 'pawfect' ));
$desc = get_theme_mod('pawfect_promo_banner_description', get_theme_mod('pawfect_promo_banner_desc', __( 'Can’t wait to save? Shop our semi-annual sale now.', 'pawfect' )));
$btn_text = get_theme_mod('pawfect_promo_banner_button_text', get_theme_mod('pawfect_promo_banner_btn_text', __( 'SHOP NOW', 'pawfect' )));
$btn_link = get_theme_mod('pawfect_promo_banner_button_link', get_theme_mod('pawfect_promo_banner_btn_link', '#'));
$btn_page = get_theme_mod('pawfect_promo_banner_button_page', '');
if ( ! empty( $btn_page ) ) {
    $page_link = get_permalink( absint( $btn_page ) );
    if ( $page_link ) {
        $btn_link = $page_link;
    }
}
$btn_target = get_theme_mod('pawfect_promo_banner_button_target', get_theme_mod('pawfect_promo_banner_btn_target', '_self'));

$img_raw = get_theme_mod('pawfect_promo_banner_image', get_theme_mod('pawfect_promo_banner_img', ''));
if (!empty($img_raw)) {
    if (is_numeric($img_raw)) {
        $img = wp_get_attachment_image_url($img_raw, 'full');
    } else {
        $img = $img_raw;
    }
} else {
    $img = get_template_directory_uri() . '/assets/images/banner-discount.webp';
}

$marquee_enabled = get_theme_mod('pawfect_promo_banner_marquee_enable', true);
$marquee_text = get_theme_mod('pawfect_promo_banner_marquee_text', __( '🐾 FREE SHIPPING ON ORDERS OVER $50 • 100% SATISFACTION GUARANTEE • SAVE UP TO 50% OFF TODAY • FAST EXPRESS DELIVERY 🐾', 'pawfect' ));
$marquee_speed_setting = get_theme_mod('pawfect_promo_banner_marquee_speed');
if (is_array($marquee_speed_setting) && isset($marquee_speed_setting['slider']) && is_numeric($marquee_speed_setting['slider']) && $marquee_speed_setting['slider'] > 0) {
    $marquee_speed = (int) $marquee_speed_setting['slider'];
} elseif (is_numeric($marquee_speed_setting) && $marquee_speed_setting > 0) {
    $marquee_speed = (int) $marquee_speed_setting;
} else {
    $marquee_speed = 25;
}
?>

<!-- Enhanced Get 20% Off Section -->
<?php 
$color_scheme = get_theme_mod('pawfect_theme_promo_banner_color_scheme', 'pf-color-scheme-1');
$bg_class = get_query_var('pawfect_section_bg', 'pawfect-section-bg-even');
?>
<section class="<?php echo esc_attr($color_scheme); ?> pf-promo-banner pawfect-promo-banner <?php echo esc_attr($bg_class); ?>">

    <!-- Section Background Effects -->
    <div class="pf-promo-banner__bg-effects">
        <div class="pf-promo-banner__blob-1"></div>
        <div class="pf-promo-banner__blob-2"></div>
    </div>

    <?php $container = get_theme_mod('pawfect_promo_banner_container', 'pawfect-container'); ?>
    <div class="pf-promo-banner__container <?php echo esc_attr($container); ?>">
        <div class="pf-promo-banner__card">

            <!-- Enhanced Image Side -->
            <?php if ($img): ?>
                <div class="pf-promo-banner__img-wrap">
                    <img src="<?php echo esc_url($img); ?>"
                         alt="<?php echo esc_attr($title); ?>"
                         class="pf-promo-banner__img">

                    <!-- Subtle Image Overlay -->
                    <div class="pf-promo-banner__img-overlay"></div>

                    <!-- Running Marquee Ticker Strip inside Banner Image -->
                    <div class="pf-promo-marquee pf-promo-marquee--image" style="--pf-marquee-speed: <?php echo esc_attr($marquee_speed); ?>s;<?php if (!$marquee_enabled || empty($marquee_text)) echo ' display: none;'; ?>">
                        <div class="pf-promo-marquee__track">
                            <div class="pf-promo-marquee__content">
                                <span><?php echo esc_html($marquee_text); ?></span>
                                <span><?php echo esc_html($marquee_text); ?></span>
                                <span><?php echo esc_html($marquee_text); ?></span>
                                <span><?php echo esc_html($marquee_text); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Enhanced Text Content -->
            <div class="pf-promo-banner__content pawfect-promo-banner-heading">

                <!-- Consistent Section Badge -->
                <div class="pf-promo-banner__badge" <?php if ( empty( $subtitle ) || trim( $subtitle ) === '' ) echo 'style="display:none;"'; ?>>
                    <div class="pf-promo-banner__badge-line"></div>
                    <span class="pf-promo-banner__badge-text"><?php echo esc_html( $subtitle ); ?></span>
                    <div class="pf-promo-banner__badge-line"></div>
                </div>

                <!-- Consistent Title -->
                <h2 class="pf-promo-banner__title pawfect-promo-banner-title" <?php if ( empty( $title ) || trim( $title ) === '' ) echo 'style="display:none;"'; ?>>
                    <?php echo esc_html($title); ?>
                </h2>

                <!-- Consistent Description -->
                <p class="pf-promo-banner__desc pawfect-promo-banner-subtitle" <?php if ( empty( $desc ) || trim( $desc ) === '' ) echo 'style="display:none;"'; ?>>
                    <?php echo esc_html($desc); ?>
                </p>

                <!-- Consistent Button -->
                <a href="<?php echo esc_url($btn_link); ?>" target="<?php echo esc_attr($btn_target); ?>" class="pawfect-btn pf-btn pf-btn--primary" <?php if ( empty( $btn_text ) || trim( $btn_text ) === '' ) echo 'style="display:none;"'; ?>>
                    <span><?php echo esc_html($btn_text); ?></span>
                </a>
            </div>
        </div>
    </div>
</section>
