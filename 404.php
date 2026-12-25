<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="page-main">
    <section class="page-header">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
                <span aria-current="page">Page not found</span>
            </nav>
            <h1>That page could not be found</h1>
            <p class="page-header__intro">The page you were looking for is not here. Browse the shop or head back to the store home.</p>
        </div>
    </section>
    <section class="section page-content">
        <div class="container">
            <div class="shop-empty">
                <h2>Looking for a product?</h2>
                <p>Browse JSD paints, primers and waterproofing, or use the search bar at the top of the page.</p>
                <div class="shop-empty__actions">
                    <a class="btn btn--primary" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">Browse products</a>
                    <a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to home</a>
                </div>
            </div>
        </div>
    </section>
</main>
<?php get_footer(); ?>
