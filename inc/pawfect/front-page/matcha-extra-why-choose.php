<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Template Part: Enhanced Why Choose Section
 *
 * Features:
 * - Improved card design with hover effects
 * - Better icon handling and animations
 * - Enhanced responsive grid layout
 * - Modern visual styling
 */

// Get service settings from the Customizer
$pawfect_service_enabled = (bool) get_theme_mod('pawfect_service_area_enabled', true);
if (!$pawfect_service_enabled) {
    if (is_customize_preview()) {
        // Keep a hidden DOM anchor so toggling back ON restores the section live.
        echo '<section class="pf-why-choose pf-why-choose--preview-hidden" hidden aria-hidden="true"></section>';
    }
    return;
}

$pawfect_service_content = get_theme_mod('pawfect_service_content');
$pawfect_service_subtitle = get_theme_mod('pawfect_service_area_subtitle', __('Why Choose Us', 'pawfect'));
$pawfect_service_title = get_theme_mod('pawfect_service_area_title', __('Why Choose Pawfect?', 'pawfect'));
$pawfect_service_desc = get_theme_mod('pawfect_service_area_des', __('We create thoughtful, high-quality essentials that keep tails wagging — and hearts full.', 'pawfect'));
$pawfect_service_count = get_theme_mod('pawfect_service_count', array('slider' => 6));
$service_item_count = isset($pawfect_service_count['slider']) ? $pawfect_service_count['slider'] : 6;

// Determine grid column classes from customizer settings
$column_layout = get_theme_mod('pawfect_service_column_layout', 'col-md-4');
if ($column_layout === 'col-md-6' || $column_layout === '2') {
    $grid_cols_class = 'pf-why-choose__grid--cols-2';
} elseif ($column_layout === 'col-md-3' || $column_layout === '4') {
    $grid_cols_class = 'pf-why-choose__grid--cols-4';
} else {
    $grid_cols_class = 'pf-why-choose__grid--cols-3'; // 3 columns default
}

if (!function_exists('pawfect_sanitize_svg')) {
    function pawfect_sanitize_svg( $svg ) {
        $allowed_tags = [
            'svg' => [
                'xmlns' => true, 'width' => true, 'height' => true,
                'fill' => true, 'viewbox' => true, 'viewBox' => true, 'class' => true,
                'aria-hidden' => true, 'role' => true, 'focusable' => true,
                'style' => true, 'id' => true, 'data-*' => true, 'version' => true,
                'xmlns:xlink' => true, 'xml:space' => true,
            ],
            'path' => [
                'd' => true, 'fill' => true, 'stroke' => true,
                'stroke-width' => true, 'stroke-linecap' => true,
                'stroke-linejoin' => true, 'class' => true, 'id' => true,
                'opacity' => true, 'transform' => true, 'fill-rule' => true,
                'clip-rule' => true, 'stroke-dasharray' => true, 'stroke-dashoffset' => true,
            ],
            'g' => [
                'fill' => true, 'stroke' => true, 'class' => true, 'id' => true,
                'transform' => true, 'opacity' => true, 'stroke-width' => true,
            ],
            'circle' => [
                'cx' => true, 'cy' => true, 'r' => true, 'fill' => true,
                'stroke' => true, 'stroke-width' => true, 'class' => true,
                'opacity' => true, 'transform' => true,
            ],
            'ellipse' => [
                'cx' => true, 'cy' => true, 'rx' => true, 'ry' => true, 'fill' => true,
                'stroke' => true, 'stroke-width' => true, 'class' => true,
            ],
            'rect' => [
                'x' => true, 'y' => true, 'width' => true, 'height' => true,
                'fill' => true, 'stroke' => true, 'stroke-width' => true, 'class' => true,
                'rx' => true, 'ry' => true, 'opacity' => true, 'transform' => true,
            ],
            'line' => [
                'x1' => true, 'y1' => true, 'x2' => true, 'y2' => true,
                'stroke' => true, 'stroke-width' => true, 'class' => true,
                'opacity' => true, 'transform' => true,
            ],
            'polygon' => [
                'points' => true, 'fill' => true, 'stroke' => true,
                'stroke-width' => true, 'class' => true, 'opacity' => true, 'transform' => true,
            ],
            'polyline' => [
                'points' => true, 'fill' => true, 'stroke' => true,
                'stroke-width' => true, 'class' => true, 'opacity' => true, 'transform' => true,
            ],
            'text' => [
                'x' => true, 'y' => true, 'fill' => true, 'font-family' => true,
                'font-size' => true, 'font-weight' => true, 'text-anchor' => true,
            ],
            'defs' => [],
            'use' => ['href' => true, 'xlink:href' => true],
            'clipPath' => ['id' => true],
            'mask' => ['id' => true],
        ];

        $svg = trim($svg);
        if (empty($svg)) {
            return '';
        }
        return wp_kses( $svg, $allowed_tags );
    }
}

// Check if the service section is enabled and has content
if ($pawfect_service_enabled && !empty($pawfect_service_content)):
    $service_items = json_decode($pawfect_service_content, true);
    if (!is_array($service_items)) {
        $service_items = array();
    }
    $service_items = array_slice($service_items, 0, $service_item_count);
    $bg_class = get_query_var('pawfect_section_bg', 'pawfect-section-bg-even');
    $color_scheme = get_theme_mod('pawfect_theme_why_choose_color_scheme', 'pf-color-scheme-1');
    ?>
    <!-- Enhanced Why Choose Section -->
    <section class="<?php echo esc_attr($color_scheme); ?> pf-why-choose <?php echo esc_attr($bg_class); ?>">

        <!-- Background Decorations -->
        <div class="pf-why-choose__bg-elements">
            <div class="pf-why-choose__blob-1"></div>
            <div class="pf-why-choose__blob-2"></div>
        </div>

        <!-- Content Container -->
        <div class="pf-why-choose__inner pawfect-container">

            <!-- Enhanced Section Heading -->
            <div class="pf-why-choose__header">

                <!-- Section Badge -->
                <?php if ( ! empty( $pawfect_service_subtitle ) && trim( $pawfect_service_subtitle ) !== '' ) : ?>
                <div class="pf-why-choose__badge">
                    <div class="pf-why-choose__badge-line"></div>
                    <span class="pf-why-choose__badge-text"><?php echo esc_html( $pawfect_service_subtitle ); ?></span>
                    <div class="pf-why-choose__badge-line"></div>
                </div>
                <?php endif; ?>

                <!-- Main Title -->
                <?php if (!empty($pawfect_service_title)): ?>
                    <h2 class="pf-why-choose__title">
                        <?php echo esc_html($pawfect_service_title); ?>
                    </h2>
                <?php endif; ?>

                <!-- Description -->
                <?php if (!empty($pawfect_service_desc)): ?>
                    <p class="pf-why-choose__desc">
                        <?php echo esc_html($pawfect_service_desc); ?>
                    </p>
                <?php endif; ?>
            </div>

            <!-- Features Grid -->
            <div class="pf-why-choose__grid <?php echo esc_attr($grid_cols_class); ?>">
                <?php foreach ($service_items as $index => $item):
                    $title = !empty($item['title']) ? esc_html($item['title']) : '';
                    $text = !empty($item['text']) ? esc_html($item['text']) : '';
                    $icon = !empty($item['icon_value']) ? esc_attr($item['icon_value']) : '';
                    $image_url = !empty($item['image_url']) ? esc_url($item['image_url']) : '';
                    $svg_code = !empty($item['svg_code']) ? $item['svg_code'] : '';
                    $choice = !empty($item['choice']) ? esc_attr($item['choice']) : '';
                    $button_text = !empty($item['button_text']) ? esc_html($item['button_text']) : '';
                    $link = !empty($item['link']) ? esc_url($item['link']) : '#';
                    ?>

                    <!-- Premium Feature Card -->
                    <div class="pf-why-choose__card"
                         <?php echo function_exists( 'pawfect_get_aos_attrs' ) ? pawfect_get_aos_attrs('fade-up', 600, 400 + ($index * 150)) : ''; ?>>

                        <!-- Subtle Accent Line -->
                        <div class="pf-why-choose__card-top-line"></div>

                        <!-- Content Container -->
                        <div class="pf-why-choose__card-inner">
                            
                            <?php if ($choice !== 'customizer_repeater_none'): ?>
                            <!-- Icon Container -->
                            <div class="pf-why-choose__icon-wrap">
                                <div class="pf-why-choose__icon-box">
                                    <?php if ($choice === 'customizer_repeater_image' && !empty($image_url)): ?>
                                        <img src="<?php echo esc_url( $image_url ); ?>"
                                             alt="<?php echo esc_attr( $title ); ?>"
                                             class="pf-why-choose__icon-img">
                                    <?php elseif ($choice === 'customizer_repeater_icon' && !empty($icon)):
                                        // Normalize bare FontAwesome names (e.g. "fa-truck") saved by older versions.
                                        $icon_class = preg_match('/^(fa|fas|far|fab|fal|fad|fa-solid|fa-regular|fa-brands|ph)\s+/', $icon)
                                            ? $icon
                                            : (strpos($icon, 'fa-') === 0 ? 'fas ' . $icon : $icon);
                                        ?>
                                        <i class="<?php echo esc_attr($icon_class); ?>"></i>
                                    <?php elseif ($choice === 'customizer_repeater_svg' && !empty($svg_code)): ?>
                                        <div>
                                            <?php echo pawfect_sanitize_svg($svg_code); ?>
                                        </div>
                                    <?php else: ?>
                                        <!-- Minimal Default Icon -->
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Text Content -->
                            <div class="pf-why-choose__content">
                                <?php if ($title): ?>
                                    <h3 class="pf-why-choose__item-title">
                                        <?php echo esc_html( $title ); ?>
                                    </h3>
                                <?php endif; ?>

                                <?php if ($text): ?>
                                    <p class="pf-why-choose__item-desc">
                                        <?php echo esc_html( $text ); ?>
                                    </p>
                                <?php endif; ?>

                                <?php if ($button_text): ?>
                                    <a href="<?php echo esc_url($link); ?>" class="pf-why-choose__link">
                                        <span><?php echo esc_html($button_text); ?></span>
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                <?php endif; ?>
                            </div>

                            <?php if (!$button_text): ?>
                            <!-- Minimal Arrow Indicator -->
                            <div class="pf-why-choose__arrow">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div> <!-- End grid container -->
        </div>
    </section>
<?php endif; ?>
