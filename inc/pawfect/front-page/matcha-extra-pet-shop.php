<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
$enabled = get_theme_mod('pawfect_pet_shop_enabled', true);
if (! $enabled) return;

$title = get_theme_mod('pawfect_pet_shop_title', __( 'Shop By Pets', 'pawfect' ));
$subtitle = get_theme_mod('pawfect_pet_shop_subtitle', __( 'Pet Categories', 'pawfect' ));
$desc = get_theme_mod('pawfect_pet_shop_desc', __( 'We create thoughtful, high-quality essentials that keep tails wagging — and hearts full.', 'pawfect' ));
$container_size = get_theme_mod('pawfect_pet_shop_container_size', 'pawfect-container');
$columns = get_theme_mod('pawfect_pet_shop_column_layout', 3);
$button_text = get_theme_mod('pawfect_pet_shop_button_text', __( 'Shop Now', 'pawfect' ));

// Generate proper grid classes based on column count
$column_classes = '';
switch (intval($columns)) {
    case 1:
        $column_classes = 'pf-pet-shop__grid--cols-1';
        break;
    case 2:
        $column_classes = 'pf-pet-shop__grid--cols-2';
        break;
    case 3:
        $column_classes = 'pf-pet-shop__grid--cols-3';
        break;
    case 4:
        $column_classes = 'pf-pet-shop__grid--cols-4';
        break;
    case 5:
        $column_classes = 'pf-pet-shop__grid--cols-5';
        break;
    default:
        $column_classes = 'pf-pet-shop__grid--cols-3';
}

// Get repeater data
$raw_items = get_theme_mod('pawfect_pet_shop_items');
$items = [];

if (!empty($raw_items)) {
    $decoded = json_decode($raw_items);
    if (is_array($decoded)) {
        $items = $decoded;
    }
}

// If no items from customizer, section will not display
if (empty($items)) {
    return;
}
?>

<?php $bg_class = get_query_var('pawfect_section_bg', 'pawfect-section-bg-even'); ?>
<!-- Premium Minimal Shop By Pets Section -->
<?php 
$color_scheme = get_theme_mod('pawfect_theme_pet_shop_color_scheme', 'pf-color-scheme-1'); 
?>
<section class="<?php echo esc_attr($color_scheme); ?> pf-pet-shop <?php echo esc_attr($bg_class); ?>">

    <div class="<?php echo esc_attr($container_size); ?> pf-pet-shop__container">
        <!-- Standardized Header -->
        <div class="pf-pet-shop__header pawfect-shop-by-pet-heading">
            <!-- Minimal Section Badge -->
            <?php if ( ! empty( $subtitle ) && trim( $subtitle ) !== '' ) : ?>
            <div class="pf-pet-shop__badge">
                <div class="pf-pet-shop__badge-line"></div>
                <span class="pf-pet-shop__badge-text"><?php echo esc_html( $subtitle ); ?></span>
                <div class="pf-pet-shop__badge-line"></div>
            </div>
            <?php endif; ?>

            <h2 class="pf-pet-shop__title">
                <?php echo esc_html($title); ?>
            </h2>

            <?php if ($desc): ?>
                <p class="pf-pet-shop__desc">
                    <?php echo esc_html($desc); ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Responsive Pet Category Grid -->
        <div class="pf-pet-shop__grid <?php echo esc_attr($column_classes); ?>">
            <?php foreach ($items as $index => $item): ?>
                <?php
                    $link = $item->link ?? '#';
                    if (!empty($item->page)) {
                        $page_link = get_permalink(absint($item->page));
                        if ($page_link) {
                            $link = $page_link;
                        }
                    }
                    $img = $item->image_url ?? '';
                    $label = $item->title ?? '';
                    $desc = $item->text ?? '';
                    $item_btn_text = !empty($item->button_text) ? $item->button_text : $button_text;
                    $open_new_tab = !empty($item->open_new_tab) && $item->open_new_tab === 'yes' ? '_blank' : '_self';
                ?>
                <!-- Enhanced Pet Category Card -->
                <div class="pf-pet-shop__card pf-pet-shop__card--aos "
                     <?php echo function_exists( 'pawfect_get_aos_attrs' ) ? pawfect_get_aos_attrs('zoom-in-up', 600, 400 + ($index * 100)) : ''; ?>>
                    <a href="<?php echo esc_url($link); ?>" target="<?php echo esc_attr($open_new_tab); ?>" <?php echo $open_new_tab === '_blank' ? 'rel="noopener noreferrer"' : ''; ?> class="pf-pet-shop__link">

                        <!-- Enhanced Pet Image Container -->
                        <div class="pf-pet-shop__img-wrap">

                            <!-- Modern Image Circle -->
                            <div class="pf-pet-shop__img-inner">
                                <img src="<?php echo esc_url($img); ?>"
                                     alt="<?php echo esc_attr($label); ?>"
                                     class="pf-pet-shop__img">

                                <!-- Overlay Effect -->
                                <div class="pf-pet-shop__img-overlay"></div>
                            </div>
                        </div>

                        <!-- Enhanced Text Content -->
                        <div class="pf-pet-shop__content-wrap">
                            <h3 class="pf-pet-shop__card-title">
                                <?php echo esc_html($label); ?>
                            </h3>

                            <?php if ($desc): ?>
                                <p class="pf-pet-shop__card-desc">
                                    <?php echo esc_html($desc); ?>
                                </p>
                            <?php endif; ?>
                        </div>

                        <?php if (!empty($item_btn_text) && trim($item_btn_text) !== ''): ?>
                        <!-- Enhanced Action Text with Animated Underline -->
                        <div class="pf-pet-shop__action">
                            <span class="pf-pet-shop__action-text"><?php echo esc_html($item_btn_text); ?></span>
                        </div>
                        <?php endif; ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
