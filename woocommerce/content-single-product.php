<?php
defined( 'ABSPATH' ) || exit;
global $product;
if ( ! is_object( $product ) || ! ( $product instanceof WC_Product ) ) {
    $product = wc_get_product( get_the_ID() );
}
if ( ! $product ) {
    return;
}

do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
    echo get_the_password_form();
    return;
}

$product_id   = $product->get_id();
$terms        = get_the_terms( $product_id, 'product_cat' );
$term         = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
$category_name = $term ? $term->name : '';
$category_link = $term ? get_term_link( $term ) : '';
$range        = $product->get_meta( '_jsd_range', true );
$on_request   = jsd_is_price_on_request( $product );
$range_labels = array(
    'premium' => 'Premium',
    'economy' => 'Economy',
    'enquire' => 'Enquiry',
);
$range_label  = isset( $range_labels[ $range ] ) ? $range_labels[ $range ] : '';
if ( '' === $range_label && $on_request ) {
    $range_label = 'Enquiry';
}
$packs        = jsd_pack_sizes( $product );
$options      = jsd_product_pack_options( $product );
$is_variable  = $product->is_type( 'variable' );
$is_variable_multi = $is_variable && count( $options ) > 1;
$default      = null;
$default_index = -1;
if ( $options && ! $is_variable_multi && ! $on_request ) {
    $default       = $options[0];
    $default_index = 0;
}
$pack_image_id = absint( $product->get_meta( '_jsd_pack_image_id', true ) );
$application  = $product->get_meta( '_jsd_application', true );
$benefits_raw = $product->get_meta( '_jsd_benefits', true );
$benefits     = is_array( $benefits_raw ) ? $benefits_raw : array_filter( array_map( 'trim', explode( "\n", (string) $benefits_raw ) ) );
$suitability  = $product->get_meta( '_jsd_suitability', true );
$finish       = $product->get_meta( '_jsd_finish', true );
$product_type = $product->get_meta( '_jsd_type', true );
$stock_note   = $product->get_meta( '_jsd_stock_note', true );
$warranty     = $product->get_meta( '_jsd_warranty', true );
$price_note   = $product->get_meta( '_jsd_price_note', true );
$summary      = $product->get_short_description();
if ( ! $summary ) {
    $summary = wp_trim_words( wp_strip_all_tags( $product->get_description() ), 42, '…' );
}
$desc_raw = $product->get_description();
$desc_clean = $desc_raw ? trim( preg_replace( '/\s*Application:.*$/s', '', $desc_raw ) ) : '';
if ( ! $desc_clean ) {
    $desc_clean = $summary;
}
$rating = jsd_product_rating_html( $product );
$any_in_stock = false;
foreach ( $options as $option ) {
    if ( ! empty( $option['in_stock'] ) ) {
        $any_in_stock = true;
        break;
    }
}
$in_stock = $default ? ! empty( $default['in_stock'] ) : ( $any_in_stock || $product->is_in_stock() );
if ( $on_request ) {
    $in_stock = $product->is_in_stock();
}
$default_has_price = $default ? ! empty( $default['has_price'] ) : false;
$can_add = $default && $default_has_price && $in_stock && ! empty( $default['purchasable'] );
$initial_price_html = $default ? $default['price_html'] : jsd_product_price_html( $product );
$initial_stock_text = $in_stock ? 'In stock' : 'Out of stock';
$initial_stock_class = $in_stock ? 'is-instock' : 'is-out';
if ( ! $default ) {
    $add_label = 'Select a pack';
} elseif ( ! $default_has_price ) {
    $add_label = 'Price on request';
} elseif ( ! $in_stock ) {
    $add_label = 'Out of stock';
} else {
    $add_label = 'Add to Cart';
}
$wa_message = 'Hello JSD Paints, I would like to enquire about ' . $product->get_name() . '.' . ( $packs ? ' Available packs: ' . implode( ', ', $packs ) . '.' : '' ) . ' Please share current pricing and availability.';

$main_image_id = absint( $product->get_image_id() );
$gallery_items = array();
if ( $main_image_id ) {
    $gallery_items[] = array(
        'id'   => $main_image_id,
        'type' => 'main',
        'fit'  => jsd_attachment_fit( $main_image_id, $product ),
        'alt'  => $product->get_name(),
    );
}
$seen_image_ids = $main_image_id ? array( $main_image_id ) : array();
foreach ( $product->get_gallery_image_ids() as $gid ) {
    $gid = absint( $gid );
    if ( ! $gid || in_array( $gid, $seen_image_ids, true ) ) {
        continue;
    }
    $seen_image_ids[] = $gid;
    $gallery_items[] = array(
        'id'   => $gid,
        'type' => 'gallery',
        'fit'  => jsd_attachment_fit( $gid, $product ),
        'alt'  => $product->get_name(),
    );
}
$pack_overlay_id = ( $pack_image_id && $pack_image_id !== $main_image_id && ! in_array( $pack_image_id, $seen_image_ids, true ) ) ? $pack_image_id : 0;

$related_ids = function_exists( 'wc_get_related_products' ) ? wc_get_related_products( $product_id, 4 ) : array();
$related_products = array();
foreach ( $related_ids as $rid ) {
    $rp = wc_get_product( $rid );
    if ( $rp ) {
        $related_products[] = $rp;
    }
}

$upsell_products = array();
foreach ( $product->get_upsell_ids() as $uid ) {
    $uid = absint( $uid );
    if ( ! $uid || $uid === $product_id ) {
        continue;
    }
    $up = wc_get_product( $uid );
    if ( $up ) {
        $upsell_products[] = $up;
    }
    if ( count( $upsell_products ) >= 4 ) {
        break;
    }
}
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'jsd-single-product', $product ); ?>>
    <div class="container">
        <nav class="breadcrumb pdp-breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Shop</a><span aria-hidden="true">/</span>
            <?php if ( $category_name && $category_link && ! is_wp_error( $category_link ) ) : ?>
                <a href="<?php echo esc_url( $category_link ); ?>"><?php echo esc_html( $category_name ); ?></a><span aria-hidden="true">/</span>
            <?php endif; ?>
            <span aria-current="page"><?php the_title(); ?></span>
        </nav>

        <div class="pdp-layout">
            <div class="pdp-gallery" data-gallery data-gallery-main-id="<?php echo esc_attr( $main_image_id ); ?>">
                <div class="pdp-gallery__main">
                    <?php if ( $gallery_items ) : ?>
                        <?php foreach ( $gallery_items as $index => $item ) :
                            $slide_attrs = array(
                                'alt'      => $item['alt'],
                                'loading'  => 0 === $index ? 'eager' : 'lazy',
                                'decoding' => 'async',
                                'sizes'    => '(max-width: 960px) 100vw, 620px',
                            );
                            if ( 0 === $index ) {
                                $slide_attrs['fetchpriority'] = 'high';
                            }
                        ?>
                            <div class="pdp-gallery__slide pdp-gallery__slide--<?php echo esc_attr( $item['fit'] ); ?><?php echo 0 === $index ? ' is-active' : ''; ?>" data-gallery-slide="<?php echo esc_attr( $index ); ?>" data-image-id="<?php echo esc_attr( $item['id'] ); ?>" data-image-type="<?php echo esc_attr( $item['type'] ); ?>">
                                <?php echo wp_get_attachment_image( $item['id'], 'large', false, $slide_attrs ); ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <div class="pdp-gallery__slide pdp-gallery__slide--contain is-active" data-gallery-slide="0">
                            <?php echo jsd_product_placeholder_html(); ?>
                        </div>
                    <?php endif; ?>
                    <div class="pdp-gallery__slide pdp-gallery__slide--contain pdp-gallery__slide--variation" data-gallery-variation-slide>
                        <img alt="" decoding="async" data-variation-image>
                    </div>
                    <?php if ( $pack_overlay_id ) : ?>
                        <span class="pdp-gallery__pack-overlay" title="JSD pack shot">
                            <?php echo wp_get_attachment_image( $pack_overlay_id, 'thumbnail', false, array( 'alt' => $product->get_name() . ' packaging', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                        </span>
                    <?php endif; ?>
                </div>
                <?php if ( count( $gallery_items ) > 1 ) : ?>
                    <div class="pdp-gallery__thumbs" role="group" aria-label="Product images">
                        <?php foreach ( $gallery_items as $index => $item ) : ?>
                            <button type="button" class="pdp-gallery__thumb<?php echo 0 === $index ? ' is-active' : ''; ?>" data-gallery-thumb="<?php echo esc_attr( $index ); ?>" aria-label="Show image <?php echo esc_attr( $index + 1 ); ?>">
                                <?php echo wp_get_attachment_image( $item['id'], 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="pdp-summary">
                <div class="pdp-summary__meta">
                    <?php if ( $category_name && $category_link && ! is_wp_error( $category_link ) ) : ?>
                        <a class="pdp-cat" href="<?php echo esc_url( $category_link ); ?>"><?php echo esc_html( $category_name ); ?></a>
                    <?php endif; ?>
                    <?php if ( '' !== $range_label ) : ?>
                        <span class="badge badge--<?php echo esc_attr( $range ? $range : 'enquire' ); ?>"><?php echo esc_html( $range_label ); ?></span>
                    <?php endif; ?>
                    <?php echo $rating; ?>
                </div>

                <h1 class="product_title entry-title pdp-title"><?php the_title(); ?></h1>
                <?php if ( $summary ) : ?><p class="pdp-lead"><?php echo esc_html( $summary ); ?></p><?php endif; ?>

                <div class="pdp-buybox">
                    <div class="pdp-price-row">
                        <span class="pdp-price" data-pdp-price data-initial-price-html="<?php echo esc_attr( $initial_price_html ); ?>"><?php echo wp_kses_post( $initial_price_html ); ?></span>
                        <span class="pdp-stock <?php echo esc_attr( $initial_stock_class ); ?>" data-pdp-stock data-initial-text="<?php echo esc_attr( $initial_stock_text ); ?>" data-initial-class="<?php echo esc_attr( $initial_stock_class ); ?>"><?php echo esc_html( $initial_stock_text ); ?></span>
                    </div>

                    <?php if ( $on_request ) : ?>
                        <?php if ( $packs ) : ?>
                            <div class="pdp-pack-block">
                                <span class="pdp-label">Available pack sizes</span>
                                <div class="pdp-packs">
                                    <?php foreach ( $packs as $pack ) : ?><span class="pack-chip"><?php echo esc_html( $pack ); ?></span><?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        <p class="pdp-enquiry-note">Current pricing and availability are confirmed on enquiry. Pack options are shown above.</p>
                        <div class="pdp-actions">
                            <a class="btn btn--primary btn--lg" href="<?php echo esc_url( jsd_whatsapp_link( $wa_message ) ); ?>" target="_blank" rel="noopener">Enquire on WhatsApp</a>
                            <a class="btn btn--ghost btn--lg" href="<?php echo esc_url( jsd_phone_href( jsd_phone_primary() ) ); ?>">Call JSD</a>
                        </div>
                    <?php else : ?>
                        <?php if ( $options ) : ?>
                            <div class="pdp-pack-block">
                                <div class="pdp-pack-head">
                                    <span class="pdp-label">Pack size</span>
                                    <?php if ( $product->is_type( 'variable' ) && count( $options ) > 1 ) : ?>
                                        <button type="button" class="pdp-pack-reset" data-pdp-pack-reset hidden>Reset selection</button>
                                    <?php endif; ?>
                                </div>
                                <div class="pdp-packs" role="group" aria-label="Choose pack size">
                                    <?php foreach ( $options as $index => $option ) : ?>
                                        <button type="button"
                                            class="pack-option<?php echo $default_index === $index ? ' is-active' : ''; ?><?php echo empty( $option['in_stock'] ) ? ' is-oos' : ''; ?><?php echo empty( $option['has_price'] ) ? ' is-unpriced' : ''; ?>"
                                            data-pdp-pack
                                            data-variation="<?php echo esc_attr( $option['id'] ); ?>"
                                            data-pack="<?php echo esc_attr( $option['pack'] ); ?>"
                                            data-price="<?php echo esc_attr( $option['price_text'] ); ?>"
                                            data-price-html="<?php echo esc_attr( $option['price_html'] ); ?>"
                                            data-has-price="<?php echo ! empty( $option['has_price'] ) ? '1' : '0'; ?>"
                                            data-in-stock="<?php echo ! empty( $option['in_stock'] ) ? '1' : '0'; ?>"
                                            data-purchasable="<?php echo ! empty( $option['purchasable'] ) ? '1' : '0'; ?>"
                                            data-attr-key="<?php echo esc_attr( $option['attr_key'] ); ?>"
                                            data-attr-value="<?php echo esc_attr( $option['pack'] ); ?>"
                                            data-variation-image="<?php echo esc_url( $option['image_url'] ); ?>"
                                            data-variation-srcset="<?php echo esc_attr( $option['image_srcset'] ); ?>"
                                            data-variation-fit="<?php echo esc_attr( $option['image_fit'] ); ?>"
                                            data-variation-image-id="<?php echo esc_attr( $option['image_id'] ); ?>"
                                            aria-pressed="<?php echo $default_index === $index ? 'true' : 'false'; ?>">
                                            <strong><?php echo esc_html( $option['pack'] ); ?></strong>
                                            <span><?php echo esc_html( $option['price_text'] ); ?></span>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <form class="cart pdp-cart-form" method="post" action="<?php echo esc_url( get_permalink( $product_id ) ); ?>" data-pdp-form data-product-id="<?php echo esc_attr( $product_id ); ?>" data-variable="<?php echo $is_variable ? '1' : '0'; ?>">
                            <input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $product_id ); ?>">
                            <input type="hidden" name="variation_id" value="<?php echo $is_variable && $default ? esc_attr( $default['id'] ) : ''; ?>" data-variation-input>
                            <?php if ( $default && ! empty( $default['attrs'] ) ) : ?>
                                <?php foreach ( $default['attrs'] as $attr_key => $attr_val ) : ?>
                                    <input type="hidden" name="attribute_<?php echo esc_attr( $attr_key ); ?>" value="<?php echo esc_attr( $attr_val ); ?>" data-attr-input>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <div class="pdp-qty-row">
                                <span class="pdp-label">Quantity</span>
                                <div class="qty" data-qty>
                                    <button type="button" data-qty-minus aria-label="Decrease quantity">&minus;</button>
                                    <label class="sr-only" for="pdp-qty">Quantity</label>
                                    <input id="pdp-qty" type="number" name="quantity" value="1" min="1" max="99" step="1" inputmode="numeric" data-qty-input>
                                    <button type="button" data-qty-plus aria-label="Increase quantity">+</button>
                                </div>
                            </div>

                            <div class="pdp-actions">
                                <button type="submit" class="btn btn--primary btn--lg single_add_to_cart_button" data-pdp-add <?php disabled( ! $can_add ); ?>>
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14l1.2 13H3.8L5 7Z"/><path d="M9 7V5.5a3 3 0 0 1 6 0V7"/></svg>
                                    <span data-add-label><?php echo esc_html( $add_label ); ?></span>
                                </button>
                                <button type="submit" class="btn btn--sun btn--lg jsd-buy-now" name="jsd_buy_now" value="1" data-pdp-buy <?php disabled( ! $can_add ); ?>>Buy Now</button>
                            </div>
                            <p class="pdp-oos" data-pdp-oos hidden>This pack is currently out of stock. Choose another pack size.</p>
                            <p class="pdp-oos" data-pdp-unavailable hidden>This pack does not have a price configured. Choose another pack size or enquire for pricing.</p>
                        </form>
                    <?php endif; ?>
                </div>

                <div class="pdp-delivery">
                    <div class="pdp-delivery__head">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        <strong>Check delivery to your PIN code</strong>
                    </div>
                    <form class="pin-form pin-form--pdp" data-pin-form novalidate>
                        <label class="sr-only" for="pdp-pin">PIN code</label>
                        <input id="pdp-pin" type="text" inputmode="numeric" maxlength="6" placeholder="Enter 6-digit PIN code" autocomplete="postal-code">
                        <button class="btn btn--primary" type="submit">Check PIN</button>
                    </form>
                    <p class="pin-message" data-pin-message aria-live="polite"></p>
                    <p class="pdp-delivery__note"><?php echo esc_html( jsd_get_option( 'pdp_delivery_note' ) ); ?></p>
                </div>

                <ul class="pdp-trust">
                    <li>Authentic JSD Paints product</li>
                    <li>Availability confirmed before dispatch</li>
                    <li>Secure UPI, card and net banking checkout</li>
                    <li>GST and freight confirmed before dispatch</li>
                </ul>
            </div>
        </div>

        <div class="pdp-details">
            <section class="pdp-detail-card">
                <h2>Product description</h2>
                <?php if ( $desc_clean ) : ?>
                    <?php echo wp_kses_post( wpautop( $desc_clean ) ); ?>
                <?php else : ?>
                    <p>Product details are being updated. Contact the JSD team for more information.</p>
                <?php endif; ?>
                <?php if ( $benefits ) : ?>
                    <h3>Key benefits</h3>
                    <ul class="check-list">
                        <?php foreach ( $benefits as $benefit ) : ?><li><?php echo esc_html( $benefit ); ?></li><?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>

            <section class="pdp-detail-card">
                <h2>Application details</h2>
                <?php if ( $application ) : ?>
                    <div class="detail-row"><span>Where it is used</span><p><?php echo esc_html( $application ); ?></p></div>
                <?php endif; ?>
                <?php if ( $suitability ) : ?>
                    <div class="detail-row"><span>Suitable for</span><p><?php echo esc_html( $suitability ); ?></p></div>
                <?php endif; ?>
                <?php if ( $finish ) : ?>
                    <div class="detail-row"><span>Finish</span><p><?php echo esc_html( $finish ); ?></p></div>
                <?php endif; ?>
                <?php if ( $packs ) : ?>
                    <div class="detail-row"><span>Pack sizes</span><p><?php echo esc_html( implode( ', ', $packs ) ); ?></p></div>
                <?php endif; ?>
                <div class="detail-help">
                    <p>Not sure which product or pack is right for your surface?</p>
                    <a class="btn btn--ghost btn--sm" href="<?php echo esc_url( jsd_whatsapp_link( $wa_message ) ); ?>" target="_blank" rel="noopener">Ask on WhatsApp</a>
                </div>
            </section>

            <section class="pdp-detail-card pdp-detail-card--wide">
                <h2>Technical specifications</h2>
                <table class="spec-table">
                    <tbody>
                        <tr><th>Category</th><td><?php echo esc_html( $category_name ? $category_name : 'JSD Paints' ); ?></td></tr>
                        <?php if ( '' !== $range_label ) : ?><tr><th>Range</th><td><?php echo esc_html( $range_label ); ?></td></tr><?php endif; ?>
                        <?php if ( $product_type ) : ?><tr><th>Product type</th><td><?php echo esc_html( $product_type ); ?></td></tr><?php endif; ?>
                        <?php if ( $suitability ) : ?><tr><th>Suitability</th><td><?php echo esc_html( $suitability ); ?></td></tr><?php endif; ?>
                        <?php if ( $finish ) : ?><tr><th>Finish</th><td><?php echo esc_html( $finish ); ?></td></tr><?php endif; ?>
                        <?php if ( $packs ) : ?><tr><th>Pack sizes</th><td><?php echo esc_html( implode( ', ', $packs ) ); ?></td></tr><?php endif; ?>
                        <?php if ( $warranty ) : ?><tr><th>Warranty</th><td><?php echo esc_html( $warranty ); ?></td></tr><?php endif; ?>
                        <tr><th>Coverage &amp; drying time</th><td>Refer to the pack label or request the current Technical Data Sheet (TDS) from JSD.</td></tr>
                        <?php if ( $price_note ) : ?><tr><th>Price note</th><td><?php echo esc_html( $price_note ); ?></td></tr><?php endif; ?>
                        <?php if ( $stock_note ) : ?><tr><th>Stock / availability</th><td><?php echo esc_html( $stock_note ); ?></td></tr><?php endif; ?>
                    </tbody>
                </table>
            </section>
        </div>

        <?php if ( $related_products ) : ?>
            <section class="pdp-related">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">Related products</span>
                        <h2>You may also like</h2>
                    </div>
                    <a class="section-link" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Shop all <span aria-hidden="true">&#8594;</span></a>
                </div>
                <div class="product-grid product-grid--related">
                    <?php foreach ( $related_products as $related_product ) : ?>
                        <?php echo jsd_get_product_card( $related_product, array( 'sizes' => '(max-width: 480px) 50vw, (max-width: 768px) 50vw, (max-width: 1024px) 33vw, 305px' ) ); ?>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if ( $upsell_products ) : ?>
            <section class="pdp-related pdp-upsells">
                <div class="section-head">
                    <div>
                        <span class="eyebrow">Upsells</span>
                        <h2>Complete your project</h2>
                    </div>
                    <a class="section-link" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Shop all <span aria-hidden="true">&#8594;</span></a>
                </div>
                <div class="product-grid product-grid--related">
                    <?php foreach ( $upsell_products as $upsell_product ) : ?>
                        <?php echo jsd_get_product_card( $upsell_product, array( 'sizes' => '(max-width: 480px) 50vw, (max-width: 768px) 50vw, (max-width: 1024px) 33vw, 305px' ) ); ?>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <section class="pdp-reviews">
            <?php comments_template(); ?>
        </section>
    </div>

    <?php do_action( 'woocommerce_after_single_product_summary' ); ?>
</div>
