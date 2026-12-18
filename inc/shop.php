<?php
defined( 'ABSPATH' ) || exit;

function jsd_cart_count() {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        return 0;
    }
    return (int) WC()->cart->get_cart_contents_count();
}

function jsd_cart_subtotal_text() {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        return html_entity_decode( wp_strip_all_tags( wc_price( 0 ) ), ENT_QUOTES, 'UTF-8' );
    }
    return html_entity_decode( wp_strip_all_tags( WC()->cart->get_cart_subtotal() ), ENT_QUOTES, 'UTF-8' );
}

function jsd_cart_item_thumbnail( $cart_item, $size = 'woocommerce_thumbnail' ) {
    $product = isset( $cart_item['data'] ) ? $cart_item['data'] : null;
    if ( ! $product ) {
        return '';
    }
    $parent_id      = $product->get_parent_id();
    $parent_product = $parent_id ? wc_get_product( $parent_id ) : $product;
    $pack_id        = $parent_product ? absint( $parent_product->get_meta( '_jsd_pack_image_id', true ) ) : 0;
    $image_id       = $pack_id ? $pack_id : ( $product->get_image_id() ? $product->get_image_id() : ( $parent_product ? $parent_product->get_image_id() : 0 ) );
    if ( ! $image_id ) {
        return '<span class="mini-cart__noimg">JSD</span>';
    }
    return wp_get_attachment_image( $image_id, $size, false, array(
        'alt'      => $product->get_name(),
        'loading'  => 'lazy',
        'decoding' => 'async',
    ) );
}

function jsd_mini_cart_html() {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        return '';
    }
    ob_start();
    if ( WC()->cart->is_empty() ) {
        ?>
        <div class="mini-cart__empty">
            <span class="mini-cart__empty-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M6 8h12l1 12H5L6 5h12l1 3"/></svg>
            </span>
            <p class="mini-cart__empty-title">Your cart is empty</p>
            <p class="mini-cart__empty-text">Add paints, primers or waterproofing to get started.</p>
            <a class="btn btn--primary btn--block" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Shop all products</a>
        </div>
        <?php
    } else {
        ?>
        <ul class="mini-cart__items">
            <?php foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
                $product = isset( $cart_item['data'] ) ? $cart_item['data'] : null;
                if ( ! $product ) {
                    continue;
                }
                $quantity = (int) $cart_item['quantity'];
                $line     = WC()->cart->get_product_subtotal( $product, $quantity );
                $name     = $product->get_name();
                $link     = $product->is_visible() ? $product->get_permalink() : '';
                $item_data = wc_get_formatted_cart_item_data( $cart_item, true );
            ?>
                <li class="mini-cart__item">
                    <a class="mini-cart__thumb" href="<?php echo esc_url( $link ? $link : wc_get_cart_url() ); ?>" aria-label="<?php echo esc_attr( $name ); ?>">
                        <?php echo jsd_cart_item_thumbnail( $cart_item ); ?>
                    </a>
                    <div class="mini-cart__info">
                        <a class="mini-cart__name" href="<?php echo esc_url( $link ? $link : wc_get_cart_url() ); ?>"><?php echo esc_html( $name ); ?></a>
                        <?php echo $item_data ? '<div class="mini-cart__meta">' . wp_kses_post( $item_data ) . '</div>' : ''; ?>
                        <div class="mini-cart__line">
                            <span><?php echo esc_html( $quantity ); ?> &times; <?php echo wp_kses_post( $line ); ?></span>
                        </div>
                    </div>
                    <a class="mini-cart__remove" href="<?php echo esc_url( wc_get_cart_remove_url( $cart_item_key ) ); ?>" aria-label="<?php echo esc_attr( sprintf( 'Remove %s from cart', $name ) ); ?>">&times;</a>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="mini-cart__summary">
            <span>Subtotal</span>
            <strong><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></strong>
        </div>
        <p class="mini-cart__note">Shipping and delivery confirmation is shown at checkout based on your PIN code.</p>
        <div class="mini-cart__actions">
            <a class="btn btn--outline btn--block" href="<?php echo esc_url( wc_get_cart_url() ); ?>">View cart</a>
            <a class="btn btn--primary btn--block" href="<?php echo esc_url( wc_get_checkout_url() ); ?>">Checkout</a>
        </div>
        <?php
    }
    return ob_get_clean();
}

function jsd_mobile_cart_bar_html() {
    $count = jsd_cart_count();
    $class = $count > 0 ? 'jsd-mobile-bar has-items' : 'jsd-mobile-bar';
    ob_start();
    ?>
    <div class="<?php echo esc_attr( $class ); ?>" data-mobile-bar>
        <a class="jsd-mobile-bar__link" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
            <span class="jsd-mobile-bar__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24"><path d="M6 8h12l1 12H5L6 5h12l1 3"/></svg>
                <span class="jsd-cart-count"><?php echo esc_html( $count ); ?></span>
            </span>
            <span class="jsd-mobile-bar__text">
                <strong>View cart</strong>
                <span class="jsd-cart-subtotal"><?php echo esc_html( jsd_cart_subtotal_text() ); ?></span>
            </span>
            <span class="jsd-mobile-bar__go" aria-hidden="true">&#8594;</span>
        </a>
    </div>
    <?php
    return ob_get_clean();
}

add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        return $fragments;
    }
    $count = jsd_cart_count();
    $fragments['span.jsd-cart-count']  = '<span class="jsd-cart-count">' . esc_html( $count ) . '</span>';
    $fragments['span.jsd-cart-subtotal'] = '<span class="jsd-cart-subtotal">' . esc_html( jsd_cart_subtotal_text() ) . '</span>';
    $fragments['.jsd-mini-cart-body'] = '<div class="jsd-mini-cart-body">' . jsd_mini_cart_html() . '</div>';
    $fragments['.jsd-mobile-bar']      = jsd_mobile_cart_bar_html();
    return $fragments;
} );

function jsd_check_pin_response( $pin ) {
    $pin = preg_replace( '/\D/', '', (string) $pin );
    if ( ! preg_match( '/^[1-9][0-9]{5}$/', $pin ) ) {
        return array(
            'success' => false,
            'status'  => 'invalid',
            'message' => 'Please enter a valid 6-digit Indian PIN code.',
        );
    }

    $serviceable = apply_filters( 'jsd_courier_serviceable', null, $pin );

    if ( null === $serviceable ) {
        $prefixes_raw = (string) jsd_get_option( 'serviceable_pin_prefixes', '' );
        $prefixes     = array_values( array_filter( array_map( 'trim', explode( ',', $prefixes_raw ) ) ) );
        if ( $prefixes ) {
            $matched     = false;
            foreach ( $prefixes as $prefix ) {
                if ( 0 === strpos( $pin, $prefix ) ) {
                    $matched = true;
                    break;
                }
            }
            $serviceable = $matched;
        }
    }

    if ( true === $serviceable ) {
        $status  = 'serviceable';
        $message = 'Delivery is available to ' . $pin . '. Shipping charges are shown at checkout.';
    } elseif ( false === $serviceable ) {
        $status  = 'unconfirmed';
        $message = 'We cannot confirm delivery to ' . $pin . ' yet. Please contact JSD Paints before ordering.';
    } else {
        $status  = 'format';
        $message = 'PIN ' . $pin . ' format is valid. Courier serviceability is confirmed before dispatch.';
    }

    return array(
        'success' => true,
        'status'  => $status,
        'pin'     => $pin,
        'message' => $message,
    );
}

add_action( 'wp_ajax_jsd_check_pin', 'jsd_ajax_check_pin' );
add_action( 'wp_ajax_nopriv_jsd_check_pin', 'jsd_ajax_check_pin' );
function jsd_ajax_check_pin() {
    check_ajax_referer( 'jsd_shop', 'nonce' );
    $pin = isset( $_POST['pin'] ) ? sanitize_text_field( wp_unslash( $_POST['pin'] ) ) : '';
    $result = jsd_check_pin_response( $pin );
    if ( empty( $result['success'] ) ) {
        wp_send_json_error( $result );
    }
    wp_send_json_success( $result );
}

add_action( 'wp_ajax_jsd_search_suggest', 'jsd_ajax_search_suggest' );
add_action( 'wp_ajax_nopriv_jsd_search_suggest', 'jsd_ajax_search_suggest' );
function jsd_ajax_search_suggest() {
    check_ajax_referer( 'jsd_shop', 'nonce' );
    $term = isset( $_GET['term'] ) ? sanitize_text_field( wp_unslash( $_GET['term'] ) ) : '';
    $term = trim( $term );
    if ( mb_strlen( $term ) < 2 ) {
        wp_send_json_success( array( 'results' => array(), 'term' => $term ) );
    }

    $ids = get_posts( array(
        'post_type'        => 'product',
        'post_status'      => 'publish',
        's'                => $term,
        'numberposts'      => 6,
        'orderby'          => 'relevance',
        'fields'           => 'ids',
        'suppress_filters' => false,
    ) );

    $results = array();
    foreach ( $ids as $id ) {
        $product = wc_get_product( $id );
        if ( ! $product || 'publish' !== get_post_status( $id ) ) {
            continue;
        }
        $pack_id  = absint( $product->get_meta( '_jsd_pack_image_id', true ) );
        $image_id = $pack_id ? $pack_id : $product->get_image_id();
        $results[] = array(
            'name'  => $product->get_name(),
            'price' => jsd_price_from_text( $product ),
            'url'   => get_permalink( $id ),
            'image' => $image_id ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : '',
        );
    }

    wp_send_json_success( array( 'results' => $results, 'term' => $term ) );
}

add_action( 'wp_ajax_jsd_recently_viewed', 'jsd_ajax_recently_viewed' );
add_action( 'wp_ajax_nopriv_jsd_recently_viewed', 'jsd_ajax_recently_viewed' );
function jsd_ajax_recently_viewed() {
    check_ajax_referer( 'jsd_shop', 'nonce' );
    $raw = isset( $_REQUEST['ids'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['ids'] ) ) : '';
    $ids = array_values( array_unique( array_filter( array_map( 'absint', explode( ',', $raw ) ) ) ) );
    $ids = array_slice( $ids, 0, 4 );

    $html = '';
    foreach ( $ids as $id ) {
        $product = wc_get_product( $id );
        if ( $product && 'publish' === get_post_status( $id ) ) {
            $html .= jsd_get_product_card( $product );
        }
    }

    wp_send_json_success( array( 'html' => $html, 'count' => count( $ids ) ) );
}

function jsd_shop_current_filters() {
    $filters = array();
    $s = get_search_query();
    if ( $s ) {
        $filters['s'] = $s;
        $filters['post_type'] = 'product';
    }
    $min = isset( $_GET['min_price'] ) ? (float) wp_unslash( $_GET['min_price'] ) : 0;
    $max = isset( $_GET['max_price'] ) ? (float) wp_unslash( $_GET['max_price'] ) : 0;
    if ( $min > 0 ) {
        $filters['min_price'] = $min;
    }
    if ( $max > 0 ) {
        $filters['max_price'] = $max;
    }
    $pack = isset( $_GET['pack'] ) ? sanitize_text_field( wp_unslash( $_GET['pack'] ) ) : '';
    if ( in_array( $pack, array( '1L', '4L', '10L', '20L' ), true ) ) {
        $filters['pack'] = $pack;
    }
    $range = isset( $_GET['jsd_range'] ) ? sanitize_key( wp_unslash( $_GET['jsd_range'] ) ) : '';
    if ( in_array( $range, array( 'economy', 'premium', 'enquire' ), true ) ) {
        $filters['jsd_range'] = $range;
    }
    $orderby = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : '';
    if ( $orderby ) {
        $filters['orderby'] = $orderby;
    }
    return $filters;
}

function jsd_shop_base_url() {
    if ( is_search() ) {
        return home_url( '/' );
    }
    if ( is_product_taxonomy() ) {
        $term = get_queried_object();
        if ( $term && ! is_wp_error( $term ) ) {
            $link = get_term_link( $term );
            if ( ! is_wp_error( $link ) ) {
                return $link;
            }
        }
    }
    return wc_get_page_permalink( 'shop' );
}

function jsd_shop_filter_url( $args = array() ) {
    $base = jsd_shop_base_url();
    $existing = array();
    if ( is_search() ) {
        $existing['s'] = get_search_query();
        $existing['post_type'] = 'product';
    }
    $url = add_query_arg( array_merge( $existing, $args ), $base );
    return $url;
}

