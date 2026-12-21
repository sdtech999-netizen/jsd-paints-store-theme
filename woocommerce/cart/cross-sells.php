<?php
defined( 'ABSPATH' ) || exit;

if ( empty( $cross_sells ) ) {
    return;
}
?>
<section class="pdp-related pdp-cross-sells">
    <div class="section-head">
        <div>
            <span class="eyebrow">Cross-sells</span>
            <h2>You may also like</h2>
        </div>
    </div>
    <div class="product-grid product-grid--related">
        <?php foreach ( $cross_sells as $cross_sell ) :
            $cross_sell_product = $cross_sell instanceof WC_Product ? $cross_sell : wc_get_product( $cross_sell );
            if ( ! $cross_sell_product ) {
                continue;
            }
            echo jsd_get_product_card( $cross_sell_product, array( 'sizes' => '(max-width: 480px) 50vw, (max-width: 768px) 50vw, (max-width: 1024px) 33vw, 305px' ) );
        endforeach; ?>
    </div>
</section>
