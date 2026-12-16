<?php
/**
 * DailyGadget functions and definitions
 *
 * @package DailyGadget
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'DAILYGADGET_VERSION', '2.1.0' );

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function dailygadget_setup() {
    // Make theme available for translation.
    load_theme_textdomain( 'dailygadget', get_template_directory() . '/languages' );

    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );

    // Custom Logo support
    add_theme_support( 'custom-logo', array(
        'height'      => 90,
        'width'       => 280,
        'flex-width'  => true,
        'flex-height' => true,
    ) );

    // Switch default core markup for search form, comment form, and comments to HTML5.
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Gutenberg wide images & alignments
    add_theme_support( 'align-wide' );
    add_theme_support( 'responsive-embeds' );

    // WooCommerce Support
    add_theme_support( 'woocommerce', array(
        'thumbnail_image_width' => 400,
        'single_image_width'    => 800,
        'product_grid'          => array(
            'default_rows'    => 4,
            'min_rows'        => 2,
            'max_rows'        => 8,
            'default_columns' => 4,
            'min_columns'     => 1,
            'max_columns'     => 6,
        ),
    ) );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    // Register Navigation Menus
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Header Menu', 'dailygadget' ),
        'footer'  => esc_html__( 'Footer Navigation Menu', 'dailygadget' ),
    ) );

    // Page Builders: Elementor & Elementor Pro Compatibility
    add_theme_support( 'elementor' );
    add_theme_support( 'elementor-header-footer' );

    // Page Builders: WPBakery Page Builder (Visual Composer) Compatibility
    if ( function_exists( 'vc_set_as_theme' ) ) {
        vc_set_as_theme();
    }
}
add_action( 'after_setup_theme', 'dailygadget_setup' );

/**
 * Set content width
 */
function dailygadget_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'dailygadget_content_width', 1240 );
}
add_action( 'after_setup_theme', 'dailygadget_content_width', 0 );

/**
 * Register widget area.
 */
function dailygadget_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Shop Sidebar', 'dailygadget' ),
        'id'            => 'sidebar-shop',
        'description'   => esc_html__( 'Add widgets here to appear in your shop page sidebar.', 'dailygadget' ),
        'before_widget' => '<section id="%1$s" class="widget dg-widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title dg-widget-title">',
        'after_title'   => '</h3>',
    ) );

    for ( $i = 1; $i <= 4; $i++ ) {
        register_sidebar( array(
            'name'          => sprintf( esc_html__( 'Footer Column %d', 'dailygadget' ), $i ),
            'id'            => 'footer-' . $i,
            'description'   => sprintf( esc_html__( 'Add widgets here to appear in footer column %d.', 'dailygadget' ), $i ),
            'before_widget' => '<div id="%1$s" class="widget dg-footer-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="dg-footer-widget-title">',
            'after_title'   => '</h4>',
        ) );
    }
}
add_action( 'widgets_init', 'dailygadget_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function dailygadget_scripts() {
    // Google Fonts: Playfair Display & Outfit
    wp_enqueue_style( 'dailygadget-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Outfit:wght@300;400;500;600;700&display=swap', array(), null );

    // Main Theme Stylesheet
    wp_enqueue_style( 'dailygadget-style', get_stylesheet_uri(), array( 'dailygadget-fonts' ), DAILYGADGET_VERSION );

    // Compiled Tailwind CSS
    wp_enqueue_style( 'dailygadget-tailwind', get_template_directory_uri() . '/assets/css/tailwind.css', array( 'dailygadget-style' ), DAILYGADGET_VERSION );

    // Customizer Color Preset & Token CSS Variables
    $preset_vars = dg_get_color_preset_vars();
    $css_lines   = array();
    foreach ( $preset_vars as $var_name => $var_value ) {
        $css_lines[] = $var_name . ':' . $var_value . ';';
    }
    wp_add_inline_style( 'dailygadget-style', ':root{' . implode( '', $css_lines ) . '}' );

    // WooCommerce Dedicated Styles
    if ( class_exists( 'WooCommerce' ) ) {
        wp_enqueue_style( 'dailygadget-woocommerce', get_template_directory_uri() . '/assets/css/woocommerce.css', array( 'dailygadget-style' ), DAILYGADGET_VERSION );
    }

    // Theme JS
    $script_deps = class_exists( 'WooCommerce' ) ? array( 'jquery' ) : array();
    wp_enqueue_script( 'dailygadget-script', get_template_directory_uri() . '/assets/js/theme.js', $script_deps, DAILYGADGET_VERSION, true );

    wp_localize_script( 'dailygadget-script', 'dgThemeData', array(
        'ajaxUrl'               => admin_url( 'admin-ajax.php' ),
        'nonce'                 => wp_create_nonce( 'dg_theme_nonce' ),
        'currencySymbol'        => function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '₵',
        'freeShippingThreshold' => (float) dg_get_option( 'dailygadget_free_shipping_threshold', 0 ),
        'whatsappUrl'           => dg_get_whatsapp_url(),
    ) );
}
add_action( 'wp_enqueue_scripts', 'dailygadget_scripts' );

/**
 * Include helper modules
 */
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/customizer.php';

$dg_ajax_handlers = get_template_directory() . '/inc/ajax-handlers.php';
if ( file_exists( $dg_ajax_handlers ) ) {
    require_once $dg_ajax_handlers;
}

if ( class_exists( 'WooCommerce' ) ) {
    require_once get_template_directory() . '/inc/woocommerce-hooks.php';
}

// Disable WooCommerce Coming Soon mode in development/preview
add_filter( 'woocommerce_is_store_coming_soon', '__return_false' );
