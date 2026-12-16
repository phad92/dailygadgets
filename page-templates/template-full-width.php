<?php
/**
 * Template Name: Full Width (Elementor & WPBakery)
 * Template Post Type: page, post
 *
 * Designed for visual drag-and-drop page builders like Elementor,
 * WPBakery, and Gutenberg Full-Width layouts with zero intrusive paddings.
 *
 * @package DailyGadget
 */

get_header();
?>

<main id="primary" class="site-main dg-builder-fullwidth">
    <?php
    while ( have_posts() ) :
        the_post();
        the_content();

        if ( comments_open() || get_comments_number() ) :
            comments_template();
        endif;
    endwhile;
    ?>
</main>

<?php
get_footer();
