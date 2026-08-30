<?php
get_header();
?>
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

<?php endif; ?>
</main>

<?php get_footer(); ?>