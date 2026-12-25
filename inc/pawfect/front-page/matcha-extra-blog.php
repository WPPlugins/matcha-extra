<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$enabled = get_theme_mod('pawfect_blog_enabled', true);
if (! $enabled) {
    return;
}

$container_class = get_theme_mod('pawfect_blog_width', 'pawfect-container');
$column_class = get_theme_mod('pawfect_blog_column_layout', 'col-md-4');
// Get responsive blog count - handle both old and new formats.
// Query the max across breakpoints so tablet/mobile counts can show more posts than desktop via CSS.
$blog_count_setting = get_theme_mod('pawfect_blog_count');
$desktop_count = 6;
$tablet_count  = 4;
$mobile_count  = 3;

if (is_array($blog_count_setting) && isset($blog_count_setting['slider'])) {
    // Old format compatibility
    $desktop_count = $tablet_count = $mobile_count = max(1, (int) $blog_count_setting['slider']);
} else {
    // New responsive format
    $blog_count_values = is_string($blog_count_setting) ? json_decode($blog_count_setting, true) : $blog_count_setting;
    if (is_array($blog_count_values)) {
        $desktop_count = isset($blog_count_values['desktop']) ? max(1, (int) $blog_count_values['desktop']) : 6;
        $tablet_count  = isset($blog_count_values['tablet']) ? max(1, (int) $blog_count_values['tablet']) : $desktop_count;
        $mobile_count  = isset($blog_count_values['mobile']) ? max(1, (int) $blog_count_values['mobile']) : $tablet_count;
    }
}
$post_count = max($desktop_count, $tablet_count, $mobile_count);
$blog_category = get_theme_mod('pawfect_theme_blog_category');
$blog_title = get_theme_mod('pawfect_blog_area_title', __( 'From Our Blog', 'pawfect' ));
$blog_desc = get_theme_mod('pawfect_blog_area_des', __( 'Tips, stories & ideas for every dog lover', 'pawfect' ));
$blog_button_text = get_theme_mod('pawfect_blog_area_button', __( 'View All Posts', 'pawfect' ));
$blog_button_link = get_theme_mod('pawfect_blog_section_button_link', '/blog');
$card_style = get_theme_mod('pawfect_blog_card_style', 'modern');

$button_target = get_theme_mod('pawfect_blog_button_target', '_self');

// Convert column class to grid columns
$grid_cols_class = 'pf-blog__grid--cols-3';
switch ($column_class) {
    case 'col-md-6': // 2 columns
        $grid_cols_class = 'pf-blog__grid--cols-2';
        break;
    case 'col-md-4': // 3 columns
        $grid_cols_class = 'pf-blog__grid--cols-3';
        break;
    case 'col-md-3': // 4 columns
        $grid_cols_class = 'pf-blog__grid--cols-4';
        break;
    default:
        $grid_cols_class = 'pf-blog__grid--cols-3';
}
?>
<?php 
$bg_class = get_query_var('pawfect_section_bg', 'pawfect-section-bg-even');
?>
<!-- Enhanced From Our Blog Section -->
<?php 
$color_scheme = get_theme_mod('pawfect_theme_blog_section_color_scheme', 'pf-color-scheme-1'); /* pawfect_theme_color_scheme_injected */ 
?>
<section class="<?php echo esc_attr($color_scheme); ?> pf-blog <?php echo esc_attr($bg_class); ?>">

    <!-- Background Decorations -->
    <div class="pf-blog__bg-decor">
        <div class="pf-blog__blob pf-blog__blob--1"></div>
        <div class="pf-blog__blob pf-blog__blob--2"></div>
    </div>

    <div class="<?php echo esc_attr($container_class); ?> pf-blog__container">
        <div class="pf-blog__header">
            <!-- Consistent Section Badge -->
            <?php $blog_subtitle = get_theme_mod('pawfect_blog_area_subtitle', __('Latest Stories', 'pawfect')); ?>
            <div class="pf-blog__subtitle-wrap" <?php if (empty($blog_subtitle) || trim($blog_subtitle) === '') echo 'style="display:none;"'; ?>>
                <div class="pf-blog__subtitle-line"></div>
                <span class="pf-blog__subtitle-text"><?php echo esc_html( $blog_subtitle ); ?></span>
                <div class="pf-blog__subtitle-line"></div>
            </div>

            <!-- Consistent Title -->
            <h2 class="pf-blog__title" <?php if (empty($blog_title) || trim($blog_title) === '') echo 'style="display:none;"'; ?>>
                <?php echo esc_html($blog_title); ?>
            </h2>

            <!-- Consistent Description -->
            <p class="pf-blog__desc" <?php if (empty($blog_desc) || trim($blog_desc) === '') echo 'style="display:none;"'; ?>>
                <?php echo esc_html($blog_desc); ?>
            </p>
        </div>

        <!-- Enhanced Blog Grid -->
        <div class="pf-blog__grid <?php echo esc_attr($grid_cols_class); ?>">
            <?php
            $args = array(
                'post_type' => 'post',
                'posts_per_page' => $post_count,
            );
            if ($blog_category) {
                $args['cat'] = $blog_category;
            }

            $query = new WP_Query($args);
            if ($query->have_posts()):
                $i = 0;
                while ($query->have_posts()):
                    $query->the_post();
                    $categories = get_the_category();
                    $cat_label = !empty($categories) ? $categories[0]->name : '';
                    ?>
                    <?php if ($card_style === 'modern'): ?>
                        <!-- Modern Blog Card -->
                        <article class="pf-blog-card <?php echo ($i == 0 ? 'pf-blog-card--featured' : ''); ?>"
                                 <?php echo function_exists( 'pawfect_get_aos_attrs' ) ? pawfect_get_aos_attrs('fade-up', 600, 400 + ($i * 100)) : ''; ?>>
                    <?php elseif ($card_style === 'classic'): ?>
                        <!-- Classic Blog Card -->
                        <article class="pf-blog-post"
                                 <?php echo function_exists( 'pawfect_get_aos_attrs' ) ? pawfect_get_aos_attrs('fade-up', 600, 400 + ($i * 150)) : ''; ?>>
                    <?php endif; ?>

                        <?php if ($card_style === 'modern'): ?>
                            <!-- Modern Card Style -->
                            <a href="<?php the_permalink(); ?>"
                               class="pf-blog-card__inner">

                                <!-- Modern Image Section -->
                                <div class="pf-blog-card__img-wrap">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('full', [
                                            'class' => 'pf-blog-card__img'
                                        ]); ?>
                                    <?php else : ?>
                                        <?php 
                                        $fallback_images = [
                                            ( defined( 'PAWFECT_THEME_URL' ) ? PAWFECT_THEME_URL : get_template_directory_uri() ) . '/assets/images/placeholder-square.svg',
                                            ( defined( 'PAWFECT_THEME_URL' ) ? PAWFECT_THEME_URL : get_template_directory_uri() ) . '/assets/images/placeholder-square.svg',
                                            ( defined( 'PAWFECT_THEME_URL' ) ? PAWFECT_THEME_URL : get_template_directory_uri() ) . '/assets/images/placeholder-wide.svg',
                                            ( defined( 'PAWFECT_THEME_URL' ) ? PAWFECT_THEME_URL : get_template_directory_uri() ) . '/assets/images/placeholder-square.svg',
                                        ];
                                        $fallback_img = $fallback_images[get_the_ID() % count($fallback_images)];
                                        ?>
                                        <img src="<?php echo esc_url($fallback_img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="pf-blog-card__img" />
                                    <?php endif; ?>

                                    <!-- Image Overlay -->
                                    <div class="pf-blog-card__img-overlay"></div>

                                    <!-- Category Badge -->
                                    <?php if ($cat_label): ?>
                                        <span class="pf-blog-card__category">
                                            <?php echo esc_html($cat_label); ?>
                                        </span>
                                    <?php endif; ?>

                                    <!-- Read More Icon -->
                                    <div class="pf-blog-card__hover-icon-wrap">
                                        <div class="pf-blog-card__hover-icon-bg">
                                            <svg class="pf-blog-card__hover-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>

                                <!-- Modern Content Section -->
                                <div class="pf-blog-card__content">
                                    <!-- Post Meta -->
                                    <div class="pf-blog-card__meta">
                                        <div class="pf-blog-card__meta-item">
                                            <svg class="pf-blog-card__meta-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span><?php echo esc_html( get_the_date() ); ?></span>
                                        </div>
                                        <div class="pf-blog-card__meta-item">
                                            <svg class="pf-blog-card__meta-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            <span><?php echo esc_html( get_the_author() ); ?></span>
                                        </div>
                                    </div>

                                    <!-- Post Title -->
                                    <h3 class="pf-blog-card__title">
                                        <?php the_title(); ?>
                                    </h3>

                                    <!-- Post Excerpt -->
                                    <p class="pf-blog-card__excerpt">
                                        <?php echo wp_trim_words(get_the_excerpt(), ($i == 0 ? 30 : 20)); ?>
                                    </p>

                                    <!-- Read More Link -->
                                    <div class="pf-blog-card__read-more">
                                        <span><?php echo esc_html__( 'Read More', 'pawfect' ); ?></span>
                                        <svg class="pf-blog-card__read-more-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </div>
                                </div>
                            </a>

                        <?php elseif ($card_style === 'classic'): ?>
                            <!-- Classic Card Style -->
                            <div class="pf-blog-post__inner">
                                <div class="pf-blog-post__img-wrap">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php if (has_post_thumbnail()): ?>
                                            <?php the_post_thumbnail('medium_large', [
                                                'class' => 'pf-blog-post__img'
                                            ]); ?>
                                        <?php else: ?>
                                            <?php 
                                            $fallback_images = [
                                                ( defined( 'PAWFECT_THEME_URL' ) ? PAWFECT_THEME_URL : get_template_directory_uri() ) . '/assets/images/placeholder-square.svg',
                                                ( defined( 'PAWFECT_THEME_URL' ) ? PAWFECT_THEME_URL : get_template_directory_uri() ) . '/assets/images/placeholder-square.svg',
                                                ( defined( 'PAWFECT_THEME_URL' ) ? PAWFECT_THEME_URL : get_template_directory_uri() ) . '/assets/images/placeholder-wide.svg',
                                                ( defined( 'PAWFECT_THEME_URL' ) ? PAWFECT_THEME_URL : get_template_directory_uri() ) . '/assets/images/placeholder-square.svg',
                                            ];
                                            $fallback_img = $fallback_images[get_the_ID() % count($fallback_images)];
                                            ?>
                                            <img src="<?php echo esc_url($fallback_img); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="pf-blog-post__img" />
                                        <?php endif; ?>
                                        <div class="pf-blog-card__hover-icon-wrap">
                                            <div class="pf-blog-card__hover-icon-bg">
                                                <svg class="pf-blog-card__hover-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </a>
                                    <?php if ($cat_label): ?>
                                        <span class="pf-blog-post__category">
                                            <?php echo esc_html($cat_label); ?>
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="pf-blog-post__content">
                                    <div class="pf-blog-post__meta">
                                        <div class="pf-blog-post__meta-item">
                                            <svg class="pf-blog-post__meta-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            <span><?php echo esc_html( get_the_date() ); ?></span>
                                        </div>
                                        <div class="pf-blog-post__meta-item">
                                            <svg class="pf-blog-post__meta-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                            <span><?php echo esc_html( get_the_author() ); ?></span>
                                        </div>
                                    </div>

                                    <h3 class="pf-blog-post__title">
                                        <a href="<?php the_permalink(); ?>" class="pf-blog-post__title-link">
                                            <?php the_title(); ?>
                                        </a>
                                    </h3>

                                    <div class="pf-blog-post__excerpt">
                                        <?php echo wp_trim_words(get_the_excerpt(), 20, '...'); ?>
                                    </div>

                                    <div class="pf-blog-post__read-more-wrap">
                                        <a href="<?php the_permalink(); ?>" class="pf-blog-post__read-more">
                                            <span><?php echo esc_html__( 'Read More', 'pawfect' ); ?></span>
                                            <svg class="pf-blog-post__read-more-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </article>
                    <?php
                    $i++;
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>

        <!-- Consistent View All Posts Button -->
        <div class="pf-blog__footer" <?php if (empty($blog_button_text) || trim($blog_button_text) === '') echo 'style="display:none;"'; ?>
             data-aos="fade-up" data-aos-duration="600" data-aos-delay="600">
            <a href="<?php echo esc_url($blog_button_link); ?>" target="<?php echo esc_attr($button_target); ?>" <?php echo $button_target === '_blank' ? 'rel="noopener noreferrer"' : ''; ?> class="pawfect-btn pf-btn pf-btn--primary">
                <span><?php echo esc_html($blog_button_text); ?></span>
            </a>
        </div>
    </div>
</section>
