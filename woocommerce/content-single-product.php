<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * Phase 3 RNH Imports Tailwind editorial layout:
 * Breadcrumb bar, 2-col hero (radial gallery card + summary),
 * WhatsApp + Wishlist actions, Import & Delivery Trust Card,
 * and full-width tabs & related products.
 *
 * @package DailyGadget
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked woocommerce_output_all_notices - 10
 */
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	return;
}

$product_id  = $product->get_id();
$title       = $product->get_name();
$product_url = get_permalink( $product_id );
$in_stock    = $product->is_in_stock();
$is_preorder = $product->is_on_backorder() || $product->backorders_allowed();
$is_featured = $product->is_featured();
$is_on_sale  = $product->is_on_sale();
$store_name  = get_bloginfo( 'name' );

$regular_price = (float) $product->get_regular_price();
$sale_price    = (float) $product->get_sale_price();
$discount_pct  = 0;
$savings_amt   = 0;
if ( $is_on_sale && $regular_price > 0 && $sale_price > 0 && $regular_price > $sale_price ) {
	$discount_pct = (int) round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
	$savings_amt  = $regular_price - $sale_price;
}

$price_plain = wp_strip_all_tags( wc_price( $product->get_price() ) );
$wa_message  = sprintf(
	"Hello %s!\nI want to order this item for delivery:\n*Product:* %s\n*Price:* %s\n*URL:* %s\n\nPlease confirm delivery fee and available delivery timeline.",
	$store_name,
	$title,
	$price_plain,
	$product_url
);

$wa_url = '';
if ( function_exists( 'dg_get_whatsapp_url' ) ) {
	$wa_url = dg_get_whatsapp_url( $wa_message );
} else {
	$raw_phone   = function_exists( 'dg_get_option' )
		? dg_get_option( 'dailygadget_whatsapp_number', '' )
		: get_theme_mod( 'dailygadget_whatsapp_number', '' );
	$clean_phone = preg_replace( '/[^0-9]/', '', (string) $raw_phone );
	if ( $clean_phone ) {
		$wa_url = 'https://api.whatsapp.com/send?phone=' . $clean_phone . '&text=' . rawurlencode( $wa_message );
	}
}
$clean_wa_phone = preg_replace( '/[^0-9]/', '', (string) ( function_exists( 'dg_get_option' ) ? dg_get_option( 'dailygadget_whatsapp_number', '' ) : get_theme_mod( 'dailygadget_whatsapp_number', '' ) ) );

$categories_html = wc_get_product_category_list( $product_id, ' ' );
$delivery_notice = function_exists( 'dg_get_option' )
	? dg_get_option( 'dailygadget_free_delivery_notice', __( 'Tracked Nationwide Delivery within 24–48 hours', 'dailygadget' ) )
	: get_theme_mod( 'dailygadget_free_delivery_notice', __( 'Tracked Nationwide Delivery within 24–48 hours', 'dailygadget' ) );
?>

<?php if ( function_exists( 'woocommerce_breadcrumb' ) ) : ?>
	<div class="dg-single-breadcrumb-bar max-w-7xl mx-auto px-4 sm:px-6 pt-6 text-xs text-gray-500">
		<?php woocommerce_breadcrumb(); ?>
	</div>
<?php endif; ?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'dg-single-product-container max-w-7xl mx-auto px-4 sm:px-6 py-8 lg:py-12', $product ); ?>>

	<!-- 2-Column Hero: Gallery Left + Summary Right -->
	<div class="dg-single-product-hero grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-12 items-start">

		<!-- Left: Radial Neutral Gallery Card -->
		<div class="dg-single-product-gallery-col min-w-0">
			<div class="dg-single-product-gallery bg-[radial-gradient(circle,#FAFAFA_0%,#F0F0F0_100%)] rounded-3xl ring-1 ring-black/5 p-5 sm:p-8 relative">

				<!-- Top-Left Stacked Status Pills -->
				<div class="absolute top-5 left-5 z-10 flex flex-col items-start gap-1.5 pointer-events-none">
					<?php if ( $is_preorder ) : ?>
						<span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-amber-500 text-white shadow-sm">
							<?php esc_html_e( 'PREORDER', 'dailygadget' ); ?>
						</span>
					<?php endif; ?>

					<?php if ( $is_featured ) : ?>
						<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-black/85 text-white shadow-sm">
							<span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
							<?php esc_html_e( 'FEATURED', 'dailygadget' ); ?>
						</span>
					<?php endif; ?>

					<?php if ( $is_on_sale ) : ?>
						<span class="dg-badge-sale inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-red-600 text-white shadow-sm">
							<?php echo $discount_pct > 0 ? esc_html( '-' . $discount_pct . '%' ) : esc_html__( 'SALE', 'dailygadget' ); ?>
						</span>
					<?php endif; ?>
				</div>

				<?php
				if ( function_exists( 'woocommerce_show_product_images' ) ) {
					woocommerce_show_product_images();
				}
				?>
			</div>
		</div>

		<!-- Right: Details & Purchase Actions -->
		<div class="summary entry-summary dg-single-product-summary dg-single-product-summary-col min-w-0 flex flex-col gap-5">

			<!-- Category Pills + Stock / Preorder Status Pill -->
			<div class="flex flex-wrap items-center gap-2">
				<?php if ( ! empty( $categories_html ) ) : ?>
					<span class="dg-single-cats inline-flex flex-wrap items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-import-navy bg-import-navy/10 px-3 py-1 rounded-full">
						<?php echo wp_kses_post( $categories_html ); ?>
					</span>
				<?php endif; ?>

				<?php if ( $is_preorder ) : ?>
					<span class="dg-stock-badge inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
						<span class="w-2 h-2 rounded-full bg-amber-500"></span>
						<?php esc_html_e( 'Preorder Available', 'dailygadget' ); ?>
					</span>
				<?php elseif ( $in_stock ) : ?>
					<span class="dg-stock-badge dg-stock-in inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
						<span class="w-2 h-2 rounded-full bg-emerald-500"></span>
						<?php esc_html_e( 'In Stock — Ready for Delivery', 'dailygadget' ); ?>
					</span>
				<?php else : ?>
					<span class="dg-stock-badge dg-stock-out inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-red-50 text-red-700 border border-red-200">
						<span class="w-2 h-2 rounded-full bg-red-500"></span>
						<?php esc_html_e( 'Currently Out of Stock', 'dailygadget' ); ?>
					</span>
				<?php endif; ?>
			</div>

			<!-- Title -->
			<h1 class="product_title entry-title font-serif text-3xl sm:text-4xl font-bold text-gray-900 leading-tight m-0">
				<?php echo esc_html( $title ); ?>
			</h1>

			<!-- Rating -->
			<?php
			if ( function_exists( 'woocommerce_template_single_rating' ) ) {
				woocommerce_template_single_rating();
			}
			?>

			<!-- Price + Savings Badge -->
			<div class="dg-single-price-row font-sans flex items-baseline flex-wrap gap-3">
				<?php if ( $savings_amt > 0 ) : ?>
					<span class="text-2xl sm:text-3xl font-bold text-gray-900"><?php echo wp_kses_post( wc_price( $sale_price ) ); ?></span>
					<span class="text-base text-gray-400 line-through"><?php echo wp_kses_post( wc_price( $regular_price ) ); ?></span>
					<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
						<?php
						printf(
							/* translators: %s: formatted savings amount */
							esc_html__( 'Save %s', 'dailygadget' ),
							wp_kses_post( wc_price( $savings_amt ) )
						);
						?>
					</span>
				<?php else : ?>
					<span class="text-2xl sm:text-3xl font-bold text-gray-900"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
				<?php endif; ?>
			</div>

			<!-- Short Description -->
			<?php if ( $product->get_short_description() ) : ?>
				<div class="dg-single-excerpt text-sm sm:text-base text-gray-600 leading-relaxed">
					<?php echo wp_kses_post( apply_filters( 'woocommerce_short_description', $product->get_short_description() ) ); ?>
				</div>
			<?php endif; ?>

			<!-- WooCommerce Add to Cart Form (Simple / Variable) -->
			<div class="dg-single-atc-box">
				<?php
				if ( function_exists( 'woocommerce_template_single_add_to_cart' ) ) {
					woocommerce_template_single_add_to_cart();
				}
				?>
			</div>

			<!-- WhatsApp Order + Wishlist Secondary Row -->
			<div class="dg-single-secondary-actions flex flex-wrap items-center gap-3">
				<?php if ( ! empty( $wa_url ) ) : ?>
					<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="dg-whatsapp-order-btn flex-1 min-w-[200px] inline-flex items-center justify-center gap-2.5 rounded-full bg-whatsapp text-white font-semibold px-6 py-3.5 text-sm shadow-sm hover:opacity-95 transition-opacity" data-phone="<?php echo esc_attr( $clean_wa_phone ); ?>" data-product-title="<?php echo esc_attr( $title ); ?>" data-product-price="<?php echo esc_attr( $price_plain ); ?>" data-product-url="<?php echo esc_url( $product_url ); ?>">
						<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'whatsapp' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php esc_html_e( 'Order on WhatsApp', 'dailygadget' ); ?></span>
					</a>
				<?php endif; ?>

				<button type="button" class="dg-wishlist-toggle inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full border border-gray-200 bg-white text-sm font-semibold text-gray-800 hover:border-import-navy hover:text-import-navy transition shadow-xs cursor-pointer" data-product-id="<?php echo esc_attr( $product_id ); ?>" aria-label="<?php esc_attr_e( 'Save to Wishlist', 'dailygadget' ); ?>">
					<span class="dg-fav-heart-icon"><?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'heart' ) : '&hearts;'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span><?php esc_html_e( 'Save to Wishlist', 'dailygadget' ); ?></span>
				</button>
			</div>

			<!-- Import & Delivery Trust Card -->
			<div class="dg-delivery-trust-card bg-stone-surface rounded-2xl border border-gray-100 p-5 grid grid-cols-1 sm:grid-cols-2 gap-4 mt-1">
				<div class="flex items-start gap-3">
					<span class="w-10 h-10 rounded-xl bg-import-navy/10 text-import-navy flex items-center justify-center shrink-0">
						<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'shield' ) : '✓'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
					<div>
						<h4 class="text-xs font-bold text-gray-900 m-0"><?php esc_html_e( 'Direct Import & Verified Quality', 'dailygadget' ); ?></h4>
						<p class="text-xs text-gray-500 m-0 mt-0.5"><?php esc_html_e( 'Inspected before dispatch', 'dailygadget' ); ?></p>
					</div>
				</div>

				<div class="flex items-start gap-3">
					<span class="w-10 h-10 rounded-xl bg-import-navy/10 text-import-navy flex items-center justify-center shrink-0">
						<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'truck' ) : '🚚'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
					<div>
						<h4 class="text-xs font-bold text-gray-900 m-0"><?php esc_html_e( 'Tracked Nationwide Delivery', 'dailygadget' ); ?></h4>
						<p class="text-xs text-gray-500 m-0 mt-0.5"><?php echo esc_html( $delivery_notice ); ?></p>
					</div>
				</div>

				<div class="flex items-start gap-3">
					<span class="w-10 h-10 rounded-xl bg-import-navy/10 text-import-navy flex items-center justify-center shrink-0">
						<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'cart' ) : '💳'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
					<div>
						<h4 class="text-xs font-bold text-gray-900 m-0"><?php esc_html_e( 'Mobile Money / Card / COD', 'dailygadget' ); ?></h4>
						<p class="text-xs text-gray-500 m-0 mt-0.5"><?php esc_html_e( 'Flexible & secure checkout', 'dailygadget' ); ?></p>
					</div>
				</div>

				<div class="flex items-start gap-3">
					<span class="w-10 h-10 rounded-xl bg-import-navy/10 text-import-navy flex items-center justify-center shrink-0">
						<?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'refresh' ) : '↺'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
					<div>
						<h4 class="text-xs font-bold text-gray-900 m-0"><?php esc_html_e( '7-Day Replacement Warranty', 'dailygadget' ); ?></h4>
						<p class="text-xs text-gray-500 m-0 mt-0.5"><?php esc_html_e( 'Hassle-free returns & support', 'dailygadget' ); ?></p>
					</div>
				</div>
			</div>

			<!-- SKU / Categories / Tags Metadata -->
			<div class="dg-single-meta text-xs text-gray-500 pt-2 border-t border-gray-100">
				<?php
				if ( function_exists( 'woocommerce_template_single_meta' ) ) {
					woocommerce_template_single_meta();
				}
				?>
			</div>

		</div>

	</div>

	<!-- Full Width: Tabs (Description, Additional Info, Reviews), Upsells & Related Products -->
	<div class="dg-single-product-bottom mt-14 lg:mt-20 pt-10 border-t border-gray-100">
		<?php
		/**
		 * Hook: woocommerce_after_single_product_summary.
		 *
		 * @hooked woocommerce_output_product_data_tabs - 10
		 * @hooked woocommerce_upsell_display - 15
		 * @hooked woocommerce_output_related_products - 20
		 */
		do_action( 'woocommerce_after_single_product_summary' );
		?>
	</div>

</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
