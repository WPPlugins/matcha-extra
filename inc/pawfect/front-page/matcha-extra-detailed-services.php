<?php
/**
 * Template Part: Detailed Services Section (Pro Only)
 *
 * @package Pawfect
 * @subpackage Matcha_Extra
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Get section settings from Customizer
$pawfect_services_enabled = (bool) get_theme_mod( 'pawfect_detailed_services_enabled', true );
if ( ! $pawfect_services_enabled ) {
    return;
}

// Check if Pro is active
$is_pro = apply_filters( 'pawfect_is_pro_active', false );
if ( ! $is_pro && ! is_customize_preview() ) {
    return;
}

$services_subtitle = get_theme_mod( 'pawfect_detailed_services_badge', esc_html__( 'OUR PACKAGES', 'pawfect' ) );
$services_title    = get_theme_mod( 'pawfect_detailed_services_title', esc_html__( 'Comprehensive Care For Every Pet', 'pawfect' ) );
$services_desc     = get_theme_mod( 'pawfect_detailed_services_desc', esc_html__( 'Choose the perfect care routine or package tailored to your furry friend\'s lifestyle, health, and happiness.', 'pawfect' ) );
$services_content  = get_theme_mod( 'pawfect_detailed_services_content' );

// Column layout
$column_layout = get_theme_mod( 'pawfect_detailed_services_column_layout', 'col-md-4' );
$grid_cols_class = 'pf-detailed-services__grid--cols-3'; // Default 3 cols
if ( $column_layout === 'col-md-6' ) {
    $grid_cols_class = 'pf-detailed-services__grid--cols-2';
} elseif ( $column_layout === 'col-md-3' ) {
    $grid_cols_class = 'pf-detailed-services__grid--cols-4';
}

// Decode items
$service_items = array();
if ( ! empty( $services_content ) ) {
    if ( is_string( $services_content ) ) {
        $decoded = json_decode( wp_unslash( $services_content ), true );
        if ( ! is_array( $decoded ) || empty( $decoded ) ) {
            $decoded = json_decode( $services_content, true );
        }
        $service_items = is_array( $decoded ) ? $decoded : array();
    } elseif ( is_array( $services_content ) ) {
        $service_items = $services_content;
    }
}

if ( empty( $service_items ) ) {
    // Default fallback packages
    $service_items = array(
        array(
            'title'       => esc_html__( 'Essential Bath & Brush', 'pawfect' ),
            'subtitle'    => esc_html__( 'BASIC CARE', 'pawfect' ),
            'text_two'    => '$35.00',
            'text_three'  => '45 Mins',
            'text'        => "Gentle Hypoallergenic Bath\nBlow Dry & Thorough Brush Out\nNail Trimming & Buffing\nEar Cleaning & Check\nNatural Paw Balm Treatment",
            'button_text' => esc_html__( 'Book Appointment', 'pawfect' ),
            'link'        => '#booking',
            'choice'      => 'customizer_repeater_icon',
            'icon_value'  => 'fas fa-shower',
            'open_new_tab'=> 'no',
            'id'          => 'customizer_repeater_srv_001',
        ),
        array(
            'title'       => esc_html__( 'Full Spa & Styling', 'pawfect' ),
            'subtitle'    => esc_html__( '★ MOST POPULAR', 'pawfect' ),
            'text_two'    => '$65.00',
            'text_three'  => '75 Mins',
            'text'        => "Everything in Essential Package\nBreed-Specific Haircut & Styling\nDeep Conditioning Coat Mask\nTeeth Brushing & Breath Spray\nScented Organic Finishing Mist",
            'button_text' => esc_html__( 'Book Appointment', 'pawfect' ),
            'link'        => '#booking',
            'choice'      => 'customizer_repeater_icon',
            'icon_value'  => 'fas fa-cut',
            'open_new_tab'=> 'yes', // Featured flag
            'id'          => 'customizer_repeater_srv_002',
        ),
        array(
            'title'       => esc_html__( 'VIP Wellness & Dental', 'pawfect' ),
            'subtitle'    => esc_html__( 'COMPLETE PACKAGE', 'pawfect' ),
            'text_two'    => '$95.00',
            'text_three'  => '90 Mins',
            'text'        => "Full Spa Styling Included\nUltrasonic Dental Tartar Clean\nHydrotherapy Skin Treatment\nFlea & Tick Preventative Rinse\nComplimentary Bandana & Treat",
            'button_text' => esc_html__( 'Book Appointment', 'pawfect' ),
            'link'        => '#booking',
            'choice'      => 'customizer_repeater_icon',
            'icon_value'  => 'fas fa-stethoscope',
            'open_new_tab'=> 'no',
            'id'          => 'customizer_repeater_srv_003',
        ),
    );
}

$bg_class = get_query_var( 'pawfect_section_bg', 'pawfect-section-bg-even' );

// Add customizer partial wrapper for live preview tracking
if ( is_customize_preview() ) {
    echo '<div class="pf-detailed-services-wrapper" data-customize-partial-id="pawfect_detailed_services_content" data-customize-partial-type="widget" data-customize-partial-placement-context="frontpage">';
}
?>
<section class="pf-detailed-services pf-section-wrapper <?php echo esc_attr( $bg_class ); ?>">
    <div class="pf-container pf-detailed-services__inner">

        <!-- Section Heading -->
        <div class="pf-detailed-services__header">
            <?php if ( ! empty( $services_subtitle ) && trim( $services_subtitle ) !== '' ) : ?>
                <div class="pf-badge">
                    <div class="pf-badge__line"></div>
                    <span class="pf-badge__text"><?php echo esc_html( $services_subtitle ); ?></span>
                    <div class="pf-badge__line"></div>
                </div>
            <?php endif; ?>

            <?php if ( ! empty( $services_title ) ) : ?>
                <h2 class="pf-detailed-services__title">
                    <?php echo esc_html( $services_title ); ?>
                </h2>
            <?php endif; ?>

            <?php if ( ! empty( $services_desc ) ) : ?>
                <p class="pf-detailed-services__desc">
                    <?php echo esc_html( $services_desc ); ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Service Cards Grid -->
        <div class="pf-detailed-services__grid <?php echo esc_attr( $grid_cols_class ); ?>">
            <?php foreach ( $service_items as $index => $item ) :
                $title       = ! empty( $item['title'] ) ? esc_html( $item['title'] ) : '';
                $badge_tag   = ! empty( $item['subtitle'] ) ? esc_html( $item['subtitle'] ) : '';
                $price       = ! empty( $item['text_two'] ) ? esc_html( $item['text_two'] ) : '';
                $duration    = ! empty( $item['text_three'] ) ? esc_html( $item['text_three'] ) : '';
                $features_raw= ! empty( $item['text'] ) ? $item['text'] : '';
                $image_url   = ! empty( $item['image_url'] ) ? esc_url( $item['image_url'] ) : '';
                $icon        = ! empty( $item['icon_value'] ) ? esc_attr( $item['icon_value'] ) : '';
                $svg_code    = ! empty( $item['svg_code'] ) ? $item['svg_code'] : '';
                $choice      = ! empty( $item['choice'] ) ? esc_attr( $item['choice'] ) : '';
                $button_text = ! empty( $item['button_text'] ) ? esc_html( $item['button_text'] ) : esc_html__( 'Book Appointment', 'pawfect' );
                $link        = ! empty( $item['link'] ) ? esc_url( $item['link'] ) : '#';
                $is_featured = ( ! empty( $item['open_new_tab'] ) && ( $item['open_new_tab'] === 'yes' || $item['open_new_tab'] === '1' ) );
                
                // Clean up badge tag (e.g. fix raw U2605 unicode string to star icon)
                $badge_tag = str_ireplace( array( 'U2605', '\u2605' ), '★', $badge_tag );

                // Parse checklist items with robust newline and bullet support
                $features_raw_clean = html_entity_decode( wp_unslash( $features_raw ) );
                $features = array_filter( array_map( 'trim', preg_split( '/<br\s*\/?>|\r\n|\r|\n|\\\\n|•/', $features_raw_clean ) ) );
                ?>

                <div class="pf-service-card <?php echo $is_featured ? 'pf-service-card--featured' : ''; ?>"
                     <?php if ( function_exists( 'pawfect_get_aos_attrs' ) ) { echo pawfect_get_aos_attrs( 'fade-up', 600, 300 + ( $index * 120 ) ); } ?>>
                    
                    <?php if ( $is_featured && ! empty( $badge_tag ) ) : ?>
                        <div class="pf-service-card__badge-pill">
                            <span><?php echo esc_html( $badge_tag ); ?></span>
                        </div>
                    <?php endif; ?>

                    <div class="pf-service-card__inner">

                        <!-- Top Icon or Image Area -->
                        <div class="pf-service-card__top">
                            <div class="pf-service-card__icon-box <?php echo $is_featured ? 'pf-service-card__icon-box--featured' : ''; ?>">
                                <?php if ( ( $choice === 'customizer_repeater_image' || ( empty( $icon ) && empty( $svg_code ) ) ) && ! empty( $image_url ) ) : ?>
                                    <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" class="pf-service-card__image" />
                                <?php elseif ( $choice === 'customizer_repeater_svg' && ! empty( $svg_code ) ) : ?>
                                    <div class="pf-service-card__svg">
                                        <?php if ( function_exists( 'pawfect_sanitize_svg' ) ) { echo pawfect_sanitize_svg( $svg_code ); } else { echo wp_kses_post( $svg_code ); } ?>
                                    </div>
                                <?php elseif ( ! empty( $icon ) ) : ?>
                                    <i class="<?php echo esc_attr( $icon ); ?> pf-service-card__icon"></i>
                                <?php elseif ( ! empty( $image_url ) ) : ?>
                                    <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $title ); ?>" class="pf-service-card__image" />
                                <?php else : ?>
                                    <i class="fas fa-paw pf-service-card__icon"></i>
                                <?php endif; ?>
                            </div>

                            <?php if ( ! $is_featured && ! empty( $badge_tag ) ) : ?>
                                <span class="pf-service-card__tag"><?php echo esc_html( $badge_tag ); ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- Service Title & Duration -->
                        <div class="pf-service-card__heading">
                            <?php if ( $title ) : ?>
                                <h3 class="pf-service-card__title"><?php echo esc_html( $title ); ?></h3>
                            <?php endif; ?>

                            <?php if ( $duration ) : ?>
                                <div class="pf-service-card__duration">
                                    <svg class="pf-service-card__clock-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="15" height="15">
                                        <circle cx="12" cy="12" r="9" stroke-width="2"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 7v5l3 2"/>
                                    </svg>
                                    <span><?php echo esc_html( $duration ); ?></span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Price Tag -->
                        <?php if ( $price ) : ?>
                            <div class="pf-service-card__price-wrap">
                                <span class="pf-service-card__price"><?php echo esc_html( $price ); ?></span>
                            </div>
                        <?php endif; ?>

                        <div class="pf-service-card__divider"></div>

                        <!-- Feature Checklist -->
                        <?php if ( ! empty( $features ) ) : ?>
                            <ul class="pf-service-card__checklist">
                                <?php foreach ( $features as $feature ) : ?>
                                    <li class="pf-service-card__feature-item">
                                        <span class="pf-service-card__check-circle">
                                            <svg class="pf-service-card__check-svg" fill="none" stroke="currentColor" viewBox="0 0 24 24" width="14" height="14">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        </span>
                                        <span class="pf-service-card__feature-text"><?php echo esc_html( $feature ); ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                        <!-- Booking Action Button -->
                        <?php if ( $button_text ) : ?>
                            <div class="pf-service-card__footer">
                                <a href="<?php echo esc_url( $link ); ?>" class="pf-service-card__btn <?php echo $is_featured ? 'pf-service-card__btn--featured' : ''; ?>">
                                    <span><?php echo esc_html( $button_text ); ?></span>
                                </a>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</section>
<?php
// Close customizer partial wrapper
if ( is_customize_preview() ) {
    echo '</div>';
}

