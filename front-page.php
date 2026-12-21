<?php
defined( 'ABSPATH' ) || exit;
get_header();

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$categories = jsd_shop_categories();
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

$hero_product = jsd_get_product_by_slug( 'premium-royal-glossy-finish' );
if ( ! $hero_product && $bestsellers ) {
    $hero_product = $bestsellers[0];
}
$hero_image = $hero_product ? jsd_product_image_data( $hero_product, 'medium_large', array(
    'sizes'   => '(max-width: 700px) 90vw, 220px',
    'loading' => 'eager',
    'eager'   => true,
) ) : array( 'html' => '', 'fit' => 'contain', 'is_pack' => false );
$hero_price = $hero_product ? jsd_price_from_text( $hero_product ) : '';

$purposes = array(
    array(
        'title' => 'Interior walls',
        'desc'  => 'Emulsions and finishes for living rooms, bedrooms and more',
        'slug'  => 'interior-paints',
        'img'   => 'editorial/living-green.webp',
        'alt'   => 'Living room with a soft green painted wall',
    ),
    array(
        'title' => 'Exterior walls',
        'desc'  => 'Weather-ready emulsions for facades and outside walls',
        'slug'  => 'exterior-paints',
        'img'   => 'editorial/exterior-villa.webp',
        'alt'   => 'House exterior with freshly painted walls',
    ),
    array(
        'title' => 'Waterproofing &amp; damp proof',
        'desc'  => 'Terrace, roof and damp-proof coating options',
        'slug'  => 'damp-proof-waterproofing',
        'img'   => 'editorial/roof-terrace.webp',
        'alt'   => 'Worker applying a protective coating to a terrace',
    ),
    array(
        'title' => 'Surface preparation',
        'desc'  => 'Interior and exterior primers before the topcoat',
        'slug'  => 'primers',
        'img'   => 'editorial/painter-wall.webp',
        'alt'   => 'Painter preparing a wall with a roller',
    ),
    array(
        'title' => 'Ceilings',
        'desc'  => 'Smooth matte finishes for ceilings',
        'slug'  => 'ceiling-paints',
        'img'   => 'editorial/ceiling-white.webp',
        'alt'   => 'Bright room with a clean white ceiling',
    ),
    array(
        'title' => 'Floor &amp; speciality',
        'desc'  => 'Purpose-built coatings for specific surfaces',
        'slug'  => 'speciality-coatings',
        'img'   => 'editorial/floor-concrete.webp',
        'alt'   => 'Freshly coated concrete floor',
    ),
);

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
                    <span class="pill pill--sun">JSD Paints Online Store</span>
                    <h1>Buy JSD Paints online. Pick your pack. We deliver.</h1>
                    <p>Shop interior paints, exterior emulsions, primers and waterproofing with prices and pack sizes shown upfront. Check your PIN code and pay securely.</p>
                    <div class="shop-hero__cta">
                        <a class="btn btn--primary btn--lg" href="<?php echo esc_url( $shop_url ); ?>">Shop all paints</a>
                        <a class="btn btn--ghost btn--lg" href="#categories">Shop by category</a>
                    </div>
                    <ul class="shop-hero__trust">
                        <li><strong>1L to 20L</strong><span>Pack sizes</span></li>
                        <li><strong>Genuine JSD</strong><span>Authentic packs</span></li>
                        <li><strong>Pan-India</strong><span>PIN-confirmed delivery</span></li>
                    </ul>
                </div>
                <div class="shop-hero__visual">
                    <?php echo jsd_media_image( 'interior-sage.jpg', 'A freshly painted living room with sage green walls', 'shop-hero__img', 'jsd-wide', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
                    <span class="shop-hero__tag">Interior &amp; exterior paints</span>
                </div>
            </div>

            <div class="shop-hero__side">
                <?php if ( $hero_product ) : ?>
                    <a class="hero-product" href="<?php echo esc_url( get_permalink( $hero_product->get_id() ) ); ?>">
                        <span class="hero-product__eyebrow">Bestseller</span>
                        <span class="hero-product__img hero-product__img--<?php echo esc_attr( $hero_image['fit'] ); ?>">
                            <?php echo $hero_image['html']; ?>
                        </span>
                        <span class="hero-product__body">
                            <strong><?php echo esc_html( $hero_product->get_name() ); ?></strong>
                            <span class="hero-product__price"><?php echo esc_html( $hero_price ); ?></span>
                            <span class="hero-product__cta">Shop now <span aria-hidden="true">&#8594;</span></span>
                        </span>
                    </a>
                <?php endif; ?>
                <a class="hero-tile" href="<?php echo esc_url( $term_link( 'primers' ) ); ?>">
                    <span class="hero-tile__img">
                        <?php echo jsd_media_image( 'editorial/ext-primer-house.webp', 'Exterior primer being applied to a house', '', 'medium_large' ); ?>
                    </span>
                    <span class="hero-tile__body">
                        <strong>Starting a new paint job?</strong>
                        <span>Shop primers <span aria-hidden="true">&#8594;</span></span>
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
                    <h2>Find the right paint for the job</h2>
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
                    <h2>Popular JSD paints</h2>
                    <p class="section-head__sub">Real prices and pack sizes on every card. Choose a pack and add to cart.</p>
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
                    <h2>What are you painting?</h2>
                    <p class="section-head__sub">Start with the surface and we will show you the matching range.</p>
                </div>
            </div>
            <div class="purpose-grid">
                <?php foreach ( $purposes as $item ) : ?>
                    <a class="purpose-card" href="<?php echo esc_url( $term_link( $item['slug'] ) ); ?>">
                        <span class="purpose-card__img">
                            <?php echo jsd_media_image( $item['img'], $item['alt'], '', 'medium_large' ); ?>
                        </span>
                        <span class="purpose-card__body">
                            <strong><?php echo wp_kses_post( $item['title'] ); ?></strong>
                            <span><?php echo esc_html( $item['desc'] ); ?></span>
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
                    <h2>Premium picks</h2>
                    <p class="section-head__sub">Explore the premium JSD range for a distinct finish and product story.</p>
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
                    <p>Choose from 1L, 4L, 10L and 20L options where available.</p>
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
                    <h2>Delivering across India</h2>
                    <p>We accept addresses from all 36 states and union territories. Enter your PIN code to validate it now — courier serviceability is confirmed before dispatch.</p>
                    <form class="pin-form" data-pin-form novalidate>
                        <label class="sr-only" for="home-pin">PIN code</label>
                        <input id="home-pin" type="text" inputmode="numeric" maxlength="6" placeholder="Enter 6-digit PIN code" autocomplete="postal-code">
                        <button class="btn btn--primary" type="submit">Check PIN</button>
                    </form>
                    <p class="pin-message" data-pin-message aria-live="polite"></p>
                    <p class="delivery-band__fine">Shipping charges are weight-based when configured and are shown at checkout. We do not promise delivery to a PIN code unless courier serviceability is confirmed.</p>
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
                <a class="faq-phone" href="tel:+917305090651">Or call +91 73050 90651</a>
            </div>
            <div class="faq-list">
                <div class="faq-item">
                    <button class="faq-q" type="button" aria-expanded="false">How do I choose the right pack size? <span>+</span></button>
                    <div class="faq-a"><p>Most JSD products are available in 1L, 4L, 10L and 20L packs. Pick a pack on the product card or product page and the price updates instantly.</p></div>
                </div>
                <div class="faq-item">
                    <button class="faq-q" type="button" aria-expanded="false">Are the prices on the store final? <span>+</span></button>
                    <div class="faq-a"><p>Product prices are based on the JSD price list dated 09-05-2026 and are indicative. GST, freight, minimum order conditions and current availability are confirmed before your order is dispatched.</p></div>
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
