<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
/**
 * Template Part: Press Mentions Section
 */

// Section toggle
if (! (bool) get_theme_mod('pawfect_press_mentions_enabled', true)) { return; }

// Get settings
$max_items = get_theme_mod('pawfect_press_mentions_count', 5);
$items_limit = is_array($max_items) ? (int) $max_items['slider'] : (int) $max_items;

$height_setting = get_theme_mod('pawfect_press_mentions_logo_height', 32);
if (is_string($height_setting)) { $height_setting = json_decode($height_setting, true); }
$height = is_array($height_setting) ? (isset($height_setting['desktop']) ? intval($height_setting['desktop']) : (isset($height_setting['slider']) ? intval($height_setting['slider']) : 32)) : intval($height_setting);
if (!$height) $height = 32;

$gap_setting = get_theme_mod('pawfect_press_mentions_gap', 64);
if (is_string($gap_setting)) { $gap_setting = json_decode($gap_setting, true); }
$gap = is_array($gap_setting) ? (isset($gap_setting['desktop']) ? intval($gap_setting['desktop']) : (isset($gap_setting['slider']) ? intval($gap_setting['slider']) : 64)) : intval($gap_setting);
if (!$gap) $gap = 64;

$bg_color = get_theme_mod('pawfect_press_mentions_background_color', '#313134');

$press_raw = get_theme_mod('pawfect_press_mentions_content');
$press_items = [];

if (is_string($press_raw) && !empty($press_raw)) {
    $decoded = json_decode($press_raw);
    if (is_array($decoded)) {
        $press_items = array_slice($decoded, 0, $items_limit);
    }
}
?>

<?php if (!empty($press_items)): ?>
    <!--============= Press Mentions Section Section =================-->

    <?php 
    $color_scheme = get_theme_mod('pawfect_theme_press_mentions_color_scheme', 'pf-color-scheme-1');
    ?>
<section class="<?php echo esc_attr($color_scheme); ?> pf-press">
        <div class="pawfect-container">
            <div class="pf-press__container" style="gap: <?php echo esc_attr($gap); ?>px;">
                <?php foreach ($press_items as $index => $item):
                    // Convert object to array if needed
                    $item_data = is_object($item) ? (array) $item : $item;

                    $image = !empty($item_data['image_url']) ? esc_url($item_data['image_url']) : (!empty($item_data['image']) ? esc_url($item_data['image']) : '');
                    $alt = !empty($item_data['title']) ? esc_attr($item_data['title']) : '';
                    $link = !empty($item_data['link']) ? esc_url($item_data['link']) : '';
                    $text = !empty($item_data['title']) ? esc_html($item_data['title']) : '';
                    $open_new_tab = !empty($item_data['open_new_tab']) && $item_data['open_new_tab'] === 'yes' ? '_blank' : '_self';

                    if ($image || $text): ?>
                        <div class="pf-press__item <?php echo empty($image) ? 'pf-press__item--text-only' : ''; ?>"
                            <?php echo function_exists( 'pawfect_get_aos_attrs' ) ? pawfect_get_aos_attrs('fade-up', 600, 100 + ($index * 100)) : ''; ?>>
                            <?php if ($link): ?>
                                <a href="<?php echo esc_url( $link ); ?>" target="<?php echo esc_attr($open_new_tab); ?>" <?php echo $open_new_tab === '_blank' ? 'rel="noopener noreferrer"' : ''; ?> class="pf-press__link">
                                    <?php if ($image): ?>
                                    <img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $alt ); ?>"
                                        class="pf-press__img" 
                                        style="height: <?php echo esc_attr($height); ?>px;" />
                                    <?php endif; ?>
                                    <?php if ($text): ?>
                                        <span class="pf-press__text"><?php echo esc_html( $text ); ?></span>
                                    <?php endif; ?>
                                </a>
                            <?php else: ?>
                                <?php if ($image): ?>
                                <img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $alt ); ?>"
                                    class="pf-press__img" 
                                    style="height: <?php echo esc_attr($height); ?>px;" />
                                <?php endif; ?>
                                <?php if ($text): ?>
                                    <span class="pf-press__text"><?php echo esc_html( $text ); ?></span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
<?php endif; ?>



