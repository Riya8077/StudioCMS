<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<header class="site-header">
    <div class="site-container site-header__inner">

        <a
            class="site-brand"
            href="<?php echo esc_url( home_url( '/' ) ); ?>"
            aria-label="<?php esc_attr_e( 'Go to homepage', 'studiocms' ); ?>"
        >
            <?php bloginfo( 'name' ); ?>
        </a>

        <nav class="site-navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'studiocms' ); ?>">
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'fallback_cb'    => false,
                    'menu_class'     => 'site-navigation__menu',
                )
            );
            ?>
        </nav>

    </div>
</header>