<?php get_header(); ?>

<main id="primary" class="site-main">

    <section class="hero">
        <div class="site-container">

            <p class="hero__eyebrow">
                <?php esc_html_e( 'Creative Studio CMS', 'studiocms' ); ?>
            </p>

            <h1 class="hero__title">
                <?php esc_html_e( 'Create. Manage. Showcase.', 'studiocms' ); ?>
            </h1>

            <p class="hero__description">
                <?php esc_html_e(
                    'A custom WordPress platform for modern creative studios.',
                    'studiocms'
                ); ?>
            </p>

        </div>
    </section>

</main>

<?php get_footer(); ?>