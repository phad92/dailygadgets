<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package DailyGadget
 */

get_header();

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>

<main id="primary" class="site-main" style="padding: 4rem 0 6rem; text-align: center;">
    <div class="dg-container" style="max-width: 600px;">
        <div style="background:#fff; border:1px solid var(--dg-border); border-radius:16px; padding:3.5rem 2rem; box-shadow:var(--dg-shadow-sm);">
            <div style="font-size: 4.5rem; font-weight: 800; color: var(--dg-accent); line-height: 1; margin-bottom: 1rem;">
                404
            </div>
            <h1 style="font-size: 1.75rem; margin-bottom: 0.75rem;"><?php esc_html_e( 'Page or Product Not Found', 'dailygadget' ); ?></h1>
            <p style="color: var(--dg-text-muted); margin-bottom: 2rem; font-size: 0.95rem;">
                <?php esc_html_e( 'The page you were looking for doesn’t exist or might have been moved. Try searching or browse our store catalog.', 'dailygadget' ); ?>
            </p>

            <form role="search" method="get" class="dg-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>" style="margin-bottom: 2rem;">
                <input type="search" class="dg-search-input" placeholder="<?php esc_attr_e( 'Search gadgets and products...', 'dailygadget' ); ?>" name="s" />
                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                    <input type="hidden" name="post_type" value="product" />
                <?php endif; ?>
                <button type="submit" class="dg-search-btn" aria-label="<?php esc_attr_e( 'Search', 'dailygadget' ); ?>">
                    <?php echo dailygadget_get_icon( 'search' ); ?>
                </button>
            </form>

            <a href="<?php echo esc_url( $shop_url ); ?>" class="dg-btn dg-btn-primary">
                <?php esc_html_e( 'Back to Store Catalog', 'dailygadget' ); ?> &rarr;
            </a>
        </div>
    </div>
</main>

<?php
get_footer();
