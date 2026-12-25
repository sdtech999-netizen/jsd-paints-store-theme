<?php
defined( 'ABSPATH' ) || exit;
$product = isset( $args['product'] ) ? $args['product'] : null;
if ( ! $product ) {
    return;
}
$card_args = isset( $args['card_args'] ) && is_array( $args['card_args'] ) ? $args['card_args'] : array();

$permalink        = get_permalink( $product->get_id() );
$on_request       = jsd_is_price_on_request( $product );
$options          = jsd_product_pack_options( $product );
$is_variable      = $product->is_type( 'variable' );
$is_variable_multi = $is_variable && count( $options ) > 1;
$default          = null;
$default_index    = -1;
if ( $options && ! $is_variable_multi ) {
    $default       = $options[0];
    $default_index = 0;
}
$requested_pack = isset( $_GET['pack'] ) ? sanitize_text_field( wp_unslash( $_GET['pack'] ) ) : '';
if ( '' !== $requested_pack ) {
    foreach ( $options as $opt_index => $opt ) {
        if ( isset( $opt['pack'] ) && $opt['pack'] === $requested_pack ) {
            $default       = $opt;
            $default_index = $opt_index;
            break;
        }
    }
}
$packs        = jsd_pack_sizes( $product );
$image        = jsd_product_image_data( $product, 'medium_large', $card_args );
$terms        = get_the_terms( $product->get_id(), 'product_cat' );
$term         = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
$category_name = $term ? $term->name : '';
$category_link = $term ? get_term_link( $term ) : '';
$range        = $product->get_meta( '_jsd_range', true );
$range_labels = array(
    'premium' => 'Premium',
    'economy' => 'Economy',
    'enquire' => 'Enquiry',
);
$range_label  = isset( $range_labels[ $range ] ) ? $range_labels[ $range ] : '';
if ( '' === $range_label && $on_request ) {
    $range_label = 'Enquiry';
}
$benefit      = jsd_product_short_benefit( $product, 12 );
$rating       = jsd_product_rating_html( $product );

$any_in_stock = false;
foreach ( $options as $option ) {
    if ( ! empty( $option['in_stock'] ) ) {
        $any_in_stock = true;
        break;
    }
}
$in_stock          = $default ? ! empty( $default['in_stock'] ) : $any_in_stock;
$default_has_price = $default ? ! empty( $default['has_price'] ) : false;
$can_add           = $default && $default_has_price && $in_stock && ! empty( $default['purchasable'] );
$initial_price_html = $default ? $default['price_html'] : jsd_product_price_html( $product );
$wa_message        = 'Hello JSD Paints, I would like to enquire about ' . $product->get_name() . '. Please share current pricing and availability.';

if ( ! $default ) {
    $button_label = 'Select a pack';
} elseif ( ! $default_has_price ) {
    $button_label = 'Price on request';
} elseif ( ! $in_stock ) {
    $button_label = 'Out of stock';
} else {
    $button_label = 'Add to Cart';
}
?>
<article <?php wc_product_class( 'pcard', $product ); ?>>
    <div class="pcard__media pcard__media--<?php echo esc_attr( $image['fit'] ); ?>"
        data-card-media
        data-default-src="<?php echo esc_url( $image['url'] ); ?>"
        data-default-srcset="<?php echo esc_attr( $image['srcset'] ); ?>"
        data-default-fit="<?php echo esc_attr( $image['fit'] ); ?>">
        <a href="<?php echo esc_url( $permalink ); ?>" class="pcard__image-link" aria-label="View <?php echo esc_attr( $product->get_name() ); ?>">
            <?php echo $image['html']; ?>
        </a>
        <?php if ( '' !== $range_label ) : ?>
            <span class="pcard__badge pcard__badge--<?php echo esc_attr( $range ? $range : 'enquire' ); ?>"><?php echo esc_html( $range_label ); ?></span>
        <?php endif; ?>
    </div>
    <div class="pcard__body">
        <div class="pcard__meta">
            <?php if ( $category_name ) : ?>
                <?php if ( $category_link && ! is_wp_error( $category_link ) ) : ?>
                    <a class="pcard__cat" href="<?php echo esc_url( $category_link ); ?>"><?php echo esc_html( $category_name ); ?></a>
                <?php else : ?>
                    <span class="pcard__cat"><?php echo esc_html( $category_name ); ?></span>
                <?php endif; ?>
            <?php endif; ?>
            <?php echo $rating; ?>
        </div>

        <h3 class="pcard__title"><a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
        <?php if ( $benefit ) : ?><p class="pcard__benefit"><?php echo esc_html( $benefit ); ?></p><?php endif; ?>

        <?php if ( ! $on_request && $options ) : ?>
            <form class="pcard__form" method="post" action="<?php echo esc_url( $permalink ); ?>" data-card-form data-product-id="<?php echo esc_attr( $product->get_id() ); ?>" data-variable="<?php echo $is_variable ? '1' : '0'; ?>">
                <?php if ( count( $options ) > 1 ) : ?>
                    <div class="pcard__packs" role="group" aria-label="Select pack size for <?php echo esc_attr( $product->get_name() ); ?>">
                        <?php foreach ( $options as $index => $option ) : ?>
                            <button type="button"
                                class="pack-pill<?php echo $default_index === $index ? ' is-active' : ''; ?><?php echo empty( $option['in_stock'] ) ? ' is-oos' : ''; ?><?php echo empty( $option['has_price'] ) ? ' is-unpriced' : ''; ?>"
                                data-pack-btn
                                data-variation="<?php echo esc_attr( $option['id'] ); ?>"
                                data-pack="<?php echo esc_attr( $option['pack'] ); ?>"
                                data-price="<?php echo esc_attr( $option['price_text'] ); ?>"
                                data-price-html="<?php echo esc_attr( $option['price_html'] ); ?>"
                                data-has-price="<?php echo ! empty( $option['has_price'] ) ? '1' : '0'; ?>"
                                data-in-stock="<?php echo ! empty( $option['in_stock'] ) ? '1' : '0'; ?>"
                                data-attr-key="<?php echo esc_attr( $option['attr_key'] ); ?>"
                                data-attr-value="<?php echo esc_attr( $option['pack'] ); ?>"
                                data-variation-image="<?php echo esc_url( $option['image_url'] ); ?>"
                                data-variation-srcset="<?php echo esc_attr( $option['image_srcset'] ); ?>"
                                data-variation-fit="<?php echo esc_attr( $option['image_fit'] ); ?>"
                                data-variation-image-id="<?php echo esc_attr( $option['image_id'] ); ?>"
                                aria-pressed="<?php echo $default_index === $index ? 'true' : 'false'; ?>">
                                <?php echo esc_html( $option['pack'] ); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php else : ?>
                    <div class="pcard__packs pcard__packs--single">
                        <span class="pack-chip"><?php echo esc_html( $default && $default['pack'] ? $default['pack'] : 'Single pack' ); ?></span>
                    </div>
                <?php endif; ?>

                <div class="pcard__price-row">
                    <span class="pcard__price" data-card-price data-initial-price-html="<?php echo esc_attr( $initial_price_html ); ?>"><?php echo wp_kses_post( $initial_price_html ); ?></span>
                    <span class="pcard__stock<?php echo $in_stock ? ' is-instock' : ' is-out'; ?>" data-card-stock><?php echo $in_stock ? 'In stock' : 'Out of stock'; ?></span>
                </div>

                <input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>">
                <input type="hidden" name="variation_id" value="<?php echo $is_variable && $default ? esc_attr( $default['id'] ) : ''; ?>" data-variation-input>
                <?php if ( $default && ! empty( $default['attrs'] ) ) : ?>
                    <?php foreach ( $default['attrs'] as $attr_key => $attr_val ) : ?>
                        <input type="hidden" name="attribute_<?php echo esc_attr( $attr_key ); ?>" value="<?php echo esc_attr( $attr_val ); ?>" data-attr-input>
                    <?php endforeach; ?>
                <?php endif; ?>
                <input type="hidden" name="quantity" value="1">

                <button type="submit" class="btn btn--primary btn--block pcard__add" data-add-btn <?php disabled( ! $can_add ); ?>>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14l1.2 13H3.8L5 7Z"/><path d="M9 7V5.5a3 3 0 0 1 6 0V7"/></svg>
                    <span data-add-label><?php echo esc_html( $button_label ); ?></span>
                </button>
            </form>
        <?php else : ?>
            <?php if ( $packs ) : ?>
                <div class="pcard__packs pcard__packs--single" aria-label="Available pack sizes">
                    <?php foreach ( $packs as $pack ) : ?><span class="pack-chip"><?php echo esc_html( $pack ); ?></span><?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="pcard__price-row">
                <span class="pcard__price"><?php echo wp_kses_post( jsd_product_price_html( $product ) ); ?></span>
                <span class="pcard__stock<?php echo $in_stock ? ' is-instock' : ' is-out'; ?>"><?php echo $in_stock ? 'In stock' : 'Out of stock'; ?></span>
            </div>
            <?php if ( $on_request ) : ?>
                <a class="btn btn--outline btn--block pcard__add" href="<?php echo esc_url( jsd_whatsapp_link( $wa_message ) ); ?>" target="_blank" rel="noopener">
                    Enquire on WhatsApp
                </a>
            <?php else : ?>
                <a class="btn btn--outline btn--block pcard__add" href="<?php echo esc_url( $permalink ); ?>">
                    View product
                </a>
            <?php endif; ?>
        <?php endif; ?>
        <a class="pcard__view" href="<?php echo esc_url( $permalink ); ?>">View product <span aria-hidden="true">&#8594;</span></a>
    </div>
</article>
