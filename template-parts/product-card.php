<?php
defined( 'ABSPATH' ) || exit;
$product = isset( $args['product'] ) ? $args['product'] : null;
if ( ! $product ) {
    return;
}
$card_args = isset( $args['card_args'] ) && is_array( $args['card_args'] ) ? $args['card_args'] : array();

$permalink   = get_permalink( $product->get_id() );
$on_request  = jsd_is_price_on_request( $product );
$options     = jsd_product_pack_options( $product );
$default     = $options ? $options[0] : null;
$default_index = 0;
$requested_pack = isset( $_GET['pack'] ) ? sanitize_text_field( wp_unslash( $_GET['pack'] ) ) : '';
if ( $requested_pack && in_array( $requested_pack, array( '1L', '4L', '10L', '20L' ), true ) ) {
    foreach ( $options as $opt_index => $opt ) {
        if ( isset( $opt['pack'] ) && $opt['pack'] === $requested_pack ) {
            $default = $opt;
            $default_index = $opt_index;
            break;
        }
    }
}
$packs       = jsd_pack_sizes( $product );
$image       = jsd_product_image_data( $product, 'medium_large', $card_args );
$terms       = get_the_terms( $product->get_id(), 'product_cat' );
$term        = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
$category_name = $term ? $term->name : '';
$category_link = $term ? get_term_link( $term ) : '';
$range       = $product->get_meta( '_jsd_range', true );
$range_label = 'premium' === $range ? 'Premium' : ( 'economy' === $range ? 'Economy' : 'Enquiry' );
$benefit     = jsd_product_short_benefit( $product, 12 );
$rating      = jsd_product_rating_html( $product );
$in_stock    = $product->is_in_stock();
if ( $default && ! $default['in_stock'] ) {
    $in_stock = false;
}
$price_text  = $on_request ? 'Price on request' : ( $default && $default['price_text'] ? $default['price_text'] : '—' );
$wa_message  = 'Hello JSD Paints, I would like to enquire about ' . $product->get_name() . '. Please share current pricing and availability.';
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
        <span class="pcard__badge pcard__badge--<?php echo esc_attr( $range ? $range : 'enquire' ); ?>"><?php echo esc_html( $range_label ); ?></span>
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
            <form class="pcard__form" method="post" action="<?php echo esc_url( $permalink ); ?>" data-card-form data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
                <?php if ( count( $options ) > 1 ) : ?>
                    <div class="pcard__packs" role="group" aria-label="Select pack size for <?php echo esc_attr( $product->get_name() ); ?>">
                        <?php foreach ( $options as $index => $option ) : ?>
                            <button type="button"
                                class="pack-pill<?php echo $default_index === $index ? ' is-active' : ''; ?><?php echo empty( $option['in_stock'] ) ? ' is-oos' : ''; ?>"
                                data-pack-btn
                                data-variation="<?php echo esc_attr( $option['id'] ); ?>"
                                data-pack="<?php echo esc_attr( $option['pack'] ); ?>"
                                data-price="<?php echo esc_attr( $option['price_text'] ); ?>"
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
                        <span class="pack-chip"><?php echo esc_html( $default['pack'] ? $default['pack'] : 'Single pack' ); ?></span>
                    </div>
                <?php endif; ?>

                <div class="pcard__price-row">
                    <span class="pcard__price" data-card-price><?php echo esc_html( $price_text ); ?></span>
                    <span class="pcard__stock<?php echo $in_stock ? ' is-instock' : ' is-out'; ?>" data-card-stock><?php echo $in_stock ? 'In stock' : 'Out of stock'; ?></span>
                </div>

                <input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>">
                <input type="hidden" name="variation_id" value="<?php echo $product->is_type( 'variable' ) && $default ? esc_attr( $default['id'] ) : ''; ?>" data-variation-input>
                <?php if ( $default && ! empty( $default['attrs'] ) ) : ?>
                    <?php foreach ( $default['attrs'] as $attr_key => $attr_val ) : ?>
                        <input type="hidden" name="attribute_<?php echo esc_attr( $attr_key ); ?>" value="<?php echo esc_attr( $attr_val ); ?>" data-attr-input>
                    <?php endforeach; ?>
                <?php endif; ?>
                <input type="hidden" name="quantity" value="1">

                <button type="submit" class="btn btn--primary btn--block pcard__add" data-add-btn <?php disabled( ! $in_stock ); ?>>
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14l1.2 13H3.8L5 7Z"/><path d="M9 7V5.5a3 3 0 0 1 6 0V7"/></svg>
                    <span data-add-label><?php echo $in_stock ? 'Add to Cart' : 'Out of stock'; ?></span>
                </button>
            </form>
        <?php else : ?>
            <?php if ( $packs ) : ?>
                <div class="pcard__packs pcard__packs--single" aria-label="Available pack sizes">
                    <?php foreach ( $packs as $pack ) : ?><span class="pack-chip"><?php echo esc_html( $pack ); ?></span><?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="pcard__price-row">
                <span class="pcard__price">Price on request</span>
                <span class="pcard__stock<?php echo $in_stock ? ' is-instock' : ' is-out'; ?>"><?php echo $in_stock ? 'In stock' : 'Out of stock'; ?></span>
            </div>
            <a class="btn btn--outline btn--block pcard__add" href="<?php echo esc_url( jsd_whatsapp_link( $wa_message ) ); ?>" target="_blank" rel="noopener">
                Enquire on WhatsApp
            </a>
        <?php endif; ?>
        <a class="pcard__view" href="<?php echo esc_url( $permalink ); ?>">View product <span aria-hidden="true">&#8594;</span></a>
    </div>
</article>
