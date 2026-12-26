<?php
defined( 'ABSPATH' ) || exit;

define( 'JSD_ASSISTANT_VERSION', '1.0.0' );

/**
 * Shared secure AI backend URL. Override per environment with the
 * JSD_AI_ENDPOINT constant in wp-config.php or the jsd_ai_endpoint filter.
 */
function jsd_ai_endpoint() {
    if ( defined( 'JSD_AI_ENDPOINT' ) && JSD_AI_ENDPOINT ) {
        return (string) JSD_AI_ENDPOINT;
    }
    $endpoint = apply_filters( 'jsd_ai_endpoint', 'https://jsdpaints.com/api/chat' );
    return (string) $endpoint;
}

function jsd_ai_plain( $html, $max = 400 ) {
    $text = wp_strip_all_tags( strip_shortcodes( (string) $html ) );
    $text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
    $text = preg_replace( '/\s+/u', ' ', $text );
    $text = trim( (string) $text );
    if ( function_exists( 'mb_substr' ) ) {
        return mb_substr( $text, 0, $max );
    }
    return substr( $text, 0, $max );
}

function jsd_ai_page_text( $slug, $max = 3000 ) {
    $page = get_page_by_path( $slug );
    if ( ! $page ) {
        return '';
    }
    return jsd_ai_plain( $page->post_content, $max );
}

function jsd_ai_price( $product ) {
    if ( ! $product || ! is_object( $product ) || ! method_exists( $product, 'get_price' ) ) {
        return null;
    }
    if ( ! $product->is_purchasable() ) {
        return null;
    }
    $raw = $product->get_price();
    if ( '' === $raw || null === $raw ) {
        return null;
    }
    $price = function_exists( 'wc_get_price_to_display' ) ? wc_get_price_to_display( $product ) : $raw;
    if ( ! is_numeric( $price ) ) {
        return null;
    }
    return round( (float) $price, 2 );
}

function jsd_ai_pack_size_from_variation( $variation ) {
    $attrs = $variation->get_attributes();
    if ( is_array( $attrs ) ) {
        foreach ( $attrs as $value ) {
            if ( is_array( $value ) ) {
                $value = implode( '/', array_filter( $value ) );
            }
            $value = trim( (string) $value );
            if ( '' !== $value ) {
                return $value;
            }
        }
    }
    $name = (string) $variation->get_name();
    if ( preg_match( '/\b(\d+(?:\.\d+)?\s?(?:L|l|ml|ML))\b/', $name, $match ) ) {
        return $match[1];
    }
    return '';
}

/**
 * Build the live WooCommerce catalogue + published policy summaries.
 * No hardcoded product data; everything comes from WordPress/WooCommerce.
 */
function jsd_ai_build_catalog() {
    if ( ! function_exists( 'wc_get_products' ) ) {
        return new WP_Error( 'woocommerce_unavailable', 'WooCommerce is not available.', array( 'status' => 503 ) );
    }

    $store_url = untrailingslashit( home_url( '/' ) );
    $products_out = array();
    $products = wc_get_products(
        array(
            'status'  => 'publish',
            'limit'   => -1,
            'orderby' => 'menu_order',
            'order'   => 'ASC',
        )
    );

    foreach ( $products as $product ) {
        if ( ! is_object( $product ) || ! method_exists( $product, 'get_id' ) ) {
            continue;
        }
        $id   = $product->get_id();
        $packs = array();

        if ( $product->is_type( 'variable' ) ) {
            foreach ( $product->get_children() as $child_id ) {
                $variation = wc_get_product( $child_id );
                if ( ! $variation ) {
                    continue;
                }
                $size = jsd_ai_pack_size_from_variation( $variation );
                $packs[] = array(
                    'size'        => $size ? $size : 'Pack',
                    'price'       => jsd_ai_price( $variation ),
                    'inStock'     => (bool) $variation->is_in_stock(),
                    'purchasable' => (bool) $variation->is_purchasable(),
                    'url'         => $variation->get_permalink() ? $variation->get_permalink() : get_permalink( $id ),
                );
            }
        } else {
            $size = (string) $product->get_attribute( 'pack-size' );
            if ( '' === $size && preg_match( '/\b(\d+(?:\.\d+)?\s?L)\b/i', $product->get_name(), $match ) ) {
                $size = $match[1];
            }
            $packs[] = array(
                'size'        => $size ? $size : 'Enquire',
                'price'       => jsd_ai_price( $product ),
                'inStock'     => (bool) $product->is_in_stock(),
                'purchasable' => (bool) $product->is_purchasable(),
                'url'         => get_permalink( $id ),
            );
        }

        $terms = wp_get_post_terms( $id, 'product_cat', array( 'fields' => 'all' ) );
        $categories = array();
        $category_slugs = array();
        if ( ! is_wp_error( $terms ) ) {
            foreach ( $terms as $term ) {
                $categories[] = jsd_plain_or_empty( $term->name, 80 );
                $category_slugs[] = sanitize_title( $term->slug );
            }
        }
        $summary_html = $product->get_short_description();
        if ( '' === $summary_html ) {
            $summary_html = $product->get_description();
        }

        $availability = $product->is_in_stock()
            ? 'In stock - availability confirmed before dispatch'
            : 'Out of stock';

        $products_out[] = array(
            'id'             => $id,
            'name'           => jsd_ai_plain( $product->get_name(), 160 ),
            'slug'           => $product->get_slug(),
            'url'            => get_permalink( $id ),
            'type'           => $product->get_type(),
            'categories'     => array_slice( $categories, 0, 8 ),
            'categorySlugs'  => array_slice( $category_slugs, 0, 8 ),
            'summary'        => jsd_ai_plain( $summary_html, 380 ),
            'inStock'        => (bool) $product->is_in_stock(),
            'purchasable'    => (bool) $product->is_purchasable(),
            'availability'   => $availability,
            'packs'          => $packs,
        );
    }

    $categories_out = array();
    $product_cats = get_terms(
        array(
            'taxonomy'   => 'product_cat',
            'hide_empty' => true,
        )
    );
    if ( ! is_wp_error( $product_cats ) ) {
        foreach ( $product_cats as $cat ) {
            $categories_out[] = array(
                'slug' => sanitize_title( $cat->slug ),
                'name' => jsd_plain_or_empty( $cat->name, 120 ),
            );
        }
    }

    $links = array(
        'shop'           => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ),
        'cart'           => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ),
        'checkout'       => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' ),
        'account'        => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' ),
        'tracking'       => jsd_page_url( 'order-tracking' ),
        'contact'        => jsd_page_url( 'contact' ),
        'faqs'           => jsd_page_url( 'faqs' ),
        'shippingPolicy' => jsd_page_url( 'shipping-policy' ),
        'refundPolicy'   => jsd_page_url( 'refund-policy' ),
        'terms'          => jsd_page_url( 'terms-and-conditions' ),
        'privacy'        => jsd_page_url( 'privacy-policy' ),
    );

    $payload = array(
        'storeUrl' => $store_url,
        'currency' => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'INR',
        'contact'  => array(
            'whatsappNumber'  => jsd_whatsapp_number(),
            'whatsappDisplay' => jsd_phone_primary(),
            'phones'          => array_values( array_filter( array( jsd_phone_primary(), jsd_phone_secondary() ) ) ),
            'address'         => jsd_plain_or_empty( jsd_get_option( 'contact_address' ), 320 ),
            'hours'           => jsd_plain_or_empty( jsd_get_option( 'footer_hours' ), 120 ),
        ),
        'policies' => array(
            'shipping' => jsd_ai_page_text( 'shipping-policy', 3600 ),
            'refund'   => jsd_ai_page_text( 'refund-policy', 3600 ),
            'faqs'     => jsd_ai_page_text( 'faqs', 4800 ),
            'terms'    => jsd_ai_page_text( 'terms-and-conditions', 2800 ),
        ),
        'links'     => $links,
        'categories' => $categories_out,
        'products'   => $products_out,
        'generatedAt' => time(),
    );

    return $payload;
}

function jsd_plain_or_empty( $value, $max = 300 ) {
    $text = wp_strip_all_tags( (string) $value );
    $text = html_entity_decode( $text, ENT_QUOTES | ENT_HTML5, 'UTF-8' );
    $text = trim( preg_replace( '/\s+/u', ' ', $text ) );
    if ( function_exists( 'mb_substr' ) ) {
        return mb_substr( $text, 0, $max );
    }
    return substr( $text, 0, $max );
}

function jsd_ai_get_catalog() {
    $cache_key = 'jsd_ai_catalog_v1';
    $cached = get_transient( $cache_key );
    if ( is_array( $cached ) && ! empty( $cached['products'] ) ) {
        return $cached;
    }
    $payload = jsd_ai_build_catalog();
    if ( ! is_wp_error( $payload ) ) {
        set_transient( $cache_key, $payload, 30 );
    }
    return $payload;
}

add_action( 'rest_api_init', function () {
    register_rest_route(
        'jsd/v1',
        '/catalog',
        array(
            'methods'             => WP_REST_Server::READABLE,
            'permission_callback' => '__return_true',
            'callback'            => function () {
                $payload = jsd_ai_get_catalog();
                if ( is_wp_error( $payload ) ) {
                    return $payload;
                }
                $response = rest_ensure_response( $payload );
                $response->header( 'Cache-Control', 'public, max-age=30' );
                return $response;
            },
        )
    );
} );

add_action( 'wp_enqueue_scripts', function () {
    if ( is_admin() ) {
        return;
    }
    $css = JSD_THEME_DIR . '/assets/css/assistant.css';
    $js  = JSD_THEME_DIR . '/assets/js/assistant.js';
    wp_enqueue_style(
        'jsd-assistant',
        JSD_THEME_URI . '/assets/css/assistant.css',
        array( 'jsd-main' ),
        file_exists( $css ) ? filemtime( $css ) : JSD_ASSISTANT_VERSION
    );
    wp_enqueue_script(
        'jsd-assistant',
        JSD_THEME_URI . '/assets/js/assistant.js',
        array(),
        file_exists( $js ) ? filemtime( $js ) : JSD_ASSISTANT_VERSION,
        true
    );

    $account_url = ( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : '' );
    $config = array(
        'aiEndpoint'       => esc_url_raw( jsd_ai_endpoint() ),
        'catalogUrl'       => esc_url_raw( rest_url( 'jsd/v1/catalog' ) ),
        'storeUrl'         => esc_url_raw( untrailingslashit( home_url( '/' ) ) ),
        'websiteUrl'       => 'https://jsdpaints.com',
        'whatsapp'         => jsd_whatsapp_number(),
        'whatsappDisplay'  => jsd_phone_primary(),
        'phone'            => jsd_phone_primary(),
        'phoneSecondary'   => jsd_phone_secondary(),
        'address'          => jsd_plain_or_empty( jsd_get_option( 'contact_address' ), 300 ),
        'hours'            => jsd_plain_or_empty( jsd_get_option( 'footer_hours' ), 120 ),
        'accountUrl'       => esc_url_raw( $account_url ? $account_url : home_url( '/my-account/' ) ),
        'trackingUrl'      => esc_url_raw( jsd_page_url( 'order-tracking' ) ),
        'contactUrl'       => esc_url_raw( jsd_page_url( 'contact' ) ),
        'shippingUrl'      => esc_url_raw( jsd_page_url( 'shipping-policy' ) ),
        'refundUrl'        => esc_url_raw( jsd_page_url( 'refund-policy' ) ),
        'faqUrl'           => esc_url_raw( jsd_page_url( 'faqs' ) ),
        'privacyUrl'       => esc_url_raw( jsd_page_url( 'privacy-policy' ) ),
        'dealerUrl'        => 'https://jsdpaints.com/business-opportunities#dealers',
        'businessPlansUrl' => 'https://jsdpaints.com/business-opportunities',
    );
    wp_localize_script( 'jsd-assistant', 'jsdAssistantConfig', $config );
}, 30 );

function jsd_ai_widget_html() {
    ob_start();
    ?>
    <div class="jsd-chat" id="jsd-chat" data-jsd-chat lang="en-IN">
        <button type="button" class="jsd-chat__launcher" data-chat-launcher aria-label="Open JSD Paints Assistant chat">
            <span class="jsd-chat__launcher-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M4.5 6.5A3.5 3.5 0 0 1 8 3h8a3.5 3.5 0 0 1 3.5 3.5v6A3.5 3.5 0 0 1 16 16H9l-4.5 4v-4.2A3.5 3.5 0 0 1 2.5 12.5v-6Z"/></svg>
                <span class="jsd-chat__dot"></span>
            </span>
            <span class="jsd-chat__launcher-text" data-chat-launcher-text>Chat with us</span>
        </button>

        <section class="jsd-chat__panel" data-chat-panel role="dialog" aria-label="JSD Paints Assistant" tabindex="-1" hidden>
            <header class="jsd-chat__header">
                <div class="jsd-chat__stripe" aria-hidden="true"></div>
                <div class="jsd-chat__header-row">
                    <span class="jsd-chat__avatar" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 3a9 9 0 1 0 0 18c1.6 0 3.1-.4 4.4-1.1L21 21l-1.2-4.3A9 9 0 0 0 12 3Z"/><path d="M8 11h8M8 15h5"/></svg>
                        <span class="jsd-chat__dot"></span>
                    </span>
                    <div class="jsd-chat__title-wrap">
                        <p class="jsd-chat__title" data-chat-title>JSD Paints Assistant</p>
                        <p class="jsd-chat__subtitle" data-chat-subtitle>AI shopping &amp; paint guide</p>
                    </div>
                    <div class="jsd-chat__controls">
                        <button type="button" class="jsd-chat__icon-btn" data-chat-restart aria-label="Restart conversation">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12a8 8 0 1 0 2.3-5.7L4 8.6"/><path d="M4 4v4.6h4.6"/></svg>
                        </button>
                        <button type="button" class="jsd-chat__icon-btn" data-chat-minimize aria-label="Minimize chat">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"/></svg>
                        </button>
                        <button type="button" class="jsd-chat__icon-btn" data-chat-close aria-label="Close chat">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
                        </button>
                    </div>
                </div>
                <div class="jsd-chat__lang-row">
                    <span class="jsd-chat__lang-label" data-chat-language-label>Language</span>
                    <div class="jsd-chat__lang-switch" role="group" aria-label="Language">
                        <button type="button" data-chat-locale="en" aria-pressed="true">English</button>
                        <button type="button" data-chat-locale="ta" aria-pressed="false">தமிழ்</button>
                    </div>
                </div>
            </header>

            <div class="jsd-chat__body" data-chat-body role="log" aria-live="polite" aria-relevant="additions text"></div>

            <div class="jsd-chat__composer">
                <div class="jsd-chat__quick" data-chat-quick role="group" aria-label="Quick replies"></div>
                <form class="jsd-chat__form" data-chat-form>
                    <label class="screen-reader-text" for="jsd-chat-input" data-chat-input-label>Type a message</label>
                    <input id="jsd-chat-input" class="jsd-chat__input" type="text" maxlength="500" autocomplete="off" placeholder="Ask about paints, orders or delivery…" data-chat-input>
                    <button type="submit" class="jsd-chat__send" data-chat-send aria-label="Send message">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m4 4 17 8-17 8 3-8-3-8Z"/><path d="M7 12h14"/></svg>
                    </button>
                </form>
                <p class="jsd-chat__notice" data-chat-notice>AI assistant for JSD Paints. Replies may be automated — verify prices and specifications with JSD. Please don't share passwords, card or payment details.</p>
            </div>
        </section>
    </div>
    <?php
    return ob_get_clean();
}

add_action( 'wp_footer', function () {
    if ( is_admin() ) {
        return;
    }
    echo jsd_ai_widget_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static escaped markup from theme function.
}, 5 );
