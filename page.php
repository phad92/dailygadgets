<?php
/**
 * The template for displaying all pages
 *
 * This includes WooCommerce Cart, Checkout, My Account, and standard pages.
 *
 * @package DailyGadget
 */

get_header();
?>

<main id="primary" class="site-main dg-page-main" style="padding: 2.5rem 0 4rem;">
    <div class="dg-container">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class( 'dg-page-article' ); ?>>
                <?php if ( ! is_front_page() && ! ( function_exists( 'is_cart' ) && is_cart() ) && ! ( function_exists( 'is_checkout' ) && is_checkout() ) ) : ?>
                    <header class="entry-header" style="margin-bottom: 2rem;">
                        <h1 class="entry-title" style="font-size: 2.25rem;"><?php the_title(); ?></h1>
                    </header>
                <?php endif; ?>

                <div class="entry-content">
                    <?php
                    the_content();

                    wp_link_pages( array(
                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'dailygadget' ),
                        'after'  => '</div>',
                    ) );
                    ?>
                </div>
            </article>
            <?php
        endwhile;
        ?>
    </div>
</main>

<?php
get_footer();
