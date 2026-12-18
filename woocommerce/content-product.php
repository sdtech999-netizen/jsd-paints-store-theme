<?php
defined( 'ABSPATH' ) || exit;
global $product;
if ( ! $product ) {
    return;
}
get_template_part( 'template-parts/product-card', null, array( 'product' => $product ) );
