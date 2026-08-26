<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function studiocms_register_project_taxonomy() {

    $labels = array(
        'name'              => __( 'Project Types', 'studiocms' ),
        'singular_name'     => __( 'Project Type', 'studiocms' ),
        'search_items'      => __( 'Search Project Types', 'studiocms' ),
        'all_items'         => __( 'All Project Types', 'studiocms' ),
        'edit_item'         => __( 'Edit Project Type', 'studiocms' ),
        'update_item'       => __( 'Update Project Type', 'studiocms' ),
        'add_new_item'      => __( 'Add New Project Type', 'studiocms' ),
        'new_item_name'     => __( 'New Project Type', 'studiocms' ),
        'menu_name'         => __( 'Project Types', 'studiocms' ),
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'show_in_rest'      => true,

        'rewrite' => array(
            'slug' => 'project-type',
        ),
    );

    register_taxonomy(
        'project_type',
        array( 'project' ),
        $args
    );
}

add_action( 'init', 'studiocms_register_project_taxonomy' );