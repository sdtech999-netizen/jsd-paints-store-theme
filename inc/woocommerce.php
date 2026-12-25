<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
    remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
    remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
    remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );
    remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );
}, 20 );

add_filter( 'woocommerce_account_menu_items', function ( $items ) {
    unset( $items['downloads'] );
    return $items;
} );

function jsd_purge_product_caches( $post_id ) {
    $post_id = absint( $post_id );
    if ( ! $post_id ) {
        return;
    }
    $post_type = get_post_type( $post_id );
    if ( ! in_array( $post_type, array( 'product', 'product_variation' ), true ) ) {
        return;
    }

    clean_post_cache( $post_id );
    if ( 'product_variation' === $post_type ) {
        $parent_id = wp_get_post_parent_id( $post_id );
        if ( $parent_id ) {
            clean_post_cache( $parent_id );
        }
    }
    if ( function_exists( 'wc_delete_product_transients' ) ) {
        wc_delete_product_transients( $post_id );
    }

    if ( function_exists( 'rocket_clean_post' ) ) {
        rocket_clean_post( $post_id );
    }
    if ( function_exists( 'w3tc_flush_post' ) ) {
        w3tc_flush_post( $post_id );
    }
    do_action( 'litespeed_purge_post', $post_id );
    do_action( 'litespeed_purge_url', home_url( '/' ) );
    if ( function_exists( 'wc_get_page_id' ) ) {
        $shop_page_id = absint( wc_get_page_id( 'shop' ) );
        if ( $shop_page_id ) {
            do_action( 'litespeed_purge_post', $shop_page_id );
        }
    }
}
add_action( 'save_post_product', 'jsd_purge_product_caches', 20, 1 );
add_action( 'save_post_product_variation', 'jsd_purge_product_caches', 20, 1 );

add_filter( 'woocommerce_is_purchasable', function ( $purchasable, $product ) {
    if ( ! $purchasable || ! $product ) {
        return $purchasable;
    }
    return jsd_product_has_price( $product );
}, 10, 2 );

add_filter( 'woocommerce_variation_is_purchasable', function ( $purchasable, $variation ) {
    if ( ! $purchasable || ! $variation ) {
        return $purchasable;
    }
    return jsd_product_has_price( $variation );
}, 10, 2 );

add_filter( 'woocommerce_add_to_cart_validation', function ( $passed, $product_id, $quantity, $variation_id = 0, $variations = array() ) {
    if ( ! $passed ) {
        return $passed;
    }
    $product = $variation_id ? wc_get_product( $variation_id ) : wc_get_product( $product_id );
    if ( ! $product ) {
        return $passed;
    }
    if ( ! jsd_product_has_price( $product ) ) {
        wc_add_notice( 'This item does not have a price configured yet and cannot be purchased online. Please choose another pack or enquire for pricing.', 'error' );
        return false;
    }
    return $passed;
}, 10, 5 );

add_filter( 'woocommerce_get_availability_text', function ( $text, $product ) {
    if ( $product && ! $product->is_in_stock() ) {
        return 'Out of stock';
    }
    $base = trim( wp_strip_all_tags( (string) $text ) );
    if ( '' === $base ) {
        $base = 'In stock';
    }
    if ( false !== stripos( $base, 'availability confirmed' ) ) {
        return $base;
    }
    return $base . ' - availability confirmed before dispatch';
}, 10, 2 );

add_filter( 'woocommerce_thankyou_order_received_text', function ( $text, $order ) {
    if ( $order && 'jsd_upi_sandbox' === $order->get_payment_method() ) {
        return 'Thank you. Your sandbox UPI payment has been recorded (test order). No real money was charged. The JSD team will confirm stock and delivery before dispatch.';
    }
    if ( $order && 'razorpay' !== $order->get_payment_method() ) {
        return 'Thank you. Your order has been received. The JSD team will confirm availability, delivery serviceability and any applicable charges before dispatch.';
    }
    return $text;
}, 30, 2 );

add_filter( 'woocommerce_order_button_text', function () { return 'Place order'; } );

add_filter( 'loop_shop_columns', function () { return 4; } );
add_filter( 'loop_shop_per_page', function () { return 12; }, 20 );

add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
    $args['posts_per_page'] = 4;
    $args['columns']        = 4;
    return $args;
} );

add_filter( 'woocommerce_enable_post_clause_filtering', function ( $enable, $wp_query ) {
    if ( isset( $_GET['min_price'] ) || isset( $_GET['max_price'] ) ) {
        return false;
    }
    return $enable;
}, 10, 2 );

add_action( 'woocommerce_product_query', function ( $q ) {
    if ( is_admin() || ! $q->is_main_query() ) {
        return;
    }

    $meta_query = $q->get( 'meta_query' );
    if ( ! is_array( $meta_query ) ) {
        $meta_query = array();
    }

    $range = isset( $_GET['jsd_range'] ) ? sanitize_key( wp_unslash( $_GET['jsd_range'] ) ) : '';
    if ( in_array( $range, array( 'economy', 'premium', 'enquire' ), true ) ) {
        $meta_query[] = array(
            'key'   => '_jsd_range',
            'value' => $range,
        );
    }

    $min = isset( $_GET['min_price'] ) ? (float) wp_unslash( $_GET['min_price'] ) : 0;
    $max = isset( $_GET['max_price'] ) ? (float) wp_unslash( $_GET['max_price'] ) : 0;
    $has_price_filter = ( $min > 0 || $max > 0 );

    $pack = isset( $_GET['pack'] ) ? sanitize_text_field( wp_unslash( $_GET['pack'] ) ) : '';
    $has_pack_filter = in_array( $pack, jsd_available_pack_sizes(), true );

    if ( $has_pack_filter ) {
        $meta_query[] = array(
            'key'     => '_jsd_pack_sizes',
            'value'   => $pack,
            'compare' => 'LIKE',
        );
    }

    if ( $has_price_filter ) {
        $price_clause = array(
            'key'     => '_price',
            'type'    => 'DECIMAL(10,2)',
            'compare' => 'BETWEEN',
        );
        if ( $min > 0 && $max > 0 ) {
            $price_clause['value'] = array( $min, $max );
        } elseif ( $min > 0 ) {
            $price_clause['value']   = $min;
            $price_clause['compare'] = '>=';
        } else {
            $price_clause['value']   = $max;
            $price_clause['compare'] = '<=';
        }

        if ( $has_pack_filter ) {
            $variation_ids = get_posts( array(
                'post_type'      => 'product_variation',
                'post_status'    => 'publish',
                'posts_per_page' => -1,
                'fields'         => 'ids',
                'no_found_rows'  => true,
                'meta_query'     => array(
                    array(
                        'key'   => 'attribute_pack-size',
                        'value' => $pack,
                    ),
                    $price_clause,
                ),
            ) );
            $product_ids = array();
            foreach ( $variation_ids as $variation_id ) {
                $parent_id = wp_get_post_parent_id( $variation_id );
                if ( $parent_id ) {
                    $product_ids[] = (int) $parent_id;
                }
            }
            $product_ids = array_values( array_unique( $product_ids ) );
            $q->set( 'post__in', $product_ids ? $product_ids : array( 0 ) );
        } else {
            $meta_query[] = $price_clause;
        }
    }

    if ( $meta_query ) {
        $q->set( 'meta_query', $meta_query );
    }
} );

add_filter( 'woocommerce_catalog_orderby', function ( $options ) {
    $new = array();
    $new['menu_order'] = 'Recommended';
    foreach ( $options as $key => $label ) {
        $new[ $key ] = $label;
    }
    unset( $new['popularity'], $new['rating'] );
    $new['date']      = 'Newest';
    $new['price']     = 'Price: low to high';
    $new['price-desc'] = 'Price: high to low';
    $new['title']     = 'Name A–Z';
    return $new;
} );

add_filter( 'template_include', function ( $template ) {
    if ( is_admin() ) {
        return $template;
    }
    if ( is_search() && 'product' === get_query_var( 'post_type' ) ) {
        $product_template = locate_template( 'woocommerce/archive-product.php' );
        if ( $product_template ) {
            return $product_template;
        }
    }
    return $template;
}, 99 );

add_action( 'pre_get_posts', function ( $q ) {
    if ( is_admin() || ! $q->is_main_query() ) {
        return;
    }
    $is_product_query = $q->is_post_type_archive( 'product' ) || $q->is_tax( get_object_taxonomies( 'product' ) ) || ( $q->is_search() && 'product' === $q->get( 'post_type' ) );
    if ( $is_product_query ) {
        $q->set( 'posts_per_page', 12 );
    }
} );

add_action( 'woocommerce_before_cart', function () {
    echo '<div class="jsd-cart-serviceability-wrap">' . do_shortcode( '[jsd_serviceability]' ) . '</div>';
}, 5 );

add_filter( 'woocommerce_add_to_cart_redirect', function ( $url ) {
    if ( ! empty( $_REQUEST['jsd_buy_now'] ) ) {
        return wc_get_checkout_url();
    }
    return $url;
} );

add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
    if ( isset( $fields['billing']['billing_first_name'] ) ) {
        $fields['billing']['billing_first_name']['label']       = 'First name';
        $fields['billing']['billing_first_name']['placeholder'] = 'First name';
    }
    if ( isset( $fields['billing']['billing_last_name'] ) ) {
        $fields['billing']['billing_last_name']['label']       = 'Last name';
        $fields['billing']['billing_last_name']['placeholder'] = 'Last name';
    }
    if ( isset( $fields['billing']['billing_phone'] ) ) {
        $fields['billing']['billing_phone']['label']       = 'Mobile number';
        $fields['billing']['billing_phone']['placeholder'] = '10-digit mobile number';
        $fields['billing']['billing_phone']['required']    = true;
        $fields['billing']['billing_phone']['priority']    = 25;
        $fields['billing']['billing_phone']['class']       = array( 'form-row-first' );
    }
    if ( isset( $fields['billing']['billing_email'] ) ) {
        $fields['billing']['billing_email']['label']       = 'Email address';
        $fields['billing']['billing_email']['placeholder'] = 'For order updates';
        $fields['billing']['billing_email']['priority']    = 26;
        $fields['billing']['billing_email']['class']       = array( 'form-row-last' );
    }
    if ( isset( $fields['billing']['billing_address_1'] ) ) {
        $fields['billing']['billing_address_1']['label']       = 'Flat / House no., Building, Street';
        $fields['billing']['billing_address_1']['placeholder'] = 'House / Flat no., Street';
    }
    if ( isset( $fields['billing']['billing_address_2'] ) ) {
        $fields['billing']['billing_address_2']['label']       = 'Area, landmark';
        $fields['billing']['billing_address_2']['placeholder'] = 'Area, landmark';
    }
    if ( isset( $fields['billing']['billing_city'] ) ) {
        $fields['billing']['billing_city']['label']       = 'City / Town';
        $fields['billing']['billing_city']['placeholder'] = 'City or town';
        $fields['billing']['billing_city']['class']       = array( 'form-row-first', 'address-field' );
    }
    if ( isset( $fields['billing']['billing_state'] ) ) {
        $fields['billing']['billing_state']['label'] = 'State / UT';
        $fields['billing']['billing_state']['class'] = array( 'form-row-last', 'address-field' );
    }
    if ( isset( $fields['billing']['billing_postcode'] ) ) {
        $fields['billing']['billing_postcode']['label']       = 'PIN code';
        $fields['billing']['billing_postcode']['placeholder'] = '6-digit PIN code';
        $fields['billing']['billing_postcode']['required']    = true;
        $fields['billing']['billing_postcode']['priority']    = 90;
        $fields['billing']['billing_postcode']['class']       = array( 'form-row-first', 'address-field' );
    }
    if ( isset( $fields['shipping']['shipping_postcode'] ) ) {
        $fields['shipping']['shipping_postcode']['label']       = 'PIN code';
        $fields['shipping']['shipping_postcode']['placeholder'] = '6-digit PIN code';
        $fields['shipping']['shipping_postcode']['required']    = true;
        $fields['shipping']['shipping_postcode']['priority']    = 65;
    }
    if ( isset( $fields['order']['order_comments'] ) ) {
        $fields['order']['order_comments']['label']       = 'Order notes (optional)';
        $fields['order']['order_comments']['placeholder'] = 'Delivery instructions, landmark or any notes';
    }
    return $fields;
} );

add_action( 'woocommerce_after_checkout_validation', function ( $data, $errors ) {
    $validate_pin = function ( $postcode, $field_key ) use ( $errors ) {
        $result = jsd_check_pin_response( $postcode );
        if ( 'invalid' === $result['status'] ) {
            $errors->add( $field_key, 'Please enter a valid 6-digit Indian PIN code.', $field_key );
        } elseif ( 'unconfirmed' === $result['status'] ) {
            $errors->add( $field_key, 'Courier serviceability is not yet confirmed for this PIN code. Please contact JSD Paints before ordering.', $field_key );
        }
    };

    $phone = isset( $data['billing_phone'] ) ? preg_replace( '/\D/', '', (string) $data['billing_phone'] ) : '';
    if ( '' === $phone ) {
        $errors->add( 'billing_phone', 'Please enter a mobile number so we can share order and delivery updates.', 'billing_phone' );
    } elseif ( ! preg_match( '/^(?:91)?[6-9][0-9]{9}$/', $phone ) ) {
        $errors->add( 'billing_phone', 'Please enter a valid 10-digit Indian mobile number.', 'billing_phone' );
    }

    $validate_pin( $data['billing_postcode'] ?? '', 'billing_postcode' );
    if ( ! empty( $data['ship_to_different_address'] ) ) {
        $validate_pin( $data['shipping_postcode'] ?? '', 'shipping_postcode' );
    }
}, 10, 2 );

add_filter( 'gettext', function ( $translated, $text, $domain ) {
    if ( 'woocommerce' !== $domain || is_admin() ) {
        return $translated;
    }
    $map = array(
        'Billing details'             => 'Delivery details',
        'Billing address'             => 'Delivery address',
        'Ship to a different address?' => 'Deliver to a different address?',
    );
    return isset( $map[ $text ] ) ? $map[ $text ] : $translated;
}, 10, 3 );

add_filter( 'woocommerce_cart_item_thumbnail', function ( $thumbnail, $cart_item, $cart_item_key ) {
    $html = jsd_cart_item_thumbnail( $cart_item, 'woocommerce_thumbnail' );
    return $html ? $html : $thumbnail;
}, 10, 3 );

add_filter( 'woocommerce_cart_item_name', function ( $name, $cart_item, $cart_item_key ) {
    $pack = '';
    if ( ! empty( $cart_item['variation'] ) && is_array( $cart_item['variation'] ) ) {
        foreach ( $cart_item['variation'] as $attr_key => $attr_val ) {
            if ( false !== stripos( (string) $attr_key, 'pack' ) && '' !== (string) $attr_val ) {
                $pack = (string) $attr_val;
                break;
            }
        }
    }
    if ( '' === $pack && ! empty( $cart_item['data'] ) && $cart_item['data'] instanceof WC_Product && $cart_item['data']->is_type( 'variation' ) ) {
        foreach ( $cart_item['data']->get_attributes() as $attr_val ) {
            if ( '' !== (string) $attr_val ) {
                $pack = (string) $attr_val;
                break;
            }
        }
    }
    if ( '' !== $pack ) {
        $cleaned = preg_replace( '/\s*-\s*' . preg_quote( $pack, '/' ) . '(\s*<\/a>)?$/i', '$1', $name );
        if ( is_string( $cleaned ) && '' !== trim( wp_strip_all_tags( $cleaned ) ) ) {
            $name = $cleaned;
        }
        $name .= ' <span class="cart-item-pack">Pack size: ' . esc_html( $pack ) . '</span>';
    }
    return $name;
}, 10, 3 );

add_action( 'woocommerce_after_checkout_billing_form', function () {
    echo '<p class="jsd-checkout-note">We deliver across all Indian states and union territories. The 6-digit PIN code is validated now; courier serviceability is confirmed by the JSD team before dispatch.</p>';
}, 30 );

add_action( 'add_meta_boxes', function () {
    add_meta_box( 'jsd_product_details', 'JSD Product Details', 'jsd_render_product_meta_box', 'product', 'normal', 'default' );
} );

function jsd_render_product_meta_box( $post ) {
    $product = wc_get_product( $post->ID );
    if ( ! $product ) {
        return;
    }
    wp_nonce_field( 'jsd_product_details', 'jsd_product_details_nonce' );
    $range = $product->get_meta( '_jsd_range', true );
    $packs = $product->get_meta( '_jsd_pack_sizes', true );
    $packs = is_array( $packs ) ? implode( ', ', $packs ) : (string) $packs;
    $benefits = $product->get_meta( '_jsd_benefits', true );
    $benefits = is_array( $benefits ) ? implode( "\n", $benefits ) : (string) $benefits;
    $pack_image_id = absint( $product->get_meta( '_jsd_pack_image_id', true ) );
    $fields = array(
        'application' => array( 'Application', (string) $product->get_meta( '_jsd_application', true ), 'textarea' ),
        'benefits'    => array( 'Benefits (one per line)', $benefits, 'textarea' ),
        'suitability' => array( 'Suitability', (string) $product->get_meta( '_jsd_suitability', true ), 'text' ),
        'finish'      => array( 'Finish', (string) $product->get_meta( '_jsd_finish', true ), 'text' ),
        'stock_note'  => array( 'Stock / availability note', (string) $product->get_meta( '_jsd_stock_note', true ), 'text' ),
        'warranty'    => array( 'Warranty wording', (string) $product->get_meta( '_jsd_warranty', true ), 'text' ),
        'price_note'  => array( 'Price note', (string) $product->get_meta( '_jsd_price_note', true ), 'text' ),
    );
    ?>
    <div class="jsd-meta-grid">
        <p><label><strong>Product badge / range</strong></label><br>
            <select name="jsd_range">
                <option value="" <?php selected( $range, '' ); ?>>Not set</option>
                <option value="economy" <?php selected( $range, 'economy' ); ?>>Economy</option>
                <option value="premium" <?php selected( $range, 'premium' ); ?>>Premium</option>
                <option value="enquire" <?php selected( $range, 'enquire' ); ?>>Enquire</option>
            </select>
            <span class="description">Controls the card badge and the optional range filter. Prices always come from WooCommerce.</span>
        </p>
        <p><label><strong>Pack sizes (comma-separated)</strong></label><br><input type="text" class="large-text" name="jsd_pack_sizes" value="<?php echo esc_attr( $packs ); ?>"><br><span class="description">Used for simple and enquiry products. Variable product pack sizes are generated automatically from variations.</span></p>
        <p>
            <label><strong>Optional JSD pack overlay image</strong></label>
            <span data-jsd-media-field>
                <input type="hidden" name="jsd_pack_image_id" value="<?php echo esc_attr( $pack_image_id ); ?>" data-jsd-media-id>
                <span data-jsd-media-preview>
                    <?php if ( $pack_image_id ) : ?>
                        <?php echo wp_get_attachment_image( $pack_image_id, 'thumbnail', false, array( 'style' => 'max-width:120px;height:auto;border-radius:6px;display:block;margin:8px 0;' ) ); ?>
                    <?php endif; ?>
                </span>
                <span style="display:block;margin:8px 0;">
                    <button type="button" class="button" data-jsd-media-pick><?php echo $pack_image_id ? 'Change image' : 'Select image'; ?></button>
                    <button type="button" class="button" data-jsd-media-clear>Remove</button>
                </span>
            </span>
            <span class="description">Secondary pack-shot overlay only. The WooCommerce Product Image and gallery remain the primary native image controls.</span>
        </p>
        <?php foreach ( $fields as $name => $field ) : ?>
            <p>
                <label><strong><?php echo esc_html( $field[0] ); ?></strong></label><br>
                <?php if ( 'textarea' === $field[2] ) : ?>
                    <textarea class="large-text" rows="3" name="jsd_<?php echo esc_attr( $name ); ?>"><?php echo esc_textarea( $field[1] ); ?></textarea>
                <?php else : ?>
                    <input type="text" class="large-text" name="jsd_<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $field[1] ); ?>">
                <?php endif; ?>
            </p>
        <?php endforeach; ?>
        <p class="description"><strong>Pricing:</strong> all prices, sale prices and variation prices are controlled in the native WooCommerce Product Data panel. Leave a price empty to show <em>Price on request</em> and disable online purchase. An explicitly configured zero price is treated as a real price.</p>
        <p class="description">The WooCommerce <strong>Product Image</strong> (featured image) is the primary image on product cards, shop, category, search, related products and the product page. The product gallery is managed natively in WooCommerce and stays independent from the featured image. The optional JSD pack overlay is only shown as a secondary pack-shot overlay when it is not already in the product gallery and never replaces the Product Image.</p>
        <p class="description">Stock status, SKU, variation pack sizes, variation images and availability are managed natively in WooCommerce. Add verified shipping weights and dimensions in the WooCommerce Shipping tab for weight-based rates.</p>
    </div>
    <?php
}

add_action( 'save_post_product', function ( $post_id ) {
    if ( ! isset( $_POST['jsd_product_details_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['jsd_product_details_nonce'] ) ), 'jsd_product_details' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    $range = isset( $_POST['jsd_range'] ) ? sanitize_key( wp_unslash( $_POST['jsd_range'] ) ) : '';
    update_post_meta( $post_id, '_jsd_range', in_array( $range, array( 'economy', 'premium', 'enquire' ), true ) ? $range : '' );
    update_post_meta( $post_id, '_jsd_pack_sizes', isset( $_POST['jsd_pack_sizes'] ) ? sanitize_text_field( wp_unslash( $_POST['jsd_pack_sizes'] ) ) : '' );

    $text_fields = array( 'application', 'suitability', 'finish', 'stock_note', 'warranty', 'price_note' );
    foreach ( $text_fields as $field ) {
        $key = 'jsd_' . $field;
        update_post_meta( $post_id, '_jsd_' . $field, isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '' );
    }
    update_post_meta( $post_id, '_jsd_benefits', isset( $_POST['jsd_benefits'] ) ? sanitize_textarea_field( wp_unslash( $_POST['jsd_benefits'] ) ) : '' );
    update_post_meta( $post_id, '_jsd_pack_image_id', isset( $_POST['jsd_pack_image_id'] ) ? absint( $_POST['jsd_pack_image_id'] ) : 0 );
}, 10, 1 );
