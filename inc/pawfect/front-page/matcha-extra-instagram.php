<?php
if (!defined('ABSPATH'))
    exit;

// Pro only section
if (!apply_filters('pawfect_is_pro_active', false)) {
    return;
}
$mode = get_theme_mod( 'pawfect_instagram_mode', 'api' );
$heading = get_theme_mod('pawfect_instagram_heading_text', '@PAWS');
$subtext = get_theme_mod('pawfect_instagram_subtext', __( 'FOLLOW US ON INSTAGRAM', 'pawfect' ));
$container = get_theme_mod('pawfect_instagram_gallery_container_size', 'container');

// API mode settings
$access_token = get_theme_mod('pawfect_instagram_access_token');
$user_id = get_theme_mod('pawfect_instagram_user_id');

// Manual images
$manual_images_row = get_theme_mod('pawfect_instagram_manual_images');

$manual_images = [];
if ( is_string( $manual_images_row ) && ! empty( $manual_images_row ) ) {
    $decoded = json_decode( $manual_images_row );
    if ( is_array( $decoded ) ) {
        $manual_images = $decoded;
    }
}

// Fetch from API (guard class/method if parent theme is switched).
$media_items = ( $mode === 'api' && $access_token && $user_id && class_exists( 'Helpers' ) && method_exists( 'Helpers', 'get_instagram_media' ) )
    ? Helpers::get_instagram_media( $user_id, $access_token, 8 )
    : [];

$enabled = get_theme_mod( 'pawfect_instagram_enabled', true );

// Exit early if section is disabled
if ( ! $enabled ) {
    return;
}
?>

<!-- Up-Down Staggered Instagram Section -->
<?php 
$bg_class = get_query_var('pawfect_section_bg', 'pawfect-section-bg-even');
$color_scheme = get_theme_mod('pawfect_theme_instagram_color_scheme', 'pf-color-scheme-1');
$container_setting = get_theme_mod('pawfect_instagram_gallery_container_size', get_theme_mod('pawfect_instagram_container_size', 'container'));
$wrapper_container_class = ($container_setting === 'full-width' || $container_setting === 'w-full' || $container_setting === 'container-full') 
    ? 'pawfect-w-full pawfect-px-4 lg:pawfect-px-8' 
    : 'pawfect-container pawfect-mx-auto pawfect-px-4';
?>
<section class="<?php echo esc_attr($color_scheme); ?> <?php echo esc_attr($bg_class); ?> pf-instagram pawfect-instagram-section pawfect-relative pawfect-py-16 lg:pawfect-py-20 pawfect-w-full">

    <div class="<?php echo esc_attr($wrapper_container_class); ?> pawfect-relative">

        <!-- Up-Down Staggered Image Grid -->
        <div class="pf-instagram__grid">
            <?php if ($mode === 'manual' && is_array($manual_images)): ?>
                <?php foreach ($manual_images as $index => $item):
                    $image = $item->image_url ?? '';
                    $link = $item->link ?? '';
                    $open_new_tab = !empty($item->open_new_tab) && $item->open_new_tab === 'yes' ? '_blank' : '_self';
                    if (!$image) continue;
                    $stagger_class = ($index % 2 === 0) ? 'pf-instagram__item--up' : 'pf-instagram__item--down';
                    ?>
                    <div class="pf-instagram__item <?php echo esc_attr($stagger_class); ?>">
                        <a href="<?php echo esc_url($link) ?: '#'; ?>" target="<?php echo esc_attr($open_new_tab); ?>"<?php echo $open_new_tab === '_blank' ? ' rel="noopener noreferrer"' : ''; ?> class="pf-instagram__link">
                            <img src="<?php echo esc_url($image); ?>" alt="<?php esc_attr_e( 'Instagram Image', 'pawfect' ); ?>" class="pf-instagram__image" />
                            <div class="pf-instagram__overlay">
                                <div class="pf-instagram__icon-box">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                    </svg>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>

            <?php elseif ($mode === 'api' && !empty($media_items)): ?>
                <?php foreach ($media_items as $index => $media):
                    $stagger_class = ($index % 2 === 0) ? 'pf-instagram__item--up' : 'pf-instagram__item--down';
                    ?>
                    <div class="pf-instagram__item <?php echo esc_attr($stagger_class); ?>">
                        <a href="<?php echo esc_url($media->permalink); ?>" target="_blank" rel="noopener noreferrer" class="pf-instagram__link">
                            <img src="<?php echo esc_url($media->media_url); ?>" alt="<?php esc_attr_e( 'Instagram Image', 'pawfect' ); ?>" class="pf-instagram__image" />
                            <div class="pf-instagram__overlay">
                                <div class="pf-instagram__icon-box">
                                    <svg viewBox="0 0 24 24">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                    </svg>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Sleek Bottom Instagram Badge -->
        <?php if (!empty($heading) || !empty($subtext)): ?>
        <div class="pf-instagram__footer pawfect-instagram-heading">
            <div class="pf-instagram__sleek-badge">
                <svg class="pf-instagram__sleek-icon" viewBox="0 0 24 24">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                </svg>
                <?php if (!empty($heading)): ?>
                    <span class="pf-instagram__sleek-handle"><?php echo esc_html($heading); ?></span>
                <?php endif; ?>
                <?php if (!empty($heading) && !empty($subtext)): ?>
                    <span class="pf-instagram__sleek-divider">•</span>
                <?php endif; ?>
                <?php if (!empty($subtext)): ?>
                    <span class="pf-instagram__sleek-subtext"><?php echo esc_html($subtext); ?></span>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>
