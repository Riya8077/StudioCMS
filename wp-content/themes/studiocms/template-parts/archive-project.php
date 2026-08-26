<?php get_header(); ?>

<main id="primary" class="site-main projects-archive">

    <section class="projects-archive__header">
        <div class="site-container">

            <p class="section-label">
                <?php esc_html_e( 'Selected Work', 'studiocms' ); ?>
            </p>

            <h1 class="projects-archive__title">
                <?php post_type_archive_title(); ?>
            </h1>

            <p class="projects-archive__intro">
                <?php esc_html_e(
                    'Explore selected work across different creative disciplines.',
                    'studiocms'
                ); ?>
            </p>

        </div>
    </section>

    <section class="projects-archive__grid">
        <div class="site-container">

            <?php if ( have_posts() ) : ?>

                <div class="projects-grid">

                    <?php while ( have_posts() ) : ?>
                        <?php the_post(); ?>

                        <?php
                        get_template_part(
                            'template-parts/project',
                            'card'
                        );
                        ?>

                    <?php endwhile; ?>

                </div>

                <?php
                the_posts_pagination(
                    array(
                        'mid_size'  => 2,
                        'prev_text' => __( 'Previous', 'studiocms' ),
                        'next_text' => __( 'Next', 'studiocms' ),
                    )
                );
                ?>

            <?php else : ?>

                <p>
                    <?php esc_html_e( 'No projects found.', 'studiocms' ); ?>
                </p>

            <?php endif; ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>