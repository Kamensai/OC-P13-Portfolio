<?php

function mota_enqueue_photo_scripts() {
    if ( is_front_page() ) {
        wp_enqueue_script(
            'mota-photo-filters',
            get_template_directory_uri() . '/assets/js/photo-filter.js',
            array(),
            filemtime( get_template_directory() . '/assets/js/photo-filter.js' ),
            true
        );

        wp_enqueue_script(
            'mota-photo-load-more',
            get_template_directory_uri() . '/assets/js/photo-load-more.js',
            array(),
            filemtime( get_template_directory() . '/assets/js/photo-load-more.js' ),
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'mota_enqueue_photo_scripts' );

function mota_get_photo_query_args( $page, $category, $format, $order ) {
    $query_args = array(
        'post_type'      => 'photo',
        'posts_per_page' => 8,
        'post_status'    => 'publish',
        'paged'          => $page,
        'orderby'        => 'date',
        'order'          => $order,
    );

    $tax_query = array();

    if ( $category ) {
        $tax_query[] = array(
            'taxonomy' => 'categorie',
            'field'    => 'term_id',
            'terms'    => $category,
        );
    }

    if ( $format ) {
        $tax_query[] = array(
            'taxonomy' => 'format',
            'field'    => 'term_id',
            'terms'    => $format,
        );
    }

    if ( ! empty( $tax_query ) ) {
        $query_args['tax_query'] = $tax_query;
    }

    return $query_args;
}

function mota_ajax_photos() {
    check_ajax_referer( 'mota_photos_nonce', 'nonce' );

    $page     = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
    $category = isset( $_POST['category'] ) ? absint( $_POST['category'] ) : 0;
    $format   = isset( $_POST['format'] ) ? absint( $_POST['format'] ) : 0;
    $order    = isset( $_POST['order'] ) ? sanitize_text_field( wp_unslash( $_POST['order'] ) ) : 'DESC';

    if ( ! in_array( $order, array( 'ASC', 'DESC' ), true ) ) {
        $order = 'DESC';
    }

    $photos_query = new WP_Query(
        mota_get_photo_query_args( $page, $category, $format, $order )
    );

    ob_start();

    if ( $photos_query->have_posts() ) {
        while ( $photos_query->have_posts() ) {
            $photos_query->the_post();
            get_template_part( 'template-parts/photo-block' );
        }

        wp_reset_postdata();
    } else {
        echo '<p class="photo-list__empty">Aucune photo ne correspond à votre recherche.</p>';
    }

    wp_send_json_success(
        array(
            'html'        => ob_get_clean(),
            'maxNumPages' => $photos_query->max_num_pages,
        )
    );
}

add_action( 'wp_ajax_mota_ajax_photos', 'mota_ajax_photos' );
add_action( 'wp_ajax_nopriv_mota_ajax_photos', 'mota_ajax_photos' );