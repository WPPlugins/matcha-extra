<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Template Part: Enhanced Category Highlights Section
 */

// Section toggle
if (! (bool) get_theme_mod('pawfect_portfolio_enabled', true)) { return; }

// Enhanced settings
$container_class = get_theme_mod('pawfect_portfolio_container_size', 'pawfect-container');
$subtitle = get_theme_mod('pawfect_project_area_title', __( 'Shop by Category', 'pawfect' ));
$heading = get_theme_mod('pawfect_portfolio_heading', __( 'Tailor Your Pet Experience', 'pawfect' ));
$description = get_theme_mod('pawfect_portfolio_description', __( 'Discover our curated collections designed specifically for your furry friends', 'pawfect' ));
$bg_color = get_theme_mod('pawfect_portfolio_bg_color', '#ffffff');
$column_layout = get_theme_mod('pawfect_portfolio_homepage1_column_layout', 4);
$button_text = get_theme_mod('pawfect_portfolio_button_text', __( 'Book Now', 'pawfect' ));

// Responsive column classes
switch ((int) $column_layout) {
    case 1:
        $column_classes = 'pf-portfolio__grid--cols-1';
        break;
    case 2:
        $column_classes = 'pf-portfolio__grid--cols-2';
        break;
    case 3:
        $column_classes = 'pf-portfolio__grid--cols-3';
        break;
    case 4:
        $column_classes = 'pf-portfolio__grid--cols-4';
        break;
    case 5:
        $column_classes = 'pf-portfolio__grid--cols-5';
        break;
    default:
        $column_classes = 'pf-portfolio__grid--cols-4';
        break;
}

// Item count limit (Free/unlicensed version: max 4, Pro: unlimited)
$is_pro = apply_filters( 'pawfect_is_pro_active', false );
$limit = $is_pro ? 999 : 4;

// Repeater data
$raw = get_theme_mod('pawfect_portfolio_content');
$categories = [];

if (!empty($raw)) {
    $decoded = json_decode($raw);
    if (is_array($decoded)) {
        $categories = $is_pro ? $decoded : array_slice($decoded, 0, $limit);
    }
}
?>

<?php if (!empty($categories)): ?>
    <?php
    $bg_class = get_query_var('pawfect_section_bg', 'pawfect-section-bg-even');
    $color_scheme = get_theme_mod('pawfect_theme_portfolio_color_scheme', 'pf-color-scheme-1');
    ?>
    <section class="<?php echo esc_attr($color_scheme); ?> pf-portfolio <?php echo esc_attr($bg_class); ?>">
        <div class="<?php echo esc_attr($container_class); ?>">
            <div class="pf-portfolio__header">
                <!-- Minimal Section Badge -->
                <?php if ( ! empty( $subtitle ) && trim( $subtitle ) !== '' ) : ?>
                <div class="pf-portfolio__badge">
                    <div class="pf-portfolio__badge-line"></div>
                    <span class="pf-portfolio__badge-text"><?php echo esc_html( $subtitle ); ?></span>
                    <div class="pf-portfolio__badge-line"></div>
                </div>
                <?php endif; ?>

                <?php if ( ! empty( $heading ) ) : ?>
                <h2 class="pf-portfolio__title">
                    <?php echo esc_html($heading); ?>
                </h2>
                <?php endif; ?>

                <?php if ( ! empty( $description ) && trim( $description ) !== '' ) : ?>
                    <p class="pf-portfolio__desc">
                        <?php echo esc_html($description); ?>
                    </p>
                <?php endif; ?>
            </div>

            <div class="pf-portfolio__grid <?php echo esc_attr($column_classes); ?>">
            <?php
                $default_images = array(
                    ( defined( 'PAWFECT_THEME_URL' ) ? PAWFECT_THEME_URL : get_template_directory_uri() ) . '/assets/images/placeholder-square.svg',
                    ( defined( 'PAWFECT_THEME_URL' ) ? PAWFECT_THEME_URL : get_template_directory_uri() ) . '/assets/images/placeholder-square.svg',
                    ( defined( 'PAWFECT_THEME_URL' ) ? PAWFECT_THEME_URL : get_template_directory_uri() ) . '/assets/images/placeholder-square.svg',
                    ( defined( 'PAWFECT_THEME_URL' ) ? PAWFECT_THEME_URL : get_template_directory_uri() ) . '/assets/images/placeholder-square.svg',
                );
                
                foreach ($categories as $index => $item):
                    $title = $item->title ?? '';
                    $image = $item->image_url ?? '';
                    
                    // Check if image URL is valid (must end with image extension)
                    $valid_extensions = array('.jpg', '.jpeg', '.png', '.gif', '.webp', '.svg');
                    $has_valid_extension = false;
                    if (!empty($image)) {
                        $image_lower = strtolower($image);
                        foreach ($valid_extensions as $ext) {
                            if (substr($image_lower, -strlen($ext)) === $ext) {
                                $has_valid_extension = true;
                                break;
                            }
                        }
                    }
                    
                    // Use default image if URL is empty or doesn't have valid image extension
                    if (empty($image) || !$has_valid_extension) {
                        $image = $default_images[$index % count($default_images)];
                    }
                    
                    $link = $item->link ?? '#';
                    if (!empty($item->page)) {
                        $page_link = get_permalink(absint($item->page));
                        if ($page_link) {
                            $link = esc_url($page_link);
                        }
                    }
                    $desc = $item->text ?? '';
                    $item_btn_text = !empty($item->button_text) ? $item->button_text : (!empty($button_text) ? $button_text : __('Book Now', 'pawfect'));
                    ?>
                    <!-- Enhanced Category Card -->
                    <div class="pf-portfolio__card"
                         style="animation-delay: <?php echo absint( $index * 150 ); ?>ms;">

                        <!-- Subtle Background Glow Effect -->
                        <div class="pf-portfolio__card-glow"></div>

                        <a href="<?php echo esc_url($link); ?>" class="pf-portfolio__link">
                            <!-- Category Image -->
                            <div class="pf-portfolio__img-wrap">
                                <?php if ($image): ?>
                                    <img src="<?php echo esc_url($image); ?>"
                                         alt="<?php echo esc_attr($title); ?>"
                                         class="pf-portfolio__img">
                                <?php else: ?>
                                    <!-- Fallback placeholder -->
                                    <div class="pf-portfolio__fallback">
                                        <svg class="pf-portfolio__fallback-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                <?php endif; ?>

                                <!-- Gradient Overlay -->
                                <div class="pf-portfolio__img-overlay-bottom"></div>

                                <!-- Hover Overlay -->
                                <div class="pf-portfolio__img-overlay-hover"></div>

                                <!-- Hover Button -->
                                <div class="pf-portfolio__btn-wrap">
                                    <div class="pawfect-btn">
                                        <span><?php echo esc_html($item_btn_text); ?></span>
                                        <svg class="pf-portfolio__btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Category Content -->
                            <div class="pf-portfolio__content">
                                <h3 class="pf-portfolio__card-title">
                                    <?php echo esc_html($title); ?>
                                </h3>
                                <?php if ($desc): ?>
                                    <p class="pf-portfolio__card-desc">
                                        <?php echo wp_kses_post(nl2br($desc)); ?>
                                    </p>
                                <?php endif; ?>

                                <?php if (!empty($item_btn_text) && trim($item_btn_text) !== ''): ?>
                                <!-- Arrow Action Link -->
                                <div class="pf-portfolio__card-action">
                                    <span class="pf-portfolio__card-action-text"><?php echo esc_html( $item_btn_text ); ?></span>
                                    <svg class="pf-portfolio__card-action-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                    </svg>
                                </div>
                                <?php endif; ?>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
