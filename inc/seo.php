<?php
defined( 'ABSPATH' ) || exit;

function jsd_seo_description() {
    if ( function_exists( 'is_product' ) && is_product() ) {
        $product = wc_get_product( get_queried_object_id() );
        if ( $product ) {
            $text = $product->get_short_description();
            if ( ! $text ) {
                $text = $product->get_description();
            }
            return wp_trim_words( wp_strip_all_tags( $text ), 30, '…' );
        }
    }
    if ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
        $term = get_queried_object();
        if ( $term && ! empty( $term->description ) ) {
            return wp_trim_words( wp_strip_all_tags( $term->description ), 30, '…' );
        }
    }
    if ( is_front_page() ) {
        return 'Explore JSD Paints decorative paints, primers and protective coatings. Choose pack sizes, check your PIN code and shop across India with UPI, cards and net banking.';
    }
    if ( is_singular() ) {
        $post = get_queried_object();
        if ( $post && ! empty( $post->post_content ) ) {
            return wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 30, '…' );
        }
    }
    return get_bloginfo( 'description' );
}

function jsd_seo_image() {
    if ( function_exists( 'is_product' ) && is_product() ) {
        $product = wc_get_product( get_queried_object_id() );
        if ( $product && $product->get_image_id() ) {
            return wp_get_attachment_image_url( $product->get_image_id(), 'large' );
        }
    }
    if ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
        $term = get_queried_object();
        if ( $term ) {
            $thumb = get_term_meta( $term->term_id, 'thumbnail_id', true );
            if ( $thumb ) {
                return wp_get_attachment_image_url( $thumb, 'large' );
            }
        }
    }
    $hero_image_id = absint( jsd_get_option( 'hero_image_id', 0 ) );
    if ( $hero_image_id ) {
        $hero_image = wp_get_attachment_image_url( $hero_image_id, 'full' );
        if ( $hero_image ) {
            return $hero_image;
        }
    }
    return jsd_media_url( 'interior-sage.jpg', 'full' );
}

add_action( 'wp_head', function () {
    $desc = jsd_seo_description();
    $title = is_front_page() ? 'JSD Paints — Colour Your World | Online Paint Store' : wp_get_document_title();
    $image = jsd_seo_image();
    $url = is_singular() ? get_permalink() : home_url( add_query_arg( array(), $GLOBALS['wp']->request ) );
    ?>
    <meta name="description" content="<?php echo esc_attr( $desc ); ?>">
    <meta property="og:site_name" content="JSD Paints">
    <meta property="og:locale" content="en_IN">
    <meta property="og:type" content="<?php echo ( function_exists( 'is_product' ) && is_product() ) ? 'product' : 'website'; ?>">
    <meta property="og:title" content="<?php echo esc_attr( $title ); ?>">
    <meta property="og:description" content="<?php echo esc_attr( $desc ); ?>">
    <meta property="og:url" content="<?php echo esc_url( $url ); ?>">
    <?php if ( $image ) : ?>
    <meta property="og:image" content="<?php echo esc_url( $image ); ?>">
    <?php endif; ?>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo esc_attr( $title ); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr( $desc ); ?>">
    <?php if ( $image ) : ?>
    <meta name="twitter:image" content="<?php echo esc_url( $image ); ?>">
    <?php endif; ?>
    <?php
}, 1 );

add_action( 'wp_head', function () {
    if ( ! function_exists( 'is_product' ) || ! is_product() ) {
        return;
    }
    $product = wc_get_product( get_queried_object_id() );
    if ( ! $product ) {
        return;
    }
    $images = array();
    if ( $product->get_image_id() ) {
        $images[] = wp_get_attachment_image_url( $product->get_image_id(), 'full' );
    }
    foreach ( $product->get_gallery_image_ids() as $gid ) {
        $gallery_url = wp_get_attachment_image_url( $gid, 'full' );
        if ( $gallery_url ) {
            $images[] = $gallery_url;
        }
    }
    $terms = get_the_terms( $product->get_id(), 'product_cat' );
    $data = array(
        '@context'    => 'https://schema.org',
        '@type'       => 'Product',
        'name'        => $product->get_name(),
        'url'         => get_permalink( $product->get_id() ),
        'description' => wp_strip_all_tags( $product->get_short_description() ? $product->get_short_description() : $product->get_description() ),
        'image'       => array_values( array_filter( $images ) ),
        'brand'       => array( '@type' => 'Brand', 'name' => 'JSD Paints' ),
        'category'    => ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '',
        'additionalProperty' => array(
            array( '@type' => 'PropertyValue', 'name' => 'Available pack sizes', 'value' => implode( ', ', jsd_pack_sizes( $product ) ) ),
            array( '@type' => 'PropertyValue', 'name' => 'Range', 'value' => $product->get_meta( '_jsd_range', true ) ),
            array( '@type' => 'PropertyValue', 'name' => 'Finish', 'value' => $product->get_meta( '_jsd_finish', true ) ?: 'Refer to pack label' ),
        ),
    );
    if ( jsd_product_has_price( $product ) ) {
        $availability = $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock';
        if ( $product->is_type( 'variable' ) ) {
            $low  = $product->get_variation_price( 'min', true );
            $high = $product->get_variation_price( 'max', true );
            $data['offers'] = array(
                '@type'         => 'AggregateOffer',
                'url'           => get_permalink( $product->get_id() ),
                'priceCurrency' => get_woocommerce_currency(),
                'lowPrice'      => $low,
                'highPrice'     => $high,
                'offerCount'    => max( 1, count( $product->get_children() ) ),
                'availability'  => $availability,
            );
        } else {
            $data['offers'] = array(
                '@type'         => 'Offer',
                'url'           => get_permalink( $product->get_id() ),
                'priceCurrency' => get_woocommerce_currency(),
                'price'         => wc_get_price_to_display( $product ),
                'availability'  => $availability,
            );
        }
    }
    echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}, 6 );

add_action( 'init', function () {
    add_rewrite_rule( '^sitemap\.xml$', 'index.php?jsd_sitemap=1', 'top' );
} );

add_filter( 'query_vars', function ( $vars ) {
    $vars[] = 'jsd_sitemap';
    return $vars;
} );

add_action( 'template_redirect', function () {
    if ( get_query_var( 'jsd_sitemap' ) ) {
        wp_safe_redirect( home_url( '/wp-sitemap.xml' ), 301 );
        exit;
    }
} );

add_action( 'wp_head', function () {
    if ( ! is_front_page() ) {
        return;
    }
    $phone = jsd_phone_primary();
    $address_lines = array_values( array_filter( array_map( 'trim', explode( "\n", (string) jsd_get_option( 'contact_address' ) ) ) ) );
    $legal_name = $address_lines ? $address_lines[0] : 'JSD Paints';
    $street_address = count( $address_lines ) > 1 ? implode( ', ', array_slice( $address_lines, 1 ) ) : '';
    $data = array(
        '@context' => 'https://schema.org',
        '@graph'   => array(
            array(
                '@type'      => 'Organization',
                '@id'        => home_url( '/#organization' ),
                'name'       => 'JSD Paints',
                'legalName'  => $legal_name,
                'url'        => home_url( '/' ),
                'logo'       => jsd_media_url( 'jsd-logo.webp', 'full' ),
                'telephone'  => $phone,
                'address'    => array(
                    '@type'           => 'PostalAddress',
                    'streetAddress'   => $street_address,
                    'addressCountry'  => 'IN',
                ),
            ),
            array(
                '@type'           => 'WebSite',
                '@id'             => home_url( '/#website' ),
                'url'             => home_url( '/' ),
                'name'            => 'JSD Paints',
                'publisher'       => array( '@id' => home_url( '/#organization' ) ),
                'inLanguage'      => 'en-IN',
                'potentialAction' => array(
                    '@type'       => 'SearchAction',
                    'target'      => array(
                        '@type'       => 'EntryPoint',
                        'urlTemplate' => home_url( '/?s={search_term_string}&post_type=product' ),
                    ),
                    'query-input' => 'required name=search_term_string',
                ),
            ),
        ),
    );
    echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}, 5 );
