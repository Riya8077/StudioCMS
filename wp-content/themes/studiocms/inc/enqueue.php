<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function studiocms_enqueue_assets() {

    $theme_version = wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'studiocms-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array(),
        $theme_version
    );

    wp_enqueue_script(
        'studiocms-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        $theme_version,
        true
    );
}
wp_localize_script(
    'studiocms-main',
    'studioCMS',
    array(
        'restUrl' => esc_url_raw(
            rest_url( 'studiocms/v1/projects' )
        ),
    )
);

add_action( 'wp_enqueue_scripts', 'studiocms_enqueue_assets' );
require_once get_template_directory() . '/inc/post-types.php';