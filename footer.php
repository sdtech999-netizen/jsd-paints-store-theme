<?php
defined( 'ABSPATH' ) || exit;
$shop_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$categories  = jsd_shop_categories();
$footer_cats = array_slice( $categories, 0, 5 );
$footer_logo_id = get_theme_mod( 'custom_logo' );
$phone_primary = trim( (string) jsd_phone_primary() );
$phone_secondary = trim( (string) jsd_phone_secondary() );
$contact_email = trim( (string) jsd_contact_email() );
$socials = array(
    'Instagram' => (string) jsd_get_option( 'social_instagram' ),
    'Facebook'  => (string) jsd_get_option( 'social_facebook' ),
    'YouTube'   => (string) jsd_get_option( 'social_youtube' ),
    'LinkedIn'  => (string) jsd_get_option( 'social_linkedin' ),
);
$socials = array_filter( $socials, function ( $url ) { return '' !== trim( (string) $url ); } );
?>
<div class="drawer-overlay" data-cart-overlay hidden></div>
<aside class="mini-cart-drawer" id="jsd-mini-cart" aria-label="Shopping cart" aria-hidden="true">
    <div class="mini-cart-drawer__head">
        <h2>Your Cart <span class="mini-cart-drawer__count"><span class="jsd-cart-count"><?php echo esc_html( jsd_cart_count() ); ?></span></span></h2>
        <button type="button" class="mini-cart-drawer__close" data-cart-close aria-label="Close cart">&times;</button>
    </div>
    <div class="jsd-mini-cart-body">
        <?php echo jsd_mini_cart_html(); ?>
    </div>
</aside>

<footer class="site-footer">
    <div class="container footer-top">
        <div class="footer-brand">
            <?php
            if ( $footer_logo_id ) {
                echo wp_get_attachment_image( $footer_logo_id, 'full', false, array( 'alt' => 'JSD Paints', 'class' => 'footer-logo' ) );
            } else {
                echo jsd_media_image( 'jsd-logo.webp', 'JSD Paints', 'footer-logo', 'full' );
            }
            ?>
            <p class="footer-brand__note"><?php echo esc_html( jsd_get_option( 'footer_note' ) ); ?></p>
            <p class="footer-brand__legal"><?php echo nl2br( esc_html( jsd_get_option( 'contact_address' ) ) ); ?></p>
            <?php if ( $socials ) : ?>
                <div class="footer-social">
                    <?php foreach ( $socials as $label => $url ) : ?>
                        <a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $label ); ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="footer-col">
            <h3>Shop</h3>
            <a href="<?php echo esc_url( $shop_url ); ?>">All products</a>
            <?php foreach ( $footer_cats as $cat ) :
                $link = get_term_link( $cat );
                if ( is_wp_error( $link ) ) {
                    continue;
                }
            ?>
                <a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $cat->name ); ?></a>
            <?php endforeach; ?>
        </div>
        <div class="footer-col">
            <h3>Help</h3>
            <a href="<?php echo esc_url( jsd_page_url( 'contact' ) ); ?>">Contact us</a>
            <a href="<?php echo esc_url( jsd_page_url( 'faqs' ) ); ?>">FAQs</a>
            <a href="<?php echo esc_url( jsd_page_url( 'shipping-policy' ) ); ?>">Shipping &amp; delivery</a>
            <a href="<?php echo esc_url( jsd_page_url( 'refund-policy' ) ); ?>">Returns &amp; refunds</a>
            <a href="<?php echo esc_url( jsd_page_url( 'order-tracking' ) ); ?>">Track your order</a>
        </div>
        <div class="footer-col footer-col--contact">
            <h3>Talk to us</h3>
            <?php if ( '' !== $phone_primary ) : ?>
                <a class="footer-phone" href="<?php echo esc_url( jsd_phone_href( $phone_primary ) ); ?>"><?php echo esc_html( $phone_primary ); ?></a>
            <?php endif; ?>
            <?php if ( '' !== $phone_secondary ) : ?>
                <a class="footer-phone" href="<?php echo esc_url( jsd_phone_href( $phone_secondary ) ); ?>"><?php echo esc_html( $phone_secondary ); ?></a>
            <?php endif; ?>
            <?php if ( '' !== $contact_email ) : ?>
                <a class="footer-phone" href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>"><?php echo esc_html( $contact_email ); ?></a>
            <?php endif; ?>
            <p><?php echo nl2br( esc_html( jsd_get_option( 'footer_hours' ) ) ); ?></p>
            <div class="footer-pay">
                <span>UPI</span><span>Cards</span><span>Net banking</span>
            </div>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> JSD Paints. All rights reserved.</span>
        <span class="footer-bottom__links">
            <a href="<?php echo esc_url( jsd_page_url( 'privacy-policy' ) ); ?>">Privacy</a>
            <a href="<?php echo esc_url( jsd_page_url( 'terms-and-conditions' ) ); ?>">Terms</a>
            <a href="<?php echo esc_url( jsd_page_url( 'shipping-policy' ) ); ?>">Shipping</a>
            <a href="<?php echo esc_url( jsd_page_url( 'refund-policy' ) ); ?>">Returns</a>
        </span>
    </div>
</footer>

<?php jsd_render_promo_panel(); ?>
<?php echo jsd_mobile_cart_bar_html(); ?>
<div class="toast" data-toast role="status" aria-live="polite"></div>
<?php wp_footer(); ?>
</body>
</html>
