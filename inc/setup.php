<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo', array( 'height' => 100, 'width' => 140, 'flex-height' => true, 'flex-width' => true ) );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
    add_theme_support( 'woocommerce' );
    add_theme_support( 'responsive-embeds' );

    add_image_size( 'jsd-card', 720, 580, true );
    add_image_size( 'jsd-wide', 1280, 760, true );

    register_nav_menus( array(
        'primary'     => 'Primary menu',
        'footer_shop' => 'Footer: Shop',
        'footer_help' => 'Footer: Help',
    ) );
} );

add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'jsd-fonts',
        'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Sora:wght@500;600;700&display=swap',
        array(),
        null
    );
    wp_enqueue_style( 'jsd-main', JSD_THEME_URI . '/assets/css/main.css', array(), filemtime( JSD_THEME_DIR . '/assets/css/main.css' ) );
    wp_enqueue_script( 'jsd-main', JSD_THEME_URI . '/assets/js/main.js', array(), filemtime( JSD_THEME_DIR . '/assets/js/main.js' ), true );

    $product_data = null;
    if ( function_exists( 'is_product' ) && is_product() ) {
        $current_product = wc_get_product( get_queried_object_id() );
        if ( $current_product ) {
            $product_data = array(
                'id'       => $current_product->get_id(),
                'name'     => $current_product->get_name(),
                'price'    => (float) wc_get_price_to_display( $current_product ),
                'currency' => get_woocommerce_currency(),
                'url'      => get_permalink( $current_product->get_id() ),
            );
        }
    }

    wp_localize_script( 'jsd-main', 'jsdFront', array(
        'homeUrl'     => home_url( '/' ),
        'shopUrl'     => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ),
        'cartUrl'     => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ),
        'checkoutUrl' => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' ),
        'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
        'wcAjaxUrl'   => home_url( '/?wc-ajax=add_to_cart' ),
        'nonce'       => wp_create_nonce( 'jsd_shop' ),
        'isProduct'   => function_exists( 'is_product' ) && is_product(),
        'product'     => $product_data,
        'currency'    => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'INR',
        'statesCount' => 36,
    ) );
}, 20 );

add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );
add_action( 'wp_enqueue_scripts', function () {
    foreach ( array( 'wc-blocks-style', 'wc-blocks-vendors-style', 'woocommerce-inline', 'classic-theme-styles' ) as $style ) {
        wp_dequeue_style( $style );
    }
    wp_dequeue_script( 'wc-address-i18n' );
}, 99 );

add_action( 'wp_enqueue_scripts', function () {
    $scripts = wp_scripts();
    if ( $scripts && ! empty( $scripts->registered ) ) {
        foreach ( $scripts->registered as $registered ) {
            if ( ! empty( $registered->deps ) ) {
                $registered->deps = array_values( array_diff( $registered->deps, array( 'wc-address-i18n' ) ) );
            }
        }
    }
    wp_dequeue_script( 'wc-address-i18n' );
    wp_deregister_script( 'wc-address-i18n' );
}, 999 );

add_filter( 'woocommerce_get_script_data', function ( $params ) {
    if ( isset( $params['i18n_required_rating_text'] ) ) {
        $params['i18n_required_rating_text'] = 'Please select a rating';
    }
    return $params;
} );

add_filter( 'wp_resource_hints', function ( $urls, $relation_type ) {
    if ( 'preconnect' === $relation_type ) {
        $urls[] = 'https://fonts.googleapis.com';
        $urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
    }
    return $urls;
}, 10, 2 );

add_action( 'init', function () {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
    remove_action( 'wp_head', 'wp_generator' );
    remove_action( 'wp_head', 'wlwmanifest_link' );
    remove_action( 'wp_head', 'rsd_link' );
    remove_action( 'wp_head', 'wp_shortlink_wp_head' );
    remove_action( 'wp_head', 'rest_output_link_wp_head' );
    remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
    add_filter( 'emoji_svg_url', '__return_false' );
    add_filter( 'xmlrpc_enabled', '__return_false' );
    add_filter( 'pings_open', '__return_false' );
} );

add_filter( 'rest_endpoints', function ( $endpoints ) {
    if ( ! is_user_logged_in() ) {
        unset( $endpoints['/wp/v2/users'], $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
    }
    return $endpoints;
} );

add_action( 'template_redirect', function () {
    if ( ! is_admin() && ! is_user_logged_in() && ( is_author() || isset( $_GET['author'] ) ) ) {
        wp_safe_redirect( home_url( '/' ), 301 );
        exit;
    }
}, 1 );

add_filter( 'wp_headers', function ( $headers ) {
    unset( $headers['X-Pingback'] );
    return $headers;
} );

add_action( 'send_headers', function () {
    if ( ! is_admin() ) {
        header( 'X-Content-Type-Options: nosniff' );
        header( 'X-Frame-Options: SAMEORIGIN' );
        header( 'Referrer-Policy: strict-origin-when-cross-origin' );
        header( 'Permissions-Policy: geolocation=(), microphone=(), camera=()' );
    }
} );

add_filter( 'body_class', function ( $classes ) {
    $classes[] = 'jsd-body';
    return $classes;
} );

add_filter( 'pre_get_document_title', function ( $title ) {
    if ( is_front_page() ) {
        return 'JSD Paints Online Store – Buy Paints, Primers & Waterproofing';
    }
    return $title;
} );

add_filter( 'wpfront_notification_bar_enabled', function ( $enabled ) {
    return (int) jsd_get_option( 'legacy_notice_cleanup', 1 ) ? false : $enabled;
} );

add_filter( 'pum_popup_is_loadable', function ( $loadable ) {
    return (int) jsd_get_option( 'legacy_notice_cleanup', 1 ) ? false : $loadable;
} );

add_action( 'wp_enqueue_scripts', function () {
    if ( ! (int) jsd_get_option( 'legacy_notice_cleanup', 1 ) ) {
        return;
    }
    foreach ( array( 'wpfront-notification-bar', 'wpfront-notification-bar-custom', 'popup-maker-site' ) as $handle ) {
        wp_dequeue_style( $handle );
        wp_dequeue_script( $handle );
    }
}, 999 );
