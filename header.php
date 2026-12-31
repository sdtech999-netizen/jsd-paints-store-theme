<?php
defined( 'ABSPATH' ) || exit;
$shop_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$cart_url    = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
$account_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );
$categories  = jsd_shop_categories();
$custom_logo_id = get_theme_mod( 'custom_logo' );
$announcement_enabled   = (int) jsd_get_option( 'announcement_enabled', 1 );
$announcement_text      = trim( (string) jsd_get_option( 'announcement_text' ) );
$announcement_note      = trim( (string) jsd_get_option( 'announcement_note' ) );
$announcement_cta_label = trim( (string) jsd_get_option( 'announcement_cta_label' ) );
$announcement_cta_url   = trim( (string) jsd_get_option( 'announcement_cta_url' ) );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header" data-site-header>
    <?php if ( $announcement_enabled ) : ?>
    <div class="header-top">
        <div class="container header-top__inner">
            <p class="header-top__msg">
                <span class="header-top__dot" aria-hidden="true"></span>
                <?php if ( '' !== $announcement_text ) : ?>
                    <span class="header-top__text"><?php echo esc_html( $announcement_text ); ?></span>
                <?php endif; ?>
                <?php if ( '' !== $announcement_note ) : ?>
                    <span class="header-top__note">&middot; <?php echo esc_html( $announcement_note ); ?></span>
                <?php endif; ?>
                <?php if ( '' !== $announcement_cta_label && '' !== $announcement_cta_url ) : ?>
                    <a class="header-top__cta" href="<?php echo esc_url( $announcement_cta_url ); ?>"><?php echo esc_html( $announcement_cta_label ); ?></a>
                <?php endif; ?>
            </p>
            <div class="header-top__links">
                <a href="<?php echo esc_url( jsd_page_url( 'order-tracking' ) ); ?>">Track order</a>
                <a href="<?php echo esc_url( jsd_page_url( 'faqs' ) ); ?>">Help &amp; FAQs</a>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="header-main">
        <div class="container header-main__inner">
            <button class="menu-btn js-menu-toggle" type="button" aria-controls="jsd-mobile-menu" aria-expanded="false" aria-label="Open menu">
                <span></span><span></span><span></span>
            </button>

            <a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="JSD Paints store home">
                <?php
                if ( $custom_logo_id ) {
                    echo wp_get_attachment_image( $custom_logo_id, 'full', false, array( 'alt' => 'JSD Paints', 'class' => 'site-logo__img' ) );
                } else {
                    echo jsd_media_image( 'jsd-logo.webp', 'JSD Paints', 'site-logo__img', 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) );
                }
                ?>
                <span class="site-logo__tag">Paint Store</span>
            </a>

            <form class="header-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-search-form>
                <label class="sr-only" for="site-search">Search products</label>
                <span class="header-search__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                </span>
                <input id="site-search" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Search paints, primers, waterproofing&hellip;" autocomplete="off" data-search-input>
                <input type="hidden" name="post_type" value="product">
                <button class="header-search__btn" type="submit">Search</button>
                <div class="search-suggest" data-search-suggest hidden></div>
            </form>

            <form class="pin-mobile" data-pin-form novalidate>
                <span class="pin-mobile__label" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    Deliver to
                </span>
                <input type="text" inputmode="numeric" maxlength="6" placeholder="Enter PIN code" aria-label="Delivery PIN code" autocomplete="postal-code">
                <button type="submit">Check</button>
                <p class="pin-mobile__msg" data-pin-message aria-live="polite"></p>
            </form>

            <div class="header-actions">
                <form class="pin-mini" data-pin-form novalidate>
                    <span class="pin-mini__label">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                        Deliver to
                    </span>
                    <div class="pin-mini__control">
                        <input type="text" inputmode="numeric" maxlength="6" placeholder="PIN code" aria-label="Delivery PIN code" autocomplete="postal-code">
                        <button type="submit">Check</button>
                    </div>
                    <p class="pin-mini__msg" data-pin-message aria-live="polite"></p>
                </form>

                <a class="header-action header-action--account" href="<?php echo esc_url( $account_url ); ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                    <span>Account</span>
                </a>

                <a class="header-action header-action--cart" href="<?php echo esc_url( $cart_url ); ?>" data-cart-toggle aria-label="Open shopping cart">
                    <span class="header-action__icon">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14l1.2 13H3.8L5 7Z"/><path d="M9 7V5.5a3 3 0 0 1 6 0V7"/></svg>
                        <span class="jsd-cart-count"><?php echo esc_html( jsd_cart_count() ); ?></span>
                    </span>
                    <span class="header-action__text">Cart</span>
                </a>
            </div>
        </div>
    </div>

    <nav class="cat-nav" aria-label="Shop categories">
        <div class="container cat-nav__inner">
            <a class="cat-nav__all" href="<?php echo esc_url( $shop_url ); ?>">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                All Products
            </a>
            <?php foreach ( $categories as $cat ) :
                $link = get_term_link( $cat );
                if ( is_wp_error( $link ) ) {
                    continue;
                }
            ?>
                <a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $cat->name ); ?></a>
            <?php endforeach; ?>
            <a class="cat-nav__premium" href="<?php echo esc_url( add_query_arg( 'jsd_range', 'premium', $shop_url ) ); ?>">Premium Range</a>
        </div>
    </nav>

    <div class="mobile-menu" id="jsd-mobile-menu" data-mobile-menu>
        <div class="container">
            <div class="mobile-menu__head">
                <strong>Browse JSD Paints</strong>
                <button type="button" class="mobile-menu__close js-menu-toggle" aria-label="Close menu">&times;</button>
            </div>
            <nav class="mobile-menu__cats" aria-label="Mobile categories">
                <a class="mobile-menu__all" href="<?php echo esc_url( $shop_url ); ?>">All Products</a>
                <?php foreach ( $categories as $cat ) :
                    $link = get_term_link( $cat );
                    if ( is_wp_error( $link ) ) {
                        continue;
                    }
                ?>
                    <a href="<?php echo esc_url( $link ); ?>">
                        <?php echo jsd_category_icon( $cat->slug ); ?>
                        <span><?php echo esc_html( $cat->name ); ?></span>
                        <em><?php echo esc_html( $cat->count ); ?></em>
                    </a>
                <?php endforeach; ?>
            </nav>
            <div class="mobile-menu__links">
                <a href="<?php echo esc_url( $account_url ); ?>">My account</a>
                <a href="<?php echo esc_url( jsd_page_url( 'order-tracking' ) ); ?>">Track your order</a>
                <a href="<?php echo esc_url( jsd_page_url( 'faqs' ) ); ?>">Help &amp; FAQs</a>
            </div>
        </div>
    </div>
</header>
