<?php
/**
 * The template for displaying product content within loops
 *
 * Phase 6 luxury RNH-grade product card with Tailwind utilities:
 * 20px rounded flex-col card, 5:4 radial image stage, stacked status pills,
 * top-right Wishlist heart, bottom-center slide-up Quick View pill,
 * Playfair Display title, savings highlight, swatches, and pill Add to Cart + WhatsApp icon.
 *
 * @package DailyGadget
 */

defined( 'ABSPATH' ) || exit;

global $product;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
    return;
}

$product_id  = $product->get_id();
$price_html  = $product->get_price_html();
$title       = $product->get_name();
$price_plain = wp_strip_all_tags( wc_price( $product->get_price() ) );
$product_url = get_permalink( $product_id );
$in_stock    = $product->is_in_stock();
$is_preorder = $product->is_on_backorder() || $product->backorders_allowed();
$is_featured = $product->is_featured();
$is_on_sale  = $product->is_on_sale();
$store_name  = get_bloginfo( 'name' );

// Calculate discount percentage & savings amount for simple/sale products.
$regular_price = (float) $product->get_regular_price();
$sale_price    = (float) $product->get_sale_price();
$discount_pct  = 0;
$savings_amt   = 0;
if ( $is_on_sale && $regular_price > 0 && $sale_price > 0 && $regular_price > $sale_price ) {
    $discount_pct = (int) round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
    $savings_amt  = $regular_price - $sale_price;
}

// Build pre-filled WhatsApp order link.
$wa_message = sprintf(
    "Hello %s!\nI would like to order:\n*Product:* %s\n*Price:* %s\n*Link:* %s",
    $store_name,
    $title,
    $price_plain,
    $product_url
);

$wa_url = '';
if ( function_exists( 'dg_get_whatsapp_url' ) ) {
    $wa_url = dg_get_whatsapp_url( $wa_message );
} else {
    $whatsapp_num = function_exists( 'dg_get_option' )
        ? dg_get_option( 'dailygadget_whatsapp_number', '' )
        : get_theme_mod( 'dailygadget_whatsapp_number', '' );
    $clean_wa     = preg_replace( '/[^0-9]/', '', (string) $whatsapp_num );
    if ( $clean_wa ) {
        $wa_url = 'https://api.whatsapp.com/send?phone=' . $clean_wa . '&text=' . rawurlencode( $wa_message );
    }
}

// Secondary gallery image for hover swap.
$gallery_ids        = $product->get_gallery_image_ids();
$secondary_image_id = ! empty( $gallery_ids ) ? (int) $gallery_ids[0] : 0;

// Extract clean category name (ignoring 'uncategorized').
$terms            = get_the_terms( $product_id, 'product_cat' );
$display_cat_name = '';
$display_cat_link = '';
if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
    foreach ( $terms as $term ) {
        if ( 'uncategorized' !== strtolower( $term->slug ) ) {
            $display_cat_name = $term->name;
            $display_cat_link = get_term_link( $term );
            break;
        }
    }
}

// Variation swatches preview (for variable products).
$swatches_preview = array();
if ( $product->is_type( 'variable' ) ) {
    $var_attrs = $product->get_variation_attributes();
    foreach ( $var_attrs as $attr_name => $options ) {
        if ( empty( $options ) ) {
            continue;
        }
        $is_tax = taxonomy_exists( $attr_name );
        foreach ( $options as $opt ) {
            $label = $opt;
            $color = '';
            if ( $is_tax ) {
                $term_obj = get_term_by( 'slug', $opt, $attr_name );
                if ( $term_obj && ! is_wp_error( $term_obj ) ) {
                    $label = $term_obj->name;
                    $color = get_term_meta( $term_obj->term_id, 'product_attribute_color', true );
                }
            }
            $swatches_preview[] = array(
                'label' => $label,
                'color' => $color,
            );
        }
        break;
    }
}
?>
<li <?php wc_product_class( 'dg-product-card group flex flex-col h-full bg-white rounded-2xl border border-gray-100 p-2.5 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300', $product ); ?>>
    <div class="dg-product-thumbnail-wrap aspect-[5/4] rounded-2xl bg-[radial-gradient(circle,#FAFAFA_0%,#F0F0F0_100%)] ring-1 ring-black/5 overflow-clip relative <?php echo $secondary_image_id ? 'has-secondary-img' : ''; ?>">

        <!-- Top-Left Stacked Pill Badges -->
        <div class="absolute top-3 left-3 z-10 flex flex-col items-start gap-1.5 pointer-events-none">
            <?php if ( $is_preorder ) : ?>
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-500 text-white shadow-sm">
                    <?php esc_html_e( 'PREORDER', 'dailygadget' ); ?>
                </span>
            <?php endif; ?>

            <?php if ( $is_featured ) : ?>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-black/85 text-white shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>
                    <?php esc_html_e( 'FEATURED', 'dailygadget' ); ?>
                </span>
            <?php endif; ?>

            <?php if ( $is_on_sale ) : ?>
                <span class="dg-badge-sale inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-red-600 text-white shadow-sm">
                    <?php echo $discount_pct > 0 ? esc_html( '-' . $discount_pct . '%' ) : esc_html__( 'SALE', 'dailygadget' ); ?>
                </span>
            <?php endif; ?>

            <?php if ( ! $in_stock ) : ?>
                <span class="dg-stock-badge dg-stock-out inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-semibold uppercase tracking-wider bg-gray-900/80 text-white shadow-sm">
                    <?php esc_html_e( 'Out of Stock', 'dailygadget' ); ?>
                </span>
            <?php endif; ?>
        </div>

        <!-- Top-Right Circular Wishlist Heart -->
        <button type="button" class="dg-card-favorite-btn dg-btn-favorite-toggle dg-wishlist-toggle absolute top-3 right-3 z-10 w-9 h-9 p-0 aspect-square rounded-full bg-white/95 backdrop-blur-sm shadow-sm ring-1 ring-black/5 flex items-center justify-center text-gray-700 hover:text-red-500 transition-colors cursor-pointer" data-product-id="<?php echo esc_attr( $product_id ); ?>" title="<?php esc_attr_e( 'Save to Wishlist', 'dailygadget' ); ?>" aria-label="<?php esc_attr_e( 'Save to Wishlist', 'dailygadget' ); ?>">
            <span class="dg-card-fav-icon"><?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'heart' ) : '&hearts;'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
        </button>

        <!-- Bottom-Center Slide-Up Quick View Frosted Pill -->
        <button type="button" class="dg-quickview-btn absolute bottom-3 left-1/2 -translate-x-1/2 z-10 inline-flex items-center gap-1.5 opacity-0 translate-y-2 group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 bg-white/95 backdrop-blur-sm text-gray-900 text-xs font-semibold px-4 py-2 rounded-full shadow-md ring-1 ring-black/5 cursor-pointer whitespace-nowrap" data-product-id="<?php echo esc_attr( $product_id ); ?>" title="<?php esc_attr_e( 'Quick View', 'dailygadget' ); ?>" aria-label="<?php esc_attr_e( 'Quick View', 'dailygadget' ); ?>">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
            <span><?php esc_html_e( 'Quick View', 'dailygadget' ); ?></span>
        </button>

        <a href="<?php echo esc_url( $product_url ); ?>" class="dg-product-thumb-link block w-full h-full relative">
            <?php
            if ( has_post_thumbnail() ) {
                the_post_thumbnail( 'woocommerce_thumbnail', array( 'class' => 'dg-product-img-primary w-full h-full object-contain p-4 transition-transform duration-500 group-hover:scale-105' ) );
            } else {
                echo '<img src="' . esc_url( wc_placeholder_img_src() ) . '" alt="' . esc_attr( $title ) . '" class="dg-product-img-primary w-full h-full object-contain p-4 transition-transform duration-500 group-hover:scale-105" />';
            }

            if ( $secondary_image_id ) {
                echo wp_get_attachment_image(
                    $secondary_image_id,
                    'woocommerce_thumbnail',
                    false,
                    array(
                        'class'   => 'dg-product-img-secondary absolute inset-0 w-full h-full object-contain p-4 opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-[#F5F5F4]',
                        'loading' => 'lazy',
                        'alt'     => esc_attr( $title ),
                    )
                );
            }
            ?>
        </a>
    </div>

    <div class="dg-product-body flex flex-col flex-1 pt-2.5 px-1 pb-0.5 gap-1.5">
        <?php if ( ! empty( $display_cat_name ) ) : ?>
            <span class="dg-product-category text-[10px] font-semibold uppercase tracking-[0.16em] text-gray-400">
                <a href="<?php echo esc_url( $display_cat_link ); ?>" class="hover:text-import-navy transition-colors"><?php echo esc_html( $display_cat_name ); ?></a>
            </span>
        <?php endif; ?>

        <h3 class="dg-product-title font-serif text-[17px] font-semibold text-gray-900 leading-snug line-clamp-2 m-0">
            <a href="<?php echo esc_url( $product_url ); ?>" class="hover:text-import-navy transition-colors"><?php echo esc_html( $title ); ?></a>
        </h3>

        <?php if ( wc_review_ratings_enabled() && $product->get_average_rating() > 0 ) : ?>
            <div class="dg-product-rating flex items-center gap-1.5 text-xs text-amber-500">
                <?php echo wc_get_rating_html( $product->get_average_rating(), $product->get_rating_count() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                <span class="dg-rating-count text-gray-400">(<?php echo esc_html( $product->get_review_count() ); ?>)</span>
            </div>
        <?php endif; ?>

        <div class="dg-product-price font-sans flex items-baseline flex-wrap gap-2">
            <?php if ( $savings_amt > 0 ) : ?>
                <span class="text-base font-bold text-gray-900"><?php echo wp_kses_post( wc_price( $sale_price ) ); ?></span>
                <span class="text-xs text-gray-400 line-through"><?php echo wp_kses_post( wc_price( $regular_price ) ); ?></span>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 whitespace-nowrap">
                    <?php echo esc_html__( 'Save', 'dailygadget' ) . ' ' . wp_kses_post( wc_price( $savings_amt ) ); ?>
                </span>
            <?php else : ?>
                <span class="text-base font-bold text-gray-900"><?php echo wp_kses_post( $price_html ); ?></span>
            <?php endif; ?>
        </div>

        <?php if ( ! empty( $swatches_preview ) ) : ?>
            <div class="dg-swatches flex items-center flex-wrap gap-1.5 py-1" aria-label="<?php esc_attr_e( 'Available options', 'dailygadget' ); ?>">
                <?php
                $shown = 0;
                $total = count( $swatches_preview );
                foreach ( $swatches_preview as $swatch ) :
                    if ( $shown >= 4 ) {
                        break;
                    }
                    $shown++;
                    if ( ! empty( $swatch['color'] ) ) :
                        ?>
                        <span class="dg-swatch-item dg-swatch-color w-4 h-4 rounded-full ring-1 ring-black/15 inline-block" style="background-color: <?php echo esc_attr( $swatch['color'] ); ?>;" title="<?php echo esc_attr( $swatch['label'] ); ?>"></span>
                    <?php else : ?>
                        <span class="dg-swatch-item dg-swatch-label px-2 py-0.5 text-[11px] font-medium rounded-full bg-gray-100 text-gray-700 border border-gray-200"><?php echo esc_html( $swatch['label'] ); ?></span>
                    <?php
                    endif;
                endforeach;
                if ( $total > 4 ) :
                    ?>
                    <span class="dg-swatch-more text-[11px] text-gray-400 font-medium">+<?php echo esc_html( $total - 4 ); ?></span>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="dg-product-actions mt-auto pt-2 flex items-center gap-2 w-full">
            <div class="dg-loop-atc-slot flex-1 min-w-0 w-full flex">
                <?php woocommerce_template_loop_add_to_cart(); ?>
            </div>
            <?php if ( ! empty( $wa_url ) ) : ?>
                <a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="dg-card-wa-btn w-10 h-10 shrink-0 rounded-full bg-emerald-50 text-emerald-600 hover:bg-whatsapp hover:text-white flex items-center justify-center transition-colors" data-product-title="<?php echo esc_attr( $title ); ?>" data-product-price="<?php echo esc_attr( $price_plain ); ?>" data-product-url="<?php echo esc_url( $product_url ); ?>" title="<?php esc_attr_e( 'Order on WhatsApp', 'dailygadget' ); ?>" aria-label="<?php esc_attr_e( 'Order on WhatsApp', 'dailygadget' ); ?>">
                    <?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'whatsapp' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</li>
