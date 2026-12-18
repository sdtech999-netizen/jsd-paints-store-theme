<?php
defined( 'ABSPATH' ) || exit;
$shop_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$categories  = jsd_shop_categories();
$footer_cats = array_slice( $categories, 0, 5 );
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
            <?php echo jsd_media_image( 'jsd-logo.webp', 'JSD Paints', 'footer-logo', 'full' ); ?>
            <p class="footer-brand__note">Shop genuine JSD Paints online — interior and exterior paints, primers, waterproofing and speciality coatings with pack sizes from 1L to 20L.</p>
            <p class="footer-brand__legal">Jaskan SD Technologies India Pvt Ltd<br>No. 28, Ponappan Street, Vyasarpadi, Chennai, Tamil Nadu 600039</p>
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
            <a class="footer-phone" href="tel:+917305090651">+91 73050 90651</a>
            <a class="footer-phone" href="tel:+919150043873">+91 91500 43873</a>
            <p>Sales &amp; WhatsApp<br>Mon&ndash;Sat, business hours</p>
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

<?php echo jsd_mobile_cart_bar_html(); ?>
<div class="toast" data-toast role="status" aria-live="polite"></div>
<?php wp_footer(); ?>
</body>
</html>
