<?php
/**
 * The template for displaying all single posts
 *
 * @package DailyGadget
 */

get_header();
?>

<main id="primary" class="site-main dg-single-post" style="padding: 2.5rem 0 4rem;">
    <div class="dg-container" style="max-width: 860px;">
        <?php
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header" style="margin-bottom: 2rem;">
                    <div style="font-size: 0.85rem; color: var(--dg-text-light); margin-bottom: 0.5rem;">
                        <?php echo esc_html( get_the_date() ); ?> • <?php the_category( ', ' ); ?>
                    </div>
                    <h1 class="entry-title" style="font-size: 2.5rem; line-height: 1.2;"><?php the_title(); ?></h1>
                </header>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-featured-image" style="margin-bottom: 2rem; border-radius: 12px; overflow: hidden;">
                        <?php the_post_thumbnail( 'large', array( 'style' => 'width:100%; height:auto;' ) ); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content" style="font-size: 1.05rem; line-height: 1.8; color: #334155;">
                    <?php
                    the_content();

                    wp_link_pages( array(
                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'dailygadget' ),
                        'after'  => '</div>',
                    ) );
                    ?>
                </div>

                <footer class="entry-footer" style="margin-top: 3rem; padding-top: 1.5rem; border-top: 1px solid var(--dg-border);">
                    <?php the_tags( '<div class="post-tags" style="font-size: 0.875rem; color: #64748b;"><strong>' . esc_html__( 'Tags:', 'dailygadget' ) . '</strong> ', ', ', '</div>' ); ?>
                </footer>
            </article>

            <?php
            if ( comments_open() || get_comments_number() ) :
                comments_template();
            endif;

        endwhile;
        ?>
    </div>
</main>

<?php
get_footer();
