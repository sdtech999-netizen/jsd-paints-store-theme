<?php
defined( 'ABSPATH' ) || exit;

function jsd_store_setting_defaults() {
    return array(
        'announcement_text'          => 'Genuine JSD Paints - Made in Chennai - Pan-India shipping',
        'announcement_note'          => '',
        'announcement_enabled'       => 1,
        'announcement_cta_label'     => '',
        'announcement_cta_url'       => '',
        'promo_enabled'              => 0,
        'promo_label'                => '',
        'promo_title'                => '',
        'promo_text'                 => '',
        'promo_cta_label'            => '',
        'promo_cta_url'              => '',
        'promo_expires'              => '',
        'promo_dismiss_days'         => 7,
        'legacy_notice_cleanup'      => 1,
        'whatsapp_number'            => '917305090651',
        'phone_primary'              => '+91 73050 90651',
        'phone_secondary'            => '+91 91500 43873',
        'contact_email'              => '',
        'contact_address'            => "Jaskan SD Technologies India Pvt Ltd\nNo. 28, Ponappan Street, Vyasarpadi, Chennai, Tamil Nadu 600039",
        'footer_note'                => 'Shop genuine JSD Paints online - interior and exterior paints, primers, waterproofing and speciality coatings with pack sizes from 1L to 20L.',
        'footer_hours'               => "Sales & WhatsApp\nMon-Sat, business hours",
        'social_instagram'           => '',
        'social_facebook'            => '',
        'social_youtube'             => '',
        'social_linkedin'            => '',
        'hero_pill'                  => 'JSD Paints Online Store',
        'hero_title'                 => 'Buy JSD Paints online. Pick your pack. We deliver.',
        'hero_text'                  => 'Shop interior paints, exterior emulsions, primers and waterproofing with prices and pack sizes shown upfront. Check your PIN code and pay securely.',
        'hero_cta_primary_label'     => 'Shop all paints',
        'hero_cta_primary_url'       => '',
        'hero_cta_secondary_label'   => 'Shop by category',
        'hero_cta_secondary_url'     => '#categories',
        'hero_image_id'              => 0,
        'hero_image_alt'             => 'A freshly painted living room with sage green walls',
        'hero_tag'                   => 'Interior & exterior paints',
        'hero_product_id'            => 0,
        'hero_product_badge'         => 'Bestseller',
        'hero_tile_title'            => 'Starting a new paint job?',
        'hero_tile_link_label'       => 'Shop primers',
        'hero_tile_category_slug'    => 'primers',
        'hero_tile_image_id'         => 0,
        'hero_tile_image_alt'        => 'Exterior primer being applied to a house',
        'home_categories_title'      => 'Find the right paint for the job',
        'home_purpose_title'         => 'What are you painting?',
        'home_featured_title'        => 'Popular JSD paints',
        'home_featured_sub'          => 'Real prices and pack sizes on every card. Choose a pack and add to cart.',
        'home_premium_title'         => 'Premium picks',
        'home_premium_sub'           => 'Explore the premium JSD range for a distinct finish and product story.',
        'delivery_title'             => 'Delivering across India',
        'delivery_text'              => 'We accept addresses from all 36 states and union territories. Enter your PIN code to validate it now - courier serviceability is confirmed before dispatch.',
        'delivery_note'              => 'Shipping charges are weight-based when configured and are shown at checkout. We do not promise delivery to a PIN code unless courier serviceability is confirmed.',
        'pdp_delivery_note'          => 'Delivered across India. Courier serviceability and shipping charges are confirmed before dispatch.',
        'faq_price_answer'           => 'Product prices are shown in Indian Rupees and are managed in WooCommerce. GST, freight, minimum order conditions and current availability are confirmed before your order is dispatched.',
    );
}

function jsd_get_option( $key, $default = null ) {
    $settings = get_option( 'jsd_store_settings', array() );
    if ( is_array( $settings ) && array_key_exists( $key, $settings ) ) {
        return $settings[ $key ];
    }
    if ( null !== $default ) {
        return $default;
    }
    $defaults = jsd_store_setting_defaults();
    return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

function jsd_media_ids() {
    $ids = get_option( 'jsd_media_ids', array() );
    return is_array( $ids ) ? $ids : array();
}

function jsd_media_id( $key ) {
    $ids = jsd_media_ids();
    return isset( $ids[ $key ] ) ? absint( $ids[ $key ] ) : 0;
}

function jsd_media_url( $key, $size = 'full' ) {
    $id = jsd_media_id( $key );
    if ( $id ) {
        $url = wp_get_attachment_image_url( $id, $size );
        if ( $url ) {
            return $url;
        }
    }
    return '';
}

function jsd_media_image( $key, $alt = '', $class = '', $size = 'full', $attrs = array() ) {
    $id = jsd_media_id( $key );
    if ( ! $id ) {
        return '';
    }
    $defaults = array(
        'alt'      => $alt,
        'class'    => $class,
        'loading'  => 'lazy',
        'decoding' => 'async',
    );
    $attrs = array_merge( $defaults, $attrs );
    return wp_get_attachment_image( $id, $size, false, $attrs );
}

function jsd_page_url( $slug, $fallback = '' ) {
    $page = get_page_by_path( $slug );
    if ( $page ) {
        return get_permalink( $page );
    }
    return $fallback ? $fallback : home_url( '/' . trim( $slug, '/' ) . '/' );
}

function jsd_get_product_by_slug( $slug ) {
    if ( ! function_exists( 'wc_get_product' ) ) {
        return null;
    }
    $post = get_page_by_path( $slug, OBJECT, 'product' );
    if ( ! $post ) {
        return null;
    }
    return wc_get_product( $post->ID );
}

function jsd_product_meta( $product, $key, $default = '' ) {
    if ( ! $product ) {
        return $default;
    }
    $value = $product->get_meta( $key, true );
    if ( '' === $value || null === $value || array() === $value ) {
        return $default;
    }
    return $value;
}

function jsd_variation_has_price( $variation ) {
    if ( ! $variation || ! is_object( $variation ) ) {
        return false;
    }
    $price = $variation->get_price();
    return null !== $price && '' !== $price;
}

function jsd_product_has_price( $product ) {
    if ( ! $product || ! is_object( $product ) ) {
        return false;
    }
    if ( $product->is_type( 'variable' ) ) {
        $children = $product->get_children();
        if ( $children ) {
            foreach ( $children as $child_id ) {
                $variation = wc_get_product( $child_id );
                if ( $variation && jsd_variation_has_price( $variation ) ) {
                    return true;
                }
            }
            return false;
        }
    }
    $price = $product->get_price();
    return null !== $price && '' !== $price;
}

function jsd_is_price_on_request( $product ) {
    if ( ! $product ) {
        return false;
    }
    return ! jsd_product_has_price( $product );
}

function jsd_product_price_html( $product ) {
    if ( ! $product ) {
        return '';
    }
    if ( ! jsd_product_has_price( $product ) ) {
        return '<span class="price-unavailable">Price on request</span>';
    }
    $html = $product->get_price_html();
    if ( ! $html ) {
        return '<span class="price-unavailable">Price on request</span>';
    }
    return $html;
}

function jsd_price_html_to_text( $html ) {
    if ( ! $html ) {
        return '';
    }
    $html = preg_replace( '#<span class="screen-reader-text">.*?</span>#is', '', $html );
    $html = preg_replace( '#<del[^>]*>.*?</del>#is', '', $html );
    $text = html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES, 'UTF-8' );
    return trim( preg_replace( '/\s+/u', ' ', $text ) );
}

function jsd_product_price_text( $product ) {
    return jsd_price_html_to_text( jsd_product_price_html( $product ) );
}

function jsd_variation_price_html( $variation ) {
    if ( ! $variation ) {
        return '';
    }
    if ( ! jsd_variation_has_price( $variation ) ) {
        return '<span class="price-unavailable">Price on request</span>';
    }
    $html = $variation->get_price_html();
    return $html ? $html : '<span class="price-unavailable">Price on request</span>';
}

function jsd_pack_sizes( $product ) {
    if ( ! $product ) {
        return array();
    }

    if ( $product->is_type( 'variable' ) ) {
        $sizes = array();
        foreach ( $product->get_children() as $child_id ) {
            $variation = wc_get_product( $child_id );
            if ( ! $variation ) {
                continue;
            }
            foreach ( $variation->get_attributes() as $value ) {
                if ( '' !== $value && null !== $value ) {
                    $sizes[] = (string) $value;
                    break;
                }
            }
        }
        $sizes = array_values( array_unique( array_filter( array_map( 'sanitize_text_field', $sizes ) ) ) );
        if ( $sizes ) {
            usort( $sizes, function ( $a, $b ) {
                return jsd_pack_sort_key( $a ) <=> jsd_pack_sort_key( $b );
            } );
            return $sizes;
        }
    }

    $sizes = $product->get_meta( '_jsd_pack_sizes', true );
    if ( is_array( $sizes ) ) {
        return array_values( array_filter( array_map( 'sanitize_text_field', $sizes ) ) );
    }
    if ( is_string( $sizes ) && '' !== $sizes ) {
        return array_values( array_filter( array_map( 'trim', explode( ',', $sizes ) ) ) );
    }
    if ( $product->is_type( 'variable' ) ) {
        $options = $product->get_variation_attributes();
        foreach ( $options as $values ) {
            if ( is_array( $values ) && $values ) {
                return array_values( $values );
            }
        }
    }
    return array();
}

function jsd_pack_sort_key( $pack ) {
    $pack = trim( (string) $pack );
    if ( preg_match( '/^\s*([0-9.]+)\s*(ml|l)/i', $pack, $match ) ) {
        $number = (float) $match[1];
        return 'ml' === strtolower( $match[2] ) ? $number / 1000 : $number;
    }
    return 9999;
}

function jsd_available_pack_sizes() {
    static $packs = null;
    if ( null !== $packs ) {
        return $packs;
    }
    $packs = array();
    if ( ! function_exists( 'wc_get_product' ) ) {
        return $packs;
    }

    $product_ids = get_posts( array(
        'post_type'        => 'product',
        'post_status'      => 'publish',
        'posts_per_page'   => -1,
        'fields'           => 'ids',
        'no_found_rows'    => true,
        'suppress_filters' => true,
    ) );

    foreach ( $product_ids as $product_id ) {
        $product = wc_get_product( $product_id );
        if ( ! $product ) {
            continue;
        }
        foreach ( jsd_pack_sizes( $product ) as $size ) {
            $size = trim( (string) $size );
            if ( '' !== $size ) {
                $packs[] = $size;
            }
        }
    }

    $packs = array_values( array_unique( $packs ) );
    usort( $packs, function ( $a, $b ) {
        return jsd_pack_sort_key( $a ) <=> jsd_pack_sort_key( $b );
    } );
    return $packs;
}

function jsd_whatsapp_number() {
    $number = preg_replace( '/[^0-9]/', '', (string) jsd_get_option( 'whatsapp_number', '917305090651' ) );
    return $number ? $number : '917305090651';
}

function jsd_whatsapp_link( $message = '' ) {
    $url = 'https://wa.me/' . jsd_whatsapp_number();
    if ( $message ) {
        $url .= '?text=' . rawurlencode( $message );
    }
    return $url;
}

function jsd_phone_primary() {
    return (string) jsd_get_option( 'phone_primary', '+91 73050 90651' );
}

function jsd_phone_secondary() {
    return (string) jsd_get_option( 'phone_secondary', '+91 91500 43873' );
}

function jsd_phone_href( $phone ) {
    $digits = preg_replace( '/[^0-9+]/', '', (string) $phone );
    return $digits ? 'tel:' . $digits : '';
}

function jsd_contact_email() {
    return (string) jsd_get_option( 'contact_email', '' );
}

function jsd_get_product_card( $product, $args = array() ) {
    if ( ! $product ) {
        return '';
    }
    ob_start();
    get_template_part( 'template-parts/product-card', null, array( 'product' => $product, 'card_args' => $args ) );
    return ob_get_clean();
}

function jsd_product_price_label( $product ) {
    if ( ! $product ) {
        return '';
    }
    return jsd_product_price_html( $product );
}

function jsd_price_from_text( $product ) {
    if ( ! $product ) {
        return '';
    }
    return jsd_product_price_text( $product );
}

function jsd_category_order() {
    return array(
        'interior-paints',
        'exterior-paints',
        'primers',
        'damp-proof-waterproofing',
        'ceiling-paints',
        'glossy-matte-finishes',
        'speciality-coatings',
        'base-paints',
    );
}

function jsd_shop_categories() {
    if ( ! taxonomy_exists( 'product_cat' ) ) {
        return array();
    }
    $terms = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'exclude'    => array( (int) get_option( 'default_product_cat', 0 ) ),
    ) );
    if ( is_wp_error( $terms ) || ! $terms ) {
        return array();
    }
    $order = jsd_category_order();
    usort( $terms, function ( $a, $b ) use ( $order ) {
        $ai = array_search( $a->slug, $order, true );
        $bi = array_search( $b->slug, $order, true );
        $ai = false === $ai ? 999 : (int) $ai;
        $bi = false === $bi ? 999 : (int) $bi;
        if ( $ai === $bi ) {
            return $a->term_id <=> $b->term_id;
        }
        return $ai <=> $bi;
    } );
    return $terms;
}

function jsd_product_pack_options( $product ) {
    $options = array();
    if ( ! $product ) {
        return $options;
    }

    if ( $product->is_type( 'variable' ) ) {
        foreach ( $product->get_children() as $child_id ) {
            $variation = wc_get_product( $child_id );
            if ( ! $variation ) {
                continue;
            }
            $attrs    = $variation->get_attributes();
            $pack     = '';
            $attr_key = 'pack-size';
            foreach ( $attrs as $key => $value ) {
                if ( '' !== $value && null !== $value ) {
                    $pack     = (string) $value;
                    $attr_key = (string) $key;
                    break;
                }
            }
            if ( '' === $pack ) {
                $packs = jsd_pack_sizes( $product );
                $pack  = $packs ? $packs[0] : '';
            }
            $has_price        = jsd_variation_has_price( $variation );
            $price_html       = jsd_variation_price_html( $variation );
            $variation_image  = jsd_variation_image_data( $product, $variation, 'medium_large' );
            $options[] = array(
                'id'           => $variation->get_id(),
                'pack'         => $pack,
                'attr_key'     => $attr_key,
                'price'        => $has_price ? (float) $variation->get_price() : null,
                'has_price'    => $has_price,
                'price_text'   => jsd_price_html_to_text( $price_html ),
                'price_html'   => $price_html,
                'regular_price' => $variation->get_regular_price(),
                'sale_price'   => $variation->get_sale_price(),
                'in_stock'     => $variation->is_in_stock(),
                'purchasable'  => $has_price && $variation->is_purchasable(),
                'attrs'        => $attrs,
                'image_id'     => $variation_image['own_id'],
                'image_url'    => $variation_image['url'],
                'image_srcset' => $variation_image['srcset'],
                'image_fit'    => $variation_image['fit'],
            );
        }
        usort( $options, function ( $a, $b ) {
            $sort = jsd_pack_sort_key( $a['pack'] ) <=> jsd_pack_sort_key( $b['pack'] );
            if ( 0 !== $sort ) {
                return $sort;
            }
            $ap = $a['has_price'] ? (float) $a['price'] : PHP_FLOAT_MAX;
            $bp = $b['has_price'] ? (float) $b['price'] : PHP_FLOAT_MAX;
            return $ap <=> $bp;
        } );
    } elseif ( $product->is_type( 'simple' ) ) {
        $packs     = jsd_pack_sizes( $product );
        $pack      = $packs ? $packs[0] : '';
        $has_price = jsd_product_has_price( $product );
        $price_html = jsd_product_price_html( $product );
        $options[] = array(
            'id'            => $product->get_id(),
            'pack'          => $pack,
            'attr_key'      => 'pack-size',
            'price'         => $has_price ? (float) $product->get_price() : null,
            'has_price'     => $has_price,
            'price_text'    => jsd_price_html_to_text( $price_html ),
            'price_html'    => $price_html,
            'regular_price' => $product->get_regular_price(),
            'sale_price'    => $product->get_sale_price(),
            'in_stock'      => $product->is_in_stock(),
            'purchasable'   => $has_price && $product->is_purchasable(),
            'attrs'         => array(),
            'image_id'      => 0,
            'image_url'     => '',
            'image_srcset'  => '',
            'image_fit'     => 'contain',
        );
    }

    return $options;
}

function jsd_attachment_fit( $attachment_id, $product = null ) {
    $attachment_id = absint( $attachment_id );
    if ( ! $attachment_id ) {
        return 'contain';
    }
    $explicit = get_post_meta( $attachment_id, '_jsd_image_fit', true );
    if ( in_array( $explicit, array( 'contain', 'cover' ), true ) ) {
        return $explicit;
    }
    if ( $product ) {
        $pack_id = absint( $product->get_meta( '_jsd_pack_image_id', true ) );
        if ( $pack_id && $pack_id === $attachment_id ) {
            return 'contain';
        }
    }
    $media_map = jsd_media_ids();
    $key       = array_search( $attachment_id, array_map( 'absint', $media_map ), true );
    if ( is_string( $key ) ) {
        if ( 0 === strpos( $key, 'editorial/' ) ) {
            return 'cover';
        }
        if ( preg_match( '/(^|\/)(jsd-|pack-|range-)/i', $key ) ) {
            return 'contain';
        }
    }
    $title = strtolower( trim( (string) get_the_title( $attachment_id ) ) );
    if ( preg_match( '/(jsd-|pack-|bottle|bucket|tin|container|product)/', $title ) ) {
        return 'contain';
    }
    if ( preg_match( '/(lifestyle|editorial|living|bedroom|exterior|interior|roof|painter|ceiling|floor|villa|swatch|room|house|wall|photo)/', $title ) ) {
        return 'cover';
    }
    return 'contain';
}

function jsd_product_placeholder_html( $label = 'JSD Paints', $extra_class = '' ) {
    $classes = trim( 'product-placeholder noimg ' . $extra_class );
    return '<span class="' . esc_attr( $classes ) . '" role="img" aria-label="' . esc_attr( $label ) . '">'
        . '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14l1.2 13H3.8L5 7Z"/><path d="M9 7V5.5a3 3 0 0 1 6 0V7"/></svg>'
        . '<span>' . esc_html( $label ) . '</span></span>';
}

function jsd_attachment_image_payload( $attachment_id, $size = 'medium_large', $product = null, $args = array() ) {
    $attachment_id = absint( $attachment_id );
    $args = wp_parse_args( $args, array(
        'sizes'         => '(max-width: 480px) 50vw, (max-width: 960px) 33vw, 320px',
        'loading'       => 'lazy',
        'eager'         => false,
        'alt'           => '',
        'class'         => '',
        'fetchpriority' => '',
    ) );

    if ( ! $attachment_id ) {
        return array( 'id' => 0, 'own_id' => 0, 'url' => '', 'srcset' => '', 'sizes' => $args['sizes'], 'fit' => 'contain', 'html' => '' );
    }

    $alt = $args['alt'];
    if ( '' === $alt ) {
        $alt = (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );
    }
    $attrs = array(
        'alt'      => $alt,
        'loading'  => $args['eager'] ? 'eager' : $args['loading'],
        'decoding' => 'async',
        'sizes'    => $args['sizes'],
    );
    if ( $args['class'] ) {
        $attrs['class'] = $args['class'];
    }
    if ( $args['eager'] ) {
        $attrs['fetchpriority'] = $args['fetchpriority'] ? $args['fetchpriority'] : 'high';
    } elseif ( $args['fetchpriority'] ) {
        $attrs['fetchpriority'] = $args['fetchpriority'];
    }

    $html = wp_get_attachment_image( $attachment_id, $size, false, $attrs );
    if ( ! $html ) {
        return array( 'id' => 0, 'own_id' => 0, 'url' => '', 'srcset' => '', 'sizes' => $args['sizes'], 'fit' => 'contain', 'html' => jsd_product_placeholder_html() );
    }

    $url = wp_get_attachment_image_url( $attachment_id, $size );
    if ( ! $url ) {
        $url = wp_get_attachment_image_url( $attachment_id, 'full' );
    }
    $srcset = wp_get_attachment_image_srcset( $attachment_id, $size );
    $sizes  = wp_get_attachment_image_sizes( $attachment_id, $size );

    return array(
        'id'     => $attachment_id,
        'own_id' => $attachment_id,
        'url'    => $url ? $url : '',
        'srcset' => $srcset ? $srcset : '',
        'sizes'  => $sizes ? $sizes : $args['sizes'],
        'fit'    => jsd_attachment_fit( $attachment_id, $product ),
        'html'   => $html,
    );
}

function jsd_product_image_data( $product, $size = 'medium_large', $args = array() ) {
    $defaults = array(
        'sizes'         => '(max-width: 480px) 50vw, (max-width: 960px) 33vw, 320px',
        'loading'       => 'lazy',
        'eager'         => false,
        'alt'           => '',
        'fetchpriority' => '',
    );
    $args = wp_parse_args( $args, $defaults );

    if ( ! $product ) {
        return array( 'id' => 0, 'url' => '', 'srcset' => '', 'sizes' => $args['sizes'], 'fit' => 'contain', 'html' => '', 'is_pack' => false );
    }

    if ( '' === $args['alt'] ) {
        $args['alt'] = $product->get_name();
    }

    $image_id = absint( $product->get_image_id() );
    if ( ! $image_id ) {
        return array(
            'id'     => 0,
            'url'    => '',
            'srcset' => '',
            'sizes'  => $args['sizes'],
            'fit'    => 'contain',
            'html'   => jsd_product_placeholder_html(),
            'is_pack' => false,
        );
    }

    $payload = jsd_attachment_image_payload( $image_id, $size, $product, $args );
    $payload['is_pack'] = false;
    return $payload;
}

function jsd_variation_image_data( $product, $variation, $size = 'medium_large' ) {
    $own_id = ( $variation && is_object( $variation ) && method_exists( $variation, 'get_image_id' ) ) ? absint( $variation->get_image_id( 'edit' ) ) : 0;
    if ( ! $own_id ) {
        return array( 'id' => 0, 'own_id' => 0, 'url' => '', 'srcset' => '', 'sizes' => '', 'fit' => 'contain', 'html' => '' );
    }
    $alt = $product ? $product->get_name() : '';
    return jsd_attachment_image_payload( $own_id, $size, $product, array(
        'alt'           => $alt,
        'loading'       => 'lazy',
        'sizes'         => '(max-width: 480px) 50vw, (max-width: 960px) 45vw, 620px',
    ) );
}

function jsd_product_short_benefit( $product, $words = 13 ) {
    if ( ! $product ) {
        return '';
    }
    $text = $product->get_short_description();
    if ( ! $text ) {
        $text = $product->get_description();
    }
    return wp_trim_words( wp_strip_all_tags( $text ), $words, '...' );
}

function jsd_product_rating_html( $product ) {
    if ( ! $product ) {
        return '';
    }
    $count = (int) $product->get_rating_count();
    if ( $count < 1 ) {
        return '';
    }
    $avg  = (float) $product->get_average_rating();
    $full = (int) round( $avg );
    $full = max( 0, min( 5, $full ) );
    return '<span class="rating" aria-label="' . esc_attr( sprintf( '%.1f out of 5 based on %d reviews', $avg, $count ) ) . '">'
        . '<span class="rating__stars" aria-hidden="true">' . str_repeat( '&#9733;', $full ) . str_repeat( '&#9734;', 5 - $full ) . '</span>'
        . '<span class="rating__count">' . esc_html( $count ) . ' review' . ( 1 === $count ? '' : 's' ) . '</span>'
        . '</span>';
}

function jsd_category_image_html( $term, $size = 'medium_large' ) {
    if ( ! $term || is_wp_error( $term ) ) {
        return '';
    }
    $thumb_id = get_term_meta( $term->term_id, 'thumbnail_id', true );
    if ( $thumb_id ) {
        return wp_get_attachment_image( absint( $thumb_id ), $size, false, array(
            'alt'      => $term->name,
            'loading'  => 'lazy',
            'decoding' => 'async',
        ) );
    }
    return '';
}

function jsd_category_icon( $slug ) {
    $icons = array(
        'interior-paints'          => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V9l8-5 8 5v11"/><path d="M9 20v-6h6v6"/></svg>',
        'exterior-paints'          => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21h18M5 21V9l7-5 7 5v12M9 13h6M9 17h6"/></svg>',
        'primers'                  => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3h10l1 5H6l1-5ZM6 8v13h12V8M9 12h6"/></svg>',
        'damp-proof-waterproofing' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3c3.5 4.6 6 7.6 6 11a6 6 0 0 1-12 0c0-3.4 2.5-6.4 6-11Z"/><path d="M9.5 14.5a2.5 2.5 0 0 0 2.5 2.5"/></svg>',
        'ceiling-paints'           => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18M6 9h12M9 13h6"/><path d="M12 17v4"/></svg>',
        'glossy-matte-finishes'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l2.4 5.6L20 11l-5.6 2.4L12 19l-2.4-5.6L4 11l5.6-2.4L12 3Z"/></svg>',
        'speciality-coatings'      => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4v6c0 4.5-3.4 7.4-8 8-4.6-.6-8-3.5-8-8V7l8-4Z"/><path d="m9 12 2 2 4-4"/></svg>',
        'base-paints'              => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/><path d="M12 4a8 8 0 0 0 0 16V4Z"/></svg>',
    );
    return isset( $icons[ $slug ] ) ? $icons[ $slug ] : '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8"/></svg>';
}

function jsd_promo_expires_date() {
    $expires = trim( (string) jsd_get_option( 'promo_expires', '' ) );
    if ( ! preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $expires, $match ) ) {
        return '';
    }
    if ( ! checkdate( (int) $match[2], (int) $match[3], (int) $match[1] ) ) {
        return '';
    }
    return $expires;
}

function jsd_promo_is_visible() {
    if ( ! (int) jsd_get_option( 'promo_enabled', 0 ) ) {
        return false;
    }

    $title = trim( (string) jsd_get_option( 'promo_title', '' ) );
    $text  = trim( (string) jsd_get_option( 'promo_text', '' ) );
    if ( '' === $title && '' === $text ) {
        return false;
    }

    $expires = jsd_promo_expires_date();
    if ( '' !== $expires && wp_date( 'Y-m-d' ) > $expires ) {
        return false;
    }

    if ( function_exists( 'is_cart' ) && function_exists( 'is_checkout' ) && ( is_cart() || is_checkout() ) ) {
        return false;
    }

    return true;
}

function jsd_render_promo_panel() {
    if ( ! jsd_promo_is_visible() ) {
        return;
    }

    $label        = trim( (string) jsd_get_option( 'promo_label', '' ) );
    $title        = trim( (string) jsd_get_option( 'promo_title', '' ) );
    $text         = trim( (string) jsd_get_option( 'promo_text', '' ) );
    $cta_label    = trim( (string) jsd_get_option( 'promo_cta_label', '' ) );
    $cta_url      = trim( (string) jsd_get_option( 'promo_cta_url', '' ) );
    $expires      = jsd_promo_expires_date();
    $dismiss_days = (int) jsd_get_option( 'promo_dismiss_days', 7 );
    $dismiss_days = max( 1, min( 365, $dismiss_days ) );
    $key          = substr( md5( $label . '|' . $title . '|' . $text . '|' . $expires ), 0, 12 );
    $aria_label   = '' !== $title ? $title : 'Store announcement';
    ?>
    <aside class="jsd-promo" data-promo-panel data-promo-key="<?php echo esc_attr( $key ); ?>" data-promo-dismiss-days="<?php echo esc_attr( $dismiss_days ); ?>" aria-label="<?php echo esc_attr( $aria_label ); ?>" aria-hidden="true">
        <button type="button" class="jsd-promo__close" data-promo-close aria-label="Dismiss announcement">&times;</button>
        <span class="jsd-promo__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8Z"/><circle cx="7.5" cy="7.5" r="1.5"/></svg>
        </span>
        <div class="jsd-promo__body">
            <?php if ( '' !== $label ) : ?>
                <p class="jsd-promo__eyebrow"><?php echo esc_html( $label ); ?></p>
            <?php endif; ?>
            <?php if ( '' !== $title ) : ?>
                <p class="jsd-promo__title"><?php echo esc_html( $title ); ?></p>
            <?php endif; ?>
            <?php if ( '' !== $text ) : ?>
                <p class="jsd-promo__text"><?php echo esc_html( $text ); ?></p>
            <?php endif; ?>
            <?php if ( '' !== $cta_label && '' !== $cta_url ) : ?>
                <a class="btn btn--primary btn--sm jsd-promo__cta" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( $cta_label ); ?></a>
            <?php endif; ?>
        </div>
    </aside>
    <?php
}

