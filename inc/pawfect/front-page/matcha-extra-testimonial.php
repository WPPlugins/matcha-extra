<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
// Section toggle
$enabled = (bool) get_theme_mod('pawfect_testimonial_enabled', true);
if (! $enabled) { return; }

$testimonials_raw = get_theme_mod('pawfect_testimonial_content');
$title = get_theme_mod('pawfect_testimonial_area_title', __( 'CUSTOMER FEEDBACKS ABOUT US', 'pawfect' ));
$desc = get_theme_mod('pawfect_testimonial_area_des', get_theme_mod('pawfect_testimonial_area_desc', __( 'What pet parents say about us.', 'pawfect' )));
$bg = get_theme_mod('pawfect_testimonial_background');
$bg_color = get_theme_mod('pawfect_testimonial_background_color', '#f9fafb');
$container_size = get_theme_mod('pawfect_testimonial_container_size', 'container');
$container_class = $container_size === 'container' ? 'pawfect-container' : 'pawfect-container-full';

// Enhanced customization options
$card_style = get_theme_mod('pawfect_testimonial_card_style', 'classic');
$show_ratings = get_theme_mod('pawfect_testimonial_show_ratings', true);
$show_products = get_theme_mod('pawfect_testimonial_show_products', true);
$text_color = get_theme_mod('pawfect_testimonial_text_color', '#1f2937');
$accent_color = get_theme_mod('pawfect_testimonial_accent_color', '#f59e0b');
$heading_color = get_theme_mod('pawfect_testimonial_heading_color', '#1f2937');
$description_color = get_theme_mod('pawfect_testimonial_description_color', '#6b7280');
$slide_gap = get_theme_mod('pawfect_testimonial_slide_gap', 30);
$autoplay = get_theme_mod('pawfect_testimonial_autoplay', 1);
$autoplay_delay = get_theme_mod('pawfect_testimonial_animation_speed', 4000);
$column_layout = (int) get_theme_mod('pawfect_testimonial_column_layout', 2);

$testimonials = [];
if (!empty($testimonials_raw)) {
    $decoded = json_decode($testimonials_raw);
    if (is_array($decoded)) {
        $testimonials = $decoded;
    }
}

if (empty($testimonials))
    return;

$bg_class = get_query_var('pawfect_section_bg', 'pawfect-section-bg-even');
$color_scheme = get_theme_mod('pawfect_theme_testimonial_color_scheme', 'pf-color-scheme-1');
?>
<section class="<?php echo esc_attr($color_scheme); ?> pf-testimonial <?php echo esc_attr($bg_class); ?>" <?php if ($bg): ?>
        style="background-image:url('<?php echo esc_url($bg); ?>'); background-size: cover;" <?php endif; ?>>

    <div class="<?php echo esc_attr($container_class); ?>">

        <!-- Header with Left Text and Right Navigation -->
        <div class="pf-testimonial__header pawfect-flex pawfect-justify-between pawfect-items-end">
            <!-- Left Side - Text Content -->
            <div class="pf-testimonial__header-text pawfect-text-left">
                <?php $subtitle = get_theme_mod('pawfect_testimonial_area_subtitle', __( 'Testimonials', 'pawfect' )); ?>
                <?php if ( ! empty( $subtitle ) && trim( $subtitle ) !== '' ) : ?>
                <div class="pf-testimonial__badge">
                    <div class="pf-testimonial__badge-line"></div>
                    <span class="pf-testimonial__badge-text"><?php echo esc_html( $subtitle ); ?></span>
                    <div class="pf-testimonial__badge-line"></div>
                </div>
                <?php endif; ?>

                <?php if (!empty($title)) : ?>
                <h2 class="pf-testimonial__title" <?php if (!empty($heading_color)) echo 'style="color:' . esc_attr($heading_color) . ';"'; ?>>
                    <?php echo esc_html($title); ?>
                </h2>
                <?php endif; ?>

                <?php if ($desc): ?>
                    <p class="pf-testimonial__desc" <?php if (!empty($description_color)) echo 'style="color:' . esc_attr($description_color) . ';"'; ?>>
                        <?php echo esc_html($desc); ?>
                    </p>
                <?php endif; ?>
            </div>

            <!-- Right Side - Navigation Controls -->
            <div class="pf-testimonial__nav-wrap pawfect-flex pawfect-items-center pawfect-gap-4">
                <div class="pawfect-testimonial-pagination pawfect-text-sm pawfect-text-pawfect-text swiper-pagination-fraction"></div>
                <div class="pf-testimonial__nav-group">
                    <button class="pf-testimonial__nav-btn pf-testimonial-prev pawfect-testimonial-prev" aria-label="<?php esc_attr_e('Previous slide', 'pawfect'); ?>">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button class="pf-testimonial__nav-btn pf-testimonial-next pawfect-testimonial-next" aria-label="<?php esc_attr_e('Next slide', 'pawfect'); ?>">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

       <div class="swiper pawfect-happy-customers-swiper"
            data-columns="<?php echo esc_attr($column_layout); ?>"
            data-autoplay="<?php echo esc_attr($autoplay ? 1 : 0); ?>"
            data-delay="<?php echo esc_attr((int) $autoplay_delay); ?>"
            data-gap="<?php echo esc_attr((int) $slide_gap); ?>"
            <?php echo function_exists( 'pawfect_get_aos_attrs' ) ? pawfect_get_aos_attrs('fade-up', 800, 300) : ''; ?>>
    <div class="swiper-wrapper">
        <?php foreach ($testimonials as $item):
            $name = isset($item->title) ? $item->title : '';
            $role = isset($item->subtitle) ? $item->subtitle : '';
            $text = isset($item->text) ? $item->text : '';
            $img = !empty($item->image_url) ? $item->image_url : (!empty($item->image) ? $item->image : '');
            ?>
            <div class="swiper-slide">
                <?php if ($card_style === 'modern'): ?>
                    <div class="pf-testimonial__card">
                        <div class="pf-testimonial__card-top-line"></div>
                        <?php if ($img): ?>
                            <div class="pf-testimonial__img-wrap">
                                <div class="pf-testimonial__img-inner">
                                    <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($name); ?>" class="pf-testimonial__img">
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="pf-testimonial__content">
                            <?php if ($name): ?>
                                <h3 class="pf-testimonial__author"><?php echo esc_html($name); ?></h3>
                            <?php endif; ?>
                            <?php if ($role): ?>
                                <p class="pf-testimonial__role"><?php echo esc_html($role); ?></p>
                            <?php endif; ?>
                            
                            <?php if ($show_ratings): ?>
                                <div class="pf-testimonial__rating">
                                    <?php for ($i = 0; $i < 5; $i++): ?>
                                        <svg class="w-4 h-4 fill-current" fill="currentColor" viewBox="0 0 20 20" style="width:16px;height:16px;display:inline-block;color:<?php echo esc_attr($accent_color); ?>;"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <?php endfor; ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($text): ?>
                                <p class="pf-testimonial__text" style="color:<?php echo esc_attr($text_color); ?>;"><?php echo esc_html($text); ?></p>
                            <?php endif; ?>
                        </div>

                        <?php if ($show_products && !empty($item->product_select) && function_exists('wc_get_product') && ($product = wc_get_product($item->product_select))): ?>
                            <div class="pf-testimonial__product">
                                <a href="<?php echo esc_url(get_permalink($item->product_select)); ?>" class="pf-testimonial__product-link">
                                    <?php echo wp_kses_post($product->get_image('woocommerce_thumbnail', ['class' => 'pf-testimonial__img', 'style' => 'width:32px;height:32px;border-radius:4px;'])); ?>
                                    <span class="pf-testimonial__product-name"><?php echo esc_html($product->get_name()); ?></span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="pf-testimonial__card pf-testimonial__card--classic">
                        <div class="pf-testimonial__card-top-line"></div>
                        <?php if ($img): ?>
                            <div class="pf-testimonial__classic-img-wrap">
                                <img src="<?php echo esc_url($img); ?>" alt="<?php echo esc_attr($name); ?>" class="pf-testimonial__img">
                            </div>
                        <?php endif; ?>
                        
                        <div class="pf-testimonial__classic-content">
                            <?php if ($name): ?>
                                <h3 class="pf-testimonial__author"><?php echo esc_html($name); ?></h3>
                            <?php endif; ?>
                            <?php if ($role): ?>
                                <p class="pf-testimonial__role"><?php echo esc_html($role); ?></p>
                            <?php endif; ?>
                            
                            <?php if ($show_ratings): ?>
                                <div class="pf-testimonial__rating pf-testimonial__classic-rating">
                                    <?php for ($i = 0; $i < 5; $i++): ?>
                                        <svg class="w-4 h-4 fill-current" fill="currentColor" viewBox="0 0 20 20" style="width:16px;height:16px;display:inline-block;color:<?php echo esc_attr($accent_color); ?>;"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <?php endfor; ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($text): ?>
                                <p class="pf-testimonial__text" style="color:<?php echo esc_attr($text_color); ?>;"><?php echo esc_html($text); ?></p>
                            <?php endif; ?>

                            <?php if ($show_products && !empty($item->product_select) && function_exists('wc_get_product') && ($product = wc_get_product($item->product_select))): ?>
                                <div class="pf-testimonial__product">
                                    <a href="<?php echo esc_url(get_permalink($item->product_select)); ?>" class="pf-testimonial__product-link pf-testimonial__classic-product-link">
                                        <?php echo wp_kses_post($product->get_image('woocommerce_thumbnail', ['class' => 'pf-testimonial__img', 'style' => 'width:32px;height:32px;border-radius:4px;'])); ?>
                                        <span class="pf-testimonial__product-name"><?php echo esc_html($product->get_name()); ?></span>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>

    </div>
</section>
