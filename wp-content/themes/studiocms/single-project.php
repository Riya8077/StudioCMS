<?php get_header(); ?>

<main id="primary" class="site-main single-project">

<?php while ( have_posts() ) : ?>
    <?php the_post(); ?>

    <?php
    $project_id = get_the_ID();

    $client   = get_post_meta( $project_id, '_studiocms_client', true );
    $location = get_post_meta( $project_id, '_studiocms_location', true );
    $year     = get_post_meta( $project_id, '_studiocms_year', true );
    $url      = get_post_meta( $project_id, '_studiocms_project_url', true );

    $project_types = get_the_terms( $project_id, 'project_type' );
    ?>

    <article <?php post_class( 'project-single' ); ?>>

        <header class="project-single__header">
            <div class="site-container">

                <?php if ( ! empty( $project_types ) && ! is_wp_error( $project_types ) ) : ?>
                    <p class="section-label">
                        <?php echo esc_html( $project_types[0]->name ); ?>
                    </p>
                <?php endif; ?>

                <h1 class="project-single__title">
                    <?php the_title(); ?>
                </h1>

            </div>
        </header>

        <?php if ( has_post_thumbnail() ) : ?>
            <div class="project-single__hero">
                <?php
                the_post_thumbnail(
                    'full',
                    array(
                        'class' => 'project-single__image',
                    )
                );
                ?>
            </div>
        <?php endif; ?>

        <section class="project-single__details">
            <div class="site-container project-single__details-grid">

                <div class="project-single__meta">

                    <?php if ( $client ) : ?>
                        <div>
                            <span>Client</span>
                            <strong><?php echo esc_html( $client ); ?></strong>
                        </div>
                    <?php endif; ?>

                    <?php if ( $location ) : ?>
                        <div>
                            <span>Location</span>
                            <strong><?php echo esc_html( $location ); ?></strong>
                        </div>
                    <?php endif; ?>

                    <?php if ( $year ) : ?>
                        <div>
                            <span>Year</span>
                            <strong><?php echo esc_html( $year ); ?></strong>
                        </div>
                    <?php endif; ?>

                    <?php if ( $url ) : ?>
                        <div>
                            <a
                                href="<?php echo esc_url( $url ); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <?php esc_html_e( 'Visit Project', 'studiocms' ); ?>
                            </a>
                        </div>
                    <?php endif; ?>

                </div>

                <div class="project-single__content">
                    <?php the_content(); ?>
                </div>

            </div>
        </section>

    </article>

<?php endwhile; ?>

</main>

<?php get_footer(); ?>