<?php
/**
 * The WooCommerce Template Wrapper for DailyGadget
 *
 * This template handles all WooCommerce pages (Shop, Single Product, Product Categories)
 * ensuring full visual consistency with the theme's layout.
 *
 * @package DailyGadget
 */

get_header();
?>

<main id="primary" class="site-main dg-woocommerce-main">
    <div class="dg-container">
        <?php woocommerce_content(); ?>
    </div>
</main>

<?php
get_footer();
