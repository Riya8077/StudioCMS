<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function studiocms_register_project_post_type() {

    $labels = array(
        'name'               => __( 'Projects', 'studiocms' ),
        'singular_name'      => __( 'Project', 'studiocms' ),
        'menu_name'          => __( 'Projects', 'studiocms' ),
        'name_admin_bar'     => __( 'Project', 'studiocms' ),
        'add_new'            => __( 'Add New', 'studiocms' ),
        'add_new_item'       => __( 'Add New Project', 'studiocms' ),
        'new_item'           => __( 'New Project', 'studiocms' ),
        'edit_item'          => __( 'Edit Project', 'studiocms' ),
        'view_item'          => __( 'View Project', 'studiocms' ),
        'all_items'          => __( 'All Projects', 'studiocms' ),
        'search_items'       => __( 'Search Projects', 'studiocms' ),
        'not_found'          => __( 'No projects found.', 'studiocms' ),
        'not_found_in_trash' => __( 'No projects found in Trash.', 'studiocms' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-portfolio',

        'supports'           => array(
            'title',
            'editor',
            'thumbnail',
            'excerpt',
        ),

        'has_archive'        => true,
        'rewrite'            => array(
            'slug' => 'projects',
        ),

        'menu_position'      => 20,
        'show_in_nav_menus'  => true,
        'exclude_from_search'=> false,
    );

    register_post_type( 'project', $args );
}

add_action( 'init', 'studiocms_register_project_post_type' );