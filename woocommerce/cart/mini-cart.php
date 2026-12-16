<?php
/**
 * Mini-cart template override for DailyGadget
 *
 * Includes Free Shipping Progress Bar, +/- quantity controls,
 * remove button, subtotal, and Cart-to-WhatsApp Checkout link.
 *
 * @package DailyGadget
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_mini_cart' );

$free_shipping_threshold = function_exists( 'dg_get_option' )
    ? (float) dg_get_option( 'dailygadget_free_shipping_threshold', 100 )
    : (float) get_theme_mod( 'dailygadget_free_shipping_threshold', 100 );
?>

<?php if ( ! WC()->cart->is_empty() ) : ?>

    <?php if ( $free_shipping_threshold > 0 ) :
        $cart_subtotal = (float) WC()->cart->get_subtotal();
        $remaining     = max( 0, $free_shipping_threshold - $cart_subtotal );
        $progress_pct  = min( 100, (int) round( ( $cart_subtotal / $free_shipping_threshold ) * 100 ) );
        ?>
        <div class="dg-shipping-bar <?php echo ( $remaining <= 0 ) ? 'is-unlocked' : ''; ?>">
            <div class="dg-shipping-bar-text">
                <?php if ( $remaining <= 0 ) : ?>
                    <span>🎉 <?php esc_html_e( 'You have unlocked FREE shipping!', 'dailygadget' ); ?></span>
                <?php else : ?>
                    <span>
                        <?php
                        printf(
                            /* translators: %s: formatted remaining amount for free shipping */
                            esc_html__( 'Add %s more for FREE shipping!', 'dailygadget' ),
                            wp_kses_post( wc_price( $remaining ) )
                        );
                        ?>
                    </span>
                <?php endif; ?>
            </div>
            <div class="dg-shipping-bar-track" role="progressbar" aria-valuenow="<?php echo esc_attr( $progress_pct ); ?>" aria-valuemin="0" aria-valuemax="100">
                <div class="dg-shipping-bar-fill" style="width: <?php echo esc_attr( $progress_pct ); ?>%;"></div>
            </div>
        </div>
    <?php endif; ?>

    <ul class="woocommerce-mini-cart cart_list product_list_widget <?php echo esc_attr( $args['list_class'] ?? '' ); ?>">
        <?php
        do_action( 'woocommerce_before_mini_cart_contents' );

        $wa_cart_lines = array();

        foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
            $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
            $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

            if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_widget_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
                $product_name      = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );
                $thumbnail         = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key );
                $product_price     = apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key );
                $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
                $qty               = (int) $cart_item['quantity'];

                $wa_cart_lines[] = sprintf( '- %s (x%d)', wp_strip_all_tags( $product_name ), $qty );
                ?>
                <li class="woocommerce-mini-cart-item mini_cart_item dg-mini-cart-row <?php echo esc_attr( apply_filters( 'woocommerce_mini_cart_item_class', 'mini_cart_item', $cart_item, $cart_item_key ) ); ?>" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>">

                    <!-- Thumbnail -->
                    <div class="dg-mini-cart-thumb">
                        <?php if ( empty( $product_permalink ) ) : ?>
                            <?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        <?php else : ?>
                            <a href="<?php echo esc_url( $product_permalink ); ?>">
                                <?php echo $thumbnail; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Details -->
                    <div class="dg-mini-cart-details">
                        <h4 class="dg-mini-cart-name">
                            <?php if ( empty( $product_permalink ) ) : ?>
                                <?php echo wp_kses_post( $product_name ); ?>
                            <?php else : ?>
                                <a href="<?php echo esc_url( $product_permalink ); ?>">
                                    <?php echo wp_kses_post( $product_name ); ?>
                                </a>
                            <?php endif; ?>
                        </h4>

                        <?php echo wc_get_formatted_cart_item_data( $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

                        <div class="dg-mini-cart-price-line">
                            <span class="dg-mini-cart-amount"><?php echo $product_price; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
                        </div>

                        <div class="dg-qty-control" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>">
                            <button type="button" class="dg-qty-btn dg-qty-minus" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>" data-qty="<?php echo esc_attr( max( 0, $qty - 1 ) ); ?>" aria-label="<?php esc_attr_e( 'Decrease quantity', 'dailygadget' ); ?>">&minus;</button>
                            <span class="dg-qty-val"><?php echo esc_html( $qty ); ?></span>
                            <button type="button" class="dg-qty-btn dg-qty-plus" data-cart-item-key="<?php echo esc_attr( $cart_item_key ); ?>" data-qty="<?php echo esc_attr( $qty + 1 ); ?>" aria-label="<?php esc_attr_e( 'Increase quantity', 'dailygadget' ); ?>">+</button>
                        </div>
                    </div>

                    <!-- Remove Button -->
                    <div class="dg-mini-cart-action">
                        <?php
                        echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            'woocommerce_cart_item_remove_link',
                            sprintf(
                                '<a href="%s" class="remove remove_from_cart_button dg-remove-link" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s" title="%s">&times;</a>',
                                esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
                                /* translators: %s is the product name */
                                esc_attr( sprintf( __( 'Remove %s from cart', 'dailygadget' ), wp_strip_all_tags( $product_name ) ) ),
                                esc_attr( $product_id ),
                                esc_attr( $cart_item_key ),
                                esc_attr( $_product->get_sku() ),
                                esc_attr__( 'Remove this item', 'dailygadget' )
                            ),
                            $cart_item_key
                        );
                        ?>
                    </div>

                </li>
                <?php
            }
        }

        do_action( 'woocommerce_mini_cart_contents' );
        ?>
    </ul>

    <div class="dg-mini-cart-footer">
        <div class="dg-mini-cart-subtotal-box">
            <span class="dg-subtotal-label"><?php esc_html_e( 'Subtotal:', 'dailygadget' ); ?></span>
            <span class="dg-subtotal-amount"><?php echo WC()->cart->get_cart_subtotal(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
        </div>

        <div class="dg-mini-cart-delivery-note">
            <span>🚚</span> <?php esc_html_e( 'Doorstep delivery available at checkout', 'dailygadget' ); ?>
        </div>

        <?php do_action( 'woocommerce_widget_shopping_cart_before_buttons' ); ?>

        <div class="woocommerce-mini-cart__buttons buttons dg-mini-cart-buttons flex gap-2">
            <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="button dg-btn-cart-view flex-1 text-center rounded-full border border-gray-200 py-2.5 text-xs font-semibold text-gray-800 hover:border-import-navy hover:text-import-navy transition-colors">
                <?php esc_html_e( 'View Cart', 'dailygadget' ); ?>
            </a>
            <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="button checkout dg-btn-cart-checkout flex-1 text-center rounded-full bg-import-navy text-white py-2.5 text-xs font-semibold hover:bg-midnight-navy transition-colors">
                <?php esc_html_e( 'Checkout Now', 'dailygadget' ); ?> &rarr;
            </a>
        </div>

        <?php
        $store_name      = get_bloginfo( 'name' );
        $wa_checkout_msg = sprintf(
            "Hello %s! I would like to order these items from my cart:\n%s\n\nSubtotal: %s\nPlease confirm delivery fee and invoice.",
            $store_name,
            implode( "\n", $wa_cart_lines ),
            wp_strip_all_tags( WC()->cart->get_cart_subtotal() )
        );

        $wa_checkout_url = '';
        if ( function_exists( 'dg_get_whatsapp_url' ) ) {
            $wa_checkout_url = dg_get_whatsapp_url( $wa_checkout_msg );
        } else {
            $whatsapp_num = function_exists( 'dg_get_option' )
                ? dg_get_option( 'dailygadget_whatsapp_number', '' )
                : get_theme_mod( 'dailygadget_whatsapp_number', '' );
            $clean_phone  = preg_replace( '/[^0-9]/', '', (string) $whatsapp_num );
            if ( $clean_phone ) {
                $wa_checkout_url = 'https://api.whatsapp.com/send?phone=' . $clean_phone . '&text=' . rawurlencode( $wa_checkout_msg );
            }
        }

        if ( ! empty( $wa_checkout_url ) ) :
            ?>
            <a href="<?php echo esc_url( $wa_checkout_url ); ?>" target="_blank" rel="noopener noreferrer" class="dg-btn-cart-whatsapp">
                <?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'whatsapp' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <span><?php esc_html_e( 'Order Cart on WhatsApp', 'dailygadget' ); ?></span>
            </a>
        <?php endif; ?>

        <?php do_action( 'woocommerce_widget_shopping_cart_after_buttons' ); ?>
    </div>

<?php else : ?>

    <div class="dg-empty-cart-state">
        <div class="dg-empty-cart-icon">🛒</div>
        <h4><?php esc_html_e( 'Your cart is empty', 'dailygadget' ); ?></h4>
        <p><?php esc_html_e( 'Explore our trending gadgets and add your favorite items!', 'dailygadget' ); ?></p>
        <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="dg-btn dg-btn-primary dg-btn-sm">
            <?php esc_html_e( 'Start Shopping', 'dailygadget' ); ?> &rarr;
        </a>
    </div>

<?php endif; ?>

<?php do_action( 'woocommerce_after_mini_cart' ); ?>
