<?php 

function mota_enqueue_photo_load_more_script() {
    if ( is_front_page() ) {
        wp_enqueue_script(
            'mota-photo-load-more',
            get_template_directory_uri() . '/assets/js/photo-load-more.js',
            array(),
            '1.0.0',
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'mota_enqueue_photo_load_more_script' );


function mota_load_more_photos() {
    check_ajax_referer( 'mota_load_more_photos_nonce', 'nonce' );

    $page = isset( $_POST['page'] ) ? absint( $_POST['page'] ) : 1;

    $photos_query = new WP_Query(
        array(
            'post_type'      => 'photo',
            'posts_per_page' => 8,
            'post_status'    => 'publish',
            'paged'          => $page,
            'orderby'        => 'date',
            'order'          => 'ASC',
        )
    );

    if ( $photos_query->have_posts() ) {
        ob_start();

        while ( $photos_query->have_posts() ) {
            $photos_query->the_post();
            get_template_part( 'template-parts/photo-block' );
        }

        wp_reset_postdata();

        wp_send_json_success(
            array(
                'html'        => ob_get_clean(),
                'maxNumPages' => $photos_query->max_num_pages,
            )
        );
    }

    wp_send_json_error(
        array(
            'message' => 'Aucune photo supplémentaire.',
        )
    );
}
add_action( 'wp_ajax_mota_load_more_photos', 'mota_load_more_photos' );
add_action( 'wp_ajax_nopriv_mota_load_more_photos', 'mota_load_more_photos' );