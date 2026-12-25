<?php
defined( 'ABSPATH' ) || exit;
get_header();
if ( is_search() ) {
    $heading = 'Search results for “' . get_search_query() . '”';
} elseif ( is_archive() ) {
    $heading = wp_strip_all_tags( get_the_archive_title() );
} else {
    $heading = 'Journal';
}
?>
<main id="main" class="page-main">
    <section class="page-header">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
                <span aria-current="page"><?php echo esc_html( $heading ); ?></span>
            </nav>
            <h1><?php echo esc_html( $heading ); ?></h1>
        </div>
    </section>
    <section class="section page-content">
        <div class="container">
            <?php if ( have_posts() ) : ?>
                <div class="post-list">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <article <?php post_class( 'post-card' ); ?>>
                            <?php if ( has_post_thumbnail() ) : ?><a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large' ); ?></a><?php endif; ?>
                            <div>
                                <p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p>
                                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                                <?php the_excerpt(); ?>
                                <a class="section-link" href="<?php the_permalink(); ?>">Read more <span aria-hidden="true">&#8594;</span></a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                <?php the_posts_pagination( array( 'prev_text' => '← Previous', 'next_text' => 'Next →' ) ); ?>
            <?php else : ?>
                <div class="shop-empty">
                    <h2>Nothing found</h2>
                    <p>Try a different search or browse the shop.</p>
                    <a class="btn btn--primary" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ); ?>">Browse products</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php get_footer(); ?>
