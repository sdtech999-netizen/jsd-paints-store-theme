<?php
defined( 'ABSPATH' ) || exit;
get_header();

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$categories = jsd_shop_categories();
$available_packs = jsd_available_pack_sizes();
$pack_range_text = '';
$pack_list_text  = '';
if ( $available_packs ) {
    $pack_count      = count( $available_packs );
    $pack_range_text = 1 === $pack_count ? $available_packs[0] : $available_packs[0] . ' to ' . $available_packs[ $pack_count - 1 ];
    if ( 1 === $pack_count ) {
        $pack_list_text = $available_packs[0];
    } elseif ( 2 === $pack_count ) {
        $pack_list_text = $available_packs[0] . ' and ' . $available_packs[1];
    } else {
        $pack_list_text = implode( ', ', array_slice( $available_packs, 0, -1 ) ) . ' and ' . $available_packs[ $pack_count - 1 ];
    }
}
$term_link = function ( $slug ) use ( $shop_url ) {
    $term = get_term_by( 'slug', $slug, 'product_cat' );
    if ( $term ) {
        $link = get_term_link( $term );
        if ( ! is_wp_error( $link ) ) {
            return $link;
        }
    }
    return $shop_url;
};

$featured_all = function_exists( 'wc_get_products' ) ? wc_get_products( array(
    'status'     => 'publish',
    'featured'   => true,
    'limit'      => 12,
    'orderby'    => 'menu_order',
    'order'      => 'ASC',
    'visibility' => 'catalog',
) ) : array();
$bestsellers = array_values( array_filter( $featured_all, function ( $p ) {
    return $p && ! jsd_is_price_on_request( $p );
} ) );
$bestsellers = array_slice( $bestsellers, 0, 8 );

$premium_products = function_exists( 'wc_get_products' ) ? wc_get_products( array(
    'status'     => 'publish',
    'limit'      => 4,
    'orderby'    => 'menu_order',
    'order'      => 'ASC',
    'visibility' => 'catalog',
    'meta_query' => array(
        array(
            'key'   => '_jsd_range',
            'value' => 'premium',
        ),
    ),
) ) : array();

$hero_product = null;
$hero_product_setting = absint( jsd_get_option( 'hero_product_id', 0 ) );
if ( $hero_product_setting ) {
    $hero_product = wc_get_product( $hero_product_setting );
}
if ( ! $hero_product && $bestsellers ) {
    $hero_product = $bestsellers[0];
}
if ( ! $hero_product && $featured_all ) {
    $hero_product = $featured_all[0];
}
$hero_image = $hero_product ? jsd_product_image_data( $hero_product, 'medium_large', array(
    'sizes'   => '(max-width: 700px) 90vw, 220px',
    'loading' => 'eager',
    'eager'   => true,
) ) : array( 'html' => '', 'fit' => 'contain', 'is_pack' => false );

$hero_banner_id = absint( jsd_get_option( 'hero_image_id', 0 ) );
$hero_banner_alt = (string) jsd_get_option( 'hero_image_alt' );
if ( $hero_banner_id ) {
    $hero_banner_html = wp_get_attachment_image( $hero_banner_id, 'jsd-wide', false, array(
        'alt'           => $hero_banner_alt,
        'class'         => 'shop-hero__img',
        'loading'       => 'eager',
        'fetchpriority' => 'high',
        'decoding'      => 'async',
        'sizes'         => '(max-width: 960px) 100vw, 760px',
    ) );
} else {
    $hero_banner_html = jsd_media_image( 'interior-sage.jpg', $hero_banner_alt, 'shop-hero__img', 'jsd-wide', array(
        'loading'       => 'eager',
        'fetchpriority' => 'high',
        'sizes'         => '(max-width: 960px) 100vw, 760px',
    ) );
}
$hero_tile_image_id = absint( jsd_get_option( 'hero_tile_image_id', 0 ) );
$hero_tile_alt = (string) jsd_get_option( 'hero_tile_image_alt' );
if ( $hero_tile_image_id ) {
    $hero_tile_html = wp_get_attachment_image( $hero_tile_image_id, 'medium_large', false, array(
        'alt'      => $hero_tile_alt,
        'loading'  => 'lazy',
        'decoding' => 'async',
        'sizes'    => '(max-width: 700px) 100vw, 120px',
    ) );
} else {
    $hero_tile_html = jsd_media_image( 'editorial/ext-primer-house.webp', $hero_tile_alt, '', 'medium_large', array(
        'sizes' => '(max-width: 700px) 100vw, 120px',
    ) );
}

$purposes = array(
    'interior-paints',
    'exterior-paints',
    'damp-proof-waterproofing',
    'primers',
    'ceiling-paints',
    'speciality-coatings',
);

$hero_cta_primary_url = trim( (string) jsd_get_option( 'hero_cta_primary_url' ) );
if ( '' === $hero_cta_primary_url ) {
    $hero_cta_primary_url = $shop_url;
}
$hero_cta_secondary_url = trim( (string) jsd_get_option( 'hero_cta_secondary_url' ) );
if ( '' === $hero_cta_secondary_url ) {
    $hero_cta_secondary_url = '#categories';
}
$hero_tile_slug = (string) jsd_get_option( 'hero_tile_category_slug' );
if ( '' === $hero_tile_slug ) {
    $hero_tile_slug = 'primers';
}

$popular = $categories;
usort( $popular, function ( $a, $b ) {
    if ( $a->count === $b->count ) {
        return $a->term_id <=> $b->term_id;
    }
    return $b->count <=> $a->count;
} );
$popular = array_slice( $popular, 0, 4 );

$recent_reviews = get_comments( array(
    'post_type' => 'product',
    'status'    => 'approve',
    'number'    => 3,
) );
?>

<main id="main" class="home-main">

    <section class="shop-hero">
        <div class="container shop-hero__grid">
            <div class="shop-hero__main">
                <div class="shop-hero__copy">
                    <span class="pill pill--sun"><?php echo esc_html( jsd_get_option( 'hero_pill' ) ); ?></span>
                    <h1><?php echo esc_html( jsd_get_option( 'hero_title' ) ); ?></h1>
                    <p><?php echo esc_html( jsd_get_option( 'hero_text' ) ); ?></p>
                    <div class="shop-hero__cta">
                        <a class="btn btn--primary btn--lg" href="<?php echo esc_url( $hero_cta_primary_url ); ?>"><?php echo esc_html( jsd_get_option( 'hero_cta_primary_label' ) ); ?></a>
                        <a class="btn btn--ghost btn--lg" href="<?php echo esc_url( $hero_cta_secondary_url ); ?>"><?php echo esc_html( jsd_get_option( 'hero_cta_secondary_label' ) ); ?></a>
                    </div>
                    <ul class="shop-hero__trust">
                        <?php if ( '' !== $pack_range_text ) : ?>
                            <li><strong><?php echo esc_html( $pack_range_text ); ?></strong><span>Pack sizes</span></li>
                        <?php endif; ?>
                        <li><strong>Genuine JSD</strong><span>Authentic packs</span></li>
                        <li><strong>Pan-India</strong><span>PIN-confirmed delivery</span></li>
                    </ul>
                </div>
                <div class="shop-hero__visual">
                    <?php echo $hero_banner_html; ?>
                    <span class="shop-hero__tag"><?php echo esc_html( jsd_get_option( 'hero_tag' ) ); ?></span>
                </div>
            </div>

            <div class="shop-hero__side">
                <?php if ( $hero_product ) : ?>
                    <a class="hero-product" href="<?php echo esc_url( get_permalink( $hero_product->get_id() ) ); ?>">
                        <span class="hero-product__eyebrow"><?php echo esc_html( jsd_get_option( 'hero_product_badge' ) ); ?></span>
                        <span class="hero-product__img hero-product__img--<?php echo esc_attr( $hero_image['fit'] ); ?>">
                            <?php echo $hero_image['html']; ?>
                        </span>
                        <span class="hero-product__body">
                            <strong><?php echo esc_html( $hero_product->get_name() ); ?></strong>
                            <span class="hero-product__price"><?php echo wp_kses_post( jsd_product_price_html( $hero_product ) ); ?></span>
                            <span class="hero-product__cta">Shop now <span aria-hidden="true">&#8594;</span></span>
                        </span>
                    </a>
                <?php endif; ?>
                <a class="hero-tile" href="<?php echo esc_url( $term_link( $hero_tile_slug ) ); ?>">
                    <span class="hero-tile__img">
                        <?php echo $hero_tile_html; ?>
                    </span>
                    <span class="hero-tile__body">
                        <strong><?php echo esc_html( jsd_get_option( 'hero_tile_title' ) ); ?></strong>
                        <span><?php echo esc_html( jsd_get_option( 'hero_tile_link_label' ) ); ?> <span aria-hidden="true">&#8594;</span></span>
                    </span>
                </a>
            </div>
        </div>
    </section>

    <section class="section" id="categories">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Shop by category</span>
                    <h2><?php echo esc_html( jsd_get_option( 'home_categories_title' ) ); ?></h2>
                </div>
                <a class="section-link" href="<?php echo esc_url( $shop_url ); ?>">View all products <span aria-hidden="true">&#8594;</span></a>
            </div>
            <div class="cat-grid">
                <?php foreach ( $categories as $term ) :
                    $link = get_term_link( $term );
                    if ( is_wp_error( $link ) ) {
                        continue;
                    }
                ?>
                    <a class="cat-card" href="<?php echo esc_url( $link ); ?>">
                        <span class="cat-card__media">
                            <?php echo jsd_category_image_html( $term, 'medium_large' ); ?>
                        </span>
                        <span class="cat-card__body">
                            <strong><?php echo esc_html( $term->name ); ?></strong>
                            <span><?php echo esc_html( $term->count ); ?> product<?php echo 1 === (int) $term->count ? '' : 's'; ?> <em aria-hidden="true">&#8594;</em></span>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section section--tint" id="bestsellers">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Bestsellers</span>
                    <h2><?php echo esc_html( jsd_get_option( 'home_featured_title' ) ); ?></h2>
                    <p class="section-head__sub"><?php echo esc_html( jsd_get_option( 'home_featured_sub' ) ); ?></p>
                </div>
                <a class="section-link" href="<?php echo esc_url( $shop_url ); ?>">Shop all <span aria-hidden="true">&#8594;</span></a>
            </div>
            <div class="product-grid">
                <?php if ( $bestsellers ) : ?>
                    <?php foreach ( $bestsellers as $product ) : ?>
                        <?php echo jsd_get_product_card( $product ); ?>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p class="empty-note">Products are being added. Please check back shortly.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section" id="purpose">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Shop by purpose</span>
                    <h2><?php echo esc_html( jsd_get_option( 'home_purpose_title' ) ); ?></h2>
                    <p class="section-head__sub">Start with the surface and we will show you the matching range.</p>
                </div>
            </div>
            <div class="purpose-grid">
                <?php foreach ( $purposes as $purpose_slug ) :
                    $purpose_term = get_term_by( 'slug', $purpose_slug, 'product_cat' );
                    if ( ! $purpose_term ) {
                        continue;
                    }
                    $purpose_link = get_term_link( $purpose_term );
                    if ( is_wp_error( $purpose_link ) ) {
                        continue;
                    }
                    $purpose_image = jsd_category_image_html( $purpose_term, 'medium_large' );
                    $purpose_desc  = $purpose_term->description ? wp_trim_words( wp_strip_all_tags( $purpose_term->description ), 16, '…' ) : '';
                ?>
                    <a class="purpose-card" href="<?php echo esc_url( $purpose_link ); ?>">
                        <span class="purpose-card__img">
                            <?php echo $purpose_image; ?>
                        </span>
                        <span class="purpose-card__body">
                            <strong><?php echo esc_html( $purpose_term->name ); ?></strong>
                            <?php if ( '' !== $purpose_desc ) : ?><span><?php echo esc_html( $purpose_desc ); ?></span><?php endif; ?>
                            <em>Shop now <span aria-hidden="true">&#8594;</span></em>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section section--tint" id="premium">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Featured products</span>
                    <h2><?php echo esc_html( jsd_get_option( 'home_premium_title' ) ); ?></h2>
                    <p class="section-head__sub"><?php echo esc_html( jsd_get_option( 'home_premium_sub' ) ); ?></p>
                </div>
                <a class="section-link" href="<?php echo esc_url( add_query_arg( 'jsd_range', 'premium', $shop_url ) ); ?>">View premium range <span aria-hidden="true">&#8594;</span></a>
            </div>
            <div class="product-grid">
                <?php foreach ( $premium_products as $product ) : ?>
                    <?php echo jsd_get_product_card( $product ); ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section recent-section" data-recent-section hidden>
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Pick up where you left off</span>
                    <h2>Recently viewed</h2>
                </div>
            </div>
            <div class="product-grid" data-recent-grid></div>
        </div>
    </section>

    <section class="section section--tight" id="popular-categories">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Popular categories</span>
                    <h2>Most shopped ranges</h2>
                </div>
                <a class="section-link" href="<?php echo esc_url( $shop_url ); ?>">Browse all <span aria-hidden="true">&#8594;</span></a>
            </div>
            <div class="popular-grid">
                <?php foreach ( $popular as $term ) :
                    $link = get_term_link( $term );
                    if ( is_wp_error( $link ) ) {
                        continue;
                    }
                ?>
                    <a class="popular-card" href="<?php echo esc_url( $link ); ?>">
                        <span class="popular-card__icon"><?php echo jsd_category_icon( $term->slug ); ?></span>
                        <span class="popular-card__text">
                            <strong><?php echo esc_html( $term->name ); ?></strong>
                            <span><?php echo esc_html( $term->count ); ?> products</span>
                        </span>
                        <span class="popular-card__arrow" aria-hidden="true">&#8594;</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section benefits-band" id="benefits">
        <div class="container">
            <div class="benefit-grid">
                <div class="benefit-card">
                    <span class="benefit-card__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 4v6c0 4.5-3.4 7.4-8 8-4.6-.6-8-3.5-8-8V7l8-4Z"/><path d="m9 12 2 2 4-4"/></svg></span>
                    <h3>Genuine JSD products</h3>
                    <p>Authentic JSD packs from the JSD decorative paint range.</p>
                </div>
                <div class="benefit-card">
                    <span class="benefit-card__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3h10l1 5H6l1-5ZM6 8v13h12V8M9 12h6"/></svg></span>
                    <h3>Pack sizes for every job</h3>
                    <p><?php echo '' !== $pack_list_text ? 'Choose from ' . esc_html( $pack_list_text ) . ' options where available.' : 'Choose the pack size that matches your job.'; ?></p>
                </div>
                <div class="benefit-card">
                    <span class="benefit-card__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M7 15h4"/></svg></span>
                    <h3>Simple, secure checkout</h3>
                    <p>Pay online with UPI, cards or net banking through our payment gateway.</p>
                </div>
                <div class="benefit-card">
                    <span class="benefit-card__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h11v10H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/></svg></span>
                    <h3>Pan-India delivery</h3>
                    <p>Checkout covers all states and union territories, with PIN validation.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--tint" id="reviews">
        <div class="container">
            <div class="section-head">
                <div>
                    <span class="eyebrow">Customer reviews</span>
                    <h2>Genuine reviews only</h2>
                </div>
            </div>
            <?php if ( $recent_reviews ) : ?>
                <div class="review-grid">
                    <?php foreach ( $recent_reviews as $review ) : ?>
                        <blockquote class="review-card">
                            <div class="review-card__stars" aria-label="<?php echo esc_attr( (int) get_comment_meta( $review->comment_ID, 'rating', true ) ); ?> out of 5 stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
                            <p><?php echo esc_html( wp_trim_words( $review->comment_content, 32, '…' ) ); ?></p>
                            <cite><?php echo esc_html( $review->comment_author ); ?> &middot; <a href="<?php echo esc_url( get_permalink( $review->comment_post_ID ) ); ?>"><?php echo esc_html( get_the_title( $review->comment_post_ID ) ); ?></a></cite>
                        </blockquote>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="reviews-empty">
                    <span class="reviews-empty__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="m12 3 2.6 5.8 6.4.7-4.8 4.3 1.3 6.2L12 16.9 6.5 20l1.3-6.2L3 9.5l6.4-.7L12 3Z"/></svg>
                    </span>
                    <div>
                        <h3>No customer reviews published yet</h3>
                        <p>We only show genuine, verified feedback from customers. Once real reviews are shared, they will appear here.</p>
                    </div>
                    <a class="btn btn--outline" href="<?php echo esc_url( $shop_url ); ?>">Browse products</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="section" id="delivery">
        <div class="container">
            <div class="delivery-band">
                <div class="delivery-band__copy">
                    <span class="eyebrow">Nationwide delivery</span>
                    <h2><?php echo esc_html( jsd_get_option( 'delivery_title' ) ); ?></h2>
                    <p><?php echo esc_html( jsd_get_option( 'delivery_text' ) ); ?></p>
                    <form class="pin-form" data-pin-form novalidate>
                        <label class="sr-only" for="home-pin">PIN code</label>
                        <input id="home-pin" type="text" inputmode="numeric" maxlength="6" placeholder="Enter 6-digit PIN code" autocomplete="postal-code">
                        <button class="btn btn--primary" type="submit">Check PIN</button>
                    </form>
                    <p class="pin-message" data-pin-message aria-live="polite"></p>
                    <p class="delivery-band__fine"><?php echo esc_html( jsd_get_option( 'delivery_note' ) ); ?></p>
                </div>
                <ol class="delivery-steps">
                    <li><span>1</span><div><strong>Choose your paint and pack</strong><p>Prices and pack sizes are shown before you add to cart.</p></div></li>
                    <li><span>2</span><div><strong>Add your delivery PIN</strong><p>PIN format is validated on the product page, cart and checkout.</p></div></li>
                    <li><span>3</span><div><strong>We confirm before dispatch</strong><p>Courier serviceability and any delivery charge are confirmed by the JSD team.</p></div></li>
                </ol>
            </div>
        </div>
    </section>

    <section class="section section--tint" id="faq">
        <div class="container faq-layout">
            <div class="faq-layout__intro">
                <span class="eyebrow">Simple FAQs</span>
                <h2>Questions before you buy?</h2>
                <p>Still unsure which product or pack to choose? Our team can help.</p>
                <a class="btn btn--primary" href="<?php echo esc_url( jsd_whatsapp_link( 'Hello JSD Paints, I need help choosing a paint product.' ) ); ?>" target="_blank" rel="noopener">WhatsApp JSD Paints</a>
                <a class="faq-phone" href="<?php echo esc_url( jsd_phone_href( jsd_phone_primary() ) ); ?>">Or call <?php echo esc_html( jsd_phone_primary() ); ?></a>
            </div>
            <div class="faq-list">
                <div class="faq-item">
                    <button class="faq-q" type="button" aria-expanded="false">How do I choose the right pack size? <span>+</span></button>
                    <div class="faq-a"><p><?php echo '' !== $pack_list_text ? 'Most JSD products are available in ' . esc_html( $pack_list_text ) . ' packs.' : 'Each JSD product lists its available pack sizes.'; ?> Pick a pack on the product card or product page and the price updates instantly.</p></div>
                </div>
                <div class="faq-item">
                    <button class="faq-q" type="button" aria-expanded="false">Are the prices on the store final? <span>+</span></button>
                    <div class="faq-a"><p><?php echo esc_html( jsd_get_option( 'faq_price_answer' ) ); ?></p></div>
                </div>
                <div class="faq-item">
                    <button class="faq-q" type="button" aria-expanded="false">Do you deliver to my PIN code? <span>+</span></button>
                    <div class="faq-a"><p>Checkout accepts addresses from every Indian state and union territory. Your 6-digit PIN is validated and courier serviceability is confirmed by the JSD team before dispatch.</p></div>
                </div>
                <div class="faq-item">
                    <button class="faq-q" type="button" aria-expanded="false">Which payment methods can I use? <span>+</span></button>
                    <div class="faq-a"><p>Online checkout supports UPI, cards and net banking through our payment gateway integration. This local store also includes a clearly labelled UPI sandbox test mode for testing the full order journey.</p></div>
                </div>
                <div class="faq-item">
                    <button class="faq-q" type="button" aria-expanded="false">How do I track my order? <span>+</span></button>
                    <div class="faq-a"><p>Use the <a href="<?php echo esc_url( jsd_page_url( 'order-tracking' ) ); ?>">Track your order</a> page with your order number and billing email, or sign in to your account.</p></div>
                </div>
                <div class="faq-item">
                    <button class="faq-q" type="button" aria-expanded="false">Where can I find coverage and technical details? <span>+</span></button>
                    <div class="faq-a"><p>Coverage and drying time depend on the product, pack and surface. Refer to the pack label or request the current Technical Data Sheet from the JSD team before starting work.</p></div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
