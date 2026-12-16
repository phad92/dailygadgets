<?php
/**
 * The main template file
 *
 * @package DailyGadget
 */

get_header();
?>

<main id="primary" class="site-main dg-blog-main" style="padding: 2.5rem 0 4rem;">
    <div class="dg-container">
        
        <?php if ( have_posts() ) : ?>

            <header class="page-header" style="margin-bottom: 2.5rem;">
                <h1 class="page-title" style="font-size: 2.25rem;">
                    <?php
                    if ( is_home() && ! is_front_page() ) {
                        single_post_title();
                    } else {
                        esc_html_e( 'Latest News & Store Updates', 'dailygadget' );
                    }
                    ?>
                </h1>
            </header>

            <div class="dg-posts-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem;">
                <?php
                while ( have_posts() ) :
                    the_post();
                    ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'dg-post-card' ); ?> style="background:#fff; border:1px solid var(--dg-border); border-radius:12px; overflow:hidden; display:flex; flex-direction:column;">
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="post-thumbnail" style="aspect-ratio: 16/9; overflow:hidden;">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'medium_large', array( 'style' => 'width:100%; height:100%; object-fit:cover;' ) ); ?>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="post-body" style="padding: 1.5rem; display:flex; flex-direction:column; flex:1;">
                            <div style="font-size: 0.8rem; color: var(--dg-text-light); margin-bottom: 0.5rem;">
                                <?php echo esc_html( get_the_date() ); ?>
                            </div>

                            <h2 style="font-size: 1.25rem; font-weight:700; margin-bottom: 0.75rem;">
                                <a href="<?php the_permalink(); ?>" style="color:var(--dg-primary);"><?php the_title(); ?></a>
                            </h2>

                            <div style="font-size: 0.9rem; color: var(--dg-text-muted); margin-bottom: 1.25rem; line-height:1.6;">
                                <?php the_excerpt(); ?>
                            </div>

                            <a href="<?php the_permalink(); ?>" class="dg-btn dg-btn-outline dg-btn-sm" style="margin-top:auto; align-self:flex-start;">
                                <?php esc_html_e( 'Read More', 'dailygadget' ); ?> &rarr;
                            </a>
                        </div>
                    </article>
                    <?php
                endwhile;
                ?>
            </div>

            <div style="margin-top: 3rem;">
                <?php
                the_posts_pagination( array(
                    'mid_size'  => 2,
                    'prev_text' => '&larr; ' . esc_html__( 'Previous', 'dailygadget' ),
                    'next_text' => esc_html__( 'Next', 'dailygadget' ) . ' &rarr;',
                ) );
                ?>
            </div>

        <?php else : ?>

            <div style="background:#fff; border:1px solid var(--dg-border); border-radius:12px; padding:3rem; text-align:center;">
                <h2><?php esc_html_e( 'Nothing Found', 'dailygadget' ); ?></h2>
                <p style="color:var(--dg-text-muted); margin-top:0.5rem;"><?php esc_html_e( 'It seems we can’t find what you’re looking for.', 'dailygadget' ); ?></p>
            </div>

        <?php endif; ?>

    </div>
</main>

<?php
get_footer();
