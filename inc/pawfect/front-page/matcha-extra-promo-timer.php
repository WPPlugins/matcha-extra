<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Pro only section
if ( ! apply_filters( 'pawfect_is_pro_active', false ) ) {
    return;
}

$title = get_theme_mod('pawfect_promo_timer_title', "Don't Sleep On This Sale!");
$subtitle = get_theme_mod('pawfect_promo_timer_subtitle', __( 'Limited Time', 'pawfect' ));
$desc = get_theme_mod('pawfect_promo_timer_desc', __( 'Our semi-annual sale ends soon — grab your favorite picks before time runs out.', 'pawfect' ));
$desc_color = get_theme_mod('pawfect_promo_timer_desc_color', '#ffffff');
$button_text = get_theme_mod('pawfect_promo_timer_button_text', __( 'SHOP NOW', 'pawfect' ));
$button_link = get_theme_mod('pawfect_promo_timer_button_link', '#');
$button_target = get_theme_mod('pawfect_promo_timer_button_target', '_self');
$bg_image = get_theme_mod( 'pawfect_promo_timer_bg_image', get_template_directory_uri() . '/assets/images/placeholder-wide.svg' );
$timer_date = get_theme_mod('pawfect_promo_timer_date');

// If no timer date is set or expired, compute a display fallback without writing to DB on frontend GET.
if ( empty( $timer_date ) || strtotime( $timer_date ) <= time() ) {
    $timer_date = gmdate( 'Y-m-d H:i', strtotime( '+1 week' ) );
}

?>

<!-- Enhanced Don't Sleep On This Sale Section -->
<?php 
$color_scheme = get_theme_mod('pawfect_theme_promo_timer_color_scheme', 'pf-color-scheme-1');
$bg_class = get_query_var('pawfect_section_bg', 'pawfect-section-bg-even');
?>
<section class="<?php echo esc_attr($color_scheme); ?> pf-promo-timer pawfect-countdown-sale <?php echo esc_attr($bg_class); ?>"
         style="background-image: url('<?php echo esc_url($bg_image); ?>')">

    <!-- Enhanced Background Overlay -->
    <div class="pf-promo-timer__overlay"></div>

    <!-- Animated Background Elements -->
    <div class="pf-promo-timer__bg-effects">
        <div class="pf-promo-timer__blob-1"></div>
        <div class="pf-promo-timer__blob-2"></div>
    </div>

    <!-- Enhanced Content Container -->
    <div class="pf-promo-timer__inner pawfect-container">

        <!-- Left Content -->
        <div class="pf-promo-timer__content pawfect-promo-timer-heading">

            <!-- Consistent Section Badge -->
            <?php if ( ! empty( $subtitle ) && trim( $subtitle ) !== '' ) : ?>
            <div class="pf-promo-timer__badge">
                <div class="pf-promo-timer__badge-line"></div>
                <span class="pf-promo-timer__badge-text"><?php echo esc_html( $subtitle ); ?></span>
                <div class="pf-promo-timer__badge-line"></div>
            </div>
            <?php endif; ?>

            <?php if ($title): ?>
                <h2 class="pf-promo-timer__title">
                    <?php echo esc_html($title); ?>
                </h2>
            <?php endif; ?>

            <?php if ($desc): ?>
                <p class="pf-promo-timer__desc pawfect-promo-timer-desc"
                   <?php echo function_exists( 'pawfect_get_aos_attrs' ) ? pawfect_get_aos_attrs('fade-right', 600, 100) : ''; ?>>
                    <?php echo esc_html($desc); ?>
                </p>
            <?php endif; ?>

            <?php if ($button_text && $button_link): ?>
                <a href="<?php echo esc_url($button_link); ?>" target="<?php echo esc_attr($button_target); ?>"
                   class="pawfect-btn pawfect-btn-primary"
                   <?php echo function_exists( 'pawfect_get_aos_attrs' ) ? pawfect_get_aos_attrs('fade-right', 600, 200) : ''; ?>>
                    <span><?php echo esc_html($button_text); ?></span>
                </a>
            <?php endif; ?>
        </div>

        <!-- Minimal Countdown Timer -->
        <div class="pawfect-countdown-container" data-countdown-date="<?php echo esc_attr($timer_date); ?>"
             <?php echo function_exists( 'pawfect_get_aos_attrs' ) ? pawfect_get_aos_attrs('fade-left', 800, 300) : ''; ?>>
            <div class="pf-promo-timer__countdown-wrap">
                <h3 class="pf-promo-timer__countdown-title">
                    <?php echo esc_html__( 'Sale Ends In', 'pawfect' ); ?>
                </h3>
            </div>

            <div class="pf-promo-timer__countdown-grid">
                <div class="pf-promo-timer__countdown-item pawfect-countdown-item">
                    <div id="cd-days" class="pf-promo-timer__countdown-number">00</div>
                    <div class="pf-promo-timer__countdown-label"><?php echo esc_html__( 'Days', 'pawfect' ); ?></div>
                </div>
                <div class="pf-promo-timer__countdown-sep">:</div>
                <div class="pf-promo-timer__countdown-item pawfect-countdown-item">
                    <div id="cd-hours" class="pf-promo-timer__countdown-number">00</div>
                    <div class="pf-promo-timer__countdown-label"><?php echo esc_html__( 'Hours', 'pawfect' ); ?></div>
                </div>
                <div class="pf-promo-timer__countdown-sep">:</div>
                <div class="pf-promo-timer__countdown-item pawfect-countdown-item">
                    <div id="cd-minutes" class="pf-promo-timer__countdown-number">00</div>
                    <div class="pf-promo-timer__countdown-label"><?php echo esc_html__( 'Min', 'pawfect' ); ?></div>
                </div>
                <div class="pf-promo-timer__countdown-sep">:</div>
                <div class="pf-promo-timer__countdown-item pawfect-countdown-item">
                    <div id="cd-seconds" class="pf-promo-timer__countdown-number">00</div>
                    <div class="pf-promo-timer__countdown-label"><?php echo esc_html__( 'Sec', 'pawfect' ); ?></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if ($timer_date): ?>
    <script>
       (function () {
           var daysEl = document.getElementById("cd-days");
           var hoursEl = document.getElementById("cd-hours");
           var minsEl = document.getElementById("cd-minutes");
           var secsEl = document.getElementById("cd-seconds");
           if (!daysEl || !hoursEl || !minsEl || !secsEl) {
               return;
           }
           <?php
           $timer_iso_ts = strtotime( $timer_date );
           $timer_iso    = false !== $timer_iso_ts ? gmdate( 'Y-m-d\TH:i:s\Z', $timer_iso_ts ) : str_replace( ' ', 'T', $timer_date );
           ?>
           var endTime = new Date("<?php echo esc_js( $timer_iso ); ?>").getTime();
           var timerInterval = setInterval(function () {
               var now = new Date().getTime();
               var distance = endTime - now;
               if (distance < 0) {
                   clearInterval(timerInterval);
                   return;
               }
               var days = Math.floor(distance / (1000 * 60 * 60 * 24));
               var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
               var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
               var seconds = Math.floor((distance % (1000 * 60)) / 1000);
               daysEl.textContent = days.toString().padStart(2, '0');
               hoursEl.textContent = hours.toString().padStart(2, '0');
               minsEl.textContent = minutes.toString().padStart(2, '0');
               secsEl.textContent = seconds.toString().padStart(2, '0');
           }, 1000);
       })();
    </script>
<?php endif; ?>
