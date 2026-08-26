<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function studiocms_project_meta_box() {

    add_meta_box(
        'studiocms_project_details',
        __( 'Project Details', 'studiocms' ),
        'studiocms_project_meta_box_callback',
        'project',
        'normal',
        'high'
    );
}

add_action( 'add_meta_boxes', 'studiocms_project_meta_box' );


function studiocms_project_meta_box_callback( $post ) {

    wp_nonce_field(
        'studiocms_save_project_meta',
        'studiocms_project_nonce'
    );

    $client = get_post_meta( $post->ID, '_studiocms_client', true );
    $location = get_post_meta( $post->ID, '_studiocms_location', true );
    $year = get_post_meta( $post->ID, '_studiocms_year', true );
    $url = get_post_meta( $post->ID, '_studiocms_project_url', true );

    ?>

    <p>
        <label for="studiocms_client">
            <?php esc_html_e( 'Client', 'studiocms' ); ?>
        </label>

        <input
            type="text"
            id="studiocms_client"
            name="studiocms_client"
            value="<?php echo esc_attr( $client ); ?>"
            class="widefat"
        >
    </p>

    <p>
        <label for="studiocms_location">
            <?php esc_html_e( 'Location', 'studiocms' ); ?>
        </label>

        <input
            type="text"
            id="studiocms_location"
            name="studiocms_location"
            value="<?php echo esc_attr( $location ); ?>"
            class="widefat"
        >
    </p>

    <p>
        <label for="studiocms_year">
            <?php esc_html_e( 'Project Year', 'studiocms' ); ?>
        </label>

        <input
            type="number"
            id="studiocms_year"
            name="studiocms_year"
            value="<?php echo esc_attr( $year ); ?>"
            min="1900"
            max="2100"
            class="widefat"
        >
    </p>

    <p>
        <label for="studiocms_project_url">
            <?php esc_html_e( 'Project URL', 'studiocms' ); ?>
        </label>

        <input
            type="url"
            id="studiocms_project_url"
            name="studiocms_project_url"
            value="<?php echo esc_url( $url ); ?>"
            class="widefat"
        >
    </p>

    <?php
}
function studiocms_save_project_meta( $post_id ) {

    if (
        ! isset( $_POST['studiocms_project_nonce'] ) ||
        ! wp_verify_nonce(
            sanitize_text_field(
                wp_unslash( $_POST['studiocms_project_nonce'] )
            ),
            'studiocms_save_project_meta'
        )
    ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['studiocms_client'] ) ) {
        update_post_meta(
            $post_id,
            '_studiocms_client',
            sanitize_text_field(
                wp_unslash( $_POST['studiocms_client'] )
            )
        );
    }

    if ( isset( $_POST['studiocms_location'] ) ) {
        update_post_meta(
            $post_id,
            '_studiocms_location',
            sanitize_text_field(
                wp_unslash( $_POST['studiocms_location'] )
            )
        );
    }

    if ( isset( $_POST['studiocms_year'] ) ) {
        update_post_meta(
            $post_id,
            '_studiocms_year',
            absint( $_POST['studiocms_year'] )
        );
    }

    if ( isset( $_POST['studiocms_project_url'] ) ) {
        update_post_meta(
            $post_id,
            '_studiocms_project_url',
            esc_url_raw(
                wp_unslash( $_POST['studiocms_project_url'] )
            )
        );
    }
}

add_action( 'save_post_project', 'studiocms_save_project_meta' );