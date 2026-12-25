<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Template Part: Enhanced Hero Slider Section
 *
 * Features:
 * - Responsive design with optimized layouts
 * - Advanced animations and transitions
 * - Better accessibility and performance
 * - Modern visual effects
 */

// Get slider data and settings
$pawfect_slider_data = get_theme_mod('pawfect_main_slider_content');
$pawfect_slides = [];

if (is_string($pawfect_slider_data) && !empty($pawfect_slider_data)) {
    $decoded = json_decode($pawfect_slider_data);
    if (is_array($decoded)) {
        $pawfect_slides = $decoded;
    }
}

// Slider settings
$overlay_enabled = get_theme_mod('pawfect_main_slider_overlay_disable', true);
$overlay_color = get_theme_mod('pawfect_main_slider_overlay_color', 'rgba(0,0,0,0.6)');
$transition_effect = get_theme_mod('pawfect_main_slider_animation', true) ? 'fade' : 'slide';

// Autoplay settings
$autoplay_enabled = get_theme_mod('pawfect_main_slider_autoplay', true);
$autoplay_delay = get_theme_mod('pawfect_main_slider_autoplay_delay', 5000);
$pause_on_hover = get_theme_mod('pawfect_main_slider_pause_on_hover', true);
$infinite_loop = get_theme_mod('pawfect_main_slider_infinite_loop', true);

// Scroll down indicator settings
$scroll_down_enabled = get_theme_mod('pawfect_main_slider_scroll_down_enable', true);
$scroll_down_style   = get_theme_mod('pawfect_main_slider_scroll_down_style', 'chevron');
$scroll_down_text    = get_theme_mod('pawfect_main_slider_scroll_down_text', '');
?>

<!-- Slider Configuration Script -->
<script>
    window.pawfectHeroSliderOptions = {
        autoplay: <?php echo $autoplay_enabled ? 'true' : 'false'; ?>,
        autoplayDelay: <?php echo absint( $autoplay_delay ); ?>,
        pauseOnHover: <?php echo $pause_on_hover ? 'true' : 'false'; ?>,
        infiniteLoop: <?php echo $infinite_loop ? 'true' : 'false'; ?>,
        speed: 1000,
        effect: '<?php echo esc_js( $transition_effect ); ?>',
        overlay: <?php echo $overlay_enabled ? 'true' : 'false'; ?>,
        overlayColor: '<?php echo esc_js( $overlay_color ); ?>'
    };
</script>

<?php if ( is_customize_preview() ) : ?>
    <style>
        .customize-partial-edit-shortcut-pawfect_main_slider_content {
            z-index: 9999 !important;
            left: 20% !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
        }
    </style>
<?php endif; ?>
<?php 
$color_scheme = get_theme_mod('pawfect_main_theme_slider_color_scheme', 'pf-color-scheme-1'); /* pawfect_theme_color_scheme_injected */ 
?>
<section class="<?php echo esc_attr($color_scheme); ?> pf-hero <?php echo $scroll_down_enabled ? 'pf-hero--has-scroll-down' : ''; ?>">
    <div class="swiper pf-hero-swiper"
        data-autoplay="<?php echo esc_attr( $autoplay_enabled ? 'true' : 'false' ); ?>"
        data-autoplay-delay="<?php echo esc_attr( $autoplay_delay ); ?>"
        data-pause-on-hover="<?php echo esc_attr( $pause_on_hover ? 'true' : 'false' ); ?>"
        data-infinite-loop="<?php echo esc_attr( $infinite_loop ? 'true' : 'false' ); ?>"
        data-effect="<?php echo esc_attr( $transition_effect ); ?>">
        <div class="swiper-wrapper">
            <?php if (!empty($pawfect_slides)): ?>
                <?php
                // Limit to 2 slides in free version, unlimited in Pro
                $is_pro = apply_filters( 'pawfect_is_pro_active', false );
                $limited_slides = $is_pro ? $pawfect_slides : array_slice($pawfect_slides, 0, 2);
                foreach ($limited_slides as $index => $slide):
                    $default_hero_img = get_template_directory_uri() . '/assets/images/placeholder-wide.svg';
                    $image = !empty($slide->image_url) ? esc_url($slide->image_url) : $default_hero_img;
                    if (empty($image) || strpos($image, 'slide1.webp') !== false || strpos($image, 'slide2.webp') !== false || strpos($image, 'hero-up.webp') !== false) {
                        $image = $default_hero_img;
                    }
                    $title = !empty($slide->title) ? wp_kses_post($slide->title) : 'Tailored Luxury for Every Paw';
                    $subtitle = !empty($slide->subtitle) ? wp_kses_post($slide->subtitle) : '';
                    $description = !empty($slide->text) ? wp_kses_post($slide->text) : (!empty($slide->description) ? wp_kses_post($slide->description) : '');
                    $button_text = !empty($slide->button_text) ? esc_html($slide->button_text) : 'Shop Now';
                    $link = !empty($slide->link) ? esc_url($slide->link) : '#';
                    if (!empty($slide->page)) {
                        $page_link = get_permalink(absint($slide->page));
                        if ($page_link) {
                            $link = esc_url($page_link);
                        }
                    }
                    $content_format = !empty($slide->content_format) ? $slide->content_format : 'center';
                ?>
                    <!-- Slide <?php echo absint( $index + 1 ); ?> -->
                    <div class="swiper-slide pf-hero__slide"
                        style="background-image: url('<?php echo esc_url( $image ); ?>')">
                        <?php if ($overlay_enabled): ?>
                            <div class="pf-hero__overlay"></div>
                        <?php endif; ?>
                        <div class="pf-hero__content-wrap"><div class="pawfect-container" style="width:100%;">
                                <div class="pf-hero__content <?php echo $content_format === 'center' ? 'pf-hero__content--center' : ($content_format === 'right' ? 'pf-hero__content--right' : 'pf-hero__content--left'); ?>">
                                    <?php if ($subtitle): ?>
                                        <div class="pf-hero__subtitle-wrap pf-hero__animate pf-hero__animate--subtitle <?php echo $content_format === 'center' ? 'pf-hero__subtitle-wrap--center' : ''; ?>">
                                            <div class="pf-hero__subtitle-line"></div>
                                            <span><?php echo wp_kses_post( $subtitle ); ?></span>
                                            <div class="pf-hero__subtitle-line"></div>
                                        </div>
                                    <?php endif; ?>

                                    <h1 class="pf-hero__title pf-hero__animate pf-hero__animate--title <?php echo $content_format === 'center' ? 'pf-hero__title--center' : 'pf-hero__title--default'; ?>">
                                        <?php echo wp_kses_post( $title ); ?>
                                    </h1>

                                    <?php if ($description): ?>
                                        <p class="pf-hero__desc pf-hero__animate pf-hero__animate--desc <?php echo $content_format === 'center' ? 'pf-hero__desc--center' : 'pf-hero__desc--default'; ?>">
                                            <?php echo wp_kses_post( $description ); ?>
                                        </p>
                                    <?php endif; ?>

                                    <div class="pf-hero__btn-wrap pf-hero__animate pf-hero__animate--btn">
                                        <a href="<?php echo esc_url( $link ); ?>"
                                            class="pawfect-btn pawfect-btn-primary"><span><?php echo esc_html( $button_text ); ?></span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Default Slide 1 -->
                <div class="swiper-slide pf-hero__slide"
                    style="background-image: url('<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/placeholder-wide.svg')">
                    <?php if ($overlay_enabled): ?>
                        <div class="pf-hero__overlay"></div>
                    <?php endif; ?>
                    <div class="pf-hero__content-wrap"><div class="pawfect-container" style="width:100%;"><div class="pf-hero__content pf-hero__content--center">
                            <div class="pf-hero__subtitle-wrap pf-hero__subtitle-wrap--center pf-hero__animate pf-hero__animate--subtitle">
                                <div class="pf-hero__subtitle-line"></div>
                                <span><?php echo esc_html__( 'Premium Pet Products', 'pawfect' ); ?></span>
                                <div class="pf-hero__subtitle-line"></div>
                            </div>

                            <h1 class="pf-hero__title pf-hero__title--center pf-hero__animate pf-hero__animate--title">
                                <?php echo esc_html__( 'Tailored Luxury for Every Paw', 'pawfect' ); ?>
                            </h1>

                            <p class="pf-hero__desc pf-hero__desc--center pf-hero__animate pf-hero__animate--desc">
                                <?php echo esc_html__( 'Discover our collection of premium pet accessories designed with love and crafted for comfort', 'pawfect' ); ?>
                            </p>

                            <div class="pf-hero__btn-wrap pf-hero__animate pf-hero__animate--btn">
                                <a href="#" class="pawfect-btn pawfect-btn-primary"><span><?php echo esc_html__( 'Shop Now', 'pawfect' ); ?></span></a>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>

                <!-- Default Slide 2 -->
                <div class="swiper-slide pf-hero__slide"
                    style="background-image: url('<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/placeholder-wide.svg')">
                    <?php if ($overlay_enabled): ?>
                        <div class="pf-hero__overlay"></div>
                    <?php endif; ?>
                    <div class="pf-hero__content-wrap"><div class="pawfect-container" style="width:100%;"><div class="pf-hero__content pf-hero__content--center">
                            <div class="pf-hero__subtitle-wrap pf-hero__subtitle-wrap--center pf-hero__animate pf-hero__animate--subtitle">
                                <div class="pf-hero__subtitle-line"></div>
                                <span><?php echo esc_html__( 'Handcrafted Excellence', 'pawfect' ); ?></span>
                                <div class="pf-hero__subtitle-line"></div>
                            </div>

                            <h1 class="pf-hero__title pf-hero__title--center pf-hero__animate pf-hero__animate--title">
                                <?php echo esc_html__( 'Where Comfort Meets Craft', 'pawfect' ); ?>
                            </h1>

                            <p class="pf-hero__desc pf-hero__desc--center pf-hero__animate pf-hero__animate--desc">
                                <?php echo esc_html__( 'Every piece is thoughtfully designed to bring joy to both pets and their loving families', 'pawfect' ); ?>
                            </p>

                            <div class="pf-hero__btn-wrap pf-hero__animate pf-hero__animate--btn">
                                <a href="#" class="pawfect-btn pawfect-btn-primary"><span><?php echo esc_html__( 'Explore Now', 'pawfect' ); ?></span></a>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Navigation Arrows -->
        <?php if (get_theme_mod('pawfect_main_slider_show_navigation', true)): ?>
            <div class="swiper-button-prev pf-hero__nav-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#000000" viewBox="0 0 256 256">
                    <path
                        d="M165.66,202.34a8,8,0,0,1-11.32,11.32l-80-80a8,8,0,0,1,0-11.32l80-80a8,8,0,0,1,11.32,11.32L91.31,128Z">
                    </path>
                </svg>
            </div>
            <div class="swiper-button-next pf-hero__nav-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="#000000" viewBox="0 0 256 256">
                    <path
                        d="M181.66,133.66l-80,80a8,8,0,0,1-11.32-11.32L164.69,128,90.34,53.66a8,8,0,0,1,11.32-11.32l80,80A8,8,0,0,1,181.66,133.66Z">
                    </path>
                </svg>
            </div>
        <?php endif; ?>

        <!-- Pagination Dots -->
        <?php if (get_theme_mod('pawfect_main_slider_show_pagination', true)): ?>
            <div class="swiper-pagination pf-hero__pagination"></div>
        <?php endif; ?>

        <!-- Scroll Down Indicator -->
        <?php if ($scroll_down_enabled): ?>
            <a href="#primary-content" class="pf-hero__scroll-down pf-hero__scroll-down--<?php echo esc_attr($scroll_down_style); ?>" aria-label="<?php esc_attr_e('Scroll to content', 'pawfect'); ?>">
                <?php if (!empty($scroll_down_text)): ?>
                    <span class="pf-hero__scroll-down-text"><?php echo esc_html($scroll_down_text); ?></span>
                <?php endif; ?>
                <?php if ($scroll_down_style === 'mouse'): ?>
                    <span class="pf-hero__scroll-down-mouse">
                        <span class="pf-hero__scroll-down-wheel"></span>
                    </span>
                <?php elseif ($scroll_down_style === 'circle'): ?>
                    <span class="pf-hero__scroll-down-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 256 256">
                            <path d="M205.66,149.66l-72,72a8,8,0,0,1-11.32,0l-72-72a8,8,0,0,1,11.32-11.32L120,196.69V40a8,8,0,0,1,16,0V196.69l58.34-58.35a8,8,0,0,1,11.32,11.32Z"></path>
                        </svg>
                    </span>
                <?php else: /* chevron default */ ?>
                    <span class="pf-hero__scroll-down-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 256 256">
                            <path d="M213.66,101.66l-80,80a8,8,0,0,1-11.32,0l-80-80A8,8,0,0,1,53.66,90.34L128,164.69l74.34-74.35a8,8,0,0,1,11.32,11.32Z"></path>
                        </svg>
                    </span>
                <?php endif; ?>
            </a>
        <?php endif; ?>
    </div>
</section>

<!--============= End Hero Section =================-->
