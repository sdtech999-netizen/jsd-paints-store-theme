<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="page-main">
    <?php while ( have_posts() ) : the_post(); ?>
        <section class="page-header">
            <div class="container">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span aria-hidden="true">/</span>
                    <span aria-current="page"><?php the_title(); ?></span>
                </nav>
                <h1><?php the_title(); ?></h1>
            </div>
        </section>
        <section class="section page-content page-content--prose">
            <div class="container">
                <article class="post-single">
                    <?php if ( has_post_thumbnail() ) : ?><div class="post-single__image"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
                    <?php the_content(); ?>
                </article>
            </div>
        </section>
    <?php endwhile; ?>
</main>
<?php get_footer(); ?>
