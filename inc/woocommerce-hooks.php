<?php
/**
 * DailyGadget WooCommerce Hooks & Enhancements
 *
 * @package DailyGadget
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Load AJAX handlers module.
$dg_ajax_file = get_template_directory() . '/inc/ajax-handlers.php';
if ( file_exists( $dg_ajax_file ) ) {
    require_once $dg_ajax_file;
}

/**
 * Safe option reader with fallback to get_theme_mod.
 *
 * @param string $key     Theme mod / option key.
 * @param mixed  $default Default value.
 * @return mixed
 */
function dg_wc_get_opt( $key, $default = '' ) {
    if ( function_exists( 'dg_get_option' ) ) {
        return dg_get_option( $key, $default );
    }
    return get_theme_mod( $key, $default );
}

/**
 * Safe WhatsApp URL builder with fallback.
 *
 * @param string $message Pre-filled message.
 * @return string
 */
function dg_wc_get_wa_url( $message = '' ) {
    if ( function_exists( 'dg_get_whatsapp_url' ) ) {
        return dg_get_whatsapp_url( $message );
    }
    $raw_phone   = dg_wc_get_opt( 'dailygadget_whatsapp_number', '' );
    $clean_phone = preg_replace( '/[^0-9]/', '', (string) $raw_phone );
    if ( empty( $clean_phone ) ) {
        return '';
    }
    $url = 'https://api.whatsapp.com/send?phone=' . $clean_phone;
    if ( '' !== $message ) {
        $url .= '&text=' . rawurlencode( $message );
    }
    return $url;
}

/**
 * Remove default WooCommerce wrapper and inject theme container
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

function dailygadget_wc_wrapper_start() {
    echo '<main id="primary" class="site-main dg-shop-main">';
    echo '<div class="dg-container">';
}
add_action( 'woocommerce_before_main_content', 'dailygadget_wc_wrapper_start', 10 );

function dailygadget_wc_wrapper_end() {
    echo '</div>';
    echo '</main>';
}
add_action( 'woocommerce_after_main_content', 'dailygadget_wc_wrapper_end', 10 );

/**
 * Top Badge Row on Single Product (Category + In Stock status)
 */
function dailygadget_single_product_badge_bar() {
    global $product;
    if ( ! $product ) {
        return;
    }

    $categories = wc_get_product_category_list( $product->get_id(), ', ' );
    $in_stock   = $product->is_in_stock();
    $stock_text = $in_stock ? __( 'In Stock — Ready for Fast Delivery', 'dailygadget' ) : __( 'Currently Out of Stock', 'dailygadget' );
    $stock_cls  = $in_stock ? 'dg-stock-in' : 'dg-stock-out';
    ?>
    <div class="dg-product-top-badge-row">
        <?php if ( ! empty( $categories ) ) : ?>
            <span class="dg-product-category-pill"><?php echo wp_kses_post( $categories ); ?></span>
        <?php endif; ?>
        <span class="dg-stock-badge <?php echo esc_attr( $stock_cls ); ?>">
            <span class="dg-stock-dot"></span>
            <?php echo esc_html( $stock_text ); ?>
        </span>
    </div>
    <?php
}
// Single product badge bar is rendered directly in woocommerce/content-single-product.php.

/**
 * Custom Discount Percentage Badge on Sale Products
 */
function dailygadget_sale_percentage_badge( $html, $post, $product ) {
    if ( ! $product || ! $product->is_on_sale() ) {
        return $html;
    }

    $regular_price = (float) $product->get_regular_price();
    $sale_price    = (float) $product->get_sale_price();

    if ( $regular_price > 0 && $sale_price > 0 && $regular_price > $sale_price ) {
        $percent = round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
        return '<span class="dg-badge-sale">-' . esc_html( $percent ) . '% OFF</span>';
    }

    return '<span class="dg-badge-sale">' . esc_html__( 'SALE', 'dailygadget' ) . '</span>';
}
add_filter( 'woocommerce_sale_flash', 'dailygadget_sale_percentage_badge', 20, 3 );

/**
 * Add Direct WhatsApp Order Button on Single Product Page
 */
function dailygadget_add_whatsapp_order_button() {
    if ( ! dg_wc_get_opt( 'dailygadget_show_wa_product_btn', true ) ) {
        return;
    }

    global $product;
    if ( ! $product ) {
        return;
    }

    $whatsapp_num = dg_wc_get_opt( 'dailygadget_whatsapp_number', '' );
    $clean_phone  = preg_replace( '/[^0-9]/', '', (string) $whatsapp_num );
    if ( empty( $clean_phone ) ) {
        return;
    }

    $title       = $product->get_name();
    $price       = wp_strip_all_tags( wc_price( $product->get_price() ) );
    $store_name  = get_bloginfo( 'name' );
    $product_url = get_permalink();

    $prefilled_msg = sprintf(
        "Hello %s!\nI want to order this item for delivery:\n*Product:* %s\n*Price:* %s\n*URL:* %s\n\nPlease confirm delivery fee and available delivery timeline.",
        $store_name,
        $title,
        $price,
        $product_url
    );

    $wa_link = dg_wc_get_wa_url( $prefilled_msg );
    if ( empty( $wa_link ) ) {
        return;
    }

    echo '<a href="' . esc_url( $wa_link ) . '" target="_blank" rel="noopener noreferrer" class="dg-whatsapp-order-btn" data-phone="' . esc_attr( $clean_phone ) . '" data-product-title="' . esc_attr( $title ) . '" data-product-price="' . esc_attr( $price ) . '" data-product-url="' . esc_url( $product_url ) . '">';
    if ( function_exists( 'dailygadget_get_icon' ) ) {
        echo dailygadget_get_icon( 'whatsapp' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
    echo '<span>' . esc_html__( 'Order via WhatsApp / Delivery', 'dailygadget' ) . '</span>';
    echo '</a>';
}
// Single product WhatsApp button is rendered directly in woocommerce/content-single-product.php.

/**
 * Add Favourite / Wishlist Toggle Button on Single Product
 */
function dailygadget_add_wishlist_single_button() {
    if ( ! dg_wc_get_opt( 'dailygadget_enable_wishlist', true ) ) {
        return;
    }

    global $product;
    if ( ! $product ) {
        return;
    }
    $product_id = $product->get_id();
    ?>
    <button type="button" class="dg-btn-favorite-toggle dg-wishlist-toggle" data-product-id="<?php echo esc_attr( $product_id ); ?>" title="<?php esc_attr_e( 'Save to Favourites', 'dailygadget' ); ?>" aria-label="<?php esc_attr_e( 'Save to Favourites', 'dailygadget' ); ?>">
        <span class="dg-fav-heart-icon"><?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'heart' ) : '&hearts;'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
    </button>
    <?php
}
// Single product Wishlist button is rendered directly in woocommerce/content-single-product.php.

/**
 * Add Delivery & Guarantee Perks Box on Single Product
 */
function dailygadget_single_product_delivery_box() {
    if ( ! dg_wc_get_opt( 'dailygadget_show_delivery_box', true ) ) {
        return;
    }

    $delivery_notice = dg_wc_get_opt( 'dailygadget_free_delivery_notice', __( 'Fast delivery within 24-48 hours', 'dailygadget' ) );
    ?>
    <div class="dg-delivery-guarantee-box">
        <div class="dg-delivery-item">
            <?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'truck' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <span><strong><?php esc_html_e( 'Direct Delivery:', 'dailygadget' ); ?></strong> <?php echo esc_html( $delivery_notice ); ?></span>
        </div>
        <div class="dg-delivery-item">
            <?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'shield' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <span><strong><?php esc_html_e( 'Payment Options:', 'dailygadget' ); ?></strong> <?php esc_html_e( 'Cash on Delivery (COD) & Online Payments accepted', 'dailygadget' ); ?></span>
        </div>
        <div class="dg-delivery-item">
            <?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'refresh' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            <span><strong><?php esc_html_e( 'Hassle-Free Returns:', 'dailygadget' ); ?></strong> <?php esc_html_e( '7 Days Return & Replacement warranty', 'dailygadget' ); ?></span>
        </div>
    </div>
    <?php
}
// Single product delivery box is rendered directly in woocommerce/content-single-product.php.

/**
 * AJAX Fragments for Real-time Cart Count and Mini Cart Drawer Update
 */
function dailygadget_cart_fragments( $fragments ) {
    $count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;

    $fragments['span.dg-cart-count'] = '<span class="dg-cart-count">' . esc_html( $count ) . '</span>';

    ob_start();
    ?>
    <div class="widget_shopping_cart_content">
        <?php woocommerce_mini_cart(); ?>
    </div>
    <?php
    $fragments['div.widget_shopping_cart_content'] = ob_get_clean();

    return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'dailygadget_cart_fragments' );

/**
 * Set Shop Catalog Loop Columns to 4
 */
function dailygadget_loop_shop_columns() {
    return 4;
}
add_filter( 'loop_shop_columns', 'dailygadget_loop_shop_columns', 999 );

/**
 * Render Slide-Over Drawers (Mini-Cart & Wishlist) and Quick View Modal in wp_footer
 */
function dailygadget_render_interactive_drawers() {
    $close_icon = function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'close' ) : '&times;';
    ?>
    <!-- Shared Drawer/Modal Backdrop -->
    <div id="dg-drawer-backdrop" class="dg-drawer-backdrop" aria-hidden="true"></div>

    <!-- Slide-Over Mini-Cart Drawer -->
    <aside id="dg-minicart-drawer" class="dg-drawer dg-cart-drawer" role="dialog" aria-modal="true" aria-hidden="true" aria-label="<?php esc_attr_e( 'Shopping Cart Drawer', 'dailygadget' ); ?>">
        <div class="dg-drawer-header">
            <h3 class="dg-drawer-title">
                <?php esc_html_e( 'Your Shopping Cart', 'dailygadget' ); ?>
                <span class="dg-drawer-count-pill">(<span class="dg-cart-count"><?php echo ( function_exists( 'WC' ) && WC()->cart ) ? esc_html( WC()->cart->get_cart_contents_count() ) : '0'; ?></span>)</span>
            </h3>
            <button type="button" class="dg-drawer-close" data-close-drawer="dg-minicart-drawer" aria-label="<?php esc_attr_e( 'Close cart', 'dailygadget' ); ?>">
                <?php echo $close_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </button>
        </div>
        <div class="dg-drawer-body">
            <div class="widget_shopping_cart_content">
                <?php
                if ( function_exists( 'woocommerce_mini_cart' ) ) {
                    woocommerce_mini_cart();
                }
                ?>
            </div>
        </div>
    </aside>

    <!-- Slide-Over Wishlist Drawer -->
    <aside id="dg-wishlist-drawer" class="dg-drawer dg-wishlist-drawer" role="dialog" aria-modal="true" aria-hidden="true" aria-label="<?php esc_attr_e( 'Wishlist Drawer', 'dailygadget' ); ?>">
        <div class="dg-drawer-header">
            <h3 class="dg-drawer-title">
                <?php esc_html_e( 'Saved Wishlist', 'dailygadget' ); ?>
                <span class="dg-drawer-count-pill">(<span class="dg-wishlist-count">0</span>)</span>
            </h3>
            <button type="button" class="dg-drawer-close" data-close-drawer="dg-wishlist-drawer" aria-label="<?php esc_attr_e( 'Close wishlist', 'dailygadget' ); ?>">
                <?php echo $close_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </button>
        </div>
        <div id="dg-wishlist-drawer-body" class="dg-drawer-body">
            <div class="dg-wishlist-empty">
                <p><?php esc_html_e( 'Your wishlist is empty. Tap the heart icon on any product to save it for later.', 'dailygadget' ); ?></p>
                <a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>" class="dg-btn dg-btn-primary dg-btn-sm">
                    <?php esc_html_e( 'Browse Products', 'dailygadget' ); ?>
                </a>
            </div>
        </div>
    </aside>

    <!-- Product Quick View Modal -->
    <div id="dg-quickview-modal" class="dg-modal dg-quickview-modal" role="dialog" aria-modal="true" aria-hidden="true" aria-label="<?php esc_attr_e( 'Product Quick View', 'dailygadget' ); ?>">
        <div class="dg-modal-dialog">
            <button type="button" class="dg-modal-close" aria-label="<?php esc_attr_e( 'Close quick view', 'dailygadget' ); ?>">
                <?php echo $close_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
            </button>
            <div id="dg-quickview-body" class="dg-quickview-body">
                <div class="dg-quickview-loading"><?php esc_html_e( 'Loading product details...', 'dailygadget' ); ?></div>
            </div>
        </div>
    </div>
    <?php
}
add_action( 'wp_footer', 'dailygadget_render_interactive_drawers', 20 );
