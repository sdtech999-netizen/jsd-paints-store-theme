<?php
defined( 'ABSPATH' ) || exit;

add_action( 'admin_init', function () {
    register_setting( 'jsd_store_settings_group', 'jsd_store_settings', array(
        'type'              => 'array',
        'sanitize_callback' => 'jsd_sanitize_store_settings',
        'default'           => array(),
    ) );
} );

function jsd_sanitize_store_settings( $input ) {
    $existing = get_option( 'jsd_store_settings', array() );
    $existing = is_array( $existing ) ? $existing : array();
    $input = is_array( $input ) ? $input : array();

    $clean = $existing;
    $fields = array( 'ga4_id', 'gtm_id', 'meta_pixel_id', 'google_ads_id', 'google_ads_label', 'serviceable_pin_prefixes', 'whatsapp_number', 'announcement_text', 'announcement_note' );
    foreach ( $fields as $field ) {
        if ( isset( $input[ $field ] ) ) {
            $value = sanitize_text_field( wp_unslash( $input[ $field ] ) );
            if ( in_array( $field, array( 'ga4_id', 'gtm_id', 'meta_pixel_id', 'google_ads_id', 'google_ads_label' ), true ) ) {
                $value = preg_replace( '/[^A-Za-z0-9_\-]/', '', $value );
            }
            if ( 'serviceable_pin_prefixes' === $field ) {
                $parts = array_filter( array_map( 'trim', explode( ',', $value ) ) );
                $parts = array_filter( $parts, function ( $prefix ) { return preg_match( '/^[1-9][0-9]{0,5}$/', $prefix ); } );
                $value = implode( ',', $parts );
            }
            if ( 'whatsapp_number' === $field ) {
                $value = preg_replace( '/[^0-9]/', '', $value );
            }
            $clean[ $field ] = $value;
        }
    }
    return $clean;
}

add_action( 'admin_menu', function () {
    add_options_page( 'JSD Store Settings', 'JSD Store', 'manage_options', 'jsd-store-settings', 'jsd_render_settings_page' );
} );

function jsd_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $values = get_option( 'jsd_store_settings', array() );
    $values = is_array( $values ) ? $values : array();
    $v = function ( $key, $default = '' ) use ( $values ) {
        return isset( $values[ $key ] ) && '' !== $values[ $key ] ? $values[ $key ] : $default;
    };
    $razorpay = get_option( 'woocommerce_razorpay_settings', array() );
    $has_rzp_keys = is_array( $razorpay ) && ! empty( $razorpay['key_id'] ) && ! empty( $razorpay['key_secret'] );
    $has_test_keys = $has_rzp_keys && 0 === strpos( (string) $razorpay['key_id'], 'rzp_test_' );
    ?>
    <div class="wrap">
        <h1>JSD Store Settings</h1>
        <p>Storefront tracking IDs, serviceability rules and contact settings. Leave tracking IDs blank until real IDs are available.</p>

        <div class="notice notice-info inline" style="padding:12px 14px;max-width:900px;">
            <p style="margin:0 0 6px;"><strong>Payment gateway status:</strong>
                <?php if ( $has_test_keys ) : ?>
                    Razorpay test keys are configured. Test mode is active based on the <code>rzp_test_</code> key prefix.
                <?php elseif ( $has_rzp_keys ) : ?>
                    Razorpay keys are present, but they do not use the <code>rzp_test_</code> prefix. Do not activate live payments without approval.
                <?php else : ?>
                    Razorpay keys are not configured yet. Add official Razorpay <strong>test</strong> keys in WooCommerce &rarr; Settings &rarr; Payments &rarr; Razorpay. Cash on delivery is available as a local testing fallback only.
                <?php endif; ?>
            </p>
            <p style="margin:0;"><strong>Shipping:</strong> the pan-India zone uses the JSD placeholder shipping method. Set verified charges in WooCommerce &rarr; Settings &rarr; Shipping before taking real orders.</p>
        </div>

        <form method="post" action="options.php">
            <?php settings_fields( 'jsd_store_settings_group' ); ?>
            <h2 class="title">Tracking &amp; analytics</h2>
            <table class="form-table" role="presentation">
                <tr><th scope="row"><label for="jsd-ga4">GA4 measurement ID</label></th><td><input id="jsd-ga4" class="regular-text" name="jsd_store_settings[ga4_id]" value="<?php echo esc_attr( $v( 'ga4_id' ) ); ?>" placeholder="G-XXXXXXXXXX"><p class="description">Leave blank if not available. No fabricated IDs are installed.</p></td></tr>
                <tr><th scope="row"><label for="jsd-gtm">Google Tag Manager ID</label></th><td><input id="jsd-gtm" class="regular-text" name="jsd_store_settings[gtm_id]" value="<?php echo esc_attr( $v( 'gtm_id' ) ); ?>" placeholder="GTM-XXXXXXX"></td></tr>
                <tr><th scope="row"><label for="jsd-pixel">Meta Pixel ID</label></th><td><input id="jsd-pixel" class="regular-text" name="jsd_store_settings[meta_pixel_id]" value="<?php echo esc_attr( $v( 'meta_pixel_id' ) ); ?>" placeholder="Numeric Pixel ID"></td></tr>
                <tr><th scope="row"><label for="jsd-ads">Google Ads conversion ID</label></th><td><input id="jsd-ads" class="regular-text" name="jsd_store_settings[google_ads_id]" value="<?php echo esc_attr( $v( 'google_ads_id' ) ); ?>" placeholder="AW-XXXXXXXXX"></td></tr>
                <tr><th scope="row"><label for="jsd-ads-label">Google Ads conversion label</label></th><td><input id="jsd-ads-label" class="regular-text" name="jsd_store_settings[google_ads_label]" value="<?php echo esc_attr( $v( 'google_ads_label' ) ); ?>" placeholder="Conversion label"></td></tr>
            </table>

            <h2 class="title">India serviceability &amp; contact</h2>
            <table class="form-table" role="presentation">
                <tr><th scope="row"><label for="jsd-pin-prefixes">Serviceable PIN prefixes</label></th><td><input id="jsd-pin-prefixes" class="regular-text" name="jsd_store_settings[serviceable_pin_prefixes]" value="<?php echo esc_attr( $v( 'serviceable_pin_prefixes' ) ); ?>" placeholder="e.g. 600,601,560 (leave blank for format-only check)"><p class="description">Comma-separated PIN prefixes. Leave blank while courier serviceability is not verified: checkout validates the 6-digit format and notes that serviceability is confirmed before dispatch. Never promise every PIN code without courier data.</p></td></tr>
                <tr><th scope="row"><label for="jsd-wa">WhatsApp number</label></th><td><input id="jsd-wa" class="regular-text" name="jsd_store_settings[whatsapp_number]" value="<?php echo esc_attr( $v( 'whatsapp_number', '917305090651' ) ); ?>" placeholder="919876543210"><p class="description">Country code + number, digits only. Default comes from the verified JSD sales number.</p></td></tr>
                <tr><th scope="row"><label for="jsd-announce">Announcement bar text</label></th><td><input id="jsd-announce" class="regular-text" name="jsd_store_settings[announcement_text]" value="<?php echo esc_attr( $v( 'announcement_text', 'Pan-India shipping with PIN code confirmation' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-announce-note">Announcement bar note</label></th><td><input id="jsd-announce-note" class="large-text" name="jsd_store_settings[announcement_note]" value="<?php echo esc_attr( $v( 'announcement_note', 'Indicative prices from the JSD price list dated 09-05-2026' ) ); ?>"></td></tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}
