<?php get_header(); ?>

<main id="primary" class="site-main">
    <div class="site-container">

        <?php if ( have_posts() ) : ?>

            <?php while ( have_posts() ) : ?>
                <?php the_post(); ?>

                <article <?php post_class(); ?>>
                    <h1><?php the_title(); ?></h1>

                    <?php the_content(); ?>
                </article>

            <?php endwhile; ?>

        <?php else : ?>

            <p><?php esc_html_e( 'No content found.', 'studiocms' ); ?></p>

        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>