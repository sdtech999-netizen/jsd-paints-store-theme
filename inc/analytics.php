<?php
defined( 'ABSPATH' ) || exit;

function jsd_analytics_cart_items() {
    $items = array();
    if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
        return $items;
    }
    foreach ( WC()->cart->get_cart() as $item ) {
        $product = isset( $item['data'] ) ? $item['data'] : null;
        if ( ! $product ) {
            continue;
        }
        $qty = (int) $item['quantity'];
        $line_total = isset( $item['line_subtotal'] ) ? (float) $item['line_subtotal'] : (float) $product->get_price() * $qty;
        $items[] = array(
            'item_id'   => (string) $product->get_id(),
            'item_name' => $product->get_name(),
            'price'     => $qty > 0 ? round( $line_total / $qty, 2 ) : 0,
            'quantity'  => $qty,
        );
    }
    return $items;
}

add_action( 'wp_body_open', function () {
    $gtm = jsd_get_option( 'gtm_id', '' );
    if ( $gtm ) {
        echo '<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=' . esc_attr( $gtm ) . '" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>';
    }
}, 1 );

add_action( 'wp_head', function () {
    $gtm     = jsd_get_option( 'gtm_id', '' );
    $ga4     = jsd_get_option( 'ga4_id', '' );
    $pixel   = jsd_get_option( 'meta_pixel_id', '' );
    $ads_id  = jsd_get_option( 'google_ads_id', '' );
    $ads_lbl = jsd_get_option( 'google_ads_label', '' );
    ?>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    </script>
    <?php if ( $gtm ) : ?>
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',<?php echo wp_json_encode( $gtm ); ?>);</script>
    <?php endif; ?>
    <?php if ( $ga4 || $ads_id ) : ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga4 ? $ga4 : $ads_id ); ?>"></script>
    <script>
    gtag('js', new Date());
    <?php if ( $ga4 ) : ?>gtag('config', <?php echo wp_json_encode( $ga4 ); ?>);<?php endif; ?>
    <?php if ( $ads_id ) : ?>gtag('config', <?php echo wp_json_encode( $ads_id ); ?>);<?php endif; ?>
    </script>
    <?php endif; ?>
    <?php if ( $pixel ) : ?>
    <script>
    !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', <?php echo wp_json_encode( $pixel ); ?>);
    fbq('track', 'PageView');
    </script>
    <?php endif; ?>
    <script>
    window.jsdTrack = function(name, params) {
      params = params || {};
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push(Object.assign({event: name}, params));
      if (typeof gtag === 'function') { gtag('event', name, params); }
      if (typeof fbq === 'function') {
        var map = {view_item:'ViewContent',search:'Search',add_to_cart:'AddToCart',begin_checkout:'InitiateCheckout',add_payment_info:'AddPaymentInfo',purchase:'Purchase'};
        if (map[name]) {
          var items = params.items || [];
          var fbParams = {value: params.value || 0, currency: params.currency || 'INR'};
          if (items.length) {
            fbParams.content_ids = items.map(function(i){return String(i.item_id);});
            fbParams.contents = items.map(function(i){return {id:String(i.item_id), quantity:i.quantity || 1, item_price:i.price || 0};});
            fbParams.content_type = 'product';
          }
          if (params.payment_type) { fbParams.payment_method = params.payment_type; }
          fbq('track', map[name], fbParams);
        }
      }
      var adsId = <?php echo wp_json_encode( $ads_id ); ?>;
      var adsLabel = <?php echo wp_json_encode( $ads_lbl ); ?>;
      if (name === 'purchase' && adsId && adsLabel && typeof gtag === 'function') {
        gtag('event', 'conversion', {send_to: adsId + '/' + adsLabel, value: params.value || 0, currency: params.currency || 'INR', transaction_id: params.transaction_id || ''});
      }
    };
    </script>
    <?php
}, 5 );

add_action( 'wp_footer', function () {
    $currency = function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'INR';

    if ( function_exists( 'is_product' ) && is_product() ) {
        $product = wc_get_product( get_queried_object_id() );
        if ( $product ) {
            $terms = get_the_terms( $product->get_id(), 'product_cat' );
            $category = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
            $event = array(
                'currency' => $currency,
                'value'    => (float) wc_get_price_to_display( $product ),
                'items'    => array(
                    array(
                        'item_id'       => (string) $product->get_id(),
                        'item_name'     => $product->get_name(),
                        'price'         => (float) wc_get_price_to_display( $product ),
                        'quantity'      => 1,
                        'item_category' => $category,
                    ),
                ),
            );
            echo '<script>jsdTrack("view_item", ' . wp_json_encode( $event, JSON_UNESCAPED_SLASHES ) . ');</script>';
        }
    }

    if ( is_search() ) {
        $event = array(
            'search_term' => get_search_query(),
        );
        if ( isset( $_GET['post_type'] ) && 'product' === sanitize_key( wp_unslash( $_GET['post_type'] ) ) ) {
            $event['post_type'] = 'product';
        }
        echo '<script>jsdTrack("search", ' . wp_json_encode( $event, JSON_UNESCAPED_SLASHES ) . ');</script>';
    }

    if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url( 'order-received' ) ) {
        $items = jsd_analytics_cart_items();
        $value = 0;
        foreach ( $items as $item ) {
            $value += $item['price'] * $item['quantity'];
        }
        $event = array(
            'currency' => $currency,
            'value'    => round( $value, 2 ),
            'items'    => $items,
        );
        echo '<script>jsdTrack("begin_checkout", ' . wp_json_encode( $event, JSON_UNESCAPED_SLASHES ) . ');';
        echo 'document.addEventListener("change", function(e){ if(e.target && e.target.name === "payment_method"){ jsdTrack("add_payment_info", {currency: ' . wp_json_encode( $currency ) . ', value: ' . wp_json_encode( round( $value, 2 ) ) . ', payment_type: e.target.value, items: ' . wp_json_encode( $items, JSON_UNESCAPED_SLASHES ) . '}); } });</script>';
    }

    if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' ) ) {
        $order_id = absint( get_query_var( 'order-received' ) );
        $order = $order_id ? wc_get_order( $order_id ) : false;
        if ( $order ) {
            $items = array();
            foreach ( $order->get_items() as $item ) {
                $product = $item->get_product();
                $qty = (int) $item->get_quantity();
                $items[] = array(
                    'item_id'   => (string) $item->get_product_id(),
                    'item_name' => $item->get_name(),
                    'price'     => $qty > 0 ? round( (float) $item->get_total() / $qty, 2 ) : 0,
                    'quantity'  => $qty,
                );
            }
            $event = array(
                'transaction_id' => $order->get_order_number(),
                'currency'       => $order->get_currency(),
                'value'          => (float) $order->get_total(),
                'shipping'       => (float) $order->get_shipping_total(),
                'tax'            => (float) $order->get_total_tax(),
                'coupon'         => implode( ',', $order->get_coupon_codes() ),
                'payment_type'   => $order->get_payment_method(),
                'items'          => $items,
            );
            echo '<script>jsdTrack("purchase", ' . wp_json_encode( $event, JSON_UNESCAPED_SLASHES ) . ');</script>';
        }
    }
}, 20 );
