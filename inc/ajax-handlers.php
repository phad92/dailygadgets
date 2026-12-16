<?php
/**
 * DailyGadget AJAX Handlers
 *
 * Handles predictive search, quick view, wishlist hydration,
 * AJAX add-to-cart / cart quantity updates, and homepage product tabs.
 *
 * @package DailyGadget
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Helper to build a WhatsApp URL safely even if customizer-branding helper is unavailable.
 *
 * @param string $message Pre-filled message text.
 * @return string
 */
function dg_ajax_build_whatsapp_url( $message ) {
    if ( function_exists( 'dg_get_whatsapp_url' ) ) {
        return dg_get_whatsapp_url( $message );
    }

    $raw_phone   = function_exists( 'dg_get_option' )
        ? dg_get_option( 'dailygadget_whatsapp_number', '' )
        : get_theme_mod( 'dailygadget_whatsapp_number', '' );
    $clean_phone = preg_replace( '/[^0-9]/', '', (string) $raw_phone );

    if ( empty( $clean_phone ) ) {
        return '';
    }

    return 'https://api.whatsapp.com/send?phone=' . $clean_phone . '&text=' . rawurlencode( $message );
}

/**
 * Helper to generate updated mini-cart fragments & cart summary.
 *
 * @return array
 */
function dg_ajax_get_cart_payload() {
    $count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;

    ob_start();
    ?>
    <div class="widget_shopping_cart_content">
        <?php
        if ( function_exists( 'woocommerce_mini_cart' ) ) {
            woocommerce_mini_cart();
        }
        ?>
    </div>
    <?php
    $mini_cart_html = ob_get_clean();

    $fragments = apply_filters(
        'woocommerce_add_to_cart_fragments',
        array(
            'span.dg-cart-count'               => '<span class="dg-cart-count">' . esc_html( $count ) . '</span>',
            'div.widget_shopping_cart_content' => $mini_cart_html,
        )
    );

    return array(
        'fragments'     => $fragments,
        'cart_count'    => $count,
        'cart_subtotal' => ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_subtotal() : '',
    );
}

/**
 * 1. Predictive Product Search (Top 6 matching products)
 */
function dg_ajax_predictive_search() {
    check_ajax_referer( 'dg_theme_nonce', 'nonce' );

    if ( ! class_exists( 'WooCommerce' ) ) {
        wp_send_json_error( array( 'message' => __( 'WooCommerce is not active.', 'dailygadget' ) ) );
    }

    $query = isset( $_REQUEST['query'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['query'] ) ) : '';
    $query = trim( $query );

    if ( mb_strlen( $query ) < 2 ) {
        wp_send_json_success( array( 'products' => array() ) );
    }

    $args = array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 6,
        's'              => $query,
        'tax_query'      => array(
            array(
                'taxonomy' => 'product_visibility',
                'field'    => 'name',
                'terms'    => 'exclude-from-search',
                'operator' => 'NOT IN',
            ),
        ),
    );

    $search_query = new WP_Query( $args );
    $results      = array();

    if ( $search_query->have_posts() ) {
        while ( $search_query->have_posts() ) {
            $search_query->the_post();
            $product = wc_get_product( get_the_ID() );
            if ( ! $product || ! $product->is_visible() ) {
                continue;
            }

            $thumb_id  = $product->get_image_id();
            $thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src( 'woocommerce_thumbnail' );

            $results[] = array(
                'id'         => $product->get_id(),
                'title'      => $product->get_name(),
                'price_html' => wp_kses_post( $product->get_price_html() ),
                'url'        => get_permalink( $product->get_id() ),
                'thumbnail'  => $thumb_url,
                'in_stock'   => $product->is_in_stock(),
            );
        }
        wp_reset_postdata();
    }

    wp_send_json_success(
        array(
            'products' => $results,
            'searchUrl' => add_query_arg(
                array(
                    's'         => $query,
                    'post_type' => 'product',
                ),
                home_url( '/' )
            ),
        )
    );
}
add_action( 'wp_ajax_dg_predictive_search', 'dg_ajax_predictive_search' );
add_action( 'wp_ajax_nopriv_dg_predictive_search', 'dg_ajax_predictive_search' );

/**
 * 2. Quick View Modal Payload
 */
function dg_ajax_quick_view() {
    check_ajax_referer( 'dg_theme_nonce', 'nonce' );

    if ( ! class_exists( 'WooCommerce' ) ) {
        wp_send_json_error( array( 'message' => __( 'WooCommerce is not active.', 'dailygadget' ) ) );
    }

    $product_id = isset( $_REQUEST['product_id'] ) ? absint( $_REQUEST['product_id'] ) : 0;
    $product    = $product_id ? wc_get_product( $product_id ) : false;

    if ( ! $product || 'publish' !== get_post_status( $product_id ) ) {
        wp_send_json_error( array( 'message' => __( 'Product not found.', 'dailygadget' ) ) );
    }

    // Gallery images
    $gallery   = array();
    $image_ids = array();
    if ( $product->get_image_id() ) {
        $image_ids[] = $product->get_image_id();
    }
    $extra_ids = $product->get_gallery_image_ids();
    if ( ! empty( $extra_ids ) ) {
        $image_ids = array_merge( $image_ids, $extra_ids );
    }
    $image_ids = array_unique( array_filter( $image_ids ) );

    foreach ( $image_ids as $img_id ) {
        $url = wp_get_attachment_image_url( $img_id, 'woocommerce_single' );
        if ( $url ) {
            $gallery[] = array(
                'url' => $url,
                'alt' => get_post_meta( $img_id, '_wp_attachment_image_alt', true ) ?: $product->get_name(),
            );
        }
    }

    if ( empty( $gallery ) ) {
        $gallery[] = array(
            'url' => wc_placeholder_img_src( 'woocommerce_single' ),
            'alt' => $product->get_name(),
        );
    }

    // Variation attributes for variable products
    $attributes_data = array();
    $variations_data = array();

    if ( $product->is_type( 'variable' ) ) {
        $variation_attributes = $product->get_variation_attributes();
        foreach ( $variation_attributes as $attr_name => $options ) {
            $label       = wc_attribute_label( $attr_name, $product );
            $is_taxonomy = taxonomy_exists( $attr_name );
            $attr_items  = array();

            foreach ( $options as $option ) {
                $opt_label = $option;
                $color_hex = '';
                if ( $is_taxonomy ) {
                    $term = get_term_by( 'slug', $option, $attr_name );
                    if ( $term && ! is_wp_error( $term ) ) {
                        $opt_label = $term->name;
                        $color_hex = get_term_meta( $term->term_id, 'product_attribute_color', true );
                    }
                }
                $attr_items[] = array(
                    'slug'  => $option,
                    'name'  => $opt_label,
                    'color' => $color_hex,
                );
            }

            $attributes_data[] = array(
                'name'    => $attr_name,
                'label'   => $label,
                'options' => $attr_items,
            );
        }

        $available_variations = $product->get_available_variations();
        foreach ( $available_variations as $var ) {
            $variations_data[] = array(
                'variation_id' => $var['variation_id'],
                'attributes'   => $var['attributes'],
                'price_html'   => $var['price_html'],
                'is_in_stock'  => $var['is_in_stock'],
            );
        }
    }

    $title       = $product->get_name();
    $price_plain = wp_strip_all_tags( wc_price( $product->get_price() ) );
    $product_url = get_permalink( $product_id );
    $store_name  = get_bloginfo( 'name' );

    $wa_message = sprintf(
        "Hello %s!\nI want to order this item:\n*Product:* %s\n*Price:* %s\n*URL:* %s",
        $store_name,
        $title,
        $price_plain,
        $product_url
    );

    $in_stock    = $product->is_in_stock();
    $rating_html = wc_get_rating_html( $product->get_average_rating(), $product->get_rating_count() );

    wp_send_json_success(
        array(
            'id'                => $product_id,
            'title'             => $title,
            'url'               => $product_url,
            'type'              => $product->get_type(),
            'price_html'        => wp_kses_post( $product->get_price_html() ),
            'rating_html'       => $rating_html ? wp_kses_post( $rating_html ) : '',
            'review_count'      => (int) $product->get_review_count(),
            'in_stock'          => $in_stock,
            'stock_status'      => $product->get_stock_status(),
            'stock_label'       => $in_stock ? __( 'In Stock', 'dailygadget' ) : __( 'Out of Stock', 'dailygadget' ),
            'short_description' => wp_kses_post( apply_filters( 'woocommerce_short_description', $product->get_short_description() ) ),
            'gallery'           => $gallery,
            'attributes'        => $attributes_data,
            'variations'        => $variations_data,
            'add_to_cart_url'   => $product->add_to_cart_url(),
            'whatsapp_url'      => dg_ajax_build_whatsapp_url( $wa_message ),
        )
    );
}
add_action( 'wp_ajax_dg_quick_view', 'dg_ajax_quick_view' );
add_action( 'wp_ajax_nopriv_dg_quick_view', 'dg_ajax_quick_view' );

/**
 * 3. Wishlist Products Hydration
 */
function dg_ajax_get_wishlist_products() {
    check_ajax_referer( 'dg_theme_nonce', 'nonce' );

    if ( ! class_exists( 'WooCommerce' ) ) {
        wp_send_json_error( array( 'message' => __( 'WooCommerce is not active.', 'dailygadget' ) ) );
    }

    $raw_ids = isset( $_REQUEST['product_ids'] ) ? wp_unslash( $_REQUEST['product_ids'] ) : array();
    if ( is_string( $raw_ids ) ) {
        $decoded = json_decode( $raw_ids, true );
        $raw_ids = is_array( $decoded ) ? $decoded : explode( ',', $raw_ids );
    }

    $product_ids = array_values( array_unique( array_filter( array_map( 'absint', (array) $raw_ids ) ) ) );

    if ( empty( $product_ids ) ) {
        wp_send_json_success(
            array(
                'html'  => '',
                'count' => 0,
            )
        );
    }

    $items_count = 0;
    ob_start();
    echo '<ul class="dg-wishlist-list">';
    foreach ( $product_ids as $pid ) {
        $product = wc_get_product( $pid );
        if ( ! $product || 'publish' !== get_post_status( $pid ) ) {
            continue;
        }
        $items_count++;
        $thumb_id  = $product->get_image_id();
        $thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src( 'woocommerce_thumbnail' );
        $url       = get_permalink( $pid );
        $in_stock  = $product->is_in_stock();
        ?>
        <li class="dg-wishlist-item flex items-center gap-3 p-3 rounded-xl border border-gray-100 bg-white shadow-xs" data-product-id="<?php echo esc_attr( $pid ); ?>">
            <a href="<?php echo esc_url( $url ); ?>" class="dg-wishlist-item-thumb w-16 h-16 rounded-lg bg-stone-surface overflow-hidden shrink-0 flex items-center justify-center">
                <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" class="w-full h-full object-contain p-1" loading="lazy" />
            </a>
            <div class="dg-wishlist-item-info flex-1 min-w-0">
                <h4 class="dg-wishlist-item-title font-serif text-sm font-semibold text-gray-900 truncate m-0">
                    <a href="<?php echo esc_url( $url ); ?>" class="hover:text-import-navy transition-colors"><?php echo esc_html( $product->get_name() ); ?></a>
                </h4>
                <div class="dg-wishlist-item-price text-xs font-bold text-gray-700 mt-0.5"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
                <div class="dg-wishlist-item-actions flex items-center gap-2 mt-2">
                    <?php if ( $product->is_type( 'simple' ) && $in_stock && $product->is_purchasable() ) : ?>
                        <button type="button" class="dg-btn dg-btn-primary dg-btn-sm dg-wishlist-add-cart rounded-full bg-import-navy text-white text-xs font-semibold px-3 py-1.5 hover:bg-midnight-navy transition-colors cursor-pointer" data-product-id="<?php echo esc_attr( $pid ); ?>">
                            <?php esc_html_e( 'Add to Cart', 'dailygadget' ); ?>
                        </button>
                    <?php else : ?>
                        <a href="<?php echo esc_url( $url ); ?>" class="dg-btn dg-btn-primary dg-btn-sm rounded-full bg-import-navy text-white text-xs font-semibold px-3 py-1.5 hover:bg-midnight-navy transition-colors">
                            <?php esc_html_e( 'View Product', 'dailygadget' ); ?>
                        </a>
                    <?php endif; ?>
                    <button type="button" class="dg-wishlist-remove dg-wishlist-toggle is-favorited w-7 h-7 rounded-full border border-gray-200 text-gray-500 hover:text-red-600 hover:border-red-200 flex items-center justify-center text-sm cursor-pointer" data-product-id="<?php echo esc_attr( $pid ); ?>" aria-label="<?php esc_attr_e( 'Remove from Wishlist', 'dailygadget' ); ?>" title="<?php esc_attr_e( 'Remove', 'dailygadget' ); ?>">
                        &times;
                    </button>
                </div>
            </div>
        </li>
        <?php
    }
    echo '</ul>';
    $html = $items_count > 0 ? ob_get_clean() : '';
    if ( 0 === $items_count ) {
        ob_end_clean();
    }

    wp_send_json_success(
        array(
            'html'  => $html,
            'count' => $items_count,
        )
    );
}
add_action( 'wp_ajax_dg_get_wishlist_products', 'dg_ajax_get_wishlist_products' );
add_action( 'wp_ajax_nopriv_dg_get_wishlist_products', 'dg_ajax_get_wishlist_products' );

/**
 * 4. AJAX Add to Cart
 */
function dg_ajax_add_to_cart() {
    check_ajax_referer( 'dg_theme_nonce', 'nonce' );

    if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) {
        wp_send_json_error( array( 'message' => __( 'Cart is unavailable.', 'dailygadget' ) ) );
    }

    $product_id   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
    $quantity     = isset( $_POST['quantity'] ) ? max( 1, absint( $_POST['quantity'] ) ) : 1;
    $variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
    $variation    = array();

    if ( ! empty( $_POST['variation'] ) && is_array( $_POST['variation'] ) ) {
        foreach ( wp_unslash( $_POST['variation'] ) as $key => $value ) {
            $variation[ sanitize_text_field( $key ) ] = sanitize_text_field( $value );
        }
    }

    $product = wc_get_product( $product_id );
    if ( ! $product || ! $product->is_purchasable() ) {
        wp_send_json_error( array( 'message' => __( 'This product cannot be added to the cart.', 'dailygadget' ) ) );
    }

    $passed_validation = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, $quantity, $variation_id, $variation );
    if ( ! $passed_validation ) {
        wp_send_json_error( array( 'message' => __( 'Product validation failed.', 'dailygadget' ) ) );
    }

    $cart_item_key = WC()->cart->add_to_cart( $product_id, $quantity, $variation_id, $variation );
    if ( ! $cart_item_key ) {
        wp_send_json_error( array( 'message' => __( 'Could not add item to cart.', 'dailygadget' ) ) );
    }

    do_action( 'woocommerce_ajax_added_to_cart', $product_id );
    WC()->cart->calculate_totals();

    $payload            = dg_ajax_get_cart_payload();
    $payload['message'] = sprintf( __( '%s added to cart.', 'dailygadget' ), $product->get_name() );

    wp_send_json_success( $payload );
}
add_action( 'wp_ajax_dg_ajax_add_to_cart', 'dg_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_dg_ajax_add_to_cart', 'dg_ajax_add_to_cart' );

/**
 * 5. AJAX Update Cart Item Quantity / Remove
 */
function dg_ajax_update_cart_item() {
    check_ajax_referer( 'dg_theme_nonce', 'nonce' );

    if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) {
        wp_send_json_error( array( 'message' => __( 'Cart is unavailable.', 'dailygadget' ) ) );
    }

    $cart_item_key = isset( $_POST['cart_item_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) ) : '';
    $quantity      = isset( $_POST['quantity'] ) ? intval( $_POST['quantity'] ) : 1;

    if ( empty( $cart_item_key ) || ! WC()->cart->get_cart_item( $cart_item_key ) ) {
        wp_send_json_error( array( 'message' => __( 'Cart item not found.', 'dailygadget' ) ) );
    }

    if ( $quantity <= 0 ) {
        WC()->cart->remove_cart_item( $cart_item_key );
    } else {
        WC()->cart->set_quantity( $cart_item_key, $quantity, true );
    }

    WC()->cart->calculate_totals();

    wp_send_json_success( dg_ajax_get_cart_payload() );
}
add_action( 'wp_ajax_dg_update_cart_item', 'dg_ajax_update_cart_item' );
add_action( 'wp_ajax_nopriv_dg_update_cart_item', 'dg_ajax_update_cart_item' );

/**
 * 6. Homepage Tabbed Products Filter
 */
function dg_ajax_filter_products_tab() {
    check_ajax_referer( 'dg_theme_nonce', 'nonce' );

    if ( ! class_exists( 'WooCommerce' ) ) {
        wp_send_json_error( array( 'message' => __( 'WooCommerce is not active.', 'dailygadget' ) ) );
    }

    $tab   = isset( $_REQUEST['tab'] ) ? sanitize_key( wp_unslash( $_REQUEST['tab'] ) ) : 'trending';
    $limit = isset( $_REQUEST['limit'] ) ? min( 12, max( 1, absint( $_REQUEST['limit'] ) ) ) : 8;

    $args = array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => $limit,
    );

    switch ( $tab ) {
        case 'new_arrivals':
            $args['orderby'] = 'date';
            $args['order']   = 'DESC';
            break;

        case 'best_sellers':
            $args['meta_key'] = 'total_sales';
            $args['orderby']  = 'meta_value_num';
            $args['order']    = 'DESC';
            break;

        case 'on_sale':
            $sale_ids         = function_exists( 'wc_get_product_ids_on_sale' ) ? wc_get_product_ids_on_sale() : array();
            $args['post__in'] = ! empty( $sale_ids ) ? $sale_ids : array( 0 );
            break;

        case 'trending':
        default:
            $featured_ids = function_exists( 'wc_get_featured_product_ids' ) ? wc_get_featured_product_ids() : array();
            if ( ! empty( $featured_ids ) ) {
                $args['post__in'] = $featured_ids;
            } else {
                $args['meta_key'] = 'total_sales';
                $args['orderby']  = 'meta_value_num';
                $args['order']    = 'DESC';
            }
            break;
    }

    $query = new WP_Query( $args );
    $count = 0;

    ob_start();
    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            $count++;
            wc_get_template_part( 'content', 'product' );
        }
        wp_reset_postdata();
    } else {
        echo '<li class="dg-no-products-msg">' . esc_html__( 'No products found in this collection yet.', 'dailygadget' ) . '</li>';
    }
    $html = ob_get_clean();

    wp_send_json_success(
        array(
            'html'  => $html,
            'count' => $count,
            'tab'   => $tab,
        )
    );
}
add_action( 'wp_ajax_dg_filter_products_tab', 'dg_ajax_filter_products_tab' );
add_action( 'wp_ajax_nopriv_dg_filter_products_tab', 'dg_ajax_filter_products_tab' );
