<?php
/**
 * Front Page Template for DailyGadget v2.1
 *
 * Tailwind CSS + RNH Imports-inspired editorial storefront layout.
 *
 * @package DailyGadget
 */

get_header();

$store_name = get_bloginfo( 'name' );
$shop_url   = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );

$dg_opt = static function( $key, $default = '' ) {
    if ( function_exists( 'dg_get_option' ) ) {
        return dg_get_option( $key, $default );
    }
    return get_theme_mod( $key, $default );
};

$dg_wa_url = static function( $message = '' ) use ( $dg_opt ) {
    if ( function_exists( 'dg_get_whatsapp_url' ) ) {
        return dg_get_whatsapp_url( $message );
    }
    $raw_phone = preg_replace( '/[^0-9]/', '', (string) $dg_opt( 'dailygadget_whatsapp_number', '' ) );
    if ( '' === $raw_phone ) {
        return '';
    }
    $url = 'https://api.whatsapp.com/send?phone=' . rawurlencode( $raw_phone );
    if ( '' !== $message ) {
        $url .= '&text=' . rawurlencode( $message );
    }
    return $url;
};

// 1. Hero options.
$hero_bg_image    = $dg_opt( 'dailygadget_hero_bg_image', '' );
$hero_badge       = $dg_opt( 'dailygadget_hero_badge', __( 'Direct Online Orders & Fast Delivery', 'dailygadget' ) );
$hero_heading     = $dg_opt( 'dailygadget_hero_heading', __( 'Smart Gadgets & Everyday Goods At Mini Store Prices', 'dailygadget' ) );
$hero_subtitle    = $dg_opt( 'dailygadget_hero_subtitle', __( 'Discover high-quality mobile accessories, smart gadgets, and lifestyle essentials. Order online in seconds with doorstep delivery and Cash on Delivery.', 'dailygadget' ) );
$hero_cta_text    = $dg_opt( 'dailygadget_hero_primary_cta_text', __( 'Shop Now', 'dailygadget' ) );
$hero_cta_url     = $dg_opt( 'dailygadget_hero_primary_cta_url', $shop_url );
$hero_sec_text    = $dg_opt( 'dailygadget_hero_secondary_cta_text', __( 'Browse Products', 'dailygadget' ) );
$hero_sec_url     = $dg_opt( 'dailygadget_hero_secondary_cta_url', '#featured-products' );

// 2. Promo Split Banners options.
$promo_1_badge = $dg_opt( 'dailygadget_promo_banner_1_badge', __( 'Just Dropped', 'dailygadget' ) );
$promo_1_title = $dg_opt( 'dailygadget_promo_banner_1_title', __( 'Up to 30% Off Smart Accessories', 'dailygadget' ) );
$promo_1_desc  = $dg_opt( 'dailygadget_promo_banner_1_text', __( 'Chargers, wireless earbuds, cables, and everyday desk upgrades ready for same-day dispatch.', 'dailygadget' ) );
$promo_1_btn   = $dg_opt( 'dailygadget_promo_banner_1_cta_text', __( 'Shop Deals', 'dailygadget' ) );
$promo_1_url   = $dg_opt( 'dailygadget_promo_banner_1_cta_url', $shop_url );

$promo_2_badge = $dg_opt( 'dailygadget_promo_banner_2_badge', __( 'New Season', 'dailygadget' ) );
$promo_2_title = $dg_opt( 'dailygadget_promo_banner_2_title', __( 'Essential Home & Lifestyle Tech', 'dailygadget' ) );
$promo_2_desc  = $dg_opt( 'dailygadget_promo_banner_2_text', __( 'Curated gadgets tested for durability, backed by our 7-day replacement promise.', 'dailygadget' ) );
$promo_2_btn   = $dg_opt( 'dailygadget_promo_banner_2_cta_text', __( 'Browse Collection', 'dailygadget' ) );
$promo_2_url   = $dg_opt( 'dailygadget_promo_banner_2_cta_url', $shop_url );

// 4. Social Proof Split options.
$sp_eyebrow = $dg_opt( 'dailygadget_social_proof_eyebrow', __( 'TOP RATED', 'dailygadget' ) );
$sp_heading = $dg_opt( 'dailygadget_social_proof_heading', __( 'Loved by buyers across Ghana.', 'dailygadget' ) );
$sp_rating  = $dg_opt( 'dailygadget_social_proof_rating', '5.0' );
$sp_stat    = $dg_opt( 'dailygadget_social_proof_stat', __( '100% Verified buyers', 'dailygadget' ) );

$testimonials = array(
    array(
        'quote'  => $dg_opt( 'dailygadget_testimonial_1_quote', __( 'Ordered a wireless charger and earbuds via WhatsApp in the morning, and they arrived the next afternoon. Packaging and quality were spot on.', 'dailygadget' ) ),
        'author' => $dg_opt( 'dailygadget_testimonial_1_author', __( 'Amina K.', 'dailygadget' ) ),
        'role'   => $dg_opt( 'dailygadget_testimonial_1_role', __( 'Verified Buyer • Cash on Delivery', 'dailygadget' ) ),
    ),
    array(
        'quote'  => $dg_opt( 'dailygadget_testimonial_2_quote', __( 'Super responsive support team and great mini-store prices. Being able to check stock and order directly made the whole process effortless.', 'dailygadget' ) ),
        'author' => $dg_opt( 'dailygadget_testimonial_2_author', __( 'Daniel M.', 'dailygadget' ) ),
        'role'   => $dg_opt( 'dailygadget_testimonial_2_role', __( 'Verified Buyer • Repeat Customer', 'dailygadget' ) ),
    ),
    array(
        'quote'  => $dg_opt( 'dailygadget_testimonial_3_quote', __( 'Fast delivery and exact product as shown in the photos. The 7-day replacement guarantee gave me total confidence to order.', 'dailygadget' ) ),
        'author' => $dg_opt( 'dailygadget_testimonial_3_author', __( 'Sarah T.', 'dailygadget' ) ),
        'role'   => $dg_opt( 'dailygadget_testimonial_3_role', __( 'Verified Buyer • Mobile Accessories', 'dailygadget' ) ),
    ),
);

// 5. Value Proposition Strip (4 columns).
$trust_items = array(
    array(
        'icon'  => 'truck',
        'title' => $dg_opt( 'dailygadget_trust_title_1', __( 'Fast Delivery', 'dailygadget' ) ),
        'desc'  => $dg_opt( 'dailygadget_trust_text_1', __( 'Dispatched within 24-48 hours', 'dailygadget' ) ),
    ),
    array(
        'icon'  => 'shield',
        'title' => $dg_opt( 'dailygadget_trust_title_2', __( 'Cash on Delivery', 'dailygadget' ) ),
        'desc'  => $dg_opt( 'dailygadget_trust_text_2', __( 'Pay safely when package arrives', 'dailygadget' ) ),
    ),
    array(
        'icon'  => 'refresh',
        'title' => $dg_opt( 'dailygadget_trust_title_3', __( 'Warranty & Returns', 'dailygadget' ) ),
        'desc'  => $dg_opt( 'dailygadget_trust_text_3', __( '7 days replacement guarantee', 'dailygadget' ) ),
    ),
    array(
        'icon'  => 'headphones',
        'title' => $dg_opt( 'dailygadget_trust_title_4', __( 'WhatsApp Support', 'dailygadget' ) ),
        'desc'  => $dg_opt( 'dailygadget_trust_text_4', __( 'Friendly assistance anytime', 'dailygadget' ) ),
    ),
);

// 6. Bottom CTA & Newsletter options.
$cta_wa_link     = $dg_wa_url( sprintf( __( 'Hi %s! I have a question about an order.', 'dailygadget' ), $store_name ) );
$store_email     = $dg_opt( 'dailygadget_store_email', '' );
$newsletter_head = $dg_opt( 'dailygadget_newsletter_heading', __( 'Get Weekly Gadget Drops & Flash Deals', 'dailygadget' ) );
$newsletter_sub  = $dg_opt( 'dailygadget_newsletter_subtitle', __( 'Join our VIP list for new arrivals, restock alerts, and subscriber-only discounts.', 'dailygadget' ) );
?>

<main id="primary" class="site-main font-sans text-gray-900 bg-white">

    <!-- 1. Full-Bleed Editorial Hero -->
    <?php
    $hero_section_classes = $hero_bg_image
        ? 'min-h-[62vh] items-end'
        : 'items-center py-12 sm:py-16 lg:py-20';
    $hero_inner_classes   = $hero_bg_image
        ? 'pb-14 pt-20'
        : '';
    ?>
    <section class="relative flex justify-center text-center text-white overflow-hidden bg-midnight-navy <?php echo esc_attr( $hero_section_classes ); ?>">
        <?php if ( $hero_bg_image ) : ?>
            <img src="<?php echo esc_url( $hero_bg_image ); ?>" alt="<?php echo esc_attr( $hero_heading ); ?>" class="absolute inset-0 w-full h-full object-cover" />
        <?php else : ?>
            <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,#1B2A6B_0%,#0F1A47_55%,#070D26_100%)]" aria-hidden="true"></div>
        <?php endif; ?>

        <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/50 to-black/20" aria-hidden="true"></div>

        <div class="relative z-10 w-full max-w-4xl mx-auto px-4 sm:px-6 <?php echo esc_attr( $hero_inner_classes ); ?>">
            <?php if ( $hero_badge ) : ?>
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/20 text-xs sm:text-sm font-medium tracking-wide mb-6">
                    <span class="w-2 h-2 rounded-full bg-whatsapp animate-pulse" aria-hidden="true"></span>
                    <span><?php echo esc_html( $hero_badge ); ?></span>
                </div>
            <?php endif; ?>

            <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight leading-tight text-white mb-5">
                <?php echo esc_html( $hero_heading ); ?>
            </h1>

            <p class="text-base sm:text-lg text-white/85 max-w-2xl mx-auto mb-8 font-light leading-relaxed">
                <?php echo esc_html( $hero_subtitle ); ?>
            </p>

            <div class="flex flex-wrap items-center justify-center gap-3.5 mb-8">
                <a href="<?php echo esc_url( $hero_cta_url ? $hero_cta_url : $shop_url ); ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-import-navy hover:bg-midnight-navy text-white font-semibold text-sm sm:text-base shadow-lg transition no-underline">
                    <span><?php echo esc_html( $hero_cta_text ); ?></span>
                    <span aria-hidden="true">&rarr;</span>
                </a>

                <a href="<?php echo esc_url( $hero_sec_url ? $hero_sec_url : '#featured-products' ); ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-white/15 hover:bg-white/25 backdrop-blur-md border border-white/30 text-white font-semibold text-sm sm:text-base transition no-underline">
                    <span><?php echo esc_html( $hero_sec_text ); ?></span>
                </a>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs sm:text-sm text-white/80 font-medium">
                <span><?php esc_html_e( 'Direct Import', 'dailygadget' ); ?></span>
                <span aria-hidden="true">&middot;</span>
                <span><?php esc_html_e( 'Verified Quality', 'dailygadget' ); ?></span>
                <span aria-hidden="true">&middot;</span>
                <span><?php esc_html_e( 'Best Prices', 'dailygadget' ); ?></span>
            </div>
        </div>
    </section>

    <!-- 2. Tabbed Featured Products -->
    <section id="featured-products" class="py-10 sm:py-14 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                <div>
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-import-navy mb-2 block">
                        <?php esc_html_e( 'FRESH IN', 'dailygadget' ); ?>
                    </span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-gray-900 m-0">
                        <?php esc_html_e( 'Featured Products', 'dailygadget' ); ?>
                    </h2>
                </div>

                <div class="dg-tabs-nav inline-flex items-center gap-1.5 p-1.5 rounded-full bg-stone-surface border border-gray-200 overflow-x-auto max-w-full" role="tablist" aria-label="<?php esc_attr_e( 'Product Collections', 'dailygadget' ); ?>">
                    <button type="button" class="dg-tab-btn is-active px-4 py-2 rounded-full text-xs sm:text-sm font-semibold whitespace-nowrap transition" role="tab" aria-selected="true" data-tab="trending">
                        <?php esc_html_e( 'Trending', 'dailygadget' ); ?>
                    </button>
                    <button type="button" class="dg-tab-btn px-4 py-2 rounded-full text-xs sm:text-sm font-semibold whitespace-nowrap transition" role="tab" aria-selected="false" data-tab="new_arrivals">
                        <?php esc_html_e( 'New Arrivals', 'dailygadget' ); ?>
                    </button>
                    <button type="button" class="dg-tab-btn px-4 py-2 rounded-full text-xs sm:text-sm font-semibold whitespace-nowrap transition" role="tab" aria-selected="false" data-tab="best_sellers">
                        <?php esc_html_e( 'Best Sellers', 'dailygadget' ); ?>
                    </button>
                    <button type="button" class="dg-tab-btn px-4 py-2 rounded-full text-xs sm:text-sm font-semibold whitespace-nowrap transition" role="tab" aria-selected="false" data-tab="on_sale">
                        <?php esc_html_e( 'On Sale', 'dailygadget' ); ?>
                    </button>
                </div>
            </div>

            <div class="dg-tabs-content" id="dg-products-tab-panel">
                <?php
                if ( class_exists( 'WooCommerce' ) ) {
                    $args = array(
                        'post_type'      => 'product',
                        'posts_per_page' => 8,
                        'post_status'    => 'publish',
                        'orderby'        => 'date',
                        'order'          => 'DESC',
                    );
                    $products_query = new WP_Query( $args );

                    if ( $products_query->have_posts() ) {
                        echo '<ul class="products dg-products-grid" id="dg-tabbed-products-grid">';
                        while ( $products_query->have_posts() ) {
                            $products_query->the_post();
                            wc_get_template_part( 'content', 'product' );
                        }
                        echo '</ul>';
                        wp_reset_postdata();
                    } else {
                        ?>
                        <div class="bg-stone-surface border border-dashed border-gray-300 rounded-2xl p-12 text-center">
                            <span class="text-4xl block mb-3" aria-hidden="true">&#128717;&#65039;</span>
                            <h3 class="font-serif text-xl font-bold text-gray-900 mb-2"><?php esc_html_e( 'No products found yet!', 'dailygadget' ); ?></h3>
                            <p class="text-gray-600 max-w-md mx-auto mb-6 text-sm"><?php esc_html_e( 'Your store theme is ready. Add your first product in your WordPress Admin dashboard under Products > Add New.', 'dailygadget' ); ?></p>
                            <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=product' ) ); ?>" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-import-navy text-white font-semibold text-sm no-underline">
                                <?php esc_html_e( 'Add Your First Product', 'dailygadget' ); ?>
                            </a>
                        </div>
                        <?php
                    }
                } else {
                    ?>
                    <div class="bg-stone-surface border border-dashed border-gray-300 rounded-2xl p-12 text-center">
                        <span class="text-4xl block mb-3" aria-hidden="true">&#128268;</span>
                        <h3 class="font-serif text-xl font-bold text-gray-900 mb-2"><?php esc_html_e( 'WooCommerce Plugin Recommended', 'dailygadget' ); ?></h3>
                        <p class="text-gray-600 max-w-md mx-auto mb-6 text-sm"><?php esc_html_e( 'Please install and activate the free WooCommerce plugin in Plugins > Add New to unlock the product catalog, cart, and checkout features.', 'dailygadget' ); ?></p>
                        <a href="<?php echo esc_url( admin_url( 'plugin-install.php?s=woocommerce&tab=search&type=term' ) ); ?>" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-import-navy text-white font-semibold text-sm no-underline">
                            <?php esc_html_e( 'Install WooCommerce Plugin', 'dailygadget' ); ?>
                        </a>
                    </div>
                    <?php
                }
                ?>
            </div>

            <div class="mt-10 text-center">
                <a href="<?php echo esc_url( $shop_url ); ?>" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full bg-import-navy hover:bg-midnight-navy text-white font-semibold text-sm shadow-md transition no-underline">
                    <span><?php esc_html_e( 'Shop All Products', 'dailygadget' ); ?></span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <!-- 4. Shop by Collection -->
    <?php
    if ( class_exists( 'WooCommerce' ) ) :
        $uncat_id = (int) get_option( 'default_product_cat', 0 );
        $cat_args = array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => true,
            'number'     => 6,
            'orderby'    => 'count',
            'order'      => 'DESC',
        );
        if ( $uncat_id > 0 ) {
            $cat_args['exclude'] = array( $uncat_id );
        }
        $product_categories = get_terms( $cat_args );
        if ( is_wp_error( $product_categories ) || empty( $product_categories ) ) {
            $cat_args['hide_empty'] = false;
            $product_categories     = get_terms( $cat_args );
        }

        if ( ! is_wp_error( $product_categories ) && ! empty( $product_categories ) ) :
            ?>
            <section class="py-10 sm:py-14 bg-stone-surface border-y border-gray-100">
                <div class="max-w-7xl mx-auto px-4 sm:px-6">
                    <div class="flex items-end justify-between gap-4 mb-10">
                        <div>
                            <span class="text-xs font-bold uppercase tracking-[0.2em] text-import-navy mb-2 block">
                                <?php esc_html_e( 'COLLECTIONS', 'dailygadget' ); ?>
                            </span>
                            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-gray-900 m-0">
                                <?php esc_html_e( 'Shop by Collection', 'dailygadget' ); ?>
                            </h2>
                        </div>
                        <a href="<?php echo esc_url( $shop_url ); ?>" class="text-sm font-semibold text-import-navy hover:text-midnight-navy inline-flex items-center gap-1.5 no-underline shrink-0">
                            <span><?php esc_html_e( 'View All', 'dailygadget' ); ?></span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                        <?php foreach ( $product_categories as $category ) :
                            $thumb_id  = get_term_meta( $category->term_id, 'thumbnail_id', true );
                            $thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'woocommerce_thumbnail' ) : '';
                            $cat_link  = get_term_link( $category );
                            if ( is_wp_error( $cat_link ) ) {
                                continue;
                            }
                            ?>
                            <a href="<?php echo esc_url( $cat_link ); ?>" class="group relative aspect-square rounded-2xl overflow-hidden bg-midnight-navy shadow-sm ring-1 ring-black/5 no-underline">
                                <?php if ( $thumb_url ) : ?>
                                    <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $category->name ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy" />
                                <?php else : ?>
                                    <div class="w-full h-full bg-gradient-to-br from-import-navy to-midnight-navy flex items-center justify-center text-white/30 text-4xl" aria-hidden="true">&#128241;</div>
                                <?php endif; ?>
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/25 to-transparent" aria-hidden="true"></div>
                                <div class="absolute inset-x-0 bottom-0 p-4 text-left">
                                    <h3 class="font-serif text-base font-bold text-white m-0 leading-snug">
                                        <?php echo esc_html( $category->name ); ?>
                                    </h3>
                                    <span class="text-xs text-white/75 font-medium">
                                        <?php
                                        printf(
                                            /* translators: %d: number of products */
                                            esc_html( _n( '%d item', '%d items', (int) $category->count, 'dailygadget' ) ),
                                            (int) $category->count
                                        );
                                        ?>
                                    </span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
            <?php
        endif;
    endif;
    ?>

    <!-- 5. Promotional Split Banners -->
    <section class="py-10 sm:py-14 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="rounded-3xl p-8 sm:p-10 relative overflow-hidden bg-gradient-to-br from-midnight-navy to-import-navy text-white flex flex-col justify-between min-h-[280px] shadow-lg">
                    <div>
                        <span class="inline-block px-3.5 py-1 rounded-full bg-white/15 backdrop-blur text-xs font-bold uppercase tracking-widest mb-4">
                            <?php echo esc_html( $promo_1_badge ); ?>
                        </span>
                        <h3 class="font-serif text-2xl sm:text-3xl font-bold text-white mb-3">
                            <?php echo esc_html( $promo_1_title ); ?>
                        </h3>
                        <p class="text-white/80 text-sm sm:text-base max-w-md mb-6 leading-relaxed">
                            <?php echo esc_html( $promo_1_desc ); ?>
                        </p>
                    </div>
                    <div>
                        <a href="<?php echo esc_url( $promo_1_url ? $promo_1_url : $shop_url ); ?>" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white text-midnight-navy hover:bg-stone-surface font-bold text-sm shadow transition no-underline">
                            <span><?php echo esc_html( $promo_1_btn ); ?></span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="rounded-3xl p-8 sm:p-10 relative overflow-hidden bg-gradient-to-br from-import-navy to-slate-900 text-white flex flex-col justify-between min-h-[280px] shadow-lg">
                    <div>
                        <span class="inline-block px-3.5 py-1 rounded-full bg-white/15 backdrop-blur text-xs font-bold uppercase tracking-widest mb-4">
                            <?php echo esc_html( $promo_2_badge ); ?>
                        </span>
                        <h3 class="font-serif text-2xl sm:text-3xl font-bold text-white mb-3">
                            <?php echo esc_html( $promo_2_title ); ?>
                        </h3>
                        <p class="text-white/80 text-sm sm:text-base max-w-md mb-6 leading-relaxed">
                            <?php echo esc_html( $promo_2_desc ); ?>
                        </p>
                    </div>
                    <div>
                        <a href="<?php echo esc_url( $promo_2_url ? $promo_2_url : $shop_url ); ?>" class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white text-midnight-navy hover:bg-stone-surface font-bold text-sm shadow transition no-underline">
                            <span><?php echo esc_html( $promo_2_btn ); ?></span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 6. Social Proof Split -->
    <section class="py-10 sm:py-14 bg-stone-surface border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

                <div class="lg:col-span-5">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-import-navy mb-2 block">
                        <?php echo esc_html( $sp_eyebrow ); ?>
                    </span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-gray-900 leading-tight mb-5">
                        <?php echo esc_html( $sp_heading ); ?>
                    </h2>

                    <div class="flex flex-wrap items-center gap-4 mb-7">
                        <div class="px-4 py-2.5 rounded-2xl bg-white border border-gray-200 shadow-sm flex items-center gap-2">
                            <span class="text-amber-400 text-base" aria-hidden="true">&#9733;</span>
                            <span class="font-bold text-gray-900 text-sm"><?php echo esc_html( $sp_rating ); ?></span>
                            <span class="text-xs text-gray-500"><?php esc_html_e( 'average rating', 'dailygadget' ); ?></span>
                        </div>
                        <div class="px-4 py-2.5 rounded-2xl bg-white border border-gray-200 shadow-sm text-xs font-semibold text-gray-700">
                            <?php echo esc_html( $sp_stat ); ?>
                        </div>
                    </div>

                    <a href="<?php echo esc_url( $shop_url ); ?>" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-import-navy hover:bg-midnight-navy text-white font-semibold text-sm shadow-md transition no-underline">
                        <span><?php esc_html_e( 'Start your order', 'dailygadget' ); ?></span>
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="lg:col-span-7 space-y-4">
                    <?php foreach ( $testimonials as $review ) : ?>
                        <article class="bg-white rounded-2xl p-6 border border-gray-200/80 shadow-sm">
                            <div class="text-amber-400 text-sm tracking-widest mb-2.5" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'dailygadget' ); ?>">
                                &#9733;&#9733;&#9733;&#9733;&#9733;
                            </div>
                            <blockquote class="text-gray-700 text-sm sm:text-base leading-relaxed mb-4">
                                &ldquo;<?php echo esc_html( $review['quote'] ); ?>&rdquo;
                            </blockquote>
                            <div class="flex items-center justify-between gap-2 pt-3 border-t border-gray-100 text-xs">
                                <span class="font-bold text-gray-900"><?php echo esc_html( $review['author'] ); ?></span>
                                <span class="text-gray-500"><?php echo esc_html( $review['role'] ); ?></span>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    </section>

    <!-- 7. 4-Column Value Proposition Strip -->
    <section class="py-10 sm:py-14 bg-white" aria-label="<?php esc_attr_e( 'Store Guarantees', 'dailygadget' ); ?>">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ( $trust_items as $item ) : ?>
                    <div class="bg-stone-surface rounded-2xl p-6 border border-gray-100">
                        <div class="w-12 h-12 rounded-2xl bg-import-navy/10 text-import-navy flex items-center justify-center mb-4">
                            <?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( $item['icon'] ) : ''; ?>
                        </div>
                        <div class="w-8 h-0.5 bg-import-navy/30 mb-3" aria-hidden="true"></div>
                        <h4 class="font-serif text-lg font-bold text-gray-900 mb-1">
                            <?php echo esc_html( $item['title'] ); ?>
                        </h4>
                        <p class="text-sm text-gray-600 m-0 leading-relaxed">
                            <?php echo esc_html( $item['desc'] ); ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 8. WhatsApp CTA & Newsletter Card -->
    <section class="py-10 sm:py-14 bg-stone-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="rounded-3xl bg-gradient-to-br from-midnight-navy via-import-navy to-midnight-navy text-white p-8 sm:p-12 shadow-xl">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">

                    <div class="lg:col-span-7">
                        <span class="text-xs font-bold uppercase tracking-[0.2em] text-whatsapp mb-2 block">
                            <?php esc_html_e( 'DIRECT SUPPORT', 'dailygadget' ); ?>
                        </span>
                        <h3 class="font-serif text-3xl sm:text-4xl font-bold text-white mb-3">
                            <?php esc_html_e( 'Still have questions?', 'dailygadget' ); ?>
                        </h3>
                        <p class="text-white/80 text-sm sm:text-base max-w-xl mb-6 leading-relaxed">
                            <?php esc_html_e( 'Chat with our team on WhatsApp for instant stock checks, delivery estimates, or bulk pricing.', 'dailygadget' ); ?>
                        </p>

                        <div class="flex flex-wrap items-center gap-3">
                            <?php if ( $cta_wa_link ) : ?>
                                <a href="<?php echo esc_url( $cta_wa_link ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-whatsapp hover:opacity-95 text-white font-bold text-sm shadow-lg transition no-underline">
                                    <?php echo function_exists( 'dailygadget_get_icon' ) ? dailygadget_get_icon( 'whatsapp' ) : ''; ?>
                                    <span><?php esc_html_e( 'Chat on WhatsApp', 'dailygadget' ); ?></span>
                                </a>
                            <?php endif; ?>

                            <?php if ( $store_email ) : ?>
                                <a href="mailto:<?php echo esc_attr( $store_email ); ?>" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white/15 hover:bg-white/25 border border-white/25 text-white font-semibold text-sm transition no-underline">
                                    <span><?php esc_html_e( 'Email Us', 'dailygadget' ); ?></span>
                                </a>
                            <?php else : ?>
                                <a href="<?php echo esc_url( $shop_url ); ?>" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white/15 hover:bg-white/25 border border-white/25 text-white font-semibold text-sm transition no-underline">
                                    <span><?php esc_html_e( 'Browse Store', 'dailygadget' ); ?></span>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <div class="bg-white text-gray-900 rounded-2xl p-6 sm:p-7 shadow-lg">
                            <h4 class="font-serif text-xl font-bold text-gray-900 mb-1.5">
                                <?php echo esc_html( $newsletter_head ); ?>
                            </h4>
                            <p class="text-sm text-gray-600 mb-5">
                                <?php echo esc_html( $newsletter_sub ); ?>
                            </p>
                            <form class="dg-newsletter-form flex flex-col sm:flex-row gap-2.5" action="#" method="post" onsubmit="event.preventDefault(); this.classList.add('is-submitted');">
                                <label for="dg-home-newsletter-email" class="screen-reader-text"><?php esc_html_e( 'Email address', 'dailygadget' ); ?></label>
                                <input type="email" id="dg-home-newsletter-email" name="email" class="flex-1 min-w-0 h-11 px-4 rounded-full border border-gray-300 text-sm text-gray-900 focus:outline-none focus:border-import-navy" placeholder="<?php esc_attr_e( 'Enter your email...', 'dailygadget' ); ?>" required />
                                <button type="submit" class="h-11 px-6 rounded-full bg-import-navy hover:bg-midnight-navy text-white font-semibold text-sm transition shrink-0">
                                    <?php esc_html_e( 'Subscribe', 'dailygadget' ); ?>
                                </button>
                            </form>
                            <p class="dg-newsletter-success hidden mt-3 text-xs font-semibold text-emerald-600" aria-live="polite">
                                <?php esc_html_e( 'Thanks for subscribing! Watch your inbox for our next deal.', 'dailygadget' ); ?>
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
