<?php

function sai_enqueue_projet_scripts() {
    if ( is_front_page() ) {
        wp_enqueue_script(
            'sai-projet-filters',
            get_template_directory_uri() . '/assets/js/projet-filter.js',
            array(),
            filemtime( get_template_directory() . '/assets/js/projet-filter.js' ),
            true
        );

        wp_enqueue_script(
            'sai-projet-load-more',
            get_template_directory_uri() . '/assets/js/projet-load-more.js',
            array(),
            filemtime( get_template_directory() . '/assets/js/projet-load-more.js' ),
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'sai_enqueue_projet_scripts' );

function sai_get_projet_query_args( $page, $category, $technology, $order ) {
    $query_args = array(
        'post_type'      => 'projet',
        'posts_per_page' => 8,
        'post_status'    => 'publish',
        'paged'          => $page,
        'orderby'        => 'date',
        'order'          => $order,
    );

    $tax_query = array();

    if ( $category ) {
        $tax_query[] = array(
            'taxonomy' => 'categorie_projet',
            'field'    => 'term_id',
            'terms'    => $category,
        );
    }

    if ( $technology ) {
        $tax_query[] = array(
            'taxonomy' => 'technologie',
            'field'    => 'term_id',
            'terms'    => $technology,
        );
    }

    if ( ! empty( $tax_query ) ) {
        $query_args['tax_query'] = $tax_query;
    }

    return $query_args;
}

function sai_ajax_projets() {
    check_ajax_referer( 'sai_projets_nonce', 'nonce' );

    $page     = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;
    $category = isset( $_POST['category'] ) ? absint( $_POST['category'] ) : 0;
    $technology = isset( $_POST['technology'] ) ? absint( $_POST['technology'] ) : 0;
    $order    = isset( $_POST['order'] ) ? sanitize_text_field( wp_unslash( $_POST['order'] ) ) : 'DESC';

    if ( ! in_array( $order, array( 'ASC', 'DESC' ), true ) ) {
        $order = 'DESC';
    }

    $projets_query = new WP_Query(
        sai_get_projet_query_args( $page, $category, $technology, $order )
    );

    ob_start();

    if ( $projets_query->have_posts() ) {
        while ( $projets_query->have_posts() ) {
            $projets_query->the_post();
            get_template_part( 'template-parts/projet-block' );
        }

        wp_reset_postdata();
    } else {
        echo '<p class="photo-list__empty">Aucun projet ne correspond à votre recherche.</p>';
    }

    wp_send_json_success(
        array(
            'html'        => ob_get_clean(),
            'maxNumPages' => $projets_query->max_num_pages,
        )
    );
}

add_action( 'wp_ajax_sai_ajax_projets', 'sai_ajax_projets' );
add_action( 'wp_ajax_nopriv_sai_ajax_projets', 'sai_ajax_projets' );