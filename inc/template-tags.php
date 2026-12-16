<?php
/**
 * DailyGadget Template Tags & Helpers
 *
 * @package DailyGadget
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Return default values for all theme Customizer options.
 *
 * @return array
 */
function dg_get_default_options() {
    $site_name = get_bloginfo( 'name' );
    $site_desc = get_bloginfo( 'description' );
    $shop_url  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );

    return array(
        // Brand & Contact
        'dailygadget_store_name'              => $site_name ? $site_name : __( 'Store', 'dailygadget' ),
        'dailygadget_store_tagline'           => $site_desc,
        'dailygadget_store_email'             => get_option( 'admin_email', '' ),
        'dailygadget_store_phone'             => '',
        'dailygadget_whatsapp_number'         => '',
        'dailygadget_showroom_address'        => '',
        'dailygadget_business_hours'          => '',
        'dailygadget_announcement_text'       => __( 'Fast delivery available on qualifying orders.', 'dailygadget' ),
        'dailygadget_free_delivery_notice'    => __( 'Fast, tracked delivery with warranty support on every order.', 'dailygadget' ),
        'dailygadget_footer_bio'              => $site_desc,
        'dailygadget_footer_support_title_1'  => __( 'Shipping & Delivery', 'dailygadget' ),
        'dailygadget_footer_support_url_1'    => '',
        'dailygadget_footer_support_title_2'  => __( 'Returns & Exchanges', 'dailygadget' ),
        'dailygadget_footer_support_url_2'    => '',
        'dailygadget_footer_support_title_3'  => __( 'Warranty & Repairs', 'dailygadget' ),
        'dailygadget_footer_support_url_3'    => '',
        'dailygadget_footer_support_title_4'  => __( 'Contact Support', 'dailygadget' ),
        'dailygadget_footer_support_url_4'    => '',
        'dailygadget_social_instagram'        => '',
        'dailygadget_social_facebook'         => '',
        'dailygadget_social_twitter'          => '',
        'dailygadget_social_tiktok'           => '',
        'dailygadget_social_youtube'          => '',

        // Header & Product
        'dailygadget_account_display'         => 'icon_only',
        'dailygadget_enable_wishlist'         => true,
        'dailygadget_wishlist_url'            => home_url( '/#wishlist' ),
        'dailygadget_enable_whatsapp_header'  => true,
        'dailygadget_show_stock_badge'        => true,
        'dailygadget_show_wa_product_btn'     => true,
        'dailygadget_show_delivery_box'       => true,

        // Color Presets & Tokens
        'dailygadget_color_preset'            => 'rnh_import',
        'dailygadget_primary_color'           => '',
        'dailygadget_accent_color'            => '',
        'dailygadget_whatsapp_color'          => '#25D366',

        // Hero & Trust Strip
        'dailygadget_hero_bg_image'           => '',
        'dailygadget_brand_marquee'           => 'Apple, Sony, Samsung, Beats, Bose, DJI, Canon, Dell, HP, JBL',
        'dailygadget_hero_badge'              => __( 'New Season Collection', 'dailygadget' ),
        'dailygadget_hero_heading'            => __( 'Upgrade Your Everyday Tech & Essentials', 'dailygadget' ),
        'dailygadget_hero_subtitle'           => __( 'Curated gadgets, reliable accessories, and fast local delivery backed by responsive support.', 'dailygadget' ),
        'dailygadget_hero_primary_cta_text'   => __( 'Shop Collection', 'dailygadget' ),
        'dailygadget_hero_primary_cta_url'    => $shop_url,
        'dailygadget_hero_secondary_cta_text' => __( 'Order on WhatsApp', 'dailygadget' ),
        'dailygadget_hero_secondary_cta_url'  => '',
        'dailygadget_hero_status_title'       => __( 'Same-Day Dispatch', 'dailygadget' ),
        'dailygadget_hero_status_text'        => __( 'In-stock orders ship within 24 hours.', 'dailygadget' ),
        'dailygadget_trust_title_1'           => __( 'Fast Delivery', 'dailygadget' ),
        'dailygadget_trust_text_1'            => __( 'Tracked nationwide shipping', 'dailygadget' ),
        'dailygadget_trust_title_2'           => __( 'Quality Warranty', 'dailygadget' ),
        'dailygadget_trust_text_2'            => __( 'Tested & verified products', 'dailygadget' ),
        'dailygadget_trust_title_3'           => __( 'Easy Returns', 'dailygadget' ),
        'dailygadget_trust_text_3'            => __( 'Hassle-free 7-day exchanges', 'dailygadget' ),
        'dailygadget_trust_title_4'           => __( 'Direct Support', 'dailygadget' ),
        'dailygadget_trust_text_4'            => __( 'Real help via phone & WhatsApp', 'dailygadget' ),

        // Merchandising
        'dailygadget_free_shipping_threshold' => 500,
        'dailygadget_promo_banner_1_badge'    => __( 'Featured Deal', 'dailygadget' ),
        'dailygadget_promo_banner_1_title'    => __( 'Audio & Smart Accessories', 'dailygadget' ),
        'dailygadget_promo_banner_1_text'     => __( 'Crisp sound and all-day battery life built for work and travel.', 'dailygadget' ),
        'dailygadget_promo_banner_1_cta_text' => __( 'Explore Audio', 'dailygadget' ),
        'dailygadget_promo_banner_1_cta_url'  => $shop_url,
        'dailygadget_promo_banner_2_badge'    => __( 'Best Value', 'dailygadget' ),
        'dailygadget_promo_banner_2_title'    => __( 'Power & Charging Gear', 'dailygadget' ),
        'dailygadget_promo_banner_2_text'     => __( 'Fast chargers, MagSafe mounts, and high-capacity power banks.', 'dailygadget' ),
        'dailygadget_promo_banner_2_cta_text' => __( 'Shop Power', 'dailygadget' ),
        'dailygadget_promo_banner_2_cta_url'  => $shop_url,
        'dailygadget_testimonial_1_quote'     => __( 'Super fast delivery and the product quality exceeded expectations. Ordering took less than two minutes.', 'dailygadget' ),
        'dailygadget_testimonial_1_author'    => __( 'Kwame A.', 'dailygadget' ),
        'dailygadget_testimonial_1_role'      => __( 'Verified Buyer', 'dailygadget' ),
        'dailygadget_testimonial_2_quote'     => __( 'Responsive customer care on WhatsApp helped me pick the right charger before checkout.', 'dailygadget' ),
        'dailygadget_testimonial_2_author'    => __( 'Abena M.', 'dailygadget' ),
        'dailygadget_testimonial_2_role'      => __( 'Verified Buyer', 'dailygadget' ),
        'dailygadget_testimonial_3_quote'     => __( 'Clean packaging, genuine accessories, and reliable warranty support. Will definitely order again.', 'dailygadget' ),
        'dailygadget_testimonial_3_author'    => __( 'Daniel K.', 'dailygadget' ),
        'dailygadget_testimonial_3_role'      => __( 'Verified Buyer', 'dailygadget' ),
        'dailygadget_social_proof_eyebrow'    => __( 'TOP RATED', 'dailygadget' ),
        'dailygadget_social_proof_heading'    => __( 'Loved by buyers across Ghana.', 'dailygadget' ),
        'dailygadget_social_proof_rating'     => '5.0',
        'dailygadget_social_proof_stat'       => __( '100% Verified buyers', 'dailygadget' ),
        'dailygadget_newsletter_heading'      => __( 'Get New Drops & Exclusive Offers', 'dailygadget' ),
        'dailygadget_newsletter_subtitle'     => __( 'Join our list for restock alerts, bundle deals, and new arrivals.', 'dailygadget' ),
    );
}

/**
 * Retrieve a Customizer theme mod with fallback to theme defaults or caller default.
 *
 * Accepts keys with or without the 'dailygadget_' prefix.
 *
 * @param string $key     Theme mod key.
 * @param mixed  $default Optional fallback value if mod is unset.
 * @return mixed
 */
function dg_get_option( $key, $default = '' ) {
    $mod_key = ( 0 === strpos( $key, 'dailygadget_' ) ) ? $key : 'dailygadget_' . $key;
    $value   = get_theme_mod( $mod_key, null );

    if ( null !== $value ) {
        return $value;
    }

    if ( '' !== $default ) {
        return $default;
    }

    $defaults = dg_get_default_options();
    return isset( $defaults[ $mod_key ] ) ? $defaults[ $mod_key ] : '';
}

/**
 * Build a WhatsApp click-to-chat URL from the configured store WhatsApp number.
 *
 * @param string $message Optional pre-filled message text.
 * @return string Empty string when no WhatsApp number is configured.
 */
function dg_get_whatsapp_url( $message = '' ) {
    $raw_number = dg_get_option( 'dailygadget_whatsapp_number', '' );
    $digits     = preg_replace( '/\D+/', '', (string) $raw_number );

    if ( '' === $digits ) {
        return '';
    }

    $url = 'https://wa.me/' . $digits;
    if ( '' !== $message ) {
        $url .= '?text=' . rawurlencode( $message );
    }

    return esc_url_raw( $url );
}

/**
 * Return CSS custom properties for the active color preset and Customizer overrides.
 *
 * @return array<string, string>
 */
function dg_get_color_preset_vars() {
    $presets = array(
        'rnh_import'       => array(
            '--dg-primary'      => '#1B2A6B',
            '--dg-navy'         => '#0F1A47',
            '--dg-accent'       => '#1B2A6B',
            '--dg-accent-hover' => '#0F1A47',
            '--dg-bg'           => '#FFFFFF',
            '--dg-surface'      => '#FAFAF9',
            '--dg-surface-alt'  => '#F3F4F6',
            '--dg-text'         => '#111827',
            '--dg-muted'        => '#6B7280',
            '--dg-text-muted'   => '#6B7280',
            '--dg-border'       => '#E5E7EB',
            '--dg-header-bg'    => '#FFFFFF',
            '--dg-header-text'  => '#111827',
            '--dg-footer-bg'    => '#0F1A47',
            '--dg-footer-text'  => '#E5E7EB',
        ),
        'midnight_tech'    => array(
            '--dg-primary'      => '#0f172a',
            '--dg-navy'         => '#020617',
            '--dg-accent'       => '#2563eb',
            '--dg-accent-hover' => '#1d4ed8',
            '--dg-bg'           => '#ffffff',
            '--dg-surface'      => '#f8fafc',
            '--dg-surface-alt'  => '#f1f5f9',
            '--dg-text'         => '#0f172a',
            '--dg-muted'        => '#64748b',
            '--dg-text-muted'   => '#64748b',
            '--dg-border'       => '#e2e8f0',
            '--dg-header-bg'    => '#0f172a',
            '--dg-header-text'  => '#f8fafc',
            '--dg-footer-bg'    => '#0f172a',
            '--dg-footer-text'  => '#cbd5e1',
        ),
        'editorial_luxury' => array(
            '--dg-primary'      => '#1c1917',
            '--dg-navy'         => '#0c0a09',
            '--dg-accent'       => '#b45309',
            '--dg-accent-hover' => '#92400e',
            '--dg-bg'           => '#fafaf9',
            '--dg-surface'      => '#f5f5f4',
            '--dg-surface-alt'  => '#e7e5e4',
            '--dg-text'         => '#1c1917',
            '--dg-muted'        => '#57534e',
            '--dg-text-muted'   => '#57534e',
            '--dg-border'       => '#d6d3d1',
            '--dg-header-bg'    => '#1c1917',
            '--dg-header-text'  => '#fafaf9',
            '--dg-footer-bg'    => '#1c1917',
            '--dg-footer-text'  => '#d6d3d1',
        ),
        'clean_minimal'    => array(
            '--dg-primary'      => '#111827',
            '--dg-navy'         => '#030712',
            '--dg-accent'       => '#0d9488',
            '--dg-accent-hover' => '#0f766e',
            '--dg-bg'           => '#ffffff',
            '--dg-surface'      => '#f9fafb',
            '--dg-surface-alt'  => '#f3f4f6',
            '--dg-text'         => '#111827',
            '--dg-muted'        => '#6b7280',
            '--dg-text-muted'   => '#6b7280',
            '--dg-border'       => '#e5e7eb',
            '--dg-header-bg'    => '#ffffff',
            '--dg-header-text'  => '#111827',
            '--dg-footer-bg'    => '#111827',
            '--dg-footer-text'  => '#d1d5db',
        ),
    );

    $preset_key = dg_get_option( 'dailygadget_color_preset', 'rnh_import' );
    $vars       = isset( $presets[ $preset_key ] ) ? $presets[ $preset_key ] : $presets['rnh_import'];

    $custom_primary  = sanitize_hex_color( (string) get_theme_mod( 'dailygadget_primary_color', '' ) );
    $custom_accent   = sanitize_hex_color( (string) get_theme_mod( 'dailygadget_accent_color', '' ) );
    $custom_whatsapp = sanitize_hex_color( (string) dg_get_option( 'dailygadget_whatsapp_color', '#25d366' ) );

    if ( $custom_primary ) {
        $vars['--dg-primary'] = $custom_primary;
    }

    if ( $custom_accent ) {
        $vars['--dg-accent']       = $custom_accent;
        $vars['--dg-accent-hover'] = $custom_accent;
    }

    $vars['--dg-whatsapp'] = $custom_whatsapp ? $custom_whatsapp : '#25d366';

    return $vars;
}

/**
 * Return inline SVG icons for fast rendering and zero font icon bloat.
 *
 * @param string $name Icon identifier.
 * @return string
 */
function dailygadget_get_icon( $name ) {
    $icons = array(
        'cart'         => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>',
        'search'       => '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>',
        'user'         => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
        'whatsapp'     => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>',
        'truck'        => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-5l-4-4h-3v10"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/></svg>',
        'shield'       => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        'refresh'      => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"/></svg>',
        'headphones'   => '<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>',
        'menu'         => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>',
        'close'        => '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>',
        'home'         => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
        'grid'         => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>',
        'heart'        => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>',
        'heart-filled' => '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="#ef4444" stroke="#ef4444" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>',
        'list'         => '<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>',
        'chevron-down' => '<svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>',
    );

    return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Breadcrumb Navigation
 */
function dailygadget_breadcrumbs() {
    if ( is_front_page() ) {
        return;
    }

    echo '<nav class="dg-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumbs', 'dailygadget' ) . '">';
    echo '<div class="dg-container">';
    echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'dailygadget' ) . '</a>';
    echo '<span class="dg-breadcrumb-sep">/</span>';

    if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
        if ( is_shop() ) {
            echo '<span class="dg-breadcrumb-current">' . esc_html__( 'Shop', 'dailygadget' ) . '</span>';
        } elseif ( is_product_category() || is_product_tag() ) {
            $current_term = get_queried_object();
            echo '<a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'Shop', 'dailygadget' ) . '</a>';
            echo '<span class="dg-breadcrumb-sep">/</span>';
            echo '<span class="dg-breadcrumb-current">' . esc_html( $current_term->name ) . '</span>';
        } elseif ( is_product() ) {
            global $post;
            $terms = wc_get_product_terms( $post->ID, 'product_cat', array( 'orderby' => 'parent', 'order' => 'DESC' ) );
            if ( $terms ) {
                $main_term = $terms[0];
                echo '<a href="' . esc_url( get_term_link( $main_term ) ) . '">' . esc_html( $main_term->name ) . '</a>';
                echo '<span class="dg-breadcrumb-sep">/</span>';
            }
            echo '<span class="dg-breadcrumb-current">' . esc_html( get_the_title() ) . '</span>';
        }
    } elseif ( is_page() ) {
        echo '<span class="dg-breadcrumb-current">' . esc_html( get_the_title() ) . '</span>';
    } elseif ( is_single() ) {
        $category = get_the_category();
        if ( $category ) {
            echo '<a href="' . esc_url( get_category_link( $category[0]->term_id ) ) . '">' . esc_html( $category[0]->name ) . '</a>';
            echo '<span class="dg-breadcrumb-sep">/</span>';
        }
        echo '<span class="dg-breadcrumb-current">' . esc_html( get_the_title() ) . '</span>';
    } elseif ( is_archive() ) {
        echo '<span class="dg-breadcrumb-current">' . esc_html( get_the_archive_title() ) . '</span>';
    } elseif ( is_search() ) {
        echo '<span class="dg-breadcrumb-current">' . sprintf( esc_html__( 'Search: "%s"', 'dailygadget' ), get_search_query() ) . '</span>';
    }

    echo '</div>';
    echo '</nav>';
}
