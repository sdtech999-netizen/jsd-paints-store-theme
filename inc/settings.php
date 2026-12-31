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
    $input    = is_array( $input ) ? $input : array();

    $clean = $existing;

    $text_fields = array(
        'ga4_id', 'gtm_id', 'meta_pixel_id', 'google_ads_id', 'google_ads_label',
        'serviceable_pin_prefixes', 'whatsapp_number', 'announcement_text', 'announcement_note',
        'announcement_cta_label', 'promo_label', 'promo_title', 'promo_cta_label',
        'phone_primary', 'phone_secondary', 'footer_hours',
        'hero_pill', 'hero_title', 'hero_tag', 'hero_cta_primary_label', 'hero_cta_secondary_label',
        'hero_image_alt', 'hero_product_badge', 'hero_tile_title', 'hero_tile_link_label',
        'hero_tile_image_alt', 'home_categories_title', 'home_purpose_title',
        'home_featured_title', 'home_featured_sub', 'home_premium_title', 'home_premium_sub',
        'delivery_title', 'pdp_delivery_note',
    );
    foreach ( $text_fields as $field ) {
        if ( isset( $input[ $field ] ) ) {
            $value = sanitize_text_field( wp_unslash( $input[ $field ] ) );
            if ( in_array( $field, array( 'ga4_id', 'gtm_id', 'meta_pixel_id', 'google_ads_id', 'google_ads_label' ), true ) ) {
                $value = preg_replace( '/[^A-Za-z0-9_\-]/', '', $value );
            }
            if ( 'serviceable_pin_prefixes' === $field ) {
                $parts = array_filter( array_map( 'trim', explode( ',', $value ) ) );
                $parts = array_filter( $parts, function ( $prefix ) {
                    return preg_match( '/^[1-9][0-9]{0,5}$/', $prefix );
                } );
                $value = implode( ',', $parts );
            }
            if ( 'whatsapp_number' === $field ) {
                $value = preg_replace( '/[^0-9]/', '', $value );
            }
            $clean[ $field ] = $value;
        }
    }

    $textarea_fields = array( 'contact_address', 'footer_note', 'hero_text', 'delivery_text', 'delivery_note', 'faq_price_answer', 'promo_text' );
    foreach ( $textarea_fields as $field ) {
        if ( isset( $input[ $field ] ) ) {
            $clean[ $field ] = sanitize_textarea_field( wp_unslash( $input[ $field ] ) );
        }
    }

    if ( isset( $input['contact_email'] ) ) {
        $clean['contact_email'] = sanitize_email( wp_unslash( $input['contact_email'] ) );
    }

    if ( ! empty( $input['form_submitted'] ) ) {
        foreach ( array( 'announcement_enabled', 'promo_enabled', 'legacy_notice_cleanup' ) as $toggle ) {
            $clean[ $toggle ] = ! empty( $input[ $toggle ] ) ? 1 : 0;
        }
        $dismiss_days = isset( $input['promo_dismiss_days'] ) ? absint( $input['promo_dismiss_days'] ) : 7;
        $clean['promo_dismiss_days'] = max( 1, min( 365, $dismiss_days ) );
    }

    if ( isset( $input['promo_expires'] ) ) {
        $expires = sanitize_text_field( wp_unslash( $input['promo_expires'] ) );
        $valid   = preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $expires, $match ) && checkdate( (int) $match[2], (int) $match[3], (int) $match[1] );
        $clean['promo_expires'] = $valid ? $expires : '';
    }

    $url_fields = array( 'hero_cta_primary_url', 'hero_cta_secondary_url', 'announcement_cta_url', 'promo_cta_url', 'social_instagram', 'social_facebook', 'social_youtube', 'social_linkedin' );
    foreach ( $url_fields as $field ) {
        if ( isset( $input[ $field ] ) ) {
            $value = trim( (string) wp_unslash( $input[ $field ] ) );
            if ( '' !== $value && '#' !== $value[0] && '/' !== $value[0] ) {
                $value = esc_url_raw( $value );
            } else {
                $value = sanitize_text_field( $value );
            }
            $clean[ $field ] = $value;
        }
    }

    foreach ( array( 'hero_image_id', 'hero_product_id', 'hero_tile_image_id' ) as $field ) {
        if ( isset( $input[ $field ] ) ) {
            $clean[ $field ] = absint( $input[ $field ] );
        }
    }
    if ( isset( $input['hero_tile_category_slug'] ) ) {
        $clean['hero_tile_category_slug'] = sanitize_title( wp_unslash( $input['hero_tile_category_slug'] ) );
    }

    return $clean;
}

add_action( 'admin_menu', function () {
    add_options_page( 'JSD Store Settings', 'JSD Store', 'manage_options', 'jsd-store-settings', 'jsd_render_settings_page' );
} );

function jsd_render_media_picker_field( $name, $value, $label, $description = '' ) {
    $id = 'jsd-' . sanitize_key( str_replace( array( '[', ']' ), '-', $name ) );
    ?>
    <div data-jsd-media-field>
        <input id="<?php echo esc_attr( $id ); ?>" type="hidden" name="jsd_store_settings[<?php echo esc_attr( $name ); ?>]" value="<?php echo esc_attr( absint( $value ) ); ?>" data-jsd-media-id>
        <div data-jsd-media-preview>
            <?php if ( absint( $value ) ) : ?>
                <?php echo wp_get_attachment_image( absint( $value ), 'thumbnail', false, array( 'style' => 'max-width:120px;height:auto;border-radius:6px;' ) ); ?>
            <?php endif; ?>
        </div>
        <p style="margin:8px 0 0;">
            <button type="button" class="button" data-jsd-media-pick><?php echo absint( $value ) ? 'Change image' : 'Select image'; ?></button>
            <button type="button" class="button" data-jsd-media-clear>Remove</button>
        </p>
        <?php if ( $description ) : ?><p class="description"><?php echo esc_html( $description ); ?></p><?php endif; ?>
    </div>
    <?php
}

function jsd_render_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $values = get_option( 'jsd_store_settings', array() );
    $values = is_array( $values ) ? $values : array();

    $defaults = jsd_store_setting_defaults();
    $get = function ( $key ) use ( $values, $defaults ) {
        if ( array_key_exists( $key, $values ) ) {
            return $values[ $key ];
        }
        return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
    };

    $razorpay = get_option( 'woocommerce_razorpay_settings', array() );
    $has_rzp_keys = is_array( $razorpay ) && ! empty( $razorpay['key_id'] ) && ! empty( $razorpay['key_secret'] );
    $has_test_keys = $has_rzp_keys && 0 === strpos( (string) $razorpay['key_id'], 'rzp_test_' );

    $products = function_exists( 'wc_get_products' ) ? wc_get_products( array(
        'status' => 'publish',
        'limit'  => -1,
        'orderby' => 'title',
        'order'  => 'ASC',
    ) ) : array();
    $categories = taxonomy_exists( 'product_cat' ) ? get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) ) : array();
    if ( is_wp_error( $categories ) ) {
        $categories = array();
    }
    ?>
    <div class="wrap">
        <h1>JSD Store Settings</h1>
        <p>Manage storefront content, contact details, announcement text and homepage selections. Product prices, stock, SKU, featured images and galleries are managed natively in WooCommerce products.</p>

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

            <input type="hidden" name="jsd_store_settings[form_submitted]" value="1">

            <h2 class="title">Announcement bar</h2>
            <p class="description">Storefront-wide message shown at the top of every page. All text and links come from these settings.</p>
            <table class="form-table" role="presentation">
                <tr><th scope="row">Announcement bar</th><td><label><input type="checkbox" name="jsd_store_settings[announcement_enabled]" value="1" <?php checked( (int) $get( 'announcement_enabled' ), 1 ); ?>> Show the announcement bar</label></td></tr>
                <tr><th scope="row"><label for="jsd-announce">Announcement bar text</label></th><td><input id="jsd-announce" class="large-text" name="jsd_store_settings[announcement_text]" value="<?php echo esc_attr( $get( 'announcement_text' ) ); ?>"><p class="description">Main message shown in the storefront header bar.</p></td></tr>
                <tr><th scope="row"><label for="jsd-announce-note">Announcement bar note</label></th><td><input id="jsd-announce-note" class="large-text" name="jsd_store_settings[announcement_note]" value="<?php echo esc_attr( $get( 'announcement_note' ) ); ?>"><p class="description">Optional second line or supporting note shown beside the announcement text.</p></td></tr>
                <tr><th scope="row"><label for="jsd-announce-cta-label">Announcement link label</label></th><td><input id="jsd-announce-cta-label" class="regular-text" name="jsd_store_settings[announcement_cta_label]" value="<?php echo esc_attr( $get( 'announcement_cta_label' ) ); ?>" placeholder="e.g. Call us"><p class="description">Optional short link shown at the end of the announcement message.</p></td></tr>
                <tr><th scope="row"><label for="jsd-announce-cta-url">Announcement link URL</label></th><td><input id="jsd-announce-cta-url" class="large-text" name="jsd_store_settings[announcement_cta_url]" value="<?php echo esc_attr( $get( 'announcement_cta_url' ) ); ?>" placeholder="e.g. tel:+917305090651 or /contact/"><p class="description">Supports a page path, full URL, <code>tel:</code> or <code>mailto:</code> link. Required when a link label is set.</p></td></tr>
            </table>

            <h2 class="title">Promo panel (bottom-left)</h2>
            <p class="description">Optional dismissible slide-in card shown once per visitor. Leave disabled or blank to hide it completely.</p>
            <table class="form-table" role="presentation">
                <tr><th scope="row">Promo panel</th><td><label><input type="checkbox" name="jsd_store_settings[promo_enabled]" value="1" <?php checked( (int) $get( 'promo_enabled' ), 1 ); ?>> Show the promo panel</label></td></tr>
                <tr><th scope="row"><label for="jsd-promo-label">Eyebrow label</label></th><td><input id="jsd-promo-label" class="regular-text" name="jsd_store_settings[promo_label]" value="<?php echo esc_attr( $get( 'promo_label' ) ); ?>" placeholder="e.g. Store update"><p class="description">Optional small uppercase label above the promo title.</p></td></tr>
                <tr><th scope="row"><label for="jsd-promo-title">Promo title</label></th><td><input id="jsd-promo-title" class="large-text" name="jsd_store_settings[promo_title]" value="<?php echo esc_attr( $get( 'promo_title' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-promo-text">Promo message</label></th><td><textarea id="jsd-promo-text" class="large-text" rows="2" name="jsd_store_settings[promo_text]"><?php echo esc_textarea( $get( 'promo_text' ) ); ?></textarea></td></tr>
                <tr><th scope="row"><label for="jsd-promo-cta-label">Button label</label></th><td><input id="jsd-promo-cta-label" class="regular-text" name="jsd_store_settings[promo_cta_label]" value="<?php echo esc_attr( $get( 'promo_cta_label' ) ); ?>" placeholder="e.g. Shop now"></td></tr>
                <tr><th scope="row"><label for="jsd-promo-cta-url">Button URL</label></th><td><input id="jsd-promo-cta-url" class="large-text" name="jsd_store_settings[promo_cta_url]" value="<?php echo esc_attr( $get( 'promo_cta_url' ) ); ?>" placeholder="e.g. /shop/"><p class="description">Required when a button label is set.</p></td></tr>
                <tr><th scope="row"><label for="jsd-promo-expires">Expiry date</label></th><td><input id="jsd-promo-expires" type="date" name="jsd_store_settings[promo_expires]" value="<?php echo esc_attr( $get( 'promo_expires' ) ); ?>"><p class="description">Optional. The promo panel stops showing after this date (site timezone).</p></td></tr>
                <tr><th scope="row"><label for="jsd-promo-dismiss-days">Remember dismissal for</label></th><td><input id="jsd-promo-dismiss-days" type="number" min="1" max="365" step="1" class="small-text" name="jsd_store_settings[promo_dismiss_days]" value="<?php echo esc_attr( max( 1, min( 365, (int) $get( 'promo_dismiss_days' ) ) ) ); ?>"> day(s)<p class="description">How long a visitor who closes the panel will not see it again.</p></td></tr>
                <tr><th scope="row">Legacy notification plugins</th><td><label><input type="checkbox" name="jsd_store_settings[legacy_notice_cleanup]" value="1" <?php checked( (int) $get( 'legacy_notice_cleanup' ), 1 ); ?>> Suppress frontend output from WPFront Notification Bar and Popup Maker</label><p class="description">Recommended. The theme announcement bar and promo panel replace those plugin bars so old hardcoded messages do not appear. Uncheck only if you intentionally use those plugins elsewhere on the storefront.</p></td></tr>
            </table>

            <h2 class="title">Shop by purpose / homepage</h2>
            <p class="description">The Bestsellers section shows products marked <strong>Featured</strong> in WooCommerce. Premium picks shows products whose <strong>Product badge / range</strong> is set to Premium. Category and purpose imagery uses each category's native WooCommerce image (Products &rarr; Categories).</p>
            <table class="form-table" role="presentation">
                <tr><th scope="row"><label for="jsd-hero-pill">Hero pill label</label></th><td><input id="jsd-hero-pill" class="regular-text" name="jsd_store_settings[hero_pill]" value="<?php echo esc_attr( $get( 'hero_pill' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-hero-title">Hero heading</label></th><td><input id="jsd-hero-title" class="large-text" name="jsd_store_settings[hero_title]" value="<?php echo esc_attr( $get( 'hero_title' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-hero-text">Hero description</label></th><td><textarea id="jsd-hero-text" class="large-text" rows="3" name="jsd_store_settings[hero_text]"><?php echo esc_textarea( $get( 'hero_text' ) ); ?></textarea></td></tr>
                <tr><th scope="row"><label for="jsd-hero-cta1">Primary CTA label</label></th><td><input id="jsd-hero-cta1" class="regular-text" name="jsd_store_settings[hero_cta_primary_label]" value="<?php echo esc_attr( $get( 'hero_cta_primary_label' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-hero-cta1-url">Primary CTA URL</label></th><td><input id="jsd-hero-cta1-url" class="large-text" name="jsd_store_settings[hero_cta_primary_url]" value="<?php echo esc_attr( $get( 'hero_cta_primary_url' ) ); ?>" placeholder="Leave blank for shop page"><p class="description">Leave blank to use the WooCommerce shop URL. You can also use a relative path or #anchor.</p></td></tr>
                <tr><th scope="row"><label for="jsd-hero-cta2">Secondary CTA label</label></th><td><input id="jsd-hero-cta2" class="regular-text" name="jsd_store_settings[hero_cta_secondary_label]" value="<?php echo esc_attr( $get( 'hero_cta_secondary_label' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-hero-cta2-url">Secondary CTA URL</label></th><td><input id="jsd-hero-cta2-url" class="large-text" name="jsd_store_settings[hero_cta_secondary_url]" value="<?php echo esc_attr( $get( 'hero_cta_secondary_url' ) ); ?>"></td></tr>
                <tr><th scope="row"><label>Hero banner image</label></th><td><?php jsd_render_media_picker_field( 'hero_image_id', $get( 'hero_image_id' ), '', 'Main homepage banner image.' ); ?></td></tr>
                <tr><th scope="row"><label for="jsd-hero-image-alt">Hero image alt text</label></th><td><input id="jsd-hero-image-alt" class="large-text" name="jsd_store_settings[hero_image_alt]" value="<?php echo esc_attr( $get( 'hero_image_alt' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-hero-tag">Hero image tag</label></th><td><input id="jsd-hero-tag" class="regular-text" name="jsd_store_settings[hero_tag]" value="<?php echo esc_attr( $get( 'hero_tag' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-hero-product">Hero product card</label></th><td>
                    <select id="jsd-hero-product" name="jsd_store_settings[hero_product_id]">
                        <option value="0" <?php selected( (int) $get( 'hero_product_id' ), 0 ); ?>>Automatic (first featured product)</option>
                        <?php foreach ( $products as $product ) : ?>
                            <option value="<?php echo esc_attr( $product->get_id() ); ?>" <?php selected( (int) $get( 'hero_product_id' ), (int) $product->get_id() ); ?>><?php echo esc_html( $product->get_name() ); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="description">Choose the product shown in the hero card. Price and image come from WooCommerce.</p>
                </td></tr>
                <tr><th scope="row"><label for="jsd-hero-product-badge">Hero product badge</label></th><td><input id="jsd-hero-product-badge" class="regular-text" name="jsd_store_settings[hero_product_badge]" value="<?php echo esc_attr( $get( 'hero_product_badge' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-hero-tile-title">Hero tile heading</label></th><td><input id="jsd-hero-tile-title" class="regular-text" name="jsd_store_settings[hero_tile_title]" value="<?php echo esc_attr( $get( 'hero_tile_title' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-hero-tile-link">Hero tile link label</label></th><td><input id="jsd-hero-tile-link" class="regular-text" name="jsd_store_settings[hero_tile_link_label]" value="<?php echo esc_attr( $get( 'hero_tile_link_label' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-hero-tile-cat">Hero tile category</label></th><td>
                    <select id="jsd-hero-tile-cat" name="jsd_store_settings[hero_tile_category_slug]">
                        <?php foreach ( $categories as $category ) : ?>
                            <option value="<?php echo esc_attr( $category->slug ); ?>" <?php selected( $get( 'hero_tile_category_slug' ), $category->slug ); ?>><?php echo esc_html( $category->name ); ?></option>
                        <?php endforeach; ?>
                    </select>
                </td></tr>
                <tr><th scope="row"><label>Hero tile image</label></th><td><?php jsd_render_media_picker_field( 'hero_tile_image_id', $get( 'hero_tile_image_id' ), '', 'Optional image for the small hero tile.' ); ?></td></tr>
                <tr><th scope="row"><label for="jsd-hero-tile-alt">Hero tile image alt text</label></th><td><input id="jsd-hero-tile-alt" class="large-text" name="jsd_store_settings[hero_tile_image_alt]" value="<?php echo esc_attr( $get( 'hero_tile_image_alt' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-home-categories-title">Category section heading</label></th><td><input id="jsd-home-categories-title" class="large-text" name="jsd_store_settings[home_categories_title]" value="<?php echo esc_attr( $get( 'home_categories_title' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-home-purpose-title">Purpose section heading</label></th><td><input id="jsd-home-purpose-title" class="large-text" name="jsd_store_settings[home_purpose_title]" value="<?php echo esc_attr( $get( 'home_purpose_title' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-home-featured-title">Featured section heading</label></th><td><input id="jsd-home-featured-title" class="large-text" name="jsd_store_settings[home_featured_title]" value="<?php echo esc_attr( $get( 'home_featured_title' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-home-featured-sub">Featured section subheading</label></th><td><input id="jsd-home-featured-sub" class="large-text" name="jsd_store_settings[home_featured_sub]" value="<?php echo esc_attr( $get( 'home_featured_sub' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-home-premium-title">Premium section heading</label></th><td><input id="jsd-home-premium-title" class="large-text" name="jsd_store_settings[home_premium_title]" value="<?php echo esc_attr( $get( 'home_premium_title' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-home-premium-sub">Premium section subheading</label></th><td><input id="jsd-home-premium-sub" class="large-text" name="jsd_store_settings[home_premium_sub]" value="<?php echo esc_attr( $get( 'home_premium_sub' ) ); ?>"></td></tr>
            </table>

            <h2 class="title">Delivery &amp; pricing FAQ</h2>
            <table class="form-table" role="presentation">
                <tr><th scope="row"><label for="jsd-delivery-title">Delivery section heading</label></th><td><input id="jsd-delivery-title" class="large-text" name="jsd_store_settings[delivery_title]" value="<?php echo esc_attr( $get( 'delivery_title' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-delivery-text">Delivery section text</label></th><td><textarea id="jsd-delivery-text" class="large-text" rows="3" name="jsd_store_settings[delivery_text]"><?php echo esc_textarea( $get( 'delivery_text' ) ); ?></textarea></td></tr>
                <tr><th scope="row"><label for="jsd-delivery-note">Delivery fine print</label></th><td><textarea id="jsd-delivery-note" class="large-text" rows="2" name="jsd_store_settings[delivery_note]"><?php echo esc_textarea( $get( 'delivery_note' ) ); ?></textarea></td></tr>
                <tr><th scope="row"><label for="jsd-pdp-delivery-note">Product page delivery note</label></th><td><textarea id="jsd-pdp-delivery-note" class="large-text" rows="2" name="jsd_store_settings[pdp_delivery_note]"><?php echo esc_textarea( $get( 'pdp_delivery_note' ) ); ?></textarea></td></tr>
                <tr><th scope="row"><label for="jsd-faq-price">Pricing FAQ answer</label></th><td><textarea id="jsd-faq-price" class="large-text" rows="3" name="jsd_store_settings[faq_price_answer]"><?php echo esc_textarea( $get( 'faq_price_answer' ) ); ?></textarea></td></tr>
            </table>

            <h2 class="title">Contact &amp; footer</h2>
            <table class="form-table" role="presentation">
                <tr><th scope="row"><label for="jsd-wa">WhatsApp number</label></th><td><input id="jsd-wa" class="regular-text" name="jsd_store_settings[whatsapp_number]" value="<?php echo esc_attr( $get( 'whatsapp_number' ) ); ?>" placeholder="919876543210"><p class="description">Country code + number, digits only.</p></td></tr>
                <tr><th scope="row"><label for="jsd-phone-primary">Primary phone</label></th><td><input id="jsd-phone-primary" class="regular-text" name="jsd_store_settings[phone_primary]" value="<?php echo esc_attr( $get( 'phone_primary' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-phone-secondary">Secondary phone</label></th><td><input id="jsd-phone-secondary" class="regular-text" name="jsd_store_settings[phone_secondary]" value="<?php echo esc_attr( $get( 'phone_secondary' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-contact-email">Contact email</label></th><td><input id="jsd-contact-email" class="regular-text" type="email" name="jsd_store_settings[contact_email]" value="<?php echo esc_attr( $get( 'contact_email' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-contact-address">Footer legal address</label></th><td><textarea id="jsd-contact-address" class="large-text" rows="3" name="jsd_store_settings[contact_address]"><?php echo esc_textarea( $get( 'contact_address' ) ); ?></textarea></td></tr>
                <tr><th scope="row"><label for="jsd-footer-note">Footer brand note</label></th><td><textarea id="jsd-footer-note" class="large-text" rows="3" name="jsd_store_settings[footer_note]"><?php echo esc_textarea( $get( 'footer_note' ) ); ?></textarea></td></tr>
                <tr><th scope="row"><label for="jsd-footer-hours">Footer hours / note</label></th><td><textarea id="jsd-footer-hours" class="large-text" rows="2" name="jsd_store_settings[footer_hours]"><?php echo esc_textarea( $get( 'footer_hours' ) ); ?></textarea></td></tr>
                <tr><th scope="row"><label for="jsd-social-instagram">Instagram URL</label></th><td><input id="jsd-social-instagram" class="large-text" name="jsd_store_settings[social_instagram]" value="<?php echo esc_attr( $get( 'social_instagram' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-social-facebook">Facebook URL</label></th><td><input id="jsd-social-facebook" class="large-text" name="jsd_store_settings[social_facebook]" value="<?php echo esc_attr( $get( 'social_facebook' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-social-youtube">YouTube URL</label></th><td><input id="jsd-social-youtube" class="large-text" name="jsd_store_settings[social_youtube]" value="<?php echo esc_attr( $get( 'social_youtube' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-social-linkedin">LinkedIn URL</label></th><td><input id="jsd-social-linkedin" class="large-text" name="jsd_store_settings[social_linkedin]" value="<?php echo esc_attr( $get( 'social_linkedin' ) ); ?>"></td></tr>
                <tr><th scope="row"><label for="jsd-pin-prefixes">Serviceable PIN prefixes</label></th><td><input id="jsd-pin-prefixes" class="regular-text" name="jsd_store_settings[serviceable_pin_prefixes]" value="<?php echo esc_attr( $get( 'serviceable_pin_prefixes' ) ); ?>" placeholder="e.g. 600,601,560 (leave blank for format-only check)"><p class="description">Comma-separated PIN prefixes. Leave blank while courier serviceability is not verified.</p></td></tr>
            </table>

            <h2 class="title">Tracking &amp; analytics</h2>
            <table class="form-table" role="presentation">
                <tr><th scope="row"><label for="jsd-ga4">GA4 measurement ID</label></th><td><input id="jsd-ga4" class="regular-text" name="jsd_store_settings[ga4_id]" value="<?php echo esc_attr( $get( 'ga4_id' ) ); ?>" placeholder="G-XXXXXXXXXX"><p class="description">Leave blank if not available. No fabricated IDs are installed.</p></td></tr>
                <tr><th scope="row"><label for="jsd-gtm">Google Tag Manager ID</label></th><td><input id="jsd-gtm" class="regular-text" name="jsd_store_settings[gtm_id]" value="<?php echo esc_attr( $get( 'gtm_id' ) ); ?>" placeholder="GTM-XXXXXXX"></td></tr>
                <tr><th scope="row"><label for="jsd-pixel">Meta Pixel ID</label></th><td><input id="jsd-pixel" class="regular-text" name="jsd_store_settings[meta_pixel_id]" value="<?php echo esc_attr( $get( 'meta_pixel_id' ) ); ?>" placeholder="Numeric Pixel ID"></td></tr>
                <tr><th scope="row"><label for="jsd-ads">Google Ads conversion ID</label></th><td><input id="jsd-ads" class="regular-text" name="jsd_store_settings[google_ads_id]" value="<?php echo esc_attr( $get( 'google_ads_id' ) ); ?>" placeholder="AW-XXXXXXXXX"></td></tr>
                <tr><th scope="row"><label for="jsd-ads-label">Google Ads conversion label</label></th><td><input id="jsd-ads-label" class="regular-text" name="jsd_store_settings[google_ads_label]" value="<?php echo esc_attr( $get( 'google_ads_label' ) ); ?>" placeholder="Conversion label"></td></tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}

add_action( 'admin_enqueue_scripts', function ( $hook ) {
    $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
    $is_settings = ( 'settings_page_jsd-store-settings' === $hook );
    $is_product  = $screen && 'product' === $screen->post_type && in_array( $screen->base, array( 'post', 'post-new' ), true );
    if ( $is_settings || $is_product ) {
        wp_enqueue_media();
    }
} );

add_action( 'admin_footer', function () {
    $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
    $is_settings = $screen && 'settings_page_jsd-store-settings' === $screen->id;
    $is_product  = $screen && 'product' === $screen->post_type && in_array( $screen->base, array( 'post', 'post-new' ), true );
    if ( ! $is_settings && ! $is_product ) {
        return;
    }
    ?>
    <script>
    jQuery(function ($) {
        $(document).on('click', '[data-jsd-media-pick]', function (event) {
            event.preventDefault();
            var field = $(this).closest('[data-jsd-media-field]');
            var input = field.find('[data-jsd-media-id]');
            var preview = field.find('[data-jsd-media-preview]');
            var frame = wp.media({
                title: 'Select image',
                button: { text: 'Use this image' },
                multiple: false,
                library: { type: 'image' }
            });
            frame.on('select', function () {
                var attachment = frame.state().get('selection').first().toJSON();
                input.val(attachment.id).trigger('change');
                var url = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
                preview.html('<img src="' + url + '" style="max-width:120px;height:auto;border-radius:6px;" alt="">');
            });
            frame.open();
        });
        $(document).on('click', '[data-jsd-media-clear]', function (event) {
            event.preventDefault();
            var field = $(this).closest('[data-jsd-media-field]');
            field.find('[data-jsd-media-id]').val('0').trigger('change');
            field.find('[data-jsd-media-preview]').empty();
        });
    });
    </script>
    <?php
} );
