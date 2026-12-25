<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// Get all the settings from the Customizer
$is_enabled      = (bool) get_theme_mod('pawfect_mission_enabled', true);
$title           = get_theme_mod('pawfect_mission_title', __('Made with & Purpose', 'pawfect'));
$subtitle        = get_theme_mod('pawfect_mission_subtitle', __('Our Mission', 'pawfect'));
$desc            = get_theme_mod('pawfect_mission_desc', __('Every Pawfect product is ethically crafted for pets & planet.', 'pawfect'));
$btn_text        = get_theme_mod('pawfect_mission_button_text', __('Learn About Our Ethics', 'pawfect'));
$btn_url         = get_theme_mod('pawfect_mission_button_link', '#');
$btn_target      = get_theme_mod('pawfect_mission_button_target', '_self');
$container_class = get_theme_mod('pawfect_mission_width', 'pawfect-container'); // Container width setting

// Background settings
$bg_type         = get_theme_mod('pawfect_mission_background_type', 'image');
$bg_color        = get_theme_mod('pawfect_mission_background_color', '#1a202c');
$bg_image        = get_theme_mod('pawfect_mission_background_image', get_template_directory_uri() . '/assets/images/placeholder-wide.svg');
$video_url       = get_theme_mod('pawfect_mission_video_url', '');

// If the section is disabled, don't show anything.
if (!$is_enabled) {
    return;
}

// Enhanced section classes and styles based on background type
$section_classes = 'pf-mission';
$section_style   = '';
$overlay_opacity = 'pf-mission__overlay--opacity-50'; // Default overlay for readability

if ($bg_type === 'color') {
    $bg_class = get_query_var('pawfect_section_bg', 'pawfect-section-bg-even');
    $section_classes .= ' ' . $bg_class;
    $section_style = '';
} elseif ($bg_type === 'image' && !empty($bg_image)) {
    $section_style = 'background-image: url(' . esc_url($bg_image) . ');';
    $section_classes .= ' pf-mission__bg-img';
    $overlay_opacity = 'pf-mission__overlay--opacity-50';
} elseif ($bg_type === 'video' && !empty($video_url)) {
    $section_classes .= ' pf-mission__bg-black';
    $overlay_opacity = 'pf-mission__overlay--opacity-50';
}

?>

<!-- Enhanced Made with & Purpose Section -->
<?php 
$color_scheme = get_theme_mod('pawfect_theme_mission_color_scheme', 'pf-color-scheme-1'); 
?>
<section class="<?php echo esc_attr($color_scheme); ?> <?php echo esc_attr($section_classes); ?> pawfect-section-wrapper" style="<?php echo esc_attr($section_style); ?>">

    <!-- Background Decorations -->
    <div class="pf-mission__bg-effects">
        <div class="pf-mission__blob-1"></div>
        <div class="pf-mission__blob-2"></div>
    </div>

    <?php // Video Background
    if ($bg_type === 'video' && !empty($video_url)) : ?>
        <video autoplay muted loop playsinline class="pf-mission__video">
            <source src="<?php echo esc_url($video_url); ?>" type="video/mp4">
        </video>
    <?php endif; ?>

    <?php // Enhanced Background Overlay
    if (($bg_type === 'image' && !empty($bg_image)) || ($bg_type === 'video' && !empty($video_url))) : ?>
         <div class="pf-mission__overlay <?php echo esc_attr($overlay_opacity); ?>"></div>
    <?php else: ?>
         <div class="pf-mission__overlay <?php echo esc_attr($overlay_opacity); ?>"></div>
    <?php endif; ?>

    <!-- Enhanced Content Container -->
    <div class="pf-mission__inner <?php echo esc_attr($container_class); ?>">

        <!-- Mission Section Heading -->
        <div class="pf-mission__header pawfect-mission-heading">
            <!-- Consistent Section Badge -->
            <?php if ( ! empty( $subtitle ) && trim( $subtitle ) !== '' ) : ?>
            <div class="pf-mission__badge">
                <div class="pf-mission__badge-line"></div>
                <span class="pf-mission__badge-text"><?php echo esc_html( $subtitle ); ?></span>
                <div class="pf-mission__badge-line"></div>
            </div>
            <?php endif; ?>

            <!-- Consistent Title -->
            <h2 class="pf-mission__title">
                <?php echo wp_kses_post($title); ?>
            </h2>
        </div>

        <!-- Consistent Description -->
        <?php if (!empty($desc)) : ?>
            <p class="pf-mission__desc"
               <?php echo function_exists( 'pawfect_get_aos_attrs' ) ? pawfect_get_aos_attrs('fade-up', 600, 100) : ''; ?>>
                <?php echo wp_kses_post($desc); ?>
            </p>
        <?php endif; ?>

        <!-- Consistent Button -->
        <?php if (!empty($btn_text)) : ?>
            <a href="<?php echo esc_url($btn_url); ?>" target="<?php echo esc_attr($btn_target); ?>"
               class="pawfect-btn pawfect-btn-primary"
               <?php echo function_exists( 'pawfect_get_aos_attrs' ) ? pawfect_get_aos_attrs('fade-up', 600, 200) : ''; ?>>
                <span><?php echo esc_html($btn_text); ?></span>
                <svg class="pf-mission__btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        <?php endif; ?>

        <!-- Scroll Indicator -->
        <div class="pf-mission__scroll-icon-wrap">
            <svg class="pf-mission__scroll-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </div>
</section>
