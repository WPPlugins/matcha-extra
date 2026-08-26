<?php

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
if (!class_exists('WooCommerce')) {
    if (is_customize_preview()) {
        echo '<section class="pf-woo" style="padding: 40px; text-align: center; border: 2px dashed #ccc; margin: 20px 0;"><p><strong>WooCommerce Section:</strong> WooCommerce plugin is not active.</p></section>';
    }
    return;
}

// Get WooCommerce settings from the Customizer
$pawfect_woocommerce_enabled = (bool) get_theme_mod('pawfect_woocommerce_enabled', true);
if (!$pawfect_woocommerce_enabled) {
	return;
}

$title = get_theme_mod('pawfect_woocommerce_title', __('Featured Products', 'pawfect'));
$subtitle = get_theme_mod('pawfect_woocommerce_subtitle', __('Featured Products', 'pawfect'));
$desc = get_theme_mod('pawfect_woocommerce_area_des', '');
$autoplay = get_theme_mod('pawfect_woocommerce_autoplay', 1);
$columns = get_theme_mod('pawfect_woocommerce_column_layout', 3);
$container_size = get_theme_mod('pawfect_woocommerce_container_size', 'container');
$container_class = $container_size === 'container' ? 'pawfect-container' : 'pawfect-container-full';
$card_style = get_theme_mod('pawfect_woocommerce_card_style', 'classic');

$autoplay_delay   = '5000';

wp_localize_script('pawfect-main', 'pawfectWooOptions', [
    'autoplay'      => $autoplay ? ['delay' => (int) $autoplay_delay, 'disableOnInteraction' => false] : false,
    'slidesPerView' => (int) $columns,
]);

// Query WooCommerce products (exclude hidden)
$args = array(
	'post_type' => 'product',
	'posts_per_page' => 8,
	'tax_query' => array(
		array(
			'taxonomy' => 'product_visibility',
			'field' => 'name',
			'terms' => array('exclude-from-catalog'),
			'operator' => 'NOT IN',
		),
	),
);

$products = new WP_Query($args);
?>

<?php if ($products->have_posts()): ?>
	<!-- Premium Minimal WooCommerce Section -->
	<?php $bg_class = get_query_var('pawfect_section_bg', 'pawfect-section-bg-even'); ?>
	<?php 
	$color_scheme = get_theme_mod('pawfect_theme_woocommerce_section_color_scheme', 'pf-color-scheme-1'); 
	?>
	<section class="<?php echo esc_attr($color_scheme); ?> <?php echo esc_attr($bg_class); ?> pf-woo pf-woo-section">

		<div class="<?php echo esc_attr($container_class); ?> pf-woo__container">
			<?php if ($title || $desc || $subtitle): ?>
				<div class="pf-woo__header">
					<div class="pf-woo__header-text">

						<!-- Minimal Section Badge -->
						<?php if ( ! empty( $subtitle ) && trim( $subtitle ) !== '' && strtolower(trim($subtitle)) !== strtolower(trim($title)) ) : ?>
							<div class="pawfect-woocommerce-subtitle-wrapper pf-woo__subtitle-wrapper">
								<div class="pf-woo__badge">
									<div class="pf-woo__badge-line"></div>
									<span class="pf-woo__badge-text"><?php echo esc_html( $subtitle ); ?></span>
									<div class="pf-woo__badge-line"></div>
								</div>
							</div>
						<?php endif; ?>

						<?php if ($title): ?>
							<h2 class="pf-woo__title">
								<?php echo esc_html($title); ?>
							</h2>
						<?php endif; ?>

						<?php if ($desc && strtolower(trim($desc)) !== strtolower(trim($title))): ?>
							<p class="pf-woo__desc">
								<?php echo esc_html($desc); ?>
							</p>
						<?php endif; ?>
					</div>

					<!-- Header Navigation Controls Pair (matching Testimonial section) -->
					<div class="pf-testimonial__nav-wrap pf-woo__nav-wrap">
						<div class="pawfect-woo-pagination pf-woo-pagination swiper-pagination-fraction"></div>
						<div class="pf-testimonial__nav-group pf-woo__nav-group">
							<button class="pf-testimonial__nav-btn pf-woo-nav pf-woo-nav--prev pf-woo-prev" aria-label="<?php esc_attr_e( 'Previous slide', 'pawfect' ); ?>">
								<svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
								</svg>
							</button>
							<button class="pf-testimonial__nav-btn pf-woo-nav pf-woo-nav--next pf-woo-next" aria-label="<?php esc_attr_e( 'Next slide', 'pawfect' ); ?>">
								<svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
									<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
								</svg>
							</button>
						</div>
					</div>
				</div>
			<?php endif; ?>

			<!-- Product Carousel -->
			<div class="swiper pawfect-product-swiper pf-woo__swiper"
				data-autoplay="<?php echo esc_attr( $autoplay ? 'true' : 'false' ); ?>" data-columns="<?php echo esc_attr($columns); ?>">
				<div class="swiper-wrapper">
					<?php while ($products->have_posts()):
						$products->the_post();
						global $product; ?>

						<!-- Product Card -->
						<div class="swiper-slide pf-woo__slide">
							<?php if ($card_style === 'modern'): ?>
								<!-- Modern Product Card (Shop by Category Style) -->
								<div class="pf-woo-card">

									<!-- Subtle Background Glow Effect -->
									<div class="pf-woo-card__glow"></div>

									<a href="<?php the_permalink(); ?>" class="pf-woo-card__link">
										<!-- Product Image -->
										<div class="pf-woo-card__img-wrap">
											<?php echo wp_kses_post( $product->get_image('woocommerce_thumbnail', [
												'class' => 'pf-woo-card__img'
											]) ); ?>

											<!-- Consistent Sale Badge -->
											<?php if ($product->is_on_sale()): ?>
												<span class="pf-woo-card__sale-badge">
													<?php echo esc_html__( 'SALE', 'pawfect' ); ?>
												</span>
											<?php endif; ?>

											<!-- Gradient Overlay -->
											<div class="pf-woo-card__overlay-bottom"></div>

											<!-- Hover Overlay -->
											<div class="pf-woo-card__overlay-hover"></div>

											<!-- Add to Cart Button -->
											<div class="pf-woo-card__btn-wrap">
												<?php
												// Check if product is in cart
												$in_cart = false;
												if (function_exists('WC') && WC()->cart && !WC()->cart->is_empty()) {
													foreach (WC()->cart->get_cart() as $cart_item) {
														if ($cart_item['product_id'] == $product->get_id()) {
															$in_cart = true;
															break;
														}
													}
												}
												?>
												<button type="button"
												   class="pf-btn pf-btn--primary pf-woo-card__add-btn pawfect-ajax-add-to-cart"
												   data-product-id="<?php echo esc_attr( $product->get_id() ); ?>"
												   data-product-sku="<?php echo esc_attr($product->get_sku()); ?>"
												   data-quantity="1">
													<span class="pf-woo-card__btn-text"><?php echo esc_html( $in_cart ? __('Added to Cart', 'pawfect') : __('Add to Cart', 'pawfect') ); ?></span>
													<svg class="pf-woo-card__btn-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
														<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m0 0h8"></path>
													</svg>
												</button>
											</div>
										</div>

										<!-- Product Content -->
										<div class="pf-woo-card__content">
											<h3 class="pf-woo-card__title">
												<?php the_title(); ?>
											</h3>
											<div class="pf-woo-card__price">
												<?php echo wp_kses_post( $product->get_price_html() ); ?>
											</div>

											<!-- Arrow Icon -->
											<div class="pf-woo-card__action">
												<span class="pf-woo-card__action-text"><?php esc_html_e( 'View Product', 'pawfect' ); ?></span>
												<svg class="pf-woo-card__action-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
													<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
												</svg>
											</div>
										</div>
									</a>
								</div>
							<?php else: ?>
								<!-- Classic Product Card (Horizontal Layout Style) -->
								<div class="pf-woo-list">

									<!-- Subtle Accent Line -->
									<div class="pf-woo-list__accent"></div>

									<!-- Content Container -->
									<div class="pf-woo-list__inner">

										<!-- Product Image Container -->
										<div class="pf-woo-list__img-wrap">
												<a href="<?php the_permalink(); ?>" class="pf-woo-list__img-link">
													<?php echo wp_kses_post( $product->get_image('woocommerce_thumbnail', [
														'class' => 'pf-woo-list__img'
													]) ); ?>
												</a>
										</div>

										<!-- Text Content -->
										<div class="pf-woo-list__content">
											<!-- Product Title -->
											<h3 class="pf-woo-list__title">
												<a href="<?php the_permalink(); ?>" class="pf-woo-list__title-link">
													<?php the_title(); ?>
												</a>
											</h3>

											<!-- Product Price -->
											<div class="pf-woo-list__price">
												<?php echo wp_kses_post( $product->get_price_html() ); ?>
											</div>

											<!-- Product Short Description -->
											<?php if ($product->get_short_description()): ?>
												<p class="pf-woo-list__desc">
													<?php echo esc_html( wp_strip_all_tags($product->get_short_description()) ); ?>
												</p>
											<?php endif; ?>
										</div>

										<!-- Minimal Arrow Indicator -->
										<div class="pf-woo-list__arrow-wrap">
											<svg class="pf-woo-list__arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
												<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
											</svg>
										</div>
									</div>

									<!-- Sale Badge (if on sale) -->
									<?php if ($product->is_on_sale()): ?>
										<span class="pf-woo-list__sale-badge">
											<?php echo esc_html__( 'SALE', 'pawfect' ); ?>
										</span>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</div>
					<?php endwhile;
					wp_reset_postdata(); ?>
				</div>

				<div class="swiper-pagination pf-woo-pagination"></div>
			</div>
		</div>
	</section>
<?php endif; ?>
