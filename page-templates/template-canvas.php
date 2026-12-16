<?php
/**
 * Template Name: Blank Canvas (Elementor & WPBakery)
 * Template Post Type: page
 *
 * Dedicated blank canvas template without theme header/footer,
 * allowing Elementor Canvas and WPBakery custom full-page landing builders.
 *
 * @package DailyGadget
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class( 'dg-canvas-layout' ); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site dg-canvas-site">
    <main id="primary" class="site-main dg-canvas-main">
        <?php
        while ( have_posts() ) :
            the_post();
            the_content();
        endwhile;
        ?>
    </main>
</div>

<?php wp_footer(); ?>
</body>
</html>
