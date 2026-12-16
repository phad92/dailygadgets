<?php
/**
 * Theme Customizer Settings
 *
 * @package DailyGadget
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Helper to register a setting + control pair cleanly.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @param string               $id           Setting/control ID.
 * @param array                $args         Configuration args.
 */
function dailygadget_add_control( $wp_customize, $id, $args ) {
    $defaults = function_exists( 'dg_get_default_options' ) ? dg_get_default_options() : array();
    $default  = array_key_exists( 'default', $args )
        ? $args['default']
        : ( isset( $defaults[ $id ] ) ? $defaults[ $id ] : '' );

    $wp_customize->add_setting( $id, array(
        'default'           => $default,
        'sanitize_callback' => isset( $args['sanitize'] ) ? $args['sanitize'] : 'sanitize_text_field',
    ) );

    $control_args = array(
        'label'       => $args['label'],
        'description' => isset( $args['description'] ) ? $args['description'] : '',
        'section'     => $args['section'],
        'type'        => isset( $args['type'] ) ? $args['type'] : 'text',
    );

    if ( isset( $args['choices'] ) ) {
        $control_args['choices'] = $args['choices'];
    }
    if ( isset( $args['input_attrs'] ) ) {
        $control_args['input_attrs'] = $args['input_attrs'];
    }

    $wp_customize->add_control( $id, $control_args );
}

/**
 * Register all Customizer sections, settings, and controls.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function dailygadget_customize_register( $wp_customize ) {
    // -------------------------------------------------------------
    // 1. Brand, Contact & Footer Links
    // -------------------------------------------------------------
    $wp_customize->add_section( 'dailygadget_store_settings', array(
        'title'       => __( 'Brand, Contact & Footer', 'dailygadget' ),
        'priority'    => 25,
        'description' => __( 'Configure store identity, contact channels, topbar promo, footer bio, support links, and social profiles.', 'dailygadget' ),
    ) );

    $brand_fields = array(
        'dailygadget_store_name'           => array(
            'label'    => __( 'Store Name', 'dailygadget' ),
            'sanitize' => 'sanitize_text_field',
        ),
        'dailygadget_store_tagline'        => array(
            'label'    => __( 'Store Tagline', 'dailygadget' ),
            'sanitize' => 'sanitize_text_field',
        ),
        'dailygadget_announcement_text'    => array(
            'label'    => __( 'Topbar Promo / Announcement Text', 'dailygadget' ),
            'sanitize' => 'sanitize_text_field',
        ),
        'dailygadget_store_email'          => array(
            'label'    => __( 'Support Email', 'dailygadget' ),
            'type'     => 'email',
            'sanitize' => 'sanitize_email',
        ),
        'dailygadget_store_phone'          => array(
            'label'    => __( 'Support Phone', 'dailygadget' ),
            'sanitize' => 'sanitize_text_field',
        ),
        'dailygadget_whatsapp_number'      => array(
            'label'       => __( 'WhatsApp Number (with country code)', 'dailygadget' ),
            'description' => __( 'Digits or +countrycode format. Leave blank to hide WhatsApp order buttons.', 'dailygadget' ),
            'sanitize'    => 'sanitize_text_field',
        ),
        'dailygadget_showroom_address'     => array(
            'label'    => __( 'Showroom / Pickup Address', 'dailygadget' ),
            'sanitize' => 'sanitize_text_field',
        ),
        'dailygadget_business_hours'       => array(
            'label'    => __( 'Business Hours', 'dailygadget' ),
            'sanitize' => 'sanitize_text_field',
        ),
        'dailygadget_free_delivery_notice' => array(
            'label'    => __( 'Product Delivery Guarantee Notice', 'dailygadget' ),
            'sanitize' => 'sanitize_text_field',
        ),
        'dailygadget_footer_bio'           => array(
            'label'    => __( 'Footer Brand Bio', 'dailygadget' ),
            'type'     => 'textarea',
            'sanitize' => 'sanitize_textarea_field',
        ),
    );

    foreach ( $brand_fields as $id => $field ) {
        $field['section'] = 'dailygadget_store_settings';
        dailygadget_add_control( $wp_customize, $id, $field );
    }

    for ( $i = 1; $i <= 4; $i++ ) {
        dailygadget_add_control( $wp_customize, "dailygadget_footer_support_title_{$i}", array(
            'label'    => sprintf( __( 'Footer Support Link %d Label', 'dailygadget' ), $i ),
            'section'  => 'dailygadget_store_settings',
            'sanitize' => 'sanitize_text_field',
        ) );
        dailygadget_add_control( $wp_customize, "dailygadget_footer_support_url_{$i}", array(
            'label'    => sprintf( __( 'Footer Support Link %d URL', 'dailygadget' ), $i ),
            'section'  => 'dailygadget_store_settings',
            'type'     => 'url',
            'sanitize' => 'esc_url_raw',
        ) );
    }

    $social_networks = array(
        'instagram' => __( 'Instagram URL', 'dailygadget' ),
        'facebook'  => __( 'Facebook URL', 'dailygadget' ),
        'twitter'   => __( 'X / Twitter URL', 'dailygadget' ),
        'tiktok'    => __( 'TikTok URL', 'dailygadget' ),
        'youtube'   => __( 'YouTube URL', 'dailygadget' ),
    );

    foreach ( $social_networks as $slug => $label ) {
        dailygadget_add_control( $wp_customize, "dailygadget_social_{$slug}", array(
            'label'    => $label,
            'section'  => 'dailygadget_store_settings',
            'type'     => 'url',
            'sanitize' => 'esc_url_raw',
        ) );
    }

    // -------------------------------------------------------------
    // 2. Color Presets & Tokens (in built-in 'colors' section)
    // -------------------------------------------------------------
    dailygadget_add_control( $wp_customize, 'dailygadget_color_preset', array(
        'label'       => __( 'Theme Color Preset', 'dailygadget' ),
        'description' => __( 'Select a curated palette. Custom Primary/Accent pickers below override the preset when set.', 'dailygadget' ),
        'section'     => 'colors',
        'type'        => 'select',
        'sanitize'    => 'dailygadget_sanitize_select',
        'choices'     => array(
            'rnh_import'       => __( 'RNH Import Navy (Royal Navy + Crisp White)', 'dailygadget' ),
            'midnight_tech'    => __( 'Midnight Tech (Deep Slate + Electric Blue)', 'dailygadget' ),
            'editorial_luxury' => __( 'Editorial Luxury (Warm Charcoal + Amber)', 'dailygadget' ),
            'clean_minimal'    => __( 'Clean Minimal (Crisp White + Teal)', 'dailygadget' ),
        ),
    ) );

    $color_pickers = array(
        'dailygadget_primary_color'  => array(
            'label'       => __( 'Custom Primary Color (Optional Override)', 'dailygadget' ),
            'description' => __( 'Leave cleared to use the selected preset primary color.', 'dailygadget' ),
            'default'     => '',
        ),
        'dailygadget_accent_color'   => array(
            'label'       => __( 'Custom Accent Color (Optional Override)', 'dailygadget' ),
            'description' => __( 'Leave cleared to use the selected preset accent color.', 'dailygadget' ),
            'default'     => '',
        ),
        'dailygadget_whatsapp_color' => array(
            'label'   => __( 'WhatsApp Button Color', 'dailygadget' ),
            'default' => '#25d366',
        ),
    );

    foreach ( $color_pickers as $id => $picker ) {
        $wp_customize->add_setting( $id, array(
            'default'           => $picker['default'],
            'sanitize_callback' => 'sanitize_hex_color',
        ) );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, array(
            'label'       => $picker['label'],
            'description' => isset( $picker['description'] ) ? $picker['description'] : '',
            'section'     => 'colors',
        ) ) );
    }

    // -------------------------------------------------------------
    // 3. Hero & Trust Strip
    // -------------------------------------------------------------
    $wp_customize->add_section( 'dailygadget_hero_trust', array(
        'title'       => __( 'Hero & Trust Strip', 'dailygadget' ),
        'priority'    => 28,
        'description' => __( 'Customize the homepage hero banner, CTAs, status card, and 4-item trust strip.', 'dailygadget' ),
    ) );

    $wp_customize->add_setting( 'dailygadget_hero_bg_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'dailygadget_hero_bg_image', array(
        'label'       => __( 'Hero Background Image', 'dailygadget' ),
        'description' => __( 'Optional full-bleed background photo for the editorial hero. Falls back to a rich navy gradient.', 'dailygadget' ),
        'section'     => 'dailygadget_hero_trust',
    ) ) );

    $hero_fields = array(
        'dailygadget_brand_marquee'           => array(
            'label'       => __( 'Brand Marquee List (comma-separated)', 'dailygadget' ),
            'description' => __( 'Brands scrolled across the midnight navy marquee bar.', 'dailygadget' ),
        ),
        'dailygadget_hero_badge'              => array( 'label' => __( 'Hero Badge Text', 'dailygadget' ) ),
        'dailygadget_hero_heading'            => array( 'label' => __( 'Hero Heading', 'dailygadget' ) ),
        'dailygadget_hero_subtitle'           => array( 'label' => __( 'Hero Subtitle', 'dailygadget' ), 'type' => 'textarea', 'sanitize' => 'sanitize_textarea_field' ),
        'dailygadget_hero_primary_cta_text'   => array( 'label' => __( 'Primary CTA Label', 'dailygadget' ) ),
        'dailygadget_hero_primary_cta_url'    => array( 'label' => __( 'Primary CTA URL', 'dailygadget' ), 'type' => 'url', 'sanitize' => 'esc_url_raw' ),
        'dailygadget_hero_secondary_cta_text' => array( 'label' => __( 'Secondary CTA Label', 'dailygadget' ) ),
        'dailygadget_hero_secondary_cta_url'  => array( 'label' => __( 'Secondary CTA URL (leave blank for WhatsApp)', 'dailygadget' ), 'type' => 'url', 'sanitize' => 'esc_url_raw' ),
        'dailygadget_hero_status_title'       => array( 'label' => __( 'Hero Status Card Title', 'dailygadget' ) ),
        'dailygadget_hero_status_text'        => array( 'label' => __( 'Hero Status Card Text', 'dailygadget' ) ),
    );

    foreach ( $hero_fields as $id => $field ) {
        $field['section'] = 'dailygadget_hero_trust';
        dailygadget_add_control( $wp_customize, $id, $field );
    }

    for ( $i = 1; $i <= 4; $i++ ) {
        dailygadget_add_control( $wp_customize, "dailygadget_trust_title_{$i}", array(
            'label'   => sprintf( __( 'Trust Item %d Title', 'dailygadget' ), $i ),
            'section' => 'dailygadget_hero_trust',
        ) );
        dailygadget_add_control( $wp_customize, "dailygadget_trust_text_{$i}", array(
            'label'   => sprintf( __( 'Trust Item %d Subtitle', 'dailygadget' ), $i ),
            'section' => 'dailygadget_hero_trust',
        ) );
    }

    // -------------------------------------------------------------
    // 4. Merchandising, Banners, Testimonials & Newsletter
    // -------------------------------------------------------------
    $wp_customize->add_section( 'dailygadget_merchandising', array(
        'title'       => __( 'Merchandising & Social Proof', 'dailygadget' ),
        'priority'    => 29,
        'description' => __( 'Configure free-shipping threshold, split promo banners, customer testimonials, and newsletter copy.', 'dailygadget' ),
    ) );

    dailygadget_add_control( $wp_customize, 'dailygadget_free_shipping_threshold', array(
        'label'       => __( 'Free Shipping Threshold Amount', 'dailygadget' ),
        'description' => __( 'Numeric threshold for the mini-cart free shipping progress bar (0 to disable).', 'dailygadget' ),
        'section'     => 'dailygadget_merchandising',
        'type'        => 'number',
        'sanitize'    => 'dailygadget_sanitize_non_negative_float',
        'input_attrs' => array( 'min' => 0, 'step' => '1' ),
    ) );

    for ( $i = 1; $i <= 2; $i++ ) {
        dailygadget_add_control( $wp_customize, "dailygadget_promo_banner_{$i}_badge", array(
            'label'   => sprintf( __( 'Promo Banner %d Badge', 'dailygadget' ), $i ),
            'section' => 'dailygadget_merchandising',
        ) );
        dailygadget_add_control( $wp_customize, "dailygadget_promo_banner_{$i}_title", array(
            'label'   => sprintf( __( 'Promo Banner %d Title', 'dailygadget' ), $i ),
            'section' => 'dailygadget_merchandising',
        ) );
        dailygadget_add_control( $wp_customize, "dailygadget_promo_banner_{$i}_text", array(
            'label'    => sprintf( __( 'Promo Banner %d Description', 'dailygadget' ), $i ),
            'section'  => 'dailygadget_merchandising',
            'type'     => 'textarea',
            'sanitize' => 'sanitize_textarea_field',
        ) );
        dailygadget_add_control( $wp_customize, "dailygadget_promo_banner_{$i}_cta_text", array(
            'label'   => sprintf( __( 'Promo Banner %d CTA Label', 'dailygadget' ), $i ),
            'section' => 'dailygadget_merchandising',
        ) );
        dailygadget_add_control( $wp_customize, "dailygadget_promo_banner_{$i}_cta_url", array(
            'label'    => sprintf( __( 'Promo Banner %d CTA URL', 'dailygadget' ), $i ),
            'section'  => 'dailygadget_merchandising',
            'type'     => 'url',
            'sanitize' => 'esc_url_raw',
        ) );
    }

    for ( $i = 1; $i <= 3; $i++ ) {
        dailygadget_add_control( $wp_customize, "dailygadget_testimonial_{$i}_quote", array(
            'label'    => sprintf( __( 'Testimonial %d Quote', 'dailygadget' ), $i ),
            'section'  => 'dailygadget_merchandising',
            'type'     => 'textarea',
            'sanitize' => 'sanitize_textarea_field',
        ) );
        dailygadget_add_control( $wp_customize, "dailygadget_testimonial_{$i}_author", array(
            'label'   => sprintf( __( 'Testimonial %d Author', 'dailygadget' ), $i ),
            'section' => 'dailygadget_merchandising',
        ) );
        dailygadget_add_control( $wp_customize, "dailygadget_testimonial_{$i}_role", array(
            'label'   => sprintf( __( 'Testimonial %d Role / Badge', 'dailygadget' ), $i ),
            'section' => 'dailygadget_merchandising',
        ) );
    }

    dailygadget_add_control( $wp_customize, 'dailygadget_social_proof_eyebrow', array(
        'label'   => __( 'Social Proof Eyebrow', 'dailygadget' ),
        'section' => 'dailygadget_merchandising',
    ) );
    dailygadget_add_control( $wp_customize, 'dailygadget_social_proof_heading', array(
        'label'   => __( 'Social Proof Heading', 'dailygadget' ),
        'section' => 'dailygadget_merchandising',
    ) );
    dailygadget_add_control( $wp_customize, 'dailygadget_social_proof_rating', array(
        'label'   => __( 'Social Proof Average Rating', 'dailygadget' ),
        'section' => 'dailygadget_merchandising',
    ) );
    dailygadget_add_control( $wp_customize, 'dailygadget_social_proof_stat', array(
        'label'   => __( 'Social Proof Stat Label', 'dailygadget' ),
        'section' => 'dailygadget_merchandising',
    ) );

    dailygadget_add_control( $wp_customize, 'dailygadget_newsletter_heading', array(
        'label'   => __( 'Newsletter Heading', 'dailygadget' ),
        'section' => 'dailygadget_merchandising',
    ) );
    dailygadget_add_control( $wp_customize, 'dailygadget_newsletter_subtitle', array(
        'label'    => __( 'Newsletter Subtitle', 'dailygadget' ),
        'section'  => 'dailygadget_merchandising',
        'type'     => 'textarea',
        'sanitize' => 'sanitize_textarea_field',
    ) );

    // -------------------------------------------------------------
    // 5. Header & Navigation Layout
    // -------------------------------------------------------------
    $wp_customize->add_section( 'dailygadget_header_settings', array(
        'title'       => __( 'Header & Navigation Layout', 'dailygadget' ),
        'priority'    => 31,
        'description' => __( 'Configure header icons, account presentation, favourites, and navigation elements.', 'dailygadget' ),
    ) );

    dailygadget_add_control( $wp_customize, 'dailygadget_account_display', array(
        'label'       => __( 'User Account Display Style', 'dailygadget' ),
        'description' => __( 'Choose whether to display the user account as an icon only or with a text label.', 'dailygadget' ),
        'section'     => 'dailygadget_header_settings',
        'type'        => 'select',
        'sanitize'    => 'dailygadget_sanitize_select',
        'choices'     => array(
            'icon_only' => __( 'Icon Only (Minimal & Modern)', 'dailygadget' ),
            'icon_text' => __( 'Icon + "Account" Text', 'dailygadget' ),
        ),
    ) );

    dailygadget_add_control( $wp_customize, 'dailygadget_enable_wishlist', array(
        'label'       => __( 'Show Favourites / Wishlist Icon in Header', 'dailygadget' ),
        'description' => __( 'Displays a heart icon button with real-time counter badge.', 'dailygadget' ),
        'section'     => 'dailygadget_header_settings',
        'type'        => 'checkbox',
        'sanitize'    => 'dailygadget_sanitize_checkbox',
    ) );

    dailygadget_add_control( $wp_customize, 'dailygadget_wishlist_url', array(
        'label'       => __( 'Favourites / Wishlist URL', 'dailygadget' ),
        'description' => __( 'Fallback URL for wishlist links.', 'dailygadget' ),
        'section'     => 'dailygadget_header_settings',
        'type'        => 'url',
        'sanitize'    => 'esc_url_raw',
    ) );

    dailygadget_add_control( $wp_customize, 'dailygadget_enable_whatsapp_header', array(
        'label'    => __( 'Show Quick WhatsApp Button in Header', 'dailygadget' ),
        'section'  => 'dailygadget_header_settings',
        'type'     => 'checkbox',
        'sanitize' => 'dailygadget_sanitize_checkbox',
    ) );

    // -------------------------------------------------------------
    // 6. Single Product Page Options
    // -------------------------------------------------------------
    $wp_customize->add_section( 'dailygadget_product_settings', array(
        'title'       => __( 'Single Product Page Options', 'dailygadget' ),
        'priority'    => 32,
        'description' => __( 'Fine-tune product hero display, delivery trust box, and quick checkout buttons.', 'dailygadget' ),
    ) );

    dailygadget_add_control( $wp_customize, 'dailygadget_show_stock_badge', array(
        'label'    => __( 'Show "In Stock" Delivery Pill Badge', 'dailygadget' ),
        'section'  => 'dailygadget_product_settings',
        'type'     => 'checkbox',
        'sanitize' => 'dailygadget_sanitize_checkbox',
    ) );

    dailygadget_add_control( $wp_customize, 'dailygadget_show_wa_product_btn', array(
        'label'    => __( 'Show Direct "Order via WhatsApp" Button', 'dailygadget' ),
        'section'  => 'dailygadget_product_settings',
        'type'     => 'checkbox',
        'sanitize' => 'dailygadget_sanitize_checkbox',
    ) );

    dailygadget_add_control( $wp_customize, 'dailygadget_show_delivery_box', array(
        'label'    => __( 'Show 3-Point Delivery & Guarantee Card', 'dailygadget' ),
        'section'  => 'dailygadget_product_settings',
        'type'     => 'checkbox',
        'sanitize' => 'dailygadget_sanitize_checkbox',
    ) );
}
add_action( 'customize_register', 'dailygadget_customize_register' );

/**
 * Sanitize checkbox value.
 *
 * @param mixed $checked Input value.
 * @return bool
 */
function dailygadget_sanitize_checkbox( $checked ) {
    return ( isset( $checked ) && true == $checked );
}

/**
 * Sanitize select option against registered choices.
 *
 * @param string               $input   Selected key.
 * @param WP_Customize_Setting $setting Setting instance.
 * @return string
 */
function dailygadget_sanitize_select( $input, $setting ) {
    $input   = sanitize_key( $input );
    $control = $setting->manager->get_control( $setting->id );
    $choices = $control ? $control->choices : array();
    return array_key_exists( $input, $choices ) ? $input : $setting->default;
}

/**
 * Sanitize non-negative numeric values (e.g. free shipping threshold).
 *
 * @param mixed $value Input value.
 * @return float
 */
function dailygadget_sanitize_non_negative_float( $value ) {
    return max( 0, (float) $value );
}
