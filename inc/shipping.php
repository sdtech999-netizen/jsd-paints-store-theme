<?php
defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_shipping_methods', function ( $methods ) {
    $methods['jsd_placeholder'] = 'JSD_Placeholder_Shipping';
    return $methods;
} );

if ( class_exists( 'WC_Shipping_Method' ) ) {
    class JSD_Placeholder_Shipping extends WC_Shipping_Method {
        public function __construct( $instance_id = 0 ) {
            $this->id                 = 'jsd_placeholder';
            $this->instance_id        = absint( $instance_id );
            $this->method_title       = 'JSD India Shipping (weight-based)';
            $this->method_description = 'Admin-configurable pan-India shipping. Set verified base, per-kg and minimum charges in the zone settings. Defaults are zero so no shipping price is invented. Add verified product weights in the WooCommerce Shipping tab to use weight-based rates.';
            $this->supports           = array( 'shipping-zones', 'instance-settings' );
            $this->init();
        }

        public function init() {
            $this->instance_form_fields = array(
                'title' => array(
                    'title'   => 'Method label at checkout',
                    'type'    => 'text',
                    'default' => 'Delivery charge — confirmed before dispatch',
                ),
                'eta_text' => array(
                    'title'       => 'Delivery estimate text',
                    'type'        => 'text',
                    'default'     => 'Delivery estimate confirmed before dispatch',
                    'description' => 'Shown under the shipping method at checkout. Do not enter a fixed number of days unless it is verified for this zone.',
                ),
                'base_cost' => array(
                    'title'       => 'Base cost (INR)',
                    'type'        => 'price',
                    'default'     => '0',
                    'description' => 'Placeholder default is 0. Enter a verified charge before live orders.',
                ),
                'cost_per_kg' => array(
                    'title'       => 'Cost per kg (INR)',
                    'type'        => 'price',
                    'default'     => '0',
                    'description' => 'Uses WooCommerce product shipping weight. Fill verified weights in each product Shipping tab.',
                ),
                'min_cost' => array(
                    'title'   => 'Minimum charge (INR)',
                    'type'    => 'price',
                    'default' => '0',
                ),
            );

            $this->title   = $this->get_option( 'title', 'Delivery charge — confirmed before dispatch' );
            $this->enabled = 'yes';
        }

        public function calculate_shipping( $package = array() ) {
            $weight = 0;
            if ( ! empty( $package['contents'] ) ) {
                foreach ( $package['contents'] as $item ) {
                    $product = isset( $item['data'] ) ? $item['data'] : null;
                    if ( $product && $product->has_weight() ) {
                        $weight += (float) $product->get_weight() * (int) $item['quantity'];
                    }
                }
            }

            $base    = (float) $this->get_option( 'base_cost', 0 );
            $per_kg  = (float) $this->get_option( 'cost_per_kg', 0 );
            $minimum = (float) $this->get_option( 'min_cost', 0 );
            $cost    = max( $minimum, $base + ( $per_kg * $weight ) );
            $eta     = $this->get_option( 'eta_text', 'Delivery estimate confirmed before dispatch' );

            $this->add_rate( array(
                'id'        => $this->get_rate_id(),
                'label'     => $this->title,
                'cost'      => $cost,
                'calc_tax'  => false,
                'meta_data' => array(
                    'package_weight' => $weight,
                    'eta'            => $eta,
                ),
            ) );
        }
    }
}

add_action( 'woocommerce_after_shipping_rate', function ( $method, $index ) {
    if ( ! $method || ! is_object( $method ) || ! method_exists( $method, 'get_meta_data' ) ) {
        return;
    }
    $meta = $method->get_meta_data();
    if ( ! empty( $meta['eta'] ) ) {
        echo '<div class="shipping-eta">' . esc_html( $meta['eta'] ) . '</div>';
    }
}, 10, 2 );
