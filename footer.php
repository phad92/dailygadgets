<?php
/**
 * The template for displaying the footer
 *
 * @package DailyGadget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dg_opt = static function ( $key, $default = '' ) {
	return function_exists( 'dg_get_option' ) ? dg_get_option( $key, $default ) : get_theme_mod( $key, $default );
};

$store_name       = $dg_opt( 'dailygadget_store_name', get_bloginfo( 'name' ) );
if ( empty( $store_name ) ) {
	$store_name = get_bloginfo( 'name' );
}
$footer_bio       = $dg_opt( 'dailygadget_footer_bio', get_bloginfo( 'description' ) );
$delivery_note    = $dg_opt( 'dailygadget_free_delivery_notice', __( 'Fast & reliable delivery right to your doorstep.', 'dailygadget' ) );
$showroom_address = $dg_opt( 'dailygadget_showroom_address', '' );
$business_hours   = $dg_opt( 'dailygadget_business_hours', '' );
$store_phone      = $dg_opt( 'dailygadget_store_phone', '' );
$store_email      = $dg_opt( 'dailygadget_store_email', '' );
$store_whatsapp   = $dg_opt( 'dailygadget_whatsapp_number', '' );
$clean_wa_phone   = preg_replace( '/[^0-9]/', '', (string) $store_whatsapp );

if ( function_exists( 'dg_get_whatsapp_url' ) ) {
	$wa_url = dg_get_whatsapp_url();
} elseif ( ! empty( $clean_wa_phone ) ) {
	$wa_url = 'https://api.whatsapp.com/send?phone=' . $clean_wa_phone;
} else {
	$wa_url = '';
}

$shop_url        = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
if ( empty( $shop_url ) ) {
	$shop_url = home_url( '/' );
}
$cart_url        = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : $shop_url;
$checkout_url    = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : $shop_url;
$account_url     = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$cart_count      = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
$enable_wishlist = (bool) $dg_opt( 'dailygadget_enable_wishlist', true );

$newsletter_heading  = $dg_opt( 'dailygadget_newsletter_heading', __( 'Stay Updated on New Arrivals & Offers', 'dailygadget' ) );
$newsletter_subtitle = $dg_opt( 'dailygadget_newsletter_subtitle', __( 'Subscribe to receive product launches, exclusive deals, and store updates.', 'dailygadget' ) );

$social_links = array(
	'instagram' => array(
		'label' => __( 'IG', 'dailygadget' ),
		'title' => __( 'Instagram', 'dailygadget' ),
		'url'   => $dg_opt( 'dailygadget_social_instagram', '' ),
	),
	'facebook'  => array(
		'label' => __( 'FB', 'dailygadget' ),
		'title' => __( 'Facebook', 'dailygadget' ),
		'url'   => $dg_opt( 'dailygadget_social_facebook', '' ),
	),
	'twitter'   => array(
		'label' => __( 'X', 'dailygadget' ),
		'title' => __( 'X / Twitter', 'dailygadget' ),
		'url'   => $dg_opt( 'dailygadget_social_twitter', '' ),
	),
	'tiktok'    => array(
		'label' => __( 'TT', 'dailygadget' ),
		'title' => __( 'TikTok', 'dailygadget' ),
		'url'   => $dg_opt( 'dailygadget_social_tiktok', '' ),
	),
	'youtube'   => array(
		'label' => __( 'YT', 'dailygadget' ),
		'title' => __( 'YouTube', 'dailygadget' ),
		'url'   => $dg_opt( 'dailygadget_social_youtube', '' ),
	),
);
?>

	<footer id="colophon" class="dg-site-footer bg-import-navy text-white pt-14 pb-24 md:pb-10">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

			<?php if ( ! empty( $newsletter_heading ) || ! empty( $newsletter_subtitle ) ) : ?>
			<!-- Footer Newsletter Signup -->
			<div class="dg-footer-newsletter bg-midnight-navy/70 border border-white/10 rounded-2xl p-6 sm:p-8 mb-12 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
				<div class="dg-footer-newsletter-copy max-w-xl">
					<?php if ( ! empty( $newsletter_heading ) ) : ?>
						<h3 class="font-serif text-xl sm:text-2xl font-bold text-white mb-1.5"><?php echo esc_html( $newsletter_heading ); ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $newsletter_subtitle ) ) : ?>
						<p class="text-sm text-white/75 leading-relaxed"><?php echo esc_html( $newsletter_subtitle ); ?></p>
					<?php endif; ?>
				</div>
				<form class="dg-newsletter-form flex flex-col sm:flex-row gap-3 w-full lg:w-auto lg:min-w-[380px]" method="post" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label for="dg-footer-newsletter-email" class="screen-reader-text"><?php esc_html_e( 'Email address', 'dailygadget' ); ?></label>
					<input id="dg-footer-newsletter-email" type="email" name="dg_newsletter_email" class="dg-newsletter-input flex-1 px-4 py-3 rounded-full bg-white text-gray-900 text-sm placeholder:text-gray-400 outline-none" placeholder="<?php esc_attr_e( 'Enter your email address...', 'dailygadget' ); ?>" required />
					<button type="submit" class="dg-newsletter-submit px-6 py-3 rounded-full bg-whatsapp hover:opacity-90 text-white font-semibold text-sm transition cursor-pointer whitespace-nowrap">
						<?php esc_html_e( 'Subscribe', 'dailygadget' ); ?>
					</button>
				</form>
			</div>
			<?php endif; ?>

			<!-- 4-Column Footer Grid -->
			<div class="dg-footer-top pb-10 border-b border-white/15">
				<div class="dg-footer-grid grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">

					<!-- Column 1: Brand Bio & Social Circles -->
					<div class="dg-footer-col dg-footer-brand-col">
						<h4 class="font-serif text-xl font-bold text-white mb-3"><?php echo esc_html( $store_name ); ?></h4>
						<?php if ( ! empty( $footer_bio ) ) : ?>
							<p class="dg-footer-bio text-sm text-white/75 leading-relaxed mb-4"><?php echo esc_html( $footer_bio ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $delivery_note ) ) : ?>
							<p class="dg-footer-delivery-note text-xs text-white/65 mb-4"><?php echo esc_html( $delivery_note ); ?></p>
						<?php endif; ?>

						<?php
						$has_socials = false;
						foreach ( $social_links as $s_item ) {
							if ( ! empty( $s_item['url'] ) ) {
								$has_socials = true;
								break;
							}
						}
						if ( $has_socials ) :
							?>
							<div class="dg-footer-socials flex flex-wrap items-center gap-2.5" aria-label="<?php esc_attr_e( 'Social Media Links', 'dailygadget' ); ?>">
								<?php foreach ( $social_links as $slug => $s_item ) : ?>
									<?php if ( ! empty( $s_item['url'] ) ) : ?>
										<a href="<?php echo esc_url( $s_item['url'] ); ?>" target="_blank" rel="noopener noreferrer" title="<?php echo esc_attr( $s_item['title'] ); ?>" aria-label="<?php echo esc_attr( $s_item['title'] ); ?>" class="dg-social-link dg-social-<?php echo esc_attr( $slug ); ?> inline-flex items-center justify-center w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition">
											<?php echo esc_html( $s_item['label'] ); ?>
										</a>
									<?php endif; ?>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>

					<!-- Column 2: Quick Links -->
					<div class="dg-footer-col">
						<h4 class="text-xs font-semibold uppercase tracking-widest text-white/60 mb-4"><?php esc_html_e( 'Quick Links', 'dailygadget' ); ?></h4>
						<ul class="dg-footer-links space-y-2.5 text-sm text-white/80">
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-white transition"><?php esc_html_e( 'Home', 'dailygadget' ); ?></a></li>
							<li><a href="<?php echo esc_url( $shop_url ); ?>" class="hover:text-white transition"><?php esc_html_e( 'All Products', 'dailygadget' ); ?></a></li>
							<?php if ( class_exists( 'WooCommerce' ) ) : ?>
								<li><a href="<?php echo esc_url( $account_url ); ?>" class="hover:text-white transition"><?php esc_html_e( 'My Orders & Account', 'dailygadget' ); ?></a></li>
								<li><a href="<?php echo esc_url( $cart_url ); ?>" class="hover:text-white transition"><?php esc_html_e( 'Shopping Cart', 'dailygadget' ); ?></a></li>
								<li><a href="<?php echo esc_url( $checkout_url ); ?>" class="hover:text-white transition"><?php esc_html_e( 'Checkout', 'dailygadget' ); ?></a></li>
							<?php endif; ?>
							<?php if ( $enable_wishlist ) : ?>
								<li>
									<button type="button" class="dg-footer-link-btn dg-open-wishlist hover:text-white transition cursor-pointer text-left">
										<?php esc_html_e( 'Saved Wishlist', 'dailygadget' ); ?>
									</button>
								</li>
							<?php endif; ?>
						</ul>
					</div>

					<!-- Column 3: Configurable Customer Support Links -->
					<div class="dg-footer-col">
						<h4 class="text-xs font-semibold uppercase tracking-widest text-white/60 mb-4"><?php esc_html_e( 'Support', 'dailygadget' ); ?></h4>
						<ul class="dg-footer-links space-y-2.5 text-sm text-white/80">
							<?php
							$rendered_support_links = 0;
							for ( $i = 1; $i <= 4; $i++ ) :
								$support_title = $dg_opt( "dailygadget_footer_support_title_{$i}", '' );
								$support_url   = $dg_opt( "dailygadget_footer_support_url_{$i}", '' );
								if ( ! empty( $support_title ) && ! empty( $support_url ) && '#' !== $support_url ) :
									++$rendered_support_links;
									?>
									<li><a href="<?php echo esc_url( $support_url ); ?>" class="hover:text-white transition"><?php echo esc_html( $support_title ); ?></a></li>
									<?php
								endif;
							endfor;

							if ( 0 === $rendered_support_links ) :
								?>
								<li><a href="<?php echo esc_url( $shop_url ); ?>" class="hover:text-white transition"><?php esc_html_e( 'Browse Catalog', 'dailygadget' ); ?></a></li>
								<li><a href="<?php echo esc_url( $account_url ); ?>" class="hover:text-white transition"><?php esc_html_e( 'Track Your Order', 'dailygadget' ); ?></a></li>
								<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="hover:text-white transition"><?php esc_html_e( 'Contact Support', 'dailygadget' ); ?></a></li>
								<?php
							endif;
							?>
						</ul>
					</div>

					<!-- Column 4: Contact Us -->
					<div class="dg-footer-col">
						<h4 class="text-xs font-semibold uppercase tracking-widest text-white/60 mb-4"><?php esc_html_e( 'Contact Us', 'dailygadget' ); ?></h4>
						<div class="space-y-2.5 text-sm text-white/80">
							<?php if ( ! empty( $showroom_address ) ) : ?>
								<p class="dg-footer-contact-item"><?php echo esc_html( $showroom_address ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $business_hours ) ) : ?>
								<p class="dg-footer-contact-item text-white/65 text-xs"><?php echo esc_html( $business_hours ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $store_phone ) ) : ?>
								<p class="dg-footer-contact-item">
									<strong class="text-white"><?php esc_html_e( 'Phone:', 'dailygadget' ); ?></strong>
									<a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $store_phone ) ); ?>" class="hover:text-white transition"><?php echo esc_html( $store_phone ); ?></a>
								</p>
							<?php endif; ?>
							<?php if ( ! empty( $store_email ) ) : ?>
								<p class="dg-footer-contact-item">
									<strong class="text-white"><?php esc_html_e( 'Email:', 'dailygadget' ); ?></strong>
									<a href="mailto:<?php echo esc_attr( $store_email ); ?>" class="hover:text-white transition break-all"><?php echo esc_html( $store_email ); ?></a>
								</p>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $wa_url ) ) : ?>
							<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-2 bg-whatsapp hover:opacity-90 text-white font-semibold text-xs px-4 py-2.5 rounded-full shadow-sm transition">
								<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'whatsapp' ) : ''; ?>
								<span><?php esc_html_e( 'Chat on WhatsApp', 'dailygadget' ); ?></span>
							</a>
						<?php endif; ?>
					</div>

				</div>
			</div>

			<!-- Footer Bottom -->
			<div class="dg-footer-bottom pt-6">
				<div class="dg-footer-bottom-inner flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white/65">
					<div class="dg-footer-copyright">
						&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $store_name ); ?>. <?php esc_html_e( 'All rights reserved.', 'dailygadget' ); ?>
					</div>
					<?php if ( ! empty( $delivery_note ) ) : ?>
						<div class="dg-footer-tagline">
							<?php echo esc_html( $delivery_note ); ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</footer>

	<?php if ( ! empty( $wa_url ) ) : ?>
	<!-- Floating Bottom-Right WhatsApp FAB -->
	<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="dg-whatsapp-fab fixed bottom-20 md:bottom-6 right-5 z-40 inline-flex items-center gap-2 bg-whatsapp hover:opacity-95 text-white font-semibold text-sm px-4 py-3 rounded-full shadow-lg transition transform hover:-translate-y-0.5" aria-label="<?php esc_attr_e( 'Chat with us on WhatsApp', 'dailygadget' ); ?>">
		<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'whatsapp' ) : ''; ?>
		<span class="hidden sm:inline"><?php esc_html_e( 'WhatsApp', 'dailygadget' ); ?></span>
	</a>
	<?php endif; ?>

	<!-- Mobile Navigation Drawer -->
	<div class="dg-mobile-overlay"></div>
	<aside class="dg-mobile-menu-drawer" aria-label="<?php esc_attr_e( 'Mobile Navigation Menu', 'dailygadget' ); ?>">
		<div class="dg-drawer-header">
			<h3 class="dg-drawer-title"><?php esc_html_e( 'Menu', 'dailygadget' ); ?></h3>
			<button type="button" class="dg-mobile-menu-close" aria-label="<?php esc_attr_e( 'Close menu', 'dailygadget' ); ?>">
				<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'close' ) : ''; ?>
			</button>
		</div>
		<div class="dg-drawer-body">
			<!-- Mobile Search with Predictive Results -->
			<div class="dg-mobile-search-wrap">
				<form role="search" method="get" class="dg-search-form dg-mobile-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" autocomplete="off">
					<input type="search" class="dg-search-input" placeholder="<?php esc_attr_e( 'Search products, gadgets...', 'dailygadget' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" aria-label="<?php esc_attr_e( 'Search products', 'dailygadget' ); ?>" />
					<?php if ( class_exists( 'WooCommerce' ) ) : ?>
						<input type="hidden" name="post_type" value="product" />
					<?php endif; ?>
					<button type="submit" class="dg-search-btn" aria-label="<?php esc_attr_e( 'Search', 'dailygadget' ); ?>">
						<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'search' ) : ''; ?>
					</button>
				</form>
				<div class="dg-search-results" role="region" aria-live="polite" hidden></div>
			</div>

			<!-- Primary Navigation Links -->
			<nav class="dg-mobile-nav" aria-label="<?php esc_attr_e( 'Mobile Navigation', 'dailygadget' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'menu_class'     => 'dg-mobile-menu-list',
							'container'      => false,
						)
					);
				} else {
					?>
					<ul class="dg-mobile-menu-list">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'HOME', 'dailygadget' ); ?></a></li>
						<li><a href="<?php echo esc_url( $shop_url ); ?>"><?php esc_html_e( 'SHOP ALL', 'dailygadget' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><?php esc_html_e( 'BLOG', 'dailygadget' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'ABOUT US', 'dailygadget' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'CONTACT', 'dailygadget' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</nav>

			<!-- Product Categories Section -->
			<?php
			if ( class_exists( 'WooCommerce' ) && taxonomy_exists( 'product_cat' ) ) :
				$mobile_cats = get_terms(
					array(
						'taxonomy'   => 'product_cat',
						'number'     => 12,
						'hide_empty' => false,
						'parent'     => 0,
					)
				);
				if ( ! empty( $mobile_cats ) && ! is_wp_error( $mobile_cats ) ) :
					?>
					<div class="dg-mobile-categories-section">
						<h4 class="dg-mobile-section-heading"><?php esc_html_e( 'Shop by Category', 'dailygadget' ); ?></h4>
						<ul class="dg-mobile-cat-list">
							<?php
							foreach ( $mobile_cats as $m_cat ) :
								if ( 'uncategorized' === $m_cat->slug ) {
									continue;
								}
								$m_cat_link = get_term_link( $m_cat );
								if ( is_wp_error( $m_cat_link ) ) {
									continue;
								}
								?>
								<li>
									<a href="<?php echo esc_url( $m_cat_link ); ?>">
										<span><?php echo esc_html( $m_cat->name ); ?></span>
										<span class="dg-cat-count"><?php echo esc_html( $m_cat->count ); ?></span>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>
			<?php endif; ?>

			<!-- WhatsApp Direct Contact -->
			<?php if ( ! empty( $wa_url ) ) : ?>
				<div class="dg-mobile-drawer-contact">
					<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="dg-btn dg-btn-whatsapp dg-btn-block">
						<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'whatsapp' ) : ''; ?>
						<span><?php esc_html_e( 'Chat on WhatsApp', 'dailygadget' ); ?></span>
					</a>
				</div>
			<?php endif; ?>
		</div>
	</aside>

	<!-- Mobile Sticky Bottom Navigation Bar -->
	<nav class="dg-mobile-bottom-bar md:hidden" aria-label="<?php esc_attr_e( 'Mobile quick navigation', 'dailygadget' ); ?>">
		<div class="dg-mobile-bottom-nav">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="dg-bottom-nav-item <?php echo is_front_page() ? 'active' : ''; ?>">
				<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'home' ) : ''; ?>
				<span><?php esc_html_e( 'Home', 'dailygadget' ); ?></span>
			</a>

			<a href="<?php echo esc_url( $shop_url ); ?>" class="dg-bottom-nav-item <?php echo ( function_exists( 'is_shop' ) && is_shop() ) ? 'active' : ''; ?>">
				<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'grid' ) : ''; ?>
				<span><?php esc_html_e( 'Shop', 'dailygadget' ); ?></span>
			</a>

			<?php if ( ! empty( $wa_url ) ) : ?>
				<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="dg-bottom-nav-item dg-bottom-nav-whatsapp">
					<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'whatsapp' ) : ''; ?>
					<span><?php esc_html_e( 'WhatsApp', 'dailygadget' ); ?></span>
				</a>
			<?php endif; ?>

			<a href="<?php echo esc_url( $cart_url ); ?>" class="dg-bottom-nav-item dg-open-minicart dg-cart-toggle-btn" aria-controls="dg-minicart-drawer">
				<span class="dg-action-icon">
					<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'cart' ) : ''; ?>
					<span class="dg-action-badge dg-cart-count"><?php echo esc_html( $cart_count ); ?></span>
				</span>
				<span><?php esc_html_e( 'Cart', 'dailygadget' ); ?></span>
			</a>

			<a href="<?php echo esc_url( $account_url ); ?>" class="dg-bottom-nav-item">
				<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'user' ) : ''; ?>
				<span><?php esc_html_e( 'Account', 'dailygadget' ); ?></span>
			</a>
		</div>
	</nav>

</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
