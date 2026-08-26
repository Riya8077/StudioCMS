<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$project_id = get_the_ID();

$client   = get_post_meta( $project_id, '_studiocms_client', true );
$location = get_post_meta( $project_id, '_studiocms_location', true );
$year     = get_post_meta( $project_id, '_studiocms_year', true );

$project_types = get_the_terms( $project_id, 'project_type' );
?>

<article <?php post_class( 'project-card' ); ?>>

    <a
        class="project-card__image-link"
        href="<?php the_permalink(); ?>"
        aria-label="<?php echo esc_attr( get_the_title() ); ?>"
    >
        <?php if ( has_post_thumbnail() ) : ?>
            <?php
            the_post_thumbnail(
                'large',
                array(
                    'class'   => 'project-card__image',
                    'loading' => 'lazy',
                )
            );
            ?>
        <?php endif; ?>
    </a>

    <div class="project-card__content">

        <div class="project-card__meta">

            <?php if ( ! empty( $project_types ) && ! is_wp_error( $project_types ) ) : ?>
                <span class="project-card__type">
                    <?php echo esc_html( $project_types[0]->name ); ?>
                </span>
            <?php endif; ?>

            <?php if ( $year ) : ?>
                <span class="project-card__year">
                    <?php echo esc_html( $year ); ?>
                </span>
            <?php endif; ?>

        </div>

        <h2 class="project-card__title">
            <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </h2>

        <?php if ( has_excerpt() ) : ?>
            <p class="project-card__excerpt">
                <?php echo esc_html( get_the_excerpt() ); ?>
            </p>
        <?php endif; ?>

        <?php if ( $location ) : ?>
            <p class="project-card__location">
                <?php echo esc_html( $location ); ?>
            </p>
        <?php endif; ?>

    </div>

</article>