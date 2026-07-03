<?php
$photos_per_page = 8;

$photos_query = new WP_Query(
    array(
        'post_type'      => 'photo',
        'posts_per_page' => $photos_per_page,
        'post_status'    => 'publish',
        'paged'          => 1,
        'orderby'        => 'date',
        'order'          => 'ASC',
    )
);
?>

<section class="photo-list">
    <div class="photo-list__grid js-photo-list-grid">
        <?php
        if ( $photos_query->have_posts() ) :
            while ( $photos_query->have_posts() ) :
                $photos_query->the_post();

                get_template_part( 'template-parts/photo-block' );

            endwhile;

            wp_reset_postdata();
        else :
        ?>
            <p class="photo-list__empty">Aucune photo disponible pour le moment.</p>
        <?php endif; ?>
    </div>

    <?php if ( $photos_query->max_num_pages > 1 ) : ?>
        <button
            class="photo-list__load-more js-load-more-photos"
            type="button"
            data-page="1"
            data-max-pages="<?php echo esc_attr( $photos_query->max_num_pages ); ?>"
            data-action="mota_load_more_photos"
            data-nonce="<?php echo esc_attr( wp_create_nonce( 'mota_load_more_photos_nonce' ) ); ?>"
            data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>"
        >
            Charger plus
        </button>
    <?php endif; ?>
</section>