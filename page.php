<?php
defined( 'ABSPATH' ) || exit;
get_header();
$is_woo      = function_exists( 'is_woocommerce' ) && ( is_cart() || is_checkout() || is_account_page() );
$is_cart     = function_exists( 'is_cart' ) && is_cart();
$is_checkout = function_exists( 'is_checkout' ) && is_checkout();
$is_account  = function_exists( 'is_account_page' ) && is_account_page();
$is_received = function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' );
$step        = $is_cart ? 1 : ( $is_checkout ? ( $is_received ? 3 : 2 ) : 0 );
$page_heading = $is_received ? 'Order confirmed' : get_the_title();
?>
<main id="main" class="page-main<?php echo $is_woo ? ' page-main--woo' : ''; ?>">
    <?php while ( have_posts() ) : the_post(); ?>
        <section class="page-header<?php echo $is_woo ? ' page-header--woo' : ''; ?>">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
                    <span aria-current="page"><?php echo esc_html( $page_heading ); ?></span>
                </nav>
                <?php if ( $step ) : ?>
                    <ol class="checkout-steps" aria-label="Checkout progress">
                        <li class="<?php echo $step >= 1 ? 'is-active' : ''; ?><?php echo $step > 1 ? ' is-done' : ''; ?>"><span>1</span> Cart</li>
                        <li class="<?php echo $step >= 2 ? 'is-active' : ''; ?><?php echo $step > 2 ? ' is-done' : ''; ?>"><span>2</span> Details &amp; payment</li>
                        <li class="<?php echo $step >= 3 ? 'is-active' : ''; ?>"><span>3</span> Confirmation</li>
                    </ol>
                <?php endif; ?>
                <h1><?php echo esc_html( $page_heading ); ?></h1>
                <?php if ( has_excerpt() ) : ?><p class="page-header__intro"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
            </div>
        </section>
        <section class="section page-content<?php echo $is_woo ? ' page-content--woo' : ' page-content--prose'; ?>">
            <div class="container">
                <?php the_content(); ?>
            </div>
        </section>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
