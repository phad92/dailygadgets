<?php
/**
 * The header for the theme
 *
 * @package DailyGadget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dg_opt = static function ( $key, $default = '' ) {
	return function_exists( 'dg_get_option' ) ? dg_get_option( $key, $default ) : get_theme_mod( $key, $default );
};

$store_name        = $dg_opt( 'dailygadget_store_name', get_bloginfo( 'name' ) );
if ( empty( $store_name ) ) {
	$store_name = get_bloginfo( 'name' );
}
$store_tagline     = $dg_opt( 'dailygadget_store_tagline', get_bloginfo( 'description' ) );
$announcement_text = $dg_opt( 'dailygadget_announcement_text', __( 'Fast Delivery & Quality Guaranteed!', 'dailygadget' ) );
$showroom_address  = $dg_opt( 'dailygadget_showroom_address', '' );
$business_hours    = $dg_opt( 'dailygadget_business_hours', '' );
$store_phone       = $dg_opt( 'dailygadget_store_phone', '' );
$store_email       = $dg_opt( 'dailygadget_store_email', '' );
$store_whatsapp    = $dg_opt( 'dailygadget_whatsapp_number', '' );
$clean_wa_phone    = preg_replace( '/[^0-9]/', '', (string) $store_whatsapp );

if ( function_exists( 'dg_get_whatsapp_url' ) ) {
	$wa_url = dg_get_whatsapp_url();
} elseif ( ! empty( $clean_wa_phone ) ) {
	$wa_url = 'https://api.whatsapp.com/send?phone=' . $clean_wa_phone;
} else {
	$wa_url = '';
}

$shop_url          = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
if ( empty( $shop_url ) ) {
	$shop_url = home_url( '/' );
}
$cart_url          = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : $shop_url;
$checkout_url      = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : $shop_url;
$account_url       = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$cart_count        = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
$account_display   = $dg_opt( 'dailygadget_account_display', 'icon_only' );
$enable_wishlist   = (bool) $dg_opt( 'dailygadget_enable_wishlist', true );
$enable_wa_header  = (bool) $dg_opt( 'dailygadget_enable_whatsapp_header', true );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'font-sans text-gray-900 bg-white antialiased' ); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'dailygadget' ); ?></a>

	<?php if ( ! empty( $announcement_text ) || ! empty( $wa_url ) ) : ?>
	<!-- Tier 1: Midnight Navy Dismissible Announcement Bar -->
	<div class="dg-announcement-bar bg-midnight-navy text-white text-xs sm:text-sm py-2 px-4 relative z-50">
		<div class="max-w-7xl mx-auto flex items-center justify-center gap-3 pr-8 text-center">
			<?php if ( ! empty( $announcement_text ) ) : ?>
				<span class="font-medium tracking-wide"><?php echo esc_html( $announcement_text ); ?></span>
			<?php endif; ?>
			<?php if ( ! empty( $wa_url ) ) : ?>
				<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 bg-whatsapp hover:opacity-90 text-white font-semibold text-xs px-3 py-1 rounded-full transition whitespace-nowrap">
					<span><?php esc_html_e( 'Chat now', 'dailygadget' ); ?></span>
					<span aria-hidden="true">&rarr;</span>
				</a>
			<?php endif; ?>
			<button type="button" class="dg-announcement-dismiss absolute right-3 top-1/2 -translate-y-1/2 text-white/70 hover:text-white p-1 leading-none text-base font-bold cursor-pointer" aria-label="<?php esc_attr_e( 'Dismiss announcement', 'dailygadget' ); ?>">
				&times;
			</button>
		</div>
	</div>
	<?php endif; ?>

	<?php if ( ! empty( $showroom_address ) || ! empty( $business_hours ) || ! empty( $store_phone ) || ! empty( $store_email ) || ! empty( $wa_url ) ) : ?>
	<!-- Tier 2: Import Navy Utility Bar -->
	<div class="dg-utility-bar bg-import-navy text-white/90 text-xs py-2 px-4 hidden md:block border-b border-white/10">
		<div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
			<div class="flex items-center gap-4 truncate">
				<?php if ( ! empty( $showroom_address ) ) : ?>
					<span class="inline-flex items-center gap-1.5 truncate">
						<span aria-hidden="true">&#128205;</span>
						<span><?php echo esc_html( $showroom_address ); ?></span>
					</span>
				<?php endif; ?>
				<?php if ( ! empty( $showroom_address ) && ! empty( $business_hours ) ) : ?>
					<span class="text-white/30" aria-hidden="true">|</span>
				<?php endif; ?>
				<?php if ( ! empty( $business_hours ) ) : ?>
					<span class="inline-flex items-center gap-1.5 truncate">
						<span aria-hidden="true">&#128338;</span>
						<span><?php echo esc_html( $business_hours ); ?></span>
					</span>
				<?php endif; ?>
			</div>

			<div class="flex items-center gap-4 shrink-0">
				<a href="<?php echo esc_url( $account_url ); ?>" class="!text-white/90 hover:!text-white transition" style="color: rgba(255, 255, 255, 0.9);">
					<?php esc_html_e( 'Track Order', 'dailygadget' ); ?>
				</a>
				<?php if ( ! empty( $store_phone ) ) : ?>
					<a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $store_phone ) ); ?>" class="!text-white/90 hover:!text-white transition" style="color: rgba(255, 255, 255, 0.9);">
						<?php echo esc_html( $store_phone ); ?>
					</a>
				<?php endif; ?>
				<?php if ( ! empty( $store_email ) ) : ?>
					<a href="mailto:<?php echo esc_attr( $store_email ); ?>" class="!text-white/90 hover:!text-white transition" style="color: rgba(255, 255, 255, 0.9);">
						<?php echo esc_html( $store_email ); ?>
					</a>
				<?php endif; ?>
				<?php if ( ! empty( $wa_url ) && $enable_wa_header ) : ?>
					<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 bg-whatsapp hover:opacity-90 !text-white font-semibold px-2.5 py-0.5 rounded-full transition" style="color: #ffffff;">
						<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'whatsapp' ) : ''; ?>
						<span><?php esc_html_e( 'WhatsApp', 'dailygadget' ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<!-- Tier 3: Clean White Sticky Header -->
	<header id="masthead" class="dg-site-header bg-white/95 backdrop-blur border-b border-gray-100 sticky top-0 z-40">
		<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
			<div class="flex items-center justify-between gap-3 sm:gap-4 h-16 lg:h-20">

				<!-- Left: Brand / Logo -->
				<div class="dg-brand-wrap shrink-0 flex items-center">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="dg-brand flex flex-col leading-tight group" rel="home">
							<span class="dg-brand-text font-serif text-xl sm:text-2xl font-bold tracking-tight text-gray-900 group-hover:text-import-navy transition">
								<?php echo esc_html( $store_name ); ?>
							</span>
							<?php if ( ! empty( $store_tagline ) ) : ?>
								<span class="dg-brand-badge text-[10px] font-sans uppercase tracking-widest text-gray-500 hidden sm:inline">
									<?php echo esc_html( $store_tagline ); ?>
								</span>
							<?php endif; ?>
						</a>
					<?php endif; ?>
				</div>

				<!-- Center: Clean Horizontal Nav Links + Categories Mega-Menu (Desktop) -->
				<nav id="site-navigation" class="dg-header-nav hidden lg:flex items-center gap-7" aria-label="<?php esc_attr_e( 'Primary Navigation', 'dailygadget' ); ?>">

					<a href="<?php echo esc_url( $shop_url ); ?>" class="text-sm font-medium text-gray-700 hover:text-import-navy transition whitespace-nowrap">
						<?php esc_html_e( 'Shop', 'dailygadget' ); ?>
					</a>

					<!-- Categories Mega-Menu Dropdown -->
					<div class="dg-category-menu-wrapper relative">
						<button class="dg-category-btn inline-flex items-center gap-1.5 text-sm font-medium text-gray-700 hover:text-import-navy py-2 transition cursor-pointer whitespace-nowrap" type="button" aria-haspopup="true" aria-expanded="false">
							<span class="dg-category-btn-text"><?php esc_html_e( 'Categories', 'dailygadget' ); ?></span>
							<span class="dg-category-btn-arrow"><?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'chevron-down' ) : ''; ?></span>
						</button>

						<div class="dg-category-dropdown dg-mega-menu" role="region" aria-label="<?php esc_attr_e( 'Product Categories', 'dailygadget' ); ?>">
							<?php
							$cat_args = array(
								'taxonomy'   => 'product_cat',
								'hide_empty' => false,
								'number'     => 12,
								'parent'     => 0,
							);
							$product_categories = ( taxonomy_exists( 'product_cat' ) && function_exists( 'get_terms' ) ) ? get_terms( $cat_args ) : array();
							if ( ! empty( $product_categories ) && ! is_wp_error( $product_categories ) ) :
								?>
								<div class="dg-mega-menu-grid">
									<?php
									foreach ( $product_categories as $p_cat ) :
										if ( 'uncategorized' === $p_cat->slug ) {
											continue;
										}
										$cat_link = get_term_link( $p_cat );
										if ( is_wp_error( $cat_link ) ) {
											continue;
										}
										$thumbnail_id = get_term_meta( $p_cat->term_id, 'thumbnail_id', true );
										$thumb_url    = $thumbnail_id ? wp_get_attachment_image_url( (int) $thumbnail_id, 'thumbnail' ) : '';
										if ( ! $thumb_url && function_exists( 'wc_placeholder_img_src' ) ) {
											$thumb_url = wc_placeholder_img_src( 'thumbnail' );
										}
										?>
										<a href="<?php echo esc_url( $cat_link ); ?>" class="dg-mega-menu-item">
											<span class="dg-mega-menu-thumb">
												<?php if ( ! empty( $thumb_url ) ) : ?>
													<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $p_cat->name ); ?>" loading="lazy" width="44" height="44" />
												<?php else : ?>
													<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'grid' ) : ''; ?>
												<?php endif; ?>
											</span>
											<span class="dg-mega-menu-meta">
												<span class="dg-cat-name"><?php echo esc_html( $p_cat->name ); ?></span>
												<span class="dg-cat-count">
													<?php
													/* translators: %d: product count in category */
													echo esc_html( sprintf( _n( '%d item', '%d items', (int) $p_cat->count, 'dailygadget' ), (int) $p_cat->count ) );
													?>
												</span>
											</span>
										</a>
									<?php endforeach; ?>
								</div>
							<?php else : ?>
								<div class="dg-mega-menu-empty">
									<a href="<?php echo esc_url( $shop_url ); ?>" class="dg-mega-menu-item">
										<span class="dg-mega-menu-thumb"><?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'grid' ) : ''; ?></span>
										<span class="dg-mega-menu-meta">
											<span class="dg-cat-name"><?php esc_html_e( 'Browse All Products', 'dailygadget' ); ?></span>
										</span>
									</a>
								</div>
							<?php endif; ?>
							<div class="dg-mega-menu-footer">
								<a href="<?php echo esc_url( $shop_url ); ?>" class="dg-all-cats-link">
									<strong><?php esc_html_e( 'View All Products', 'dailygadget' ); ?> &rarr;</strong>
								</a>
							</div>
						</div>
					</div>

					<!-- Primary Nav Links -->
					<div class="dg-nav-links-wrap">
						<?php
						if ( has_nav_menu( 'primary' ) ) {
							wp_nav_menu(
								array(
									'theme_location' => 'primary',
									'menu_id'        => 'primary-menu',
									'container'      => false,
									'menu_class'     => 'dg-nav-list flex items-center gap-5 text-sm font-medium text-gray-700',
									'fallback_cb'    => false,
								)
							);
						} else {
							?>
							<ul class="dg-nav-list flex items-center gap-6 text-sm font-medium text-gray-700">
								<li class="dg-nav-item <?php echo is_front_page() ? 'current-menu-item text-import-navy font-semibold' : ''; ?>">
									<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-import-navy transition"><?php esc_html_e( 'Home', 'dailygadget' ); ?></a>
								</li>
								<li class="dg-nav-item">
									<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="hover:text-import-navy transition"><?php esc_html_e( 'About', 'dailygadget' ); ?></a>
								</li>
								<li class="dg-nav-item">
									<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="hover:text-import-navy transition"><?php esc_html_e( 'Contact', 'dailygadget' ); ?></a>
								</li>
							</ul>
							<?php
						}
						?>
					</div>
				</nav>

				<!-- Right Utility Cluster: Search, Wishlist, Account, Cart Pill, Mobile Menu -->
				<div class="flex items-center gap-2 sm:gap-3 flex-1 lg:flex-initial justify-end">

					<!-- Predictive Search Bar -->
					<div class="dg-header-search relative flex-1 max-w-xs sm:max-w-sm lg:w-56 xl:w-64 hidden sm:block">
						<form role="search" method="get" class="dg-search-form relative flex items-center" action="<?php echo esc_url( home_url( '/' ) ); ?>" autocomplete="off">
							<input type="search" class="dg-search-input w-full pl-4 pr-10 py-2 text-sm bg-gray-100 border border-transparent focus:border-import-navy/30 focus:bg-white rounded-full outline-none transition" placeholder="<?php esc_attr_e( 'Search products...', 'dailygadget' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" name="s" aria-label="<?php esc_attr_e( 'Search products', 'dailygadget' ); ?>" />
							<?php if ( class_exists( 'WooCommerce' ) ) : ?>
								<input type="hidden" name="post_type" value="product" />
							<?php endif; ?>
							<button type="submit" class="dg-search-btn absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-500 hover:text-import-navy p-1 cursor-pointer" aria-label="<?php esc_attr_e( 'Search', 'dailygadget' ); ?>">
								<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'search' ) : ''; ?>
							</button>
						</form>
						<div class="dg-search-results" role="region" aria-live="polite" aria-label="<?php esc_attr_e( 'Search results', 'dailygadget' ); ?>" hidden></div>
					</div>

					<!-- Wishlist Heart -->
					<?php if ( $enable_wishlist ) : ?>
						<button type="button" class="dg-action-item dg-action-icon-only dg-open-wishlist dg-wishlist-toggle-btn relative inline-flex items-center justify-center w-10 h-10 rounded-full text-gray-700 hover:bg-gray-100 hover:text-import-navy transition cursor-pointer" title="<?php esc_attr_e( 'My Favourites / Wishlist', 'dailygadget' ); ?>" aria-label="<?php esc_attr_e( 'Favourites', 'dailygadget' ); ?>" aria-controls="dg-wishlist-drawer">
							<span class="dg-action-icon relative inline-flex">
								<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'heart' ) : ''; ?>
								<span class="dg-action-badge dg-wishlist-count">0</span>
							</span>
						</button>
					<?php endif; ?>

					<!-- User Account -->
					<a href="<?php echo esc_url( $account_url ); ?>" class="dg-action-item <?php echo ( 'icon_only' === $account_display ) ? 'dg-action-icon-only' : ''; ?> dg-account-btn inline-flex items-center gap-1.5 h-10 px-2.5 rounded-full text-gray-700 hover:bg-gray-100 hover:text-import-navy transition" title="<?php esc_attr_e( 'My Account', 'dailygadget' ); ?>" aria-label="<?php esc_attr_e( 'My Account', 'dailygadget' ); ?>">
						<span class="dg-action-icon inline-flex">
							<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'user' ) : ''; ?>
						</span>
						<?php if ( 'icon_only' !== $account_display ) : ?>
							<span class="dg-action-text text-sm font-medium hidden xl:inline"><?php esc_html_e( 'Account', 'dailygadget' ); ?></span>
						<?php endif; ?>
					</a>

					<!-- Import Navy Rounded-Full Cart Pill -->
					<a href="<?php echo esc_url( $cart_url ); ?>" class="dg-action-item dg-open-minicart dg-cart-toggle-btn inline-flex items-center gap-2 bg-import-navy hover:bg-midnight-navy !text-white rounded-full px-3.5 sm:px-4 py-2 text-sm font-semibold shadow-sm transition shrink-0" style="color: #ffffff;" title="<?php esc_attr_e( 'Shopping Cart', 'dailygadget' ); ?>" aria-label="<?php esc_attr_e( 'Shopping Cart', 'dailygadget' ); ?>" aria-controls="dg-minicart-drawer">
						<span class="dg-action-icon relative inline-flex">
							<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'cart' ) : ''; ?>
							<span class="dg-action-badge dg-cart-count"><?php echo esc_html( $cart_count ); ?></span>
						</span>
						<span class="dg-action-text hidden sm:inline"><?php esc_html_e( 'Cart', 'dailygadget' ); ?></span>
					</a>

					<!-- Mobile Menu Hamburger -->
					<button type="button" class="dg-mobile-toggle lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full text-gray-700 hover:bg-gray-100 transition cursor-pointer" aria-label="<?php esc_attr_e( 'Toggle navigation', 'dailygadget' ); ?>" aria-expanded="false">
						<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'menu' ) : ''; ?>
					</button>
				</div>

			</div>
		</div>
	</header>

	<!-- Breadcrumbs -->
	<?php
	if ( function_exists( 'dailygadget_breadcrumbs' ) ) {
		dailygadget_breadcrumbs();
	}
	?>
