<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function studiocms_register_project_rest_routes() {

    register_rest_route(
        'studiocms/v1',
        '/projects',
        array(
            'methods'             => WP_REST_Server::READABLE,
            'callback'            => 'studiocms_get_projects',
            'permission_callback' => '__return_true',
            'args'                => array(
                'type' => array(
                    'sanitize_callback' => 'sanitize_text_field',
                ),
                'page' => array(
                    'default'           => 1,
                    'sanitize_callback' => 'absint',
                ),
                'per_page' => array(
                    'default'           => 6,
                    'sanitize_callback' => 'absint',
                ),
            ),
        )
    );
}

add_action( 'rest_api_init', 'studiocms_register_project_rest_routes' );

function studiocms_get_projects( WP_REST_Request $request ) {

    $project_type = $request->get_param( 'type' );
    $page         = max( 1, absint( $request->get_param( 'page' ) ) );
    $per_page     = absint( $request->get_param( 'per_page' ) );

    if ( $per_page < 1 ) {
        $per_page = 6;
    }

    if ( $per_page > 20 ) {
        $per_page = 20;
    }

    $args = array(
        'post_type'      => 'project',
        'post_status'    => 'publish',
        'posts_per_page' => $per_page,
        'paged'          => $page,
    );

    if ( ! empty( $project_type ) && 'all' !== $project_type ) {

        $args['tax_query'] = array(
            array(
                'taxonomy' => 'project_type',
                'field'    => 'slug',
                'terms'    => $project_type,
            ),
        );
    }

    $query = new WP_Query( $args );

    $projects = array();

    foreach ( $query->posts as $project ) {

        $project_types = get_the_terms(
            $project->ID,
            'project_type'
        );

        $projects[] = array(
            'id'        => $project->ID,
            'title'     => get_the_title( $project->ID ),
            'excerpt'   => get_the_excerpt( $project->ID ),
            'permalink' => get_permalink( $project->ID ),
            'image'     => get_the_post_thumbnail_url(
                $project->ID,
                'large'
            ),
            'client'    => get_post_meta(
                $project->ID,
                '_studiocms_client',
                true
            ),
            'location'  => get_post_meta(
                $project->ID,
                '_studiocms_location',
                true
            ),
            'year'      => get_post_meta(
                $project->ID,
                '_studiocms_year',
                true
            ),
            'type'      => (
                ! empty( $project_types ) &&
                ! is_wp_error( $project_types )
            )
                ? array(
                    'name' => $project_types[0]->name,
                    'slug' => $project_types[0]->slug,
                )
                : null,
        );
    }

    return rest_ensure_response(
        array(
            'success'      => true,
            'projects'     => $projects,
            'current_page' => $page,
            'total_pages'  => (int) $query->max_num_pages,
            'total'        => (int) $query->found_posts,
        )
    );
}