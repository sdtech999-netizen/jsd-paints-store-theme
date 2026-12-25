<?php
defined( 'ABSPATH' ) || exit;
get_header();

$shop_url    = wc_get_page_permalink( 'shop' );
$is_search   = is_search();
$is_taxonomy = is_product_taxonomy();
$term        = $is_taxonomy ? get_queried_object() : null;
$base_url    = jsd_shop_base_url();
$categories  = jsd_shop_categories();
$search_value = get_search_query();

$min_price  = isset( $_GET['min_price'] ) ? (float) wp_unslash( $_GET['min_price'] ) : 0;
$max_price  = isset( $_GET['max_price'] ) ? (float) wp_unslash( $_GET['max_price'] ) : 0;
$available_packs = jsd_available_pack_sizes();
$currency_symbol = function_exists( 'get_woocommerce_currency_symbol' ) ? get_woocommerce_currency_symbol() : '₹';
$active_pack = isset( $_GET['pack'] ) ? sanitize_text_field( wp_unslash( $_GET['pack'] ) ) : '';
if ( ! in_array( $active_pack, $available_packs, true ) ) {
    $active_pack = '';
}
$active_range = isset( $_GET['jsd_range'] ) ? sanitize_key( wp_unslash( $_GET['jsd_range'] ) ) : '';
if ( ! in_array( $active_range, array( 'economy', 'premium', 'enquire' ), true ) ) {
    $active_range = '';
}
$active_orderby = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : '';
$orderby_options = array(
    'menu_order' => 'Recommended',
    'price'      => 'Price: low to high',
    'price-desc' => 'Price: high to low',
    'title'      => 'Name A–Z',
    'date'       => 'Newest',
);
if ( ! isset( $orderby_options[ $active_orderby ] ) ) {
    $active_orderby = 'menu_order';
}

if ( $is_search ) {
    $heading = 'Search results for “' . $search_value . '”';
    $intro   = 'Products matching your search across the JSD Paints range.';
} elseif ( $is_taxonomy && $term ) {
    $heading = $term->name;
    $intro   = $term->description ? wp_strip_all_tags( $term->description ) : 'Explore products in this category.';
} else {
    $heading = 'Shop all paints';
    $intro   = 'Browse interior paints, exterior emulsions, primers, waterproofing and speciality coatings. Select a pack size and add to cart.';
}

$active_filters_count = ( $min_price > 0 ? 1 : 0 ) + ( $max_price > 0 ? 1 : 0 ) + ( $active_pack ? 1 : 0 ) + ( $active_range ? 1 : 0 );
$persist_args = array();
if ( $is_search ) {
    $persist_args['s'] = $search_value;
    $persist_args['post_type'] = 'product';
}
?>
<main id="main" class="shop-main">
    <section class="shop-header">
        <div class="container">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
                <?php if ( $is_taxonomy || $is_search ) : ?><a href="<?php echo esc_url( $shop_url ); ?>">Shop</a><span aria-hidden="true">/</span><?php endif; ?>
                <span aria-current="page"><?php echo esc_html( $is_taxonomy && $term ? $term->name : ( $is_search ? 'Search' : 'All products' ) ); ?></span>
            </nav>
            <div class="shop-header__row">
                <div>
                    <h1><?php echo esc_html( $heading ); ?></h1>
                    <p><?php echo esc_html( $intro ); ?></p>
                </div>
            </div>
            <nav class="shop-cats-mobile" aria-label="Product categories">
                <a class="cat-chip<?php echo ( ! $is_taxonomy && ! $is_search ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( $shop_url ); ?>">All</a>
                <?php foreach ( $categories as $cat ) :
                    $link = get_term_link( $cat );
                    if ( is_wp_error( $link ) ) {
                        continue;
                    }
                ?>
                    <a class="cat-chip<?php echo ( $is_taxonomy && $term && (int) $term->term_id === (int) $cat->term_id ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $cat->name ); ?></a>
                <?php endforeach; ?>
            </nav>
        </div>
    </section>

    <section class="section shop-content">
        <div class="container">
            <?php if ( function_exists( 'woocommerce_output_all_notices' ) ) { woocommerce_output_all_notices(); } ?>

            <div class="shop-layout">
                <aside class="shop-sidebar" id="shop-filters" data-shop-filters aria-label="Product filters">
                    <div class="shop-sidebar__mobile-head">
                        <strong>Filters</strong>
                        <button type="button" class="icon-btn" data-filter-close aria-label="Close filters">&times;</button>
                    </div>

                    <div class="filter-block">
                        <h2 class="filter-title">Categories</h2>
                        <ul class="cat-list">
                            <li>
                                <a class="<?php echo ( ! $is_taxonomy ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( $shop_url ); ?>">
                                    <span>All Products</span>
                                    <em><?php echo esc_html( wp_count_posts( 'product' )->publish ); ?></em>
                                </a>
                            </li>
                            <?php foreach ( $categories as $cat ) :
                                $link = get_term_link( $cat );
                                if ( is_wp_error( $link ) ) {
                                    continue;
                                }
                            ?>
                                <li>
                                    <a class="<?php echo ( $is_taxonomy && $term && (int) $term->term_id === (int) $cat->term_id ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( $link ); ?>">
                                        <span><?php echo esc_html( $cat->name ); ?></span>
                                        <em><?php echo esc_html( $cat->count ); ?></em>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <form class="filter-form" method="get" action="<?php echo esc_url( $base_url ); ?>">
                        <?php if ( $is_search ) : ?>
                            <input type="hidden" name="s" value="<?php echo esc_attr( $search_value ); ?>">
                            <input type="hidden" name="post_type" value="product">
                        <?php endif; ?>
                        <input type="hidden" name="orderby" value="<?php echo esc_attr( $active_orderby ); ?>">

                        <div class="filter-block">
                            <h2 class="filter-title">Price (<?php echo esc_html( $currency_symbol ); ?>)</h2>
                            <div class="price-inputs">
                                <label>
                                    <span class="sr-only">Minimum price</span>
                                    <input type="number" name="min_price" min="0" step="10" inputmode="numeric" placeholder="Min" value="<?php echo $min_price > 0 ? esc_attr( (int) $min_price ) : ''; ?>">
                                </label>
                                <span aria-hidden="true">–</span>
                                <label>
                                    <span class="sr-only">Maximum price</span>
                                    <input type="number" name="max_price" min="0" step="10" inputmode="numeric" placeholder="Max" value="<?php echo $max_price > 0 ? esc_attr( (int) $max_price ) : ''; ?>">
                                </label>
                            </div>
                        </div>

                        <div class="filter-block">
                            <h2 class="filter-title">Pack size</h2>
                            <div class="filter-pills">
                                <label><input type="radio" name="pack" value="" <?php checked( $active_pack, '' ); ?>><span>Any</span></label>
                                <?php foreach ( $available_packs as $pack ) : ?>
                                    <label><input type="radio" name="pack" value="<?php echo esc_attr( $pack ); ?>" <?php checked( $active_pack, $pack ); ?>><span><?php echo esc_html( $pack ); ?></span></label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="filter-block">
                            <h2 class="filter-title">Range</h2>
                            <div class="filter-pills filter-pills--stack">
                                <label><input type="radio" name="jsd_range" value="" <?php checked( $active_range, '' ); ?>><span>All ranges</span></label>
                                <label><input type="radio" name="jsd_range" value="economy" <?php checked( $active_range, 'economy' ); ?>><span>Economy</span></label>
                                <label><input type="radio" name="jsd_range" value="premium" <?php checked( $active_range, 'premium' ); ?>><span>Premium</span></label>
                                <label><input type="radio" name="jsd_range" value="enquire" <?php checked( $active_range, 'enquire' ); ?>><span>Price on request</span></label>
                            </div>
                        </div>

                        <div class="filter-actions">
                            <button class="btn btn--primary btn--block" type="submit">Apply filters</button>
                            <?php if ( $active_filters_count ) : ?>
                                <a class="filter-clear" href="<?php echo esc_url( $base_url ); ?>">Clear all filters</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </aside>

                <div class="shop-results">
                    <div class="shop-toolbar">
                        <div class="shop-toolbar__left">
                            <button class="btn btn--ghost btn--sm filter-toggle" type="button" data-filter-toggle aria-controls="shop-filters" aria-expanded="false">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>
                                Filters
                                <?php if ( $active_filters_count ) : ?><span class="filter-count"><?php echo esc_html( $active_filters_count ); ?></span><?php endif; ?>
                            </button>
                            <span class="result-count">
                                <?php
                                $found = isset( $GLOBALS['wp_query']->found_posts ) ? (int) $GLOBALS['wp_query']->found_posts : 0;
                                echo esc_html( number_format_i18n( $found ) . ' product' . ( 1 === $found ? '' : 's' ) );
                                ?>
                            </span>
                        </div>

                        <form class="shop-search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" role="search">
                            <label class="sr-only" for="shop-search-input">Search all products</label>
                            <input id="shop-search-input" type="search" name="s" value="<?php echo esc_attr( $search_value ); ?>" placeholder="Search products">
                            <input type="hidden" name="post_type" value="product">
                            <button type="submit" aria-label="Search products">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                            </button>
                        </form>

                        <form class="shop-sort" method="get" action="<?php echo esc_url( $base_url ); ?>">
                            <?php if ( $is_search ) : ?>
                                <input type="hidden" name="s" value="<?php echo esc_attr( $search_value ); ?>">
                                <input type="hidden" name="post_type" value="product">
                            <?php endif; ?>
                            <?php if ( $min_price > 0 ) : ?><input type="hidden" name="min_price" value="<?php echo esc_attr( (int) $min_price ); ?>"><?php endif; ?>
                            <?php if ( $max_price > 0 ) : ?><input type="hidden" name="max_price" value="<?php echo esc_attr( (int) $max_price ); ?>"><?php endif; ?>
                            <?php if ( $active_pack ) : ?><input type="hidden" name="pack" value="<?php echo esc_attr( $active_pack ); ?>"><?php endif; ?>
                            <?php if ( $active_range ) : ?><input type="hidden" name="jsd_range" value="<?php echo esc_attr( $active_range ); ?>"><?php endif; ?>
                            <label for="shop-orderby">Sort by</label>
                            <select id="shop-orderby" name="orderby" data-auto-submit>
                                <?php foreach ( $orderby_options as $value => $label ) : ?>
                                    <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $active_orderby, $value ); ?>><?php echo esc_html( $label ); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button class="btn btn--ghost btn--sm" type="submit">Go</button></noscript>
                        </form>
                    </div>

                    <?php if ( $active_filters_count ) : ?>
                        <div class="active-filters" aria-label="Active filters">
                            <?php if ( $min_price > 0 || $max_price > 0 ) : ?>
                                <a class="filter-chip" href="<?php echo esc_url( jsd_shop_filter_url( array_merge( $persist_args, array_filter( array( 'pack' => $active_pack, 'jsd_range' => $active_range ) ) ) ) ); ?>">
                                    Price: <?php echo esc_html( ( $min_price > 0 ? $currency_symbol . (int) $min_price : $currency_symbol . '0' ) . ' – ' . ( $max_price > 0 ? $currency_symbol . (int) $max_price : 'Any' ) ); ?> &times;
                                </a>
                            <?php endif; ?>
                            <?php if ( $active_pack ) : ?>
                                <a class="filter-chip" href="<?php echo esc_url( jsd_shop_filter_url( array_merge( $persist_args, array_filter( array( 'min_price' => $min_price > 0 ? (int) $min_price : '', 'max_price' => $max_price > 0 ? (int) $max_price : '', 'jsd_range' => $active_range ) ) ) ) ); ?>">
                                    Pack: <?php echo esc_html( $active_pack ); ?> &times;
                                </a>
                            <?php endif; ?>
                            <?php if ( $active_range ) : ?>
                                <a class="filter-chip" href="<?php echo esc_url( jsd_shop_filter_url( array_merge( $persist_args, array_filter( array( 'min_price' => $min_price > 0 ? (int) $min_price : '', 'max_price' => $max_price > 0 ? (int) $max_price : '', 'pack' => $active_pack ) ) ) ) ); ?>">
                                    Range: <?php echo esc_html( ucfirst( 'enquire' === $active_range ? 'price on request' : $active_range ) ); ?> &times;
                                </a>
                            <?php endif; ?>
                            <a class="filter-clear" href="<?php echo esc_url( $base_url ); ?>">Clear all</a>
                        </div>
                    <?php endif; ?>

                    <?php if ( have_posts() ) : ?>
                        <div class="product-grid">
                            <?php while ( have_posts() ) : the_post(); ?>
                                <?php
                                global $product;
                                $product = wc_get_product( get_the_ID() );
                                if ( $product ) {
                                    echo jsd_get_product_card( $product );
                                }
                                ?>
                            <?php endwhile; ?>
                        </div>

                        <?php
                        $max_pages = isset( $GLOBALS['wp_query']->max_num_pages ) ? (int) $GLOBALS['wp_query']->max_num_pages : 1;
                        $links = paginate_links( array(
                            'total'     => $max_pages,
                            'current'   => max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) ),
                            'prev_text' => '← Previous',
                            'next_text' => 'Next →',
                            'type'      => 'array',
                            'mid_size'  => 2,
                        ) );
                        if ( $links ) {
                            echo '<nav class="pagination" aria-label="Products pagination">' . wp_kses_post( implode( '', $links ) ) . '</nav>';
                        }
                        ?>
                    <?php else : ?>
                        <div class="shop-empty">
                            <span class="shop-empty__icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></svg>
                            </span>
                            <h2>No products found</h2>
                            <p>Try a different search, clear the filters or browse all JSD products.</p>
                            <div class="shop-empty__actions">
                                <a class="btn btn--primary" href="<?php echo esc_url( $shop_url ); ?>">Browse all products</a>
                                <?php if ( $is_search ) : ?><a class="btn btn--ghost" href="<?php echo esc_url( jsd_page_url( 'contact' ) ); ?>">Ask for help</a><?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
    <div class="filter-overlay" data-filter-overlay hidden></div>
</main>
<?php get_footer(); ?>
